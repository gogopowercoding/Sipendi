<?php
declare(strict_types=1);

final class SuratBalasanService
{
    /** Must be called inside the Secretariat placement transaction. */
    public static function terbitkan(int $pengajuanId, int $sekretariatId): array
    {
        if (!class_exists(\Dompdf\Dompdf::class)) {
            throw new RuntimeException('Pustaka PDF belum tersedia. Jalankan composer install.');
        }

        $pengajuan = Database::one(
            "SELECT pj.id, pj.nomor_pengajuan, pj.jenis, pj.pemohon_id, pj.instansi_asal,
                    pj.judul, pj.tgl_mulai, pj.tgl_selesai,
                    COALESCE(u.nama, t.nama, pj.instansi_asal) AS nama_pemohon
             FROM pengajuan pj
             LEFT JOIN users u ON u.id = pj.pemohon_id
             LEFT JOIN pengajuan_pemohon_tamu t ON t.pengajuan_id = pj.id
             WHERE pj.id = ? AND pj.jenis = 'pkl_magang' AND pj.status = 'ditempatkan'",
            [$pengajuanId]
        );
        if (!$pengajuan) {
            throw new DomainException('Surat balasan hanya dapat diterbitkan setelah penempatan PKL/Magang ditetapkan.');
        }

        $peserta = Database::all(
            'SELECT pp.nama, pp.no_identitas, pp.program_studi, un.nama AS unit_penempatan
             FROM pengajuan_peserta pp
             LEFT JOIN unit_penempatan un ON un.id = pp.unit_id
             WHERE pp.pengajuan_id = ? ORDER BY pp.id',
            [$pengajuanId]
        );
        $suratLama = Database::one(
            'SELECT nomor_surat FROM surat_balasan WHERE pengajuan_id = ?',
            [$pengajuanId]
        );
        $dokumenLama = Database::one(
            "SELECT id, path FROM pengajuan_dokumen
             WHERE pengajuan_id = ? AND jenis = 'surat_balasan'
             ORDER BY created_at DESC, id DESC LIMIT 1",
            [$pengajuanId]
        );

        $tahun = date('Y');
        $nomorSurat = 'SIPENDI/PKL/' . $tahun . '/' . str_pad((string) $pengajuanId, 6, '0', STR_PAD_LEFT);
        $namaFile = 'Surat Balasan ' . $pengajuan['nomor_pengajuan'] . '.pdf';
        $namaPath = bin2hex(random_bytes(16)) . '.pdf';
        $path = UPLOAD_PATH . DIRECTORY_SEPARATOR . $namaPath;
        $previousPath = null;
        $folder = realpath(UPLOAD_PATH);
        $oldPath = $dokumenLama
            ? realpath(UPLOAD_PATH . DIRECTORY_SEPARATOR . basename((string) $dokumenLama['path']))
            : false;
        if ($folder !== false && $oldPath !== false && dirname($oldPath) === $folder) {
            $previousPath = $oldPath;
        }

        if (!is_dir(UPLOAD_PATH) || !is_writable(UPLOAD_PATH)) {
            throw new RuntimeException('Folder penyimpanan dokumen tidak tersedia atau tidak dapat ditulis.');
        }

        try {
            $pdf = self::buatPdf($pengajuan, $peserta, $nomorSurat);
            if ($pdf === '') {
                throw new RuntimeException('PDF surat balasan kosong dan tidak dapat disimpan.');
            }
            $written = file_put_contents($path, $pdf, LOCK_EX);
            if ($written === false || $written !== strlen($pdf)) {
                throw new RuntimeException('PDF surat balasan gagal disimpan.');
            }

            if ($dokumenLama) {
                $dokumenId = (int) $dokumenLama['id'];
                Database::run(
                    "UPDATE pengajuan_dokumen
                     SET nama_asli = ?, path = ?, mime = 'application/pdf', ukuran_byte = ?,
                         diunggah_oleh = ?, created_at = CURRENT_TIMESTAMP
                     WHERE id = ?",
                    [$namaFile, $namaPath, strlen($pdf), $sekretariatId, $dokumenId]
                );
            } else {
                $dokumenId = Database::insert(
                    "INSERT INTO pengajuan_dokumen
                        (pengajuan_id, jenis, nama_asli, path, mime, ukuran_byte, diunggah_oleh)
                     VALUES (?, 'surat_balasan', ?, ?, 'application/pdf', ?, ?)",
                    [$pengajuanId, $namaFile, $namaPath, strlen($pdf), $sekretariatId]
                );
            }

            if ($suratLama) {
                Database::run(
                    'UPDATE surat_balasan SET nomor_surat = ?, created_at = CURRENT_TIMESTAMP WHERE pengajuan_id = ?',
                    [$nomorSurat, $pengajuanId]
                );
            } else {
                Database::run(
                    'INSERT INTO surat_balasan (pengajuan_id, nomor_surat) VALUES (?,?)',
                    [$pengajuanId, $nomorSurat]
                );
            }
        } catch (Throwable $e) {
            if (is_file($path) && !unlink($path)) {
                error_log('Gagal menghapus PDF surat balasan yang tidak tersimpan: ' . $path);
            }
            throw $e;
        }

        return [
            'document_id' => $dokumenId,
            'absolute_path' => $path,
            'previous_path' => $previousPath,
            'nomor_surat' => $nomorSurat,
        ];
    }

