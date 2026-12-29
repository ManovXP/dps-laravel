<?php $__env->startSection('title', 'Struktur Pengurus'); ?>
<?php $__env->startSection('content'); ?>
<section class="workspace">
    <div class="workspace-head"><span class="eyebrow">ORGANISASI</span><h1>Struktur pengurus.</h1></div>
    <form class="surface" method="POST" enctype="multipart/form-data" action="<?php echo e(route('struktur.store')); ?>">
        <?php echo csrf_field(); ?>
        <div class="quick-grid">
            <label>Nama<input name="nama" value="<?php echo e(old('nama')); ?>" required></label>
            <label>Jabatan<input name="jabatan" value="<?php echo e(old('jabatan')); ?>" required></label>
            <label>Divisi<input name="divisi" value="<?php echo e(old('divisi')); ?>"></label>
            <label>Level
                <select name="level" required>
                    <?php $__currentLoopData = [1 => 'Ketua / Wakil Ketua', 2 => 'Sekretaris / Bendahara', 3 => 'Ketua Komisi', 4 => 'Anggota Komisi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($level); ?>" <?php if((int) old('level', 4) === $level): echo 'selected'; endif; ?>><?php echo e($level); ?> - <?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <label>Komisi
                <select name="komisi">
                    <option value="">Pilih komisi</option>
                    <?php $__currentLoopData = \App\Models\StrukturPengurus::COMMISSIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $commission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($commission); ?>" <?php if(old('komisi') === $commission): echo 'selected'; endif; ?>><?php echo e($commission); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <label>Urutan<input type="number" name="urutan" value="<?php echo e(old('urutan', 0)); ?>" min="0" required></label>
        </div>
        <?php echo $__env->make('admin.partials.photo-cropper', ['person' => null, 'showCropError' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <button class="primary-btn" type="submit">Tambah Pengurus</button>
    </form>
    <div class="surface" style="margin-top:16px">
        <?php $__currentLoopData = $pengurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $person): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="data-row" style="display:block">
                <div class="data-main"><b><?php echo e($person->nama); ?></b><small><?php echo e($person->jabatan); ?> · <?php echo e($person->divisi ?: '-'); ?></small></div>
                <details style="margin-top:10px"><summary class="soft-btn" style="display:inline-block;cursor:pointer">Edit Pengurus</summary>
                    <form method="POST" enctype="multipart/form-data" action="<?php echo e(route('struktur.update',$person)); ?>" style="margin-top:12px">
                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                        <div class="quick-grid">
                            <label>Nama<input name="nama" value="<?php echo e($person->nama); ?>" required></label>
                            <label>Jabatan<input name="jabatan" value="<?php echo e($person->jabatan); ?>" required></label>
                            <label>Divisi<input name="divisi" value="<?php echo e($person->divisi); ?>"></label>
                            <label>Level
                                <select name="level" required>
                                    <?php $__currentLoopData = [1 => 'Ketua / Wakil Ketua', 2 => 'Sekretaris / Bendahara', 3 => 'Ketua Komisi', 4 => 'Anggota Komisi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($level); ?>" <?php if((int) $person->level === $level): echo 'selected'; endif; ?>><?php echo e($level); ?> - <?php echo e($label); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </label>
                            <label>Komisi
                                <select name="komisi">
                                    <option value="">Pilih komisi</option>
                                    <?php $__currentLoopData = \App\Models\StrukturPengurus::COMMISSIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $commission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($commission); ?>" <?php if($person->komisi === $commission): echo 'selected'; endif; ?>><?php echo e($commission); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </label>
                            <label>Urutan<input type="number" name="urutan" value="<?php echo e($person->urutan); ?>" min="0" required></label>
                        </div>
                        <?php echo $__env->make('admin.partials.photo-cropper', ['person' => $person, 'showCropError' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <button class="primary-btn">Simpan Perubahan</button>
                    </form>
                </details>
                <form method="POST" action="<?php echo e(route('struktur.destroy', $person)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="danger-btn" type="submit">Hapus</button>
                </form>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php echo e($pengurus->links()); ?>

    </div>
</section>
<?php $__env->startPush('scripts'); ?>
<script>
document.querySelectorAll('[data-photo-cropper]').forEach(function (cropper) {
    const input = cropper.querySelector('[data-crop-source]');
    const canvas = cropper.querySelector('[data-crop-canvas]');
    const zoom = cropper.querySelector('[data-crop-zoom]');
    const error = cropper.querySelector('[data-crop-error]');
    const currentPhoto = cropper.querySelector('.photo-cropper-current');
    const placeholder = cropper.querySelector('.photo-cropper-placeholder');
    const ctx = canvas.getContext('2d');
    let image = null;
    let scale = 1;
    let offsetX = 0;
    let offsetY = 0;
    let dragging = false;
    let startX = 0;
    let startY = 0;

    function draw() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.fillStyle = '#eef3f8';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        if (!image) return;
        const base = Math.min(canvas.width / image.width, canvas.height / image.height);
        const width = image.width * base * scale;
        const height = image.height * base * scale;
        const x = (canvas.width - width) / 2 + offsetX;
        const y = (canvas.height - height) / 2 + offsetY;
        ctx.drawImage(image, x, y, width, height);
    }

    input.addEventListener('change', function () {
        const file = input.files && input.files[0];
        if (!file) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            error.textContent = 'Pilih file JPG, PNG, atau WEBP.';
            input.value = '';
            return;
        }
        error.textContent = '';
        if (currentPhoto) currentPhoto.style.display = 'none';
        if (placeholder) placeholder.style.display = 'none';
        const reader = new FileReader();
        reader.onload = function () {
            image = new Image();
            image.onload = function () {
                scale = 1;
                offsetX = 0;
                offsetY = 0;
                zoom.value = '1';
                zoom.disabled = false;
                draw();
            };
            image.src = reader.result;
        };
        reader.readAsDataURL(file);
    });

    zoom.addEventListener('input', function () {
        scale = Number(zoom.value);
        draw();
    });

    canvas.addEventListener('pointerdown', function (event) {
        if (!image) return;
        dragging = true;
        startX = event.clientX - offsetX;
        startY = event.clientY - offsetY;
        canvas.setPointerCapture(event.pointerId);
    });
    canvas.addEventListener('pointermove', function (event) {
        if (!dragging) return;
        offsetX = event.clientX - startX;
        offsetY = event.clientY - startY;
        draw();
    });
    canvas.addEventListener('pointerup', function () { dragging = false; });

    const form = cropper.closest('form');
    form.addEventListener('submit', function (event) {
        if (!image) return;
        event.preventDefault();
        canvas.toBlob(function (blob) {
            if (!blob) return;
            const transfer = new DataTransfer();
            transfer.items.add(new File([blob], 'foto-pengurus.webp', { type: 'image/webp' }));
            input.files = transfer.files;
            form.submit();
        }, 'image/webp', 0.92);
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\admin\struktur.blade.php ENDPATH**/ ?>