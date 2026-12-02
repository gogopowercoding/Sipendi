<section class="page-heading">
    <p class="eyebrow">Area pemohon / tamu / pemagang</p>
    <h1>Selamat datang, <?= e($nama) ?></h1>
    <p>Kelola profil dan pantau status pengajuan Anda.</p>
</section>
<section class="cards">
    <div class="card metric"><span>Pengajuan aktif</span><strong><?= (int) $jumlahAktif ?></strong></div>
    <a class="card" href="index.php?page=pkl"><h2>PKL / Magang</h2><p>Kerangka layanan pengajuan PKL dan magang.</p></a>
    <a class="card" href="index.php?page=riset"><h2>Penelitian / Riset</h2><p>Informasi persiapan dan alur penelitian.</p></a>
    <a class="card" href="index.php?page=skripsi"><h2>Skripsi / Tugas Akhir</h2><p>Kerangka layanan permohonan penelitian.</p></a>
    <a class="card" href="index.php?page=narasumber"><h2>Narasumber</h2><p>Kerangka layanan permohonan narasumber.</p></a>
</section>
<section class="page-heading">
    <h2>Surat Balasan</h2>
    <p>Surat balasan pengajuan PKL/Magang yang telah disetujui tersedia untuk diunduh di sini.</p>
</section>
<?php if ($suratBalasan): ?>
    <section class="cards" aria-label="Surat balasan yang tersedia">
        <?php foreach ($suratBalasan as $surat): ?>
            <article class="card">
                <h3><?= e($surat['nomor_pengajuan']) ?></h3>
                <p>Nomor surat: <?= e($surat['nomor_surat']) ?></p>
                <p>Diterbitkan: <?= e(tgl($surat['created_at'])) ?></p>
                <a class="button button-small" href="index.php?page=dokumen-balasan&amp;id=<?= (int) $surat['id'] ?>">Unduh PDF</a>
            </article>
        <?php endforeach; ?>
    </section>
<?php else: ?>
    <p class="notice">Belum ada surat balasan yang tersedia untuk akun Anda.</p>
<?php endif; ?>
<?php if ($notifikasiTerbaru): ?>
    <section class="page-heading">
        <h2>Notifikasi Terbaru</h2>
        <ul>
            <?php foreach ($notifikasiTerbaru as $notifikasi): ?>
                <li><strong><?= e($notifikasi['judul']) ?></strong> — <?= e($notifikasi['pesan'] ?? '') ?> <small><?= e(tgl($notifikasi['created_at'])) ?></small></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>
