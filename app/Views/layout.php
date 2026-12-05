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
$isHakimPage = Auth::role() === 'hakim'
    && in_array((string) ($_GET['page'] ?? ''), ['dashboard', 'hakim-profil', 'hakim-pengaturan'], true);
$isHukumPage = Auth::role() === 'hukum'
    && in_array((string) ($_GET['page'] ?? ''), [
        'dashboard',
        'hukum-verifikasi',
        'hukum-kegiatan',
        'hukum-penunjukkan-hakim',
        'hukum-pelatihan-hakim',
        'hukum-jadwal-kegiatan',
        'hukum-laporan',
        'hukum-dokumentasi',
        'dokumen-pengajuan',
    ], true);
$isPemohonPage = Auth::role() === 'pemohon'
    && in_array((string) ($_GET['page'] ?? ''), ['dashboard', 'pkl'], true);
$isPublicPklPage = Auth::user() === null && (string) ($_GET['page'] ?? '') === 'pkl';
$bodyClass = $isKesekretariatanDashboard
    ? 'secretariat-dashboard-page'
    : ($isHakimPage
        ? 'secretariat-dashboard-page'
        : ($isHukumPage
            ? 'secretariat-dashboard-page'
            : (($isPemohonPage || $isPublicPklPage) ? 'secretariat-dashboard-page pemohon-portal-page' : '')));
?>
<body class="<?= e($bodyClass) ?>">
<?php if ($isKesekretariatanDashboard): ?>
<header class="secretariat-topbar">
    <a class="brand" href="index.php?page=home">
        <span class="brand-mark" aria-hidden="true">S</span>
        <span><strong>SIPENDI</strong><small>Pengadilan Negeri Yogyakarta</small></span>
    </a>
    <div class="secretariat-tools">
        <form class="secretariat-search" id="secretariat-search" role="search">
            <label class="visually-hidden" for="secretariat-search-input">Cari informasi dashboard</label>
            <input id="secretariat-search-input" type="search" placeholder="Cari informasi..." autocomplete="off">
            <button type="submit" aria-label="Cari">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 4.5 4.5"></path></svg>
            </button>
            <span class="secretariat-search-status" id="secretariat-search-status" role="status" aria-live="polite"></span>
        </form>
        <a class="secretariat-notification-button" href="#notifikasi" aria-label="Notifikasi, <?= number_format($ringkasan['notifikasi_baru']) ?> belum dibaca" title="Lihat notifikasi">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path><path d="M10 21h4"></path></svg>
            <?php if ($ringkasan['notifikasi_baru'] > 0): ?>
                <span class="secretariat-notification-badge"><?= $ringkasan['notifikasi_baru'] > 9 ? '9+' : number_format($ringkasan['notifikasi_baru']) ?></span>
            <?php endif; ?>
        </a>
        <div class="secretariat-account">
            <span class="secretariat-account-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr(Auth::user()['nama'], 0, 1, 'UTF-8'), 'UTF-8')) ?></span>
            <span><strong><?= e(Auth::user()['nama']) ?></strong><small>Bagian Kesekretariatan</small></span>
            <form method="post" action="index.php?page=logout">
                <?= csrf_field() ?>
                <button class="button button-small button-quiet" type="submit">Keluar</button>
            </form>
        </div>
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
<script>
    const secretariatSearch = document.getElementById('secretariat-search');
    const secretariatSearchInput = document.getElementById('secretariat-search-input');
    const secretariatSearchStatus = document.getElementById('secretariat-search-status');
    const secretariatSearchItems = document.querySelectorAll(
        '.secretariat-table tbody tr, .secretariat-notification-list li, .secretariat-schedule-item, .secretariat-recap-list > div'
    );

    function filterSecretariatDashboard() {
        const query = secretariatSearchInput.value.trim().toLocaleLowerCase('id-ID');
        let matches = 0;

        secretariatSearchItems.forEach((item) => {
            const isMatch = query === '' || item.textContent.toLocaleLowerCase('id-ID').includes(query);
            item.style.display = isMatch ? '' : 'none';
            if (isMatch && query !== '') matches += 1;
        });

        secretariatSearchStatus.textContent = query === ''
            ? ''
            : matches === 0
                ? 'Tidak ada informasi yang cocok.'
                : `${matches} hasil ditemukan.`;
    }

    secretariatSearch.addEventListener('submit', (event) => {
        event.preventDefault();
        filterSecretariatDashboard();
    });
    secretariatSearchInput.addEventListener('input', filterSecretariatDashboard);
