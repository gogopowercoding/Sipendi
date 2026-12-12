<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'SIPENDI') ?> | SIPENDI</title>
    <link rel="stylesheet" href="assets/app.css?v=<?= (int) filemtime(BASE_PATH . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'app.css') ?>">
</head>
<?php
$isKesekretariatanDashboard = Auth::role() === 'kesekretariatan'
    && (string) ($_GET['page'] ?? '') === 'dashboard';
$isHakimPage = Auth::role() === 'hakim'
    && in_array((string) ($_GET['page'] ?? ''), ['dashboard', 'hakim-profil', 'hakim-pengaturan', 'chat-hakim'], true);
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
$currentPortalPage = (string) ($_GET['page'] ?? '');
$currentPortalView = (string) ($_GET['view'] ?? 'info');
$servicePageTitles = [
    'riset' => 'Penelitian / Riset',
    'skripsi' => 'Skripsi / Tugas Akhir',
    'narasumber' => 'Narasumber',
];
$statusService = (string) ($_GET['service'] ?? '');
$isPublicStatusPage = Auth::user() === null
    && $currentPortalPage === 'cek-pengajuan'
    && in_array($statusService, ['pkl', 'riset', 'skripsi', 'narasumber'], true);
$isPemohonPage = Auth::role() === 'pemohon'
    && in_array($currentPortalPage, ['dashboard', 'pkl', 'riset', 'skripsi', 'narasumber', 'chat-hakim'], true);
$isPublicPklPage = Auth::user() === null
    && ($currentPortalPage === 'pkl' || ($isPublicStatusPage && $statusService === 'pkl'));
$isHomePage = (string) ($_GET['page'] ?? 'home') === 'home';
$isPublicServicePage = Auth::user() === null
    && (isset($servicePageTitles[$currentPortalPage])
        || ($isPublicStatusPage && isset($servicePageTitles[$statusService])));
$isEducationServicePortalPage = $isPublicPklPage
    || $isPublicServicePage
    || $isPublicStatusPage
    || ($isPemohonPage && isset($servicePageTitles[$currentPortalPage]));
$hasPengadilanLogo = is_file(BASE_PATH . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'logo.png')
    && is_readable(BASE_PATH . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'logo.png');
$bodyClass = $isKesekretariatanDashboard
    ? 'secretariat-dashboard-page'
    : ($isHakimPage
        ? 'secretariat-dashboard-page'
        : ($isHukumPage
            ? 'secretariat-dashboard-page hukum-page'
            : (($isPemohonPage || $isPublicPklPage || $isPublicServicePage || $isPublicStatusPage)
                ? 'secretariat-dashboard-page pemohon-portal-page' . ($isEducationServicePortalPage ? ' education-service-portal-page' : '')
                : 'home-page general-site-page')));
?>
<body class="<?= e($bodyClass) ?>">
<?php if ($isKesekretariatanDashboard): ?>
    <?php
    $currentSecretariatView = $activeView ?? (string) ($_GET['view'] ?? 'overview');
    $secretariatMenu = [
        ['view' => 'overview', 'label' => 'Dashboard', 'icon' => 'home'],
        ['view' => 'antrean', 'label' => 'Antrean Penempatan', 'icon' => 'inbox'],
        ['view' => 'jadwal', 'label' => 'Jadwal Penempatan', 'icon' => 'calendar'],
        ['view' => 'dokumen', 'label' => 'Dokumen Terbaru', 'icon' => 'folder'],
        ['view' => 'notifikasi', 'label' => 'Notifikasi', 'icon' => 'bell'],
        ['view' => 'rekap', 'label' => 'Rekapitulasi', 'icon' => 'chart'],
        ['view' => 'kuota', 'label' => 'Kuota Magang', 'icon' => 'briefcase'],
    ];
    ?>
