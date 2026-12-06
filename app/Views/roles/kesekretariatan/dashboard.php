<?php
$namaPengguna = Auth::user()['nama'];
$tahunIni = date('Y');
$viewDescriptions = [
    'antrean' => 'Tinjau pengajuan yang telah disetujui dan tetapkan unit penempatan.',
    'jadwal' => 'Pantau penempatan yang sedang dan akan berjalan.',
    'dokumen' => 'Lihat dokumen terbaru dari pengajuan yang diproses.',
    'notifikasi' => 'Periksa pemberitahuan terbaru untuk akun Anda.',
    'rekap' => 'Lihat ringkasan layanan yang telah diproses tahun ini.',
];
?>
<section class="secretariat-hero">
    <div class="secretariat-hero-copy">
        <p class="secretariat-eyebrow">Area Kepegawaian</p>
        <?php if ($activeView === 'overview'): ?>
            <h1>Selamat datang,<br><?= e($namaPengguna) ?></h1>
            <p>Kelola penempatan pemohon, pantau jadwal kegiatan, dan tindak lanjuti pengajuan yang telah disetujui Bagian Hukum.</p>
        <?php else: ?>
            <h1><?= e($title) ?></h1>
            <p><?= e($viewDescriptions[$activeView]) ?></p>
        <?php endif; ?>
        <div class="secretariat-hero-actions">
            <?php if ($activeView === 'overview'): ?>
                <a class="secretariat-button" href="index.php?page=dashboard&amp;view=antrean">Tinjau antrean <span aria-hidden="true">&rarr;</span></a>
                <a class="secretariat-text-link" href="index.php?page=dashboard&amp;view=jadwal">Lihat jadwal aktif</a>
            <?php else: ?>
                <a class="secretariat-button" href="index.php?page=dashboard">Kembali ke dashboard <span aria-hidden="true">&rarr;</span></a>
            <?php endif; ?>
        </div>
    </div>
    <div class="secretariat-hero-visual" aria-hidden="true">
        <div class="secretariat-hero-seal">S</div>
        <span class="secretariat-hero-orbit secretariat-hero-orbit-one"></span>
        <span class="secretariat-hero-orbit secretariat-hero-orbit-two"></span>
        <div class="secretariat-hero-caption"><span>SIPENDI</span><small>Terintegrasi · Transparan · Akuntabel</small></div>
    </div>
</section>

<?php if ($activeView === 'overview'): ?>
<section class="secretariat-quick-actions" aria-label="Akses cepat">
    <a class="secretariat-quick-card quick-green" href="index.php?page=dashboard&amp;view=antrean">
        <span class="secretariat-quick-icon" aria-hidden="true">▤</span>
        <span><strong>Antrean Penempatan</strong><small>Periksa pengajuan yang telah disetujui</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-blue" href="index.php?page=dashboard&amp;view=jadwal">
        <span class="secretariat-quick-icon" aria-hidden="true">▦</span>
        <span><strong>Jadwal Penempatan</strong><small>Pantau kegiatan yang sedang dan akan berjalan</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-gold" href="index.php?page=dashboard&amp;view=dokumen">
        <span class="secretariat-quick-icon" aria-hidden="true">▧</span>
        <span><strong>Dokumen Terbaru</strong><small>Lihat dokumen dari pengajuan yang diproses</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-rose" href="index.php?page=dashboard&amp;view=notifikasi">
        <span class="secretariat-quick-icon" aria-hidden="true">♧</span>
        <span><strong>Notifikasi</strong><small><?= number_format($ringkasan['notifikasi_baru']) ?> pemberitahuan belum dibaca</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
</section>

<section class="secretariat-stats" aria-label="Ringkasan Kepegawaian">
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-green" aria-hidden="true">▤</span>
        <span class="secretariat-stat-copy"><small>Menunggu penempatan</small><strong><?= number_format($ringkasan['menunggu_penempatan']) ?></strong><span>Pengajuan disetujui</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-blue" aria-hidden="true">▦</span>
        <span class="secretariat-stat-copy"><small>Penempatan aktif</small><strong><?= number_format($ringkasan['penempatan_aktif']) ?></strong><span>Sedang berlangsung</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-gold" aria-hidden="true">◷</span>
        <span class="secretariat-stat-copy"><small>Penempatan tahun ini</small><strong><?= number_format($ringkasan['penempatan_tahun_ini']) ?></strong><span>Tahun <?= e($tahunIni) ?></span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-rose" aria-hidden="true">♧</span>
        <span class="secretariat-stat-copy"><small>Notifikasi baru</small><strong><?= number_format($ringkasan['notifikasi_baru']) ?></strong><span>Belum dibaca</span></span>
    </article>
