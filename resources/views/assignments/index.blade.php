@extends('layouts.app')
@section('title', 'Bài tập & tài liệu')
@section('content')
<div class="page-heading">
<div>
<p class="eyebrow">HỌC THÊM MỖI NGÀY</p>
<h1>Bài tập & tài liệu</h1>
<p class="muted">Tất cả tài liệu học tập, trong cùng một nơi.</p>
</div>
@if(auth()->user()->isTeacher())<a class="button" href="{{ route('assignments.create') }}">Giao bài tập</a>
@endif
</div>
<div class="card-grid">
@forelse($assignments as $assignment)<article class="panel assignment-card">
<div class="card-top">
<span class="file-icon">{{ strtoupper(pathinfo($assignment->file_name, PATHINFO_EXTENSION)) }}</span>
<span class="badge">Bài tập</span>
</div>
<h2>
<a href="{{ route('assignments.show', $assignment) }}">{{ $assignment->title }}</a></h2>
<p class="muted description">{{ Str::limit($assignment->description, 140) }}</p>
<div class="card-meta">{{ $assignment->teacher->name }}<span>{{ $assignment->created_at->format('d/m/Y') }}</span>
</div>
<a class="button secondary full" href="{{ route('assignments.show', $assignment) }}">Xem bài tập</a>
</article>
@empty
<section class="panel empty">
<span>▤</span>
<h2>Chưa có bài tập</h2>
<p>Bài tập mới sẽ xuất hiện ở đây khi giáo viên giao bài.</p>
</section>
@endforelse
</div>{{ $assignments->links('partials.pagination') }}
@endsection
