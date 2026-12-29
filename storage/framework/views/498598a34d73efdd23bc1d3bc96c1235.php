<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title><?php echo $__env->yieldContent('title', 'Dashboard DPS'); ?> · SMAIT Nurul Fikri</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/dashboard.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/site-components.css')); ?>">
  <link rel="icon" href="<?php echo e(asset('images/logo-dps.png')); ?>">
</head>
<body class="workspace-body">
<div class="workspace-shell">
  <aside class="sidebar" id="sidebar">
    <a class="side-brand" href="<?php echo e(route('home')); ?>">
      <span class="brand-emblem logo-frame">
        <img src="<?php echo e(asset('images/logo-dps.png')); ?>" alt="Logo DPS" onerror="this.style.display='none'">
        <span class="logo-fallback">DPS</span>
      </span>
      <span><b>DPS SMAIT NF</b><small>Student Representative</small></span>
    </a>
    <div class="side-caption">MENU UTAMA</div>
    <?php ($role = Auth::user()->role); ?>
    <?php if($role === 'admin'): ?>
      <a class="side-link <?php echo e(request()->routeIs('admin.index') ? 'active' : ''); ?>" href="<?php echo e(route('admin.index')); ?>"><span>⌂</span> Beranda</a>
      <a class="side-link <?php echo e(request()->routeIs('admin.mading') ? 'active' : ''); ?>" href="<?php echo e(route('admin.mading')); ?>"><span>▤</span> Persetujuan Mading</a>
      <a class="side-link <?php echo e(request()->routeIs('mading.index') ? 'active' : ''); ?>" href="<?php echo e(route('mading.index')); ?>"><span>▤</span> Daftar Mading</a>
      <a class="side-link <?php echo e(request()->routeIs('pembina.index') ? 'active' : ''); ?>" href="<?php echo e(route('pembina.index')); ?>"><span>✓</span> Persetujuan Rekap</a>
      <a class="side-link <?php echo e(request()->routeIs('pembina.riwayat') ? 'active' : ''); ?>" href="<?php echo e(route('pembina.riwayat')); ?>"><span>▤</span> Riwayat ACC</a>
      <a class="side-link <?php echo e(request()->routeIs('aspirasi.index') ? 'active' : ''); ?>" href="<?php echo e(route('aspirasi.index')); ?>"><span>✉</span> Penyampaian Aspirasi</a>
      <a class="side-link <?php echo e(request()->routeIs('admin.users*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.users')); ?>"><span>♙</span> Kelola Akun</a>
      <a class="side-link <?php echo e(request()->routeIs('admin.categories*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.categories')); ?>"><span>▦</span> Kelola Kategori</a>
      <a class="side-link <?php echo e(request()->routeIs('proker.manage') ? 'active' : ''); ?>" href="<?php echo e(route('proker.manage')); ?>"><span>◇</span> Program Kerja</a>
      <a class="side-link <?php echo e(request()->routeIs('galeri.manage') ? 'active' : ''); ?>" href="<?php echo e(route('galeri.manage')); ?>"><span>▧</span> Kelola Galeri</a>
      <a class="side-link <?php echo e(request()->routeIs('admin.backup*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.backup')); ?>"><span>◷</span> Backup Data</a>
      <a class="side-link <?php echo e(request()->routeIs('admin.activity') ? 'active' : ''); ?>" href="<?php echo e(route('admin.activity')); ?>"><span>◉</span> Log Aktivitas</a>
      <a class="side-link <?php echo e(request()->routeIs('events.manage') ? 'active' : ''); ?>" href="<?php echo e(route('events.manage')); ?>"><span>◇</span> Kelola Event</a>
      <a class="side-link <?php echo e(request()->routeIs('kesan-pesan.manage') ? 'active' : ''); ?>" href="<?php echo e(route('kesan-pesan.manage')); ?>"><span>✉</span> Moderasi Kesan</a>
      <a class="side-link <?php echo e(request()->routeIs('struktur.manage') ? 'active' : ''); ?>" href="<?php echo e(route('struktur.manage')); ?>"><span>♙</span> Struktur Pengurus</a>
    <?php elseif($role === 'pembina'): ?>
      <a class="side-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>"><span>⌂</span> Beranda</a>
      <a class="side-link <?php echo e(request()->routeIs('pembina.index') ? 'active' : ''); ?>" href="<?php echo e(route('pembina.index')); ?>"><span>✓</span> Persetujuan Rekap</a>
      <a class="side-link <?php echo e(request()->routeIs('pembina.riwayat') ? 'active' : ''); ?>" href="<?php echo e(route('pembina.riwayat')); ?>"><span>▤</span> Riwayat ACC</a>
    <?php else: ?>
      <a class="side-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>"><span>⌂</span> Beranda</a>
      <a class="side-link <?php echo e(request()->routeIs('mading.*') ? 'active' : ''); ?>" href="<?php echo e(route('mading.index')); ?>"><span>▤</span> Kelola Mading</a>
      <a class="side-link <?php echo e(request()->routeIs('galeri.manage') ? 'active' : ''); ?>" href="<?php echo e(route('galeri.manage')); ?>"><span>▧</span> Kelola Galeri</a>
      <a class="side-link <?php echo e(request()->routeIs('proker.manage') ? 'active' : ''); ?>" href="<?php echo e(route('proker.manage')); ?>"><span>◇</span> Program Kerja</a>
      <a class="side-link <?php echo e(request()->routeIs('aspirasi.index') ? 'active' : ''); ?>" href="<?php echo e(route('aspirasi.index')); ?>"><span>✉</span> Rekap Aspirasi</a>
      <a class="side-link <?php echo e(request()->routeIs('events.manage') ? 'active' : ''); ?>" href="<?php echo e(route('events.manage')); ?>"><span>◇</span> Kelola Event</a>
      <a class="side-link <?php echo e(request()->routeIs('kesan-pesan.manage') ? 'active' : ''); ?>" href="<?php echo e(route('kesan-pesan.manage')); ?>"><span>✉</span> Moderasi Kesan</a>
      <a class="side-link <?php echo e(request()->routeIs('struktur.manage') ? 'active' : ''); ?>" href="<?php echo e(route('struktur.manage')); ?>"><span>♙</span> Struktur Pengurus</a>
    <?php endif; ?>
    <div class="sidebar-bottom">
      <div class="profile-mini"><span class="avatar"><?php echo e(mb_strtoupper(mb_substr(Auth::user()->name,0,1))); ?></span><span><b><?php echo e(Auth::user()->name); ?></b><small><?php echo e(Auth::user()->jabatan ?: ucfirst($role)); ?></small></span></div>
      <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="logout-link" type="submit"><span>↪</span> Keluar</button></form>
      <a class="back-public" href="<?php echo e(route('home')); ?>">← Kembali ke website publik</a>
    </div>
  </aside>
  <main class="workspace-main">
    <header class="workspace-topbar">
      <button class="mobile-menu" type="button" onclick="document.body.classList.toggle('sidebar-open')" aria-label="Buka menu">☰</button>
      <div class="breadcrumb">DPS Workspace <span>/</span> <?php echo $__env->yieldContent('crumb','Beranda'); ?></div>
      <div class="topbar-right"><span class="live-dot"></span><span>Workspace aktif</span><span class="top-avatar"><?php echo e(mb_strtoupper(mb_substr(Auth::user()->name,0,1))); ?></span></div>
    </header>
    <?php if(session('success')): ?><div class="notice success-notice">✓ <?php echo e(session('success')); ?></div><?php endif; ?>
    <?php if(session('error')): ?><div class="notice error-notice">! <?php echo e(session('error')); ?></div><?php endif; ?>
    <?php if($errors->any()): ?><div class="notice error-notice">! <?php echo e($errors->first()); ?></div><?php endif; ?>
    <div class="workspace-content"><?php echo $__env->yieldContent('content'); ?></div>
    <footer class="workspace-footer">© <?php echo e(date('Y')); ?> DPS SMAIT Nurul Fikri <span>•</span> Ruang kerja organisasi</footer>
  </main>
</div>
<script>
document.addEventListener('click', function(e) {
  if (document.body.classList.contains('sidebar-open') && !e.target.closest('#sidebar') && !e.target.closest('.mobile-menu')) document.body.classList.remove('sidebar-open');
});
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body></html><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>