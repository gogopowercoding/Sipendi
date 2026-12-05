<section class="secretariat-panel" style="max-width: 720px">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Keamanan akun</p><h2>Pengaturan</h2></div>
        <span class="secretariat-heading-icon" aria-hidden="true">⚙</span>
    </div>
    <p class="pemohon-panel-intro">Perbarui kata sandi akun Anda. Kata sandi baru minimal 8 karakter.</p>
    <?php if ($error): ?>
        <div class="notice error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>
    <form class="form" method="post" action="index.php?page=hakim-pengaturan">
        <?= csrf_field() ?>
        <label for="kata-sandi-saat-ini">Kata sandi saat ini</label>
        <input id="kata-sandi-saat-ini" name="kata_sandi_saat_ini" type="password" autocomplete="current-password" required>
        <label for="kata-sandi-baru">Kata sandi baru</label>
        <input id="kata-sandi-baru" name="kata_sandi_baru" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        <label for="konfirmasi-kata-sandi">Konfirmasi kata sandi baru</label>
        <input id="konfirmasi-kata-sandi" name="konfirmasi_kata_sandi" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        <button class="button" type="submit">Simpan kata sandi</button>
    </form>
</section>