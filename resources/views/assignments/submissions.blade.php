@extends('layouts.app')
@section('title', 'Danh sách bài làm')
@section('content')
<div class="page-heading">
<div>
<p class="eyebrow">DÀNH RIÊNG CHO GIÁO VIÊN</p>
<h1>Danh sách bài làm</h1>
<p class="muted">{{ $assignment->title }} · {{ $submissions->total() }} bài nộp</p>
</div>
<a class="button secondary" href="{{ route('assignments.show', $assignment) }}">Chi tiết bài tập</a>
</div>
<section class="panel table-wrap">
<table>
<thead>
<tr>
<th>Sinh viên</th>
<th>Tên đăng nhập</th>
<th>File bài làm</th>
<th>Cập nhật lần cuối</th>
<th>Thao tác</th>
</tr>
</thead>
<tbody>
@forelse($submissions as $submission)<tr>
<td>{{ $submission->student->name }}</td>
<td>{{ $submission->student->username }}</td>
<td>{{ $submission->file_name }}</td>
<td>{{ $submission->updated_at->format('d/m/Y H:i') }}</td>
<td>
<a class="button secondary small" href="{{ route('submissions.download', $submission) }}">Tải bài làm</a></td>
</tr>
@empty
<tr>
<td colspan="5" class="empty">Chưa có sinh viên nộp bài.</td>
</tr>
@endforelse
</tbody>
</table>{{ $submissions->links('partials.pagination') }}</section>
@endsection
