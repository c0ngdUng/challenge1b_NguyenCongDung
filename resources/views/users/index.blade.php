@extends('layouts.app')
@section('title', 'Thành viên')
@section('content')
<div class="page-heading">
<div>
<p class="eyebrow">NHỮNG NGƯỜI ĐỒNG HÀNH</p>
<h1>Thành viên lớp học</h1>
<p class="muted">Làm quen, kết nối và để lại lời nhắn cho nhau.</p>
</div>
@if(auth()->user()->isTeacher())<a class="button" href="{{ route('students.create') }}">Thêm sinh viên</a>
@endif
</div>
<form class="search-bar" method="get">
<label class="sr-only" for="q">Tìm thành viên</label>
<input id="q" name="q" value="{{ $search }}" placeholder="Tìm theo họ tên hoặc tên đăng nhập" maxlength="100">
<button class="button secondary">Tìm kiếm</button>
@if($search)<a href="{{ route('users.index') }}">Xóa bộ lọc</a>
@endif
<span class="muted">{{ $users->total() }} thành viên</span>
</form>
<div class="member-grid">
@forelse($users as $member)<article class="member-card">
<div class="member-top">
<span class="avatar large {{ $member->isTeacher() ? 'teacher-avatar' : '' }}">{{ mb_substr($member->name, 0, 1) }}</span>
<span class="badge {{ $member->isTeacher() ? 'teacher' : '' }}">{{ $member->isTeacher() ? 'Giáo viên' : 'Sinh viên' }}</span>
</div>
<h2>{{ $member->name }}</h2>
<p class="muted">{{ '@'.$member->username }}</p>
<p class="member-contact">{{ $member->email }}</p>
<a class="button secondary full" href="{{ route('users.show', $member) }}">Xem hồ sơ</a>
</article>
@empty
<div class="empty panel">
<h2>Chưa tìm thấy thành viên</h2>
<p>Thử một tên hoặc từ khóa khác.</p>
</div>
@endforelse
</div>{{ $users->links('partials.pagination') }}
@endsection