</script>
<?php elseif ($isHukumPage || $isHakimPage): ?>
    <?php
    $currentHukumPage = (string) ($_GET['page'] ?? 'dashboard');
    $isHakimLayout = $isHakimPage;
    $dashboardMenu = $isHakimLayout
        ? [
            ['page' => 'dashboard', 'label' => 'Beranda', 'icon' => '⌂'],
            ['page' => 'dashboard#jadwal', 'label' => 'Jadwal Kegiatan', 'icon' => '▦'],
            ['page' => 'dashboard#pengingat', 'label' => 'Pengingat', 'icon' => '♧'],
            ['page' => 'dashboard#dokumen', 'label' => 'Proposal / Makalah', 'icon' => '▧'],
            ['page' => 'dashboard#surat-tugas', 'label' => 'Surat Tugas', 'icon' => '▤'],
            ['page' => 'dashboard#pengajuan-terkait', 'label' => 'Pengajuan Terkait', 'icon' => '✉'],
            ['page' => 'hakim-profil', 'label' => 'Profil Saya', 'icon' => '♙'],
            ['page' => 'hakim-pengaturan', 'label' => 'Pengaturan', 'icon' => '⚙'],
        ]
        : [
            ['page' => 'dashboard', 'label' => 'Beranda', 'icon' => '⌂'],
            ['page' => 'hukum-verifikasi', 'label' => 'Verifikasi Pengajuan', 'icon' => '▤'],
            ['page' => 'hukum-kegiatan', 'label' => 'Manajemen Kegiatan', 'icon' => '▤'],
            ['page' => 'hukum-penunjukkan-hakim', 'label' => 'Penunjukkan Hakim', 'icon' => '♧'],
            ['page' => 'hukum-pelatihan-hakim', 'label' => 'Data Pelatihan Hakim', 'icon' => '▧'],
            ['page' => 'hukum-jadwal-kegiatan', 'label' => 'Jadwal Kegiatan', 'icon' => '▦'],
            ['page' => 'hukum-laporan', 'label' => 'Laporan', 'icon' => '▥'],
            ['page' => 'hukum-dokumentasi', 'label' => 'Dokumentasi', 'icon' => '▧'],
        ];
    $dashboardRoleLabel = $isHakimLayout ? 'Hakim' : 'Bagian Hukum';
    ?>
<header class="secretariat-topbar">
    <a class="brand" href="index.php?page=home">
        <span class="brand-mark" aria-hidden="true">S</span>
        <span><strong>SIPENDI</strong><small>Pengadilan Negeri Yogyakarta</small></span>
    </a>
    <div class="secretariat-tools">
        <div class="secretariat-account">
            <span class="secretariat-account-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr(Auth::user()['nama'], 0, 1, 'UTF-8'), 'UTF-8')) ?></span>
            <span><strong><?= e(Auth::user()['nama']) ?></strong><small><?= e($dashboardRoleLabel) ?></small></span>
            <form method="post" action="index.php?page=logout">
                <?= csrf_field() ?>
                <button class="button button-small button-quiet" type="submit">Keluar</button>
            </form>
        </div>
    </div>
