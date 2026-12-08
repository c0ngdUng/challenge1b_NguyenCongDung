@extends('layouts.app')
@section('title', $student->exists ? 'Sửa sinh viên' : 'Thêm sinh viên')
@section('content')
<div class="page-heading">
<div>
<p class="eyebrow">QUẢN LÝ THÀNH VIÊN</p>
<h1>{{ $student->exists ? 'Cập nhật sinh viên' : 'Thêm thành viên mới' }}</h1>
<p class="muted">Điền thông tin để sinh viên có thể tham gia lớp học.</p>
</div>
</div>
<section class="panel form-panel">
<form method="post" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}">@csrf @if($student->exists) @method('patch') @endif
<div class="form-grid">
<div>
<label for="username">Tên đăng nhập</label>
<input id="username" name="username" value="{{ old('username', $student->username) }}" required pattern="[A-Za-z0-9_]{3,50}" maxlength="50"><small class="muted">3–50 ký tự: chữ không dấu, số hoặc dấu gạch dưới.</small>
</div>
<div>
<label for="name">Họ tên</label>
<input id="name" name="name" value="{{ old('name', $student->name) }}" required maxlength="150">
</div>
<div>
<label for="email">Email</label>
<input id="email" name="email" type="email" value="{{ old('email', $student->email) }}" required maxlength="255">
</div>
<div>
<label for="phone">Số điện thoại</label>
<input id="phone" name="phone" type="tel" value="{{ old('phone', $student->phone) }}" maxlength="20">
</div>
<div>
<label for="password">Mật khẩu{{ $student->exists ? ' mới (không bắt buộc)' : '' }}</label>
<input id="password" name="password" type="password" minlength="8" maxlength="128" autocomplete="new-password" @required(!$student->exists)>
</div>
<div>
<label for="password_confirmation">Xác nhận mật khẩu</label>
<input id="password_confirmation" name="password_confirmation" type="password" minlength="8" maxlength="128" autocomplete="new-password" @required(!$student->exists)>
</div>
</div>
<div class="form-actions">
<button class="button">Lưu sinh viên</button>
<a class="button secondary" href="{{ route('users.index') }}">Hủy</a>
</div>
</form>
</section>
@endsection
