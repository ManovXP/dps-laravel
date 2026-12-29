<?php $__env->startSection('title', 'Mading Saya'); ?>

<?php $__env->startSection('content'); ?>
<section class="workspace">
    <div class="page-heading">
        <div>
            <span class="eyebrow">PUBLIKASI</span>
            <h1>Mading Saya</h1>
            <p class="muted">Kelola draft, revisi, dan publikasi mading.</p>
        </div>
        <a class="primary-btn" href="<?php echo e(route('mading.create')); ?>">+ Buat Mading</a>
    </div>

    <div class="surface">
        <?php $__empty_1 = true; $__currentLoopData = $madings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mading): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="data-row" style="gap:16px;align-items:flex-start">
                <?php if($mading->gambar): ?><img src="<?php echo e(asset("storage/".$mading->gambar)); ?>" alt="<?php echo e($mading->judul); ?>" style="width:120px;height:90px;object-fit:cover;border-radius:10px"><?php endif; ?>
                <div class="data-main">
                    <b><?php echo e($mading->judul); ?></b>
                    <small><?php echo e(ucfirst($mading->status)); ?> · <?php echo e($mading->kategori); ?></small>
                    <?php if($mading->rejection_note): ?>
                        <small class="warning-text">Catatan: <?php echo e($mading->rejection_note); ?></small>
                    <?php endif; ?>
                </div>
                <?php if(in_array($mading->status, ['draft', 'ditolak'], true)): ?>
                    <div>
                        <a class="soft-btn" href="<?php echo e(route('mading.edit', $mading)); ?>">Edit / Ajukan Ulang</a>
                        <form method="POST" action="<?php echo e(route('mading.destroy', $mading)); ?>" style="display:inline">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="danger-btn" type="submit">Hapus</button>
                        </form>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="muted">Belum ada konten mading. Klik “Buat Mading” untuk mulai.</p>
        <?php endif; ?>
    </div>
    <?php echo e($madings->links()); ?>

</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\mading\index.blade.php ENDPATH**/ ?>