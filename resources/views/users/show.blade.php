@extends('layouts.app')
@section('title', 'Hồ sơ thành viên')
@section('content')
<div class="page-heading">
<div>
<p class="eyebrow">KẾT NỐI TRONG LỚP</p>
<h1>Hồ sơ thành viên</h1>
</div>
<a href="{{ route('users.index') }}" class="button secondary">Danh sách thành viên</a>
</div>
<div class="profile-grid">
<section class="panel profile-card">
<span class="avatar xlarge">{{ mb_substr($user->name, 0, 1) }}</span>
<h2>{{ $user->name }}</h2>
<span class="badge">{{ $user->isTeacher() ? 'Giáo viên' : 'Sinh viên' }}</span>
<dl>
<dt>Tên đăng nhập</dt>
<dd>{{ $user->username }}</dd>
<dt>Email</dt>
<dd>{{ $user->email }}</dd>
<dt>Số điện thoại</dt>
<dd>{{ $user->phone ?: 'Chưa cập nhật' }}</dd>
</dl>
@if(auth()->user()->isTeacher() && !$user->isTeacher())<a class="button secondary full" href="{{ route('students.edit', $user) }}">Sửa sinh viên</a>
<form method="post" action="{{ route('students.destroy', $user) }}" data-confirm="Xóa sinh viên và toàn bộ lời nhắn, bài nộp liên quan?">@csrf @method('delete')<button class="button danger full">Xóa sinh viên</button>
</form>
@endif
</section>
<section class="panel">
<div class="section-heading">
<div>
<h2>Lời nhắn gửi đến {{ $user->name }}</h2>
<p class="muted">Thành viên đã đăng nhập đều có thể đọc lời nhắn này.</p>
</div>
</div>
<form method="post" action="{{ route('messages.store', $user) }}">@csrf<label for="body">Gửi lời nhắn</label>
<textarea id="body" name="body" rows="3" maxlength="2000" required placeholder="Chia sẻ điều bạn đang nghĩ…">{{ old('body') }}</textarea>
<button class="button">Gửi tin nhắn</button>
</form>
<div class="messages">
@forelse($messages as $message)<article class="message">
<div class="message-heading">
<a href="{{ route('users.show', $message->sender) }}"><strong>{{ $message->sender->name }}</strong></a><time>{{ $message->updated_at->format('d/m/Y H:i') }}@if($message->updated_at->gt($message->created_at)) · đã sửa @endif
</time>
</div>
<p class="pre-wrap">{{ $message->body }}</p>
@if($message->sender_id === auth()->id())<div class="inline-actions">
<a href="{{ route('messages.edit', $message) }}">Sửa tin nhắn</a>
<form method="post" action="{{ route('messages.destroy', $message) }}" data-confirm="Xóa lời nhắn này?">@csrf @method('delete')<button class="text-button danger-text">Xóa tin nhắn</button>
</form>
</div>
@endif
</article>
@empty
<div class="empty compact">
<p>Chưa có lời nhắn. Hãy bắt đầu cuộc trò chuyện.</p>
</div>
@endforelse
</div>{{ $messages->links('partials.pagination') }}</section>
</div>
@endsection
