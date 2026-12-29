<?php $__env->startSection('title', 'Manajemen Akun'); ?>
<?php $__env->startSection('content'); ?>
<section class="workspace">
    <div class="workspace-head">
        <span class="eyebrow">ADMINISTRASI AKUN</span>
        <h1>Kelola pengguna.</h1>
    </div>

    <form class="surface" method="POST" action="<?php echo e(route('admin.users.save')); ?>">
        <?php echo csrf_field(); ?>
        <h2>Tambah akun baru</h2>
        <div class="quick-grid">
            <label>Nama lengkap<input name="name" value="<?php echo e(old('name')); ?>" required></label>
            <label>Username<input name="username" value="<?php echo e(old('username')); ?>" required></label>
            <label>Peran
                <select name="role">
                    <option value="pengurus">Pengurus</option>
                    <option value="admin">Admin</option>
                    <option value="pembina">Pembina</option>
                </select>
            </label>
            <label>Jabatan<input name="jabatan" value="<?php echo e(old('jabatan')); ?>"></label>
        </div>
        <label>Password awal<input type="password" name="password" minlength="8" required></label>
        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error-text"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <button class="primary-btn" type="submit">Tambah Akun</button>
    </form>

    <div class="surface" style="margin-top:16px">
        <h2>Daftar pengguna</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nama</th><th>Username</th><th>Peran</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><b><?php echo e($u->name); ?></b><br><small><?php echo e($u->jabatan ?: '-'); ?></small></td>
                        <td><?php echo e($u->username); ?></td>
                        <td><?php echo e(ucfirst($u->role)); ?></td>
                        <td><span class="pill <?php echo e($u->is_active ? 'green' : 'red'); ?>"><?php echo e($u->is_active ? 'Aktif' : 'Nonaktif'); ?></span></td>
                        <td>
                            <form method="POST" action="<?php echo e(route('admin.users.update', $u)); ?>" style="display:grid;grid-template-columns:repeat(2,minmax(100px,1fr));gap:6px">
                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                <input name="name" value="<?php echo e($u->name); ?>" required>
                                <input name="username" value="<?php echo e($u->username); ?>" required>
                                <select name="role">
                                    <option value="pengurus" <?php if($u->role === 'pengurus'): echo 'selected'; endif; ?>>Pengurus</option>
                                    <option value="pembina" <?php if($u->role === 'pembina'): echo 'selected'; endif; ?>>Pembina</option>
                                    <option value="admin" <?php if($u->role === 'admin'): echo 'selected'; endif; ?>>Admin</option>
                                </select>
                                <input name="jabatan" value="<?php echo e($u->jabatan); ?>" placeholder="Jabatan">
                                <input type="password" name="password" minlength="8" placeholder="Password baru (opsional)">
                                <button class="soft-btn" type="submit">Edit</button>
                            </form>
                            <?php if($u->id !== Auth::id()): ?>
                                <form method="POST" action="<?php echo e(route('admin.users.toggle', $u)); ?>" style="display:inline">
                                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                    <button class="soft-btn" type="submit"><?php echo e($u->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php echo e($users->links()); ?>

    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\admin\users.blade.php ENDPATH**/ ?>