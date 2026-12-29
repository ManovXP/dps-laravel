@extends('layouts.app')
@section('title','Program Kerja · DPS')
@section('content')
<section class="page-hero"><span class="eyebrow">AGENDA & PROGRAM</span><h1>Program kerja<br><em>dan langkah kami.</em></h1><p>Kenali program yang dirancang untuk membawa manfaat bagi lingkungan sekolah.</p></section>
@if($nearestProker)
<section class="section blue-panel"><div class="countdown" data-target="{{ $nearestProker->tanggal_mulai->format('Y-m-d').'T00:00:00' }}"><span class="eyebrow">MENUJU PROGRAM TERDEKAT</span><h2>{{ $nearestProker->nama }}</h2><div class="countdown-grid"><strong data-days>0</strong><strong data-hours>0</strong><strong data-minutes>0</strong><strong data-seconds>0</strong></div><div class="countdown-labels"><span>Hari</span><span>Jam</span><span>Menit</span><span>Detik</span></div></div></section>
@endif
<section class="section"><div class="cards">@forelse($prokers as $p)<article class="content-card">@if($p->dokumentasi)<img class="media-cover" src="{{ asset('storage/'.$p->dokumentasi) }}" alt="{{ $p->nama }}">@endif<span class="tag">PROGRAM DPS</span><h3>{{ $p->nama }}</h3><p>{{ $p->latar_belakang }}</p><b>Tujuan</b><p>{{ $p->tujuan }}</p><p>{{ $p->deskripsi }}</p>@if($p->tanggal_mulai)<small class="muted">{{ $p->tanggal_mulai->format('d M Y') }} @if($p->tanggal_selesai) — {{ $p->tanggal_selesai->format('d M Y') }} @endif</small>@endif</article>@empty<div class="empty-state">Belum ada program kerja yang dipublikasikan.</div>@endforelse</div></section>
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
    tick(); setInterval(tick, 1000);
});
</script>
@endpush
