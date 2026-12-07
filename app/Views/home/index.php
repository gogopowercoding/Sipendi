<?php
$hasPengadilanLogo = is_file(BASE_PATH . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'logo.png')
    && is_readable(BASE_PATH . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'logo.png');
?>
<section class="home-hero">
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
            <?php if ($hasPengadilanLogo): ?>
                <img src="assets/img/logo.png" alt="">
            <?php else: ?>
                <span class="home-visual-fallback"><?= ui_icon('landmark') ?></span>
            <?php endif; ?>
        </div>
        <span class="home-visual-caption">Pendidikan untuk peradilan yang lebih baik</span>
    </div>
</section>

<section class="home-about-panel home-panel" id="tentang" aria-labelledby="home-about-title">
    <div class="home-panel-heading">
        <span class="home-panel-icon"><?= ui_icon('home') ?></span>
        <div>
            <p class="eyebrow">Tentang SIPENDI</p>
            <h2 id="home-about-title">Layanan pendidikan peradilan dalam satu portal</h2>
        </div>
    </div>
    <div class="home-about-content">
        <p>SIPENDI membantu mahasiswa, pelajar, peneliti, dan institusi memperoleh informasi serta mengajukan kegiatan pendidikan di Pengadilan Negeri Yogyakarta.</p>
        <ul>
            <li>Informasi PKL / Magang dan kuota penempatan.</li>
            <li>Pengajuan penelitian, skripsi / tugas akhir, dan narasumber.</li>
            <li>Pemantauan perkembangan permohonan melalui menu Cek Status.</li>
        </ul>
    </div>
</section>

<section class="home-services-section" id="layanan">
    <div class="home-section-heading">
        <div>
            <p class="eyebrow">Layanan SIPENDI</p>
            <h2>Layanan untuk kebutuhan Anda</h2>
        </div>
        <a href="index.php?page=pkl" class="home-view-all">Lihat semua layanan <span aria-hidden="true">&rarr;</span></a>
    </div>
    <p class="home-search-status" id="home-search-status" role="status" aria-live="polite"></p>
    <div class="home-services-grid">
        <article class="card service-tile home-service-card">
            <span class="service-icon" aria-hidden="true">▰</span>
            <h3>PKL / Magang</h3>
            <p>Informasi praktik kerja, persyaratan, dan proses pengajuan.</p>
            <div class="home-service-actions">
                <a href="index.php?page=pkl">Detail layanan <span aria-hidden="true">&rarr;</span></a>
                <a class="home-service-apply" href="index.php?page=pkl&amp;view=formulir">Ajukan</a>
                <a href="index.php?page=pkl&amp;view=kuota">Cek kuota</a>
            </div>
        </article>
        <article class="card service-tile home-service-card">
            <span class="service-icon service-icon-blue"><?= ui_icon('file-search') ?></span>
            <h3>Penelitian / Riset</h3>
            <p>Panduan penelitian dan permohonan izin di Pengadilan.</p>
            <div class="home-service-actions">
                <a href="index.php?page=riset">Detail layanan <span aria-hidden="true">&rarr;</span></a>
                <a class="home-service-apply" href="index.php?page=riset&amp;view=formulir">Ajukan</a>
            </div>
        </article>
        <article class="card service-tile home-service-card">
            <span class="service-icon service-icon-gold"><?= ui_icon('briefcase') ?></span>
            <h3>Skripsi / Tugas Akhir</h3>
            <p>Informasi penelitian dan pengumpulan data untuk tugas akhir.</p>
            <div class="home-service-actions">
                <a href="index.php?page=skripsi">Detail layanan <span aria-hidden="true">&rarr;</span></a>
                <a class="home-service-apply" href="index.php?page=skripsi&amp;view=formulir">Ajukan</a>
            </div>
        </article>
        <article class="card service-tile home-service-card">
            <span class="service-icon service-icon-rose"><?= ui_icon('users') ?></span>
            <h3>Narasumber</h3>
            <p>Permohonan narasumber untuk kegiatan edukasi dan seminar.</p>
            <div class="home-service-actions">
                <a href="index.php?page=narasumber">Detail layanan <span aria-hidden="true">&rarr;</span></a>
                <a class="home-service-apply" href="index.php?page=narasumber&amp;view=formulir">Ajukan</a>
            </div>
        </article>
    </div>
</section>

<section class="home-data-note home-panel" id="privasi" aria-labelledby="home-data-title">
    <div class="home-panel-heading">
        <span class="home-panel-icon home-panel-icon-gold" aria-hidden="true">◇</span>
        <div>
            <p class="eyebrow">Informasi pemohon</p>
            <h2 id="home-data-title">Penggunaan data</h2>
        </div>
    </div>
    <p>Formulir dapat meminta data identitas dan kontak, informasi institusi serta kegiatan, dan dokumen pendukung. Informasi tersebut digunakan untuk meninjau dan memproses permohonan serta menyampaikan perkembangannya. Kirim hanya data dan dokumen yang relevan.</p>
    <p class="home-data-disclaimer">Informasi ini merupakan ringkasan penggunaan data pada proses pengajuan, bukan kebijakan privasi lengkap.</p>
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
