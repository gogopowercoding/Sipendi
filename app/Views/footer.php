<footer class="app-footer" id="kontak">
    <div class="app-footer-content">
        <div class="app-footer-identity">
            <a class="app-footer-brand" href="index.php?page=home" aria-label="SIPENDI, beranda">
                <?php if ($hasPengadilanLogo): ?>
                    <img src="assets/img/logo.png" alt="" aria-hidden="true">
                <?php endif; ?>
                <span><strong>SIPENDI</strong><small>Sistem Informasi Pendidikan</small></span>
            </a>
            <p>Pengadilan Negeri Yogyakarta</p>
        </div>

        <div class="app-footer-columns">
            <section class="app-footer-contact" aria-labelledby="app-footer-contact-heading">
                <h2 id="app-footer-contact-heading">Hubungi Kami</h2>
                <address>
                    <p><strong>Alamat</strong><span>Jl. Kapas No. 10, Yogyakarta 55166</span></p>
                    <p><strong>Email</strong><a href="mailto:pn.yogya@gmail.com">pn.yogya@gmail.com</a></p>
                    <p><strong>Telepon</strong><a href="tel:+62882972178177">+62 88297218177</a></p>
                </address>
            </section>
            <nav class="app-footer-links" aria-labelledby="app-footer-navigation-heading">
                <h2 id="app-footer-navigation-heading">Navigasi</h2>
                <a href="index.php?page=home">Beranda</a>
                <a href="index.php?page=home#tentang">Tentang SIPENDI</a>
                <a href="index.php?page=home#layanan">Informasi layanan</a>
                <a href="index.php?page=home#alur">Panduan</a>
            </nav>
            <nav class="app-footer-links" aria-labelledby="app-footer-services-heading">
                <h2 id="app-footer-services-heading">Layanan dan status</h2>
                <a href="index.php?page=cek-pengajuan">Cek status pengajuan</a>
                <a href="index.php?page=pkl">PKL / Magang</a>
                <a href="index.php?page=riset">Penelitian / Riset</a>
                <a href="index.php?page=skripsi">Skripsi / Tugas Akhir</a>
                <a href="index.php?page=narasumber">Narasumber</a>
            </nav>
        </div>

        <div class="app-footer-bottom">
            <small>&copy; <?= e(date('Y')) ?> Pengadilan Negeri Yogyakarta · SIPENDI</small>
            <small>Sistem Informasi Pendidikan</small>
        </div>
    </div>
</footer>
