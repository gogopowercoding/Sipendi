<?php
declare(strict_types=1);

final class DashboardModel
{
    public static function hitungPengajuan(string $status, ?int $pemohonId = null): int
    {
        if ($pemohonId !== null) {
            $row = Database::one(
                'SELECT COUNT(*) AS jumlah FROM pengajuan WHERE status = ? AND pemohon_id = ?',
                [$status, $pemohonId]
            );
        } else {
            $row = Database::one('SELECT COUNT(*) AS jumlah FROM pengajuan WHERE status = ?', [$status]);
        }

        return (int) ($row['jumlah'] ?? 0);
    }

    /** @return array<string,int> */
    public static function ringkasanPemohon(int $userId): array
    {
        $row = Database::one(
            "SELECT
                (SELECT COUNT(*) FROM pengajuan WHERE pemohon_id = ?) AS total_pengajuan,
                (SELECT COUNT(*) FROM pengajuan
                 WHERE pemohon_id = ? AND status IN ('menunggu_verifikasi', 'dalam_proses')) AS pengajuan_diproses,
                (SELECT COUNT(DISTINCT pj.id)
                 FROM surat_balasan sb
                 JOIN pengajuan pj ON pj.id = sb.pengajuan_id
                 JOIN pengajuan_dokumen d ON d.pengajuan_id = pj.id AND d.jenis = 'surat_balasan'
                 WHERE pj.pemohon_id = ?
                   AND pj.status IN ('ditempatkan', 'berjalan', 'selesai')) AS surat_balasan,
                (SELECT COUNT(*) FROM notifikasi WHERE user_id = ? AND dibaca_at IS NULL) AS notifikasi_baru",
            [$userId, $userId, $userId, $userId]
        );

        return [
            'total_pengajuan' => (int) ($row['total_pengajuan'] ?? 0),
            'pengajuan_diproses' => (int) ($row['pengajuan_diproses'] ?? 0),
            'surat_balasan' => (int) ($row['surat_balasan'] ?? 0),
            'notifikasi_baru' => (int) ($row['notifikasi_baru'] ?? 0),
        ];
    }

    /** @return list<string> */
    public static function jenisPengajuanPemohon(int $userId): array
    {
        return array_column(
            Database::all(
                'SELECT DISTINCT jenis FROM pengajuan WHERE pemohon_id = ?',
                [$userId]
            ),
            'jenis'
        );
    }

    public static function hitungPenugasanHakim(int $userId): int
    {
        $row = Database::one(
            "SELECT COUNT(*) AS jumlah
             FROM penugasan_hakim ph
             JOIN hakim h ON h.id = ph.hakim_id
             WHERE h.user_id = ? AND ph.status = 'menunggu_konfirmasi'",
            [$userId]
        );

        return (int) ($row['jumlah'] ?? 0);
    }

    /** @return array<string,int> */
    public static function ringkasanKesekretariatan(int $userId): array
    {
        $row = Database::one(
            "SELECT
                (SELECT COUNT(*) FROM pengajuan
                 WHERE status = 'disetujui' AND jenis = 'pkl_magang') AS menunggu_penempatan,
                (SELECT COUNT(pn.id)
                 FROM penempatan pn
                 JOIN pengajuan pj ON pj.id = pn.pengajuan_id
                 WHERE pj.status IN ('ditempatkan', 'berjalan')) AS penempatan_aktif,
                (SELECT COUNT(*) FROM penempatan WHERE YEAR(created_at) = YEAR(CURDATE())) AS penempatan_tahun_ini,
                (SELECT COUNT(*) FROM notifikasi WHERE user_id = ? AND dibaca_at IS NULL) AS notifikasi_baru",
            [$userId]
        );

        return [
            'menunggu_penempatan' => (int) ($row['menunggu_penempatan'] ?? 0),
            'penempatan_aktif' => (int) ($row['penempatan_aktif'] ?? 0),
            'penempatan_tahun_ini' => (int) ($row['penempatan_tahun_ini'] ?? 0),
            'notifikasi_baru' => (int) ($row['notifikasi_baru'] ?? 0),
        ];
    }

    /** @return array<int,array<string,mixed>> */
    public static function antreanPenempatan(): array
    {
        return Database::all(
            "SELECT pj.nomor_pengajuan, pj.instansi_asal, pj.judul, pj.jenis,
                    pj.tgl_mulai, pj.tgl_selesai, u.nama AS nama_pemohon,
                    COALESCE(unit.nama, 'Belum ditentukan') AS unit_diminta
             FROM pengajuan pj
             JOIN users u ON u.id = pj.pemohon_id
             LEFT JOIN pengajuan_pkl pkl ON pkl.pengajuan_id = pj.id
             LEFT JOIN unit_penempatan unit ON unit.id = pkl.unit_diminta_id
             WHERE pj.status = 'disetujui'
               AND pj.jenis = 'pkl_magang'
             ORDER BY COALESCE(pj.diajukan_at, pj.created_at) ASC
             LIMIT 5"
        );
    }

