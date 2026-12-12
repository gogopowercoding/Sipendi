<?php
declare(strict_types=1);

/**
 * Inti alur SIPENDI:
 *   PKL: pemohon -> hukum verifikasi -> kesekretariatan tempatkan dan tutup kegiatan.
 *   Layanan lain: pemohon -> hukum verifikasi dan tunjuk hakim -> hukum tutup kegiatan.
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

    private const PREFIX = [
        'pkl_magang' => 'PKL',
        'penelitian_riset' => 'RST',
        'skripsi_ta' => 'SKR',
        'narasumber' => 'NSR',
    ];
    private const KODE_AKSES_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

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
        return self::buatPengajuan($pemohonId, $jenis, $data, $detail, $peserta, $dokumen, null, null)['id'];
    }

    public static function ajukanTamu(array $pemohon, string $jenis, array $data, array $detail, array $peserta, array $dokumen): array
    {
        $kodeAkses = self::kodeAksesBaru();
        $kodeAksesHash = self::hashKodeAkses($kodeAkses);
        if ($kodeAksesHash === null) {
            throw new RuntimeException('Kode akses pengajuan gagal dibuat.');
        }
        $pengajuan = self::buatPengajuan(
            null,
            $jenis,
            $data,
            $detail,
            $peserta,
            $dokumen,
            $pemohon,
            $kodeAksesHash
        );
        $pengajuan['kode_akses'] = $kodeAkses;
        return $pengajuan;
    }

    private static function buatPengajuan(
        ?int $pemohonId,
        string $jenis,
        array $data,
        array $detail,
        array $peserta,
        array $dokumen,
        ?array $pemohonTamu,
        ?string $kodeAksesHash
    ): array {
        if (!isset(self::PREFIX[$jenis])) throw new InvalidArgumentException('Jenis tidak dikenal.');
        if ($data['tgl_selesai'] < $data['tgl_mulai']) throw new DomainException('Tanggal selesai harus setelah tanggal mulai.');
        if (($pemohonTamu === null) !== ($kodeAksesHash === null)) {
            throw new InvalidArgumentException('Data pemohon tamu dan kode akses harus diberikan bersama.');
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        $filePaths = [];
        try {
            $nomor = self::nomorBaru($jenis);
            $id = Database::insert(
                'INSERT INTO pengajuan (nomor_pengajuan, pemohon_id, jenis, instansi_asal, judul, tgl_mulai, tgl_selesai,
                                        jumlah_peserta, keterangan, status, diajukan_at)
                 VALUES (?,?,?,?,?,?,?,?,?,?,NOW())',
                [$nomor, $pemohonId, $jenis, $data['instansi_asal'], $data['judul'],
                 $data['tgl_mulai'], $data['tgl_selesai'], max(1, (int) ($data['jumlah_peserta'] ?? 1)),
                 $data['keterangan'] ?? null, 'menunggu_verifikasi']
            );

            if ($pemohonTamu !== null) {
                Database::run(
                    'INSERT INTO pengajuan_pemohon_tamu
                        (pengajuan_id, nama, email, no_hp, jenis_pemohon, no_identitas, institusi, fakultas, program_studi, semester, alamat, kode_akses_hash)
                     VALUES (?,?,?,?,?,?,?,?,?,?,?,?)',
                    [
                        $id,
                        $pemohonTamu['nama'],
                        $pemohonTamu['email'],
                        $pemohonTamu['no_hp'],
                        $pemohonTamu['jenis_pemohon'],
                        $pemohonTamu['no_identitas'],
                        $pemohonTamu['institusi'],
                        $pemohonTamu['fakultas'],
                        $pemohonTamu['program_studi'],
                        $pemohonTamu['semester'],
                        $pemohonTamu['alamat'],
                        $kodeAksesHash,
                    ]
                );
            }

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
            return ['id' => $id, 'nomor_pengajuan' => $nomor];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            foreach ($filePaths as $path) {
                if (is_file($path) && !unlink($path)) {
                    error_log('Gagal menghapus dokumen pengajuan yang transaksinya dibatalkan: ' . $path);
                }
            }
            throw $e;
        }
    }

    public static function cekStatusTamu(string $nomorPengajuan, string $kodeAkses): array
    {
        $kodeAksesHash = self::hashKodeAkses($kodeAkses);
        if ($kodeAksesHash === null) {
            throw new DomainException('Nomor pengajuan atau kode akses tidak valid.');
        }
        $data = Database::one(
            'SELECT pj.nomor_pengajuan, pj.judul, pj.status, pj.tgl_mulai, pj.tgl_selesai,
                    t.email, t.kode_akses_hash, pkl.butuh_pendampingan_hakim,
                    (SELECT h.nama_lengkap
                     FROM penugasan_hakim ph
                     JOIN hakim h ON h.id = ph.hakim_id
                     WHERE ph.pengajuan_id = pj.id AND ph.peran = \'pendamping_pkl\'
                       AND ph.status NOT IN (\'ditolak\', \'dibatalkan\')
                     ORDER BY ph.id DESC LIMIT 1) AS hakim_pendamping,
                    (SELECT ph.status
                     FROM penugasan_hakim ph
                     WHERE ph.pengajuan_id = pj.id AND ph.peran = \'pendamping_pkl\'
                       AND ph.status NOT IN (\'ditolak\', \'dibatalkan\')
                     ORDER BY ph.id DESC LIMIT 1) AS status_pendamping,
                    (SELECT vh.catatan
                     FROM verifikasi_hukum vh
                     WHERE vh.pengajuan_id = pj.id AND vh.keputusan = \'tolak\'
                     ORDER BY vh.created_at DESC, vh.id DESC
                     LIMIT 1) AS catatan_keputusan
             FROM pengajuan pj
             JOIN pengajuan_pemohon_tamu t ON t.pengajuan_id = pj.id
             LEFT JOIN pengajuan_pkl pkl ON pkl.pengajuan_id = pj.id
             WHERE pj.nomor_pengajuan = ? AND pj.pemohon_id IS NULL',
            [$nomorPengajuan]
        );
        if (!$data || !hash_equals($data['kode_akses_hash'], $kodeAksesHash)) {
            throw new DomainException('Nomor pengajuan atau kode akses tidak valid.');
        }
        return $data;
    }

    public static function buatAkunDariPengajuan(string $nomorPengajuan, string $kodeAkses, string $password): int
    {
        $kodeAksesHash = self::hashKodeAkses($kodeAkses);
        if ($kodeAksesHash === null) {
            throw new DomainException('Nomor pengajuan atau kode akses tidak valid.');
        }
        if (mb_strlen($password) < 8 || strlen($password) > 72) {
            throw new DomainException('Kata sandi harus minimal 8 karakter dan maksimal 72 byte.');
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $data = Database::one(
                'SELECT pj.id, pj.status, t.nama, t.email, t.no_hp, t.jenis_pemohon, t.no_identitas,
                        t.institusi, t.fakultas, t.program_studi, t.semester, t.alamat, t.kode_akses_hash
                 FROM pengajuan pj
                 JOIN pengajuan_pemohon_tamu t ON t.pengajuan_id = pj.id
                 WHERE pj.nomor_pengajuan = ? AND pj.pemohon_id IS NULL
                 FOR UPDATE',
                [$nomorPengajuan]
            );
            if (!$data || !hash_equals($data['kode_akses_hash'], $kodeAksesHash)) {
                throw new DomainException('Nomor pengajuan atau kode akses tidak valid.');
            }

            if (!in_array($data['status'], ['disetujui', 'ditempatkan', 'berjalan', 'selesai'], true)) {
                throw new DomainException('Akun dapat dibuat setelah pengajuan disetujui Bagian Hukum.');
            }

            $role = Database::one('SELECT id FROM roles WHERE kode = ?', ['pemohon']);
            if (!$role) {
                throw new RuntimeException('Role pemohon belum tersedia.');
            }
            $userId = Database::insert(
                'INSERT INTO users (role_id, nama, email, password_hash, no_hp) VALUES (?,?,?,?,?)',
                [(int) $role['id'], $data['nama'], $data['email'], password_hash($password, PASSWORD_DEFAULT), $data['no_hp']]
            );
            Database::run(
                'INSERT INTO profil_pemohon (user_id, jenis_pemohon, no_identitas, institusi, fakultas, program_studi, semester, alamat)
                 VALUES (?,?,?,?,?,?,?,?)',
                [
                    $userId,
                    $data['jenis_pemohon'],
                    $data['no_identitas'],
                    $data['institusi'],
                    $data['fakultas'],
                    $data['program_studi'],
                    $data['semester'],
                    $data['alamat'],
                ]
            );
            Database::run('UPDATE pengajuan SET pemohon_id = ? WHERE id = ? AND pemohon_id IS NULL', [$userId, $data['id']]);
            Database::run(
                'UPDATE pengajuan_dokumen SET diunggah_oleh = ? WHERE pengajuan_id = ? AND diunggah_oleh IS NULL',
                [$userId, $data['id']]
            );
            $suratBalasan = Database::one(
                "SELECT id FROM pengajuan_dokumen
                 WHERE pengajuan_id = ? AND jenis = 'surat_balasan'
                 LIMIT 1",
                [$data['id']]
            );
            if ($suratBalasan) {
                self::notif(
                    $userId,
                    (int) $data['id'],
                    'Surat balasan tersedia',
                    'Surat balasan pengajuan Anda dapat diunduh dari dashboard.'
                );
            }
            Database::run('DELETE FROM pengajuan_pemohon_tamu WHERE pengajuan_id = ?', [$data['id']]);
            $pdo->commit();
            return $userId;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if (($e->errorInfo[1] ?? null) === 1062) {
                throw new DomainException('Email pemohon sudah digunakan akun lain. Hubungi pengelola SIPENDI untuk menggabungkan pengajuan.');
            }
            throw $e;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    private static function kodeAksesBaru(): string
    {
        $code = '';
        $max = strlen(self::KODE_AKSES_ALPHABET) - 1;
        for ($i = 0; $i < 12; $i++) {
            $code .= self::KODE_AKSES_ALPHABET[random_int(0, $max)];
        }
        return implode('-', str_split($code, 4));
    }

    private static function hashKodeAkses(string $kodeAkses): ?string
    {
        $kodeAkses = strtoupper(trim($kodeAkses));
        if (preg_match('/\A([A-HJ-NP-Z2-9]{4})-([A-HJ-NP-Z2-9]{4})-([A-HJ-NP-Z2-9]{4})\z/', $kodeAkses, $bagian)) {
            $kodeAkses = $bagian[1] . $bagian[2] . $bagian[3];
        } elseif (!preg_match('/\A[A-HJ-NP-Z2-9]{12}\z/', $kodeAkses)) {
            return null;
        }
        return hash('sha256', $kodeAkses);
    }

    /** Simpan file (PDF/gambar, maks 5 MB) ke storage/uploads dan catat metadatanya. */
    public static function simpanDokumen(int $pengajuanId, string $jenis, array $file, int $userId): int
    {
        return self::simpanDokumenKePenyimpanan($pengajuanId, $jenis, $file, $userId)['id'];
    }

    private static function simpanDokumenKePenyimpanan(int $pengajuanId, string $jenis, array $file, ?int $userId): array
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
        if (!in_array($keputusan, ['setuju', 'tolak'], true)) throw new InvalidArgumentException('Keputusan tidak valid.');
        if ($keputusan === 'tolak' && trim((string) $catatan) === '') throw new DomainException('Catatan wajib diisi untuk penolakan.');

        $statusBaru = ['setuju' => 'disetujui', 'tolak' => 'ditolak'][$keputusan];
        self::transaksi(function () use ($id, $verifikatorId, $keputusan, $catatan, $statusBaru) {
            $pj = self::kunci($id);
            self::ubahStatus($id, $pj['status'], $statusBaru, $verifikatorId, $catatan);
            Database::run('INSERT INTO verifikasi_hukum (pengajuan_id, verifikator_id, keputusan, catatan) VALUES (?,?,?,?)',
                [$id, $verifikatorId, $keputusan, $catatan]);

            if ($pj['pemohon_id'] !== null) {
                self::notif((int) $pj['pemohon_id'], $id, 'Hasil verifikasi: ' . STATUS_LABEL[$statusBaru], $catatan);
            }
            if ($statusBaru === 'disetujui' && $pj['jenis'] === 'pkl_magang') {
                self::notifRole('kesekretariatan', $id, 'Pengajuan disetujui Hukum', 'PKL / Magang menunggu penempatan.');
            }
        });
    }

    // ------------------------------------------------------------------
    // TAHAP 2 - KEPEGAWAIAN (PKL/Magang): penempatan unit
    // ------------------------------------------------------------------

    /** @param array<int,int|string> $pesertaUnit [peserta_id => unit_id] */
    public static function tempatkan(int $id, int $petugasId, array $pesertaUnit, ?string $catatan = null): int
    {
        $generatedPath = null;
        $previousPath = null;
        $documentId = null;
        try {
            self::transaksi(function () use (
                $id,
                $petugasId,
                $pesertaUnit,
                $catatan,
                &$generatedPath,
                &$previousPath,
                &$documentId
            ) {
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
                $surat = SuratBalasanService::terbitkan($id, $petugasId);
                $generatedPath = $surat['absolute_path'];
                $previousPath = $surat['previous_path'];
                $documentId = (int) $surat['document_id'];
                if ($documentId < 1) {
                    throw new RuntimeException('Dokumen surat balasan tidak berhasil dicatat.');
                }
                if ($pj['pemohon_id'] !== null) {
                    self::notif((int) $pj['pemohon_id'], $id, 'Penempatan ditetapkan', 'Silakan cek unit penempatan Anda.');
                    self::notif(
                        (int) $pj['pemohon_id'],
                        $id,
                        'Surat balasan tersedia',
                        'Surat balasan PDF telah diterbitkan Sekretariat dan dapat diunduh dari dashboard.'
                    );
                }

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
        } catch (Throwable $e) {
            if ($generatedPath !== null && is_file($generatedPath) && !unlink($generatedPath)) {
                error_log('Gagal menghapus surat balasan yang transaksinya dibatalkan: ' . $generatedPath);
            }
            throw $e;
        }

        if ($previousPath !== null && is_file($previousPath) && !unlink($previousPath)) {
            error_log('Gagal menghapus PDF surat balasan yang digantikan: ' . $previousPath);
        }
        if ($documentId === null) {
            throw new RuntimeException('Dokumen surat balasan tidak ditemukan setelah penempatan.');
        }
        return $documentId;
    }

    // ------------------------------------------------------------------
    // Skripsi/TA & Narasumber: penunjukan hakim (oleh Hukum / Kepegawaian)
    // ------------------------------------------------------------------

    public static function tunjukHakim(int $id, int $hakimId, string $peran, int $petugasId): void
    {
        if (!in_array($peran, ['pembimbing', 'narasumber', 'pemateri', 'pendamping_pkl'], true)) throw new InvalidArgumentException('Peran tidak valid.');

        self::transaksi(function () use ($id, $hakimId, $peran, $petugasId) {
            $pj = self::kunci($id);
            if ($pj['jenis'] === 'pkl_magang') {
                if ($peran !== 'pendamping_pkl') {
                    throw new DomainException('Untuk PKL/Magang, hakim hanya dapat ditunjuk sebagai pendamping.');
                }
                if ($pj['status'] !== 'ditempatkan') {
                    throw new DomainException('Hakim pendamping hanya dapat ditunjuk setelah penempatan PKL/Magang ditetapkan.');
                }
                $permintaan = Database::one(
                    'SELECT bidang_pendampingan
                     FROM pengajuan_pkl
                     WHERE pengajuan_id = ? AND butuh_pendampingan_hakim = 1',
                    [$id]
                );
                if (!$permintaan || trim((string) $permintaan['bidang_pendampingan']) === '') {
                    throw new DomainException('Pengajuan ini tidak meminta pendampingan hakim.');
                }
                $penugasanAktif = Database::one(
                    "SELECT id FROM penugasan_hakim
                     WHERE pengajuan_id = ? AND peran = 'pendamping_pkl'
                       AND status NOT IN ('ditolak', 'dibatalkan')
                     LIMIT 1 FOR UPDATE",
                    [$id]
                );
                if ($penugasanAktif) {
                    throw new DomainException('Hakim pendamping untuk pengajuan ini sudah ditunjuk.');
                }
                $catatan = 'Bidang pendampingan: ' . $permintaan['bidang_pendampingan'];
            } else {
                if ($peran === 'pendamping_pkl') {
                    throw new DomainException('Peran pendamping PKL hanya berlaku untuk pengajuan PKL/Magang.');
                }
                $catatan = null;
            }
            if (!in_array($pj['status'], ['disetujui', 'ditempatkan'], true)) throw new DomainException('Pengajuan belum disetujui.');
            $h = Database::one('SELECT id, user_id FROM hakim WHERE id = ? AND aktif = 1', [$hakimId]);
            if (!$h) throw new DomainException('Hakim tidak ditemukan.');

            Database::run('INSERT INTO penugasan_hakim (pengajuan_id, hakim_id, peran, ditunjuk_oleh, catatan) VALUES (?,?,?,?,?)',
                [$id, $hakimId, $peran, $petugasId, $catatan]);
            if ($pj['status'] === 'disetujui' && $pj['jenis'] !== 'pkl_magang') {
                self::ubahStatus($id, 'disetujui', 'ditempatkan', $petugasId, 'Hakim ditunjuk');
            }

            if ($pj['pemohon_id'] !== null) {
                $judulNotifikasi = $peran === 'pendamping_pkl'
                    ? 'Hakim pendamping PKL / Magang ditunjuk'
                    : 'Hakim telah ditunjuk';
                $pesanNotifikasi = $peran === 'pendamping_pkl'
                    ? 'Bidang pendampingan: ' . $permintaan['bidang_pendampingan']
                    : 'Peran: ' . $peran;
                self::notif((int) $pj['pemohon_id'], $id, $judulNotifikasi, $pesanNotifikasi);
            }
            if ($h['user_id']) {
                $peranNotifikasi = $peran === 'pendamping_pkl' ? 'pendamping PKL / Magang' : $peran;
                self::notif((int) $h['user_id'], $id, 'Penunjukan sebagai ' . $peranNotifikasi, $pj['judul']);
            }
        });
    }

    public static function perbaruiStatusKegiatan(int $id, int $petugasId, string $role, string $statusBaru): void
    {
        if (!in_array($statusBaru, ['berjalan', 'selesai'], true)) {
            throw new InvalidArgumentException('Status kegiatan tidak valid.');
        }

        self::transaksi(function () use ($id, $petugasId, $role, $statusBaru): void {
            $pj = self::kunci($id);
            $rolePemilik = $pj['jenis'] === 'pkl_magang' ? 'kesekretariatan' : 'hukum';
            if ($role !== $rolePemilik) {
                throw new DomainException('Role Anda tidak berwenang memperbarui kegiatan ini.');
            }

            $statusSebelumnya = $statusBaru === 'berjalan' ? 'ditempatkan' : 'berjalan';
            if ($pj['status'] !== $statusSebelumnya) {
                throw new DomainException('Status kegiatan sudah berubah atau belum siap diperbarui.');
            }

            self::ubahStatus($id, $statusSebelumnya, $statusBaru, $petugasId, 'Status kegiatan diperbarui');
            if ($pj['pemohon_id'] !== null) {
                self::notif(
                    (int) $pj['pemohon_id'],
                    $id,
                    'Status kegiatan: ' . STATUS_LABEL[$statusBaru],
                    self::JENIS($pj['jenis']) . ' ' . $pj['nomor_pengajuan'] . ' kini berstatus ' . STATUS_LABEL[$statusBaru] . '.'
                );
            }
        });
    }

    public static function konfirmasiHakim(int $penugasanId, int $hakimId, bool $terima): void
    {
        self::transaksi(function () use ($penugasanId, $hakimId, $terima): void {
            $penugasan = Database::one(
                "SELECT ph.pengajuan_id, ph.peran, ph.ditunjuk_oleh,
                        pj.nomor_pengajuan, pj.judul
                 FROM penugasan_hakim ph
                 JOIN pengajuan pj ON pj.id = ph.pengajuan_id
                 WHERE ph.id = ? AND ph.hakim_id = ? AND ph.status = 'menunggu_konfirmasi'
                   AND pj.status NOT IN ('ditolak', 'dibatalkan')
                 FOR UPDATE",
                [$penugasanId, $hakimId]
            );
            if (!$penugasan) {
                throw new DomainException('Penugasan tidak ditemukan atau sudah dikonfirmasi.');
            }

            Database::run(
                "UPDATE penugasan_hakim
                 SET status = ?, dibaca_at = COALESCE(dibaca_at, NOW())
                 WHERE id = ? AND hakim_id = ? AND status = 'menunggu_konfirmasi'",
                [$terima ? 'dikonfirmasi' : 'ditolak', $penugasanId, $hakimId]
            );

            self::notif(
                (int) $penugasan['ditunjuk_oleh'],
                (int) $penugasan['pengajuan_id'],
                $terima ? 'Hakim menerima penugasan' : 'Hakim menolak penugasan',
                $penugasan['nomor_pengajuan'] . ' · ' . $penugasan['judul'] . ' · Peran: ' . $penugasan['peran']
            );
        });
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
            'pkl_magang' => Database::run(
                'INSERT INTO pengajuan_pkl
                    (pengajuan_id, jenjang, unit_diminta_id, butuh_pendampingan_hakim, bidang_pendampingan)
                 VALUES (?,?,?,?,?)',
                [
                    $id,
                    $d['jenjang'] ?? 's1',
                    $d['unit_diminta_id'] ?? null,
                    !empty($d['butuh_pendampingan_hakim']) ? 1 : 0,
                    $d['bidang_pendampingan'] ?? null,
                ]
            ),
            'penelitian_riset' => Database::run('INSERT INTO pengajuan_riset (pengajuan_id, bidang_penelitian, jenjang, rumusan_masalah, metode_penelitian) VALUES (?,?,?,?,?)',
                [$id, $d['bidang_penelitian'] ?? null, $d['jenjang'] ?? 's1', $d['rumusan_masalah'] ?? null, $d['metode_penelitian'] ?? null]),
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
