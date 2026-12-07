<section class="secretariat-panel" style="max-width: 720px">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Keamanan akun</p><h2>Pengaturan</h2></div>
    </div>
    <p class="pemohon-panel-intro">Perbarui kata sandi akun Anda. Kata sandi baru minimal 8 karakter.</p>
    <?php if ($error): ?>
        <div class="notice error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>
    <form class="form account-settings-form" method="post" action="index.php?page=hakim-pengaturan">
        <?= csrf_field() ?>
        <label class="account-settings-field" for="kata-sandi-saat-ini">Kata sandi saat ini
            <input id="kata-sandi-saat-ini" name="kata_sandi_saat_ini" type="password" autocomplete="current-password" required>
        </label>
        <label class="account-settings-field" for="kata-sandi-baru">Kata sandi baru
            <input id="kata-sandi-baru" name="kata_sandi_baru" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
            <small>Minimal 8 karakter.</small>
        </label>
        <label class="account-settings-field" for="konfirmasi-kata-sandi">Konfirmasi kata sandi baru
            <input id="konfirmasi-kata-sandi" name="konfirmasi_kata_sandi" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        </label>
        <div class="account-settings-actions">
            <small>Masukkan kata sandi lama untuk menyimpan perubahan.</small>
            <button class="button" type="submit">Simpan kata sandi</button>
        </div>
    </form>
</section>