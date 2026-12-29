<?php $__env->startSection('title','Riwayat ACC'); ?>
<?php $__env->startSection('crumb','Riwayat ACC'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading"><div><span class="eyebrow">ARSIP PERSETUJUAN</span><h1>Riwayat ACC & Revisi</h1><p>Daftar rekap aspirasi yang sudah ditinjau Pembina, baik disetujui maupun dikembalikan untuk revisi.</p></div></div>
<div class="surface">
  <div class="surface-head"><div><h2>Riwayat Peninjauan</h2><p>Catatan keputusan Pembina</p></div></div>
  <div class="table-wrap"><table><thead><tr><th>Rekap / Kelas</th><th>Kategori</th><th>Tanggal Diajukan</th><th>Keputusan</th><th>Keterangan</th></tr></thead><tbody>
  <?php $__empty_1 = true; $__currentLoopData = $aspirasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr><td><b><?php echo e($a->kelas); ?></b><br><span style="color:#94a2b5"><?php echo e(\Illuminate\Support\Str::limit($a->rekap,65)); ?></span></td><td><?php echo e($a->kategori); ?></td><td><?php echo e($a->rekap_submitted_at?->format('d M Y') ?? '—'); ?></td><td><?php if($a->approved_at): ?><span class="pill green">Di-ACC</span><?php else: ?><span class="pill red">Perlu Revisi</span><?php endif; ?></td><td><?php echo e($a->revision_note ?: 'Rekap telah disetujui Pembina.'); ?></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5"><div class="empty-state">Belum ada riwayat peninjauan.</div></td></tr><?php endif; ?>
  </tbody></table></div>
  <div style="margin-top:15px"><?php echo e($aspirasis->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\pembina\history.blade.php ENDPATH**/ ?>