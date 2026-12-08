@extends('layouts.app')
@section('title', 'Chi tiết bài tập')
@section('content')
<div class="page-heading">
<div>
<p class="eyebrow">KHÔNG GIAN HỌC TẬP</p>
<h1>{{ $assignment->title }}</h1>
<p class="muted">{{ $assignment->teacher->name }} · {{ $assignment->created_at->format('d/m/Y H:i') }}</p>
</div>
<a class="button secondary" href="{{ route('assignments.index') }}">Tất cả bài tập</a>
</div>
<div class="assignment-detail">
<section class="panel">
<h2>Hướng dẫn bài tập</h2>
<p class="pre-wrap">{{ $assignment->description ?: 'Tải file đính kèm để xem yêu cầu bài tập.' }}</p>
<a class="attachment" href="{{ route('assignments.download', $assignment) }}">
<span class="file-icon">FILE</span>
<div><strong>{{ $assignment->file_name }}</strong><small>{{ number_format($assignment->file_size / 1024, 1) }} KB · Tải đề bài</small>
</div></a>
</section>
<section class="panel">
@if(auth()->user()->isTeacher())<span class="pill">Dành cho giáo viên</span>
<h2>Bài làm của lớp</h2>
<p class="muted">Danh sách bài nộp chỉ hiển thị với giáo viên.</p>
<a class="button full" href="{{ route('submissions.index', $assignment) }}">Xem danh sách bài làm</a>
@else
<h2>Bài làm của bạn</h2>
@if($ownSubmission)<div class="notice success"><strong>Đã nộp bài</strong>
<p>{{ $ownSubmission->file_name }}<br>{{ $ownSubmission->updated_at->format('d/m/Y H:i') }}</p>
</div>
@else
<p class="muted">Bạn chưa nộp bài cho bài tập này.</p>
@endif
<form method="post" action="{{ route('submissions.store', $assignment) }}" enctype="multipart/form-data">@csrf<label for="file">File bài làm</label>
<input id="file" name="file" type="file" required accept=".txt,.pdf,.doc,.docx,.zip,.png,.jpg,.jpeg">
<p class="field-note">Tối đa 10 MB. Nộp lại sẽ thay thế bài cũ. Chỉ giáo viên xem và tải được bài làm.</p>
<button class="button full">{{ $ownSubmission ? 'Nộp lại bài làm' : 'Nộp bài làm' }}</button>
</form>
@endif
</section>
</div>
@endsection
