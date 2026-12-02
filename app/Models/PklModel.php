<?php
declare(strict_types=1);

final class PklModel
{
    public static function kuota(string $periode): array
    {
        return Database::all(
            'SELECT unit_id, unit, periode, kuota, terisi, sisa, ketersediaan
             FROM v_kuota_unit WHERE periode = ? ORDER BY unit',
            [$periode]
        );
    }

    public static function jadwalBulan(string $awal, string $akhir): array
    {
        return Database::all(
            "SELECT un.nama AS unit, pj.instansi_asal, pn.tgl_mulai, pn.tgl_selesai,
                    SUM(pn.jumlah_peserta) AS jumlah_peserta
             FROM penempatan pn
             JOIN pengajuan pj ON pj.id = pn.pengajuan_id
             JOIN unit_penempatan un ON un.id = pn.unit_id
             WHERE pj.jenis = 'pkl_magang'
               AND pj.status IN ('ditempatkan', 'berjalan')
               AND pn.tgl_mulai <= ? AND pn.tgl_selesai >= ?
             GROUP BY un.id, un.nama, pj.id, pj.instansi_asal, pn.tgl_mulai, pn.tgl_selesai
             ORDER BY un.nama, pj.instansi_asal",
            [$akhir, $awal]
        );
    }

    public static function pesertaAktif(string $hariIni): array
    {
        return Database::all(
            "SELECT un.nama AS unit, pj.instansi_asal, MIN(pn.tgl_mulai) AS tgl_mulai,
                    MAX(pn.tgl_selesai) AS tgl_selesai, SUM(pn.jumlah_peserta) AS jumlah_peserta
             FROM penempatan pn
             JOIN pengajuan pj ON pj.id = pn.pengajuan_id
             JOIN unit_penempatan un ON un.id = pn.unit_id
             WHERE pj.jenis = 'pkl_magang'
               AND pj.status IN ('ditempatkan', 'berjalan')
               AND pn.tgl_mulai <= ? AND pn.tgl_selesai >= ?
             GROUP BY un.id, un.nama, pj.id, pj.instansi_asal
             ORDER BY un.nama, pj.instansi_asal
             LIMIT 8",
            [$hariIni, $hariIni]
        );
    }

    public static function profilPemohon(int $userId): ?array
    {
        return Database::one(
            'SELECT u.nama, u.email, u.no_hp, p.jenis_pemohon, p.no_identitas,
                    p.institusi, p.fakultas, p.program_studi, p.semester, p.alamat
             FROM users u JOIN profil_pemohon p ON p.user_id = u.id
             WHERE u.id = ?',
            [$userId]
        );
    }

    public static function pengajuanPemohon(int $userId): array
    {
        return Database::all(
            "SELECT pj.id, pj.nomor_pengajuan, pj.judul, pj.tgl_mulai, pj.tgl_selesai, pj.status, pj.created_at,
                    vh.catatan AS catatan_keputusan
             FROM pengajuan pj
             LEFT JOIN verifikasi_hukum vh ON vh.id = (
                 SELECT MAX(v.id) FROM verifikasi_hukum v WHERE v.pengajuan_id = pj.id
             )
             WHERE pj.pemohon_id = ? AND pj.jenis = 'pkl_magang'
             ORDER BY pj.created_at DESC LIMIT 10",
            [$userId]
        );
    }

    public static function pengajuanAktifPemohon(int $userId): ?array
    {
        return Database::one(
            "SELECT id, nomor_pengajuan, status FROM pengajuan
             WHERE pemohon_id = ? AND jenis = 'pkl_magang'
               AND status NOT IN ('ditolak', 'dibatalkan')
             ORDER BY created_at DESC LIMIT 1",
            [$userId]
        );
    }

    public static function pengajuanAktifTamu(int $pengajuanId): ?array
    {
        return Database::one(
            "SELECT id, nomor_pengajuan, status FROM pengajuan
             WHERE id = ? AND jenis = 'pkl_magang'
               AND status NOT IN ('ditolak', 'dibatalkan')
             LIMIT 1",
            [$pengajuanId]
        );
    }

