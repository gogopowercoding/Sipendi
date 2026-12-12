<section class="narrow">
    <div class="page-heading">
        <p class="eyebrow">Layanan pemohon</p>
        <h1>Cek Status Pengajuan</h1>
        <p>Masukkan nomor pengajuan dan kode akses yang diberikan saat permohonan dikirim.</p>
    </div>

    <?php if ($error): ?>
        <div class="notice error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form class="card form" method="post" action="index.php?page=cek-pengajuan<?= $service !== '' ? '&amp;service=' . e($service) : '' ?>">
        <?= csrf_field() ?>
        <?php if ($service !== ''): ?><input type="hidden" name="service" value="<?= e($service) ?>"><?php endif; ?>
        <label for="nomor_pengajuan">Nomor pengajuan</label>
        <input id="nomor_pengajuan" name="nomor_pengajuan" maxlength="30" autocomplete="off" required value="<?= e((string) ($form['nomor_pengajuan'] ?? '')) ?>">
        <label for="kode_akses">Kode akses (12 karakter)</label>
        <input id="kode_akses" name="kode_akses" type="password" minlength="12" maxlength="14" placeholder="ABCD-EFGH-JKLM" autocapitalize="characters" autocomplete="off" spellcheck="false" required>
        <button class="button" type="submit">Cek Status</button>
    </form>

    <?php if ($pengajuan): ?>
        <?php $dapatBuatAkun = in_array($pengajuan['status'], ['disetujui', 'ditempatkan', 'berjalan', 'selesai'], true); ?>
        <section class="card status-result">
            <p class="eyebrow">Hasil pencarian</p>
            <h2><?= e($pengajuan['nomor_pengajuan']) ?></h2>
            <p><strong><?= e($pengajuan['judul']) ?></strong></p>
            <p>Periode: <?= e(tgl($pengajuan['tgl_mulai'])) ?> – <?= e(tgl($pengajuan['tgl_selesai'])) ?></p>
            <p>Status: <?= badge($pengajuan['status']) ?></p>
            <?php if (!empty($pengajuan['butuh_pendampingan_hakim'])): ?>
                <p><strong>Hakim pendamping:</strong>
                    <?php if ($pengajuan['hakim_pendamping']): ?>
                        <?= e($pengajuan['hakim_pendamping']) ?> · <?= e($pengajuan['status_pendamping'] === 'dikonfirmasi' ? 'Dikonfirmasi' : 'Menunggu konfirmasi') ?>
                    <?php else: ?>
                        Menunggu penunjukan setelah penempatan.
                    <?php endif; ?>
                </p>
            <?php endif; ?>
            <?php if ($pengajuan['status'] === 'ditolak'): ?>
                <p><strong>Alasan penolakan:</strong>
                    <?= $pengajuan['catatan_keputusan'] !== null && trim($pengajuan['catatan_keputusan']) !== ''
                        ? nl2br(e($pengajuan['catatan_keputusan']))
                        : 'Alasan penolakan belum dicatat. Silakan hubungi Bagian Hukum.' ?></p>
            <?php endif; ?>
            <?php if ($dapatBuatAkun): ?>
                <p>Pengajuan telah disetujui. Anda dapat membuat akun pemohon untuk masuk ke SIPENDI.</p>
                <form method="post" action="index.php?page=buat-akun-pemohon">
                    <?= csrf_field() ?>
                    <input type="hidden" name="nomor_pengajuan" value="<?= e($pengajuan['nomor_pengajuan']) ?>">
                    <input type="hidden" name="kode_akses" value="<?= e((string) ($form['kode_akses'] ?? '')) ?>">
                    <button class="button" type="submit">Buat Akun Pemohon</button>
                </form>
            <?php elseif ($pengajuan['status'] === 'ditolak'): ?>
                <p>Pengajuan ini tidak dapat digunakan untuk membuat akun.</p>
            <?php elseif ($pengajuan['status'] === 'dibatalkan'): ?>
                <p>Pengajuan ini tidak dapat digunakan untuk membuat akun.</p>
            <?php else: ?>
                <p>Akun dapat dibuat setelah Bagian Hukum menyetujui permohonan.</p>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</section>
