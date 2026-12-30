@extends('layouts.app') @section('title','Beranda · DPS SMAIT Nurul Fikri') @section('content')
<section class="hero" id="beranda" data-scroll-section><div class="hero-copy"><span class="eyebrow">DEWAN PERWAKILAN SISWA</span><h1>Suara siswa,<br><em>arah perubahan.</em></h1><p>Ruang informasi, aspirasi, dan komunikasi terbuka DPS SMAIT Nurul Fikri. Bersama kita wujudkan lingkungan sekolah yang lebih baik.</p><div class="actions"><a class="btn primary" href="{{ route('lapor') }}">Sampaikan Aspirasi <span>↗</span></a><a class="btn light" href="{{ route('proker') }}">Jelajahi Program</a></div><div class="hero-note"><span class="pulse"></span> Terbuka untuk seluruh siswa</div></div><div class="hero-art"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="hero-card"><div class="crest">DPS</div><small>SMAIT NURUL FIKRI</small><h3>Berani bersuara.<br>Siap berdampak.</h3><span class="hero-line"></span><p>INSPIRATIF · KOMUNIKATIF · KONTRIBUTIF</p></div><div class="float-chip">✦ Aspirasi & Kolaborasi</div></div></section>
<section class="section intro-grid" id="tentang-kami" data-scroll-section><div><span class="eyebrow">TENTANG KAMI</span><h2>Menjaga suara,<br><em>mengawal bersama.</em></h2></div><div><p class="lead">DPS merupakan organisasi legislatif dan yudikatif siswa yang hadir untuk menghubungkan aspirasi, mengawasi, serta mendorong kolaborasi di lingkungan SMAIT Nurul Fikri.</p><a class="text-link" href="#visi">Kenali visi dan misi kami →</a></div></section>
<section class="section blue-panel" id="visi"><div class="section-head"><span class="eyebrow">ARAH GERAK</span><h2>Berangkat dari tujuan<br>yang bermakna.</h2></div><div class="feature-grid"><article><span>01</span><h3>Visi</h3><p>Terwujudnya DPS SMAIT Nurul Fikri sebagai organisasi legislatif dan yudikatif siswa yang kredibel, inspiratif, komunikatif, kontributif, didukung keterbukaan informasi.</p></article><article><span>02</span><h3>Misi</h3><p>Mendukung visi sekolah, bersinergi dengan organisasi siswa, menjalankan fungsi pengawasan OSIS, serta membangun koordinasi informasi dengan guru dan siswa.</p></article><article><span>03</span><h3>Nilai Kami</h3><p>Keadilan, keterbukaan, tanggung jawab, dan ikatan yang erat antaranggota maupun seluruh siswa.</p></article></div></section>
<section class="section" id="program-kerja" data-scroll-section><div class="section-head row-between"><div><span class="eyebrow">PROGRAM KERJA</span><h2>Langkah nyata DPS.</h2></div><a class="text-link" href="{{ route('proker') }}">Lihat semua →</a></div><div class="cards">@forelse($prokers as $p)<article class="content-card">@if($p->dokumentasi_url)<img class="media-cover" src="{{ $p->dokumentasi_url }}" alt="{{ $p->nama }}">@else<span class="card-icon">✦</span>@endif<h3>{{ $p->nama }}</h3><p>{{ Str::limit($p->tujuan ?: $p->deskripsi,120) }}</p></article>@empty<article class="content-card"><span class="card-icon">✦</span><h3>Program DPS</h3><p>Program kerja dan agenda DPS akan ditampilkan di sini.</p></article>@endforelse</div></section>
<section class="section blue-panel" id="galeri-mading" data-scroll-section><div class="section-head row-between"><div><span class="eyebrow">MADING ONLINE</span><h2>Ide baik layak dibagikan.</h2></div><a class="text-link" href="{{ route('galeri') }}">Buka mading →</a></div><div class="cards">@forelse($madings as $m)<article class="content-card">@if($m->gambar_url)<img class="media-cover" src="{{ $m->gambar_url }}" alt="{{ $m->judul }}">@endif<span class="tag">{{ $m->kategori }}</span><h3>{{ $m->judul }}</h3><p>{{ Str::limit($m->isi,130) }}</p></article>@empty<article class="content-card"><h3>Ruang publikasi siswa</h3><p>Konten mading yang telah disetujui akan muncul di sini.</p></article>@endforelse</div></section>
@if($nearestProker)
<section class="section blue-panel">
    <div class="countdown" data-target="{{ $nearestProker->tanggal_mulai->format('Y-m-d').'T00:00:00' }}">
        <span class="eyebrow">MENUJU PROGRAM TERDEKAT</span>
        <h2>{{ $nearestProker->nama }}</h2>
        <div class="countdown-grid">
            <strong data-days>0</strong><strong data-hours>0</strong><strong data-minutes>0</strong><strong data-seconds>0</strong>
        </div>
        <small><span>Hari</span><span>Jam</span><span>Menit</span><span>Detik</span></small>
    </div>
