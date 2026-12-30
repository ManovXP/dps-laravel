<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard DPS') · SMAIT Nurul Fikri</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/site-components.css') }}">
  <link rel="icon" href="{{ asset('images/logo-dps.png') }}">
</head>
<body class="workspace-body">
<div class="workspace-shell">
  <aside class="sidebar" id="sidebar">
    <a class="side-brand" href="{{ route('home') }}">
      <span class="brand-emblem logo-frame">
        <img src="{{ asset('images/logo-dps.png') }}" alt="Logo DPS" onerror="this.style.display='none'">
        <span class="logo-fallback">DPS</span>
      </span>
      <span><b>DPS SMAIT NF</b><small>Student Representative</small></span>
    </a>
    <nav class="sidebar-nav" aria-label="Navigasi workspace">
    <div class="side-caption">MENU UTAMA</div>
    @php($role = Auth::user()->role)
    @if($role === 'admin')
      <a class="side-link {{ request()->routeIs('admin.index') ? 'active' : '' }}" href="{{ route('admin.index') }}"><span>⌂</span> Beranda</a>
      <a class="side-link {{ request()->routeIs('admin.mading') ? 'active' : '' }}" href="{{ route('admin.mading') }}"><span>▤</span> Persetujuan Mading</a>
      <a class="side-link {{ request()->routeIs('mading.index') ? 'active' : '' }}" href="{{ route('mading.index') }}"><span>▤</span> Daftar Mading</a>
      <a class="side-link {{ request()->routeIs('pembina.index') ? 'active' : '' }}" href="{{ route('pembina.index') }}"><span>✓</span> Persetujuan Rekap</a>
      <a class="side-link {{ request()->routeIs('pembina.riwayat') ? 'active' : '' }}" href="{{ route('pembina.riwayat') }}"><span>▤</span> Riwayat ACC</a>
      <a class="side-link {{ request()->routeIs('aspirasi.index') ? 'active' : '' }}" href="{{ route('aspirasi.index') }}"><span>✉</span> Penyampaian Aspirasi</a>
      <a class="side-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users') }}"><span>♙</span> Kelola Akun</a>
      <a class="side-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}" href="{{ route('admin.categories') }}"><span>▦</span> Kelola Kategori</a>
      <a class="side-link {{ request()->routeIs('proker.manage') ? 'active' : '' }}" href="{{ route('proker.manage') }}"><span>◇</span> Program Kerja</a>
      <a class="side-link {{ request()->routeIs('galeri.manage') ? 'active' : '' }}" href="{{ route('galeri.manage') }}"><span>▧</span> Kelola Galeri</a>
      <a class="side-link {{ request()->routeIs('admin.backup*') ? 'active' : '' }}" href="{{ route('admin.backup') }}"><span>◷</span> Backup Data</a>
      <a class="side-link {{ request()->routeIs('admin.activity') ? 'active' : '' }}" href="{{ route('admin.activity') }}"><span>◉</span> Log Aktivitas</a>
      <a class="side-link {{ request()->routeIs('events.manage') ? 'active' : '' }}" href="{{ route('events.manage') }}"><span>◇</span> Kelola Event</a>
      <a class="side-link {{ request()->routeIs('kesan-pesan.manage') ? 'active' : '' }}" href="{{ route('kesan-pesan.manage') }}"><span>✉</span> Moderasi Kesan</a>
      <a class="side-link {{ request()->routeIs('struktur.manage') ? 'active' : '' }}" href="{{ route('struktur.manage') }}"><span>♙</span> Struktur Pengurus</a>
    @elseif($role === 'pembina')
      <a class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>⌂</span> Beranda</a>
      <a class="side-link {{ request()->routeIs('pembina.index') ? 'active' : '' }}" href="{{ route('pembina.index') }}"><span>✓</span> Persetujuan Rekap</a>
      <a class="side-link {{ request()->routeIs('pembina.riwayat') ? 'active' : '' }}" href="{{ route('pembina.riwayat') }}"><span>▤</span> Riwayat ACC</a>
    @else
      <a class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>⌂</span> Beranda</a>
      <a class="side-link {{ request()->routeIs('mading.*') ? 'active' : '' }}" href="{{ route('mading.index') }}"><span>▤</span> Kelola Mading</a>
      <a class="side-link {{ request()->routeIs('galeri.manage') ? 'active' : '' }}" href="{{ route('galeri.manage') }}"><span>▧</span> Kelola Galeri</a>
      <a class="side-link {{ request()->routeIs('proker.manage') ? 'active' : '' }}" href="{{ route('proker.manage') }}"><span>◇</span> Program Kerja</a>
      <a class="side-link {{ request()->routeIs('aspirasi.index') ? 'active' : '' }}" href="{{ route('aspirasi.index') }}"><span>✉</span> Rekap Aspirasi</a>
      <a class="side-link {{ request()->routeIs('events.manage') ? 'active' : '' }}" href="{{ route('events.manage') }}"><span>◇</span> Kelola Event</a>
      <a class="side-link {{ request()->routeIs('kesan-pesan.manage') ? 'active' : '' }}" href="{{ route('kesan-pesan.manage') }}"><span>✉</span> Moderasi Kesan</a>
      <a class="side-link {{ request()->routeIs('struktur.manage') ? 'active' : '' }}" href="{{ route('struktur.manage') }}"><span>♙</span> Struktur Pengurus</a>
    @endif
    </nav>
    <div class="sidebar-bottom">
      <div class="profile-mini"><span class="avatar">{{ mb_strtoupper(mb_substr(Auth::user()->name,0,1)) }}</span><span><b>{{ Auth::user()->name }}</b><small>{{ Auth::user()->jabatan ?: ucfirst($role) }}</small></span></div>
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-link" type="submit"><span>↪</span> Keluar</button></form>
      <a class="back-public" href="{{ route('home') }}">← Kembali ke website publik</a>
    </div>
  </aside>
  <button class="sidebar-backdrop" type="button" aria-label="Tutup menu" tabindex="-1"></button>
  <main class="workspace-main">
    <header class="workspace-topbar">
      <button class="mobile-menu" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar">☰</button>
      <div class="breadcrumb">DPS Workspace <span>/</span> @yield('crumb','Beranda')</div>
      <div class="topbar-right"><span class="live-dot"></span><span>Workspace aktif</span><span class="top-avatar">{{ mb_strtoupper(mb_substr(Auth::user()->name,0,1)) }}</span></div>
    </header>
    @if(session('success'))<div class="notice success-notice">✓ {{ session('success') }}</div>@endif
    @if(session('error'))<div class="notice error-notice">! {{ session('error') }}</div>@endif
    @if($errors->any())<div class="notice error-notice">! {{ $errors->first() }}</div>@endif
    <div class="workspace-content">@yield('content')</div>
    <footer class="workspace-footer">© {{ date('Y') }} DPS SMAIT Nurul Fikri <span>•</span> Ruang kerja organisasi</footer>
  </main>
</div>
<script>
const sidebarToggle = document.querySelector('.mobile-menu');
const sidebarBackdrop = document.querySelector('.sidebar-backdrop');
const sidebar = document.querySelector('#sidebar');
function setSidebarOpen(open) {
  document.body.classList.toggle('sidebar-open', open);
  sidebarToggle.setAttribute('aria-expanded', String(open));
}
sidebarToggle.addEventListener('click', function () {
  setSidebarOpen(!document.body.classList.contains('sidebar-open'));
});
sidebarBackdrop.addEventListener('click', function () { setSidebarOpen(false); });
sidebar.querySelectorAll('a').forEach(function (link) {
  link.addEventListener('click', function () {
    if (window.matchMedia('(max-width: 700px)').matches) setSidebarOpen(false);
  });
});
document.addEventListener('keydown', function (event) {
  if (event.key === 'Escape') setSidebarOpen(false);
});
</script>
@stack('scripts')
</body></html>