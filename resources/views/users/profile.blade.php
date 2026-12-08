@extends('layouts.app')
@section('title', 'Thông tin cá nhân')
@section('content')
<div class="page-heading">
<div>
<p class="eyebrow">TÀI KHOẢN CỦA BẠN</p>
<h1>Thông tin cá nhân</h1>
<p class="muted">Cập nhật thông tin liên hệ và bảo vệ tài khoản của bạn.</p>
</div>
</div>
<section class="panel form-panel">
<form method="post" action="{{ route('profile.update') }}">@csrf @method('patch')<div class="form-grid">
<div>
<label for="username">Tên đăng nhập</label>
<input id="username" value="{{ auth()->user()->username }}" disabled>
</div>
<div>
<label for="name">Họ tên</label>
<input id="name" value="{{ auth()->user()->name }}" disabled>
</div>
</div>
<p class="field-note">Tên đăng nhập và họ tên do giáo viên quản lý.</p>
<div class="form-grid">
<div>
<label for="email">Email</label>
<input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required maxlength="255">
</div>
<div>
<label for="phone">Số điện thoại</label>
<input id="phone" name="phone" type="tel" value="{{ old('phone', auth()->user()->phone) }}" maxlength="20">
</div>
</div><hr>
<h2>Đổi mật khẩu</h2>
<p class="muted">Để trống các ô dưới nếu chỉ đổi thông tin liên hệ.</p>
<label for="current_password">Mật khẩu hiện tại</label>
<input id="current_password" name="current_password" type="password" autocomplete="current-password">
<div class="form-grid">
<div>
<label for="password">Mật khẩu mới</label>
<input id="password" name="password" type="password" minlength="8" maxlength="128" autocomplete="new-password">
</div>
<div>
<label for="password_confirmation">Xác nhận mật khẩu mới</label>
<input id="password_confirmation" name="password_confirmation" type="password" minlength="8" maxlength="128" autocomplete="new-password">
</div>
</div>
<div class="form-actions">
<button class="button">Lưu thay đổi</button>
</div>
</form>
</section>
@endsection