</section>
@endif
<section class="section"><div class="section-head row-between"><div><span class="eyebrow">GALERI KEGIATAN</span><h2>Dokumentasi terbaru.</h2></div><a class="text-link" href="{{ route('galeri') }}">Lihat galeri →</a></div><div class="gallery-grid">@foreach($galeris as $galeri)<article class="gallery-item">@if($galeri->file_url)@if(strtolower(pathinfo($galeri->file, PATHINFO_EXTENSION)) === 'mp4')<video controls preload="metadata"><source src="{{ $galeri->file_url }}" type="video/mp4"></video>@else<img src="{{ $galeri->file_url }}" alt="{{ $galeri->judul }}">@endif@else<div class="media-placeholder">File dokumentasi tidak tersedia.</div>@endif<div><b>{{ $galeri->judul }}</b></div></article>@endforeach</div></section>
<section class="section">
    <div class="section-head row-between"><div><span class="eyebrow">SUARA SISWA</span><h2>Kesan, pesan, dan penilaian.</h2><p class="muted">Masukan untuk kegiatan, pelayanan, dan kinerja DPS.</p></div><a class="text-link" href="{{ route('event.form') }}">Kirim penilaian →</a></div>
    <div class="cards">
        @forelse($feedbacks as $item)
            <article class="content-card">
                <span class="tag">{{ $item->kategori ?: 'Kegiatan DPS' }}</span>
                <h3>{{ [1=>'Kurang Baik',2=>'Cukup Baik',3=>'Baik',4=>'Sangat Baik'][$item->rating] ?? 'Penilaian' }}</h3>
                @if($item->kesan)<p>{{ Str::limit($item->kesan,100) }}</p>@endif
                <p>{{ Str::limit($item->pesan,150) }}</p>
                <small class="muted">{{ $item->nama ?: 'Anonim' }} @if($item->event) · {{ $item->event->nama }} @endif</small>
            </article>
        @empty
            <article class="content-card"><h3>Suaramu dibutuhkan</h3><p>Belum ada penilaian yang dipublikasikan. Sampaikan masukan untuk membantu DPS berkembang.</p></article>
        @endforelse
    </div>
</section>
@include('public.partials.org-chart', ['pengurus' => $pengurus])
<section class="cta-band"><div><span class="eyebrow">SUARAMU BERARTI</span><h2>Ada hal yang perlu<br>kita benahi bersama?</h2></div><a class="btn white" href="{{ route('lapor') }}">Lapor DPS sekarang ↗</a></section>
@endsection
@push('scripts')
<script>
document.querySelectorAll('.countdown').forEach(function (component) {
    const target = new Date(component.dataset.target).getTime();
    function tick() {
        const distance = Math.max(0, target - Date.now());
        component.querySelector('[data-days]').textContent = Math.floor(distance / 86400000);
        component.querySelector('[data-hours]').textContent = Math.floor((distance % 86400000) / 3600000);
        component.querySelector('[data-minutes]').textContent = Math.floor((distance % 3600000) / 60000);
        component.querySelector('[data-seconds]').textContent = Math.floor((distance % 60000) / 1000);
    }
    tick();
    setInterval(tick, 1000);
});
</script>
@endpush
