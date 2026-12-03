<section class="page-heading">
    <p class="eyebrow">Area internal</p>
    <h1>Laporan Bagian Hukum</h1>
    <p>Ringkasan ini dihitung langsung dari pengajuan, penempatan, penugasan hakim, dan data hakim.</p>
</section>

<section class="secretariat-stats" aria-label="Ringkasan laporan">
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-green" aria-hidden="true">▤</span>
        <span class="secretariat-stat-copy"><small>Total pengajuan</small><strong><?= number_format($laporan['ringkasan']['jumlah_pengajuan']) ?></strong><span>Semua status</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-blue" aria-hidden="true">▦</span>
        <span class="secretariat-stat-copy"><small>Total penempatan</small><strong><?= number_format($laporan['ringkasan']['jumlah_penempatan']) ?></strong><span>Unit penempatan</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-gold" aria-hidden="true">▧</span>
        <span class="secretariat-stat-copy"><small>Total penugasan hakim</small><strong><?= number_format($laporan['ringkasan']['jumlah_penugasan']) ?></strong><span>Penugasan tercatat</span></span>
    </article>
    <article class="secretariat-stat">
        <span class="secretariat-stat-icon stat-rose" aria-hidden="true">♧</span>
        <span class="secretariat-stat-copy"><small>Hakim aktif</small><strong><?= number_format($laporan['ringkasan']['hakim_aktif']) ?></strong><span>Data hakim</span></span>
    </article>
</section>

<div class="secretariat-dashboard-grid">
    <section class="secretariat-panel">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Distribusi</p><h2>Pengajuan per jenis</h2></div>
            <span class="secretariat-heading-icon" aria-hidden="true">▤</span>
        </div>
        <?php if ($laporan['perJenis']): ?>
            <div class="secretariat-table-wrap">
                <table class="secretariat-table">
                    <thead><tr><th>Jenis layanan</th><th>Jumlah</th></tr></thead>
                    <tbody>
                        <?php foreach ($laporan['perJenis'] as $item): ?>
                            <tr>
                                <td><?= e(JENIS_LABEL[$item['jenis']] ?? $item['jenis']) ?></td>
                                <td><strong><?= number_format((int) $item['jumlah']) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="secretariat-empty">Belum ada data pengajuan.</p>
        <?php endif; ?>
    </section>

    <section class="secretariat-panel">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Proses</p><h2>Pengajuan per status</h2></div>
            <span class="secretariat-heading-icon" aria-hidden="true">▥</span>
        </div>
        <?php if ($laporan['perStatus']): ?>
            <div class="secretariat-table-wrap">
                <table class="secretariat-table">
                    <thead><tr><th>Status</th><th>Jumlah</th></tr></thead>
                    <tbody>
                        <?php foreach ($laporan['perStatus'] as $item): ?>
                            <tr>
                                <td><?= e(STATUS_LABEL[$item['status']] ?? $item['status']) ?></td>
                                <td><strong><?= number_format((int) $item['jumlah']) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="secretariat-empty">Belum ada data status pengajuan.</p>
        <?php endif; ?>
    </section>
</div>

<section class="section secretariat-panel">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Distribusi penugasan</p><h2>Penugasan per hakim</h2></div>
        <span class="secretariat-heading-icon" aria-hidden="true">♧</span>
    </div>
    <?php if ($laporan['perHakim']): ?>
        <div class="secretariat-table-wrap">
            <table class="secretariat-table">
                <thead><tr><th>Nama hakim</th><th>Jabatan</th><th>Jumlah penugasan</th></tr></thead>
                <tbody>
                    <?php foreach ($laporan['perHakim'] as $item): ?>
                        <tr>
                            <td><strong><?= e($item['nama_lengkap']) ?></strong></td>
                            <td><?= e($item['jabatan']) ?></td>
                            <td><?= number_format((int) $item['jumlah_penugasan']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="secretariat-empty">Belum ada data hakim.</p>
    <?php endif; ?>
</section>
