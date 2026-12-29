

<?php $__env->startSection('title', $mading->judul); ?>

<?php $__env->startSection('content'); ?>
<article class="article-detail">
    <span class="tag"><?php echo e($mading->kategori); ?></span>
    <h1><?php echo e($mading->judul); ?></h1>
    <small class="muted"><?php echo e($mading->published_at?->format('d M Y')); ?></small>
    <?php if($mading->gambar): ?>
        <img src="<?php echo e(asset('storage/'.$mading->gambar)); ?>" alt="<?php echo e($mading->judul); ?>">
    <?php endif; ?>
    <div class="article-content"><?php echo nl2br(e($mading->isi)); ?></div>
</article>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\public\mading-detail.blade.php ENDPATH**/ ?>