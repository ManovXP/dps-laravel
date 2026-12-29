<?php if($paginator->hasPages()): ?>
    <nav class="pagination" aria-label="Navigasi halaman">
        <?php if($paginator->onFirstPage()): ?>
            <span class="soft-btn" aria-disabled="true">← Sebelumnya</span>
        <?php else: ?>
            <a class="soft-btn" href="<?php echo e($paginator->previousPageUrl()); ?>">← Sebelumnya</a>
        <?php endif; ?>

        <span class="pagination-status">Halaman <?php echo e($paginator->currentPage()); ?> dari <?php echo e($paginator->lastPage()); ?></span>

        <?php if($paginator->hasMorePages()): ?>
            <a class="soft-btn" href="<?php echo e($paginator->nextPageUrl()); ?>">Berikutnya →</a>
        <?php else: ?>
            <span class="soft-btn" aria-disabled="true">Berikutnya →</span>
        <?php endif; ?>
    </nav>
<?php endif; ?>
<?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\pagination\custom.blade.php ENDPATH**/ ?>