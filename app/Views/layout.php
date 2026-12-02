<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'SIPENDI') ?> | SIPENDI</title>
    <link rel="stylesheet" href="assets/app.css">
</head>
<?php $hakimDashboard = Auth::role() === 'hakim' && (($_GET['page'] ?? 'home') === 'dashboard'); ?>
<body<?= $hakimDashboard ? ' class="hakim-layout"' : '' ?>>
<?php if ($hakimDashboard): ?>
    <?php $notice = flash(); ?>
    <?php if ($notice): ?>
        <div class="notice hakim-notice <?= e($notice['type']) ?>" role="status"><?= e($notice['msg']) ?></div>
    <?php endif; ?>
    <?= $content ?>
<?php else: ?>
<header class="site-header">
    <a class="brand" href="index.php?page=home">
        <span class="brand-mark" aria-hidden="true">S</span>
        <span><strong>SIPENDI</strong><small>Pengadilan Negeri Yogyakarta</small></span>
    </a>
    <nav class="main-nav" aria-label="Navigasi utama">
        <a href="index.php?page=home">Beranda</a>
        <a href="index.php?page=pkl">PKL / Magang</a>
        <a href="index.php?page=riset">Penelitian / Riset</a>
        <a href="index.php?page=skripsi">Skripsi</a>
        <a href="index.php?page=narasumber">Narasumber</a>
    </nav>
    <div class="account">
        <?php if (Auth::user()): ?>
            <a class="account-name" href="index.php?page=dashboard"><?= e(Auth::user()['nama']) ?></a>
            <form method="post" action="index.php?page=logout">
                <?= csrf_field() ?>
                <button class="button button-small button-quiet" type="submit">Keluar</button>
            </form>
        <?php else: ?>
            <a class="button button-small button-outline" href="index.php?page=register">Daftar</a>
            <a class="button button-small" href="index.php?page=login">Masuk</a>
        <?php endif; ?>
    </div>
</header>
<main class="container">
    <?php $notice = flash(); ?>
    <?php if ($notice): ?>
        <div class="notice <?= e($notice['type']) ?>" role="status"><?= e($notice['msg']) ?></div>
    <?php endif; ?>
    <?= $content ?>
</main>
<footer class="site-footer">SIPENDI · Pengadilan Negeri Yogyakarta</footer>
<?php endif; ?>
</body>
</html>
