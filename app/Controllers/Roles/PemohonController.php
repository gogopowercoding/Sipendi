<?php
declare(strict_types=1);

final class PemohonController
{
    public function index(): void
    {
        Auth::require('pemohon');
        $user = Auth::user();
        View::render('roles/pemohon/dashboard', [
            'title' => 'Dashboard Pemohon',
            'nama' => $user['nama'],
            'jumlahAktif' => DashboardModel::hitungPengajuan('menunggu_verifikasi', (int) $user['id'])
                + DashboardModel::hitungPengajuan('dalam_proses', (int) $user['id']),
        ]);
    }
}
