<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#174c40">
    <title>@yield('title', 'Tổng quan') · Lớp Mình</title>
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
    <script src="{{ asset('assets/app.js') }}" defer></script>
</head>
<body>
<a class="skip" href="#main">Đến nội dung chính</a>
<aside class="sidebar">
    <a class="brand" href="{{ route('dashboard') }}">
<span class="brand-mark">L<span>m</span></span>
<span>Lớp Mình<small>KHÔNG GIAN LỚP HỌC</small></span></a>
    <p class="nav-label">LỚP HỌC CỦA BẠN</p>
    <nav aria-label="Điều hướng chính">
        <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
<span class="nav-icon">◫</span>Tổng quan</a>
        <a class="{{ request()->routeIs('users.*', 'students.*', 'messages.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
<span class="nav-icon">♧</span>Thành viên</a>
        <a class="{{ request()->routeIs('assignments.*', 'submissions.*') ? 'active' : '' }}" href="{{ route('assignments.index') }}">
<span class="nav-icon">▤</span>Bài tập & tài liệu</a>
        <a class="{{ request()->routeIs('challenges.*') ? 'active' : '' }}" href="{{ route('challenges.index') }}">
<span class="nav-icon">✧</span>Góc giải đố</a>
    </nav>
    <div class="sidebar-note">
<span>Học cùng nhau,<br>tiến bộ mỗi ngày.</span>
<p>Một nơi để kết nối, chia sẻ<br>và khám phá điều mới.</p>
<div class="note-decoration">✳</div>
</div>
    <div class="sidebar-account">
<span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
<div><strong>{{ auth()->user()->username }}</strong><small>{{ auth()->user()->isTeacher() ? 'Giáo viên' : 'Sinh viên' }}</small>
</div>
<a href="{{ route('profile') }}" aria-label="Thông tin cá nhân">⚙</a>
</div>
</aside>
<div class="workspace">
    <header class="topbar">
<span>Lớp học <span class="muted">/</span> <strong>@yield('title', 'Tổng quan')</strong></span>
<div class="topbar-actions">
<a href="{{ route('profile') }}">Hồ sơ của tôi</a>
<form method="post" action="{{ route('logout') }}">@csrf<button class="text-button">Đăng xuất</button>
</form>
</div>
</header>
    <main id="main">
        @if(session('success'))<div class="notice success" role="status">{{ session('success') }}</div>
@endif
        @if($errors->any())<div class="notice error" role="alert"><strong>Vui lòng kiểm tra lại thông tin.</strong><ul>
@foreach($errors->all() as $error)<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif
        @yield('content')
    </main>
    <footer>Lớp Mình <span>·</span> Cùng học, cùng phát triển.<span class="footer-project">Challenge 1b · Nguyễn Công Dũng</span>
</footer>
</div>
</body></html>
