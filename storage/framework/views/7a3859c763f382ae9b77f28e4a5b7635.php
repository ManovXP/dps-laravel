<?php $__env->startSection('title', 'Galeri & Mading · DPS'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-hero">
    <span class="eyebrow">CERITA & KARYA</span>
    <h1>Galeri kegiatan<br><em>dan mading online.</em></h1>
    <p>Dokumentasi kegiatan dan publikasi yang telah melalui proses peninjauan.</p>
</section>

<section class="section">
    <div class="section-head">
        <span class="eyebrow">MADING ONLINE</span>
        <h2>Publikasi terbaru</h2>
    </div>

    <form class="filter-form" method="GET" action="<?php echo e(route('galeri')); ?>">
        <input type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari judul atau isi mading">
        <select name="kategori">
            <option value="">Semua kategori</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($category); ?>" <?php if(request('kategori') === $category): echo 'selected'; endif; ?>>
                    <?php echo e($category); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button class="btn primary" type="submit">Cari</button>
    </form>

    <div class="cards">
        <?php $__empty_1 = true; $__currentLoopData = $madings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="content-card">
                <?php if($m->gambar): ?>
                    <img class="media-cover" src="<?php echo e(asset('storage/'.$m->gambar)); ?>" alt="<?php echo e($m->judul); ?>">
                <?php endif; ?>
                <span class="tag"><?php echo e($m->kategori); ?></span>
                <h3><?php echo e($m->judul); ?></h3>
                <p><?php echo e(Str::limit(strip_tags($m->isi), 180)); ?></p>
                <small class="muted"><?php echo e($m->published_at?->format('d M Y')); ?></small>
                <a class="btn light" href="<?php echo e(route('mading.show', $m)); ?>">Baca artikel →</a>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">Belum ada mading yang tayang.</div>
        <?php endif; ?>
    </div>
    <?php echo e($madings->links()); ?>

</section>

<section class="section blue-panel">
    <div class="section-head">
        <span class="eyebrow">DOKUMENTASI</span>
        <h2>Momen kebersamaan.</h2>
    </div>
    <div class="gallery-grid">
        <?php $__empty_1 = true; $__currentLoopData = $galeris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="gallery-item">
                <?php if(strtolower(pathinfo($g->file, PATHINFO_EXTENSION)) === 'mp4'): ?>
                    <video controls preload="metadata">
                        <source src="<?php echo e(asset('storage/'.$g->file)); ?>" type="video/mp4">
                    </video>
                <?php else: ?>
                    <img src="<?php echo e(asset('storage/'.$g->file)); ?>" alt="<?php echo e($g->judul); ?>">
                <?php endif; ?>
                <div>
                    <b><?php echo e($g->judul); ?></b>
                    <small><?php echo e($g->tanggal_kegiatan?->format('d M Y')); ?></small>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">Dokumentasi kegiatan akan ditampilkan di sini.</div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\public\galeri.blade.php ENDPATH**/ ?>