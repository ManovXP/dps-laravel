<?php $__env->startSection('title', 'Kategori Konten'); ?>
<?php $__env->startSection('content'); ?>
<section class="workspace">
    <div class="workspace-head">
        <span class="eyebrow">PENGATURAN SISTEM</span>
        <h1>Kategori konten.</h1>
    </div>

    <form class="surface" method="POST" action="<?php echo e(route('admin.categories.save')); ?>">
        <?php echo csrf_field(); ?>
        <h2>Tambah kategori</h2>
        <label>Jenis
            <select name="jenis">
                <option value="aspirasi" <?php if(old('jenis') === 'aspirasi'): echo 'selected'; endif; ?>>Kategori Aspirasi</option>
                <option value="mading" <?php if(old('jenis') === 'mading'): echo 'selected'; endif; ?>>Kategori Mading</option>
            </select>
        </label>
        <label>Nama kategori
            <input name="nama" value="<?php echo e(old('nama')); ?>" required>
            <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error-text"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </label>
        <button class="primary-btn" type="submit">Tambah Kategori</button>
    </form>

    <div class="surface" style="margin-top:16px">
        <h2>Daftar kategori</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nama</th><th>Jenis</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <input form="cat-update-<?php echo e($c->id); ?>" name="nama" value="<?php echo e($c->nama); ?>" required>
                        </td>
                        <td>
                                <select form="cat-update-<?php echo e($c->id); ?>" name="jenis">
                                    <option value="aspirasi" <?php if($c->jenis === 'aspirasi'): echo 'selected'; endif; ?>>Aspirasi</option>
                                    <option value="mading" <?php if($c->jenis === 'mading'): echo 'selected'; endif; ?>>Mading</option>
                                </select>
                        </td>
                        <td>
                            <form id="cat-update-<?php echo e($c->id); ?>" method="POST" action="<?php echo e(route('admin.categories.update', $c->id)); ?>" style="display:inline">
                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                <button class="soft-btn" type="submit">Simpan</button>
                            </form>
                            <form method="POST" action="<?php echo e(route('admin.categories.delete', $c->id)); ?>" style="display:inline">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="danger-btn" type="submit" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views/admin/categories.blade.php ENDPATH**/ ?>