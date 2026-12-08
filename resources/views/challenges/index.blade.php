@extends('layouts.app')
@section('title', 'Góc giải đố')
@section('content')
<div class="page-heading">
<div>
<p class="eyebrow">DÀNH CHO TRÍ TÒ MÒ</p>
<h1>Góc giải đố <span class="greeting">✧</span></h1>
<p class="muted">Một gợi ý nhỏ. Một khám phá bất ngờ. Bạn đã sẵn sàng?</p>
</div>
@if(auth()->user()->isTeacher())<a class="button" href="{{ route('challenges.create') }}">Tạo thử thách</a>
@endif
</div>
<div class="card-grid">
@forelse($challenges as $challenge)<article class="panel challenge-card">
<div class="card-top">
<span class="puzzle-small">✧</span>
<span class="badge lavender">Thử thách #{{ $challenge->id }}</span>
</div>
<h2>Bạn có đoán được?</h2>
<p class="pre-wrap description">{{ Str::limit($challenge->hint, 180) }}</p>
<div class="card-meta">{{ $challenge->created_at->format('d/m/Y') }}<span>Nội dung đang chờ mở khóa</span>
</div>
<a class="button secondary full" href="{{ route('challenges.show', $challenge) }}">Xem gợi ý</a>
</article>
@empty
<section class="panel empty">
<span>✧</span>
<h2>Thử thách đang được chuẩn bị</h2>
<p>Giáo viên sẽ mang đến những gợi ý thú vị cho cả lớp.</p>
</section>
@endforelse
</div>{{ $challenges->links('partials.pagination') }}
@endsection
