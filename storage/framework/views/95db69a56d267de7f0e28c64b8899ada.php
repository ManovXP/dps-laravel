<?php $__env->startSection('title','Dashboard Admin'); ?>
<?php $__env->startSection('crumb','Beranda'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading">
  <div><span class="eyebrow">ADMINISTRATOR DPS</span><h1>Dashboard Admin</h1><p>Kelola sistem, tinjau konten, dan pastikan seluruh proses organisasi berjalan tertib.</p></div>
  <a class="primary-btn" href="<?php echo e(route('admin.mading')); ?>">Tinjau Mading <span>→</span></a>
</div>
<div class="stats-grid">
  <article class="stat-card"><span class="stat-icon">✉</span><div class="stat-label">Total Aspirasi</div><div class="stat-value"><?php echo e($counts['aspirasi']); ?></div><div class="stat-note">Seluruh laporan yang diterima</div></article>
  <article class="stat-card"><span class="stat-icon">◷</span><div class="stat-label">Aspirasi Diproses</div><div class="stat-value"><?php echo e($counts['diproses']); ?></div><div class="stat-note">Dalam tahap tindak lanjut</div></article>
  <article class="stat-card"><span class="stat-icon">▤</span><div class="stat-label">Mading Menunggu</div><div class="stat-value"><?php echo e($counts['mading']); ?></div><div class="stat-note">Perlu keputusan Admin</div></article>
  <article class="stat-card"><span class="stat-icon">♙</span><div class="stat-label">Akun Pengguna</div><div class="stat-value"><?php echo e($users->count()); ?></div><div class="stat-note">Admin, Pengurus, dan Pembina</div></article>
</div>
<div class="content-grid">
  <section class="surface">
    <div class="surface-head"><div><h2>Mading Menunggu Persetujuan</h2><p>Tinjau konten sebelum ditampilkan ke publik</p></div><a class="small-link" href="<?php echo e(route('admin.mading')); ?>">Buka antrean →</a></div>
    <div class="data-list">
      <?php $__empty_1 = true; $__currentLoopData = $pendingMadings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="data-row"><div class="data-main"><b><?php echo e($m->judul); ?></b><small><?php echo e($m->kategori); ?> · <?php echo e($m->created_at?->format('d M Y')); ?></small></div><span class="pill amber">Menunggu</span></div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="empty-state">Tidak ada mading yang menunggu persetujuan.</div><?php endif; ?>
    </div>
  </section>
  <section class="surface">
    <div class="surface-head"><div><h2>Kelola Sistem</h2><p>Pintasan pengaturan administrator</p></div></div>
    <div class="quick-grid">
      <a class="quick-link" href="<?php echo e(route('admin.users')); ?>"><span class="quick-icon">♙</span><b>Akun Pengguna</b><small>Atur akun dan peran</small></a>
      <a class="quick-link" href="<?php echo e(route('admin.categories')); ?>"><span class="quick-icon">▦</span><b>Kategori Konten</b><small>Atur kategori sistem</small></a>
      <a class="quick-link" href="<?php echo e(route('proker.manage')); ?>"><span class="quick-icon">◇</span><b>Program Kerja</b><small>Kelola rencana kegiatan</small></a>
      <a class="quick-link" href="<?php echo e(route('galeri.manage')); ?>"><span class="quick-icon">▧</span><b>Kelola Galeri</b><small>Dokumentasi kegiatan</small></a>
      <a class="quick-link" href="<?php echo e(route('admin.backup')); ?>"><span class="quick-icon">◷</span><b>Backup Data</b><small>Cadangkan basis data</small></a>
      <a class="quick-link" href="<?php echo e(route('aspirasi.index')); ?>"><span class="quick-icon">✓</span><b>Hasil Aspirasi</b><small>Tinjau tindak lanjut</small></a>
    </div>
  </section>
</div>
<div class="content-grid equal" style="margin-top:17px">
  <section class="surface"><div class="surface-head"><div><h2>Aspirasi Terbaru</h2><p>Ringkasan laporan siswa</p></div><a class="small-link" href="<?php echo e(route('aspirasi.index')); ?>">Kelola →</a></div>
    <div class="data-list"><?php $__empty_1 = true; $__currentLoopData = $aspirasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="data-row"><div class="data-main"><b><?php echo e($a->kategori); ?> · <?php echo e($a->kelas); ?></b><small><?php echo e($a->submitted_at?->format('d M Y')); ?></small></div><span class="pill <?php echo e($a->status==='Disampaikan'?'green':($a->status==='Diproses'?'amber':'')); ?>"><?php echo e($a->status); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="empty-state">Belum ada aspirasi.</div><?php endif; ?></div>
  </section>
  <section class="surface"><div class="surface-head"><div><h2>Pengguna Terdaftar</h2><p>Pengguna yang memiliki akses ke workspace</p></div><a class="small-link" href="<?php echo e(route('admin.users')); ?>">Kelola akun →</a></div>
    <div class="data-list"><?php $__currentLoopData = $users->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="data-row"><div class="data-main"><b><?php echo e($u->name); ?></b><small><?php echo e($u->username); ?> · <?php echo e(ucfirst($u->role)); ?></small></div><span class="pill <?php echo e($u->is_active?'green':'red'); ?>"><?php echo e($u->is_active?'Aktif':'Nonaktif'); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
  </section>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views/dashboard/admin.blade.php ENDPATH**/ ?>