@extends('layouts.app')

@section('title', $mading->judul)

@section('content')
<article class="article-detail">
    <span class="tag">{{ $mading->kategori }}</span>
    <h1>{{ $mading->judul }}</h1>
    <small class="muted">{{ $mading->published_at?->format('d M Y') }}</small>
    @if($mading->gambar)
        <img src="{{ asset('storage/'.$mading->gambar) }}" alt="{{ $mading->judul }}">
    @endif
    <div class="article-content">{!! nl2br(e($mading->isi)) !!}</div>
</article>
@endsection
