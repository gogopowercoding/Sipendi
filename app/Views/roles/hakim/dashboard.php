<?php
$profilHakim = $dashboard['profil'];
$ringkasan = $dashboard['ringkasan'];
$viewDescriptions = [
    'jadwal' => 'Lihat agenda bulanan dan jadwal kegiatan yang ditugaskan kepada Anda.',
    'pengingat' => 'Periksa notifikasi dan pengingat terbaru pada akun Anda.',
    'dokumen' => 'Lihat proposal dan makalah yang terkait dengan penugasan Anda.',
    'surat-tugas' => 'Lihat surat tugas pada kegiatan yang ditugaskan kepada Anda.',
    'pengajuan-terkait' => 'Pantau pengajuan yang ditugaskan kepada Anda.',
];
$namaHakim = $profilHakim['nama_lengkap'] ?? Auth::user()['nama'] ?? 'Hakim';
$jabatanHakim = $profilHakim['jabatan'] ?? 'Hakim';
$hariIni = new DateTimeImmutable('today');
$awalBulan = new DateTimeImmutable('first day of this month');
$akhirBulan = new DateTimeImmutable('last day of this month');
$namaBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
];
$hariPertama = (int) $awalBulan->format('w');
$jumlahHari = (int) $awalBulan->format('t');
$agendaTanggal = [];
$labelPeran = [
    'pembimbing' => 'Pembimbing',
    'narasumber' => 'Narasumber',
    'pemateri' => 'Pemateri',
    'pendamping_pkl' => 'Pendamping PKL',
    'informasi' => 'Informasi',
];
$labelStatus = [
    'menunggu_konfirmasi' => 'Menunggu konfirmasi',
    'dikonfirmasi' => 'Dikonfirmasi',
    'dilaksanakan' => 'Dilaksanakan',
    'selesai' => 'Selesai',
];
$labelJenis = [
    'pkl_magang' => 'PKL / Magang',
    'penelitian_riset' => 'Penelitian / Riset',
    'skripsi_ta' => 'Skripsi / Tugas Akhir',
    'narasumber' => 'Narasumber',
];
$proposal = array_values(array_filter($dashboard['dokumen'], static fn (array $dokumen): bool => $dokumen['jenis'] === 'proposal'));
$suratTugas = array_values(array_filter($dashboard['dokumen'], static fn (array $dokumen): bool => $dokumen['jenis'] === 'surat_tugas'));

foreach ($dashboard['jadwal'] as $agenda) {
    $mulai = new DateTimeImmutable($agenda['tgl_mulai']);
    $selesai = new DateTimeImmutable($agenda['tgl_selesai']);
    if ($selesai < $awalBulan || $mulai > $akhirBulan) {
        continue;
    }
    if ($mulai < $awalBulan) {
        $mulai = $awalBulan;
    }
    if ($selesai > $akhirBulan) {
        $selesai = $akhirBulan;
    }
    for ($hariAgenda = $mulai; $hariAgenda <= $selesai; $hariAgenda = $hariAgenda->modify('+1 day')) {
        $agendaTanggal[(int) $hariAgenda->format('j')] = true;
    }
}
?>
<section class="secretariat-hero">
    <div class="secretariat-hero-copy">
        <p class="secretariat-eyebrow">Area Hakim</p>
        <?php if ($activeView === 'overview'): ?>
            <h1>Selamat datang,<br><?= e($namaHakim) ?></h1>
            <p><?= e($jabatanHakim) ?> · Pantau jadwal, penugasan, dan dokumen kegiatan Anda.</p>
        <?php else: ?>
            <h1><?= e($title) ?></h1>
            <p><?= e($viewDescriptions[$activeView]) ?></p>
        <?php endif; ?>
        <div class="secretariat-hero-actions">
            <?php if ($activeView === 'overview'): ?>
                <a class="secretariat-button" href="index.php?page=dashboard&amp;view=jadwal">Lihat jadwal <span aria-hidden="true">&rarr;</span></a>
                <a class="secretariat-text-link" href="index.php?page=dashboard&amp;view=pengingat">Buka pengingat</a>
                <?php if ($ringkasan['menunggu_konfirmasi'] > 0): ?>
                    <a class="secretariat-text-link" href="index.php?page=dashboard&amp;view=pengajuan-terkait">Konfirmasi <?= number_format($ringkasan['menunggu_konfirmasi']) ?> penugasan</a>
                <?php endif; ?>
            <?php else: ?>
                <a class="secretariat-button" href="index.php?page=dashboard">Kembali ke dashboard <span aria-hidden="true">&rarr;</span></a>
            <?php endif; ?>
        </div>
    </div>
    <div class="secretariat-hero-visual" aria-hidden="true">
        <div class="secretariat-hero-seal">H</div>
        <span class="secretariat-hero-orbit secretariat-hero-orbit-one"></span>
        <span class="secretariat-hero-orbit secretariat-hero-orbit-two"></span>
        <div class="secretariat-hero-caption"><span>SIPENDI</span><small>Hakim · Pengadilan Negeri Yogyakarta</small></div>
    </div>
