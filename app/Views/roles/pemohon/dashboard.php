<section class="secretariat-hero">
    <div class="secretariat-hero-copy">
        <p class="secretariat-eyebrow">Area Pemohon</p>
        <h1>Selamat datang,<br><?= e($nama) ?></h1>
        <p>Pantau proses PKL/Magang, akses surat balasan, dan lanjutkan permohonan Anda di satu tempat.</p>
        <div class="secretariat-hero-actions">
            <a class="secretariat-button" href="index.php?page=pkl#formulir">Ajukan PKL / Magang <span aria-hidden="true">&rarr;</span></a>
            <a class="secretariat-text-link" href="index.php?page=pkl#status-pengajuan">Lihat status pengajuan</a>
        </div>
    </div>
    <div class="secretariat-hero-visual" aria-hidden="true">
        <div class="secretariat-hero-seal">S</div>
        <span class="secretariat-hero-orbit secretariat-hero-orbit-one"></span>
        <span class="secretariat-hero-orbit secretariat-hero-orbit-two"></span>
        <div class="secretariat-hero-caption"><span>SIPENDI</span><small>Terintegrasi · Transparan · Akuntabel</small></div>
    </div>
</section>

<section class="secretariat-quick-actions" aria-label="Akses cepat pemohon">
    <a class="secretariat-quick-card quick-green" href="index.php?page=pkl#formulir">
        <span class="secretariat-quick-icon" aria-hidden="true">＋</span>
        <span><strong>Ajukan PKL / Magang</strong><small>Lengkapi rencana kegiatan dan dokumen</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-blue" href="index.php?page=pkl#status-pengajuan">
        <span class="secretariat-quick-icon" aria-hidden="true">◷</span>
        <span><strong>Status Pengajuan</strong><small>Pantau perkembangan permohonan</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-gold" href="index.php?page=pkl#kuota">
        <span class="secretariat-quick-icon" aria-hidden="true">▦</span>
        <span><strong>Kuota &amp; Penempatan</strong><small>Lihat kapasitas dan jadwal</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-rose" href="#surat-balasan">
        <span class="secretariat-quick-icon" aria-hidden="true">▧</span>
        <span><strong>Surat Balasan</strong><small>Unduh surat yang telah tersedia</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
</section>

<section class="secretariat-stats pemohon-stats" aria-label="Ringkasan pengajuan pemohon">
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-green" aria-hidden="true">▤</span>
        <span class="secretariat-stat-copy"><small>Total pengajuan</small><strong><?= number_format($ringkasan['total_pengajuan']) ?></strong><span>Semua layanan</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-blue" aria-hidden="true">◷</span>
        <span class="secretariat-stat-copy"><small>Sedang diproses</small><strong><?= number_format($ringkasan['pengajuan_diproses']) ?></strong><span>Menunggu tindak lanjut</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-gold" aria-hidden="true">▧</span>
        <span class="secretariat-stat-copy"><small>Surat balasan</small><strong><?= number_format($ringkasan['surat_balasan']) ?></strong><span>Siap diunduh</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-rose" aria-hidden="true">♧</span>
        <span class="secretariat-stat-copy"><small>Notifikasi baru</small><strong><?= number_format($ringkasan['notifikasi_baru']) ?></strong><span>Belum dibaca</span></span>
    </article>
</section>

