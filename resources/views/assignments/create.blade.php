@extends('layouts.app')
@section('title', 'Giao bài tập')
@section('content')
<div class="page-heading">
<div>
<p class="eyebrow">CHIA SẺ KIẾN THỨC</p>
<h1>Giao bài tập mới</h1>
<p class="muted">Đính kèm đề bài để mọi sinh viên có thể tải về và làm bài.</p>
</div>
</div>
<section class="panel form-panel">
<form method="post" action="{{ route('assignments.store') }}" enctype="multipart/form-data">@csrf<label for="title">Tiêu đề bài tập</label>
<input id="title" name="title" value="{{ old('title') }}" maxlength="200" required>
<label for="description">Mô tả và hướng dẫn</label>
<textarea id="description" name="description" rows="5" maxlength="10000">{{ old('description') }}</textarea>
<div class="upload-box">
<label for="file">File đề bài</label>
<input id="file" name="file" type="file" accept=".txt,.pdf,.doc,.docx,.zip,.png,.jpg,.jpeg" required>
<p>TXT, PDF, DOC, DOCX, ZIP, PNG, JPG · tối đa 10 MB.</p>
</div>
<div class="form-actions">
<button class="button">Đăng bài tập</button>
<a class="button secondary" href="{{ route('assignments.index') }}">Hủy</a>
</div>
</form>
</section>
@endsection
