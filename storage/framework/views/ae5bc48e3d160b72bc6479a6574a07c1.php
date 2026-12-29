
<?php $__env->startSection('title', 'Log Aktivitas'); ?>
<?php $__env->startSection('content'); ?>
<section class="workspace">
    <div class="workspace-head"><span class="eyebrow">AUDIT SISTEM</span><h1>Log aktivitas.</h1></div>
    <div class="surface">
        <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="data-row">
                <div class="data-main"><b><?php echo e($log->aktivitas); ?></b><small><?php echo e($log->detail ?: '-'); ?> · <?php echo e($log->created_at->format('d M Y H:i')); ?></small></div>
                <span class="pill"><?php echo e($log->user?->name ?: 'Sistem'); ?></span>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php echo e($logs->links()); ?>

    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\admin\activity-log.blade.php ENDPATH**/ ?>