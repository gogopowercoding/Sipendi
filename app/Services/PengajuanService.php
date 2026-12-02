<?php
declare(strict_types=1);

/**
 * Inti alur SIPENDI:
 *   pemohon ajukan -> hukum verifikasi -> kepegawaian (role kesekretariatan) tempatkan -> hakim diberi info.
 * Semua perubahan status lewat ubahStatus() sehingga selalu tercatat di riwayat_status
 * dan hanya transisi yang sah yang diizinkan.
 */
final class PengajuanService
{
    private const TRANSISI = [
        'draft'               => ['menunggu_verifikasi', 'dibatalkan'],
        'menunggu_verifikasi' => ['dalam_proses', 'disetujui', 'ditolak', 'dibatalkan'],
        'dalam_proses'        => ['menunggu_verifikasi', 'disetujui', 'ditolak', 'dibatalkan'],
        'disetujui'           => ['ditempatkan', 'dibatalkan'],
        'ditempatkan'         => ['berjalan', 'selesai', 'dibatalkan'],
        'berjalan'            => ['selesai', 'dibatalkan'],
    ];

    private const PREFIX = ['pkl_magang' => 'PKL', 'skripsi_ta' => 'SKR', 'narasumber' => 'NSR'];

    // ------------------------------------------------------------------
    // TAHAP 0 - PEMOHON MENGAJUKAN
    // ------------------------------------------------------------------

