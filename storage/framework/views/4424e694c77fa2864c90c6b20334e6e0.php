<?php $__env->startSection('title', 'Backup Data'); ?>
<?php $__env->startSection('content'); ?>
<section class="workspace">
    <div class="workspace-head">
        <span class="eyebrow">KEAMANAN DATA</span>
        <h1>Backup data sistem.</h1>
        <p class="muted">Buat salinan basis data secara manual.</p>
    </div>
    <div class="surface">
        <h2>Backup manual</h2>
        <p>File SQL akan dibuat pada folder <code>storage/app/backups</code>.</p>
        <form method="POST" action="<?php echo e(route('admin.backup.create')); ?>">
            <?php echo csrf_field(); ?>
            <button class="primary-btn" type="submit">+ Buat Backup Sekarang</button>
        </form>
    </div>
    <div class="surface" style="margin-top:16px">
        <h2>Riwayat backup</h2>
        <?php $__empty_1 = true; $__currentLoopData = $backups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="data-row">
                <div class="data-main">
                    <b><?php echo e($b->nama_file); ?></b>
                    <small><?php echo e(\Carbon\Carbon::parse($b->created_at)->format('d M Y H:i')); ?></small>
                </div>
                <span class="pill green"><?php echo e($b->status); ?></span>
                <a class="soft-btn" href="<?php echo e(route('admin.backup.download', $b->nama_file)); ?>">Unduh SQL</a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="muted">Belum ada riwayat backup.</p>
        <?php endif; ?>
        <?php echo e($backups->links()); ?>

    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\admin\backup.blade.php ENDPATH**/ ?>