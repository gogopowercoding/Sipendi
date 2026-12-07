<?php
$hukumHeroDescription = 'Kelola riwayat pelatihan hakim yang tersimpan di SIPENDI.';
require __DIR__ . '/page-hero.php';
unset($hukumHeroDescription);
?>

<section class="section secretariat-panel">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Data operasional</p><h2>Tambah pelatihan</h2></div>
    </div>
    <?php if ($error): ?><div class="notice error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <?php if (!$hakim): ?>
        <p class="secretariat-empty">Belum ada hakim aktif untuk dipilih.</p>
    <?php else: ?>
        <form class="ops-form training-form" method="post" action="index.php?page=hukum-pelatihan-hakim">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="tambah">
            <div class="training-form-intro">
                <span class="training-form-icon"><?= ui_icon('graduation') ?></span>
                <div><strong>Informasi pelatihan</strong><p>Lengkapi data sesuai undangan atau sertifikat. Semua kolom wajib diisi.</p></div>
            </div>
            <label class="training-form-full">Hakim
                <select name="hakim_id" required>
                    <option value="">Pilih hakim</option>
                    <?php foreach ($hakim as $item): ?>
                        <option value="<?= (int) $item['id'] ?>"><?= e($item['nama_lengkap']) ?> · <?= e($item['jabatan']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Nama pelatihan
                <input name="nama_pelatihan" maxlength="200" placeholder="Contoh: Pelatihan Teknis Perkara" required>
            </label>
            <label>Penyelenggara
                <input name="penyelenggara" maxlength="150" placeholder="Contoh: Badan Litbang Diklat Kumdil" required>
            </label>
            <label>Tanggal
                <input type="date" name="tanggal" required>
            </label>
            <label>Status
                <select name="status" required>
                    <option value="direncanakan">Direncanakan</option>
                    <option value="selesai">Selesai</option>
                </select>
            </label>
            <div class="training-form-actions">
                <small>Pastikan tanggal dan status sudah sesuai.</small>
                <button class="secretariat-button" type="submit">Simpan pelatihan</button>
            </div>
        </form>
    <?php endif; ?>
</section>

<section class="section secretariat-panel">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Data tersimpan</p><h2>Riwayat pelatihan</h2></div>
        <span class="secretariat-count"><?= number_format(count($pelatihan)) ?> data</span>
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
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pelatihan as $item): ?>
                        <tr>
                            <td><?= e($item['nama_hakim']) ?></td>
                            <td><strong><?= e($item['nama_pelatihan']) ?></strong></td>
                            <td><?= e($item['penyelenggara']) ?></td>
                            <td><?= e(tgl($item['tanggal'])) ?></td>
                            <td><?= $item['status'] === 'selesai' ? 'Selesai' : 'Direncanakan' ?></td>
                            <td>
                                <details>
                                    <summary>Edit</summary>
                                    <form class="ops-form" method="post" action="index.php?page=hukum-pelatihan-hakim">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="aksi" value="ubah">
                                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                        <label>Hakim
                                            <select name="hakim_id" required>
                                                <?php if (!(int) $item['hakim_aktif']): ?>
                                                    <option value="<?= (int) $item['hakim_id'] ?>" selected><?= e($item['nama_hakim']) ?> · Nonaktif</option>
                                                <?php endif; ?>
                                                <?php foreach ($hakim as $calon): ?>
                                                    <option value="<?= (int) $calon['id'] ?>" <?= (int) $calon['id'] === (int) $item['hakim_id'] ? 'selected' : '' ?>>
                                                        <?= e($calon['nama_lengkap']) ?> · <?= e($calon['jabatan']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </label>
                                        <label>Nama pelatihan
                                            <input name="nama_pelatihan" maxlength="200" required value="<?= e($item['nama_pelatihan']) ?>">
                                        </label>
                                        <label>Penyelenggara
                                            <input name="penyelenggara" maxlength="150" required value="<?= e($item['penyelenggara']) ?>">
                                        </label>
                                        <label>Tanggal
                                            <input type="date" name="tanggal" required value="<?= e($item['tanggal']) ?>">
                                        </label>
                                        <label>Status
                                            <select name="status" required>
                                                <option value="direncanakan" <?= $item['status'] === 'direncanakan' ? 'selected' : '' ?>>Direncanakan</option>
                                                <option value="selesai" <?= $item['status'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                            </select>
                                        </label>
                                        <button class="button button-small" type="submit">Simpan perubahan</button>
                                    </form>
                                </details>
                                <form method="post" action="index.php?page=hukum-pelatihan-hakim">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                    <button class="button button-small button-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="secretariat-empty">Belum ada data pelatihan.</p>
    <?php endif; ?>
</section>