    /**
     * @param array $data   kolom umum: instansi_asal, judul, tgl_mulai, tgl_selesai, jumlah_peserta, keterangan
     * @param array $detail kolom tabel anak sesuai jenis (pengajuan_pkl / _skripsi / _narasumber)
     * @param array $peserta daftar anggota rombongan [['nama'=>..,'no_identitas'=>..], ...]
     */
    public static function ajukan(int $pemohonId, string $jenis, array $data, array $detail = [], array $peserta = [], array $dokumen = []): int
    {
        if (!isset(self::PREFIX[$jenis])) throw new InvalidArgumentException('Jenis tidak dikenal.');
        if ($data['tgl_selesai'] < $data['tgl_mulai']) throw new DomainException('Tanggal selesai harus setelah tanggal mulai.');

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        $filePaths = [];
        try {
            if ($jenis === 'pkl_magang') {
                Database::one('SELECT id FROM users WHERE id = ? FOR UPDATE', [$pemohonId]);
                $aktif = Database::one(
                    "SELECT id FROM pengajuan
                     WHERE pemohon_id = ? AND jenis = 'pkl_magang'
                       AND status NOT IN ('ditolak', 'dibatalkan')
                     LIMIT 1",
                    [$pemohonId]
                );
                if ($aktif) {
                    throw new DomainException('Anda masih memiliki permohonan PKL/Magang yang sedang diproses atau sudah disetujui.');
                }
            }

            $id = Database::insert(
                'INSERT INTO pengajuan (nomor_pengajuan, pemohon_id, jenis, instansi_asal, judul, tgl_mulai, tgl_selesai,
                                        jumlah_peserta, keterangan, status, diajukan_at)
                 VALUES (?,?,?,?,?,?,?,?,?,?,NOW())',
                [self::nomorBaru($jenis), $pemohonId, $jenis, $data['instansi_asal'], $data['judul'],
                 $data['tgl_mulai'], $data['tgl_selesai'], max(1, (int) ($data['jumlah_peserta'] ?? 1)),
                 $data['keterangan'] ?? null, 'menunggu_verifikasi']
            );

            self::simpanDetail($id, $jenis, $detail);
            foreach ($peserta as $p) {
                Database::run('INSERT INTO pengajuan_peserta (pengajuan_id, nama, no_identitas, program_studi, no_hp) VALUES (?,?,?,?,?)',
                    [$id, $p['nama'], $p['no_identitas'], $p['program_studi'] ?? null, $p['no_hp'] ?? null]);
            }
            foreach ($dokumen as $dok) {
                $stored = self::simpanDokumenKePenyimpanan($id, $dok['jenis'], $dok['file'], $pemohonId);
                $filePaths[] = $stored['path'];
            }

            self::catatRiwayat($id, null, 'menunggu_verifikasi', $pemohonId, 'Pengajuan dikirim');
            self::notifRole('hukum', $id, 'Pengajuan baru', self::JENIS($jenis) . ' menunggu verifikasi.');
            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            $pdo->rollBack();
            foreach ($filePaths as $path) {
                if (is_file($path) && !unlink($path)) {
                    error_log('Gagal menghapus dokumen pengajuan yang transaksinya dibatalkan: ' . $path);
                }
            }
            throw $e;
        }
    }

    /** Simpan file (PDF/gambar, maks 5 MB) ke storage/uploads dan catat metadatanya. */
    public static function simpanDokumen(int $pengajuanId, string $jenis, array $file, int $userId): int
    {
        return self::simpanDokumenKePenyimpanan($pengajuanId, $jenis, $file, $userId)['id'];
    }

    private static function simpanDokumenKePenyimpanan(int $pengajuanId, string $jenis, array $file, int $userId): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new DomainException('Upload file gagal.');
        if (($file['size'] ?? 0) > 5 * 1024 * 1024) throw new DomainException('Ukuran file maksimal 5 MB.');
        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            throw new DomainException('File yang diunggah tidak valid.');
        }

        $mime = mime_content_type($file['tmp_name']);
        $ext  = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'][$mime] ?? null;
        if (!$ext) throw new DomainException('Format file harus PDF, JPG, atau PNG.');

        if (!is_dir(UPLOAD_PATH) && !mkdir(UPLOAD_PATH, 0750, true) && !is_dir(UPLOAD_PATH)) {
            throw new RuntimeException('Folder penyimpanan dokumen tidak dapat dibuat.');
        }
        $nama = bin2hex(random_bytes(16)) . '.' . $ext;
        $path = UPLOAD_PATH . DIRECTORY_SEPARATOR . $nama;
        if (!move_uploaded_file($file['tmp_name'], $path)) throw new RuntimeException('Gagal menyimpan file.');

        try {
            $id = Database::insert(
                'INSERT INTO pengajuan_dokumen (pengajuan_id, jenis, nama_asli, path, mime, ukuran_byte, diunggah_oleh) VALUES (?,?,?,?,?,?,?)',
                [$pengajuanId, $jenis, mb_substr($file['name'], 0, 255), $nama, $mime, (int) $file['size'], $userId]
            );
        } catch (Throwable $e) {
            if (is_file($path) && !unlink($path)) {
                error_log('Gagal menghapus dokumen yang metadata-nya tidak tersimpan: ' . $path);
            }
            throw $e;
        }

        return ['id' => $id, 'path' => $path];
    }

    // ------------------------------------------------------------------
    // TAHAP 1 - HUKUM
    // ------------------------------------------------------------------

    public static function verifikasiHukum(int $id, int $verifikatorId, string $keputusan, ?string $catatan): void
    {
        if (!in_array($keputusan, ['setuju', 'proses', 'tolak'], true)) throw new InvalidArgumentException('Keputusan tidak valid.');
        if ($keputusan !== 'setuju' && trim((string) $catatan) === '') throw new DomainException('Catatan wajib diisi untuk keputusan proses/tolak.');

        $statusBaru = ['setuju' => 'disetujui', 'proses' => 'dalam_proses', 'tolak' => 'ditolak'][$keputusan];

        self::transaksi(function () use ($id, $verifikatorId, $keputusan, $catatan, $statusBaru) {
            $pj = self::kunci($id);
            self::ubahStatus($id, $pj['status'], $statusBaru, $verifikatorId, $catatan);
            Database::run('INSERT INTO verifikasi_hukum (pengajuan_id, verifikator_id, keputusan, catatan) VALUES (?,?,?,?)',
                [$id, $verifikatorId, $keputusan, $catatan]);

            self::notif((int) $pj['pemohon_id'], $id, 'Hasil verifikasi: ' . STATUS_LABEL[$statusBaru], $catatan);
            if ($statusBaru === 'disetujui') {
                $aksi = $pj['jenis'] === 'pkl_magang' ? 'menunggu penempatan' : 'menunggu penunjukan hakim';
                self::notifRole('kesekretariatan', $id, 'Pengajuan disetujui Hukum', self::JENIS($pj['jenis']) . ' ' . $aksi . '.');
            }
        });
    }

    // ------------------------------------------------------------------
    // TAHAP 2 - KEPEGAWAIAN (PKL/Magang): penempatan unit
    // ------------------------------------------------------------------

    /** @param array<int,int|string> $pesertaUnit [peserta_id => unit_id] */
    public static function tempatkan(int $id, int $petugasId, array $pesertaUnit, ?string $catatan = null): void
    {
        self::transaksi(function () use ($id, $petugasId, $pesertaUnit, $catatan) {
            $pj = self::kunci($id);
            if ($pj['jenis'] !== 'pkl_magang') throw new DomainException('Penempatan unit hanya untuk PKL/Magang.');
            if ($pj['status'] !== 'disetujui') throw new DomainException('Pengajuan belum disetujui Bagian Hukum.');

            $peserta = Database::all(
                'SELECT id FROM pengajuan_peserta WHERE pengajuan_id = ? ORDER BY id FOR UPDATE',
                [$id]
            );
            if (count($peserta) !== (int) $pj['jumlah_peserta'] || count($pesertaUnit) !== count($peserta)) {
                throw new DomainException('Pilih unit penempatan untuk setiap peserta.');
            }

            $pesertaIds = array_map(static fn (array $row): int => (int) $row['id'], $peserta);
            $alokasi = [];
            $penempatanPerPeserta = [];
            foreach ($pesertaUnit as $pesertaId => $unitId) {
                if (!ctype_digit((string) $pesertaId) || !in_array((int) $pesertaId, $pesertaIds, true)) {
                    throw new DomainException('Data peserta pada penempatan tidak valid.');
                }
                if (!is_scalar($unitId) || !ctype_digit((string) $unitId) || (int) $unitId < 1) {
                    throw new DomainException('Pilih unit penempatan untuk setiap peserta.');
                }
                $pesertaId = (int) $pesertaId;
                $unitId = (int) $unitId;
                $penempatanPerPeserta[$pesertaId] = $unitId;
                $alokasi[$unitId] = ($alokasi[$unitId] ?? 0) + 1;
            }
            if (count($penempatanPerPeserta) !== count($pesertaIds)) {
                throw new DomainException('Pilih unit penempatan untuk setiap peserta.');
            }
            ksort($alokasi, SORT_NUMERIC);

            self::kunciKuota($alokasi, $pj['tgl_mulai'], $pj['tgl_selesai']);
            foreach ($alokasi as $unitId => $jumlah) {
                $unit = Database::one('SELECT id FROM unit_penempatan WHERE id = ? AND aktif = 1', [$unitId]);
                if (!$unit) throw new DomainException('Unit penempatan tidak valid atau sudah nonaktif.');
                self::pastikanKuota((int) $unitId, $jumlah, $pj['tgl_mulai'], $pj['tgl_selesai']);
                Database::run(
                    'INSERT INTO penempatan (pengajuan_id, unit_id, jumlah_peserta, tgl_mulai, tgl_selesai, ditetapkan_oleh, catatan)
                     VALUES (?,?,?,?,?,?,?)',
                    [$id, $unitId, $jumlah, $pj['tgl_mulai'], $pj['tgl_selesai'], $petugasId, $catatan]
                );
            }
            foreach ($penempatanPerPeserta as $pesertaId => $unitId) {
                Database::run(
                    'UPDATE pengajuan_peserta SET unit_id = ? WHERE id = ? AND pengajuan_id = ?',
                    [$unitId, $pesertaId, $id]
                );
            }

            self::ubahStatus($id, 'disetujui', 'ditempatkan', $petugasId, 'Penempatan ditetapkan');
            self::notif((int) $pj['pemohon_id'], $id, 'Penempatan ditetapkan', 'Silakan cek unit penempatan Anda.');

            // TAHAP 3 - hakim yang bertugas di unit terkait menerima info
            $in = implode(',', array_fill(0, count($alokasi), '?'));
            $hakim = Database::all("SELECT id, user_id FROM hakim WHERE aktif = 1 AND unit_id IN ($in)", array_keys($alokasi));
            foreach ($hakim as $h) {
                Database::run(
                    "INSERT IGNORE INTO penugasan_hakim (pengajuan_id, hakim_id, peran, status, ditunjuk_oleh, catatan)
                     VALUES (?,?,'informasi','dikonfirmasi',?,?)",
                    [$id, $h['id'], $petugasId, 'Ada peserta PKL/Magang di unit Anda']
                );
                if ($h['user_id']) self::notif((int) $h['user_id'], $id, 'Peserta PKL/Magang di unit Anda',
                    $pj['instansi_asal'] . ' · ' . tgl($pj['tgl_mulai']) . ' s.d. ' . tgl($pj['tgl_selesai']));
            }
        });
    }

    // ------------------------------------------------------------------
    // Skripsi/TA & Narasumber: penunjukan hakim (oleh Hukum / Kepegawaian)
    // ------------------------------------------------------------------

    public static function tunjukHakim(int $id, int $hakimId, string $peran, int $petugasId): void
    {
        if (!in_array($peran, ['pembimbing', 'narasumber', 'pemateri', 'pendamping_pkl'], true)) throw new InvalidArgumentException('Peran tidak valid.');

        self::transaksi(function () use ($id, $hakimId, $peran, $petugasId) {
            $pj = self::kunci($id);
            if (!in_array($pj['status'], ['disetujui', 'ditempatkan'], true)) throw new DomainException('Pengajuan belum disetujui.');
            $h = Database::one('SELECT id, user_id FROM hakim WHERE id = ? AND aktif = 1', [$hakimId]);
            if (!$h) throw new DomainException('Hakim tidak ditemukan.');

            Database::run('INSERT INTO penugasan_hakim (pengajuan_id, hakim_id, peran, ditunjuk_oleh) VALUES (?,?,?,?)',
                [$id, $hakimId, $peran, $petugasId]);
            if ($pj['status'] === 'disetujui') self::ubahStatus($id, 'disetujui', 'ditempatkan', $petugasId, 'Hakim ditunjuk');

            self::notif((int) $pj['pemohon_id'], $id, 'Hakim telah ditunjuk', 'Peran: ' . $peran);
            if ($h['user_id']) self::notif((int) $h['user_id'], $id, 'Penunjukan sebagai ' . $peran, $pj['judul']);
        });
    }

    public static function konfirmasiHakim(int $penugasanId, int $hakimId, bool $terima): void
    {
        $n = Database::run(
            "UPDATE penugasan_hakim SET status = ?, dibaca_at = COALESCE(dibaca_at, NOW())
             WHERE id = ? AND hakim_id = ? AND status = 'menunggu_konfirmasi'",
            [$terima ? 'dikonfirmasi' : 'ditolak', $penugasanId, $hakimId]
        );
        if ($n === 0) throw new DomainException('Penugasan tidak ditemukan atau sudah dikonfirmasi.');
    }

    // ------------------------------------------------------------------
    // Utilitas inti
    // ------------------------------------------------------------------

    /** Ubah status dengan validasi transisi + catat riwayat. Panggil di dalam transaksi. */
    public static function ubahStatus(int $id, string $dari, string $ke, ?int $oleh, ?string $catatan = null): void
    {
        if (!in_array($ke, self::TRANSISI[$dari] ?? [], true)) throw new DomainException("Transisi $dari → $ke tidak diizinkan.");
        $n = Database::run('UPDATE pengajuan SET status = ? WHERE id = ? AND status = ?', [$ke, $id, $dari]);
        if ($n === 0) throw new DomainException('Status pengajuan sudah berubah, muat ulang halaman.');
        self::catatRiwayat($id, $dari, $ke, $oleh, $catatan);
    }

    public static function notif(int $userId, ?int $pengajuanId, string $judul, ?string $pesan = null): void
    {
        Database::run('INSERT INTO notifikasi (user_id, pengajuan_id, judul, pesan) VALUES (?,?,?,?)',
            [$userId, $pengajuanId, $judul, $pesan !== null ? mb_substr($pesan, 0, 255) : null]);
    }

    public static function notifRole(string $roleKode, ?int $pengajuanId, string $judul, ?string $pesan = null): void
    {
        $users = Database::all('SELECT u.id FROM users u JOIN roles r ON r.id = u.role_id WHERE r.kode = ? AND u.aktif = 1', [$roleKode]);
        foreach ($users as $u) self::notif((int) $u['id'], $pengajuanId, $judul, $pesan);
    }

    private static function catatRiwayat(int $id, ?string $dari, string $ke, ?int $oleh, ?string $catatan): void
    {
        Database::run('INSERT INTO riwayat_status (pengajuan_id, dari_status, ke_status, oleh_user_id, catatan) VALUES (?,?,?,?,?)',
            [$id, $dari, $ke, $oleh, $catatan !== null ? mb_substr($catatan, 0, 255) : null]);
    }

    /** Kunci baris pengajuan (SELECT ... FOR UPDATE) agar dua petugas tidak memproses bersamaan. */
    private static function kunci(int $id): array
    {
        $pj = Database::one('SELECT * FROM pengajuan WHERE id = ? FOR UPDATE', [$id]);
        if (!$pj) throw new DomainException('Pengajuan tidak ditemukan.');
        return $pj;
    }

    /** Pastikan sisa kuota unit cukup di setiap bulan yang dilalui periode PKL. */
    private static function pastikanKuota(int $unitId, int $jumlah, string $mulai, string $selesai): void
    {
        $bulan = new DateTimeImmutable(substr($mulai, 0, 7) . '-01');
        $akhir = new DateTimeImmutable(substr($selesai, 0, 7) . '-01');
        for (; $bulan <= $akhir; $bulan = $bulan->modify('+1 month')) {
            $k = Database::one('SELECT unit, sisa FROM v_kuota_unit WHERE unit_id = ? AND periode = ?', [$unitId, $bulan->format('Y-m-01')]);
            if (!$k) throw new DomainException('Kuota unit belum diatur untuk ' . $bulan->format('m/Y') . '.');
            if ((int) $k['sisa'] < $jumlah) throw new DomainException("Kuota unit {$k['unit']} tidak cukup pada " . $bulan->format('m/Y') . " (sisa {$k['sisa']}).");
        }
    }

    /** Serialize placements by unit/month before reading the aggregated quota view. */
    private static function kunciKuota(array $alokasi, string $mulai, string $selesai): void
    {
        $awal = new DateTimeImmutable(substr($mulai, 0, 7) . '-01');
        $akhir = new DateTimeImmutable(substr($selesai, 0, 7) . '-01');
        foreach (array_keys($alokasi) as $unitId) {
            for ($bulan = $awal; $bulan <= $akhir; $bulan = $bulan->modify('+1 month')) {
                $kuota = Database::one(
                    'SELECT id FROM kuota_unit WHERE unit_id = ? AND periode = ? FOR UPDATE',
                    [$unitId, $bulan->format('Y-m-01')]
                );
                if (!$kuota) {
                    throw new DomainException('Kuota unit belum diatur untuk ' . $bulan->format('m/Y') . '.');
                }
            }
        }
    }

    private static function simpanDetail(int $id, string $jenis, array $d): void
    {
        match ($jenis) {
            'pkl_magang' => Database::run('INSERT INTO pengajuan_pkl (pengajuan_id, jenjang, unit_diminta_id) VALUES (?,?,?)',
                [$id, $d['jenjang'] ?? 's1', $d['unit_diminta_id'] ?? null]),
            'skripsi_ta' => Database::run('INSERT INTO pengajuan_skripsi (pengajuan_id, bidang_id, jenjang, rumusan_masalah, metode_penelitian, dosen_pembimbing, hakim_diminta_id) VALUES (?,?,?,?,?,?,?)',
                [$id, $d['bidang_id'] ?? null, $d['jenjang'] ?? 's1', $d['rumusan_masalah'] ?? null, $d['metode_penelitian'] ?? null, $d['dosen_pembimbing'] ?? null, $d['hakim_diminta_id'] ?? null]),
            'narasumber' => Database::run('INSERT INTO pengajuan_narasumber (pengajuan_id, nama_acara, tema, waktu_mulai, waktu_selesai, lokasi, perkiraan_audiens, hakim_diminta_id) VALUES (?,?,?,?,?,?,?,?)',
                [$id, $d['nama_acara'] ?? '-', $d['tema'] ?? null, $d['waktu_mulai'] ?? null, $d['waktu_selesai'] ?? null, $d['lokasi'] ?? null, $d['perkiraan_audiens'] ?? null, $d['hakim_diminta_id'] ?? null]),
        };
    }

    /** Nomor urut per jenis per bulan, mis. PKL/2026/12/0001. Dipanggil di dalam transaksi. */
    private static function nomorBaru(string $jenis): string
    {
        $prefix = self::PREFIX[$jenis] . date('/Y/m/');
        $row = Database::one(
            'SELECT MAX(CAST(SUBSTRING_INDEX(nomor_pengajuan, "/", -1) AS UNSIGNED)) AS n FROM pengajuan WHERE nomor_pengajuan LIKE ? FOR UPDATE',
            [$prefix . '%']
        );
        return $prefix . str_pad((string) (((int) ($row['n'] ?? 0)) + 1), 4, '0', STR_PAD_LEFT);
    }

    private static function transaksi(callable $fn): void
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try { $fn(); $pdo->commit(); } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
    }

    private static function JENIS(string $j): string { return JENIS_LABEL[$j] ?? $j; }
}