<header class="secretariat-topbar">
    <nav class="home-top-nav" aria-label="Navigasi SIPENDI">
        <a href="index.php?page=home">Beranda</a>
        <a href="index.php?page=home#tentang">Tentang</a>
        <a href="index.php?page=home#layanan">Informasi</a>
        <a href="index.php?page=home#alur">Panduan</a>
        <a href="index.php?page=home#kontak">Kontak</a>
    </nav>
    <time class="home-date" datetime="<?= e(date('Y-m-d')) ?>"><span><?= ui_icon('calendar') ?></span><?= e(date('d/m/Y')) ?></time>
    <div class="secretariat-tools">
        <form class="secretariat-search" id="secretariat-search" role="search">
            <label class="visually-hidden" for="secretariat-search-input">Cari informasi dashboard</label>
            <input id="secretariat-search-input" type="search" placeholder="Cari informasi..." autocomplete="off">
            <button type="submit" aria-label="Cari">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 4.5 4.5"></path></svg>
            </button>
            <span class="secretariat-search-status" id="secretariat-search-status" role="status" aria-live="polite"></span>
        </form>
        <a class="secretariat-notification-button" href="index.php?page=dashboard&amp;view=notifikasi" aria-label="Notifikasi, <?= number_format($ringkasan['notifikasi_baru']) ?> belum dibaca" title="Lihat notifikasi">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path><path d="M10 21h4"></path></svg>
            <?php if ($ringkasan['notifikasi_baru'] > 0): ?>
                <span class="secretariat-notification-badge"><?= $ringkasan['notifikasi_baru'] > 9 ? '9+' : number_format($ringkasan['notifikasi_baru']) ?></span>
            <?php endif; ?>
        </a>
        <div class="secretariat-account">
            <span class="secretariat-account-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr(Auth::user()['nama'], 0, 1, 'UTF-8'), 'UTF-8')) ?></span>
            <span><strong><?= e(Auth::user()['nama']) ?></strong><small>Bagian Kesekretariatan</small></span>
            <form class="js-logout-form" method="post" action="index.php?page=logout">
                <?= csrf_field() ?>
                <button class="button button-small button-quiet" type="submit">Keluar</button>
            </form>
        </div>
    </div>
</header>
<div class="secretariat-shell">
    <aside class="secretariat-sidebar" aria-label="Menu dashboard">
        <a class="brand home-brand secretariat-sidebar-brand" href="index.php?page=home">
            <?php if ($hasPengadilanLogo): ?>
                <img class="brand-mark" src="assets/img/logo.png" alt="" aria-hidden="true">
            <?php else: ?>
                <span class="brand-mark brand-mark-fallback" aria-hidden="true"><?= ui_icon('landmark') ?></span>
            <?php endif; ?>
            <span><strong>SIPENDI</strong><small>Sistem Informasi Pendidikan<br>Pengadilan Negeri Yogyakarta</small></span>
        </a>
        <p class="secretariat-sidebar-label">MENU UTAMA</p>
        <?php foreach ($secretariatMenu as $menu): ?>
            <?php $isCurrent = $currentSecretariatView === $menu['view']; ?>
            <a class="<?= $isCurrent ? 'is-current' : '' ?>" href="index.php?page=dashboard<?= $menu['view'] !== 'overview' ? '&amp;view=' . e($menu['view']) : '' ?>"<?= $isCurrent ? ' aria-current="page"' : '' ?>>
                <span><?= ui_icon($menu['icon']) ?></span><?= e($menu['label']) ?>
            </a>
        <?php endforeach; ?>
    </aside>
    <main class="secretariat-content">
        <?php $notice = flash(); ?>
        <?php if ($notice): ?>
            <div class="notice <?= e($notice['type']) ?>" role="status"><?= e($notice['msg']) ?></div>
        <?php endif; ?>
        <?= $content ?>
    </main>
