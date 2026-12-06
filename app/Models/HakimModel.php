<?php
declare(strict_types=1);

final class HakimModel
{
    /** @return array<string,mixed>|null */
    public static function profil(int $userId): ?array
    {
        return Database::one(
            'SELECT h.id AS hakim_id, h.nama_lengkap, h.nip, h.jabatan, h.bio,
                    h.bersedia_narasumber, u.nama AS nama_akun, u.email, u.no_hp,
                    un.nama AS unit
             FROM users u
             LEFT JOIN hakim h ON h.user_id = u.id
             LEFT JOIN unit_penempatan un ON un.id = h.unit_id
             WHERE u.id = ?',
            [$userId]
        );
    }

    /** @return array<string,mixed> */
    public static function dashboard(int $userId): array
    {
        $profil = Database::one(
            'SELECT id, nama_lengkap, jabatan FROM hakim WHERE user_id = ?',
            [$userId]
        );
        $hakimId = (int) ($profil['id'] ?? 0);

        $ringkasan = Database::one(
            "SELECT
                (SELECT COUNT(DISTINCT ph.id)
                 FROM penugasan_hakim ph
                 JOIN pengajuan pj ON pj.id = ph.pengajuan_id
                 WHERE ph.hakim_id = ?
                   AND ph.status NOT IN ('ditolak', 'dibatalkan')
                   AND pj.status IN ('disetujui', 'ditempatkan', 'berjalan')
                   AND pj.tgl_selesai >= CURDATE()) AS jadwal_mendatang,
                (SELECT COUNT(*) FROM penugasan_hakim ph
                 JOIN pengajuan pj ON pj.id = ph.pengajuan_id
                 WHERE ph.hakim_id = ? AND ph.status = 'menunggu_konfirmasi'
                   AND pj.status NOT IN ('ditolak', 'dibatalkan')) AS menunggu_konfirmasi,
                (SELECT COUNT(DISTINCT d.id)
                 FROM pengajuan_dokumen d
                 JOIN penugasan_hakim ph ON ph.pengajuan_id = d.pengajuan_id
                 WHERE ph.hakim_id = ? AND ph.status NOT IN ('ditolak', 'dibatalkan')
                   AND d.jenis = 'proposal') AS jumlah_proposal,
                (SELECT COUNT(DISTINCT d.id)
                 FROM pengajuan_dokumen d
                 JOIN penugasan_hakim ph ON ph.pengajuan_id = d.pengajuan_id
                 WHERE ph.hakim_id = ? AND ph.status NOT IN ('ditolak', 'dibatalkan')
                   AND ph.peran <> 'informasi'
                   AND d.jenis = 'surat_tugas') AS jumlah_surat_tugas,
                (SELECT COUNT(*) FROM notifikasi
                 WHERE user_id = ? AND dibaca_at IS NULL) AS notifikasi_baru",
            [$hakimId, $hakimId, $hakimId, $hakimId, $userId]
        );

        $jadwal = Database::all(
            "SELECT ph.id, ph.peran, ph.status AS status_penugasan,
                    pj.id AS pengajuan_id, pj.nomor_pengajuan, pj.jenis, pj.judul,
                    pj.instansi_asal, pj.status AS status_pengajuan,
                    COALESCE(pn.tgl_mulai, pj.tgl_mulai) AS tgl_mulai,
                    COALESCE(pn.tgl_selesai, pj.tgl_selesai) AS tgl_selesai,
                    COALESCE(pn.unit_penempatan, 'Belum ditentukan') AS unit_penempatan
             FROM penugasan_hakim ph
             JOIN pengajuan pj ON pj.id = ph.pengajuan_id
             LEFT JOIN (
                 SELECT pn.pengajuan_id, MIN(pn.tgl_mulai) AS tgl_mulai,
                        MAX(pn.tgl_selesai) AS tgl_selesai,
                        GROUP_CONCAT(DISTINCT un.nama ORDER BY un.nama SEPARATOR ', ') AS unit_penempatan
                 FROM penempatan pn
                 JOIN unit_penempatan un ON un.id = pn.unit_id
                 GROUP BY pn.pengajuan_id
             ) pn ON pn.pengajuan_id = pj.id
             WHERE ph.hakim_id = ?
               AND ph.status NOT IN ('ditolak', 'dibatalkan')
               AND pj.status IN ('disetujui', 'ditempatkan', 'berjalan', 'selesai')
               AND COALESCE(pn.tgl_selesai, pj.tgl_selesai) >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
             ORDER BY COALESCE(pn.tgl_mulai, pj.tgl_mulai), pj.id
             LIMIT 12",
            [$hakimId]
        );

        $dokumen = Database::all(
            "SELECT DISTINCT d.id, d.jenis, d.nama_asli, d.created_at,
                    pj.nomor_pengajuan, pj.judul
             FROM pengajuan_dokumen d
             JOIN pengajuan pj ON pj.id = d.pengajuan_id
             JOIN penugasan_hakim ph ON ph.pengajuan_id = pj.id
             WHERE ph.hakim_id = ?
               AND ph.status NOT IN ('ditolak', 'dibatalkan')
               AND pj.status NOT IN ('ditolak', 'dibatalkan')
               AND d.jenis IN ('proposal', 'surat_tugas')
               AND (d.jenis <> 'surat_tugas' OR ph.peran <> 'informasi')
             ORDER BY d.created_at DESC, d.id DESC
             LIMIT 12",
            [$hakimId]
        );

        $pengajuanTerkait = Database::all(
            "SELECT pj.id, pj.nomor_pengajuan, pj.judul, pj.jenis, pj.status,
                    pj.updated_at, COALESCE(u.nama, pj.instansi_asal) AS nama_pemohon,
                    roles.peran
             FROM pengajuan pj
             JOIN (
                 SELECT pengajuan_id,
                        GROUP_CONCAT(DISTINCT peran ORDER BY peran SEPARATOR ', ') AS peran
                 FROM penugasan_hakim
                 WHERE hakim_id = ? AND status NOT IN ('ditolak', 'dibatalkan')
                 GROUP BY pengajuan_id
             ) roles ON roles.pengajuan_id = pj.id
             LEFT JOIN users u ON u.id = pj.pemohon_id
             ORDER BY pj.updated_at DESC, pj.id DESC
             LIMIT 5",
            [$hakimId]
        );

        $penugasanMenunggu = Database::all(
            "SELECT ph.id, ph.peran, ph.catatan, ph.created_at,
                    pj.nomor_pengajuan, pj.jenis, pj.judul, pj.instansi_asal,
                    pj.tgl_mulai, pj.tgl_selesai,
                    COALESCE(u.nama, t.nama, pj.instansi_asal) AS nama_pemohon
             FROM penugasan_hakim ph
             JOIN pengajuan pj ON pj.id = ph.pengajuan_id
             LEFT JOIN users u ON u.id = pj.pemohon_id
             LEFT JOIN pengajuan_pemohon_tamu t ON t.pengajuan_id = pj.id
             WHERE ph.hakim_id = ? AND ph.status = 'menunggu_konfirmasi'
               AND pj.status NOT IN ('ditolak', 'dibatalkan')
             ORDER BY ph.created_at DESC, ph.id DESC",
            [$hakimId]
        );

        return [
            'profil' => $profil,
            'ringkasan' => [
                'jadwal_mendatang' => (int) ($ringkasan['jadwal_mendatang'] ?? 0),
                'menunggu_konfirmasi' => (int) ($ringkasan['menunggu_konfirmasi'] ?? 0),
                'jumlah_proposal' => (int) ($ringkasan['jumlah_proposal'] ?? 0),
                'jumlah_surat_tugas' => (int) ($ringkasan['jumlah_surat_tugas'] ?? 0),
                'notifikasi_baru' => (int) ($ringkasan['notifikasi_baru'] ?? 0),
            ],
            'jadwal' => $jadwal,
            'dokumen' => $dokumen,
            'pengajuan_terkait' => $pengajuanTerkait,
            'penugasan_menunggu' => $penugasanMenunggu,
        ];
    }
}