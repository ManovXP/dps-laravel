@extends('layouts.app')

@section('title', 'Galeri & Mading · DPS')

@section('content')
<section class="page-hero">
    <span class="eyebrow">CERITA & KARYA</span>
    <h1>Galeri kegiatan<br><em>dan mading online.</em></h1>
    <p>Dokumentasi kegiatan dan publikasi yang telah melalui proses peninjauan.</p>
</section>

<section class="section">
    <div class="section-head">
        <span class="eyebrow">MADING ONLINE</span>
        <h2>Publikasi terbaru</h2>
    </div>

    <form class="filter-form" method="GET" action="{{ route('galeri') }}">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau isi mading">
        <select name="kategori">
            <option value="">Semua kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category }}" @selected(request('kategori') === $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>
        <button class="btn primary" type="submit">Cari</button>
    </form>

    <div class="cards">
        @forelse($madings as $m)
            <article class="content-card">
                @if($m->gambar_url)
                    <img class="media-cover" src="{{ $m->gambar_url }}" alt="{{ $m->judul }}">
                @endif
                <span class="tag">{{ $m->kategori }}</span>
                <h3>{{ $m->judul }}</h3>
                <p>{{ Str::limit(strip_tags($m->isi), 180) }}</p>
                <small class="muted">{{ $m->published_at?->format('d M Y') }}</small>
                <a class="btn light" href="{{ route('mading.show', $m) }}">Baca artikel →</a>
            </article>
        @empty
            <div class="empty-state">Belum ada mading yang tayang.</div>
        @endforelse
    </div>
    {{ $madings->links() }}
</section>

<section class="section blue-panel">
    <div class="section-head">
        <span class="eyebrow">DOKUMENTASI</span>
        <h2>Momen kebersamaan.</h2>
    </div>
    <div class="gallery-grid">
        @forelse($galeris as $g)
            <article class="gallery-item">
                @if($g->file_url && strtolower(pathinfo($g->file, PATHINFO_EXTENSION)) === 'mp4')
                    <video controls preload="metadata">
                        <source src="{{ $g->file_url }}" type="video/mp4">
                    </video>
                @elseif($g->file_url)
                    <img src="{{ $g->file_url }}" alt="{{ $g->judul }}">
                @else
                    <div class="media-placeholder">File dokumentasi tidak tersedia.</div>
                @endif
                <div>
                    <b>{{ $g->judul }}</b>
                    <small>{{ $g->tanggal_kegiatan?->format('d M Y') }}</small>
                </div>
            </article>
        @empty
            <div class="empty-state">Dokumentasi kegiatan akan ditampilkan di sini.</div>
        @endforelse
    </div>
</section>
@endsection
