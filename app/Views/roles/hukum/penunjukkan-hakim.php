<?php
$hukumHeroDescription = 'Tunjuk hakim untuk pengajuan yang telah disetujui. Daftar pengajuan dan dokumen bersumber dari data SIPENDI.';
require __DIR__ . '/page-hero.php';
unset($hukumHeroDescription);
?>

<section class="section">
    <?php if ($error): ?><div class="notice error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <h2>Pengajuan siap ditangani</h2>
    <?php if (!$pengajuan): ?>
        <div class="card"><p>Tidak ada pengajuan yang menunggu penunjukkan hakim.</p></div>
    <?php endif; ?>
    <?php foreach ($pengajuan as $item): ?>
        <article class="card ops-card">
            <div class="ops-heading">
                <div>
                    <p class="eyebrow"><?= e(JENIS_LABEL[$item['jenis']] ?? $item['jenis']) ?> · <?= e($item['nomor_pengajuan']) ?> · <?= e(STATUS_LABEL[$item['status']] ?? $item['status']) ?></p>
                    <h3><?= e($item['judul']) ?></h3>
                </div>
                <span><?= e(tgl($item['tgl_mulai'])) ?> – <?= e(tgl($item['tgl_selesai'])) ?></span>
            </div>
            <p><strong>Instansi:</strong> <?= e($item['instansi_asal']) ?></p>
            <?php if ($item['jenis'] === 'pkl_magang'): ?><p><strong>Bidang pendampingan:</strong> <?= e($item['bidang_pendampingan']) ?></p><?php endif; ?>
            <p><strong>Hakim yang telah ditunjuk:</strong> <?= e($item['hakim_ditunjuk']) ?></p>
            <div class="ops-documents">
                <strong>Dokumen pengajuan</strong>
                <?php if (!$item['dokumen']): ?>
                    <span>Tidak ada dokumen terlampir.</span>
                <?php else: ?>
                    <?php foreach ($item['dokumen'] as $dokumen): ?>
                        <a class="button button-small button-outline" href="index.php?page=dokumen-pengajuan&amp;id=<?= (int) $dokumen['id'] ?>">
                            Unduh · <?= e($dokumen['nama_asli']) ?> (<?= e($dokumen['jenis']) ?>)
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php if ($item['ada_hakim_dikonfirmasi']): ?>
                <form class="ops-form ops-form-compact" method="post" enctype="multipart/form-data" action="index.php?page=hukum-penunjukkan-hakim">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="unggah_surat_tugas">
                    <input type="hidden" name="pengajuan_id" value="<?= (int) $item['id'] ?>">
                    <div class="ops-form-intro">
                        <strong>Surat tugas</strong>
                        <span>Unggah dokumen setelah hakim mengonfirmasi penugasan.</span>
                    </div>
                    <label class="ops-form-full">Unggah surat tugas untuk Hakim yang menerima penugasan
                        <input type="file" name="surat_tugas" accept=".pdf,application/pdf" required>
                        <small>PDF, maksimal 5 MB.</small>
                    </label>
                    <div class="ops-form-actions">
                        <small>Surat tugas akan dilampirkan pada pengajuan.</small>
                        <button class="button button-small" type="submit">Unggah surat tugas</button>
                    </div>
                </form>
            <?php endif; ?>
            <?php if ($hakim && ($item['jenis'] !== 'pkl_magang' || !$item['ada_pendamping_aktif'])): ?>
                <form class="ops-form ops-form-compact" method="post" action="index.php?page=hukum-penunjukkan-hakim">
                    <?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="tunjuk_hakim">
                    <input type="hidden" name="pengajuan_id" value="<?= (int) $item['id'] ?>">
                    <div class="ops-form-intro">
                        <strong>Penunjukkan hakim</strong>
                        <span><?= $item['jenis'] === 'pkl_magang' ? 'Tunjuk hakim pendamping sesuai bidang yang diminta.' : 'Pilih hakim dan peran sesuai kebutuhan kegiatan.' ?></span>
                    </div>
                    <label>Hakim
                        <select name="hakim_id" required>
                            <option value="">Pilih hakim</option>
                            <?php foreach ($hakim as $calon): ?>
                                <option value="<?= (int) $calon['id'] ?>"><?= e($calon['nama_lengkap']) ?> · <?= e($calon['jabatan']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Peran
                        <select name="peran" required>
                            <option value="">Pilih peran</option>
                            <?php if ($item['jenis'] === 'pkl_magang'): ?>
                                <option value="pendamping_pkl">Pendamping PKL / Magang</option>
                            <?php else: ?>
                                <option value="pembimbing">Pembimbing</option>
                                <option value="narasumber">Narasumber</option>
                                <option value="pemateri">Pemateri</option>
                            <?php endif; ?>
                        </select>
                    </label>
                    <div class="ops-form-actions">
                        <small>Penunjukkan akan dikirim kepada hakim untuk dikonfirmasi.</small>
                        <button class="button" type="submit">Simpan penunjukkan</button>
                    </div>
                </form>
            <?php elseif (!$hakim): ?>
                <p class="secretariat-empty">Belum ada hakim aktif yang dapat dipilih.</p>
            <?php elseif ($item['jenis'] === 'pkl_magang'): ?>
                <p class="secretariat-empty">Hakim pendamping sudah ditunjuk. Pengajuan tetap terlihat untuk memantau konfirmasi.</p>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</section>
