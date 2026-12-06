<?php
$hukumHeroDescription = 'Simpan arsip kegiatan Bagian Hukum beserta berkas dokumentasinya.';
require __DIR__ . '/page-hero.php';
unset($hukumHeroDescription);
?>

<section class="section secretariat-panel">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Arsip kegiatan</p><h2>Tambah dokumentasi</h2></div>
        <span class="secretariat-heading-icon" aria-hidden="true">＋</span>
    </div>
    <?php if ($error): ?><div class="notice error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form class="ops-form" method="post" enctype="multipart/form-data" action="index.php?page=hukum-dokumentasi">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="tambah">
        <label>Judul kegiatan
            <input name="judul" maxlength="200" required>
        </label>
        <label>Kategori
            <input name="kategori" maxlength="100" required>
        </label>
        <label>Tanggal kegiatan
            <input type="date" name="tanggal" required>
        </label>
        <label>Keterangan
            <textarea name="keterangan" rows="3" maxlength="5000"></textarea>
        </label>
        <label>Berkas dokumentasi <span class="muted">(PDF, JPG, PNG; maksimal 5 MB)</span>
            <input type="file" name="berkas" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required>
        </label>
        <button class="secretariat-button" type="submit">Simpan dokumentasi</button>
    </form>
</section>

<section class="section">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Arsip kegiatan</p><h2>Dokumentasi tersimpan</h2></div>
        <span class="secretariat-count"><?= number_format(count($dokumentasi)) ?> berkas</span>
    </div>
    <?php if ($dokumentasi): ?>
        <div class="cards">
            <?php foreach ($dokumentasi as $item): ?>
                <article class="card secretariat-panel">
                    <p class="eyebrow"><?= e($item['kategori']) ?> · <?= e(tgl($item['tanggal'])) ?></p>
                    <h3><?= e($item['judul']) ?></h3>
                    <?php if ($item['keterangan']): ?><p><?= nl2br(e($item['keterangan'])) ?></p><?php endif; ?>
                    <p><small><?= e($item['nama_asli']) ?> · <?= e(number_format((int) $item['ukuran_byte'] / 1024, 1, ',', '.')) ?> KB</small></p>
                    <div class="secretariat-hero-actions">
                        <a class="button button-small" href="index.php?page=hukum-dokumentasi-file&amp;id=<?= (int) $item['id'] ?>" target="_blank" rel="noopener">Buka berkas</a>
                        <form method="post" action="index.php?page=hukum-dokumentasi">
                            <?= csrf_field() ?>
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                            <button class="button button-small button-outline" type="submit">Hapus</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card"><p class="secretariat-empty">Belum ada dokumentasi.</p></div>
    <?php endif; ?>
</section>
