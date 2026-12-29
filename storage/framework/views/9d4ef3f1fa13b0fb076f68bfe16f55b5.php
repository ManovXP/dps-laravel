<section class="section org-chart-section" id="struktur-pengurus" data-scroll-section>
    <div class="section-head">
        <span class="eyebrow">STRUKTUR ORGANISASI</span>
        <h2>Pengurus DPS</h2>
    </div>
    <?php if($pengurus->isNotEmpty()): ?>
        <?php
            $leaders = $pengurus->where('level', 1)
                ->sortBy(fn ($person) => array_search($person->jabatan, ['Ketua', 'Wakil Ketua'], true));
            $coreTeam = $pengurus->where('level', 2)
                ->sortBy(fn ($person) => array_search($person->jabatan, ['Sekretaris', 'Bendahara'], true));
        ?>
        <div class="org-chart">
            <div class="org-tier org-leadership">
                <h3>Ketua & Wakil Ketua</h3>
                <div class="org-tier-members">
                    <?php $__empty_1 = true; $__currentLoopData = $leaders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $person): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php echo $__env->make('public.partials.org-member', ['person' => $person], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="org-empty">Belum ada data ketua dan wakil ketua.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="org-tier org-core">
                <h3>Sekretaris & Bendahara</h3>
                <div class="org-tier-members">
                    <?php $__empty_1 = true; $__currentLoopData = $coreTeam; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $person): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php echo $__env->make('public.partials.org-member', ['person' => $person], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="org-empty">Belum ada data sekretaris dan bendahara.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="org-commissions">
                <?php $__currentLoopData = \App\Models\StrukturPengurus::COMMISSIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $commission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $members = $pengurus->where('komisi', $commission)->sortBy('urutan');
                        $commissionLeaders = $members->where('jabatan', 'Ketua Komisi');
                        $commissionMembers = $members->where('jabatan', 'Anggota');
                    ?>
                    <article class="org-commission">
                        <h3><?php echo e($commission); ?></h3>
                        <div class="org-commission-members">
                            <?php $__empty_1 = true; $__currentLoopData = $commissionLeaders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $person): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php echo $__env->make('public.partials.org-member', ['person' => $person], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="org-empty">Ketua komisi belum ditambahkan.</p>
                            <?php endif; ?>
                            <?php $__currentLoopData = $commissionMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $person): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo $__env->make('public.partials.org-member', ['person' => $person], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state">Struktur pengurus belum ditambahkan.</div>
    <?php endif; ?>
</section>
<?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views/public/partials/org-chart.blade.php ENDPATH**/ ?>