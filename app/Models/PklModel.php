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
            'SELECT nomor_pengajuan, judul, tgl_mulai, tgl_selesai, status, created_at
             FROM pengajuan
             WHERE pemohon_id = ? AND jenis = \'pkl_magang\'
             ORDER BY created_at DESC LIMIT 5',
            [$userId]
        );
    }

    public static function unitAktif(): array
    {
        return Database::all(
            'SELECT id, nama FROM unit_penempatan WHERE aktif = 1 ORDER BY nama'
        );
    }
}
