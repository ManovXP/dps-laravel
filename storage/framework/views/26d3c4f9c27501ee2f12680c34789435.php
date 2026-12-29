<?php $__env->startSection('title','Kelola Program Kerja'); ?>
<?php $__env->startSection('content'); ?>
<section class="workspace">
    <div class="workspace-head"><span class="eyebrow">MANAJEMEN PROGRAM</span><h1>Program kerja DPS.</h1><p class="muted">Tambah, edit, dan atur publikasi program kerja.</p></div>
    <form class="surface" method="POST" enctype="multipart/form-data" action="<?php echo e(route('proker.save')); ?>">
        <?php echo csrf_field(); ?>
        <h2>Tambah program kerja</h2>
        <label>Nama program<input name="nama" value="<?php echo e(old('nama')); ?>" required></label>
        <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error-text"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <label>Latar belakang<textarea name="latar_belakang"><?php echo e(old('latar_belakang')); ?></textarea></label>
        <label>Tujuan<textarea name="tujuan"><?php echo e(old('tujuan')); ?></textarea></label>
        <label>Deskripsi publik<textarea name="deskripsi" rows="4"><?php echo e(old('deskripsi')); ?></textarea></label>
        <label>Dokumentasi<input type="file" name="dokumentasi" accept="image/png,image/jpeg,image/webp"></label>
        <div class="quick-grid">
            <label>Tanggal mulai<input type="date" name="tanggal_mulai" value="<?php echo e(old('tanggal_mulai')); ?>"></label>
            <label>Tanggal selesai<input type="date" name="tanggal_selesai" value="<?php echo e(old('tanggal_selesai')); ?>"></label>
        </div>
        <?php $__errorArgs = ['tanggal_selesai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error-text"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <label>Anggaran internal (Rp)<input type="number" name="anggaran" value="<?php echo e(old('anggaran')); ?>" min="0"></label>
        <label>Evaluasi internal<textarea name="evaluasi"><?php echo e(old('evaluasi')); ?></textarea></label>
        <label><input type="checkbox" name="is_published" value="1"> Publikasikan profil program</label>
        <button class="primary-btn" type="submit">Simpan Program Kerja</button>
    </form>
    <div class="surface" style="margin-top:16px">
        <h2>Daftar program</h2>
        <?php $__empty_1 = true; $__currentLoopData = $prokers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="data-row" style="display:block;margin:14px 0;padding:18px">
                <div style="display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap">
                    <?php if($p->dokumentasi): ?><img src="<?php echo e(asset('storage/'.$p->dokumentasi)); ?>" alt="Dokumentasi <?php echo e($p->nama); ?>" style="width:150px;height:110px;object-fit:cover;border-radius:12px"><?php endif; ?>
                    <div class="data-main"><b><?php echo e($p->nama); ?></b><small><?php echo e($p->is_published ? 'Publik' : 'Internal'); ?> · Anggaran: <?php echo e($p->anggaran ? 'Rp '.number_format($p->anggaran,0,',','.') : '—'); ?></small><small><?php echo e($p->tanggal_mulai?->format('d M Y') ?? 'Tanggal belum ditentukan'); ?> <?php if($p->tanggal_selesai): ?> – <?php echo e($p->tanggal_selesai->format('d M Y')); ?> <?php endif; ?></small></div>
                </div>
                <details style="margin-top:14px"><summary class="soft-btn" style="display:inline-block;cursor:pointer">Edit Program</summary>
                    <form method="POST" enctype="multipart/form-data" action="<?php echo e(route('proker.update',$p)); ?>" style="margin-top:14px">
                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                        <label>Nama program<input name="nama" value="<?php echo e($p->nama); ?>" required></label>
                        <label>Latar belakang<textarea name="latar_belakang"><?php echo e($p->latar_belakang); ?></textarea></label>
                        <label>Tujuan<textarea name="tujuan"><?php echo e($p->tujuan); ?></textarea></label>
                        <label>Deskripsi publik<textarea name="deskripsi"><?php echo e($p->deskripsi); ?></textarea></label>
                        <label>Ganti dokumentasi<input type="file" name="dokumentasi" accept="image/png,image/jpeg,image/webp"></label>
                        <div class="quick-grid"><label>Tanggal mulai<input type="date" name="tanggal_mulai" value="<?php echo e($p->tanggal_mulai?->format('Y-m-d')); ?>"></label><label>Tanggal selesai<input type="date" name="tanggal_selesai" value="<?php echo e($p->tanggal_selesai?->format('Y-m-d')); ?>"></label></div>
                        <label>Anggaran internal (Rp)<input type="number" name="anggaran" value="<?php echo e($p->anggaran); ?>" min="0"></label>
                        <label>Evaluasi internal<textarea name="evaluasi"><?php echo e($p->evaluasi); ?></textarea></label>
                        <label><input type="checkbox" name="is_published" value="1" <?php if($p->is_published): echo 'checked'; endif; ?>> Publikasikan</label>
                        <button class="primary-btn" type="submit">Simpan Perubahan</button>
                    </form>
                </details>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px">
                    <form method="POST" action="<?php echo e(route('proker.toggle', $p)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="soft-btn" type="submit"><?php echo e($p->is_published ? 'Jadikan Draft' : 'Publikasikan'); ?></button></form>
                    <form method="POST" action="<?php echo e(route('proker.destroy', $p)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="danger-btn" type="submit" onclick="return confirm('Hapus program kerja?')">Hapus</button></form>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="muted">Belum ada program kerja.</p>
        <?php endif; ?>
        <?php echo e($prokers->links()); ?>

    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\proker\manage.blade.php ENDPATH**/ ?>