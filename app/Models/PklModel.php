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
                    vh.catatan AS catatan_keputusan, pkl.butuh_pendampingan_hakim,
                    (SELECT h.nama_lengkap
                     FROM penugasan_hakim ph
                     JOIN hakim h ON h.id = ph.hakim_id
                     WHERE ph.pengajuan_id = pj.id AND ph.peran = 'pendamping_pkl'
                       AND ph.status NOT IN ('ditolak', 'dibatalkan')
                     ORDER BY ph.id DESC LIMIT 1) AS hakim_pendamping,
                    (SELECT ph.status
                     FROM penugasan_hakim ph
                     WHERE ph.pengajuan_id = pj.id AND ph.peran = 'pendamping_pkl'
                       AND ph.status NOT IN ('ditolak', 'dibatalkan')
                     ORDER BY ph.id DESC LIMIT 1) AS status_pendamping
             FROM pengajuan pj
             LEFT JOIN pengajuan_pkl pkl ON pkl.pengajuan_id = pj.id
             LEFT JOIN verifikasi_hukum vh ON vh.id = (
                 SELECT MAX(v.id) FROM verifikasi_hukum v WHERE v.pengajuan_id = pj.id
             )
             WHERE pj.pemohon_id = ? AND pj.jenis = 'pkl_magang'
             ORDER BY pj.created_at DESC LIMIT 10",
            [$userId]
        );
    }

    public static function antrianVerifikasiHukum(): array
    {
        return Database::all(
            "SELECT pj.id, pj.nomor_pengajuan, pj.jenis, pj.instansi_asal, pj.judul,
                    pj.tgl_mulai, pj.tgl_selesai, pj.jumlah_peserta, pj.keterangan, pj.status,
                    COALESCE(t.nama, u.nama, pj.instansi_asal) AS nama_pemohon,
                    COALESCE(t.email, u.email) AS email,
                    COALESCE(t.no_hp, u.no_hp) AS no_hp,
                    COALESCE(t.jenis_pemohon, pp.jenis_pemohon) AS jenis_pemohon,
                    COALESCE(t.no_identitas, pp.no_identitas) AS no_identitas,
                    COALESCE(t.institusi, pp.institusi, pj.instansi_asal) AS institusi_pemohon,
                    COALESCE(t.fakultas, pp.fakultas) AS fakultas,
                    COALESCE(t.program_studi, pp.program_studi) AS program_studi,
                    COALESCE(t.semester, pp.semester) AS semester,
                    COALESCE(t.alamat, pp.alamat) AS alamat,
                    up.nama AS unit_diminta,
                    pkl.butuh_pendampingan_hakim, pkl.bidang_pendampingan
             FROM pengajuan pj
             LEFT JOIN users u ON u.id = pj.pemohon_id
             LEFT JOIN profil_pemohon pp ON pp.user_id = pj.pemohon_id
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
                    COALESCE(t.nama, u.nama, pj.instansi_asal) AS nama_pemohon,
                    COALESCE(t.email, u.email) AS email, up.nama AS unit_diminta
             FROM pengajuan pj
             LEFT JOIN users u ON u.id = pj.pemohon_id
             LEFT JOIN pengajuan_pemohon_tamu t ON t.pengajuan_id = pj.id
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
            "SELECT d.id, d.nama_asli, d.jenis, d.ukuran_byte, d.mime
             FROM pengajuan_dokumen d
             JOIN pengajuan pj ON pj.id = d.pengajuan_id
             WHERE d.pengajuan_id = ?
               AND (d.jenis <> 'surat_balasan' OR pj.status IN ('ditempatkan', 'berjalan', 'selesai'))
             ORDER BY d.created_at",
            [$pengajuanId]
        );
    }

    public static function dokumen(int $dokumenId): ?array
    {
        return Database::one(
            'SELECT d.id, d.pengajuan_id, d.path, d.nama_asli, d.mime, d.jenis, pj.pemohon_id, pj.status
             FROM pengajuan_dokumen d
             JOIN pengajuan pj ON pj.id = d.pengajuan_id
             WHERE d.id = ?',
            [$dokumenId]
        );
    }

    public static function dokumenSuratBalasan(int $pengajuanId): ?array
    {
        return Database::one(
            "SELECT d.id, pj.pemohon_id
             FROM pengajuan pj
             JOIN surat_balasan sb ON sb.pengajuan_id = pj.id
             JOIN pengajuan_dokumen d ON d.pengajuan_id = pj.id AND d.jenis = 'surat_balasan'
             WHERE pj.id = ? AND pj.jenis = 'pkl_magang'
               AND pj.status IN ('ditempatkan', 'berjalan', 'selesai')
             ORDER BY d.created_at DESC, d.id DESC
             LIMIT 1",
            [$pengajuanId]
        );
    }

    public static function unitAktif(): array
    {
        return Database::all(
            'SELECT id, kode, nama FROM unit_penempatan WHERE aktif = 1 ORDER BY nama'
        );
    }

    public static function unitDenganKuotaRentang(string $mulai, string $selesai): array
    {
        $units = self::unitAktif();
        $awal = new DateTimeImmutable(substr($mulai, 0, 7) . '-01');
        $akhir = new DateTimeImmutable(substr($selesai, 0, 7) . '-01');

        foreach ($units as &$unit) {
            $unit['sisa'] = null;
            $unit['kuota_diatur'] = true;

            for ($bulan = $awal; $bulan <= $akhir; $bulan = $bulan->modify('+1 month')) {
                $kuota = Database::one(
                    'SELECT sisa FROM v_kuota_unit WHERE unit_id = ? AND periode = ?',
                    [(int) $unit['id'], $bulan->format('Y-m-01')]
                );
                if (!$kuota) {
                    $unit['kuota_diatur'] = false;
                    $unit['sisa'] = null;
                    break;
                }
                $sisa = (int) $kuota['sisa'];
                $unit['sisa'] = $unit['sisa'] === null ? $sisa : min((int) $unit['sisa'], $sisa);
            }
        }
        unset($unit);

        return $units;
    }

    public static function daftarKuota(): array
    {
        return Database::all(
            'SELECT k.id, k.unit_id, k.periode, k.kuota, u.nama AS unit,
                    COALESCE(v.sisa, k.kuota) AS sisa
             FROM kuota_unit k
             JOIN unit_penempatan u ON u.id = k.unit_id
             LEFT JOIN v_kuota_unit v ON v.unit_id = k.unit_id AND v.periode = k.periode
             ORDER BY k.periode DESC, u.nama'
        );
    }
}
