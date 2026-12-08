<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Đăng nhập · Lớp Mình</title><link rel="stylesheet" href="{{ asset('assets/app.css') }}"></head>
<body class="login-body">
<main class="login-shell">
<section class="login-story">
<a class="brand" href="{{ route('login') }}">
<span class="brand-mark">L<span>m</span></span>
<span>Lớp Mình<small>KHÔNG GIAN LỚP HỌC</small></span></a>
<div>
<p class="eyebrow">MỖI NGÀY, MỘT ĐIỀU MỚI</p>
<h1>Một lớp học.<br>Nhiều kết nối.<br><em>Vô vàn khám phá.</em></h1>
<p>Gặp gỡ bạn học, chia sẻ tài liệu và chinh phục<br>những thử thách — trong cùng một không gian.</p>
</div>
<div class="login-art" aria-hidden="true">
<span>✳</span>
<div class="art-card">Aa<small>Học hỏi không ngừng</small>
</div><b>✧</b>
</div>
<p class="login-caption">KHÔNG GIAN NHỎ · Ý TƯỞNG LỚN</p>
</section>
<section class="login-form">
<div>
<span class="pill">Chào mừng trở lại</span>
<h2>Bắt đầu buổi học mới.</h2>
<p class="muted">Đăng nhập để kết nối với lớp của bạn.</p>
@if($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>
@endif
<form method="post" action="{{ route('login') }}">@csrf<label for="username">Tên đăng nhập</label>
<input id="username" name="username" required maxlength="50" autocomplete="username" value="{{ old('username') }}" autofocus placeholder="Nhập tên đăng nhập">
<label for="password">Mật khẩu</label>
<input id="password" type="password" name="password" required maxlength="128" autocomplete="current-password" placeholder="Nhập mật khẩu">
<button class="button full" type="submit">Đăng nhập</button>
</form>
<div class="demo-note"><strong>Tài khoản trải nghiệm</strong>
<p>Giáo viên: <code>teacher1</code>, <code>teacher2</code><br>Sinh viên: <code>student1</code>, <code>student2</code><br>Mật khẩu chung: <code>123456a@A</code></p>
</div><small class="muted">Chưa có tài khoản? Liên hệ giáo viên của lớp.</small>
</div>
<p class="muted login-credit">Challenge 1b · Nguyễn Công Dũng</p>
</section>
</main></body></html>