</section>

<?php if ($activeView === 'overview'): ?>
<section class="secretariat-quick-actions" aria-label="Akses cepat Hakim">
    <a class="secretariat-quick-card quick-green" href="index.php?page=dashboard&amp;view=jadwal">
        <span class="secretariat-quick-icon" aria-hidden="true">▦</span>
        <span><strong>Jadwal Kegiatan</strong><small><?= number_format($ringkasan['jadwal_mendatang']) ?> agenda mendatang</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-gold" href="index.php?page=dashboard&amp;view=pengingat">
        <span class="secretariat-quick-icon" aria-hidden="true">♧</span>
        <span><strong>Pengingat</strong><small><?= number_format($ringkasan['notifikasi_baru']) ?> notifikasi belum dibaca</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-blue" href="index.php?page=dashboard&amp;view=dokumen">
        <span class="secretariat-quick-icon" aria-hidden="true">▤</span>
        <span><strong>Proposal / Makalah</strong><small><?= number_format($ringkasan['jumlah_proposal']) ?> dokumen terhubung</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
    <a class="secretariat-quick-card quick-rose" href="index.php?page=dashboard&amp;view=surat-tugas">
        <span class="secretariat-quick-icon" aria-hidden="true">▧</span>
        <span><strong>Surat Tugas</strong><small><?= number_format($ringkasan['jumlah_surat_tugas']) ?> dokumen terhubung</small></span>
        <span class="secretariat-quick-arrow" aria-hidden="true">&rarr;</span>
    </a>
</section>

<section class="secretariat-stats" aria-label="Ringkasan Hakim">
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-green" aria-hidden="true">▦</span>
        <span class="secretariat-stat-copy"><small>Jadwal mendatang</small><strong><?= number_format($ringkasan['jadwal_mendatang']) ?></strong><span>Penugasan Anda</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-gold" aria-hidden="true">◷</span>
        <span class="secretariat-stat-copy"><small>Menunggu konfirmasi</small><strong><?= number_format($ringkasan['menunggu_konfirmasi']) ?></strong><span>Perlu ditinjau</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-blue" aria-hidden="true">▤</span>
        <span class="secretariat-stat-copy"><small>Dokumen kegiatan</small><strong><?= number_format($ringkasan['jumlah_proposal'] + $ringkasan['jumlah_surat_tugas']) ?></strong><span>Proposal dan surat tugas</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-rose" aria-hidden="true">♧</span>
        <span class="secretariat-stat-copy"><small>Pengingat baru</small><strong><?= number_format($ringkasan['notifikasi_baru']) ?></strong><span>Belum dibaca</span></span>
    </article>
</section>
<?php endif; ?>

