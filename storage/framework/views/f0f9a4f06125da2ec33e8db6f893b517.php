<?php $__env->startSection('title','Dashboard Pembina'); ?>
<?php $__env->startSection('crumb','Persetujuan Rekap'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading">
  <div><span class="eyebrow">RUANG PEMBINA</span><h1>Persetujuan Rekap Aspirasi</h1><p>Periksa rangkuman yang diajukan Pengurus. Berikan persetujuan atau catatan revisi sebelum tindak lanjut dipublikasikan.</p></div>
</div>
<div class="stats-grid">
  <article class="stat-card"><span class="stat-icon">◷</span><div class="stat-label">Menunggu Tinjauan</div><div class="stat-value"><?php echo e($pendingCount); ?></div><div class="stat-note">Rekap yang perlu diperiksa</div></article>
  <article class="stat-card"><span class="stat-icon">✓</span><div class="stat-label">Telah Disetujui</div><div class="stat-value"><?php echo e($approvedCount); ?></div><div class="stat-note">Rekap sudah mendapat ACC</div></article>
  <article class="stat-card"><span class="stat-icon">↻</span><div class="stat-label">Perlu Revisi</div><div class="stat-value"><?php echo e($revisionCount); ?></div><div class="stat-note">Menunggu perbaikan Pengurus</div></article>
  <article class="stat-card"><span class="stat-icon">▣</span><div class="stat-label">Disampaikan</div><div class="stat-value"><?php echo e($deliveredCount); ?></div><div class="stat-note">Tindak lanjut telah dipublikasikan</div></article>
</div>
<div class="surface">
  <div class="surface-head"><div><h2>Rekap Menunggu Persetujuan</h2><p>Pastikan isi rekap sudah jelas dan sesuai aspirasi yang diterima</p></div><span class="pill amber"><?php echo e($pendingCount); ?> antrean</span></div>
  <?php $__empty_1 = true; $__currentLoopData = $aspirasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <article class="review-card">
      <div class="surface-head"><div><span class="pill"><?php echo e($a->kategori); ?></span><h2><?php echo e($a->kelas); ?></h2><small style="color:#98a5b6;font-size:9px">Diajukan <?php echo e($a->rekap_submitted_at?->format('d M Y, H:i') ?? '—'); ?></small></div><span class="pill amber">Menunggu ACC</span></div>
      <p><b>Isi aspirasi</b><br><?php echo e($a->isi); ?></p>
      <div class="quote"><b style="display:block;margin-bottom:5px;color:#365273">Rangkuman dari Pengurus</b><?php echo e($a->rekap ?: 'Belum ada catatan rekap khusus.'); ?></div>
      <?php if($a->revision_note): ?><p class="warning-text">Catatan revisi sebelumnya: <?php echo e($a->revision_note); ?></p><?php endif; ?>
      <form method="POST" action="<?php echo e(route('pembina.approve',$a)); ?>" class="inline-form"><?php echo csrf_field(); ?><input type="hidden" name="aksi" value="acc"><button class="primary-btn">✓ Setujui Rekap</button></form>
      <form method="POST" action="<?php echo e(route('pembina.approve',$a)); ?>" class="reject-form"><?php echo csrf_field(); ?><input type="hidden" name="aksi" value="tolak"><input name="catatan" placeholder="Tuliskan catatan revisi jika perlu..." required><button class="danger-btn">Minta Revisi</button></form>
    </article>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="empty-state">Tidak ada rekap yang menunggu persetujuan saat ini. Terima kasih sudah meninjau.</div>
  <?php endif; ?>
  <div style="margin-top:15px"><?php echo e($aspirasis->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\pembina\index.blade.php ENDPATH**/ ?>