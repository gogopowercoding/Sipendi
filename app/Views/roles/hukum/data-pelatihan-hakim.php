<section class="page-heading">
    <p class="eyebrow">Area internal</p>
    <h1>Data Pelatihan Hakim</h1>
    <p>Data ini masih contoh sementara karena tabel pelatihan hakim belum tersedia di skema database.</p>
</section>

<section class="section secretariat-panel">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Data sementara</p><h2>Riwayat pelatihan</h2></div>
        <span class="secretariat-count">Dummy</span>
    </div>
    <?php if ($pelatihan): ?>
        <div class="secretariat-table-wrap">
            <table class="secretariat-table">
                <thead>
                    <tr>
                        <th>Nama hakim</th>
                        <th>Nama pelatihan</th>
                        <th>Penyelenggara</th>
                        <th>Tanggal</th>
                        <th>Status data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pelatihan as $item): ?>
                        <tr>
                            <td><?= e($item['nama_hakim']) ?></td>
                            <td><strong><?= e($item['nama_pelatihan']) ?></strong></td>
                            <td><?= e($item['penyelenggara']) ?></td>
                            <td><?= e(tgl($item['tanggal'])) ?></td>
                            <td><?= e($item['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="secretariat-empty">Belum ada data pelatihan.</p>
    <?php endif; ?>
</section>
