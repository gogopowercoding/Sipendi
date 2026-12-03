<section class="page-heading">
    <p class="eyebrow">Area internal</p>
    <h1>Manajemen Kegiatan</h1>
    <p>Daftar kegiatan ditampilkan dari pengajuan, penempatan, dan penugasan hakim yang tersimpan.</p>
</section>

<section class="section secretariat-panel">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Data operasional</p><h2>Kegiatan terdaftar</h2></div>
        <?php // TODO: tentukan tabel penyimpanan ?>
        <button class="button button-outline" type="button" disabled>Tambah kegiatan</button>
    </div>
    <?php if ($kegiatan): ?>
        <div class="secretariat-table-wrap">
            <table class="secretariat-table">
                <thead>
                    <tr>
                        <th>Pengajuan / kegiatan</th>
                        <th>Pemohon / instansi</th>
                        <th>Periode</th>
                        <th>Unit penempatan</th>
                        <th>Hakim</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kegiatan as $item): ?>
                        <tr>
                            <td><strong><?= e($item['judul']) ?></strong><small><?= e($item['nomor_pengajuan']) ?> · <?= e(JENIS_LABEL[$item['jenis']] ?? $item['jenis']) ?></small></td>
                            <td><?= e($item['instansi_asal']) ?><small><?= (int) $item['jumlah_peserta'] ?> peserta</small></td>
                            <td><?= e(tgl($item['tgl_mulai'])) ?><small>s.d. <?= e(tgl($item['tgl_selesai'])) ?></small></td>
                            <td><?= e($item['unit_penempatan']) ?></td>
                            <td><?= e($item['hakim_ditunjuk']) ?></td>
                            <td><?= e(STATUS_LABEL[$item['status']] ?? $item['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="secretariat-empty">Belum ada kegiatan dari pengajuan yang disetujui.</p>
    <?php endif; ?>
</section>