</div>
<?php require __DIR__ . '/footer.php'; ?>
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
    document.querySelectorAll('.quota-edit-button').forEach((button) => {
        button.addEventListener('click', () => {
            const form = document.querySelector('.quota-form');
            if (!form) return;
            form.querySelector('[name="unit_id"]').value = button.dataset.unit;
            form.querySelector('[name="periode"]').value = button.dataset.period;
            form.querySelector('[name="kuota"]').value = button.dataset.kuota;
            form.scrollIntoView({ behavior: 'smooth', block: 'start' });
            form.querySelector('[name="kuota"]').focus();
        });
    });

    const placementSelects = Array.from(document.querySelectorAll('.ops-participant select[name^="peserta_unit"]'));

    function updatePlacementQuotaLabels() {
        const selectedByUnit = {};
        placementSelects.forEach((select) => {
            if (select.value !== '') {
                selectedByUnit[select.value] = (selectedByUnit[select.value] || 0) + 1;
            }
        });

        placementSelects.forEach((select) => {
            Array.from(select.options).forEach((option) => {
                if (option.value === '') return;

                const baseQuota = Number(option.dataset.sisa);
                if (!Number.isFinite(baseQuota)) return;

                const selectedCount = selectedByUnit[option.value] || 0;
                const available = Math.max(baseQuota - selectedCount, 0);
                option.textContent = `${option.dataset.unitName} (${available} kuota tersedia)`;
                option.disabled = available < 1 && option !== select.options[select.selectedIndex];
            });
        });
    }

    placementSelects.forEach((select) => {
        select.addEventListener('change', updatePlacementQuotaLabels);
    });
    updatePlacementQuotaLabels();
</script>
<?php elseif ($isHukumPage || $isHakimPage): ?>
    <?php
    $currentHukumPage = (string) ($_GET['page'] ?? 'dashboard');
    $isHakimLayout = $isHakimPage;
    $currentDashboardView = $isHakimLayout
        ? ($activeView ?? (string) ($_GET['view'] ?? 'overview'))
        : 'overview';
    $dashboardMenu = $isHakimLayout
        ? [
            ['page' => 'dashboard', 'label' => 'Beranda', 'icon' => 'home'],
            ['page' => 'dashboard', 'view' => 'jadwal', 'label' => 'Jadwal Kegiatan', 'icon' => 'calendar'],
            ['page' => 'dashboard', 'view' => 'pengingat', 'label' => 'Pengingat', 'icon' => 'bell'],
            ['page' => 'dashboard', 'view' => 'dokumen', 'label' => 'Proposal / Makalah', 'icon' => 'document'],
            ['page' => 'dashboard', 'view' => 'surat-tugas', 'label' => 'Surat Tugas', 'icon' => 'document-check'],
            ['page' => 'dashboard', 'view' => 'pengajuan-terkait', 'label' => 'Pengajuan Terkait', 'icon' => 'inbox'],
            ['page' => 'chat-hakim', 'label' => 'Chat Pemohon', 'icon' => 'mail'],
            ['page' => 'hakim-profil', 'label' => 'Profil Saya', 'icon' => 'user'],
            ['page' => 'hakim-pengaturan', 'label' => 'Pengaturan', 'icon' => 'settings'],
        ]
        : [
            ['page' => 'dashboard', 'label' => 'Beranda', 'icon' => 'home'],
            ['page' => 'hukum-verifikasi', 'label' => 'Verifikasi Pengajuan', 'icon' => 'document-check'],
            ['page' => 'hukum-kegiatan', 'label' => 'Manajemen Kegiatan', 'icon' => 'briefcase'],
            ['page' => 'hukum-penunjukkan-hakim', 'label' => 'Penunjukkan Hakim', 'icon' => 'gavel'],
            ['page' => 'hukum-pelatihan-hakim', 'label' => 'Data Pelatihan Hakim', 'icon' => 'graduation'],
            ['page' => 'hukum-jadwal-kegiatan', 'label' => 'Jadwal Kegiatan', 'icon' => 'calendar'],
            ['page' => 'hukum-laporan', 'label' => 'Laporan', 'icon' => 'chart'],
            ['page' => 'hukum-dokumentasi', 'label' => 'Dokumentasi', 'icon' => 'folder'],
        ];
    $dashboardRoleLabel = $isHakimLayout ? 'Hakim' : 'Bagian Hukum';
    ?>
