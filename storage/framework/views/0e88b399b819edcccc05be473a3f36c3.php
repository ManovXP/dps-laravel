<?php $__env->startSection('title', $mading->exists ? 'Edit Mading' : 'Buat Mading'); ?>

<?php $__env->startSection('content'); ?>
<section class="narrow-section">
    <span class="eyebrow">PUBLIKASI DPS</span>
    <h1><?php echo e($mading->exists ? 'Edit konten' : 'Buat konten'); ?><br><em>mading online.</em></h1>
    <form class="form-card" method="POST" enctype="multipart/form-data"
        action="<?php echo e($mading->exists ? route('mading.update', $mading) : route('mading.store')); ?>">
        <?php echo csrf_field(); ?>
        <?php if($mading->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
        <label>Judul
            <input name="judul" value="<?php echo e(old('judul', $mading->judul)); ?>" required maxlength="180">
            <?php $__errorArgs = ['judul'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error-text"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </label>
        <label>Kategori
            <select name="kategori" required>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c); ?>" <?php if(old('kategori', $mading->kategori) === $c): echo 'selected'; endif; ?>><?php echo e($c); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['kategori'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error-text"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </label>
        <label>Isi konten
            <textarea name="isi" rows="8" required><?php echo e(old('isi', $mading->isi)); ?></textarea>
            <?php $__errorArgs = ['isi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error-text"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </label>
        <?php if($mading->gambar): ?><img src="<?php echo e(asset('storage/'.$mading->gambar)); ?>" alt="Gambar mading saat ini" style="max-width:100%;max-height:240px;object-fit:contain;border-radius:12px"><?php endif; ?>
        <label>Gambar (opsional)
            <input type="file" name="gambar" accept="image/png,image/jpeg,image/webp">
            <small class="muted">JPG/PNG/WebP, maksimal 5 MB.</small>
            <?php $__errorArgs = ['gambar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error-text"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </label>
        <button class="btn primary" type="submit">Ajukan ke Admin</button>
        <button class="soft-btn" type="submit" name="save_draft" value="1">Simpan sebagai Draft</button>
    </form>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\mading\form.blade.php ENDPATH**/ ?>