</section>
<?php endif; ?>

<div class="secretariat-dashboard-grid<?= $activeView === 'overview' ? '' : ' secretariat-dashboard-grid-single' ?>">
    <?php if ($activeView === 'antrean'): ?>
    <section class="secretariat-panel" id="antrean">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Perlu ditindaklanjuti</p><h2>Antrean Penempatan</h2></div>
            <span class="secretariat-count"><?= number_format($jumlahPerluPenempatan) ?> pengajuan</span>
        </div>
        <?php if ($antreanPenempatan): ?>
            <?php foreach ($antreanPenempatan as $item): ?>
                <article class="ops-card">
                    <div class="ops-heading">
                        <div>
                            <p class="secretariat-eyebrow"><?= e($item['nomor_pengajuan']) ?></p>
                            <h3><?= e($item['judul']) ?></h3>
                        </div>
                        <span><?= e(tgl($item['tgl_mulai'])) ?> – <?= e(tgl($item['tgl_selesai'])) ?></span>
                    </div>
                    <p><strong>Pemohon:</strong> <?= e($item['nama_pemohon']) ?> · <?= e($item['email']) ?></p>
                    <p><strong>Asal:</strong> <?= e($item['instansi_asal']) ?> · <strong>Peserta:</strong> <?= (int) $item['jumlah_peserta'] ?></p>
                    <?php if ($item['unit_diminta']): ?><p><strong>Preferensi unit:</strong> <?= e($item['unit_diminta']) ?></p><?php endif; ?>
                    <?php if ($item['keterangan']): ?><p><?= nl2br(e($item['keterangan'])) ?></p><?php endif; ?>

                    <form class="ops-form" method="post" action="index.php?page=dashboard&amp;view=antrean">
                        <?= csrf_field() ?>
                        <input type="hidden" name="pengajuan_id" value="<?= (int) $item['id'] ?>">
                        <fieldset>
                            <legend>Pilih unit untuk setiap peserta</legend>
                            <div class="ops-participants">
                                <?php foreach ($item['peserta'] as $peserta): ?>
                                    <label class="ops-participant">
                                        <span>
                                            <strong><?= e($peserta['nama']) ?></strong>
                                            <small><?= e($peserta['no_identitas']) ?><?= $peserta['program_studi'] ? ' · ' . e($peserta['program_studi']) : '' ?></small>
                                        </span>
                                        <select name="peserta_unit[<?= (int) $peserta['id'] ?>]" required>
                                            <option value="">Pilih unit</option>
                                            <?php foreach ($units as $unit): ?>
                                                <option value="<?= (int) $unit['id'] ?>"><?= e($unit['nama']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>
                        <label>Catatan penempatan
                            <textarea name="catatan" rows="2" maxlength="2000" placeholder="Opsional"></textarea>
                        </label>
                        <input type="hidden" name="aksi" value="tempatkan">
                        <button class="secretariat-button ops-submit" type="submit">Tetapkan penempatan &amp; terbitkan surat balasan PDF</button>
                    </form>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="secretariat-empty">Belum ada pengajuan yang menunggu penempatan.</p>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <?php if ($activeView === 'notifikasi'): ?>
    <section class="secretariat-panel" id="notifikasi">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Informasi akun</p><h2>Notifikasi Terbaru</h2></div>
            <span class="secretariat-heading-icon" aria-hidden="true">♧</span>
        </div>
        <?php if ($notifikasiTerbaru): ?>
            <ul class="secretariat-notification-list">
                <?php foreach ($notifikasiTerbaru as $item): ?>
                    <li class="<?= $item['dibaca_at'] === null ? 'is-unread' : '' ?>">
                        <span class="secretariat-notification-icon" aria-hidden="true"><?= $item['dibaca_at'] === null ? '•' : '✓' ?></span>
                        <div><strong><?= e($item['judul']) ?></strong>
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
        <?php else: ?>
            <p class="secretariat-empty">Belum ada notifikasi untuk akun Anda.</p>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <?php if ($activeView === 'jadwal'): ?>
    <section class="secretariat-panel" id="jadwal">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Agenda berjalan</p><h2>Jadwal Penempatan</h2></div>
            <span class="secretariat-heading-icon" aria-hidden="true">▦</span>
        </div>
        <?php if ($jadwalPenempatan): ?>
            <div class="secretariat-schedule-list">
                <?php foreach ($jadwalPenempatan as $item): ?>
                    <article class="secretariat-schedule-item">
                        <div class="secretariat-date-chip"><strong><?= e(date('d', strtotime($item['tgl_mulai']))) ?></strong><small><?= e(date('M', strtotime($item['tgl_mulai']))) ?></small></div>
                        <div>
                            <strong><?= e($item['judul']) ?></strong>
                            <p><?= e($item['nama_pemohon']) ?> · <?= e($item['instansi_asal']) ?></p>
                            <small><?= e($item['nama_unit']) ?> · <?= e(tgl($item['tgl_mulai'])) ?> – <?= e(tgl($item['tgl_selesai'])) ?></small>
                            <small>Status: <?= e(STATUS_LABEL[$item['status']] ?? $item['status']) ?></small>
                            <form method="post" action="index.php?page=dashboard&amp;view=jadwal">
                                <?= csrf_field() ?>
                                <input type="hidden" name="aksi" value="ubah_status">
                                <input type="hidden" name="pengajuan_id" value="<?= (int) $item['pengajuan_id'] ?>">
                                <?php if ($item['status'] === 'ditempatkan'): ?>
                                    <input type="hidden" name="status" value="berjalan">
                                    <button class="button button-small" type="submit">Tandai berjalan</button>
                                <?php else: ?>
                                    <input type="hidden" name="status" value="selesai">
                                    <button class="button button-small button-outline" type="submit">Tandai selesai</button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="secretariat-empty">Belum ada penempatan aktif atau terjadwal.</p>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <?php if ($activeView === 'rekap'): ?>
    <section class="secretariat-panel" id="rekap">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Layanan diproses</p><h2>Rekapitulasi <?= e($tahunIni) ?></h2></div>
            <span class="secretariat-heading-icon" aria-hidden="true">▥</span>
        </div>
        <div class="secretariat-recap-list">
            <div><span class="secretariat-recap-icon quick-green" aria-hidden="true">▤</span><span><strong>PKL / Magang</strong><small>Pengajuan disetujui dan seterusnya</small></span><b><?= number_format($rekapLayanan['pkl_magang']) ?></b></div>
            <div><span class="secretariat-recap-icon quick-gold" aria-hidden="true">⌕</span><span><strong>Penelitian / Riset</strong><small>Pengajuan disetujui dan seterusnya</small></span><b><?= number_format($rekapLayanan['penelitian_riset']) ?></b></div>
            <div><span class="secretariat-recap-icon quick-blue" aria-hidden="true">⌕</span><span><strong>Skripsi / Tugas Akhir</strong><small>Pengajuan disetujui dan seterusnya</small></span><b><?= number_format($rekapLayanan['skripsi_ta']) ?></b></div>
            <div><span class="secretariat-recap-icon quick-gold" aria-hidden="true">♧</span><span><strong>Narasumber</strong><small>Pengajuan disetujui dan seterusnya</small></span><b><?= number_format($rekapLayanan['narasumber']) ?></b></div>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($activeView === 'dokumen'): ?>
    <section class="secretariat-panel secretariat-documents" id="dokumen">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Berkas pengajuan</p><h2>Dokumen Terbaru</h2></div>
            <span class="secretariat-heading-icon" aria-hidden="true">▧</span>
        </div>
        <?php if ($dokumenTerbaru): ?>
            <div class="secretariat-table-wrap">
                <table class="secretariat-table">
                    <thead><tr><th>Nama dokumen</th><th>Jenis</th><th>Diunggah</th></tr></thead>
                    <tbody>
                    <?php foreach ($dokumenTerbaru as $item): ?>
                        <tr>
                            <td><a href="index.php?page=dokumen&amp;id=<?= (int) $item['id'] ?>"><strong><?= e($item['nama_asli']) ?></strong></a><small><?= e($item['nomor_pengajuan']) ?></small></td>
                            <td><?= e(str_replace('_', ' ', ucfirst($item['jenis']))) ?></td>
                            <td><?= e(tgl($item['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="secretariat-empty">Belum ada dokumen pada pengajuan yang diproses.</p>
        <?php endif; ?>
    </section>
    <?php endif; ?>
</div>