    private static function buatPdf(array $pengajuan, array $peserta, string $nomorSurat): string
    {
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->loadHtml(self::htmlSurat($pengajuan, $peserta, $nomorSurat), 'UTF-8');
        $dompdf->render();

        return $dompdf->output();
    }

    private static function htmlSurat(array $pengajuan, array $peserta, string $nomorSurat): string
    {
        $logo = self::assetDataUri('SURAT_BALASAN_LOGO_PATH');
        $tandaTangan = self::assetDataUri('SURAT_BALASAN_TTD_PATH');
        $stempel = self::assetDataUri('SURAT_BALASAN_STEMPEL_PATH');
        $namaPejabat = trim(env('SURAT_BALASAN_PEJABAT', 'Pejabat yang berwenang'));
        $jabatan = trim(env('SURAT_BALASAN_JABATAN', 'Jabatan pejabat'));
        if ($namaPejabat === '') {
            $namaPejabat = 'Pejabat yang berwenang';
        }
        if ($jabatan === '') {
            $jabatan = 'Jabatan pejabat';
        }

        $logoHtml = $logo !== null ? '<img class="logo" src="' . $logo . '" alt="">' : '';
        $signatureHtml = $tandaTangan !== null
            ? '<img class="signature" src="' . $tandaTangan . '" alt="">'
            : '<div class="asset-placeholder">Tanda tangan pejabat</div>';
        $stampHtml = $stempel !== null
            ? '<img class="stamp" src="' . $stempel . '" alt="">'
            : '<div class="stamp-placeholder">Stempel resmi</div>';

        $rows = '';
        foreach ($peserta as $index => $orang) {
            $rows .= '<tr><td>' . ($index + 1) . '</td><td>' . self::escape($orang['nama']) . '</td><td>'
                . self::escape($orang['no_identitas']) . '</td><td>' . self::escape($orang['program_studi'] ?? '-')
                . '</td><td>' . self::escape($orang['unit_penempatan'] ?? '-') . '</td></tr>';
        }
        if ($rows === '') {
            $rows = '<tr><td>1</td><td>' . self::escape($pengajuan['nama_pemohon'])
                . '</td><td>-</td><td>-</td><td>-</td></tr>';
        }

        return '<!doctype html><html lang="id"><head><meta charset="UTF-8"><style>
            @page { margin: 22mm 24mm 20mm; }
            body { color: #111; font-family: "DejaVu Sans", sans-serif; font-size: 10.5pt; line-height: 1.45; }
            .letterhead { display: table; width: 100%; border-bottom: 3px double #111; padding-bottom: 9px; margin-bottom: 18px; }
            .logo-cell { display: table-cell; width: 72px; vertical-align: middle; }
            .logo { max-width: 62px; max-height: 62px; }
            .institution { display: table-cell; text-align: center; vertical-align: middle; }
            .institution strong { display: block; font-size: 12pt; }
            .institution span { display: block; font-size: 9pt; }
            h1 { font-size: 12pt; text-align: center; text-decoration: underline; margin: 18px 0 2px; }
            .number { text-align: center; margin-bottom: 18px; }
            .metadata { margin: 10px 0 18px; }
            .metadata td { vertical-align: top; padding: 1px 5px 1px 0; }
            .recipient { margin: 16px 0; }
            p { margin: 9px 0; text-align: justify; }
            table.participants { border-collapse: collapse; width: 100%; margin: 12px 0; font-size: 9pt; }
            .participants th, .participants td { border: 1px solid #222; padding: 5px; }
            .participants th { text-align: center; }
            .signature-block { width: 47%; margin: 24px 0 0 auto; page-break-inside: avoid; }
            .signature-space { height: 83px; position: relative; }
            .stamp { position: absolute; left: 6px; top: 3px; max-width: 78px; max-height: 78px; }
            .stamp-placeholder { position: absolute; left: 5px; top: 17px; width: 70px; height: 42px; border: 1px dashed #777; color: #666; text-align: center; font-size: 7pt; padding-top: 12px; }
            .signature { position: absolute; left: 72px; top: 10px; max-width: 130px; max-height: 62px; }
            .asset-placeholder { position: absolute; left: 78px; top: 25px; color: #666; font-size: 8pt; }
            .signatory { font-weight: bold; text-decoration: underline; }
            .automatic { margin-top: 24px; color: #555; font-size: 8pt; }
        </style></head><body>
            <div class="letterhead"><div class="logo-cell">' . $logoHtml . '</div><div class="institution">
                <span>MAHKAMAH AGUNG REPUBLIK INDONESIA</span>
                <span>DIREKTORAT JENDERAL BADAN PERADILAN UMUM</span>
                <strong>PENGADILAN NEGERI YOGYAKARTA</strong>
                <span>SIPENDI - Sistem Informasi Pelayanan dan Pengajuan</span>
            </div></div>
            <h1>SURAT BALASAN</h1>
            <div class="number">Nomor: ' . self::escape($nomorSurat) . '</div>
            <table class="metadata">
                <tr><td>Perihal</td><td>:</td><td>Persetujuan dan Penempatan PKL / Magang</td></tr>
                <tr><td>Lampiran</td><td>:</td><td>Daftar peserta</td></tr>
            </table>
            <div class="recipient">Kepada Yth.<br><strong>Pimpinan ' . self::escape($pengajuan['instansi_asal'])
                . '</strong><br>di tempat</div>
            <p>Dengan hormat,</p>
            <p>Menindaklanjuti permohonan PKL/Magang dengan nomor pengajuan <strong>'
                . self::escape($pengajuan['nomor_pengajuan']) . '</strong>, dengan ini kami menyampaikan bahwa permohonan dari '
                . self::escape($pengajuan['instansi_asal']) . ' atas nama <strong>' . self::escape($pengajuan['nama_pemohon'])
                . '</strong> untuk kegiatan <strong>' . self::escape($pengajuan['judul']) . '</strong> telah disetujui dan ditempatkan.</p>
            <p>Kegiatan direncanakan pada tanggal ' . self::escape(self::tanggalIndonesia($pengajuan['tgl_mulai']))
                . ' sampai dengan ' . self::escape(self::tanggalIndonesia($pengajuan['tgl_selesai']))
                . '. Daftar peserta yang tercatat dalam pengajuan adalah sebagai berikut:</p>
            <table class="participants"><thead><tr><th>No.</th><th>Nama</th><th>NIM / NIS</th><th>Program Studi</th><th>Unit Penempatan</th></tr></thead>
            <tbody>' . $rows . '</tbody></table>
            <p>Ketentuan teknis dan koordinasi pelaksanaan kegiatan dapat ditindaklanjuti melalui Kesekretariatan Pengadilan Negeri Yogyakarta.</p>
            <p>Demikian surat balasan ini disampaikan. Atas perhatian dan kerja sama Saudara, kami ucapkan terima kasih.</p>
            <div class="signature-block">
                <div>Yogyakarta, ' . self::escape(self::tanggalIndonesia(date('Y-m-d'))) . '</div>
                <div>' . self::escape($jabatan) . ',</div>
                <div class="signature-space">' . $stampHtml . $signatureHtml . '</div>
                <div class="signatory">' . self::escape($namaPejabat) . '</div>
            </div>
            <div class="automatic">Surat dibuat otomatis melalui SIPENDI. Nomor pengajuan: '
                . self::escape($pengajuan['nomor_pengajuan']) . '.</div>
        </body></html>';
    }

    private static function assetDataUri(string $environmentKey): ?string
    {
        $relativePath = trim(env($environmentKey));
        if ($relativePath === '') {
            return null;
        }

        $assetDirectory = realpath(BASE_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'official-assets');
        $relativePath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath);
        $path = realpath(BASE_PATH . DIRECTORY_SEPARATOR . $relativePath);
        if (
            !$assetDirectory
            || !$path
            || !str_starts_with($path, $assetDirectory . DIRECTORY_SEPARATOR)
            || !is_file($path)
            || !is_readable($path)
        ) {
            throw new RuntimeException('Aset surat resmi yang dikonfigurasi tidak tersedia di storage/official-assets.');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
        if (!in_array($mime, ['image/png', 'image/jpeg'], true) || filesize($path) > 3 * 1024 * 1024) {
            throw new RuntimeException('Aset surat resmi harus berupa PNG/JPG dengan ukuran maksimal 3 MB.');
        }
        $contents = file_get_contents($path);
        if ($contents === false) {
            throw new RuntimeException('Aset surat resmi gagal dibaca.');
        }

        return 'data:' . $mime . ';base64,' . base64_encode($contents);
    }

    private static function tanggalIndonesia(string $date): string
    {
        $tanggal = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if (!$tanggal || $tanggal->format('Y-m-d') !== $date) {
            throw new RuntimeException('Tanggal surat balasan tidak valid.');
        }
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        return $tanggal->format('j') . ' ' . $bulan[(int) $tanggal->format('n')] . ' ' . $tanggal->format('Y');
    }

    private static function escape(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
