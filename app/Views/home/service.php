<div class="pkl-page service-dashboard">
    <?php $statusUrl = $isPemohon
        ? 'index.php?page=' . $serviceType . '&view=status'
        : 'index.php?page=cek-pengajuan&service=' . $serviceType; ?>
    <nav class="pkl-menu" aria-label="Menu <?= e($title) ?>">
        <a href="index.php?page=home">Beranda</a>
        <a href="index.php?page=<?= e($serviceType) ?>">Informasi Layanan</a>
        <a href="index.php?page=<?= e($serviceType) ?>&amp;view=formulir">Formulir Pengajuan</a>
        <a href="<?= e($statusUrl) ?>">Cek Status</a>
    </nav>

    <section class="pkl-hero" id="beranda">
        <p class="eyebrow">Pengadilan Negeri Yogyakarta · Layanan Pendidikan</p>
        <h1><?= e($activePage === 'formulir' ? 'Formulir Pengajuan' : ($activePage === 'status' ? 'Pengajuan Saya' : $title)) ?></h1>
        <p><?= e($activePage === 'formulir' ? 'Lengkapi data dan dokumen untuk mengajukan ' . $title . '.' : ($activePage === 'status' ? 'Pantau perkembangan permohonan ' . $title . ' Anda.' : $description)) ?></p>
        <div class="pkl-hero-actions">
            <?php if ($activePage === 'info'): ?>
                <a class="button button-gold" href="index.php?page=<?= e($serviceType) ?>&amp;view=formulir">Ajukan Permohonan</a>
                <a class="pkl-text-link" href="#kegiatan">Lihat kegiatan</a>
                <a class="pkl-text-link" href="#persyaratan">Persyaratan</a>
            <?php else: ?>
                <a class="button button-gold" href="index.php?page=<?= e($serviceType) ?>">Informasi layanan</a>
                <?php if ($activePage === 'formulir'): ?>
                    <a class="pkl-text-link" href="<?= e($statusUrl) ?>">Cek status pengajuan</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <div class="pkl-hero-note">
            <strong><?= e($audience) ?></strong>
            <span>Pelajari informasi layanan dan siapkan dokumen sebelum mengajukan permohonan.</span>
        </div>
    </section>

    <?php if ($activePage === 'info'): ?>
    <section class="pkl-section pkl-two-col service-dashboard-overview">
        <article class="pkl-panel service-summary" id="ringkasan">
            <p class="eyebrow">Informasi singkat</p>
            <h2>Tentang layanan</h2>
            <p><?= e($summary) ?></p>
            <a class="pkl-inline-link" href="#panduan">Baca panduan layanan <span aria-hidden="true">&rarr;</span></a>
        </article>
        <article class="pkl-panel pkl-timeline service-process" id="alur">
            <p class="eyebrow">Tahapan permohonan</p>
            <h2>Alur <?= e($title) ?></h2>
            <ol>
                <?php foreach ($steps as $index => $step): ?>
                    <li>
                        <span><?= $index + 1 ?></span>
                        <div><strong><?= e($step['title']) ?></strong><p><?= e($step['detail']) ?></p></div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </article>
    </section>

    <section class="pkl-section" id="kegiatan">
        <div class="pkl-section-heading">
            <div><p class="eyebrow">Ruang lingkup layanan</p><h2>Kegiatan yang dapat diajukan</h2></div>
        </div>
        <div class="service-activity-grid">
            <?php foreach ($activities as $index => $activity): ?>
                <article class="pkl-panel service-activity">
                    <span class="service-activity-number"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <h3><?= e($activity['title']) ?></h3>
                    <p><?= e($activity['detail']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="pkl-section pkl-two-col" id="persyaratan">
        <article class="pkl-panel">
            <p class="eyebrow">Sebelum mengajukan</p>
            <h2>Persyaratan &amp; Dokumen</h2>
            <ul class="pkl-checklist">
                <?php foreach ($preparations as $item): ?>
                    <li><?= e($item) ?></li>
                <?php endforeach; ?>
            </ul>
            <p class="pkl-caption">Persyaratan dapat menyesuaikan jenis kegiatan dan ketentuan Pengadilan.</p>
        </article>
        <article class="pkl-panel service-guide" id="panduan">
            <p class="eyebrow">Panduan pemohon</p>
            <h2>Siapkan permohonan dengan jelas</h2>
            <ol class="pkl-guide">
                <li>Pilih kegiatan dan sampaikan tujuan secara ringkas.</li>
                <li>Lengkapi dokumen pendukung sesuai jenis layanan.</li>
                <li>Pastikan informasi penyelenggara, peserta, dan rencana waktu sudah jelas.</li>
                <li>Ikuti koordinasi serta ketentuan dari Pengadilan.</li>
            </ol>
        </article>
    </section>
    <?php endif; ?>

    <?php if ($activePage === 'formulir'): ?>
    <section class="pkl-section" id="formulir">
        <div class="pkl-section-heading">
            <div><p class="eyebrow">Pendaftaran online</p><h2>Formulir Pengajuan</h2></div>
        </div>
        <?php if ($error): ?>
            <div class="notice error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($isPemohon && !$profile): ?>
            <div class="pkl-callout"><strong>Profil pemohon belum lengkap.</strong><p>Hubungi pengelola SIPENDI untuk melengkapi data identitas dan institusi sebelum mengajukan.</p></div>
        <?php elseif (Auth::user() !== null && !$isPemohon): ?>
            <div class="pkl-callout"><strong>Gunakan akun pemohon atau keluar dari akun internal.</strong><p>Permohonan layanan pendidikan diajukan oleh pemohon atau pengunjung.</p></div>
        <?php else: ?>
            <form class="pkl-form" method="post" action="index.php?page=<?= e($serviceType) ?>&amp;view=formulir" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <p class="pkl-form-intro">Isi data dengan lengkap. Unggah file PDF, JPG, atau PNG dengan ukuran maksimal 5 MB per file.</p>
                <fieldset class="pkl-form-group">
                    <legend>1. Data pemohon</legend>
                    <?php if ($isPemohon): ?>
                        <div class="pkl-form-profile">
                            <span>Nama</span><strong><?= e($profile['nama']) ?></strong>
                            <span>Institusi</span><strong><?= e($profile['institusi']) ?></strong>
                        </div>
                    <?php else: ?>
                        <div class="pkl-callout pkl-form-note">
                            <strong>Tidak perlu membuat akun.</strong>
                            <p>Simpan nomor pengajuan dan kode akses setelah formulir berhasil dikirim untuk mengecek status.</p>
                        </div>
                        <div class="pkl-form-grid">
                            <label>Nama lengkap *
                                <input name="nama" maxlength="150" autocomplete="name" required value="<?= e((string) ($form['nama'] ?? '')) ?>">
                            </label>
                            <label>Email aktif *
                                <input type="email" name="email" maxlength="150" autocomplete="email" required value="<?= e((string) ($form['email'] ?? '')) ?>">
                            </label>
                            <label>Jenis pemohon *
                                <select name="jenis_pemohon" required>
                                    <?php foreach (['mahasiswa' => 'Mahasiswa', 'siswa' => 'Siswa', 'umum' => 'Umum / Institusi'] as $value => $label): ?>
                                        <option value="<?= e($value) ?>" <?= (string) ($form['jenis_pemohon'] ?? 'mahasiswa') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label>NIM / NIS / NIK *
                                <input name="no_identitas" maxlength="30" required value="<?= e((string) ($form['no_identitas'] ?? '')) ?>">
                            </label>
                            <label class="pkl-form-wide">Nama perguruan tinggi / instansi *
                                <input name="institusi" maxlength="150" autocomplete="organization" required value="<?= e((string) ($form['institusi'] ?? '')) ?>">
                            </label>
                        </div>
                        <details class="pkl-form-optional" open>
                            <summary>Data pemohon lainnya (opsional)</summary>
                            <div class="pkl-form-grid">
                                <label>Nomor telepon
                                    <input type="tel" name="no_hp" maxlength="20" autocomplete="tel" value="<?= e((string) ($form['no_hp'] ?? '')) ?>">
                                </label>
                                <label>Fakultas
                                    <input name="fakultas" maxlength="100" value="<?= e((string) ($form['fakultas'] ?? '')) ?>">
                                </label>
                                <label>Program studi
                                    <input name="program_studi" maxlength="100" value="<?= e((string) ($form['program_studi'] ?? '')) ?>">
                                </label>
                                <label>Semester
                                    <input type="number" name="semester" min="1" max="16" value="<?= e((string) ($form['semester'] ?? '')) ?>">
                                </label>
                                <label class="pkl-form-wide">Alamat
                                    <textarea name="alamat" rows="2" maxlength="5000"><?= e((string) ($form['alamat'] ?? '')) ?></textarea>
                                </label>
                            </div>
                        </details>
                    <?php endif; ?>
                </fieldset>

                <fieldset class="pkl-form-group">
                    <legend>2. Rencana kegiatan</legend>
                    <div class="pkl-form-grid">
                        <label class="pkl-form-wide"><?= $serviceType === 'narasumber' ? 'Nama kegiatan' : 'Judul penelitian' ?> *
                            <input name="judul" maxlength="<?= $serviceType === 'narasumber' ? '200' : '255' ?>" required value="<?= e((string) ($form['judul'] ?? '')) ?>">
                        </label>
                        <?php if ($serviceType !== 'narasumber'): ?>
                            <?php if ($serviceType === 'riset'): ?>
                                <label>Bidang penelitian
                                    <input name="bidang_penelitian" maxlength="150" value="<?= e((string) ($form['bidang_penelitian'] ?? '')) ?>">
                                </label>
                            <?php endif; ?>
                            <label>Jenjang pendidikan *
                                <select name="jenjang" required>
                                    <?php foreach (['d3' => 'D3', 'd4' => 'D4', 's1' => 'S1', 's2' => 'S2', 's3' => 'S3'] + ($serviceType === 'riset' ? ['lainnya' => 'Lainnya'] : []) as $value => $label): ?>
                                        <option value="<?= e($value) ?>" <?= (string) ($form['jenjang'] ?? 's1') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label>Metode penelitian
                                <input name="metode_penelitian" maxlength="150" value="<?= e((string) ($form['metode_penelitian'] ?? '')) ?>">
                            </label>
                            <?php if ($serviceType === 'skripsi'): ?>
                                <label>Dosen pembimbing
                                    <input name="dosen_pembimbing" maxlength="150" value="<?= e((string) ($form['dosen_pembimbing'] ?? '')) ?>">
                                </label>
                            <?php endif; ?>
                            <label class="pkl-form-wide">Rumusan masalah / tujuan penelitian
                                <textarea name="rumusan_masalah" rows="3" maxlength="5000"><?= e((string) ($form['rumusan_masalah'] ?? '')) ?></textarea>
                            </label>
                        <?php else: ?>
                            <label>Tema kegiatan *
                                <input name="tema" maxlength="200" required value="<?= e((string) ($form['tema'] ?? '')) ?>">
                            </label>
                            <label>Lokasi kegiatan *
                                <input name="lokasi" maxlength="200" required value="<?= e((string) ($form['lokasi'] ?? '')) ?>">
                            </label>
                            <label>Waktu mulai *
                                <input type="time" name="waktu_mulai" required value="<?= e((string) ($form['waktu_mulai'] ?? '')) ?>">
                            </label>
                            <label>Waktu selesai *
                                <input type="time" name="waktu_selesai" required value="<?= e((string) ($form['waktu_selesai'] ?? '')) ?>">
                            </label>
                            <label>Perkiraan jumlah peserta *
                                <input type="number" name="jumlah_peserta" min="1" max="65535" required value="<?= e((string) ($form['jumlah_peserta'] ?? '')) ?>">
                            </label>
                        <?php endif; ?>
                        <label>Tanggal mulai *
                            <input type="date" name="tgl_mulai" min="<?= e(date('Y-m-d')) ?>" required value="<?= e((string) ($form['tgl_mulai'] ?? '')) ?>">
                        </label>
                        <label>Tanggal selesai *
                            <input type="date" name="tgl_selesai" min="<?= e(date('Y-m-d')) ?>" required value="<?= e((string) ($form['tgl_selesai'] ?? '')) ?>">
                        </label>
                        <?php if ($serviceType !== 'narasumber'): ?>
                            <label class="pkl-form-wide">Keterangan tambahan
                                <textarea name="keterangan" rows="3" maxlength="5000"><?= e((string) ($form['keterangan'] ?? '')) ?></textarea>
                            </label>
                        <?php endif; ?>
                    </div>
                </fieldset>

                <fieldset class="pkl-form-group">
                    <legend>3. Dokumen pendukung</legend>
                    <div class="pkl-form-grid">
                        <label>Surat permohonan resmi *
                            <input type="file" name="surat_pengantar" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required>
                            <small>PDF, JPG, atau PNG. Maksimal 5 MB.</small>
                        </label>
                        <label>Proposal / ringkasan rencana <?= $serviceType === 'narasumber' ? '(opsional)' : '*' ?>
                            <input type="file" name="proposal" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" <?= $serviceType === 'narasumber' ? '' : 'required' ?>>
                            <small>PDF, JPG, atau PNG. Maksimal 5 MB.</small>
                        </label>
                    </div>
                </fieldset>

                <div class="pkl-form-submit">
                    <p>Pengajuan akan ditinjau sebelum jadwal atau narasumber dikonfirmasi.</p>
                    <button class="button" type="submit">Kirim Permohonan</button>
                </div>
            </form>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <?php if ($activePage === 'status'): ?>
    <section class="pkl-section" id="status-pengajuan">
        <div class="pkl-section-heading">
            <div><p class="eyebrow">Pantau permohonan</p><h2>Pengajuan Saya</h2></div>
        </div>
        <?php if ($isPemohon): ?>
            <div class="pkl-table-wrap">
                <table class="pkl-table">
                    <thead><tr><th>Nomor</th><th>Judul kegiatan</th><th>Periode</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($pengajuan as $item): ?>
                        <tr>
                            <td><?= e($item['nomor_pengajuan']) ?></td>
                            <td><?= e($item['judul']) ?></td>
                            <td><?= e(tgl($item['tgl_mulai'])) ?> – <?= e(tgl($item['tgl_selesai'])) ?></td>
                            <td><?= badge($item['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$pengajuan): ?><tr><td colspan="4" class="pkl-empty">Belum ada pengajuan untuk layanan ini.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="pkl-callout service-status-callout">
                <div><strong>Sudah mengirim permohonan?</strong><p>Gunakan nomor pengajuan dan kode akses untuk melihat status terbaru.</p></div>
                <a class="button" href="index.php?page=cek-pengajuan&amp;service=<?= e($serviceType) ?>">Cek Status Pengajuan</a>
            </div>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <?php if ($activePage === 'info'): ?>
    <section class="pkl-section" id="faq">
        <article class="pkl-panel service-faq">
            <p class="eyebrow">Pertanyaan umum</p>
            <h2>FAQ <?= e($title) ?></h2>
            <?php foreach ($faqs as $faq): ?>
                <details>
                    <summary><?= e($faq['question']) ?></summary>
                    <p><?= e($faq['answer']) ?></p>
                </details>
            <?php endforeach; ?>
        </article>
    </section>
    <?php endif; ?>

    <?php if ($hasil): ?>
        <dialog class="pkl-access-dialog" id="service-access-dialog" aria-labelledby="service-access-title">
            <div class="pkl-access-card">
                <p class="eyebrow">Permohonan berhasil dikirim</p>
                <h2 id="service-access-title">Simpan nomor dan kode akses</h2>
                <p>Catat informasi ini sekarang. Kode akses hanya ditampilkan satu kali.</p>
                <div class="pkl-access-item">
                    <span>Nomor pengajuan</span>
                    <strong class="pkl-access-number"><?= e($hasil['nomor_pengajuan']) ?></strong>
                </div>
                <div class="pkl-access-item">
                    <span>Kode akses</span>
                    <strong class="pkl-access-code"><?= e($hasil['kode_akses']) ?></strong>
                </div>
                <p>Gunakan keduanya untuk mengecek status dan membuat akun setelah pengajuan disetujui.</p>
                <a class="button" href="index.php?page=cek-pengajuan&amp;service=<?= e($serviceType) ?>">Cek Status</a>
                <form method="dialog"><button class="button button-outline" type="submit">Tutup</button></form>
            </div>
        </dialog>
        <script>
            const serviceAccessDialog = document.getElementById('service-access-dialog');
            if (serviceAccessDialog && typeof serviceAccessDialog.showModal === 'function') {
                serviceAccessDialog.showModal();
            }
        </script>
    <?php endif; ?>
</div>
