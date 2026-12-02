<section class="narrow">
    <div class="page-heading">
        <p class="eyebrow">Pengajuan disetujui</p>
        <h1>Buat Akun Pemohon</h1>
        <p>Pilih kata sandi untuk akun SIPENDI Anda. Akun akan ditautkan ke pengajuan yang telah disetujui.</p>
    </div>

    <?php if ($error): ?>
        <div class="notice error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($pengajuan): ?>
        <div class="card status-result">
            <p><strong><?= e($pengajuan['nomor_pengajuan']) ?></strong> · <?= e($pengajuan['judul']) ?></p>
            <p>Email akun: <?= e($pengajuan['email']) ?></p>
        </div>
        <form class="card form" method="post" action="index.php?page=buat-akun-pemohon">
            <?= csrf_field() ?>
            <input type="hidden" name="nomor_pengajuan" value="<?= e((string) ($form['nomor_pengajuan'] ?? '')) ?>">
            <input type="hidden" name="kode_akses" value="<?= e((string) ($form['kode_akses'] ?? '')) ?>">
            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
            <label for="konfirmasi_password">Ulangi kata sandi</label>
            <input id="konfirmasi_password" name="konfirmasi_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
            <button class="button" type="submit">Buat Akun dan Masuk</button>
        </form>
    <?php else: ?>
        <div class="card"><p>Untuk membuat akun, cek status pengajuan terlebih dahulu dan gunakan kode akses yang benar.</p><a href="index.php?page=cek-pengajuan">Kembali ke Cek Status</a></div>
    <?php endif; ?>
</section>
