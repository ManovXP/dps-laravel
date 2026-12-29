<?php $__env->startSection('title','Program Kerja · DPS'); ?>
<?php $__env->startSection('content'); ?>
<section class="page-hero"><span class="eyebrow">AGENDA & PROGRAM</span><h1>Program kerja<br><em>dan langkah kami.</em></h1><p>Kenali program yang dirancang untuk membawa manfaat bagi lingkungan sekolah.</p></section>
<?php if($nearestProker): ?>
<section class="section blue-panel"><div class="countdown" data-target="<?php echo e($nearestProker->tanggal_mulai->format('Y-m-d').'T00:00:00'); ?>"><span class="eyebrow">MENUJU PROGRAM TERDEKAT</span><h2><?php echo e($nearestProker->nama); ?></h2><div class="countdown-grid"><strong data-days>0</strong><strong data-hours>0</strong><strong data-minutes>0</strong><strong data-seconds>0</strong></div><div class="countdown-labels"><span>Hari</span><span>Jam</span><span>Menit</span><span>Detik</span></div></div></section>
<?php endif; ?>
<section class="section"><div class="cards"><?php $__empty_1 = true; $__currentLoopData = $prokers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><article class="content-card"><?php if($p->dokumentasi): ?><img class="media-cover" src="<?php echo e(asset('storage/'.$p->dokumentasi)); ?>" alt="<?php echo e($p->nama); ?>"><?php endif; ?><span class="tag">PROGRAM DPS</span><h3><?php echo e($p->nama); ?></h3><p><?php echo e($p->latar_belakang); ?></p><b>Tujuan</b><p><?php echo e($p->tujuan); ?></p><p><?php echo e($p->deskripsi); ?></p><?php if($p->tanggal_mulai): ?><small class="muted"><?php echo e($p->tanggal_mulai->format('d M Y')); ?> <?php if($p->tanggal_selesai): ?> — <?php echo e($p->tanggal_selesai->format('d M Y')); ?> <?php endif; ?></small><?php endif; ?></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="empty-state">Belum ada program kerja yang dipublikasikan.</div><?php endif; ?></div></section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
document.querySelectorAll('.countdown').forEach(function (component) {
    const target = new Date(component.dataset.target).getTime();
    function tick() {
        const distance = Math.max(0, target - Date.now());
        component.querySelector('[data-days]').textContent = Math.floor(distance / 86400000);
        component.querySelector('[data-hours]').textContent = Math.floor((distance % 86400000) / 3600000);
        component.querySelector('[data-minutes]').textContent = Math.floor((distance % 3600000) / 60000);
        component.querySelector('[data-seconds]').textContent = Math.floor((distance % 60000) / 1000);
    }
    tick(); setInterval(tick, 1000);
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\public\proker.blade.php ENDPATH**/ ?>