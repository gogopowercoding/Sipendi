<?php
declare(strict_types=1);

final class HukumModel
{
    /** @return array<string,int> */
    public static function ringkasan(): array
    {
        $row = Database::one(
            "SELECT
                (SELECT COUNT(*) FROM pengajuan
                 WHERE status IN ('menunggu_verifikasi', 'dalam_proses')) AS verifikasi_menunggu,
                (SELECT COUNT(*) FROM pengajuan
                 WHERE status IN ('disetujui', 'ditempatkan', 'berjalan')) AS kegiatan_aktif,
                (SELECT COUNT(*) FROM penugasan_hakim ph
                 JOIN pengajuan pj ON pj.id = ph.pengajuan_id
                 WHERE ph.status = 'menunggu_konfirmasi'
                   AND pj.status NOT IN ('ditolak', 'dibatalkan')) AS penunjukan_menunggu,
                (SELECT COUNT(*) FROM hakim WHERE aktif = 1) AS hakim_aktif"
        );

        return [
            'verifikasi_menunggu' => (int) ($row['verifikasi_menunggu'] ?? 0),
            'kegiatan_aktif' => (int) ($row['kegiatan_aktif'] ?? 0),
            'penunjukan_menunggu' => (int) ($row['penunjukan_menunggu'] ?? 0),
            'hakim_aktif' => (int) ($row['hakim_aktif'] ?? 0),
        ];
    }

    /** @return array<int,array<string,mixed>> */
    public static function kegiatan(): array
    {
        return Database::all(
            "SELECT pj.id, pj.nomor_pengajuan, pj.jenis, pj.judul, pj.instansi_asal,
                    pj.status, pj.tgl_mulai, pj.tgl_selesai, pj.jumlah_peserta,
                    COALESCE((
                        SELECT GROUP_CONCAT(DISTINCT un.nama ORDER BY un.nama SEPARATOR ', ')
                        FROM penempatan pn
                        JOIN unit_penempatan un ON un.id = pn.unit_id
                        WHERE pn.pengajuan_id = pj.id
                    ), 'Belum ditempatkan') AS unit_penempatan,
                    COALESCE((
                        SELECT GROUP_CONCAT(DISTINCT h.nama_lengkap ORDER BY h.nama_lengkap SEPARATOR ', ')
                        FROM penugasan_hakim ph
                        JOIN hakim h ON h.id = ph.hakim_id
                        WHERE ph.pengajuan_id = pj.id
                          AND ph.status NOT IN ('ditolak', 'dibatalkan')
                    ), 'Belum ditunjuk') AS hakim_ditunjuk
             FROM pengajuan pj
             WHERE pj.status IN ('disetujui', 'ditempatkan', 'berjalan', 'selesai')
             ORDER BY pj.tgl_mulai DESC, pj.id DESC"
        );
    }

    /** @return array<int,array<string,mixed>> */
    public static function antrianPenunjukanHakim(): array
    {
        return Database::all(
            "SELECT pj.id, pj.nomor_pengajuan, pj.jenis, pj.judul, pj.instansi_asal,
                    pj.tgl_mulai, pj.tgl_selesai, pj.status,
                    pkl.bidang_pendampingan,
                    COALESCE((
                        SELECT GROUP_CONCAT(
                            DISTINCT CONCAT(h.nama_lengkap, ' (', ph.peran, ' · ', ph.status, ')')
                            ORDER BY h.nama_lengkap SEPARATOR ', '
                        )
                        FROM penugasan_hakim ph
                        JOIN hakim h ON h.id = ph.hakim_id
                        WHERE ph.pengajuan_id = pj.id
                    ), 'Belum ada hakim ditunjuk') AS hakim_ditunjuk,
                    EXISTS(
                        SELECT 1
                        FROM penugasan_hakim ph
                        WHERE ph.pengajuan_id = pj.id
                          AND ph.status = 'dikonfirmasi'
                          AND ph.peran <> 'informasi'
                    ) AS ada_hakim_dikonfirmasi,
                    EXISTS(
                        SELECT 1
                        FROM penugasan_hakim ph
                        WHERE ph.pengajuan_id = pj.id
                          AND ph.peran = 'pendamping_pkl'
                          AND ph.status NOT IN ('ditolak', 'dibatalkan')
                    ) AS ada_pendamping_aktif
             FROM pengajuan pj
             LEFT JOIN pengajuan_pkl pkl ON pkl.pengajuan_id = pj.id
             WHERE (
                   pj.jenis <> 'pkl_magang'
                   OR (pkl.butuh_pendampingan_hakim = 1 AND pj.status = 'ditempatkan')
             )
               AND pj.status IN ('disetujui', 'ditempatkan')
             ORDER BY pj.diajukan_at, pj.id"
        );
    }

