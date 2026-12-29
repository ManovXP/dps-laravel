<?php $__env->startSection('title', 'Tentang Kami · DPS'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-hero">
    <span class="eyebrow">TENTANG DPS</span>
    <h1>Bergerak untuk siswa,<br><em>bersama seluruh sekolah.</em></h1>
</section>

<section class="section intro-grid">
    <div>
        <span class="eyebrow">SEJARAH SINGKAT</span>
        <h2>DPS SMAIT Nurul Fikri</h2>
    </div>
    <div>
        <p class="lead">Dewan Perwakilan Siswa adalah wadah representasi siswa untuk menyampaikan aspirasi, mengawasi pelaksanaan program siswa, dan mendorong kolaborasi yang konstruktif.</p>
    </div>
</section>

<section class="section blue-panel">
    <div class="feature-grid">
        <article><span>01</span><h3>Visi</h3><p>Terwujudnya DPS yang kredibel, inspiratif, komunikatif, kontributif, dan terbuka.</p></article>
        <article><span>02</span><h3>Misi</h3><p>Mendukung visi sekolah, bersinergi dengan organisasi siswa, dan mengawal aspirasi siswa secara bertanggung jawab.</p></article>
        <article><span>03</span><h3>Kontak Resmi</h3><p>Informasi dan aspirasi resmi dapat disampaikan melalui kanal Lapor DPS dan kontak sekolah SMAIT Nurul Fikri.</p></article>
    </div>
</section>

<?php echo $__env->make('public.partials.org-chart', ['pengurus' => $pengurus], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\public\about.blade.php ENDPATH**/ ?>