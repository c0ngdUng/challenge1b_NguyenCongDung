@extends('layouts.app')
@section('title', 'Giải thử thách')
@section('content')
<div class="page-heading">
<div>
<p class="eyebrow">THỬ THÁCH #{{ $challenge->id }}</p>
<h1>Mở khóa điều bất ngờ.</h1>
<p class="muted">Hãy để trí tò mò dẫn lối.</p>
</div>
<a class="button secondary" href="{{ route('challenges.index') }}">Tất cả thử thách</a>
</div>
<section class="panel challenge-focus">
<span class="puzzle-symbol">✧</span>
<span class="pill">Gợi ý dành cho bạn</span><blockquote class="pre-wrap">{{ $challenge->hint }}</blockquote>
@if(!auth()->user()->isTeacher())<form method="post" action="{{ route('challenges.guess', $challenge) }}">@csrf<label for="answer">Đáp án của bạn</label>
<input id="answer" name="answer" required maxlength="150" autocomplete="off" placeholder="Tên tác phẩm không dấu, cách nhau bằng dấu cách">
<p class="field-note">Không phân biệt hoa thường. Có thể nhập kèm đuôi .txt.</p>
<button class="button">Kiểm tra đáp án</button>
</form>
@else
<p class="field-note">Sinh viên đăng nhập để nhập đáp án và mở nội dung.</p>
@endif
@if($incorrect)<div class="notice error" role="status">Chưa chính xác. Hãy đọc lại gợi ý và thử thêm lần nữa.</div>
@endif
@if($content !== null)<div class="unlocked" role="status">
<span class="pill">Chính xác! Nội dung đã mở khóa</span>
<h2>Khám phá của bạn</h2>
<div class="poem pre-wrap">{{ $content }}</div>
</div>
@endif
</section>
@endsection