    public static function hakimTerkonfirmasiUntukPengajuan(int $pengajuanId): bool
    {
        return Database::one(
            "SELECT ph.id
             FROM penugasan_hakim ph
             JOIN pengajuan pj ON pj.id = ph.pengajuan_id
             WHERE ph.pengajuan_id = ? AND ph.status = 'dikonfirmasi'
               AND ph.peran <> 'informasi'
               AND pj.status IN ('ditempatkan', 'berjalan')
             LIMIT 1",
            [$pengajuanId]
        ) !== null;
    }

    /** @return array<int,array{user_id:int}> */
    public static function akunHakimTerkonfirmasi(int $pengajuanId): array
    {
        return Database::all(
            "SELECT DISTINCT h.user_id
             FROM penugasan_hakim ph
             JOIN hakim h ON h.id = ph.hakim_id
             JOIN pengajuan pj ON pj.id = ph.pengajuan_id
             WHERE ph.pengajuan_id = ? AND ph.status = 'dikonfirmasi'
               AND ph.peran <> 'informasi'
               AND h.user_id IS NOT NULL
               AND pj.status IN ('ditempatkan', 'berjalan')",
            [$pengajuanId]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public static function hakimAktif(): array
    {
        return Database::all(
            'SELECT id, nama_lengkap, jabatan
             FROM hakim
             WHERE aktif = 1
             ORDER BY nama_lengkap'
        );
    }

    /** @return array<int,array<string,mixed>> */
    public static function dokumenPengajuan(int $pengajuanId): array
    {
        return Database::all(
            'SELECT id, nama_asli, jenis
             FROM pengajuan_dokumen
             WHERE pengajuan_id = ?
             ORDER BY created_at, id',
            [$pengajuanId]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public static function jadwalKegiatan(): array
    {
        return Database::all(
            "SELECT pj.id, pj.nomor_pengajuan, pj.jenis, pj.judul, pj.instansi_asal,
                    pj.status,
                    COALESCE(pn.tgl_mulai, pj.tgl_mulai) AS tgl_mulai,
                    COALESCE(pn.tgl_selesai, pj.tgl_selesai) AS tgl_selesai,
                    COALESCE(pn.unit_penempatan, 'Belum ditentukan') AS unit_penempatan,
                    COALESCE(ph.hakim_ditunjuk, 'Belum ditunjuk') AS hakim_ditunjuk
             FROM pengajuan pj
             LEFT JOIN (
                 SELECT pn.pengajuan_id, MIN(pn.tgl_mulai) AS tgl_mulai,
                        MAX(pn.tgl_selesai) AS tgl_selesai,
                        GROUP_CONCAT(DISTINCT un.nama ORDER BY un.nama SEPARATOR ', ') AS unit_penempatan
                 FROM penempatan pn
                 JOIN unit_penempatan un ON un.id = pn.unit_id
                 GROUP BY pn.pengajuan_id
             ) pn ON pn.pengajuan_id = pj.id
             LEFT JOIN (
                 SELECT ph.pengajuan_id,
                       GROUP_CONCAT(DISTINCT h.nama_lengkap ORDER BY h.nama_lengkap SEPARATOR ', ') AS hakim_ditunjuk
                 FROM penugasan_hakim ph
                 JOIN hakim h ON h.id = ph.hakim_id
                 WHERE ph.status NOT IN ('ditolak', 'dibatalkan')
                 GROUP BY ph.pengajuan_id
             ) ph ON ph.pengajuan_id = pj.id
             WHERE pj.status IN ('disetujui', 'ditempatkan', 'berjalan')
               AND COALESCE(pn.tgl_selesai, pj.tgl_selesai) >= CURDATE()
             ORDER BY COALESCE(pn.tgl_mulai, pj.tgl_mulai), pj.id"
        );
    }

    /** @return array<string,mixed> */
    public static function laporan(): array
    {
        $ringkasan = Database::one(
            'SELECT
                (SELECT COUNT(*) FROM pengajuan) AS jumlah_pengajuan,
                (SELECT COUNT(*) FROM penempatan) AS jumlah_penempatan,
                (SELECT COUNT(*) FROM penugasan_hakim) AS jumlah_penugasan,
                (SELECT COUNT(*) FROM hakim WHERE aktif = 1) AS hakim_aktif'
        );

        return [
            'ringkasan' => [
                'jumlah_pengajuan' => (int) ($ringkasan['jumlah_pengajuan'] ?? 0),
                'jumlah_penempatan' => (int) ($ringkasan['jumlah_penempatan'] ?? 0),
                'jumlah_penugasan' => (int) ($ringkasan['jumlah_penugasan'] ?? 0),
                'hakim_aktif' => (int) ($ringkasan['hakim_aktif'] ?? 0),
            ],
            'perJenis' => Database::all(
                'SELECT jenis, COUNT(*) AS jumlah
                 FROM pengajuan
                 GROUP BY jenis
                 ORDER BY jenis'
            ),
            'perStatus' => Database::all(
                'SELECT status, COUNT(*) AS jumlah
                 FROM pengajuan
                 GROUP BY status
                 ORDER BY status'
            ),
            'perHakim' => Database::all(
                'SELECT h.nama_lengkap, h.jabatan, COUNT(ph.id) AS jumlah_penugasan
                 FROM hakim h
                 LEFT JOIN penugasan_hakim ph ON ph.hakim_id = h.id
                 GROUP BY h.id, h.nama_lengkap, h.jabatan
                 ORDER BY jumlah_penugasan DESC, h.nama_lengkap'
            ),
        ];
    }

    /** @return array<int,array<string,mixed>> */
    public static function dataPelatihanHakim(): array
    {
        return Database::all(
            'SELECT p.id, p.hakim_id, p.nama_pelatihan, p.penyelenggara, p.tanggal, p.status,
                    h.nama_lengkap AS nama_hakim, h.aktif AS hakim_aktif
             FROM hukum_pelatihan_hakim p
             JOIN hakim h ON h.id = p.hakim_id
             ORDER BY p.tanggal DESC, p.id DESC'
        );
    }

    public static function tambahPelatihanHakim(
        int $hakimId,
        string $namaPelatihan,
        string $penyelenggara,
        string $tanggal,
        string $status,
        int $createdBy
    ): int {
        return Database::insert(
            'INSERT INTO hukum_pelatihan_hakim
                (hakim_id, nama_pelatihan, penyelenggara, tanggal, status, created_by)
             VALUES (?, ?, ?, ?, ?, ?)',
            [$hakimId, $namaPelatihan, $penyelenggara, $tanggal, $status, $createdBy]
        );
    }

    public static function perbaruiPelatihanHakim(
        int $id,
        int $hakimId,
        string $namaPelatihan,
        string $penyelenggara,
        string $tanggal,
        string $status
    ): void {
        $updated = Database::run(
            'UPDATE hukum_pelatihan_hakim
             SET hakim_id = ?, nama_pelatihan = ?, penyelenggara = ?, tanggal = ?, status = ?
             WHERE id = ?',
            [$hakimId, $namaPelatihan, $penyelenggara, $tanggal, $status, $id]
        );
        if ($updated === 0 && !Database::one('SELECT id FROM hukum_pelatihan_hakim WHERE id = ?', [$id])) {
            throw new DomainException('Data pelatihan tidak ditemukan.');
        }
    }

    public static function hakimPelatihanId(int $id): ?int
    {
        $row = Database::one(
            'SELECT hakim_id FROM hukum_pelatihan_hakim WHERE id = ?',
            [$id]
        );
        return $row ? (int) $row['hakim_id'] : null;
    }

    public static function hapusPelatihanHakim(int $id): void
    {
        if (Database::run('DELETE FROM hukum_pelatihan_hakim WHERE id = ?', [$id]) !== 1) {
            throw new DomainException('Data pelatihan tidak ditemukan.');
        }
    }

    /** @return array<int,array<string,mixed>> */
    public static function dokumentasi(): array
    {
        return Database::all(
            'SELECT id, judul, kategori, tanggal, keterangan, nama_asli, path, mime, ukuran_byte, created_at
             FROM hukum_dokumentasi
             ORDER BY tanggal DESC, id DESC'
        );
    }

    /**
     * @param array{judul:string,kategori:string,tanggal:string,keterangan:?string,nama_asli:string,path:string,mime:string,ukuran_byte:int,created_by:int} $dokumentasi
     */
    public static function tambahDokumentasi(array $dokumentasi): int
    {
        return Database::insert(
            'INSERT INTO hukum_dokumentasi
                (judul, kategori, tanggal, keterangan, nama_asli, path, mime, ukuran_byte, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $dokumentasi['judul'],
                $dokumentasi['kategori'],
                $dokumentasi['tanggal'],
                $dokumentasi['keterangan'],
                $dokumentasi['nama_asli'],
                $dokumentasi['path'],
                $dokumentasi['mime'],
                $dokumentasi['ukuran_byte'],
                $dokumentasi['created_by'],
            ]
        );
    }

    public static function dokumentasiById(int $id): ?array
    {
        return Database::one(
            'SELECT id, nama_asli, path, mime, ukuran_byte
             FROM hukum_dokumentasi
             WHERE id = ?',
            [$id]
        );
    }

    public static function hapusDokumentasi(int $id): ?array
    {
        $dokumentasi = self::dokumentasiById($id);
        if (!$dokumentasi || Database::run('DELETE FROM hukum_dokumentasi WHERE id = ?', [$id]) !== 1) {
            return null;
        }
        return $dokumentasi;
    }
}
