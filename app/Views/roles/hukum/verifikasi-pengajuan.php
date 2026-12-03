<section class="page-heading">
    <p class="eyebrow">Area internal</p>
    <h1>Verifikasi Pengajuan</h1>
    <p>Periksa dokumen dan putuskan pengajuan sebelum diteruskan ke tahap berikutnya.</p>
</section>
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
            <p><strong>Pemohon:</strong> <?= e($item['nama_pemohon']) ?> · <?= e($item['email']) ?></p>
            <p><strong>Asal:</strong> <?= e($item['instansi_asal']) ?> · <strong>Peserta:</strong> <?= (int) $item['jumlah_peserta'] ?></p>
            <?php if ($item['unit_diminta']): ?><p><strong>Preferensi unit:</strong> <?= e($item['unit_diminta']) ?></p><?php endif; ?>
            <?php if ($item['keterangan']): ?><p><?= nl2br(e($item['keterangan'])) ?></p><?php endif; ?>
            <?php if ($item['peserta']): ?>
                <div class="ops-documents">
                    <strong>Daftar peserta</strong>
                    <?php foreach ($item['peserta'] as $peserta): ?>
                        <span><?= e($peserta['nama']) ?> · <?= e($peserta['no_identitas']) ?><?= $peserta['program_studi'] ? ' · ' . e($peserta['program_studi']) : '' ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="ops-documents">
                <strong>Dokumen</strong>
                <?php if (!$item['dokumen']): ?>
                    <span>Tidak ada dokumen terlampir.</span>
                <?php else: ?>
                    <?php foreach ($item['dokumen'] as $dokumen): ?>
                        <a class="button button-small button-outline" href="index.php?page=dokumen-pengajuan&amp;id=<?= (int) $dokumen['id'] ?>">
                            Unduh · <?= e($dokumen['nama_asli']) ?>
                            (<?= e(number_format((int) $dokumen['ukuran_byte'] / 1024, 1, ',', '.')) ?> KB)
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <form class="ops-form" method="post" action="index.php?page=hukum-verifikasi">
                <?= csrf_field() ?>
                <input type="hidden" name="pengajuan_id" value="<?= (int) $item['id'] ?>">
                <label>Keputusan
                    <select name="keputusan" required>
                        <option value="">Pilih keputusan</option>
                        <option value="setuju">Setujui / ACC</option>
                        <?php if ($item['status'] === 'menunggu_verifikasi'): ?>
                            <option value="proses">Tandai dalam proses</option>
                        <?php endif; ?>
                        <option value="tolak">Tolak</option>
                    </select>
                </label>
                <label>Catatan <span class="muted">(wajib untuk proses atau penolakan)</span>
                    <textarea name="catatan" rows="3" maxlength="2000" placeholder="Catatan pemeriksaan atau alasan keputusan"></textarea>
                </label>
                <button class="button" type="submit">Simpan keputusan</button>
            </form>
        </article>
    <?php endforeach; ?>
</section>
