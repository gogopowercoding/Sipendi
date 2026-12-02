<section class="page-heading">
    <p class="eyebrow">Area internal</p>
    <h1>Dashboard Bagian Hukum</h1>
    <p>Periksa data pengajuan dan catat keputusan verifikasi.</p>
</section>
<section class="card metric"><span>Menunggu verifikasi</span><strong><?= (int) $jumlahMenunggu ?></strong></section>
<?php if ($error): ?><div class="notice error" role="alert"><?= e($error) ?></div><?php endif; ?>
<section class="card">
    <h2>Antrean Verifikasi</h2>
    <?php if (!$antrean): ?>
        <p>Belum ada pengajuan yang menunggu verifikasi.</p>
    <?php else: ?>
        <div class="pkl-table-wrap">
            <table class="pkl-table">
                <thead><tr><th>Pengajuan</th><th>Pemohon</th><th>Kegiatan</th><th>Periode</th><th>Status</th><th>Keputusan</th></tr></thead>
                <tbody>
                <?php foreach ($antrean as $item): ?>
                    <tr>
                        <td>
                            <?= e($item['nomor_pengajuan']) ?><br><small><?= e(JENIS_LABEL[$item['jenis']] ?? $item['jenis']) ?></small>
                            <?php foreach ($dokumenPerPengajuan[$item['id']] ?? [] as $dokumen): ?>
                                <br><a href="index.php?page=dokumen-pengajuan&amp;id=<?= (int) $dokumen['id'] ?>"><?= e($dokumen['nama_asli']) ?></a>
                            <?php endforeach; ?>
                        </td>
                        <td><?= e($item['nama_pemohon']) ?><br><small><?= e((string) ($item['email_pemohon'] ?? '')) ?></small></td>
                        <td><?= e($item['judul']) ?><br><small><?= e($item['instansi_asal']) ?> · <?= (int) $item['jumlah_peserta'] ?> peserta</small></td>
                        <td><?= e(tgl($item['tgl_mulai'])) ?> – <?= e(tgl($item['tgl_selesai'])) ?></td>
                        <td><?= badge($item['status']) ?></td>
                        <td>
                            <form method="post" action="index.php?page=dashboard">
                                <?= csrf_field() ?>
                                <input type="hidden" name="pengajuan_id" value="<?= (int) $item['id'] ?>">
                                <label>Catatan (wajib untuk proses/tolak)
                                    <textarea name="catatan" rows="2" maxlength="1000"></textarea>
                                </label>
                                <div class="pkl-hero-actions">
                                    <button class="button button-small" type="submit" name="keputusan" value="setuju">Setujui</button>
                                    <button class="button button-small button-outline" type="submit" name="keputusan" value="proses">Dalam Proses</button>
                                    <button class="button button-small button-quiet" type="submit" name="keputusan" value="tolak">Tolak</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
