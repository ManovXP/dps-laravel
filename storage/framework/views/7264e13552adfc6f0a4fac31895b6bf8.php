<?php $__env->startSection('title','Dashboard Pengurus'); ?>
<?php $__env->startSection('crumb','Beranda'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading">
  <div><span class="eyebrow">WORKSPACE PENGURUS</span><h1>Dashboard Pengurus</h1><p>Selamat datang, <?php echo e(Auth::user()->name); ?>. Pantau kegiatan dan kelola kebutuhan organisasi dari satu tempat.</p></div>
  <a class="primary-btn" href="<?php echo e(route('mading.create')); ?>">＋ Buat Mading Baru</a>
</div>
<div class="stats-grid">
  <article class="stat-card"><span class="stat-icon">✉</span><div class="stat-label">Total Aspirasi</div><div class="stat-value"><?php echo e($counts['aspirasi']); ?></div><div class="stat-note">Aspirasi yang masuk ke DPS</div></article>
  <article class="stat-card"><span class="stat-icon">◷</span><div class="stat-label">Perlu Ditindaklanjuti</div><div class="stat-value"><?php echo e($counts['diproses']); ?></div><div class="stat-note">Aspirasi berstatus diproses</div></article>
  <article class="stat-card"><span class="stat-icon">▤</span><div class="stat-label">Mading Menunggu</div><div class="stat-value"><?php echo e($counts['mading']); ?></div><div class="stat-note">Menunggu persetujuan Admin</div></article>
  <article class="stat-card"><span class="stat-icon">◇</span><div class="stat-label">Program Kerja</div><div class="stat-value"><?php echo e($counts['proker']); ?></div><div class="stat-note">Program tersimpan di sistem</div></article>
</div>
<div class="content-grid">
  <section class="surface">
    <div class="surface-head"><div><h2>Aspirasi Terbaru</h2><p>Pantau laporan yang masuk dari siswa</p></div><a class="small-link" href="<?php echo e(route('aspirasi.index')); ?>">Lihat semua →</a></div>
    <div class="data-list">
      <?php $__empty_1 = true; $__currentLoopData = $aspirasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="data-row"><div class="data-main"><b><?php echo e($a->kategori); ?> · <?php echo e($a->kelas); ?></b><small><?php echo e($a->submitted_at?->format('d M Y, H:i') ?? 'Tanggal tidak tersedia'); ?></small></div><span class="pill <?php echo e($a->status==='Disampaikan'?'green':($a->status==='Diproses'?'amber':'')); ?>"><?php echo e($a->status); ?></span></div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="empty-state">Belum ada aspirasi yang masuk.</div><?php endif; ?>
    </div>
  </section>
  <section class="surface">
    <div class="surface-head"><div><h2>Akses Cepat</h2><p>Pintasan untuk pekerjaan harian</p></div></div>
    <div class="quick-grid">
      <a class="quick-link" href="<?php echo e(route('mading.create')); ?>"><span class="quick-icon">▤</span><b>Buat Mading</b><small>Ajukan konten baru</small></a>
      <a class="quick-link" href="<?php echo e(route('galeri.manage')); ?>"><span class="quick-icon">▧</span><b>Kelola Galeri</b><small>Dokumentasi kegiatan</small></a>
      <a class="quick-link" href="<?php echo e(route('proker.manage')); ?>"><span class="quick-icon">◇</span><b>Program Kerja</b><small>Kelola rencana kegiatan</small></a>
      <a class="quick-link" href="<?php echo e(route('aspirasi.index')); ?>"><span class="quick-icon">✉</span><b>Rekap Aspirasi</b><small>Proses dan ajukan rekap</small></a>
    </div>
  </section>
</div>
<div class="content-grid equal" style="margin-top:17px">
  <section class="surface"><div class="surface-head"><div><h2>Mading Saya</h2><p>Status konten yang baru dikelola</p></div><a class="small-link" href="<?php echo e(route('mading.create')); ?>">Tambah baru +</a></div>
    <div class="data-list"><?php $__empty_1 = true; $__currentLoopData = $madings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="data-row"><div class="data-main"><b><?php echo e($m->judul); ?></b><small><?php echo e($m->kategori); ?></small></div><span class="pill <?php echo e($m->status==='terbit'?'green':($m->status==='ditolak'?'red':'amber')); ?>"><?php echo e(ucfirst($m->status)); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="empty-state">Belum ada konten mading.</div><?php endif; ?></div>
  </section>
  <section class="surface"><div class="surface-head"><div><h2>Program Kerja Terbaru</h2><p>Daftar program yang tersimpan</p></div><a class="small-link" href="<?php echo e(route('proker.manage')); ?>">Kelola →</a></div>
    <div class="data-list"><?php $__empty_1 = true; $__currentLoopData = $prokers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="data-row"><div class="data-main"><b><?php echo e($p->nama); ?></b><small><?php echo e($p->tanggal_mulai?->format('d M Y') ?? 'Jadwal belum ditentukan'); ?></small></div><span class="pill <?php echo e($p->is_published?'green':''); ?>"><?php echo e($p->is_published?'Publik':'Internal'); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="empty-state">Belum ada program kerja.</div><?php endif; ?></div>
  </section>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\dashboard\pengurus.blade.php ENDPATH**/ ?>