    /** @return array<int,array<string,mixed>> */
    public static function jadwalPenempatan(): array
    {
        return Database::all(
            "SELECT pj.id AS pengajuan_id, pj.status, pj.nomor_pengajuan, pj.judul,
                    pj.instansi_asal, u.nama AS nama_pemohon,
                    GROUP_CONCAT(DISTINCT unit.nama ORDER BY unit.nama SEPARATOR ', ') AS nama_unit,
                    MIN(pn.tgl_mulai) AS tgl_mulai, MAX(pn.tgl_selesai) AS tgl_selesai
             FROM penempatan pn
             JOIN pengajuan pj ON pj.id = pn.pengajuan_id
             JOIN users u ON u.id = pj.pemohon_id
             JOIN unit_penempatan unit ON unit.id = pn.unit_id
             WHERE pj.jenis = 'pkl_magang'
               AND pj.status IN ('ditempatkan', 'berjalan')
             GROUP BY pj.id, pj.status, pj.nomor_pengajuan, pj.judul,
                      pj.instansi_asal, u.nama
             ORDER BY MIN(pn.tgl_mulai) ASC"
        );
    }

    /** @return array<int,array<string,mixed>> */
    public static function notifikasiTerbaru(int $userId): array
    {
        return Database::all(
            'SELECT id, judul, pesan, dibaca_at, created_at
             FROM notifikasi
             WHERE user_id = ?
             ORDER BY created_at DESC
             LIMIT 5',
            [$userId]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public static function suratBalasanPemohon(int $userId): array
    {
        return Database::all(
            "SELECT d.id, d.nama_asli, d.created_at, pj.nomor_pengajuan, sb.nomor_surat
             FROM surat_balasan sb
             JOIN pengajuan pj ON pj.id = sb.pengajuan_id
             JOIN pengajuan_dokumen d ON d.pengajuan_id = pj.id AND d.jenis = 'surat_balasan'
             WHERE pj.pemohon_id = ?
               AND pj.status IN ('ditempatkan', 'berjalan', 'selesai')
             ORDER BY d.created_at DESC",
            [$userId]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public static function dokumenTerbaru(): array
    {
        return Database::all(
            "SELECT d.id, d.nama_asli, d.jenis, d.created_at, pj.nomor_pengajuan
             FROM pengajuan_dokumen d
             JOIN pengajuan pj ON pj.id = d.pengajuan_id
             WHERE pj.status IN ('disetujui', 'ditempatkan', 'berjalan', 'selesai')
               AND pj.jenis = 'pkl_magang'
               AND (d.jenis <> 'surat_balasan' OR pj.status IN ('ditempatkan', 'berjalan', 'selesai'))
             ORDER BY d.created_at DESC
             LIMIT 5"
        );
    }

    /** @return array<string,int> */
    public static function rekapLayananKesekretariatan(): array
    {
        $row = Database::one(
            "SELECT
                COUNT(CASE WHEN jenis = 'pkl_magang' THEN 1 END) AS pkl_magang,
                COUNT(CASE WHEN jenis = 'penelitian_riset' THEN 1 END) AS penelitian_riset,
                COUNT(CASE WHEN jenis = 'skripsi_ta' THEN 1 END) AS skripsi_ta,
                COUNT(CASE WHEN jenis = 'narasumber' THEN 1 END) AS narasumber
             FROM pengajuan
             WHERE YEAR(created_at) = YEAR(CURDATE())
               AND status IN ('disetujui', 'ditempatkan', 'berjalan', 'selesai')"
        );

        return [
            'pkl_magang' => (int) ($row['pkl_magang'] ?? 0),
            'penelitian_riset' => (int) ($row['penelitian_riset'] ?? 0),
            'skripsi_ta' => (int) ($row['skripsi_ta'] ?? 0),
            'narasumber' => (int) ($row['narasumber'] ?? 0),
        ];
    }

    public static function antreanHukum(): array
    {
        return Database::all(
            "SELECT pj.id, pj.nomor_pengajuan, pj.jenis, pj.instansi_asal, pj.judul,
                    pj.tgl_mulai, pj.tgl_selesai, pj.jumlah_peserta, pj.status,
                    COALESCE(t.nama, u.nama, pj.instansi_asal) AS nama_pemohon,
                    COALESCE(t.email, u.email) AS email_pemohon
             FROM pengajuan pj
             LEFT JOIN pengajuan_pemohon_tamu t ON t.pengajuan_id = pj.id
             LEFT JOIN users u ON u.id = pj.pemohon_id
             WHERE pj.status IN ('menunggu_verifikasi', 'dalam_proses')
             ORDER BY pj.diajukan_at ASC, pj.id ASC"
        );
    }

    public static function dokumenAntreanHukum(): array
    {
        return Database::all(
            "SELECT d.id, d.pengajuan_id, d.nama_asli, d.mime
             FROM pengajuan_dokumen d
             JOIN pengajuan pj ON pj.id = d.pengajuan_id
             WHERE pj.status IN ('menunggu_verifikasi', 'dalam_proses')
             ORDER BY d.created_at, d.id"
        );
    }
}