<header class="secretariat-topbar">
    <?php if (!$isHakimLayout): ?>
    <nav class="home-top-nav" aria-label="Navigasi SIPENDI">
        <a href="index.php?page=home">Beranda</a>
        <a href="index.php?page=home#tentang">Tentang</a>
        <a href="index.php?page=home#layanan">Informasi</a>
        <a href="index.php?page=home#alur">Panduan</a>
        <a href="index.php?page=home#kontak">Kontak</a>
    </nav>
    <?php endif; ?>
    <time class="home-date" datetime="<?= e(date('Y-m-d')) ?>"><span><?= ui_icon('calendar') ?></span><?= e(date('d/m/Y')) ?></time>
    <div class="secretariat-tools">
        <div class="secretariat-account">
            <span class="secretariat-account-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr(Auth::user()['nama'], 0, 1, 'UTF-8'), 'UTF-8')) ?></span>
            <span><strong><?= e(Auth::user()['nama']) ?></strong><small><?= e($dashboardRoleLabel) ?></small></span>
            <form class="js-logout-form" method="post" action="index.php?page=logout">
                <?= csrf_field() ?>
                <button class="button button-small button-quiet" type="submit">Keluar</button>
            </form>
        </div>
    </div>
</header>
<div class="secretariat-shell">
    <aside class="secretariat-sidebar" aria-label="Menu dashboard <?= e($dashboardRoleLabel) ?>">
        <a class="brand home-brand secretariat-sidebar-brand" href="index.php?page=<?= $isHakimLayout ? 'dashboard' : 'home' ?>">
            <?php if ($hasPengadilanLogo): ?>
                <img class="brand-mark" src="assets/img/logo.png" alt="" aria-hidden="true">
            <?php else: ?>
                <span class="brand-mark brand-mark-fallback" aria-hidden="true"><?= ui_icon('landmark') ?></span>
            <?php endif; ?>
            <span><strong>SIPENDI</strong><small>Sistem Informasi Pendidikan<br>Pengadilan Negeri Yogyakarta</small></span>
        </a>
        <p class="secretariat-sidebar-label">MENU UTAMA</p>
        <?php foreach ($dashboardMenu as $menu): ?>
            <?php
            $menuView = $menu['view'] ?? 'overview';
            $isCurrent = $currentHukumPage === $menu['page'] && $currentDashboardView === $menuView;
            ?>
            <a class="<?= $isCurrent ? 'is-current' : '' ?>" href="index.php?page=<?= e($menu['page']) ?><?= $menuView !== 'overview' ? '&amp;view=' . e($menuView) : '' ?>"<?= $isCurrent ? ' aria-current="page"' : '' ?>>
                <span><?= ui_icon($menu['icon']) ?></span><?= e($menu['label']) ?>
            </a>
        <?php endforeach; ?>
    </aside>
    <main class="secretariat-content">
        <?php $notice = flash(); ?>
        <?php if ($notice): ?>
            <div class="notice <?= e($notice['type']) ?>" role="status"><?= e($notice['msg']) ?></div>
        <?php endif; ?>
        <?= $content ?>
    </main>
