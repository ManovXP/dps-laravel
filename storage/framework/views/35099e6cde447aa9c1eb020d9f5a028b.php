<?php $__env->startSection('title','Kelola Galeri'); ?>
<?php $__env->startSection('crumb','Kelola Galeri'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading"><div><span class="eyebrow">DOKUMENTASI KEGIATAN</span><h1>Kelola Galeri</h1><p>Unggah dan kelola dokumentasi kegiatan DPS untuk ditampilkan pada halaman publik.</p></div></div>
<div class="content-grid">
  <section class="surface">
    <div class="surface-head"><div><h2>Dokumentasi Tersimpan</h2><p><?php echo e($galeris->total()); ?> dokumentasi tersedia</p></div></div>
    <?php $__empty_1 = true; $__currentLoopData = $galeris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="data-row">
        <div class="data-main"><b><?php echo e($g->judul); ?></b><small><?php echo e($g->tanggal_kegiatan?->format('d M Y') ?? 'Tanggal belum diisi'); ?> · <?php echo e($g->deskripsi); ?></small></div>
        <a class="small-link" href="<?php echo e(asset('storage/'.$g->file)); ?>" target="_blank" rel="noopener">Lihat file ↗</a>
        <details style="margin-top:10px">
          <summary class="soft-btn" style="display:inline-block;cursor:pointer">Edit Dokumentasi</summary>
          <form method="POST" action="<?php echo e(route('galeri.update', $g)); ?>" enctype="multipart/form-data" class="work-form" style="margin-top:12px">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <label>Judul<input name="judul" value="<?php echo e($g->judul); ?>" required></label>
            <label>Tanggal kegiatan<input type="date" name="tanggal_kegiatan" value="<?php echo e($g->tanggal_kegiatan?->format('Y-m-d')); ?>"></label>
            <label>Deskripsi<textarea name="deskripsi" rows="3"><?php echo e($g->deskripsi); ?></textarea></label>
            <label>Ganti file (opsional)<input type="file" name="file" accept=".jpg,.jpeg,.png,.webp,.mp4"></label>
            <button class="primary-btn" type="submit">Simpan Perubahan</button>
          </form>
        </details>
        <form method="POST" action="<?php echo e(route('galeri.destroy', $g)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="danger-btn" type="submit" onclick="return confirm('Hapus dokumentasi?')">Hapus</button></form>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="empty-state">Belum ada dokumentasi. Unggah dokumentasi pertamamu melalui formulir di samping.</div><?php endif; ?>
    <div style="margin-top:15px"><?php echo e($galeris->links()); ?></div>
  </section>
  <section class="form-card">
    <div class="surface-head"><div><h2>Unggah Dokumentasi</h2><p>Format JPG, PNG, WEBP, atau MP4 · Maksimal 25 MB</p></div></div>
    <form method="POST" action="<?php echo e(route('galeri.upload')); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?>
      <label>Judul dokumentasi</label><input name="judul" value="<?php echo e(old('judul')); ?>" placeholder="Contoh: Rapat Kerja DPS 2026" required>
      <label>Tanggal kegiatan</label><input type="date" name="tanggal_kegiatan" value="<?php echo e(old('tanggal_kegiatan')); ?>">
      <label>Deskripsi singkat</label><textarea name="deskripsi" rows="4" placeholder="Ceritakan kegiatan secara singkat..."><?php echo e(old('deskripsi')); ?></textarea>
      <label>Pilih file</label><input type="file" name="file" accept=".jpg,.jpeg,.png,.webp,.mp4" required>
      <button class="primary-btn" style="width:100%;margin-top:17px">↑ Unggah Dokumentasi</button>
    </form>
  </section>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\galeri\manage.blade.php ENDPATH**/ ?>