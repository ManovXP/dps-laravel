<article class="org-node">
    <div class="org-avatar">
        <?php if($person->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($person->foto)): ?>
            <img src="<?php echo e(asset('storage/' . ltrim($person->foto, '/'))); ?>" alt="Foto <?php echo e($person->nama); ?>">
        <?php else: ?>
            <span aria-hidden="true"><?php echo e(mb_strtoupper(mb_substr($person->nama, 0, 1))); ?></span>
        <?php endif; ?>
    </div>
    <div class="org-nameplate">
        <b><?php echo e($person->nama); ?></b>
        <small><?php echo e($person->jabatan); ?></small>
    </div>
</article>
<?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\public\partials\org-member.blade.php ENDPATH**/ ?>