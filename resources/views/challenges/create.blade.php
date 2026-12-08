@extends('layouts.app')
@section('title', 'Tạo thử thách')
@section('content')
<div class="page-heading">
<div>
<p class="eyebrow">KHƠI GỢI TRÍ TÒ MÒ</p>
<h1>Tạo một thử thách mới</h1>
<p class="muted">Gửi một gợi ý để sinh viên tìm ra nội dung đang ẩn giấu.</p>
</div>
</div>
<section class="panel form-panel">
<form method="post" action="{{ route('challenges.store') }}" enctype="multipart/form-data">@csrf<label for="hint">Gợi ý cho thử thách</label>
<textarea id="hint" name="hint" rows="5" maxlength="3000" required placeholder="Viết gợi ý giúp sinh viên tìm ra tên tác phẩm…">{{ old('hint') }}</textarea>
<div class="upload-box">
<label for="answer_file">File TXT nội dung</label>
<input id="answer_file" name="answer_file" type="file" accept=".txt,text/plain" required>
<p>Văn bản UTF-8, tối đa 1 MB. Tên file không dấu, các từ cách nhau đúng một dấu cách, đuôi .txt. Tên file chính là đáp án; không viết nguyên đáp án trong gợi ý.</p>
</div>
<div class="form-actions">
<button class="button">Tạo thử thách</button>
<a class="button secondary" href="{{ route('challenges.index') }}">Hủy</a>
</div>
</form>
</section>
@endsection
