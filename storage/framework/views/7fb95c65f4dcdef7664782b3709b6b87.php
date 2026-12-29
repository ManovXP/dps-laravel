<div class="photo-cropper-field" data-photo-cropper>
    <span class="photo-cropper-label">Foto pengurus</span>
    <div class="photo-cropper-frame">
        <canvas width="300" height="300" data-crop-canvas aria-label="Pratinjau crop foto pengurus"></canvas>
        <?php if($person?->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($person->foto)): ?>
            <img class="photo-cropper-current"
                src="<?php echo e(asset('storage/' . ltrim($person->foto, '/'))); ?>" alt="Foto <?php echo e($person->nama); ?>">
        <?php else: ?>
            <span class="photo-cropper-placeholder">Pilih foto</span>
        <?php endif; ?>
    </div>
    <label>Pilih foto
        <input type="file" name="foto" accept="image/png,image/jpeg,image/webp" data-crop-source
            aria-label="Pilih foto pengurus untuk dipotong">
    </label>
    <label>Zoom
        <input type="range" min="1" max="3" step="0.01" value="1" data-crop-zoom disabled
            aria-label="Perbesar atau perkecil foto">
    </label>
    <small class="muted">Geser foto di dalam lingkaran untuk mengatur posisi. Foto dipotong persegi 1:1.</small>
    <small data-crop-error role="alert"></small>
    <?php if($showCropError ?? false): ?>
        <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error-text"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <?php endif; ?>
</div>
<?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\admin\partials\photo-cropper.blade.php ENDPATH**/ ?>