<section class="secretariat-hero">
    <div class="secretariat-hero-copy">
        <p class="secretariat-eyebrow">Area Bagian Hukum</p>
        <h1>Selamat datang,<br><?= e(Auth::user()['nama']) ?></h1>
        <p>Pantau verifikasi pengajuan, kegiatan, dan penunjukkan hakim dalam satu dashboard operasional.</p>
        <div class="secretariat-hero-actions">
            <a class="secretariat-button" href="index.php?page=hukum-verifikasi">Buka verifikasi <span aria-hidden="true">&rarr;</span></a>
            <a class="secretariat-text-link" href="index.php?page=hukum-jadwal-kegiatan">Lihat jadwal kegiatan</a>
        </div>
    </div>
    <div class="secretariat-hero-visual" aria-hidden="true">
        <div class="secretariat-hero-seal">S</div>
        <span class="secretariat-hero-orbit secretariat-hero-orbit-one"></span>
        <span class="secretariat-hero-orbit secretariat-hero-orbit-two"></span>
        <div class="secretariat-hero-caption"><span>SIPENDI</span><small>Terintegrasi · Transparan · Akuntabel</small></div>
    </div>
</section>

<section class="secretariat-quick-actions" aria-label="Akses cepat Bagian Hukum">
    <a class="secretariat-quick-card quick-green" href="index.php?page=hukum-verifikasi">
        <span class="secretariat-quick-icon" aria-hidden="true">▤</span>
        <span><strong>Verifikasi Pengajuan</strong><small>Periksa dokumen dan keputusan pengajuan</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-blue" href="index.php?page=hukum-kegiatan">
        <span class="secretariat-quick-icon" aria-hidden="true">▤</span>
        <span><strong>Manajemen Kegiatan</strong><small>Pantau kegiatan berdasarkan pengajuan</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-gold" href="index.php?page=hukum-penunjukkan-hakim">
        <span class="secretariat-quick-icon" aria-hidden="true">♧</span>
        <span><strong>Penunjukkan Hakim</strong><small>Kelola penugasan hakim untuk pengajuan</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-rose" href="index.php?page=hukum-jadwal-kegiatan">
        <span class="secretariat-quick-icon" aria-hidden="true">▦</span>
        <span><strong>Jadwal Kegiatan</strong><small>Lihat kegiatan yang sedang dan akan berjalan</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
</section>

<section class="secretariat-stats" aria-label="Ringkasan Bagian Hukum">
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-green" aria-hidden="true">▤</span>
        <span class="secretariat-stat-copy"><small>Menunggu verifikasi</small><strong><?= number_format($ringkasan['verifikasi_menunggu']) ?></strong><span>Perlu ditindaklanjuti</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-blue" aria-hidden="true">▦</span>
        <span class="secretariat-stat-copy"><small>Kegiatan aktif</small><strong><?= number_format($ringkasan['kegiatan_aktif']) ?></strong><span>Disetujui hingga berjalan</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-gold" aria-hidden="true">◷</span>
        <span class="secretariat-stat-copy"><small>Menunggu konfirmasi hakim</small><strong><?= number_format($ringkasan['penunjukan_menunggu']) ?></strong><span>Penugasan berlangsung</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-rose" aria-hidden="true">♧</span>
        <span class="secretariat-stat-copy"><small>Hakim aktif</small><strong><?= number_format($ringkasan['hakim_aktif']) ?></strong><span>Terdaftar di SIPENDI</span></span>
    </article>
</section>

<section class="section secretariat-panel" id="notifikasi">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Pembaruan pengajuan</p><h2>Notifikasi Terbaru</h2></div>
        <span class="secretariat-count"><?= number_format(count($notifikasi)) ?> notifikasi</span>
    </div>
    <?php if (!$notifikasi): ?>
        <p class="secretariat-empty">Belum ada notifikasi untuk akun Anda.</p>
    <?php else: ?>
        <ul class="secretariat-notification-list">
            <?php foreach ($notifikasi as $item): ?>
                <li class="<?= $item['dibaca_at'] === null ? 'is-unread' : '' ?>">
                    <span class="secretariat-notification-icon" aria-hidden="true"><?= $item['dibaca_at'] === null ? '•' : '✓' ?></span>
                    <div>
                        <strong><?= e($item['judul']) ?></strong>
                        <?php if ($item['pesan']): ?><p><?= e($item['pesan']) ?></p><?php endif; ?>
                        <small><?= e(tgl($item['created_at'])) ?></small>
                        <?php if ($item['dibaca_at'] === null): ?>
                            <form method="post" action="index.php?page=notifikasi-baca">
                                <?= csrf_field() ?>
                                <input type="hidden" name="notification_id" value="<?= (int) $item['id'] ?>">
                                <button class="button button-small button-outline" type="submit">Tandai sudah dibaca</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
