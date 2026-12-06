<?php
$hasSipendiLogo = is_file(UPLOAD_PATH . DIRECTORY_SEPARATOR . 'sipendi_logo.png')
    && is_readable(UPLOAD_PATH . DIRECTORY_SEPARATOR . 'sipendi_logo.png');
?>
<section class="home-hero" id="tentang">
    <div class="home-hero-copy">
        <p class="eyebrow">Selamat datang di</p>
        <h1>SIPENDI</h1>
        <p class="home-hero-subtitle">Sistem Informasi Pendidikan<br>Pengadilan Negeri Yogyakarta</p>
        <p class="home-hero-description">Layanan pendidikan peradilan yang terintegrasi bagi mahasiswa, pelajar, dan masyarakat.</p>
        <div class="home-hero-actions">
            <a class="button button-gold" href="#layanan">Jelajahi layanan <span aria-hidden="true">&rarr;</span></a>
            <a class="home-hero-link" href="index.php?page=login">Masuk ke akun</a>
        </div>
        <p class="home-hero-values">Terintegrasi <span aria-hidden="true">·</span> Transparan <span aria-hidden="true">·</span> Akuntabel</p>
    </div>
    <div class="home-hero-visual" aria-hidden="true">
        <div class="home-visual-halo"></div>
        <div class="home-visual-orbit home-visual-orbit-one"></div>
        <div class="home-visual-orbit home-visual-orbit-two"></div>
        <div class="home-visual-emblem">
            <?php if ($hasSipendiLogo): ?>
                <img src="index.php?page=logo" alt="">
            <?php else: ?>
                <span class="home-visual-fallback">S</span>
            <?php endif; ?>
        </div>
        <span class="home-visual-caption">Pendidikan untuk peradilan yang lebih baik</span>
    </div>
</section>

<section class="home-services-section" id="layanan">
    <div class="home-section-heading">
        <div>
            <p class="eyebrow">Layanan SIPENDI</p>
            <h2>Mulai dari kebutuhanmu</h2>
        </div>
        <a href="index.php?page=pkl" class="home-view-all">Lihat semua layanan <span aria-hidden="true">&rarr;</span></a>
    </div>
    <p class="home-search-status" id="home-search-status" role="status" aria-live="polite"></p>
    <div class="home-services-grid">
        <a class="card service-tile home-service-card" href="index.php?page=pkl">
            <span class="service-icon" aria-hidden="true">▰</span>
            <h3>PKL / Magang</h3>
            <p>Informasi praktik kerja, persyaratan, dan proses pengajuan.</p>
            <span class="tile-link">Lihat layanan <span aria-hidden="true">&rarr;</span></span>
        </a>
        <a class="card service-tile home-service-card" href="index.php?page=riset">
            <span class="service-icon service-icon-blue" aria-hidden="true">⌕</span>
            <h3>Penelitian / Riset</h3>
            <p>Panduan penelitian dan permohonan izin di Pengadilan.</p>
            <span class="tile-link">Lihat layanan <span aria-hidden="true">&rarr;</span></span>
        </a>
        <a class="card service-tile home-service-card" href="index.php?page=skripsi">
            <span class="service-icon service-icon-gold" aria-hidden="true">▤</span>
            <h3>Skripsi / Tugas Akhir</h3>
            <p>Informasi penelitian dan pengumpulan data untuk tugas akhir.</p>
            <span class="tile-link">Lihat layanan <span aria-hidden="true">&rarr;</span></span>
        </a>
        <a class="card service-tile home-service-card" href="index.php?page=narasumber">
            <span class="service-icon service-icon-rose" aria-hidden="true">♧</span>
            <h3>Narasumber</h3>
            <p>Permohonan narasumber untuk kegiatan edukasi dan seminar.</p>
            <span class="tile-link">Lihat layanan <span aria-hidden="true">&rarr;</span></span>
        </a>
    </div>
</section>

<section class="home-information-grid" id="informasi">
    <article class="home-panel">
        <div class="home-panel-heading">
            <span class="home-panel-icon" aria-hidden="true">◈</span>
            <div>
                <p class="eyebrow">Informasi layanan</p>
                <h2>Persiapan sebelum mengajukan</h2>
            </div>
        </div>
        <div class="home-information-list">
            <a href="index.php?page=pkl">
                <span class="home-information-number">01</span>
                <span><strong>Pilih layanan yang sesuai</strong><small>Kenali tujuan, persyaratan, dan tahapan kegiatan.</small></span>
                <span aria-hidden="true">&rarr;</span>
            </a>
            <a href="index.php?page=riset">
                <span class="home-information-number">02</span>
                <span><strong>Siapkan surat pengantar</strong><small>Lengkapi dokumen resmi dari sekolah atau institusi.</small></span>
                <span aria-hidden="true">&rarr;</span>
            </a>
            <a href="index.php?page=cek-pengajuan">
                <span class="home-information-number">03</span>
                <span><strong>Pantau status pengajuan</strong><small>Cek perkembangan permohonan secara daring.</small></span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </article>

    <article class="home-panel home-guide-panel" id="alur">
        <div class="home-panel-heading">
            <span class="home-panel-icon home-panel-icon-gold" aria-hidden="true">☷</span>
            <div>
                <p class="eyebrow">Panduan singkat</p>
                <h2>Alur pengajuan</h2>
            </div>
        </div>
        <ol class="home-guide-list">
            <li><span>1</span><div><strong>Pilih layanan</strong><small>Tentukan jenis kegiatan yang dibutuhkan.</small></div></li>
            <li><span>2</span><div><strong>Lengkapi persyaratan</strong><small>Siapkan informasi dan dokumen pendukung.</small></div></li>
            <li><span>3</span><div><strong>Kirim dan pantau</strong><small>Ajukan permohonan lalu cek statusnya.</small></div></li>
        </ol>
    </article>
</section>
