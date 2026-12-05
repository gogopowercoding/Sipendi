<section class="secretariat-panel">
    <div class="secretariat-panel-heading">
        <div><p class="secretariat-eyebrow">Akun Hakim</p><h2>Profil Saya</h2></div>
        <span class="secretariat-heading-icon" aria-hidden="true">♙</span>
    </div>
    <?php if (!$profil): ?>
        <p class="secretariat-empty">Data akun tidak ditemukan.</p>
    <?php else: ?>
        <?php if (!$profil['hakim_id']): ?>
            <p class="notice error" role="status">Akun ini belum terhubung dengan data profil hakim. Hubungi administrator.</p>
        <?php endif; ?>
        <div class="secretariat-table-wrap">
            <table class="secretariat-table">
                <tbody>
                    <tr><th>Nama</th><td><?= e($profil['nama_lengkap'] ?: $profil['nama_akun']) ?></td></tr>
                    <tr><th>Email</th><td><?= e($profil['email']) ?></td></tr>
                    <tr><th>Nomor telepon</th><td><?= e($profil['no_hp'] ?: '-') ?></td></tr>
                    <tr><th>Jabatan</th><td><?= e($profil['jabatan'] ?: 'Belum diatur') ?></td></tr>
                    <tr><th>NIP</th><td><?= e($profil['nip'] ?: '-') ?></td></tr>
                    <tr><th>Unit</th><td><?= e($profil['unit'] ?: '-') ?></td></tr>
                    <tr><th>Narasumber</th><td><?= !empty($profil['bersedia_narasumber']) ? 'Bersedia' : 'Tidak bersedia' ?></td></tr>
                    <tr><th>Bio</th><td><?= $profil['bio'] ? nl2br(e($profil['bio'])) : '-' ?></td></tr>
                </tbody>
            </table>
        </div>
        <p class="pemohon-panel-intro">Untuk memperbarui informasi profil, hubungi administrator SIPENDI.</p>
    <?php endif; ?>
</section>