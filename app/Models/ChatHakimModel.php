<?php
declare(strict_types=1);

final class ChatHakimModel
{
    /** @return array<int,array<string,mixed>> */
    public static function percakapan(int $userId, string $role): array
    {
        if (!in_array($role, ['pemohon', 'hakim'], true)) {
            throw new InvalidArgumentException('Role tidak dapat mengakses chat.');
        }

        $pemilik = $role === 'pemohon' ? 'pj.pemohon_id' : 'h.user_id';

        return Database::all(
            "SELECT pj.id AS pengajuan_id, ph.hakim_id, pj.nomor_pengajuan, pj.judul,
                    pj.jenis, COALESCE(h.nama_lengkap, hu.nama) AS hakim_nama,
                    COALESCE(u.nama, t.nama, pj.instansi_asal) AS pemohon_nama,
                    ph.peran, pesan.isi AS pesan_terakhir, pesan.created_at AS pesan_at
             FROM pengajuan pj
             JOIN (
                 SELECT pengajuan_id, hakim_id,
                        GROUP_CONCAT(DISTINCT peran ORDER BY peran SEPARATOR ', ') AS peran
                 FROM penugasan_hakim
                 WHERE status NOT IN ('ditolak', 'dibatalkan')
                 GROUP BY pengajuan_id, hakim_id
             ) ph ON ph.pengajuan_id = pj.id
             JOIN hakim h ON h.id = ph.hakim_id
             JOIN users hu ON hu.id = h.user_id
             LEFT JOIN users u ON u.id = pj.pemohon_id
             LEFT JOIN pengajuan_pemohon_tamu t ON t.pengajuan_id = pj.id
             LEFT JOIN chat_hakim_pesan pesan ON pesan.id = (
                 SELECT MAX(cp.id)
                 FROM chat_hakim_pesan cp
                 WHERE cp.pengajuan_id = pj.id AND cp.hakim_id = ph.hakim_id
             )
             WHERE $pemilik = ?
               AND pj.status NOT IN ('ditolak', 'dibatalkan')
             ORDER BY COALESCE(pesan.created_at, pj.updated_at) DESC, pj.id DESC, ph.hakim_id",
            [$userId]
        );
    }

    /** @return array<string,mixed>|null */
    public static function detail(int $pengajuanId, int $hakimId, int $userId, string $role): ?array
    {
        if (!in_array($role, ['pemohon', 'hakim'], true)) {
            throw new InvalidArgumentException('Role tidak dapat mengakses chat.');
        }

        $pemilik = $role === 'pemohon' ? 'pj.pemohon_id' : 'h.user_id';

        return Database::one(
            "SELECT pj.id AS pengajuan_id, ph.hakim_id, pj.nomor_pengajuan, pj.judul,
                    pj.jenis, COALESCE(h.nama_lengkap, hu.nama) AS hakim_nama,
                    COALESCE(u.nama, t.nama, pj.instansi_asal) AS pemohon_nama,
                    ph.peran
             FROM pengajuan pj
             JOIN penugasan_hakim ph
               ON ph.pengajuan_id = pj.id AND ph.hakim_id = ?
              AND ph.status NOT IN ('ditolak', 'dibatalkan')
             JOIN hakim h ON h.id = ph.hakim_id
             JOIN users hu ON hu.id = h.user_id
             LEFT JOIN users u ON u.id = pj.pemohon_id
             LEFT JOIN pengajuan_pemohon_tamu t ON t.pengajuan_id = pj.id
             WHERE pj.id = ? AND $pemilik = ?
               AND pj.status NOT IN ('ditolak', 'dibatalkan')
             LIMIT 1",
            [$hakimId, $pengajuanId, $userId]
        );
    }

    /** @return array<int,array<string,mixed>> */
    public static function pesan(int $pengajuanId, int $hakimId, int $userId, string $role): array
    {
        if (!self::detail($pengajuanId, $hakimId, $userId, $role)) {
            throw new DomainException('Percakapan tidak ditemukan atau Anda tidak memiliki akses.');
        }

        return Database::all(
            "SELECT cp.id, cp.pengirim_user_id, cp.isi, cp.created_at
             FROM (
                 SELECT id, pengirim_user_id, isi, created_at
                 FROM chat_hakim_pesan
                 WHERE pengajuan_id = ? AND hakim_id = ?
                 ORDER BY id DESC
                 LIMIT 200
             ) cp
             ORDER BY cp.id",
            [$pengajuanId, $hakimId]
        );
    }

    public static function kirimPesan(
        int $pengajuanId,
        int $hakimId,
        int $userId,
        string $role,
        string $isi
    ): void {
        $isi = trim($isi);
        if ($isi === '' || mb_strlen($isi, 'UTF-8') > 4000) {
            throw new DomainException('Pesan wajib diisi dan maksimal 4.000 karakter.');
        }
        if (!self::detail($pengajuanId, $hakimId, $userId, $role)) {
            throw new DomainException('Percakapan tidak ditemukan atau Anda tidak memiliki akses.');
        }

        Database::insert(
            'INSERT INTO chat_hakim_pesan (pengajuan_id, hakim_id, pengirim_user_id, isi) VALUES (?, ?, ?, ?)',
            [$pengajuanId, $hakimId, $userId, $isi]
        );
    }
}
