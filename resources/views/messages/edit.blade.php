@extends('layouts.app')
@section('title', 'Sửa lời nhắn')
@section('content')
<div class="page-heading">
<div>
<p class="eyebrow">CUỘC TRÒ CHUYỆN CỦA BẠN</p>
<h1>Chỉnh sửa lời nhắn</h1>
</div>
</div>
<section class="panel form-panel">
<form method="post" action="{{ route('messages.update', $message) }}">@csrf @method('patch')<label for="body">Nội dung lời nhắn</label>
<textarea id="body" name="body" rows="6" maxlength="2000" required>{{ old('body', $message->body) }}</textarea>
<div class="form-actions">
<button class="button">Lưu tin nhắn</button>
<a class="button secondary" href="{{ route('users.show', $message->recipient_id) }}">Hủy</a>
</div>
</form>
</section>
@endsection
