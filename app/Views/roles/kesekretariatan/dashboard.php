<?php
$namaPengguna = Auth::user()['nama'];
$tahunIni = date('Y');
$viewDescriptions = [
    'antrean' => 'Tinjau pengajuan yang telah disetujui dan tetapkan unit penempatan.',
    'jadwal' => 'Pantau penempatan yang sedang dan akan berjalan.',
    'dokumen' => 'Lihat dokumen terbaru dari pengajuan yang diproses.',
    'notifikasi' => 'Periksa pemberitahuan terbaru untuk akun Anda.',
    'rekap' => 'Lihat ringkasan layanan yang telah diproses tahun ini.',
    'kuota' => 'Tambah atau ubah kuota magang untuk setiap divisi.',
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
        <div class="secretariat-hero-seal"><?= ui_icon('landmark') ?></div>
        <div class="secretariat-hero-caption"><span>Pengadilan Negeri Yogyakarta</span><small>Bagian Kesekretariatan</small></div>
    </div>
</section>

<?php if ($activeView === 'overview'): ?>
<section class="secretariat-quick-actions" aria-label="Akses cepat">
    <a class="secretariat-quick-card" href="index.php?page=dashboard&amp;view=antrean">
        <span><strong>Antrean Penempatan</strong><small>Periksa pengajuan yang telah disetujui</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card" href="index.php?page=dashboard&amp;view=jadwal">
        <span><strong>Jadwal Penempatan</strong><small>Pantau kegiatan yang sedang dan akan berjalan</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card" href="index.php?page=dashboard&amp;view=dokumen">
        <span><strong>Dokumen Terbaru</strong><small>Lihat dokumen dari pengajuan yang diproses</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card" href="index.php?page=dashboard&amp;view=notifikasi">
        <span><strong>Notifikasi</strong><small><?= number_format($ringkasan['notifikasi_baru']) ?> pemberitahuan belum dibaca</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
</section>

<section class="secretariat-stats" aria-label="Ringkasan Kepegawaian">
    <article class="secretariat-stat">
        <span class="secretariat-stat-copy"><small>Menunggu penempatan</small><strong><?= number_format($ringkasan['menunggu_penempatan']) ?></strong><span>Pengajuan disetujui</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-copy"><small>Penempatan aktif</small><strong><?= number_format($ringkasan['penempatan_aktif']) ?></strong><span>Sedang berlangsung</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-copy"><small>Penempatan tahun ini</small><strong><?= number_format($ringkasan['penempatan_tahun_ini']) ?></strong><span>Tahun <?= e($tahunIni) ?></span></span>
    </article>
    <article class="secretariat-stat">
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
            <?php foreach ($antreanPenempatan as $index => $item): ?>
                <details class="ops-card ops-queue-item">
                    <summary>
                        <span><strong><?= (int) $index + 1 ?>. <?= e($item['nomor_pengajuan']) ?></strong><small><?= e($item['nama_pemohon']) ?> · <?= e($item['instansi_asal']) ?></small></span>
                        <span aria-hidden="true" class="ops-queue-chevron">&rsaquo;</span>
                    </summary>
                    <div class="ops-queue-detail">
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

                    <form class="ops-form ops-form-compact" method="post" action="index.php?page=dashboard&amp;view=antrean">
                        <?= csrf_field() ?>
                        <input type="hidden" name="pengajuan_id" value="<?= (int) $item['id'] ?>">
                        <div class="ops-form-intro">
                            <strong>Penempatan peserta</strong>
                            <span>Pilih unit kerja untuk setiap peserta sebelum menerbitkan surat balasan.</span>
                        </div>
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
                                            <?php foreach ($item['units'] as $unit): ?>
                                                <?php if (!$unit['kuota_diatur']): ?>
                                                    <option value="<?= (int) $unit['id'] ?>" disabled><?= e($unit['nama']) ?> (kuota belum diatur)</option>
                                                <?php else: ?>
                                                    <option value="<?= (int) $unit['id'] ?>"
                                                        data-unit-name="<?= e($unit['nama']) ?>"
                                                        data-sisa="<?= (int) $unit['sisa'] ?>"
                                                        <?= (int) $unit['sisa'] < 1 ? 'disabled' : '' ?>><?= e($unit['nama']) ?> (<?= (int) $unit['sisa'] ?> kuota tersedia)</option>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>
                        <label class="ops-form-full">Catatan penempatan
                            <textarea name="catatan" rows="2" maxlength="2000" placeholder="Opsional"></textarea>
                        </label>
                        <input type="hidden" name="aksi" value="tempatkan">
                        <div class="ops-form-actions">
                            <small>Surat balasan PDF diterbitkan setelah penempatan berhasil.</small>
                            <button class="secretariat-button ops-submit" type="submit">Tetapkan penempatan &amp; terbitkan surat balasan PDF</button>
                        </div>
                    </form>
                    </div>
                </details>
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
        </div>
        <?php if ($notifikasiTerbaru): ?>
            <ul class="secretariat-notification-list">
                <?php foreach ($notifikasiTerbaru as $item): ?>
                    <li class="<?= $item['dibaca_at'] === null ? 'is-unread' : '' ?>">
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

    <?php if ($activeView === 'kuota'): ?>
    <section class="secretariat-panel" id="kuota">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Kapasitas divisi</p><h2>Kuota Magang</h2></div>
        </div>
        <form class="ops-form quota-form" method="post" action="index.php?page=dashboard&amp;view=kuota">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="simpan_kuota">
            <div class="quota-form-grid">
                <label>Unit / divisi
                    <select name="unit_id" required>
                        <option value="">Pilih unit</option>
                        <?php foreach ($units as $unit): ?>
                            <option value="<?= (int) $unit['id'] ?>"><?= e($unit['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Periode
                    <input type="month" name="periode" value="<?= e(date('Y-m')) ?>" required>
                </label>
                <label>Kuota tersedia
                    <input type="number" name="kuota" min="0" max="100" value="0" required>
                </label>
            </div>
            <div class="ops-form-actions">
                <small>Kuota yang disimpan akan menggantikan kuota unit pada periode tersebut.</small>
                <button class="secretariat-button ops-submit" type="submit">Simpan kuota</button>
            </div>
        </form>

        <div class="secretariat-table-wrap quota-table-wrap">
            <table class="secretariat-table">
                <thead><tr><th>Unit / divisi</th><th>Periode</th><th>Kuota</th><th>Terisi</th><th>Sisa</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($daftarKuota as $item): ?>
                    <tr>
                        <td><strong><?= e($item['unit']) ?></strong></td>
                        <td><?= e(date('F Y', strtotime((string) $item['periode']))) ?></td>
                        <td><?= (int) $item['kuota'] ?></td>
                        <td><?= max(0, (int) $item['kuota'] - (int) $item['sisa']) ?></td>
                        <td><?= (int) $item['sisa'] ?></td>
                        <td>
                            <button class="button button-small button-outline quota-edit-button" type="button"
                                data-unit="<?= (int) $item['unit_id'] ?>"
                                data-period="<?= e(substr((string) $item['periode'], 0, 7)) ?>"
                                data-kuota="<?= (int) $item['kuota'] ?>">Ubah</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$daftarKuota): ?>
                    <tr><td colspan="6" class="secretariat-empty">Belum ada kuota yang ditetapkan.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($activeView === 'rekap'): ?>
    <section class="secretariat-panel" id="rekap">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Layanan diproses</p><h2>Rekapitulasi <?= e($tahunIni) ?></h2></div>
        </div>
        <div class="secretariat-recap-list">
            <div><span><strong>PKL / Magang</strong><small>Pengajuan disetujui dan seterusnya</small></span><b><?= number_format($rekapLayanan['pkl_magang']) ?></b></div>
            <div><span><strong>Penelitian / Riset</strong><small>Pengajuan disetujui dan seterusnya</small></span><b><?= number_format($rekapLayanan['penelitian_riset']) ?></b></div>
            <div><span><strong>Skripsi / Tugas Akhir</strong><small>Pengajuan disetujui dan seterusnya</small></span><b><?= number_format($rekapLayanan['skripsi_ta']) ?></b></div>
            <div><span><strong>Narasumber</strong><small>Pengajuan disetujui dan seterusnya</small></span><b><?= number_format($rekapLayanan['narasumber']) ?></b></div>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($activeView === 'dokumen'): ?>
    <section class="secretariat-panel secretariat-documents" id="dokumen">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Berkas pengajuan</p><h2>Dokumen Terbaru</h2></div>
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