<?php if ($activeView === 'jadwal'): ?>
<section class="secretariat-dashboard-grid hakim-dashboard-grid">
    <article class="secretariat-panel" id="jadwal">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Agenda</p><h2>Jadwal Kegiatan Saya</h2></div>
            <span class="secretariat-count"><?= number_format(count($dashboard['jadwal'])) ?> kegiatan</span>
        </div>
        <div class="secretariat-schedule-list">
            <?php if (!$profilHakim): ?>
                <p class="secretariat-empty">Profil hakim belum terhubung dengan akun ini.</p>
            <?php elseif (!$dashboard['jadwal']): ?>
                <p class="secretariat-empty">Belum ada jadwal kegiatan untuk periode ini.</p>
            <?php else: ?>
                <?php foreach ($dashboard['jadwal'] as $agenda): ?>
                    <?php $tanggalMulai = new DateTimeImmutable($agenda['tgl_mulai']); ?>
                    <div class="secretariat-schedule-item">
                        <div class="secretariat-date-chip">
                            <strong><?= e($tanggalMulai->format('d')) ?></strong>
                            <small><?= e(mb_substr($namaBulan[(int) $tanggalMulai->format('n')], 0, 3, 'UTF-8')) ?></small>
                        </div>
                        <div>
                            <strong><?= e($agenda['judul']) ?></strong>
                            <p><?= e($agenda['nomor_pengajuan']) ?> · <?= e($agenda['unit_penempatan']) ?></p>
                            <small><?= e($labelPeran[$agenda['peran']] ?? ucfirst(str_replace('_', ' ', $agenda['peran']))) ?> · <?= e($labelStatus[$agenda['status_penugasan']] ?? ucfirst(str_replace('_', ' ', $agenda['status_penugasan']))) ?> · <?= e($tanggalMulai->format('d/m/Y')) ?>–<?= e((new DateTimeImmutable($agenda['tgl_selesai']))->format('d/m/Y')) ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </article>

    <article class="secretariat-panel hakim-calendar-panel" id="kalender">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Agenda bulanan</p><h2>Kalender Kegiatan</h2></div>
            <span class="secretariat-heading-icon" aria-hidden="true">▦</span>
        </div>
        <div class="hakim-calendar-title"><?= e($namaBulan[(int) $awalBulan->format('n')]) ?> <?= e($awalBulan->format('Y')) ?></div>
        <div class="hakim-calendar-grid" aria-label="Kalender <?= e($namaBulan[(int) $awalBulan->format('n')]) ?>">
            <?php foreach (['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $hari): ?>
                <span class="hakim-calendar-weekday"><?= e($hari) ?></span>
            <?php endforeach; ?>
            <?php for ($i = 0; $i < $hariPertama; $i++): ?><span class="hakim-calendar-blank" aria-hidden="true"></span><?php endfor; ?>
            <?php for ($hari = 1; $hari <= $jumlahHari; $hari++): ?>
                <span class="hakim-calendar-day<?= isset($agendaTanggal[$hari]) ? ' has-event' : '' ?><?= $hari === (int) $hariIni->format('j') ? ' is-today' : '' ?>"><?= $hari ?></span>
            <?php endfor; ?>
        </div>
        <p class="hakim-calendar-note"><span aria-hidden="true"></span>Tanggal bertanda memiliki penugasan</p>
    </article>
</section>
<?php endif; ?>

<?php if ($activeView === 'pengingat'): ?>
<section class="hakim-dashboard-bottom hakim-dashboard-single">
    <article class="secretariat-panel" id="pengingat">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Notifikasi akun</p><h2>Pengingat</h2></div>
            <span class="secretariat-count"><?= number_format($ringkasan['notifikasi_baru']) ?> baru</span>
        </div>
        <?php if (!$notifikasi): ?>
            <p class="secretariat-empty">Belum ada pengingat.</p>
        <?php else: ?>
            <ul class="secretariat-notification-list">
                <?php foreach ($notifikasi as $item): ?>
                    <li class="<?= $item['dibaca_at'] === null ? 'is-unread' : '' ?>">
                        <span class="secretariat-notification-icon" aria-hidden="true">♧</span>
                        <div>
                            <strong><?= e($item['judul']) ?></strong>
                            <?php if ($item['pesan']): ?><p><?= e($item['pesan']) ?></p><?php endif; ?>
                            <small><?= e((new DateTimeImmutable($item['created_at']))->format('d/m/Y H:i')) ?></small>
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
    </article>
</section>
<?php endif; ?>

<?php if ($activeView === 'dokumen'): ?>
<section class="hakim-dashboard-bottom hakim-dashboard-single">
    <article class="secretariat-panel" id="dokumen">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Berkas terkait</p><h2>Proposal / Makalah</h2></div>
            <span class="secretariat-count"><?= number_format(count($proposal)) ?> dokumen</span>
        </div>
        <?php if (!$proposal): ?>
            <p class="secretariat-empty">Belum ada proposal atau makalah pada pengajuan yang ditugaskan.</p>
        <?php else: ?>
            <?php foreach ($proposal as $dokumen): ?>
                <div class="hakim-document-row">
                    <span class="hakim-document-icon" aria-hidden="true">PDF</span>
                    <span><a href="index.php?page=dokumen&amp;id=<?= (int) $dokumen['id'] ?>"><strong><?= e($dokumen['nama_asli']) ?></strong></a><small><?= e($dokumen['nomor_pengajuan']) ?> · <?= e((new DateTimeImmutable($dokumen['created_at']))->format('d/m/Y')) ?></small></span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </article>
</section>
<?php endif; ?>

<?php if ($activeView === 'surat-tugas'): ?>
<section class="hakim-dashboard-bottom hakim-dashboard-single">
    <article class="secretariat-panel" id="surat-tugas">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Berkas terkait</p><h2>Surat Tugas</h2></div>
            <span class="secretariat-count"><?= number_format(count($suratTugas)) ?> dokumen</span>
        </div>
        <?php if (!$suratTugas): ?>
            <p class="secretariat-empty">Belum ada surat tugas pada pengajuan yang ditugaskan.</p>
        <?php else: ?>
            <?php foreach ($suratTugas as $dokumen): ?>
                <div class="hakim-document-row">
                    <span class="hakim-document-icon" aria-hidden="true">PDF</span>
                    <span><a href="index.php?page=dokumen&amp;id=<?= (int) $dokumen['id'] ?>"><strong><?= e($dokumen['nama_asli']) ?></strong></a><small><?= e($dokumen['nomor_pengajuan']) ?> · <?= e((new DateTimeImmutable($dokumen['created_at']))->format('d/m/Y')) ?></small></span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </article>
</section>
<?php endif; ?>

<?php if ($activeView === 'pengajuan-terkait'): ?>
<?php if ($dashboard['penugasan_menunggu']): ?>
<section class="section secretariat-panel">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Perlu ditindaklanjuti</p><h2>Konfirmasi Penugasan</h2></div>
        <span class="secretariat-count"><?= number_format(count($dashboard['penugasan_menunggu'])) ?> menunggu</span>
    </div>
    <?php foreach ($dashboard['penugasan_menunggu'] as $penugasan): ?>
        <article class="ops-card">
            <div class="ops-heading">
                <div>
                    <p class="secretariat-eyebrow"><?= e($labelJenis[$penugasan['jenis']] ?? $penugasan['jenis']) ?> · <?= e($penugasan['nomor_pengajuan']) ?></p>
                    <h3><?= e($penugasan['judul']) ?></h3>
                </div>
                <span><?= e(tgl($penugasan['tgl_mulai'])) ?> – <?= e(tgl($penugasan['tgl_selesai'])) ?></span>
            </div>
            <p><strong>Pemohon:</strong> <?= e($penugasan['nama_pemohon']) ?> · <strong>Peran:</strong> <?= e($labelPeran[$penugasan['peran']] ?? ucfirst(str_replace('_', ' ', $penugasan['peran']))) ?></p>
            <?php if ($penugasan['catatan']): ?><p><?= e($penugasan['catatan']) ?></p><?php endif; ?>
            <div class="secretariat-hero-actions">
                <?php foreach (['terima' => 'Terima penugasan', 'tolak' => 'Tolak'] as $keputusan => $label): ?>
                    <form method="post" action="index.php?page=hakim-konfirmasi-penugasan">
                        <?= csrf_field() ?>
                        <input type="hidden" name="penugasan_id" value="<?= (int) $penugasan['id'] ?>">
                        <input type="hidden" name="keputusan" value="<?= e($keputusan) ?>">
                        <button class="<?= $keputusan === 'terima' ? 'secretariat-button' : 'button button-outline' ?>" type="submit"><?= e($label) ?></button>
                    </form>
                <?php endforeach; ?>
            </div>
        </article>
    <?php endforeach; ?>
</section>
<?php endif; ?>
<section class="secretariat-panel hakim-related-panel" id="pengajuan-terkait">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Pemohon terkait</p><h2>Pengajuan yang Ditugaskan</h2></div>
        <span class="secretariat-count"><?= number_format(count($dashboard['pengajuan_terkait'])) ?> pengajuan</span>
    </div>
    <?php if (!$dashboard['pengajuan_terkait']): ?>
        <p class="secretariat-empty">Belum ada pengajuan yang ditugaskan kepada Anda.</p>
    <?php else: ?>
        <div class="secretariat-table-wrap">
            <table class="secretariat-table">
                <thead><tr><th>Pemohon</th><th>Pengajuan</th><th>Peran</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($dashboard['pengajuan_terkait'] as $pengajuan): ?>
                        <tr>
                            <td><strong><?= e($pengajuan['nama_pemohon']) ?></strong></td>
                            <td><strong><?= e($pengajuan['judul']) ?></strong><small><?= e($pengajuan['nomor_pengajuan']) ?> · <?= e($labelJenis[$pengajuan['jenis']] ?? $pengajuan['jenis']) ?></small></td>
                            <td><?= e(str_replace('_', ' ', $pengajuan['peran'])) ?></td>
                            <td><?= e(ucfirst(str_replace('_', ' ', $pengajuan['status']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php endif; ?>
