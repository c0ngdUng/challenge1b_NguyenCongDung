@extends('layouts.app')
@section('title', 'Tổng quan')
@section('content')
<div class="page-heading">
<div>
<p class="eyebrow">KHÔNG GIAN HỌC TẬP CỦA CHÚNG TA</p>
<h1>Chào {{ auth()->user()->name }} <span class="greeting">✳</span></h1>
<p class="muted">Một ngày mới, thêm nhiều điều để khám phá cùng lớp.</p>
</div>
<span class="date-chip">{{ now()->format('d / m / Y') }}</span>
</div>
<section class="welcome-banner">
<div>
<span class="pill light">Kết nối tri thức</span>
<h2>Học cùng nhau.<br>Đi xa hơn cùng nhau.</h2>
<p>Tài liệu, bài tập và những ý tưởng mới<br>đang chờ bạn trong không gian lớp học.</p>
<a class="button cream" href="{{ route('assignments.index') }}">Khám phá bài tập</a>
</div>
<div class="banner-art" aria-hidden="true">
<div class="art-paper"><small>CLASS NOTES</small>
<span>Aa</span><i></i><i></i><i></i>
</div>
<div class="art-spark">✳</div>
<div class="art-tag">Ý tưởng mới mỗi ngày</div>
</div>
</section>
<section class="stats" aria-label="Thống kê lớp">
<a href="{{ route('users.index') }}">
<span class="stat-icon green">♧</span>
<div><strong>{{ $students }}</strong>
<span>Sinh viên trong lớp</span>
</div></a>
<a href="{{ route('users.index') }}">
<span class="stat-icon purple">◈</span>
<div><strong>{{ $teachers }}</strong>
<span>Giáo viên đồng hành</span>
</div></a>
<a href="{{ route('assignments.index') }}">
<span class="stat-icon orange">▤</span>
<div><strong>{{ $assignmentCount }}</strong>
<span>Bài tập & tài liệu</span>
</div></a>
<a href="{{ route('challenges.index') }}">
<span class="stat-icon blue">✧</span>
<div><strong>{{ $challengeCount }}</strong>
<span>Thử thách khám phá</span>
</div></a>
</section>
<div class="dashboard-grid">
<section class="panel">
<div class="section-heading">
<div>
<h2>Bài tập gần đây</h2>
<p class="muted">Tiếp tục hành trình học tập của bạn.</p>
</div>
<a class="subtle-link" href="{{ route('assignments.index') }}">Xem tất cả</a>
</div>
@forelse($assignments as $assignment)<a class="list-item" href="{{ route('assignments.show', $assignment) }}">
<span class="file-icon">TXT</span>
<div>
<h3>{{ $assignment->title }}</h3>
<p>{{ $assignment->teacher->name }} · {{ $assignment->created_at->format('d/m/Y') }}</p>
</div>
<span class="badge">Bài tập</span></a>
@empty
<div class="empty">
<span>▤</span>
<h3>Buổi học mới bắt đầu</h3>
<p>Giáo viên sẽ chia sẻ bài tập và tài liệu tại đây.</p>
@if(auth()->user()->isTeacher())<a class="button" href="{{ route('assignments.create') }}">Giao bài đầu tiên</a>
@endif
</div>
@endforelse
</section>
<section class="panel puzzle-panel">
<span class="eyebrow">MỘT CHÚT TÒ MÒ</span>
<div class="puzzle-symbol">✧</div>
<h2>Đố bạn biết?</h2>
<p class="muted">Đọc gợi ý, tìm đáp án và mở khóa<br>một nội dung thú vị.</p>
@if($challenges->isNotEmpty())<blockquote>{{ Str::limit($challenges->first()->hint, 130) }}</blockquote>
@endif
<a class="button secondary" href="{{ route('challenges.index') }}">Ghé góc giải đố</a>
</section>
</div>
@endsection
