<?php
$namaHakim = Auth::user()['nama'] ?? 'Hakim';
$hariIni = new DateTimeImmutable('today');
$bulan = (int) $hariIni->format('n');
$tahun = (int) $hariIni->format('Y');
$namaBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];
$awalBulan = new DateTimeImmutable(sprintf('%04d-%02d-01', $tahun, $bulan));
$hariPertama = (int) $awalBulan->format('N') - 1;
$jmlHari = (int) $awalBulan->format('t');
?>
<div class="hakim-shell">
    <aside class="hakim-sidebar">
        <a class="hakim-brand" href="index.php?page=dashboard" aria-label="SIPENDI Beranda">
            <span class="hakim-brand-mark">⚖</span>
            <span><strong>SIPENDI</strong><small>Sistem Informasi Pendidikan<br>Pengadilan Negeri Yogyakarta</small></span>
        </a>

        <nav class="hakim-menu" aria-label="Menu Hakim">
            <a class="active" href="index.php?page=dashboard"><span>⌂</span><b>Beranda</b></a>
            <a href="#jadwal"><span>▣</span><b>Jadwal Kegiatan</b><i>›</i></a>
            <a href="#pengingat"><span>♟</span><b>Pengingat</b><i>›</i></a>
            <a href="#dokumen"><span>▤</span><b>Proposal / Makalah</b><i>›</i></a>
            <a href="#surat-tugas"><span>▧</span><b>Surat Tugas</b><i>›</i></a>
            <a href="#pesan"><span>✉</span><b>Pesan dari Mahasiswa</b><i>›</i></a>
            <a href="#kalender"><span>▦</span><b>Kalender</b></a>
            <a href="#"><span>♙</span><b>Profil Saya</b></a>
            <a href="#"><span>⚙</span><b>Pengaturan</b></a>
        </nav>

        <div class="hakim-sidebar-quote">
            <strong>“Integritas Ilmu,<br>Wujudkan Adil”</strong>
            <span>yang Lebih Baik</span>
        </div>
    </aside>

    <main class="hakim-main">
        <header class="hakim-topbar">
            <div></div>
            <div class="hakim-account">
                <button class="hakim-search" type="button" aria-label="Cari">⌕ <span>Cari informasi...</span></button>
                <button class="hakim-bell" type="button" aria-label="Notifikasi">♟</button>
                <div class="hakim-avatar">AR</div>
                <div class="hakim-user"><strong><?= e($namaHakim) ?></strong><small>Hakim Pengadilan Negeri Yogyakarta</small></div>
                <form method="post" action="index.php?page=logout" title="Keluar">
                    <?= csrf_field() ?>
                    <button class="hakim-logout" type="submit">⌄</button>
                </form>
            </div>
        </header>

        <div class="hakim-banner">
            <div>
                <p>Selamat Datang,</p>
                <h1><?= e($namaHakim) ?></h1>
                <span>Hakim Pengadilan Negeri Yogyakarta</span>
                <em>“Integritas, Profesionalitas, dan Pelayanan yang Lebih Baik”</em>
            </div>
            <div class="banner-art"><span class="sun"></span><span class="building">⚖</span></div>
        </div>

        <section class="hakim-metrics" aria-label="Ringkasan">
            <a href="#jadwal" class="hakim-metric"><b class="metric-icon green">▣</b><span><strong>0</strong><small>Jadwal Kegiatan</small></span><i>›</i></a>
            <a href="#pengingat" class="hakim-metric"><b class="metric-icon gold">♟</b><span><strong>0</strong><small>Pengingat</small></span><i>›</i></a>
            <a href="#dokumen" class="hakim-metric"><b class="metric-icon blue">▤</b><span><strong>0</strong><small>Proposal / Makalah</small></span><i>›</i></a>
            <a href="#surat-tugas" class="hakim-metric"><b class="metric-icon red">▧</b><span><strong>0</strong><small>Surat Tugas</small></span><i>›</i></a>
            <a href="#pesan" class="hakim-metric"><b class="metric-icon purple">✉</b><span><strong>0</strong><small>Pesan Mahasiswa<br>Belum Dibaca</small></span><i>›</i></a>
        </section>

        <section class="hakim-grid">
            <article class="hakim-panel schedule" id="jadwal">
                <div class="panel-heading"><h2>▣ <span>Jadwal Kegiatan Saya</span></h2></div>
                <div class="schedule-list">
                    <p class="hakim-empty-state pkl-empty">Belum ada jadwal kegiatan.</p>
                </div>
            </article>

            <article class="hakim-panel calendar" id="kalender">
                <div class="panel-heading"><h2>▦ <span>Kalender Kegiatan</span></h2></div>
                <div class="calendar-head"><b>‹</b><strong><?= $namaBulan[$bulan] ?> <?= $tahun ?></strong><b>›</b></div>
                <div class="calendar-grid">
                    <span class="dow">Min</span><span class="dow">Sen</span><span class="dow">Sel</span><span class="dow">Rab</span><span class="dow">Kam</span><span class="dow">Jum</span><span class="dow">Sab</span>
                    <?php for ($i = 0; $i < $hariPertama; $i++): ?><span class="muted"></span><?php endfor; ?>
                    <?php for ($d = 1; $d <= $jmlHari; $d++): ?>
                        <span class="day<?= $d === (int) $hariIni->format('j') ? ' today' : '' ?>"><?= $d ?></span>
                    <?php endfor; ?>
                </div>
                <div class="calendar-events">
                    <p class="hakim-empty-state pkl-empty">Belum ada kegiatan.</p>
                </div>
            </article>
        </section>

        <section class="hakim-bottom" id="pengingat">
            <article class="hakim-panel mini-panel">
                <div class="panel-heading"><h2>♟ <span>Pengingat</span></h2></div>
                <p class="hakim-empty-state pkl-empty">Belum ada pengingat.</p>
            </article>

            <article class="hakim-panel mini-panel" id="dokumen">
                <div class="panel-heading"><h2>▤ <span>Proposal / Makalah</span></h2></div>
                <p class="hakim-empty-state pkl-empty">Belum ada proposal atau makalah.</p>
            </article>

            <article class="hakim-panel mini-panel" id="surat-tugas">
                <div class="panel-heading"><h2>▧ <span>Surat Tugas</span></h2></div>
                <p class="hakim-empty-state pkl-empty">Belum ada surat tugas.</p>
            </article>
        </section>

        <section class="hakim-panel message-panel" id="pesan">
            <div class="panel-heading"><h2>✉ <span>Pesan dari Mahasiswa</span></h2></div>
            <p class="hakim-empty-state pkl-empty">Belum ada pesan dari mahasiswa.</p>
        </section>
    </main>
</div>