</div>
<?php require __DIR__ . '/footer.php'; ?>
<?php elseif ($isPemohonPage || $isPublicPklPage || $isPublicServicePage || $isPublicStatusPage): ?>
    <?php
    $currentPemohonPage = $isPublicStatusPage ? $statusService : ($currentPortalPage ?: 'dashboard');
    if ($isPemohonPage) {
        $pemohonMenu = [
            ['page' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home'],
            ['page' => 'chat-hakim', 'label' => 'Chat Hakim', 'icon' => 'mail'],
        ];
        $layananPemohon = [
            'pkl_magang' => [
                ['page' => 'pkl', 'label' => 'PKL / Magang', 'icon' => 'briefcase'],
                ['page' => 'pkl', 'view' => 'kuota', 'label' => 'Kuota & Penempatan', 'icon' => 'calendar'],
                ['page' => 'pkl', 'view' => 'formulir', 'label' => 'Formulir Pengajuan PKL', 'icon' => 'plus'],
                ['page' => 'pkl', 'view' => 'status', 'label' => 'Status Pengajuan PKL', 'icon' => 'clock'],
            ],
            'penelitian_riset' => [
                ['page' => 'riset', 'label' => 'Penelitian / Riset', 'icon' => 'file-search'],
                ['page' => 'riset', 'view' => 'formulir', 'label' => 'Formulir Pengajuan Riset', 'icon' => 'plus'],
                ['page' => 'riset', 'view' => 'status', 'label' => 'Status Pengajuan Riset', 'icon' => 'clock'],
            ],
            'skripsi_ta' => [
                ['page' => 'skripsi', 'label' => 'Skripsi / Tugas Akhir', 'icon' => 'document'],
                ['page' => 'skripsi', 'view' => 'formulir', 'label' => 'Formulir Pengajuan Skripsi', 'icon' => 'plus'],
                ['page' => 'skripsi', 'view' => 'status', 'label' => 'Status Pengajuan Skripsi', 'icon' => 'clock'],
            ],
            'narasumber' => [
                ['page' => 'narasumber', 'label' => 'Narasumber', 'icon' => 'users'],
                ['page' => 'narasumber', 'view' => 'formulir', 'label' => 'Formulir Pengajuan Narasumber', 'icon' => 'plus'],
                ['page' => 'narasumber', 'view' => 'status', 'label' => 'Status Pengajuan Narasumber', 'icon' => 'clock'],
            ],
        ];
        foreach ($layananPemohon as $jenis => $menuLayanan) {
            if (in_array($jenis, $jenisPengajuanPemohon ?? [], true)) {
                array_push($pemohonMenu, ...$menuLayanan);
            }
        }
    } else {
        $pemohonMenu = $isPublicPklPage ? [
            ['page' => 'home', 'label' => 'Beranda', 'icon' => 'home'],
            ['page' => 'pkl', 'label' => 'PKL / Magang', 'icon' => 'briefcase'],
            ['page' => 'pkl', 'view' => 'kuota', 'label' => 'Kuota & Penempatan', 'icon' => 'calendar'],
            ['page' => 'pkl', 'view' => 'formulir', 'label' => 'Formulir Pengajuan', 'icon' => 'plus'],
            ['page' => 'cek-pengajuan', 'service' => 'pkl', 'label' => 'Cek Status', 'icon' => 'clock'],
        ] : [
            ['page' => 'home', 'label' => 'Beranda', 'icon' => 'home'],
            ['page' => $currentPemohonPage, 'label' => $servicePageTitles[$currentPemohonPage], 'icon' => 'briefcase'],
            ['page' => $currentPemohonPage, 'view' => 'formulir', 'label' => 'Formulir Pengajuan', 'icon' => 'plus'],
            ['page' => 'cek-pengajuan', 'service' => $currentPemohonPage, 'label' => 'Cek Status', 'icon' => 'clock'],
        ];
    }
    $portalSidebarLabel = $isPemohonPage
        ? 'MENU PEMOHON'
        : ($isPublicPklPage ? 'LAYANAN PKL / MAGANG' : 'LAYANAN ' . mb_strtoupper($servicePageTitles[$currentPemohonPage], 'UTF-8'));
    ?>
<header class="secretariat-topbar">
    <nav class="home-top-nav" aria-label="Navigasi SIPENDI">
        <a href="index.php?page=home">Beranda</a>
        <a href="index.php?page=home#tentang">Tentang</a>
        <a href="index.php?page=home#layanan">Informasi</a>
        <a href="index.php?page=home#alur">Panduan</a>
        <a href="index.php?page=home#kontak">Kontak</a>
    </nav>
    <time class="home-date" datetime="<?= e(date('Y-m-d')) ?>"><span><?= ui_icon('calendar') ?></span><?= e(date('d/m/Y')) ?></time>
    <div class="secretariat-tools">
        <?php if ($isPemohonPage): ?>
        <div class="secretariat-account">
            <span class="secretariat-account-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr(Auth::user()['nama'], 0, 1, 'UTF-8'), 'UTF-8')) ?></span>
            <span><strong><?= e(Auth::user()['nama']) ?></strong><small>Area Pemohon</small></span>
            <form class="js-logout-form" method="post" action="index.php?page=logout">
                <?= csrf_field() ?>
                <button class="button button-small button-quiet" type="submit">Keluar</button>
            </form>
        </div>
        <?php else: ?>
        <div class="secretariat-account">
            <a class="button button-small button-quiet" href="index.php?page=cek-pengajuan&amp;service=<?= e($currentPemohonPage) ?>">Cek Status</a>
            <a class="button button-small" href="index.php?page=login">Masuk</a>
        </div>
        <?php endif; ?>
    </div>
</header>
<div class="secretariat-shell">
    <aside class="secretariat-sidebar" aria-label="<?= e($portalSidebarLabel) ?>">
        <a class="brand home-brand secretariat-sidebar-brand" href="index.php?page=home">
            <?php if ($hasPengadilanLogo): ?>
                <img class="brand-mark" src="assets/img/logo.png" alt="" aria-hidden="true">
            <?php else: ?>
                <span class="brand-mark brand-mark-fallback" aria-hidden="true"><?= ui_icon('landmark') ?></span>
            <?php endif; ?>
            <span><strong>SIPENDI</strong><small>Sistem Informasi Pendidikan<br>Pengadilan Negeri Yogyakarta</small></span>
        </a>
        <p class="secretariat-sidebar-label"><?= e($portalSidebarLabel) ?></p>
        <?php foreach ($pemohonMenu as $menu): ?>
            <?php
            $menuView = $menu['view'] ?? 'info';
            $isCurrent = $currentPortalPage === $menu['page'] && $currentPortalView === $menuView;
            $isSubmenu = isset($menu['view']) || (isset($menu['service']) && !$isPemohonPage);
            $menuHref = 'index.php?page=' . $menu['page']
                . (isset($menu['view']) ? '&view=' . $menu['view'] : '')
                . (isset($menu['service']) ? '&service=' . $menu['service'] : '');
            ?>
            <a class="<?= ($isCurrent ? 'is-current ' : '') . ($isSubmenu ? 'is-submenu' : '') ?>" href="<?= e($menuHref) ?>"<?= $isCurrent ? ' aria-current="page"' : '' ?>>
                <span><?= ui_icon($menu['icon']) ?></span><?= e($menu['label']) ?>
            </a>
        <?php endforeach; ?>
    </aside>
    <main class="secretariat-content">
        <?php $notice = flash(); ?>
        <?php if ($notice): ?>
            <div class="notice <?= e($notice['type']) ?>" role="status"><?= e($notice['msg']) ?></div>
        <?php endif; ?>
        <?= $content ?>
    </main>
</div>
<?php require __DIR__ . '/footer.php'; ?>
<?php elseif ($isHomePage): ?>
<div class="home-layout">
    <aside class="home-sidebar">
        <a class="brand home-brand" href="index.php?page=home">
            <?php if ($hasPengadilanLogo): ?>
                <img class="brand-mark" src="assets/img/logo.png" alt="" aria-hidden="true">
            <?php else: ?>
                <span class="brand-mark brand-mark-fallback" aria-hidden="true"><?= ui_icon('landmark') ?></span>
            <?php endif; ?>
            <span><strong>SIPENDI</strong><small>Sistem Informasi Pendidikan<br>Pengadilan Negeri Yogyakarta</small></span>
        </a>
        <nav class="home-side-nav" aria-label="Layanan utama">
            <a class="is-active" href="index.php?page=home"><span><?= ui_icon('home') ?></span>Beranda</a>
            <a href="index.php?page=pkl"><span><?= ui_icon('briefcase') ?></span>PKL / Magang</a>
            <a href="index.php?page=riset"><span><?= ui_icon('file-search') ?></span>Penelitian / Riset</a>
            <a href="index.php?page=skripsi"><span><?= ui_icon('document') ?></span>Skripsi / Tugas Akhir</a>
            <a href="index.php?page=narasumber"><span><?= ui_icon('users') ?></span>Narasumber</a>
            <a href="index.php?page=cek-pengajuan"><span><?= ui_icon('search') ?></span>Cek Status</a>
        </nav>
    </aside>
    <div class="home-main-column">
        <header class="home-topbar">
            <nav class="home-top-nav" aria-label="Navigasi beranda">
                <a class="is-active" href="index.php?page=home">Beranda</a>
                <a href="#tentang">Tentang</a>
                <a href="#layanan">Informasi</a>
                <a href="#alur">Panduan</a>
                <a href="#kontak">Kontak</a>
            </nav>
            <form class="home-search" id="home-service-search" role="search">
                <label class="visually-hidden" for="home-search-input">Cari layanan</label>
                <input id="home-search-input" type="search" placeholder="Cari informasi...">
                <button type="submit" aria-label="Cari"><?= ui_icon('search') ?></button>
            </form>
            <time class="home-date" datetime="<?= e(date('Y-m-d')) ?>"><span><?= ui_icon('calendar') ?></span><?= e(date('d/m/Y')) ?></time>
            <?php if (Auth::user()): ?>
                <a class="home-login" href="index.php?page=dashboard"><?= ui_icon('user') ?><?= e(Auth::user()['nama']) ?></a>
            <?php else: ?>
                <a class="home-login" href="index.php?page=login"><?= ui_icon('user') ?>Masuk</a>
            <?php endif; ?>
        </header>
        <main class="home-content">
            <?php $notice = flash(); ?>
            <?php if ($notice): ?>
                <div class="notice <?= e($notice['type']) ?>" role="status"><?= e($notice['msg']) ?></div>
            <?php endif; ?>
            <?= $content ?>
        </main>
        <?php require __DIR__ . '/footer.php'; ?>
    </div>
</div>
<script>
    const homeSearchForm = document.getElementById('home-service-search');
    const homeSearchInput = document.getElementById('home-search-input');
    const homeSearchStatus = document.getElementById('home-search-status');
    const homeServiceCards = document.querySelectorAll('.home-service-card');

    homeSearchForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const query = homeSearchInput.value.trim().toLocaleLowerCase('id-ID');
        let matches = 0;
        homeServiceCards.forEach((card) => {
            const isMatch = query === '' || card.textContent.toLocaleLowerCase('id-ID').includes(query);
            card.hidden = !isMatch;
            if (isMatch) matches += 1;
        });
        homeSearchStatus.textContent = matches === 0 ? 'Layanan tidak ditemukan.' : `${matches} layanan ditemukan.`;
        document.getElementById('layanan').scrollIntoView({ behavior: 'smooth' });
    });
    homeSearchInput.addEventListener('input', () => {
        if (homeSearchInput.value.trim() === '') {
            homeServiceCards.forEach((card) => { card.hidden = false; });
            homeSearchStatus.textContent = '';
        }
    });