    public static function antrianVerifikasiHukum(): array
    {
        return Database::all(
            "SELECT pj.id, pj.nomor_pengajuan, pj.jenis, pj.instansi_asal, pj.judul,
                    pj.tgl_mulai, pj.tgl_selesai, pj.jumlah_peserta, pj.keterangan, pj.status,
                    COALESCE(t.nama, u.nama, pj.instansi_asal) AS nama_pemohon,
                    COALESCE(t.email, u.email) AS email,
                    up.nama AS unit_diminta
             FROM pengajuan pj
             LEFT JOIN users u ON u.id = pj.pemohon_id
             LEFT JOIN pengajuan_pemohon_tamu t ON t.pengajuan_id = pj.id
             LEFT JOIN pengajuan_pkl pkl ON pkl.pengajuan_id = pj.id
             LEFT JOIN unit_penempatan up ON up.id = pkl.unit_diminta_id
             WHERE pj.status IN ('menunggu_verifikasi', 'dalam_proses')
             ORDER BY pj.diajukan_at, pj.id"
        );
    }

    public static function antrianPenempatan(): array
    {
        return Database::all(
            "SELECT pj.id, pj.nomor_pengajuan, pj.instansi_asal, pj.judul,
                    pj.tgl_mulai, pj.tgl_selesai, pj.jumlah_peserta, pj.keterangan,
                    u.nama AS nama_pemohon, u.email, up.nama AS unit_diminta
             FROM pengajuan pj
             JOIN users u ON u.id = pj.pemohon_id
             LEFT JOIN pengajuan_pkl pkl ON pkl.pengajuan_id = pj.id
             LEFT JOIN unit_penempatan up ON up.id = pkl.unit_diminta_id
             WHERE pj.status = 'disetujui' AND pj.jenis = 'pkl_magang'
             ORDER BY pj.diajukan_at, pj.id"
        );
    }

    public static function pesertaPengajuan(int $pengajuanId): array
    {
        return Database::all(
            'SELECT id, nama, no_identitas, program_studi
             FROM pengajuan_peserta
             WHERE pengajuan_id = ?
             ORDER BY id',
            [$pengajuanId]
        );
    }

    public static function dokumenPengajuan(int $pengajuanId): array
    {
        return Database::all(
            'SELECT id, nama_asli, ukuran_byte, mime
             FROM pengajuan_dokumen WHERE pengajuan_id = ? ORDER BY created_at',
            [$pengajuanId]
        );
    }

    public static function dokumen(int $dokumenId): ?array
    {
        return Database::one(
            'SELECT d.id, d.path, d.nama_asli, d.mime, pj.pemohon_id
             FROM pengajuan_dokumen d
             JOIN pengajuan pj ON pj.id = d.pengajuan_id
             WHERE d.id = ?',
            [$dokumenId]
        );
    }

    public static function dataSuratBalasan(int $pengajuanId): ?array
    {
        $pengajuan = Database::one(
            "SELECT pj.id, pj.pemohon_id, pj.nomor_pengajuan, pj.instansi_asal, pj.judul,
                    pj.tgl_mulai, pj.tgl_selesai, pj.jumlah_peserta,
                    u.nama AS nama_pemohon
             FROM pengajuan pj
             JOIN users u ON u.id = pj.pemohon_id
             WHERE pj.id = ? AND pj.jenis = 'pkl_magang' AND pj.status IN ('ditempatkan','berjalan','selesai')",
            [$pengajuanId]
        );
        if (!$pengajuan) {
            return null;
        }

        $pengajuan['alokasi'] = Database::all(
            'SELECT un.id AS unit_id, un.nama AS unit, pn.jumlah_peserta
             FROM penempatan pn
             JOIN unit_penempatan un ON un.id = pn.unit_id
             WHERE pn.pengajuan_id = ? ORDER BY un.nama',
            [$pengajuanId]
        );
        foreach ($pengajuan['alokasi'] as &$alokasi) {
            $alokasi['peserta'] = Database::all(
                'SELECT nama, no_identitas
                 FROM pengajuan_peserta pp
                 WHERE pp.pengajuan_id = ? AND pp.unit_id = ?
                 ORDER BY pp.nama',
                [$pengajuanId, $alokasi['unit_id']]
            );
        }
        unset($alokasi);
        return $pengajuan;
    }

    public static function unitAktif(): array
    {
        return Database::all(
            'SELECT id, nama FROM unit_penempatan WHERE aktif = 1 ORDER BY nama'
        );
    }
}
