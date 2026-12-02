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
            <a href="#pengingat"><span>♟</span><b>Pengingat</b><em>3</em></a>
            <a href="#dokumen"><span>▤</span><b>Proposal / Makalah</b><i>›</i></a>
            <a href="#dokumen"><span>▧</span><b>Surat Tugas</b><i>›</i></a>
            <a href="#pesan"><span>✉</span><b>Pesan dari Mahasiswa</b><em>2</em></a>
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
                <button class="hakim-bell" type="button" aria-label="Notifikasi">♟<b>3</b></button>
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
            <a href="#jadwal" class="hakim-metric"><b class="metric-icon green">▣</b><span><strong>3</strong><small>Jadwal Kegiatan</small></span><i>›</i></a>
            <a href="#pengingat" class="hakim-metric"><b class="metric-icon gold">♟</b><span><strong>2</strong><small>Pengingat</small></span><i>›</i></a>
            <a href="#dokumen" class="hakim-metric"><b class="metric-icon blue">▤</b><span><strong>5</strong><small>Proposal / Makalah</small></span><i>›</i></a>
            <a href="#dokumen" class="hakim-metric"><b class="metric-icon red">▧</b><span><strong><?= (int) $jumlahKonfirmasi ?></strong><small>Surat Tugas</small></span><i>›</i></a>
            <a href="#pesan" class="hakim-metric"><b class="metric-icon purple">✉</b><span><strong>7</strong><small>Pesan Mahasiswa<br>Belum Dibaca</small></span><i>›</i></a>
        </section>

        <section class="hakim-grid">
            <article class="hakim-panel schedule" id="jadwal">
                <div class="panel-heading"><h2>▣ <span>Jadwal Kegiatan Saya</span></h2><a href="#">Lihat Semua <b>›</b></a></div>
                <div class="schedule-tabs"><button class="active">Minggu Ini</button><button>Bulanan</button><button>Terjasana</button><button>Belum Terlaksana</button></div>
                <div class="schedule-list">
                    <div class="schedule-row"><time><b>12</b><small><?= $namaBulan[$bulan] ?> <?= $tahun ?></small></time><span><b>Judicial Monitoring</b><small>◷ 09.00 - 12.00 WIB &nbsp; ◉ Ruang Sidang Utama</small></span><em>Rapat</em><i>⋮</i></div>
                    <div class="schedule-row"><time><b>13</b><small><?= $namaBulan[$bulan] ?> <?= $tahun ?></small></time><span><b>Kuliah Praktik Peradilan</b><small>◷ 09.00 - 11.00 WIB &nbsp; ◉ STIE Widya Wiracha</small></span><em class="done">Terlelasana</em><i>⋮</i></div>
                    <div class="schedule-row"><time><b>20</b><small><?= $namaBulan[$bulan] ?> <?= $tahun ?></small></time><span><b>Seminar Hukum Pidana</b><small>◷ 09.00 - 12.00 WIB &nbsp; ◉ Universitas Ahmad Dahlan</small></span><em class="confirm">Menunggu Konfirmasi</em><i>⋮</i></div>
                    <div class="schedule-row"><time><b>28</b><small><?= $namaBulan[$bulan] ?> <?= $tahun ?></small></time><span><b>Penelitian / Riset</b><small>◷ 09.00 - 12.00 WIB &nbsp; ◉ Ruang Sidang Utama</small></span><em class="cancel">Dibatalkan</em><i>⋮</i></div>
                </div>
            </article>

            <article class="hakim-panel calendar" id="kalender">
                <div class="panel-heading"><h2>▦ <span>Kalender Kegiatan</span></h2></div>
                <div class="calendar-head"><b>‹</b><strong><?= $namaBulan[$bulan] ?> <?= $tahun ?></strong><b>›</b></div>
                <div class="calendar-grid">
                    <span class="dow">Min</span><span class="dow">Sen</span><span class="dow">Sel</span><span class="dow">Rab</span><span class="dow">Kam</span><span class="dow">Jum</span><span class="dow">Sab</span>
                    <?php for ($i = 0; $i < $hariPertama; $i++): ?><span class="muted"></span><?php endfor; ?>
                    <?php for ($d = 1; $d <= $jmlHari; $d++): ?>
                        <span class="day<?= $d === (int) $hariIni->format('j') ? ' today' : '' ?><?= in_array($d, [12,13,20,28], true) ? ' has-event' : '' ?>"><?= $d ?></span>
                    <?php endfor; ?>
                </div>
                <div class="calendar-events">
                    <strong>Kegiatan pada <?= $hariIni->format('d') ?> <?= $namaBulan[$bulan] ?> <?= $tahun ?></strong>
                    <p><b class="dot gold-dot"></b><span><b>Judicial Monitoring</b><small>◷ 09.00 - 12.00 WIB</small></span></p>
                    <p><b class="dot purple-dot"></b><span><b>Pembimbingan PKL</b><small>◷ 13.00 - 16.00 WIB</small></span></p>
                </div>
            </article>
        </section>

        <section class="hakim-bottom" id="pengingat">
            <article class="hakim-panel mini-panel">
                <div class="panel-heading"><h2>♟ <span>Pengingat</span></h2><a href="#">Lihat Semua</a></div>
                <div class="reminder-row"><b>Judicial Monitoring</b><span>Buku, 12 November 2025 | 09.00 WIB</span></div>
                <div class="reminder-row"><b>Pembimbingan PKL</b><span>Ruang Aula | 13.00 WIB</span></div>
                <div class="reminder-row"><b>Jumat, 15 November 2025</b><span>08.00 WIB</span></div>
            </article>

            <article class="hakim-panel mini-panel" id="dokumen">
                <div class="panel-heading"><h2>▤ <span>Proposal / Makalah</span></h2><a href="#">Lihat Semua</a></div>
                <div class="document-row"><b>▧ Proposal PKL - UGM.pdf</b><small>10 Nov 2025</small><i>⇩</i></div>
                <div class="document-row"><b>▧ Makalah Seminar Hukum Pidana.pdf</b><small>9 Nov 2025</small><i>⇩</i></div>
                <div class="document-row"><b>▧ Proposal Penelitian.pdf</b><small>5 Nov 2025</small><i>⇩</i></div>
            </article>

            <article class="hakim-panel mini-panel">
                <div class="panel-heading"><h2>▧ <span>Surat Tugas</span></h2><a href="#">Lihat Semua</a></div>
                <div class="document-row"><b>▧ Surat Tugas Judicial Monitoring</b><small>10 Nov 2025</small><i>⇩</i></div>
                <div class="document-row"><b>▧ Surat Tugas Pembimbingan PKL</b><small>9 Nov 2025</small><i>⇩</i></div>
                <div class="document-row"><b>▧ Surat Tugas Seminar Hukum Pidana</b><small>5 Nov 2025</small><i>⇩</i></div>
            </article>
        </section>

        <section class="hakim-panel message-panel" id="pesan">
            <div class="panel-heading"><h2>✉ <span>Pesan dari Mahasiswa</span></h2><a href="#">Lihat Semua</a></div>
            <div class="message-row"><b class="student red-student">A</b><span><strong>Andri Putri - UGM</strong><small>Permohonan Bimbingan PKL</small></span><em>Selamat pagi Bapak, saya Andri Putri Mahasiswa UGM memohon bimbingan PKL pada bulan November 2025.</em><time>10.11</time><button>Baca</button></div>
            <div class="message-row"><b class="student blue-student">B</b><span><strong>Bayu Pratama - UND</strong><small>Permohonan Bimbingan Penelitian</small></span><em>Mohon bantuan untuk bimbingan penelitan UGM.</em><time>09.35</time><button>Baca</button></div>
        </section>
    </main>
</div>
