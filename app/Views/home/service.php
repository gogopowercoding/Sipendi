<div class="service-page">
    <section class="service-hero">
        <div>
            <p class="eyebrow">Layanan Pengadilan Negeri Yogyakarta</p>
            <h1><?= e($title) ?></h1>
            <p class="service-lead"><?= e($description) ?></p>
            <div class="service-tags">
                <span><?= e($audience) ?></span>
                <span>Informasi layanan</span>
            </div>
            <div class="service-actions">
                <a class="button" href="#persyaratan">Yang perlu disiapkan</a>
                <a class="button button-outline" href="#alur">Lihat alur</a>
            </div>
        </div>
        <aside class="service-highlight">
            <span class="service-highlight-icon" aria-hidden="true">i</span>
            <p class="eyebrow">Tentang layanan</p>
            <p><?= e($summary) ?></p>
        </aside>
    </section>

    <nav class="service-nav" aria-label="Navigasi halaman layanan">
        <a href="#ringkasan">Ringkasan</a>
        <a href="#persyaratan">Persiapan</a>
        <a href="#alur">Alur layanan</a>
    </nav>

    <section class="service-section" id="ringkasan">
        <div class="service-section-heading">
            <p class="eyebrow">Panduan singkat</p>
            <h2>Mulai dengan informasi yang jelas</h2>
            <p>Kenali hal yang perlu disiapkan dan tahapan umum sebelum mengajukan permohonan.</p>
        </div>

        <div class="service-content-grid">
            <article class="card service-card" id="persyaratan">
                <p class="service-card-label">01 · Persiapan</p>
                <h2>Yang perlu disiapkan</h2>
                <p>Siapkan informasi berikut agar permohonan lebih mudah dipahami.</p>
                <ul class="service-checklist">
                    <?php foreach ($preparations as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="service-caption">Persyaratan akhir dapat menyesuaikan jenis kegiatan dan ketentuan Pengadilan.</p>
            </article>

            <article class="card service-card" id="alur">
                <p class="service-card-label">02 · Tahapan</p>
                <h2>Alur layanan</h2>
                <ol class="service-steps">
                    <?php foreach ($steps as $index => $step): ?>
                        <li>
                            <span class="service-step-number"><?= $index + 1 ?></span>
                            <div>
                                <h3><?= e($step['title']) ?></h3>
                                <p><?= e($step['detail']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </article>
        </div>
    </section>

    <aside class="service-notice">
        <div>
            <p class="eyebrow">Status layanan</p>
            <h2>Pengajuan online belum tersedia</h2>
            <p>Halaman ini menyediakan informasi awal. Silakan kembali ke beranda untuk melihat layanan lainnya.</p>
        </div>
        <a class="button button-outline" href="index.php?page=home">Kembali ke beranda</a>
    </aside>
</div>
