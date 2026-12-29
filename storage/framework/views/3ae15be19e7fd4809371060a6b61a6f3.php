<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title','DPS SMAIT Nurul Fikri'); ?></title>
    <link rel="icon" href="<?php echo e(asset('images/logo-dps.png')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/site-components.css')); ?>">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?php echo e(route('home')); ?>">
        <span class="brand-mark logo-frame">
            <img src="<?php echo e(asset('images/logo-dps.png')); ?>" alt="Logo DPS" onerror="this.style.display='none'">
            <span class="logo-fallback">DPS</span>
        </span>
        <span><b>DPS</b><small>SMAIT Nurul Fikri</small></span>
    </a>
    <button class="menu-toggle" type="button" onclick="document.body.classList.toggle('nav-open')">☰</button>
    <nav>
        <a href="<?php echo e(route('home')); ?>#beranda" data-scroll-link="beranda">Beranda</a>
        <a href="<?php echo e(route('home')); ?>#tentang-kami" data-scroll-link="tentang-kami">Tentang Kami</a>
        <a href="<?php echo e(route('home')); ?>#program-kerja" data-scroll-link="program-kerja">Program Kerja</a>
        <a href="<?php echo e(route('home')); ?>#galeri-mading" data-scroll-link="galeri-mading">Galeri &amp; Mading</a>
        <a href="<?php echo e(route('status.form')); ?>">Status Aspirasi</a>
        <a href="<?php echo e(route('event.form')); ?>">Kesan &amp; Pesan</a>
        <a class="nav-cta" href="<?php echo e(route('lapor')); ?>">Lapor DPS</a>
        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>">Login</a>
        <?php endif; ?>
    </nav>
</header>
<?php if(session('success')): ?><div class="flash success"><?php echo e(session('success')); ?></div><?php endif; ?> <?php if(session('error')): ?><div class="flash error"><?php echo e(session('error')); ?></div><?php endif; ?> <?php if($errors->any()): ?><div class="flash error"><?php echo e($errors->first()); ?></div><?php endif; ?>
<main><?php echo $__env->yieldContent('content'); ?></main>
<footer class="footer">
    <div class="brand">
        <span class="brand-mark logo-frame">
            <img src="<?php echo e(asset('images/logo-dps.png')); ?>" alt="Logo DPS" onerror="this.style.display='none'">
            <span class="logo-fallback">DPS</span>
        </span>
        <span><b>Dewan Perwakilan Siswa</b><small>SMAIT Nurul Fikri</small></span>
    </div>
    <p>Membangun komunikasi, keterbukaan informasi, dan aspirasi siswa.</p>
    <small>© <?php echo e(date('Y')); ?> DPS SMAIT Nurul Fikri</small>
</footer>
<script>
document.querySelectorAll('[data-scroll-link]').forEach(function (link) {
    link.addEventListener('click', function (event) {
        if (window.location.pathname !== '/' || !window.location.pathname.endsWith('/')) return;
        const target = document.getElementById(link.dataset.scrollLink);
        if (!target) return;
        event.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        history.replaceState(null, '', '#' + link.dataset.scrollLink);
    });
});

if ('IntersectionObserver' in window) {
    const sections = document.querySelectorAll('[data-scroll-section]');
    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            document.querySelectorAll('[data-scroll-link]').forEach(function (link) {
                link.classList.toggle('active', link.dataset.scrollLink === entry.target.id);
            });
        });
    }, { rootMargin: '-25% 0px -65% 0px', threshold: 0 });
    sections.forEach(function (section) { observer.observe(section); });
}
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\RPL\DPS_SMAIT_Nurul_Fikri_Laravel\dps-laravel\resources\views\layouts\app.blade.php ENDPATH**/ ?>