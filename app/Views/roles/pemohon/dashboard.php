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
