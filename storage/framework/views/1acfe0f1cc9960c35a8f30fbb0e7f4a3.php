 <?php $__env->startSection('title','Lapor DPS · Aspirasi Siswa'); ?> <?php $__env->startSection('content'); ?><section class="form-shell"><div class="form-intro"><span class="eyebrow">RUANG ASPIRASI</span><h1>Suaramu punya<br><em>arti dan dampak.</em></h1><p>Sampaikan aspirasi, masukan, atau laporan kepada DPS. Formulir ini tidak meminta nama dan dapat dikirim tanpa login.</p><div class="privacy-note">♢ <span><b>Anonim untuk publik dan panitia.</b><br>Data yang diminta hanya kelas, kategori, dan isi aspirasi.</span></div></div><form class="form-card" method="POST" action="<?php echo e(route('aspirasi.submit')); ?>">
    <?php echo csrf_field(); ?>
    <h2>Formulir Lapor DPS</h2>
    <p class="muted">Isi dengan jelas agar aspirasi dapat ditindaklanjuti.</p>
    <label>Kelas
        <select name="kelas" required>
            <option value="">Pilih kelas</option>
            <?php $__currentLoopData = ['X A','X B','X C','XI A','XI B','XI C','XII A','XII B','XII C']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k); ?>" <?php if(old('kelas') === $k): echo 'selected'; endif; ?>><?php echo e($k); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['kelas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error-text"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </label>
    <label>Kategori laporan
        <select name="kategori" required>
            <option value="">Pilih kategori</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($c); ?>" <?php if(old('kategori') === $c): echo 'selected'; endif; ?>><?php echo e($c); ?></option>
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
    <label>Isi aspirasi / laporan
        <textarea name="isi" rows="6" minlength="10" maxlength="5000" placeholder="Tuliskan aspirasi atau laporanmu secara jelas dan santun..." required><?php echo e(old('isi')); ?></textarea>
        <?php $__errorArgs = ['isi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error-text"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </label>
    <div class="form-hint">Pastikan isi laporan tidak memuat data pribadi orang lain.</div>
    <button class="btn primary full">Kirim Aspirasi →</button>
</form>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\public\lapor.blade.php ENDPATH**/ ?>