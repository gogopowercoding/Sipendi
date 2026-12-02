<?php
$namaPengguna = Auth::user()['nama'];
$tahunIni = date('Y');
?>
<section class="secretariat-hero">
    <div class="secretariat-hero-copy">
        <p class="secretariat-eyebrow">Area Kesekretariatan</p>
        <h1>Selamat datang,<br><?= e($namaPengguna) ?></h1>
        <p>Kelola penempatan pemohon, pantau jadwal kegiatan, dan tindak lanjuti pengajuan yang telah disetujui Bagian Hukum.</p>
        <div class="secretariat-hero-actions">
            <a class="secretariat-button" href="#antrean">Tinjau antrean <span aria-hidden="true">&rarr;</span></a>
            <a class="secretariat-text-link" href="#jadwal">Lihat jadwal aktif</a>
        </div>
    </div>
    <div class="secretariat-hero-visual" aria-hidden="true">
        <div class="secretariat-hero-seal">S</div>
        <span class="secretariat-hero-orbit secretariat-hero-orbit-one"></span>
        <span class="secretariat-hero-orbit secretariat-hero-orbit-two"></span>
        <div class="secretariat-hero-caption"><span> SIPENDI </span><small>Terintegrasi · Transparan · Akuntabel</small></div>
    </div>
</section>

<section class="secretariat-quick-actions" aria-label="Akses cepat">
    <a class="secretariat-quick-card quick-green" href="#antrean">
        <span class="secretariat-quick-icon" aria-hidden="true">▤</span>
        <span><strong>Antrean Penempatan</strong><small>Periksa pengajuan yang telah disetujui</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-blue" href="#jadwal">
        <span class="secretariat-quick-icon" aria-hidden="true">▦</span>
        <span><strong>Jadwal Penempatan</strong><small>Pantau kegiatan yang sedang dan akan berjalan</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-gold" href="#dokumen">
        <span class="secretariat-quick-icon" aria-hidden="true">▧</span>
        <span><strong>Dokumen Terbaru</strong><small>Lihat dokumen dari pengajuan yang diproses</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-rose" href="#notifikasi">
        <span class="secretariat-quick-icon" aria-hidden="true">♧</span>
        <span><strong>Notifikasi</strong><small><?= number_format($ringkasan['notifikasi_baru']) ?> pemberitahuan belum dibaca</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
</section>

<section class="secretariat-stats" aria-label="Ringkasan kesekretariatan">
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

<div class="secretariat-dashboard-grid">
    <section class="secretariat-panel" id="antrean">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Perlu ditindaklanjuti</p><h2>Antrean Penempatan</h2></div>
            <span class="secretariat-count"><?= number_format($ringkasan['menunggu_penempatan']) ?> pengajuan</span>
        </div>
        <?php if ($antreanPenempatan): ?>
            <div class="secretariat-table-wrap">
                <table class="secretariat-table">
                    <thead><tr><th>Pemohon</th><th>Layanan</th><th>Periode</th><th>Unit diminta</th></tr></thead>
                    <tbody>
                    <?php foreach ($antreanPenempatan as $item): ?>
                        <tr>
                            <td><strong><?= e($item['nama_pemohon']) ?></strong><small><?= e($item['nomor_pengajuan']) ?> · <?= e($item['instansi_asal']) ?></small></td>
                            <td><?= e(JENIS_LABEL[$item['jenis']] ?? $item['jenis']) ?></td>
                            <td><?= e(tgl($item['tgl_mulai'])) ?><small>s.d. <?= e(tgl($item['tgl_selesai'])) ?></small></td>
                            <td><?= e($item['unit_diminta']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="secretariat-empty">Belum ada pengajuan yang menunggu penempatan.</p>
        <?php endif; ?>
    </section>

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
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="secretariat-empty">Belum ada notifikasi untuk akun Anda.</p>
        <?php endif; ?>
    </section>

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
                        <div><strong><?= e($item['judul']) ?></strong><p><?= e($item['nama_pemohon']) ?> · <?= e($item['instansi_asal']) ?></p><small><?= e($item['nama_unit']) ?> · <?= e(tgl($item['tgl_mulai'])) ?> – <?= e(tgl($item['tgl_selesai'])) ?></small></div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="secretariat-empty">Belum ada penempatan aktif atau terjadwal.</p>
        <?php endif; ?>
    </section>

    <section class="secretariat-panel" id="rekap">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Layanan diproses</p><h2>Rekapitulasi <?= e($tahunIni) ?></h2></div>
            <span class="secretariat-heading-icon" aria-hidden="true">▥</span>
        </div>
        <div class="secretariat-recap-list">
            <div><span class="secretariat-recap-icon quick-green" aria-hidden="true">▤</span><span><strong>PKL / Magang</strong><small>Pengajuan disetujui dan seterusnya</small></span><b><?= number_format($rekapLayanan['pkl_magang']) ?></b></div>
            <div><span class="secretariat-recap-icon quick-blue" aria-hidden="true">⌕</span><span><strong>Skripsi / Tugas Akhir</strong><small>Pengajuan disetujui dan seterusnya</small></span><b><?= number_format($rekapLayanan['skripsi_ta']) ?></b></div>
            <div><span class="secretariat-recap-icon quick-gold" aria-hidden="true">♧</span><span><strong>Narasumber</strong><small>Pengajuan disetujui dan seterusnya</small></span><b><?= number_format($rekapLayanan['narasumber']) ?></b></div>
        </div>
    </section>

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
                            <td><strong><?= e($item['nama_asli']) ?></strong><small><?= e($item['nomor_pengajuan']) ?></small></td>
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
</div>
