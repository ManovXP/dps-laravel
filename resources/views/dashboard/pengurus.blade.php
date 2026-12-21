@extends('layouts.dashboard')
@section('title','Dashboard Pengurus')
@section('crumb','Beranda')
@section('content')
<div class="page-heading">
  <div><span class="eyebrow">WORKSPACE PENGURUS</span><h1>Dashboard Pengurus</h1><p>Selamat datang, {{ Auth::user()->name }}. Pantau kegiatan dan kelola kebutuhan organisasi dari satu tempat.</p></div>
  <a class="primary-btn" href="{{ route('mading.create') }}">＋ Buat Mading Baru</a>
</div>
<div class="stats-grid">
  <article class="stat-card"><span class="stat-icon">✉</span><div class="stat-label">Total Aspirasi</div><div class="stat-value">{{ $counts['aspirasi'] }}</div><div class="stat-note">Aspirasi yang masuk ke DPS</div></article>
  <article class="stat-card"><span class="stat-icon">◷</span><div class="stat-label">Perlu Ditindaklanjuti</div><div class="stat-value">{{ $counts['diproses'] }}</div><div class="stat-note">Aspirasi berstatus diproses</div></article>
  <article class="stat-card"><span class="stat-icon">▤</span><div class="stat-label">Mading Menunggu</div><div class="stat-value">{{ $counts['mading'] }}</div><div class="stat-note">Menunggu persetujuan Admin</div></article>
  <article class="stat-card"><span class="stat-icon">◇</span><div class="stat-label">Program Kerja</div><div class="stat-value">{{ $counts['proker'] }}</div><div class="stat-note">Program tersimpan di sistem</div></article>
</div>
<div class="content-grid">
  <section class="surface">
    <div class="surface-head"><div><h2>Aspirasi Terbaru</h2><p>Pantau laporan yang masuk dari siswa</p></div><a class="small-link" href="{{ route('aspirasi.index') }}">Lihat semua →</a></div>
    <div class="data-list">
      @forelse($aspirasis as $a)
      <div class="data-row"><div class="data-main"><b>{{ $a->kategori }} · {{ $a->kelas }}</b><small>{{ $a->submitted_at?->format('d M Y, H:i') ?? 'Tanggal tidak tersedia' }}</small></div><span class="pill {{ $a->status==='Disampaikan'?'green':($a->status==='Diproses'?'amber':'') }}">{{ $a->status }}</span></div>
      @empty<div class="empty-state">Belum ada aspirasi yang masuk.</div>@endforelse
    </div>
  </section>
  <section class="surface">
    <div class="surface-head"><div><h2>Akses Cepat</h2><p>Pintasan untuk pekerjaan harian</p></div></div>
    <div class="quick-grid">
      <a class="quick-link" href="{{ route('mading.create') }}"><span class="quick-icon">▤</span><b>Buat Mading</b><small>Ajukan konten baru</small></a>
      <a class="quick-link" href="{{ route('galeri.manage') }}"><span class="quick-icon">▧</span><b>Kelola Galeri</b><small>Dokumentasi kegiatan</small></a>
      <a class="quick-link" href="{{ route('proker.manage') }}"><span class="quick-icon">◇</span><b>Program Kerja</b><small>Kelola rencana kegiatan</small></a>
      <a class="quick-link" href="{{ route('aspirasi.index') }}"><span class="quick-icon">✉</span><b>Rekap Aspirasi</b><small>Proses dan ajukan rekap</small></a>
    </div>
  </section>
</div>
<div class="content-grid equal" style="margin-top:17px">
  <section class="surface"><div class="surface-head"><div><h2>Mading Saya</h2><p>Status konten yang baru dikelola</p></div><a class="small-link" href="{{ route('mading.create') }}">Tambah baru +</a></div>
    <div class="data-list">@forelse($madings as $m)<div class="data-row"><div class="data-main"><b>{{ $m->judul }}</b><small>{{ $m->kategori }}</small></div><span class="pill {{ $m->status==='terbit'?'green':($m->status==='ditolak'?'red':'amber') }}">{{ ucfirst($m->status) }}</span></div>@empty<div class="empty-state">Belum ada konten mading.</div>@endforelse</div>
  </section>
  <section class="surface"><div class="surface-head"><div><h2>Program Kerja Terbaru</h2><p>Daftar program yang tersimpan</p></div><a class="small-link" href="{{ route('proker.manage') }}">Kelola →</a></div>
    <div class="data-list">@forelse($prokers as $p)<div class="data-row"><div class="data-main"><b>{{ $p->nama }}</b><small>{{ $p->tanggal_mulai?->format('d M Y') ?? 'Jadwal belum ditentukan' }}</small></div><span class="pill {{ $p->is_published?'green':'' }}">{{ $p->is_published?'Publik':'Internal' }}</span></div>@empty<div class="empty-state">Belum ada program kerja.</div>@endforelse</div>
  </section>
</div>
@endsection