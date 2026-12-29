<?php $__env->startSection('title', 'Aspirasi Terkirim'); ?>

<?php $__env->startSection('content'); ?>
<section class="narrow-section">
    <div class="success-mark">✓</div>
    <span class="eyebrow">ASPIRASI DITERIMA</span>
    <h1>Terima kasih sudah<br><em>berani bersuara.</em></h1>
    <p>Aspirasi kamu sudah tersimpan. Simpan kode pelacakan di bawah untuk melihat status dan hasil tindak lanjutnya.</p>
    <div class="tracking-box">
        <small>KODE PELACAKAN PRIBADI</small>
        <strong id="tracking-code"><?php echo e($code); ?></strong>
        <button type="button" class="btn light" id="copy-code">Salin kode</button>
    </div>
    <p class="muted">Kode ini hanya ditampilkan sekali. Simpan di tempat aman.</p>
    <a class="btn primary" href="<?php echo e(route('status.form')); ?>">Cek Status Aspirasi →</a>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.getElementById('copy-code').addEventListener('click', function () {
    const code = document.getElementById('tracking-code').innerText;
    const button = this;

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(code).then(function () {
            button.textContent = 'Tersalin!';
        });
        return;
    }

    const input = document.createElement('textarea');
    input.value = code;
    input.style.position = 'fixed';
    input.style.opacity = '0';
    document.body.appendChild(input);
    input.select();
    document.execCommand('copy');
    document.body.removeChild(input);
    button.textContent = 'Tersalin!';
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\aspirasi\success.blade.php ENDPATH**/ ?>