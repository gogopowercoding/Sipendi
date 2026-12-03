<section class="page-heading">
    <p class="eyebrow">Area internal</p>
    <h1>Jadwal Kegiatan</h1>
    <p>Pantau periode pengajuan yang telah disetujui beserta penempatan dan hakim yang ditugaskan.</p>
</section>

<section class="section secretariat-panel">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Agenda berjalan dan mendatang</p><h2>Jadwal kegiatan</h2></div>
        <span class="secretariat-heading-icon" aria-hidden="true">▦</span>
    </div>
    <?php if ($jadwal): ?>
        <div class="secretariat-table-wrap">
            <table class="secretariat-table">
                <thead>
                    <tr>
                        <th>Kegiatan</th>
                        <th>Instansi</th>
                        <th>Periode</th>
                        <th>Unit penempatan</th>
                        <th>Hakim</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jadwal as $item): ?>
                        <tr>
                            <td><strong><?= e($item['judul']) ?></strong><small><?= e($item['nomor_pengajuan']) ?> · <?= e(JENIS_LABEL[$item['jenis']] ?? $item['jenis']) ?></small></td>
                            <td><?= e($item['instansi_asal']) ?></td>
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
        <p class="secretariat-empty">Belum ada kegiatan berjalan atau terjadwal.</p>
    <?php endif; ?>
</section>
