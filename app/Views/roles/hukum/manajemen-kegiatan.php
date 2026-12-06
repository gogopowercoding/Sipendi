<?php
$hukumHeroDescription = 'Daftar kegiatan ditampilkan dari pengajuan, penempatan, dan penugasan hakim yang tersimpan.';
require __DIR__ . '/page-hero.php';
unset($hukumHeroDescription);
?>

<section class="section secretariat-panel">
    <?php if ($error): ?><div class="notice error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Dari pengajuan yang disetujui</p><h2>Kegiatan terdaftar</h2></div>
        <span class="secretariat-heading-icon" aria-hidden="true">▤</span>
    </div>
    <p class="pemohon-panel-intro">Kegiatan dibuat otomatis dari pengajuan yang disetujui dan diperbarui melalui proses verifikasi, penempatan, serta penunjukkan hakim.</p>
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
                            <td>
                                <?= e(STATUS_LABEL[$item['status']] ?? $item['status']) ?>
                                <?php if ($item['jenis'] !== 'pkl_magang' && in_array($item['status'], ['ditempatkan', 'berjalan'], true)): ?>
                                    <form method="post" action="index.php?page=hukum-kegiatan">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="aksi" value="ubah_status">
                                        <input type="hidden" name="pengajuan_id" value="<?= (int) $item['id'] ?>">
                                        <?php if ($item['status'] === 'ditempatkan'): ?>
                                            <input type="hidden" name="status" value="berjalan">
                                            <button class="button button-small" type="submit">Tandai berjalan</button>
                                        <?php else: ?>
                                            <input type="hidden" name="status" value="selesai">
                                            <button class="button button-small button-outline" type="submit">Tandai selesai</button>
                                        <?php endif; ?>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="secretariat-empty">Belum ada kegiatan dari pengajuan yang disetujui.</p>
    <?php endif; ?>
</section>