<section class="secretariat-dashboard-grid">
    <article class="secretariat-panel" id="status-pengajuan">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Riwayat layanan</p><h2>Pengajuan PKL / Magang</h2></div>
            <a class="secretariat-count" href="index.php?page=pkl#status-pengajuan">Lihat semua <span aria-hidden="true">&rarr;</span></a>
        </div>
        <?php if ($pengajuanTerbaru): ?>
            <div class="secretariat-table-wrap">
                <table class="secretariat-table">
                    <thead><tr><th>Nomor / Kegiatan</th><th>Periode</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice($pengajuanTerbaru, 0, 5) as $pengajuan): ?>
                        <tr>
                            <td><strong><?= e($pengajuan['nomor_pengajuan']) ?></strong><small><?= e($pengajuan['judul']) ?></small></td>
                            <td><?= e(tgl($pengajuan['tgl_mulai'])) ?><small>s.d. <?= e(tgl($pengajuan['tgl_selesai'])) ?></small></td>
                            <td><?= badge($pengajuan['status']) ?>
                                <?php if ($pengajuan['status'] === 'ditolak' && $pengajuan['catatan_keputusan']): ?>
                                    <details class="rejection-reason"><summary>Alasan</summary><p><?= nl2br(e($pengajuan['catatan_keputusan'])) ?></p></details>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="secretariat-empty">Belum ada pengajuan PKL/Magang. Mulai permohonan melalui formulir layanan.</p>
        <?php endif; ?>
    </article>

    <article class="secretariat-panel" id="notifikasi">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Pembaruan akun</p><h2>Notifikasi Terbaru</h2></div>
            <span class="secretariat-heading-icon" aria-hidden="true">♧</span>
        </div>
        <?php if ($notifikasiTerbaru): ?>
            <ul class="secretariat-notification-list">
            <?php foreach ($notifikasiTerbaru as $notifikasi): ?>
                <li class="<?= $notifikasi['dibaca_at'] === null ? 'is-unread' : '' ?>">
                    <span class="secretariat-notification-icon" aria-hidden="true">•</span>
                    <span>
                        <strong><?= e($notifikasi['judul']) ?></strong>
                        <p><?= e($notifikasi['pesan'] ?? '') ?></p>
                        <small><?= e(tgl($notifikasi['created_at'])) ?></small>
                        <?php if ($notifikasi['dibaca_at'] === null): ?>
                            <form method="post" action="index.php?page=notifikasi-baca">
                                <?= csrf_field() ?>
                                <input type="hidden" name="notification_id" value="<?= (int) $notifikasi['id'] ?>">
                                <button class="button button-small button-outline" type="submit">Tandai sudah dibaca</button>
                            </form>
                        <?php endif; ?>
                    </span>
                </li>
            <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="secretariat-empty">Belum ada notifikasi untuk akun Anda.</p>
        <?php endif; ?>
    </article>
</section>

<section class="secretariat-panel pemohon-letters" id="surat-balasan">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Dokumen resmi</p><h2>Surat Balasan</h2></div>
        <span class="secretariat-count"><?= number_format($ringkasan['surat_balasan']) ?> tersedia</span>
    </div>
    <p class="pemohon-panel-intro">Surat balasan PDF tersedia setelah penempatan peserta ditetapkan oleh Sekretariat.</p>
    <?php if ($suratBalasan): ?>
        <div class="secretariat-table-wrap">
            <table class="secretariat-table">
                <thead><tr><th>Nomor Pengajuan</th><th>Nomor Surat</th><th>Diterbitkan</th><th>Dokumen</th></tr></thead>
                <tbody>
                <?php foreach ($suratBalasan as $surat): ?>
                    <tr>
                        <td><strong><?= e($surat['nomor_pengajuan']) ?></strong></td>
                        <td><?= e($surat['nomor_surat']) ?></td>
                        <td><?= e(tgl($surat['created_at'])) ?></td>
                        <td><a class="button button-small pkl-action-button" href="index.php?page=dokumen-balasan&amp;id=<?= (int) $surat['id'] ?>">Unduh PDF</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="secretariat-empty">Belum ada surat balasan yang tersedia untuk akun Anda.</p>
    <?php endif; ?>
</section>

<section class="secretariat-panel pemohon-other-services">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Jelajahi layanan</p><h2>Layanan Informasi Lainnya</h2></div>
    </div>
    <div class="pemohon-service-links">
        <a href="index.php?page=riset"><strong>Penelitian / Riset</strong><span>Panduan penelitian di lingkungan Pengadilan.</span><span aria-hidden="true">&rarr;</span></a>
        <a href="index.php?page=skripsi"><strong>Skripsi / Tugas Akhir</strong><span>Persiapan penelitian dan permohonan data.</span><span aria-hidden="true">&rarr;</span></a>
        <a href="index.php?page=narasumber"><strong>Narasumber</strong><span>Informasi permohonan narasumber peradilan.</span><span aria-hidden="true">&rarr;</span></a>
    </div>
</section>
