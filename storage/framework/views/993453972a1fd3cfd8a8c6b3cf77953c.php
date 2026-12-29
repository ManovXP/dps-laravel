
<?php $__env->startSection('title', 'Moderasi Kesan dan Pesan'); ?>
<?php $__env->startSection('content'); ?>
<section class="workspace">
    <div class="workspace-head"><span class="eyebrow">MODERASI</span><h1>Kesan dan pesan.</h1></div>
    <div class="surface">
        <?php $__empty_1 = true; $__currentLoopData = $feedback; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="data-row">
                <div class="data-main">
                    <?php ($ratingLabels = [1 => 'Kurang Baik', 2 => 'Cukup Baik', 3 => 'Baik', 4 => 'Sangat Baik']); ?>
                    <b><?php echo e($item->nama ?: 'Anonim'); ?> · <?php echo e($ratingLabels[$item->rating] ?? 'Penilaian'); ?></b>
                    <small>Kategori: <?php echo e($item->kategori ?: 'Kegiatan DPS'); ?></small>
                    <?php if($item->kesan): ?><small>Kesan: <?php echo e($item->kesan); ?></small><?php endif; ?>
                    <small><?php echo e($item->event?->nama); ?></small>
                    <p><?php echo e($item->pesan); ?></p>
                </div>
                <form method="POST" action="<?php echo e(route('kesan-pesan.toggle', $item)); ?>" style="display:inline">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <button class="soft-btn" type="submit"><?php echo e($item->is_approved ? 'Sembunyikan' : 'Setujui'); ?></button>
                </form>
                <form method="POST" action="<?php echo e(route('kesan-pesan.destroy', $item)); ?>" style="display:inline">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="danger-btn" type="submit">Hapus</button>
                </form>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="muted">Belum ada masukan.</p>
        <?php endif; ?>
        <?php echo e($feedback->links()); ?>

    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views/admin/kesan-pesan.blade.php ENDPATH**/ ?>