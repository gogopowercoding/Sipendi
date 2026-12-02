<section class="narrow">
    <div class="page-heading">
        <p class="eyebrow">Akses pengguna</p>
        <h1>Masuk ke SIPENDI</h1>
        <p>Gunakan akun pemohon, Bagian Hukum, Kesekretariatan, atau Hakim.</p>
    </div>
    <form class="card form" method="post" action="index.php?page=login">
        <?= csrf_field() ?>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="username" required>
        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <button class="button" type="submit">Masuk</button>
    </form>
    <p class="auth-switch">Belum punya akun? <a href="index.php?page=cek-pengajuan">Buat akun setelah pengajuan disetujui</a>.</p>
</section>