</header>
<div class="secretariat-shell">
    <aside class="secretariat-sidebar" aria-label="Menu dashboard <?= e($dashboardRoleLabel) ?>">
        <p class="secretariat-sidebar-label">MENU UTAMA</p>
        <?php foreach ($dashboardMenu as $menu): ?>
            <?php
            [$menuPage, $menuAnchor] = array_pad(explode('#', $menu['page'], 2), 2, null);
            $isCurrent = $currentHukumPage === $menuPage && ($menuAnchor === null || !$isHakimLayout);
            ?>
            <a class="<?= $isCurrent ? 'is-current' : '' ?>" href="index.php?page=<?= e($menuPage) ?><?= $menuAnchor !== null ? '#' . e($menuAnchor) : '' ?>"<?= $isCurrent ? ' aria-current="page"' : '' ?>>
                <span aria-hidden="true"><?= e($menu['icon']) ?></span><?= e($menu['label']) ?>
            </a>
        <?php endforeach; ?>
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
<?php elseif ($isPemohonPage || $isPublicPklPage): ?>
    <?php
    $currentPemohonPage = (string) ($_GET['page'] ?? 'dashboard');
    $pemohonMenu = $isPemohonPage
        ? [
            ['page' => 'dashboard', 'label' => 'Dashboard', 'icon' => '⌂'],
            ['page' => 'pkl', 'label' => 'PKL / Magang', 'icon' => '▤'],
            ['page' => 'pkl#status-pengajuan', 'label' => 'Status Pengajuan', 'icon' => '◷'],
            ['page' => 'pkl#kuota', 'label' => 'Kuota & Penempatan', 'icon' => '▦'],
            ['page' => 'pkl#formulir', 'label' => 'Formulir Pengajuan', 'icon' => '＋'],
        ]
        : [
            ['page' => 'home', 'label' => 'Beranda', 'icon' => '⌂'],
            ['page' => 'pkl', 'label' => 'PKL / Magang', 'icon' => '▤'],
            ['page' => 'pkl#kuota', 'label' => 'Kuota & Penempatan', 'icon' => '▦'],
            ['page' => 'pkl#formulir', 'label' => 'Formulir Pengajuan', 'icon' => '＋'],
            ['page' => 'cek-pengajuan', 'label' => 'Cek Status', 'icon' => '◷'],
        ];
    ?>
<header class="secretariat-topbar">
    <a class="brand" href="index.php?page=home">
        <span class="brand-mark" aria-hidden="true">S</span>
        <span><strong>SIPENDI</strong><small>Pengadilan Negeri Yogyakarta</small></span>
    </a>
    <div class="secretariat-tools">
        <?php if ($isPemohonPage): ?>
        <div class="secretariat-account">
            <span class="secretariat-account-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr(Auth::user()['nama'], 0, 1, 'UTF-8'), 'UTF-8')) ?></span>
            <span><strong><?= e(Auth::user()['nama']) ?></strong><small>Area Pemohon</small></span>
            <form method="post" action="index.php?page=logout">
                <?= csrf_field() ?>
                <button class="button button-small button-quiet" type="submit">Keluar</button>
            </form>
        </div>
        <?php else: ?>
        <div class="secretariat-account">
            <a class="button button-small button-quiet" href="index.php?page=cek-pengajuan">Cek Status</a>
            <a class="button button-small" href="index.php?page=login">Masuk</a>
        </div>
        <?php endif; ?>
    </div>
</header>
<div class="secretariat-shell">
    <aside class="secretariat-sidebar" aria-label="<?= $isPemohonPage ? 'Menu dashboard pemohon' : 'Menu layanan PKL / Magang' ?>">
        <p class="secretariat-sidebar-label"><?= $isPemohonPage ? 'MENU PEMOHON' : 'LAYANAN PKL / MAGANG' ?></p>
        <?php foreach ($pemohonMenu as $menu): ?>
            <?php
            $isCurrent = $isPemohonPage
                ? ($currentPemohonPage === 'dashboard'
                    ? $menu['page'] === 'dashboard'
                    : $menu['page'] === 'pkl')
                : ($currentPemohonPage === 'pkl' && $menu['page'] === 'pkl');
            $href = explode('#', $menu['page'], 2);
            ?>
            <a class="<?= $isCurrent ? 'is-current' : '' ?>" href="index.php?page=<?= e($href[0]) ?><?= isset($href[1]) ? '#' . e($href[1]) : '' ?>"<?= $isCurrent ? ' aria-current="page"' : '' ?>>
                <span aria-hidden="true"><?= e($menu['icon']) ?></span><?= e($menu['label']) ?>
            </a>
        <?php endforeach; ?>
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
