<?php $__env->startSection('title', 'Kesan dan Pesan Event'); ?>
<?php $__env->startSection('content'); ?>
<section class="narrow-section">
    <span class="eyebrow">RUANG EVALUASI</span>
    <h1>Setiap cerita<br><em>membantu kami tumbuh.</em></h1>
    <p>Bagikan penilaian tentang kegiatan, pelayanan, atau kinerja DPS sebagai bahan evaluasi bersama.</p>
    <form class="form-card" method="POST" action="<?php echo e(route('event.feedback')); ?>">
        <?php echo csrf_field(); ?>
        <label>Jenis kesan dan pesan
            <select name="kategori" id="feedback-category" required>
                <?php $__currentLoopData = ['Kegiatan DPS','Pelayanan DPS','Kinerja Pengurus','Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category); ?>" <?php if(old('kategori','Kegiatan DPS') === $category): echo 'selected'; endif; ?>><?php echo e($category); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </label>
        <label id="event-field">Pilih kegiatan
            <select name="event_id" id="feedback-event">
                <option value="">Pilih kegiatan</option>
                <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($e->id); ?>" <?php if(old('event_id') == $e->id): echo 'selected'; endif; ?>><?php echo e($e->nama); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['event_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error-text"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </label>
        <label>Bagaimana pengalamanmu?</label>
        <div class="rating-grid">
            <?php $__currentLoopData = [1=>'Kurang Baik',2=>'Cukup Baik',3=>'Baik',4=>'Sangat Baik']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label>
                    <input type="radio" name="rating" value="<?php echo e($v); ?>" <?php if(old('rating') == $v): echo 'checked'; endif; ?> required>
                    <span>☆<small><?php echo e($t); ?></small></span>
                </label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php $__errorArgs = ['rating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error-text"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <label>Nama (opsional)<input name="nama" value="<?php echo e(old('nama')); ?>" placeholder="Boleh dikosongkan"></label>
        <label>Kesan<textarea name="kesan" rows="3" placeholder="Apa yang paling berkesan?"><?php echo e(old('kesan')); ?></textarea></label>
        <label>Pesan dan saran<textarea name="pesan" rows="4" required placeholder="Tuliskan masukan untuk kegiatan selanjutnya..."><?php echo e(old('pesan')); ?></textarea></label>
        <?php $__errorArgs = ['pesan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error-text"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <button class="btn primary full">Kirim Kesan dan Pesan</button>
    </form>

    <?php if($approvedFeedback->isNotEmpty()): ?>
        <section class="section">
            <div class="section-head"><span class="eyebrow">PUBLIK</span><h2>Kesan yang disetujui</h2></div>
            <?php $__currentLoopData = $approvedFeedback; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="quote">
                    <b><?php echo e($item->nama ?: 'Anonim'); ?></b>
                    <p><b><?php echo e($item->kategori ?: 'Kegiatan DPS'); ?></b> · <?php echo e([1=>'Kurang Baik',2=>'Cukup Baik',3=>'Baik',4=>'Sangat Baik'][$item->rating] ?? '—'); ?></p>
                    <?php if($item->kesan): ?><p><?php echo e($item->kesan); ?></p><?php endif; ?>
                    <p><?php echo e($item->pesan); ?></p>
                    <?php if($item->event): ?><small><?php echo e($item->event->nama); ?></small><?php endif; ?>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>
    <?php endif; ?>
</section>
<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    const category = document.getElementById('feedback-category');
    const eventField = document.getElementById('event-field');
    const eventSelect = document.getElementById('feedback-event');
    if (!category || !eventField || !eventSelect) return;
    function syncEventField() {
        const required = category.value === 'Kegiatan DPS';
        eventField.hidden = !required;
        eventSelect.required = required;
        if (!required) eventSelect.value = '';
    }
    category.addEventListener('change', syncEventField);
    syncEventField();
})();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views/public/event.blade.php ENDPATH**/ ?>