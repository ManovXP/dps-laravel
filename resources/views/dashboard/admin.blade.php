@extends('layouts.dashboard')
@section('title','Dashboard Admin')
@section('crumb','Beranda')
@section('content')
<div class="page-heading">
  <div><span class="eyebrow">ADMINISTRATOR DPS</span><h1>Dashboard Admin</h1><p>Kelola sistem, tinjau konten, dan pastikan seluruh proses organisasi berjalan tertib.</p></div>
  <a class="primary-btn" href="{{ route('admin.mading') }}">Tinjau Mading <span>→</span></a>
</div>
<div class="stats-grid">
  <article class="stat-card"><span class="stat-icon">✉</span><div class="stat-label">Total Aspirasi</div><div class="stat-value">{{ $counts['aspirasi'] }}</div><div class="stat-note">Seluruh laporan yang diterima</div></article>
  <article class="stat-card"><span class="stat-icon">◷</span><div class="stat-label">Aspirasi Diproses</div><div class="stat-value">{{ $counts['diproses'] }}</div><div class="stat-note">Dalam tahap tindak lanjut</div></article>
  <article class="stat-card"><span class="stat-icon">▤</span><div class="stat-label">Mading Menunggu</div><div class="stat-value">{{ $counts['mading'] }}</div><div class="stat-note">Perlu keputusan Admin</div></article>
  <article class="stat-card"><span class="stat-icon">♙</span><div class="stat-label">Akun Pengguna</div><div class="stat-value">{{ $users->count() }}</div><div class="stat-note">Admin, Pengurus, dan Pembina</div></article>
</div>
<div class="content-grid">
  <section class="surface">
    <div class="surface-head"><div><h2>Mading Menunggu Persetujuan</h2><p>Tinjau konten sebelum ditampilkan ke publik</p></div><a class="small-link" href="{{ route('admin.mading') }}">Buka antrean →</a></div>
    <div class="data-list">
      @forelse($pendingMadings as $m)
      <div class="data-row"><div class="data-main"><b>{{ $m->judul }}</b><small>{{ $m->kategori }} · {{ $m->created_at?->format('d M Y') }}</small></div><span class="pill amber">Menunggu</span></div>
      @empty<div class="empty-state">Tidak ada mading yang menunggu persetujuan.</div>@endforelse
    </div>
  </section>
  <section class="surface">
    <div class="surface-head"><div><h2>Kelola Sistem</h2><p>Pintasan pengaturan administrator</p></div></div>
    <div class="quick-grid">
      <a class="quick-link" href="{{ route('admin.users') }}"><span class="quick-icon">♙</span><b>Akun Pengguna</b><small>Atur akun dan peran</small></a>
      <a class="quick-link" href="{{ route('admin.categories') }}"><span class="quick-icon">▦</span><b>Kategori Konten</b><small>Atur kategori sistem</small></a>
      <a class="quick-link" href="{{ route('proker.manage') }}"><span class="quick-icon">◇</span><b>Program Kerja</b><small>Kelola rencana kegiatan</small></a>
      <a class="quick-link" href="{{ route('galeri.manage') }}"><span class="quick-icon">▧</span><b>Kelola Galeri</b><small>Dokumentasi kegiatan</small></a>
      <a class="quick-link" href="{{ route('admin.backup') }}"><span class="quick-icon">◷</span><b>Backup Data</b><small>Cadangkan basis data</small></a>
      <a class="quick-link" href="{{ route('aspirasi.index') }}"><span class="quick-icon">✓</span><b>Hasil Aspirasi</b><small>Tinjau tindak lanjut</small></a>
    </div>
  </section>
</div>
<div class="content-grid equal" style="margin-top:17px">
  <section class="surface"><div class="surface-head"><div><h2>Aspirasi Terbaru</h2><p>Ringkasan laporan siswa</p></div><a class="small-link" href="{{ route('aspirasi.index') }}">Kelola →</a></div>
    <div class="data-list">@forelse($aspirasis as $a)<div class="data-row"><div class="data-main"><b>{{ $a->kategori }} · {{ $a->kelas }}</b><small>{{ $a->submitted_at?->format('d M Y') }}</small></div><span class="pill {{ $a->status==='Disampaikan'?'green':($a->status==='Diproses'?'amber':'') }}">{{ $a->status }}</span></div>@empty<div class="empty-state">Belum ada aspirasi.</div>@endforelse</div>
  </section>
  <section class="surface"><div class="surface-head"><div><h2>Pengguna Terdaftar</h2><p>Pengguna yang memiliki akses ke workspace</p></div><a class="small-link" href="{{ route('admin.users') }}">Kelola akun →</a></div>
    <div class="data-list">@foreach($users->take(5) as $u)<div class="data-row"><div class="data-main"><b>{{ $u->name }}</b><small>{{ $u->username }} · {{ ucfirst($u->role) }}</small></div><span class="pill {{ $u->is_active?'green':'red' }}">{{ $u->is_active?'Aktif':'Nonaktif' }}</span></div>@endforeach</div>
  </section>
</div>
@endsection