</script>
<?php else: ?>
<div class="home-layout">
    <aside class="home-sidebar">
        <a class="brand home-brand" href="index.php?page=home">
            <?php if ($hasPengadilanLogo): ?>
                <img class="brand-mark" src="assets/img/logo.png" alt="" aria-hidden="true">
            <?php else: ?>
                <span class="brand-mark brand-mark-fallback" aria-hidden="true"><?= ui_icon('landmark') ?></span>
            <?php endif; ?>
            <span><strong>SIPENDI</strong><small>Sistem Informasi Pendidikan<br>Pengadilan Negeri Yogyakarta</small></span>
        </a>
        <nav class="home-side-nav" aria-label="Layanan utama">
            <a href="index.php?page=home"><span><?= ui_icon('home') ?></span>Beranda</a>
            <a href="index.php?page=pkl"><span><?= ui_icon('briefcase') ?></span>PKL / Magang</a>
            <a href="index.php?page=riset"><span><?= ui_icon('file-search') ?></span>Penelitian / Riset</a>
            <a href="index.php?page=skripsi"><span><?= ui_icon('document') ?></span>Skripsi / Tugas Akhir</a>
            <a href="index.php?page=narasumber"><span><?= ui_icon('users') ?></span>Narasumber</a>
            <a class="<?= $currentPortalPage === 'cek-pengajuan' ? 'is-active' : '' ?>" href="index.php?page=cek-pengajuan"><span><?= ui_icon('search') ?></span>Cek Status</a>
        </nav>
    </aside>
    <div class="home-main-column">
        <header class="home-topbar">
            <nav class="home-top-nav" aria-label="Navigasi SIPENDI">
                <a href="index.php?page=home">Beranda</a>
                <a href="index.php?page=home#tentang">Tentang</a>
                <a href="index.php?page=home#layanan">Informasi</a>
                <a href="index.php?page=home#alur">Panduan</a>
                <a href="index.php?page=home#kontak">Kontak</a>
            </nav>
            <time class="home-date" datetime="<?= e(date('Y-m-d')) ?>"><span><?= ui_icon('calendar') ?></span><?= e(date('d/m/Y')) ?></time>
            <?php if (Auth::user()): ?>
                <a class="home-login" href="index.php?page=dashboard"><?= ui_icon('user') ?><?= e(Auth::user()['nama']) ?></a>
                <form class="home-logout-form js-logout-form" method="post" action="index.php?page=logout">
                    <?= csrf_field() ?>
                    <button class="button button-small button-quiet" type="submit">Keluar</button>
                </form>
            <?php else: ?>
                <a class="home-login home-login-secondary" href="index.php?page=cek-pengajuan">Cek Status</a>
                <a class="home-login" href="index.php?page=login"><?= ui_icon('user') ?>Masuk</a>
            <?php endif; ?>
        </header>
        <main class="home-content">
            <div class="container">
                <?php $notice = flash(); ?>
                <?php if ($notice): ?>
                    <div class="notice <?= e($notice['type']) ?>" role="status"><?= e($notice['msg']) ?></div>
                <?php endif; ?>
                <?= $content ?>
            </div>
        </main>
        <?php require __DIR__ . '/footer.php'; ?>
    </div>
