<?php
$bulanLabel = (new DateTimeImmutable($bulan . '-01'))->format('F Y');
$bulanIndonesia = [
    'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
    'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
    'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
    'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember',
];
$bulanLabel = strtr($bulanLabel, $bulanIndonesia);
$jenjangTerpilih = (string) ($form['jenjang'] ?? 's1');
?>
<div class="pkl-page">
    <nav class="pkl-menu" aria-label="Menu PKL / Magang">
        <a href="#beranda">Beranda</a>
        <a href="#kuota">Kuota &amp; Penempatan</a>
        <a href="#kalender">Kalender</a>
        <a href="#persyaratan">Persyaratan</a>
        <a href="#formulir">Formulir Pengajuan</a>
        <a href="index.php?page=cek-pengajuan">Cek Status</a>
        <a href="#alur">Alur Proses</a>
        <a href="#peserta-aktif">Peserta Aktif</a>
        <a href="#panduan">Panduan</a>
        <a href="#faq">FAQ</a>
    </nav>

    <section class="pkl-hero" id="beranda">
        <p class="eyebrow">Pengadilan Negeri Yogyakarta · Layanan Pendidikan</p>
        <h1>PKL <span>/</span> Magang</h1>
        <p>Pengalaman nyata untuk belajar dan berkontribusi dalam lingkungan peradilan.</p>
        <div class="pkl-hero-actions">
            <a class="button button-gold" href="#formulir">Ajukan Permohonan</a>
            <a class="pkl-text-link" href="index.php?page=cek-pengajuan">Cek status pengajuan</a>
            <a class="pkl-text-link" href="#alur">Pelajari alur pengajuan</a>
        </div>
        <div class="pkl-hero-note">
            <strong>Untuk mahasiswa dan siswa</strong>
            <span>Siapkan surat pengantar dan rencana kegiatan sebelum mengisi formulir.</span>
        </div>
    </section>

    <?php if ($error): ?>
        <div class="notice error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <section class="pkl-section" id="kuota">
        <div class="pkl-section-heading">
            <div><p class="eyebrow">Ketersediaan tempat</p><h2>Kuota &amp; Penempatan</h2></div>
            <div class="pkl-month-nav">
                <a class="button button-outline" href="index.php?page=pkl&amp;bulan=<?= e($bulanSebelumnya) ?>#kuota" aria-label="Lihat bulan sebelumnya">&larr;</a>
                <span><?= e($bulanLabel) ?></span>
                <a class="button button-outline" href="index.php?page=pkl&amp;bulan=<?= e($bulanBerikutnya) ?>#kuota" aria-label="Lihat bulan berikutnya">&rarr;</a>
            </div>
        </div>
        <div class="pkl-table-wrap">
            <table class="pkl-table">
                <thead><tr><th>Unit penempatan</th><th>Kuota</th><th>Terisi</th><th>Sisa</th><th>Ketersediaan</th></tr></thead>
                <tbody>
                <?php foreach ($kuota as $item): ?>
                    <tr>
                        <td><?= e($item['unit']) ?></td>
                        <td><?= (int) $item['kuota'] ?></td>
                        <td><?= (int) $item['terisi'] ?></td>
                        <td><?= (int) $item['sisa'] ?></td>
                        <td><span class="pkl-availability <?= (int) $item['sisa'] > 0 ? 'is-open' : 'is-full' ?>"><?= (int) $item['sisa'] > 0 ? 'Tersedia' : 'Penuh' ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$kuota): ?>
                    <tr><td colspan="5" class="pkl-empty">Kuota untuk <?= e($bulanLabel) ?> belum diumumkan.</td></tr>
                <?php endif; ?>
                </tbody>
                <?php if ($kuota): ?>
                    <tfoot><tr><th>Total</th><th><?= array_sum(array_column($kuota, 'kuota')) ?></th><th><?= array_sum(array_column($kuota, 'terisi')) ?></th><th><?= array_sum(array_column($kuota, 'sisa')) ?></th><th></th></tr></tfoot>
                <?php endif; ?>
            </table>
        </div>
        <p class="pkl-caption">Kuota dapat berubah dan penempatan akhir ditentukan setelah permohonan diverifikasi.</p>
    </section>

    <section class="pkl-section" id="kalender">
        <div class="pkl-section-heading">
            <div><p class="eyebrow">Jadwal bulanan</p><h2>Kalender Penempatan</h2></div>
            <div class="pkl-month-nav">
                <a class="button button-outline" href="index.php?page=pkl&amp;bulan=<?= e($bulanSebelumnya) ?>#kalender" aria-label="Lihat bulan sebelumnya">&larr;</a>
                <span><?= e($bulanLabel) ?></span>
                <a class="button button-outline" href="index.php?page=pkl&amp;bulan=<?= e($bulanBerikutnya) ?>#kalender" aria-label="Lihat bulan berikutnya">&rarr;</a>
            </div>
        </div>
        <div class="pkl-calendar-legend">
            <span><i class="has-schedule" aria-hidden="true"></i> Ada jadwal penempatan</span>
            <span><i class="is-selected" aria-hidden="true"></i> Tanggal dipilih</span>
        </div>
        <div class="pkl-calendar" aria-label="Kalender penempatan bulan <?= e($bulanLabel) ?>">
            <?php foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $namaHari): ?>
                <div class="pkl-calendar-weekday"><?= e($namaHari) ?></div>
            <?php endforeach; ?>
            <?php for ($blank = 0; $blank < $offsetHari; $blank++): ?>
                <div class="pkl-calendar-blank" aria-hidden="true"></div>
            <?php endfor; ?>
            <?php foreach ($hari as $item): ?>
                <?php
                $kelasHari = 'pkl-calendar-day';
                if ($item['jadwal']) $kelasHari .= ' has-schedule';
                if ($item['dipilih']) $kelasHari .= ' is-selected';
                if ($item['hari_ini']) $kelasHari .= ' is-today';
                $labelHari = tgl($item['tanggal']) . (count($item['jadwal']) ? ', ' . count($item['jadwal']) . ' jadwal penempatan' : ', tidak ada jadwal penempatan');
                ?>
                <a class="<?= e($kelasHari) ?>" href="index.php?page=pkl&amp;bulan=<?= e($bulan) ?>&amp;tanggal=<?= e($item['tanggal']) ?>#kalender"
                   aria-label="<?= e($labelHari) ?>" <?= $item['hari_ini'] ? 'aria-current="date"' : '' ?>>
                    <span class="pkl-calendar-number"><?= (int) $item['nomor'] ?></span>
                    <span class="pkl-calendar-marker"><?= $item['jadwal'] ? count($item['jadwal']) . ' jadwal' : '&nbsp;' ?></span>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="pkl-calendar-detail">
            <h3>Jadwal <?= e(tgl($tanggalTerpilih)) ?></h3>
            <?php if ($jadwalTerpilih): ?>
                <div class="pkl-table-wrap">
                    <table class="pkl-table">
                        <thead><tr><th>Institusi</th><th>Unit</th><th>Peserta</th><th>Periode</th></tr></thead>
                        <tbody>
                        <?php foreach ($jadwalTerpilih as $jadwal): ?>
                            <tr>
                                <td><?= e($jadwal['instansi_asal']) ?></td>
                                <td><?= e($jadwal['unit']) ?></td>
                                <td><?= (int) $jadwal['jumlah_peserta'] ?> orang</td>
                                <td><?= e(tgl($jadwal['tgl_mulai'])) ?> – <?= e(tgl($jadwal['tgl_selesai'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="pkl-empty">Tidak ada penempatan yang terjadwal pada tanggal ini.</p>
            <?php endif; ?>
        </div>
        <p class="pkl-caption">Kalender menandai jadwal penempatan. Kuota tetap dihitung per bulan, bukan per hari.</p>
        <p class="pkl-caption">Pengajuan yang masih menunggu belum menahan kuota; kapasitas digunakan setelah Kesekretariatan menetapkan penempatan.</p>
    </section>

    <section class="pkl-section pkl-two-col" id="persyaratan">
        <article class="pkl-panel">
            <p class="eyebrow">Sebelum mendaftar</p>
            <h2>Persyaratan &amp; Dokumen</h2>
            <ul class="pkl-checklist">
                <li>Mahasiswa atau siswa aktif yang diutus oleh sekolah/perguruan tinggi.</li>
                <li>Surat pengantar resmi dalam format PDF, JPG, atau PNG (maksimal 5 MB).</li>
                <li>Data identitas dan institusi sesuai dokumen resmi pemohon.</li>
                <li>Rencana kegiatan serta tanggal pelaksanaan yang diusulkan.</li>
                <li>Untuk permohonan kelompok, siapkan nama dan nomor identitas setiap anggota.</li>
            </ul>
        </article>
        <article class="pkl-panel pkl-timeline" id="alur">
            <p class="eyebrow">Tahapan permohonan</p>
            <h2>Alur Proses</h2>
            <ol>
                <li><span>1</span><div><strong>Ajukan permohonan</strong><p>Isi formulir dan unggah surat pengantar.</p></div></li>
                <li><span>2</span><div><strong>Verifikasi administrasi</strong><p>Bagian Hukum memeriksa dokumen dan rencana kegiatan.</p></div></li>
                <li><span>3</span><div><strong>Penempatan unit</strong><p>Kesekretariatan menetapkan unit sesuai kebutuhan dan kuota.</p></div></li>
                <li><span>4</span><div><strong>Pelaksanaan magang</strong><p>Ikuti jadwal dan ketentuan yang diberikan oleh Pengadilan.</p></div></li>
            </ol>
        </article>
    </section>

    <section class="pkl-section" id="formulir">
        <div class="pkl-section-heading">
            <div><p class="eyebrow">Pendaftaran online</p><h2>Formulir Pengajuan</h2></div>
        </div>
        <?php if (!$isPemohon && !$isTamu): ?>
            <div class="pkl-callout"><strong>Silakan keluar dari akun internal.</strong><p>Pengajuan PKL/Magang dilakukan oleh pemohon atau sebagai pengunjung.</p></div>
        <?php elseif ($isPemohon && $pengajuanAktif): ?>
            <div class="pkl-callout pkl-callout-active">
                <div class="pkl-callout-copy">
                    <span class="pkl-callout-label">Status permohonan</span>
                    <strong>Formulir pengajuan sedang dinonaktifkan</strong>
                    <?php if (in_array($pengajuanAktif['status'], ['ditempatkan', 'berjalan', 'selesai'], true)): ?>
                        <p>Permohonan <strong><?= e($pengajuanAktif['nomor_pengajuan']) ?></strong> telah ditempatkan dan surat balasannya tersedia. Formulir dapat diajukan kembali jika permohonan ditolak.</p>
                    <?php else: ?>
                        <p>Permohonan <?= e($pengajuanAktif['nomor_pengajuan']) ?> berstatus
                            <strong><?= e(STATUS_LABEL[$pengajuanAktif['status']] ?? $pengajuanAktif['status']) ?></strong>.
                            Formulir dapat diajukan kembali jika permohonan ditolak.</p>
                    <?php endif; ?>
                </div>
                <?php if (in_array($pengajuanAktif['status'], ['ditempatkan', 'berjalan', 'selesai'], true)): ?>
                    <a class="button pkl-action-button" href="index.php?page=surat-balasan&amp;id=<?= (int) $pengajuanAktif['id'] ?>">
                        Buka Surat Balasan <span aria-hidden="true">&rarr;</span>
                    </a>
                <?php endif; ?>
            </div>
        <?php elseif (!$isPemohon && $pengajuanAktifTamu): ?>
            <div class="pkl-callout pkl-callout-active">
                <div class="pkl-callout-copy">
                    <span class="pkl-callout-label">Status permohonan</span>
                    <strong>Formulir pengajuan sedang dinonaktifkan</strong>
                    <p>Permohonan <?= e($pengajuanAktifTamu['nomor_pengajuan']) ?> berstatus
                        <strong><?= e(STATUS_LABEL[$pengajuanAktifTamu['status']] ?? $pengajuanAktifTamu['status']) ?></strong>.
                        Formulir tersedia kembali jika permohonan ditolak.</p>
                </div>
            </div>
        <?php elseif ($isPemohon && !$profile): ?>
            <div class="pkl-callout"><strong>Profil pemohon belum lengkap.</strong><p>Hubungi pengelola SIPENDI untuk melengkapi data identitas dan institusi sebelum mengajukan.</p></div>
        <?php else: ?>
            <form class="pkl-form" method="post" action="index.php?page=pkl#formulir" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <?php if ($isPemohon): ?>
                    <div class="pkl-form-profile">
                        <span>Pemohon</span><strong><?= e($profile['nama']) ?></strong>
                        <span>Institusi</span><strong><?= e($profile['institusi']) ?></strong>
                    </div>
                <?php else: ?>
                    <div class="pkl-callout"><strong>Pengajuan tanpa akun.</strong><p>Nomor pengajuan dan kode akses akan ditampilkan satu kali lewat pop-up. Simpan keduanya untuk mengecek status.</p></div>
                    <div class="pkl-form-grid">
                        <label>Nama lengkap
                            <input name="nama" maxlength="150" autocomplete="name" required value="<?= e((string) ($form['nama'] ?? '')) ?>">
                        </label>
                        <label>Email
                            <input type="email" name="email" maxlength="150" autocomplete="email" required value="<?= e((string) ($form['email'] ?? '')) ?>">
                        </label>
                        <label>Nomor telepon (opsional)
                            <input type="tel" name="no_hp" maxlength="20" autocomplete="tel" value="<?= e((string) ($form['no_hp'] ?? '')) ?>">
                        </label>
                        <label>Jenis pemohon
                            <select name="jenis_pemohon" required>
                                <?php foreach (['mahasiswa' => 'Mahasiswa', 'siswa' => 'Siswa', 'umum' => 'Umum'] as $value => $label): ?>
                                    <option value="<?= e($value) ?>" <?= (string) ($form['jenis_pemohon'] ?? 'mahasiswa') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label>NIM / NIS / NIK
                            <input name="no_identitas" maxlength="30" required value="<?= e((string) ($form['no_identitas'] ?? '')) ?>">
                        </label>
                        <label>Sekolah / perguruan tinggi / instansi
                            <input name="institusi" maxlength="150" autocomplete="organization" required value="<?= e((string) ($form['institusi'] ?? '')) ?>">
                        </label>
                        <label>Fakultas (opsional)
                            <input name="fakultas" maxlength="100" value="<?= e((string) ($form['fakultas'] ?? '')) ?>">
                        </label>
                        <label>Program studi / jurusan (opsional)
                            <input name="program_studi" maxlength="100" value="<?= e((string) ($form['program_studi'] ?? '')) ?>">
                        </label>
                        <label>Semester (opsional)
                            <input type="number" name="semester" min="1" max="20" value="<?= e((string) ($form['semester'] ?? '')) ?>">
                        </label>
                        <label class="pkl-form-wide">Alamat (opsional)
                            <textarea name="alamat" rows="2" maxlength="5000"><?= e((string) ($form['alamat'] ?? '')) ?></textarea>
                        </label>
                    </div>
                <?php endif; ?>
                <div class="pkl-form-grid">
                    <label>Rencana kegiatan
                        <input name="judul" maxlength="255" required value="<?= e((string) ($form['judul'] ?? '')) ?>" placeholder="Contoh: Praktik kerja bidang administrasi">
                    </label>
                    <label>Jenjang pendidikan
                        <select name="jenjang" required>
                            <?php foreach (['smk' => 'SMK', 'd3' => 'D3', 'd4' => 'D4', 's1' => 'S1', 's2' => 'S2', 'lainnya' => 'Lainnya'] as $value => $label): ?>
                                <option value="<?= e($value) ?>" <?= $jenjangTerpilih === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Tanggal mulai
                        <input type="date" name="tgl_mulai" min="<?= e(date('Y-m-d')) ?>" required value="<?= e((string) ($form['tgl_mulai'] ?? '')) ?>">
                    </label>
                    <label>Tanggal selesai
                        <input type="date" name="tgl_selesai" min="<?= e(date('Y-m-d')) ?>" required value="<?= e((string) ($form['tgl_selesai'] ?? '')) ?>">
                    </label>
                    <label>Jumlah peserta (termasuk pemohon)
                        <input type="number" name="jumlah_peserta" min="1" max="100" required value="<?= e((string) ($form['jumlah_peserta'] ?? '1')) ?>">
                    </label>
                    <label>Preferensi unit (opsional)
                        <select name="unit_diminta_id">
                            <option value="">Belum memilih</option>
                            <?php foreach ($units as $unit): ?>
                                <option value="<?= (int) $unit['id'] ?>" <?= (string) ($form['unit_diminta_id'] ?? '') === (string) $unit['id'] ? 'selected' : '' ?>><?= e($unit['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="pkl-form-wide">Anggota tambahan
                        <textarea name="anggota" rows="4" placeholder="Satu anggota per baris: Nama | NIM/NIS | Program studi"><?= e((string) ($form['anggota'] ?? '')) ?></textarea>
                        <small>Jangan masukkan pemohon lagi. Jumlah baris anggota harus sama dengan jumlah peserta dikurangi satu.</small>
                    </label>
                    <label class="pkl-form-wide">Surat pengantar
                        <input type="file" name="surat_pengantar" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required>
                        <small>PDF, JPG, atau PNG · maksimal 5 MB.</small>
                    </label>
                    <label class="pkl-form-wide">Keterangan tambahan (opsional)
                        <textarea name="keterangan" rows="3" maxlength="5000"><?= e((string) ($form['keterangan'] ?? '')) ?></textarea>
                    </label>
                </div>
                <button class="button" type="submit">Kirim Permohonan</button>
            </form>
        <?php endif; ?>
    </section>

    <?php if ($hasilTamu): ?>
        <dialog class="pkl-access-dialog" id="pkl-access-dialog" aria-labelledby="pkl-access-title">
            <div class="pkl-access-card">
                <p class="eyebrow">Permohonan berhasil dikirim</p>
                <h2 id="pkl-access-title">Simpan nomor dan kode akses</h2>
                <p>Foto atau catat informasi ini sekarang. Kode akses hanya ditampilkan satu kali.</p>
                <div class="pkl-access-item">
                    <span>Nomor pengajuan</span>
                    <strong class="pkl-access-number"><?= e($hasilTamu['nomor_pengajuan']) ?></strong>
                </div>
                <div class="pkl-access-item">
                    <span>Kode akses</span>
                    <strong class="pkl-access-code"><?= e($hasilTamu['kode_akses']) ?></strong>
                </div>
                <p>Gunakan keduanya untuk mengecek status dan membuat akun setelah pengajuan disetujui.</p>
                <form method="dialog"><button class="button button-outline" type="submit" autofocus>Tutup</button></form>
            </div>
        </dialog>
        <script>
            const accessDialog = document.getElementById('pkl-access-dialog');
            if (accessDialog && typeof accessDialog.showModal === 'function') {
                accessDialog.showModal();
            }
        </script>
    <?php endif; ?>

    <?php if ($isPemohon): ?>
        <section class="pkl-section" id="status-pengajuan">
            <div class="pkl-section-heading"><div><p class="eyebrow">Akun Anda</p><h2>Status Pengajuan</h2></div></div>
            <div class="pkl-table-wrap">
                <table class="pkl-table">
                    <thead><tr><th>Nomor</th><th>Rencana kegiatan</th><th>Periode</th><th>Status</th><th>Surat balasan</th></tr></thead>
                    <tbody>
                    <?php foreach ($pengajuan as $item): ?>
                        <tr>
                            <td><?= e($item['nomor_pengajuan']) ?></td>
                            <td><?= e($item['judul']) ?></td>
                            <td><?= e(tgl($item['tgl_mulai'])) ?> – <?= e(tgl($item['tgl_selesai'])) ?></td>
                            <td>
                                <?= badge($item['status']) ?>
                                <?php if ($item['status'] === 'ditolak'): ?>
                                    <details class="rejection-reason">
                                        <summary>Lihat alasan penolakan</summary>
                                        <p><?= $item['catatan_keputusan'] !== null && trim($item['catatan_keputusan']) !== ''
                                            ? nl2br(e($item['catatan_keputusan']))
                                            : 'Alasan penolakan belum dicatat. Silakan hubungi Bagian Hukum.' ?></p>
                                    </details>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (in_array($item['status'], ['ditempatkan', 'berjalan', 'selesai'], true)): ?>
                                    <a class="button button-small pkl-action-button" href="index.php?page=surat-balasan&amp;id=<?= (int) $item['id'] ?>">Buka surat</a>
                                <?php else: ?>-<?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$pengajuan): ?><tr><td colspan="5" class="pkl-empty">Belum ada pengajuan. Formulir pengajuan dapat diisi di atas.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php else: ?>
        <section class="pkl-section" id="status-pengajuan">
            <div class="pkl-section-heading"><div><p class="eyebrow">Tanpa login</p><h2>Cek Status Pengajuan</h2></div></div>
            <div class="pkl-callout"><strong>Sudah mengirim permohonan?</strong><p>Gunakan nomor pengajuan dan kode akses rahasia untuk melihat status terbaru.</p>
                <a class="button" href="index.php?page=cek-pengajuan">Cek Status</a>
            </div>
        </section>
    <?php endif; ?>

    <section class="pkl-section" id="peserta-aktif">
        <div class="pkl-section-heading"><div><p class="eyebrow">Kegiatan yang sedang berjalan</p><h2>Peserta Aktif</h2></div></div>
        <div class="pkl-table-wrap">
            <table class="pkl-table">
                <thead><tr><th>Institusi</th><th>Unit</th><th>Peserta</th><th>Periode</th></tr></thead>
                <tbody>
                <?php foreach ($pesertaAktif as $item): ?>
                    <tr><td><?= e($item['instansi_asal']) ?></td><td><?= e($item['unit']) ?></td><td><?= (int) $item['jumlah_peserta'] ?> orang</td><td><?= e(tgl($item['tgl_mulai'])) ?> – <?= e(tgl($item['tgl_selesai'])) ?></td></tr>
                <?php endforeach; ?>
                <?php if (!$pesertaAktif): ?><tr><td colspan="4" class="pkl-empty">Belum ada kegiatan PKL/Magang yang sedang berlangsung.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <p class="pkl-caption">Informasi peserta ditampilkan secara ringkas tanpa mempublikasikan data identitas pribadi.</p>
    </section>

    <section class="pkl-section pkl-two-col" id="panduan">
        <article class="pkl-panel">
            <p class="eyebrow">Panduan pengguna</p><h2>Siapkan permohonan dengan mudah</h2>
            <ol class="pkl-guide">
                <li>Isi data diri dan rencana kegiatan tanpa perlu membuat akun.</li>
                <li>Periksa kuota dan tentukan periode yang diusulkan.</li>
                <li>Unggah surat pengantar resmi, lalu kirim permohonan.</li>
                <li>Simpan nomor dan kode akses, lalu cek status secara berkala.</li>
                <li>Setelah disetujui Bagian Hukum, buat akun pemohon untuk masuk ke SIPENDI.</li>
            </ol>
            <a class="pkl-inline-link" href="#formulir">Ke formulir pengajuan &rarr;</a>
        </article>
        <article class="pkl-panel" id="faq">
            <p class="eyebrow">Pertanyaan umum</p><h2>FAQ</h2>
            <details><summary>Siapa yang dapat mengajukan PKL/Magang?</summary><p>Mahasiswa atau siswa aktif yang memiliki surat pengantar resmi dari sekolah atau perguruan tinggi.</p></details>
            <details><summary>Dokumen apa yang harus diunggah?</summary><p>Surat pengantar resmi berformat PDF, JPG, atau PNG dengan ukuran maksimal 5 MB.</p></details>
            <details><summary>Apakah unit pilihan pasti disetujui?</summary><p>Tidak. Unit pada formulir adalah preferensi; penempatan ditentukan setelah verifikasi dan pemeriksaan kuota.</p></details>
            <details><summary>Jika dua universitas meminta tanggal yang sama, bagaimana?</summary><p>Jadwal pada tanggal yang sama boleh berjalan bersamaan jika sisa kuota unit per bulan mencukupi. Setiap penempatan ditampilkan terpisah; pengajuan yang masih menunggu belum menahan kuota.</p></details>
            <details><summary>Bagaimana memantau permohonan?</summary><p>Gunakan nomor pengajuan dan kode akses melalui menu Cek Status Pengajuan. Buat akun setelah permohonan disetujui Bagian Hukum.</p></details>
        </article>
    </section>
</div>
