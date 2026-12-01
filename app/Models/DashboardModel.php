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
}