</div>
<?php endif; ?>
<button class="back-to-top" id="back-to-top" type="button" aria-label="Kembali ke atas" title="Kembali ke atas" hidden>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m6 14 6-6 6 6"></path>
        <path d="M12 8v12"></path>
    </svg>
</button>
<script>
    const backToTopButton = document.getElementById('back-to-top');
    const updateBackToTopVisibility = () => {
        backToTopButton.hidden = window.scrollY < 360;
    };

    window.addEventListener('scroll', updateBackToTopVisibility, { passive: true });
    updateBackToTopVisibility();
    backToTopButton.addEventListener('click', () => {
        const behavior = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
        window.scrollTo({ top: 0, behavior });
    });
</script>
<?php if (Auth::user()): ?>
<dialog class="logout-confirm-dialog" id="logout-confirm-dialog" aria-labelledby="logout-confirm-title">
    <div class="logout-confirm-card">
        <span class="logout-confirm-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10 17l5-5-5-5M15 12H3"></path>
                <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path>
            </svg>
        </span>
        <p class="secretariat-eyebrow">Konfirmasi akun</p>
        <h2 id="logout-confirm-title">Keluar dari SIPENDI?</h2>
        <div class="logout-confirm-actions">
            <button class="button button-outline" id="cancel-logout" type="button">Tetap di halaman</button>
            <button class="button button-danger" id="confirm-logout" type="button">Ya, keluar</button>
        </div>
    </div>
</dialog>
<script>
    const logoutDialog = document.getElementById('logout-confirm-dialog');
    let logoutFormToSubmit = null;
    let confirmedLogoutSubmission = false;

    document.addEventListener('submit', (event) => {
        if (!(event.target instanceof HTMLFormElement) || !event.target.matches('.js-logout-form')) return;
        if (confirmedLogoutSubmission) {
            confirmedLogoutSubmission = false;
            return;
        }
        event.preventDefault();
        logoutFormToSubmit = event.target;
        logoutDialog.showModal();
    });

    document.getElementById('cancel-logout').addEventListener('click', () => {
        logoutFormToSubmit = null;
        logoutDialog.close();
    });

    document.getElementById('confirm-logout').addEventListener('click', () => {
        if (!logoutFormToSubmit) return;
        const form = logoutFormToSubmit;
        logoutFormToSubmit = null;
        confirmedLogoutSubmission = true;
        logoutDialog.close();
        form.requestSubmit();
    });
</script>
<?php endif; ?>
</body>
</html>
