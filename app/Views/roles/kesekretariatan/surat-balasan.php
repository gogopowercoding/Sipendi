<article class="reply-letter">
    <div class="reply-letter-tools">
        <span class="dummy-stamp">DUMMY · BELUM MENGGUNAKAN FORMAT RESMI</span>
        <button class="button button-outline" type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>
    <header class="reply-letter-header">
        <h1>PENGADILAN NEGERI YOGYAKARTA</h1>
        <p>[Alamat kantor sesuai template resmi] · Format surat balasan sementara</p>
        <hr>
    </header>
    <p>Nomor: DUMMY/PKL/<?= e((string) $surat['id']) ?>/<?= e(date('Y')) ?><br>
       Perihal: Jawaban Permohonan PKL / Magang</p>
    <p>Yth. <?= e($surat['nama_pemohon']) ?><br>
       <?= e($surat['instansi_asal']) ?></p>
    <p>Dengan hormat,</p>
    <p>Menindaklanjuti permohonan PKL/Magang dengan nomor
       <strong><?= e($surat['nomor_pengajuan']) ?></strong> untuk kegiatan
       <strong><?= e($surat['judul']) ?></strong>, kami sampaikan bahwa permohonan telah disetujui
       dan penempatan peserta ditetapkan sebagai berikut:</p>
    <ul>
        <?php foreach ($surat['alokasi'] as $alokasi): ?>
            <li>
                <?= e($alokasi['unit']) ?>: <?= (int) $alokasi['jumlah_peserta'] ?> peserta
                <ul>
                    <?php foreach ($alokasi['peserta'] as $peserta): ?>
                        <li><?= e($peserta['nama']) ?> (<?= e($peserta['no_identitas']) ?>)</li>
                    <?php endforeach; ?>
                </ul>
            </li>
        <?php endforeach; ?>
    </ul>
    <p>Periode pelaksanaan: <?= e(tgl($surat['tgl_mulai'])) ?> sampai dengan <?= e(tgl($surat['tgl_selesai'])) ?>.<br>
       Jumlah peserta: <?= (int) $surat['jumlah_peserta'] ?> orang.</p>
    <p>Surat ini merupakan <strong>dummy untuk keperluan uji alur</strong>. Nomor, kop, redaksi,
       pejabat penandatangan, dan ketentuan surat resmi perlu disesuaikan setelah template resmi tersedia.</p>
    <div class="reply-letter-signature">
        <p>Yogyakarta, <?= e(tgl(date('Y-m-d'))) ?></p>
        <p>Kepegawaian<br>Pengadilan Negeri Yogyakarta</p>
        <br><br>
        <p><strong>(Template / tanda tangan belum tersedia)</strong></p>
    </div>
    <a class="button button-outline no-print" href="index.php?page=dashboard">Kembali ke dashboard</a>
</article>
