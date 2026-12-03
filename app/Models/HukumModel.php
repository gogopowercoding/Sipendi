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
                (SELECT COUNT(*) FROM penugasan_hakim
                 WHERE status = 'menunggu_konfirmasi') AS penunjukan_menunggu,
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
                    COALESCE((
                        SELECT GROUP_CONCAT(
                            DISTINCT CONCAT(h.nama_lengkap, ' (', ph.peran, ')')
                            ORDER BY h.nama_lengkap SEPARATOR ', '
                        )
                        FROM penugasan_hakim ph
                        JOIN hakim h ON h.id = ph.hakim_id
                        WHERE ph.pengajuan_id = pj.id
                    ), 'Belum ada hakim ditunjuk') AS hakim_ditunjuk
             FROM pengajuan pj
             WHERE pj.status IN ('disetujui', 'ditempatkan')
             ORDER BY pj.diajukan_at, pj.id"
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

    /** @return array<int,array<string,string>> */
    public static function dataPelatihanHakim(): array
    {
        // TODO: sambungkan setelah tabel ditambahkan
        return [
            [
                'nama_hakim' => 'Hakim Contoh 1',
                'nama_pelatihan' => 'Pelatihan Mediasi Dasar (Dummy)',
                'penyelenggara' => 'Data contoh',
                'tanggal' => '2026-08-12',
                'status' => 'Contoh data',
            ],
            [
                'nama_hakim' => 'Hakim Contoh 2',
                'nama_pelatihan' => 'Pembaruan Hukum Acara (Dummy)',
                'penyelenggara' => 'Data contoh',
                'tanggal' => '2026-10-03',
                'status' => 'Contoh data',
            ],
        ];
    }

    /** @return array<int,array<string,string>> */
    public static function dokumentasi(): array
    {
        // TODO: sambungkan setelah tabel ditambahkan
        return [
            [
                'judul' => 'Dokumentasi kegiatan pembinaan (Dummy)',
                'kategori' => 'Pembinaan',
                'tanggal' => '2026-09-18',
                'keterangan' => 'Entri contoh sementara; belum terhubung ke berkas dokumentasi.',
            ],
            [
                'judul' => 'Dokumentasi diskusi hukum (Dummy)',
                'kategori' => 'Diskusi',
                'tanggal' => '2026-11-06',
                'keterangan' => 'Entri contoh sementara; belum terhubung ke berkas dokumentasi.',
            ],
        ];
    }
}
