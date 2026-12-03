<section class="page-heading">
    <p class="eyebrow">Area internal</p>
    <h1>Dokumentasi</h1>
    <p>Data dokumentasi berikut masih contoh sementara karena tabel galeri belum tersedia di skema database.</p>
</section>

<section class="section">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Arsip kegiatan</p><h2>Dokumentasi kegiatan</h2></div>
        <span class="secretariat-count">Dummy</span>
    </div>
    <?php if ($dokumentasi): ?>
        <div class="cards">
            <?php foreach ($dokumentasi as $item): ?>
                <article class="card">
                    <p class="eyebrow"><?= e($item['kategori']) ?> · <?= e(tgl($item['tanggal'])) ?></p>
                    <h3><?= e($item['judul']) ?></h3>
                    <p><?= e($item['keterangan']) ?></p>
                    <span class="muted">Data contoh sementara</span>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card"><p class="secretariat-empty">Belum ada dokumentasi.</p></div>
    <?php endif; ?>
</section>
