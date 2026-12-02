<section class="narrow register-page">
    <div class="page-heading">
        <p class="eyebrow">Pendaftaran pengguna</p>
        <h1>Buat Akun Pemohon</h1>
        <p>Akun baru digunakan untuk mengajukan dan memantau layanan SIPENDI.</p>
    </div>

    <?php if ($error): ?>
        <div class="notice error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form class="card form register-form" method="post" action="index.php?page=register">
        <?= csrf_field() ?>
        <div class="register-grid">
            <label for="nama">Nama lengkap</label>
            <input id="nama" name="nama" maxlength="150" autocomplete="name" required value="<?= e((string) ($form['nama'] ?? '')) ?>">

            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="150" autocomplete="email" required value="<?= e((string) ($form['email'] ?? '')) ?>">

            <label for="no_hp">Nomor telepon <span>(opsional)</span></label>
            <input id="no_hp" name="no_hp" type="tel" maxlength="20" autocomplete="tel" value="<?= e((string) ($form['no_hp'] ?? '')) ?>">

            <label for="jenis_pemohon">Jenis pemohon</label>
            <select id="jenis_pemohon" name="jenis_pemohon" required>
                <?php foreach (['mahasiswa' => 'Mahasiswa', 'siswa' => 'Siswa', 'umum' => 'Umum'] as $value => $label): ?>
                    <option value="<?= e($value) ?>" <?= (string) ($form['jenis_pemohon'] ?? 'mahasiswa') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="no_identitas">NIM / NIS / NIK</label>
            <input id="no_identitas" name="no_identitas" maxlength="30" required value="<?= e((string) ($form['no_identitas'] ?? '')) ?>">

            <label for="institusi">Sekolah / perguruan tinggi / instansi</label>
            <input id="institusi" name="institusi" maxlength="150" autocomplete="organization" required value="<?= e((string) ($form['institusi'] ?? '')) ?>">

            <label for="fakultas">Fakultas <span>(opsional)</span></label>
            <input id="fakultas" name="fakultas" maxlength="100" value="<?= e((string) ($form['fakultas'] ?? '')) ?>">

            <label for="program_studi">Program studi / jurusan <span>(opsional)</span></label>
            <input id="program_studi" name="program_studi" maxlength="100" value="<?= e((string) ($form['program_studi'] ?? '')) ?>">

            <label for="semester">Semester <span>(opsional)</span></label>
            <input id="semester" name="semester" type="number" min="1" max="20" value="<?= e((string) ($form['semester'] ?? '')) ?>">

            <label for="alamat">Alamat <span>(opsional)</span></label>
            <textarea id="alamat" name="alamat" rows="3" maxlength="5000"><?= e((string) ($form['alamat'] ?? '')) ?></textarea>

            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>

            <label for="konfirmasi_password">Ulangi kata sandi</label>
            <input id="konfirmasi_password" name="konfirmasi_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        </div>
        <p class="register-hint">Akun yang dibuat melalui formulir ini hanya memiliki akses sebagai pemohon.</p>
        <button class="button" type="submit">Buat Akun</button>
    </form>

    <p class="auth-switch">Sudah punya akun? <a href="index.php?page=login">Masuk di sini</a>.</p>
</section>
