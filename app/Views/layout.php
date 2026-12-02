<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'SIPENDI') ?> | SIPENDI</title>
    <link rel="stylesheet" href="assets/app.css">
</head>
<?php
$isKesekretariatanDashboard = Auth::role() === 'kesekretariatan'
    && in_array($title ?? '', ['Dashboard Kesekretariatan', 'Dashboard Kepegawaian'], true);
$isHakimDashboard = Auth::role() === 'hakim' && ($title ?? '') === 'Dashboard Hakim';
$bodyClass = $isKesekretariatanDashboard ? 'secretariat-dashboard-page' : ($isHakimDashboard ? 'hakim-layout' : '');
?>
<body class="<?= e($bodyClass) ?>">
<?php if ($isKesekretariatanDashboard): ?>
<header class="secretariat-topbar">
    <a class="brand" href="index.php?page=home">
        <span class="brand-mark" aria-hidden="true">S</span>
        <span><strong>SIPENDI</strong><small>Pengadilan Negeri Yogyakarta</small></span>
    </a>
    <nav class="secretariat-topnav" aria-label="Navigasi publik">
        <a href="index.php?page=home">Beranda</a>
        <a href="index.php?page=pkl">PKL / Magang</a>
        <a href="index.php?page=riset">Penelitian</a>
        <a href="index.php?page=narasumber">Narasumber</a>
    </nav>
    <div class="secretariat-account">
        <span class="secretariat-account-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr(Auth::user()['nama'], 0, 1, 'UTF-8'), 'UTF-8')) ?></span>
        <span><strong><?= e(Auth::user()['nama']) ?></strong><small>Kepegawaian</small></span>
        <form method="post" action="index.php?page=logout">
            <?= csrf_field() ?>
            <button class="button button-small button-quiet" type="submit">Keluar</button>
        </form>
    </div>
</header>
<div class="secretariat-shell">
    <aside class="secretariat-sidebar" aria-label="Menu dashboard">
        <p class="secretariat-sidebar-label">MENU UTAMA</p>
        <a class="is-current" href="index.php?page=dashboard" aria-current="page"><span aria-hidden="true">⌂</span>Dashboard</a>
        <a href="#antrean"><span aria-hidden="true">▤</span>Antrean Penempatan</a>
        <a href="#jadwal"><span aria-hidden="true">▦</span>Jadwal Penempatan</a>
        <a href="#dokumen"><span aria-hidden="true">▧</span>Dokumen Terbaru</a>
        <a href="#notifikasi"><span aria-hidden="true">♧</span>Notifikasi</a>
        <a href="#rekap"><span aria-hidden="true">▥</span>Rekapitulasi</a>
        <div class="secretariat-sidebar-note">
            <span aria-hidden="true">✦</span>
            <strong>Melayani dengan integritas</strong>
            <small>Pengadilan Negeri Yogyakarta</small>
        </div>
    </aside>
    <main class="secretariat-content">
        <?php $notice = flash(); ?>
        <?php if ($notice): ?>
            <div class="notice <?= e($notice['type']) ?>" role="status"><?= e($notice['msg']) ?></div>
        <?php endif; ?>
        <?= $content ?>
    </main>
</div>
<?php elseif ($isHakimDashboard): ?>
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
            <a class="button button-small button-outline" href="index.php?page=cek-pengajuan">Cek Status</a>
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
