<?php
$hukumHeroDescription = 'Periksa dokumen dan putuskan pengajuan sebelum diteruskan ke tahap berikutnya.';
require __DIR__ . '/page-hero.php';
unset($hukumHeroDescription);
?>
<section class="card metric">
    <span>Menunggu verifikasi</span>
    <strong><?= (int) $jumlahMenunggu ?></strong>
</section>

<section class="section">
    <?php if ($error): ?><div class="notice error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <h2>Antrian verifikasi</h2>
    <?php if (!$antrian): ?>
        <div class="card"><p>Tidak ada pengajuan yang menunggu verifikasi.</p></div>
    <?php endif; ?>
    <?php foreach ($antrian as $item): ?>
        <article class="card ops-card">
            <div class="ops-heading">
                <div>
                    <p class="eyebrow"><?= e(JENIS_LABEL[$item['jenis']] ?? $item['jenis']) ?> · <?= e($item['nomor_pengajuan']) ?> · <?= e(STATUS_LABEL[$item['status']] ?? $item['status']) ?></p>
                    <h3><?= e($item['judul']) ?></h3>
                </div>
                <span><?= e(tgl($item['tgl_mulai'])) ?> – <?= e(tgl($item['tgl_selesai'])) ?></span>
            </div>
            <p><strong>Pemohon:</strong> <?= e($item['nama_pemohon']) ?></p>
            <details class="ops-applicant-details">
                <summary>Lihat selengkapnya</summary>
                <dl>
                    <dt>Email</dt><dd><?= e($item['email']) ?></dd>
                    <dt>Nomor telepon</dt><dd><?= e($item['no_hp'] ?: '-') ?></dd>
                    <dt>Jenis pemohon</dt><dd><?= e($item['jenis_pemohon'] ?: '-') ?></dd>
                    <dt>NIM / NIS / NIK</dt><dd><?= e($item['no_identitas'] ?: '-') ?></dd>
                    <dt>Institusi</dt><dd><?= e($item['institusi_pemohon'] ?: '-') ?></dd>
                    <dt>Fakultas</dt><dd><?= e($item['fakultas'] ?: '-') ?></dd>
                    <dt>Program studi / jurusan</dt><dd><?= e($item['program_studi'] ?: '-') ?></dd>
                    <dt>Semester</dt><dd><?= e($item['semester'] !== null ? (string) $item['semester'] : '-') ?></dd>
                    <dt>Alamat</dt><dd><?= e($item['alamat'] ?: '-') ?></dd>
                    <dt>Asal</dt><dd><?= e($item['instansi_asal']) ?></dd>
                    <dt>Jumlah peserta</dt><dd><?= (int) $item['jumlah_peserta'] ?></dd>
                    <?php if ($item['unit_diminta']): ?>
                        <dt>Preferensi unit</dt><dd><?= e($item['unit_diminta']) ?></dd>
                    <?php endif; ?>
                    <?php if (!empty($item['butuh_pendampingan_hakim'])): ?>
                        <dt>Pendampingan hakim</dt><dd><?= e($item['bidang_pendampingan']) ?></dd>
                    <?php endif; ?>
                    <?php if ($item['keterangan']): ?>
                        <dt>Keterangan</dt><dd><?= nl2br(e($item['keterangan'])) ?></dd>
                    <?php endif; ?>
                    <?php if ($item['peserta']): ?>
                        <dt>Daftar peserta</dt>
                        <dd>
                            <?php foreach ($item['peserta'] as $peserta): ?>
                                <span><?= e($peserta['nama']) ?> · <?= e($peserta['no_identitas']) ?><?= $peserta['program_studi'] ? ' · ' . e($peserta['program_studi']) : '' ?></span>
                            <?php endforeach; ?>
                        </dd>
                    <?php endif; ?>
                </dl>
            </details>
            <div class="ops-documents">
                <strong>Dokumen</strong>
                <?php if (!$item['dokumen']): ?>
                    <span>Tidak ada dokumen terlampir.</span>
                <?php else: ?>
                    <?php foreach ($item['dokumen'] as $dokumen): ?>
                        <a class="button button-small button-outline ops-document-open" target="_blank" rel="noopener"
                           href="index.php?page=dokumen-pengajuan&amp;id=<?= (int) $dokumen['id'] ?>&amp;preview=1">
                            Lihat dokumen · <?= e($dokumen['nama_asli']) ?> · <?= e($dokumen['jenis']) ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <form class="ops-form ops-form-compact" method="post" action="index.php?page=hukum-verifikasi">
                <?= csrf_field() ?>
                <input type="hidden" name="pengajuan_id" value="<?= (int) $item['id'] ?>">
                <div class="ops-form-intro">
                    <strong>Keputusan verifikasi</strong>
                    <span>Pilih ACC atau Tolak. Catatan wajib diisi jika pengajuan ditolak.</span>
                </div>
                <label>Keputusan
                    <select name="keputusan" required>
                        <option value="" selected disabled hidden>Pilih keputusan</option>
                        <option value="setuju">Setujui</option>
                        <option value="tolak">Tolak</option>
                    </select>
                </label>
                <label class="ops-form-full">Catatan
                    <textarea name="catatan" rows="3" maxlength="2000" placeholder="Wajib diisi jika menolak"></textarea>
                </label>
                <div class="ops-form-actions">
                    <small>Periksa kembali dokumen sebelum menyimpan.</small>
                    <button class="button" type="submit">Simpan keputusan</button>
                </div>
            </form>
        </article>
    <?php endforeach; ?>
</section>
