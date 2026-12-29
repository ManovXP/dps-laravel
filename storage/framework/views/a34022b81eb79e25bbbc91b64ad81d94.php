<?php $__env->startSection('title', 'Kelola Event'); ?>
<?php $__env->startSection('content'); ?>
<section class="workspace">
    <div class="workspace-head"><span class="eyebrow">KEGIATAN</span><h1>Event DPS.</h1></div>
    <form class="surface" method="POST" action="<?php echo e(route('events.store')); ?>">
        <?php echo csrf_field(); ?>
        <label>Nama event<input name="nama" value="<?php echo e(old('nama')); ?>" required></label>
        <label>Tanggal<input type="date" name="tanggal" value="<?php echo e(old('tanggal')); ?>"></label>
        <label>Deskripsi<textarea name="deskripsi" rows="4"><?php echo e(old('deskripsi')); ?></textarea></label>
        <button class="primary-btn" type="submit">Tambah Event</button>
    </form>
    <div class="surface" style="margin-top:16px">
        <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="data-row">
                <div class="data-main"><b><?php echo e($event->nama); ?></b><small><?php echo e($event->tanggal?->format('d M Y')); ?></small></div>
                <details style="margin-top:10px"><summary class="soft-btn" style="display:inline-block;cursor:pointer">Edit Event</summary>
                    <form method="POST" action="<?php echo e(route('events.update',$event)); ?>" style="margin-top:12px">
                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                        <label>Nama event<input name="nama" value="<?php echo e($event->nama); ?>" required></label>
                        <label>Tanggal<input type="date" name="tanggal" value="<?php echo e($event->tanggal?->format('Y-m-d')); ?>"></label>
                        <label>Deskripsi<textarea name="deskripsi"><?php echo e($event->deskripsi); ?></textarea></label>
                        <button class="primary-btn">Simpan Perubahan</button>
                    </form>
                </details>
                <form method="POST" action="<?php echo e(route('events.destroy', $event)); ?>" style="margin-top:8px">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="danger-btn" type="submit" onclick="return confirm('Hapus event ini?')">Hapus</button>
                </form>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="muted">Belum ada event. Tambahkan event pertama melalui formulir di atas.</p>
        <?php endif; ?>
        <?php echo e($events->links()); ?>

    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\admin\events.blade.php ENDPATH**/ ?>