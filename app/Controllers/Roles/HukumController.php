<?php
declare(strict_types=1);

final class HukumController
{
    public function index(): void
    {
        Auth::require('hukum');
        View::render('roles/hukum/dashboard', [
            'title' => 'Dashboard Bagian Hukum',
            'jumlahMenunggu' => DashboardModel::hitungPengajuan('menunggu_verifikasi'),
        ]);
    }
}
