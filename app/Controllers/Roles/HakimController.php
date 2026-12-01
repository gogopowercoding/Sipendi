<?php
declare(strict_types=1);

final class HakimController
{
    public function index(): void
    {
        Auth::require('hakim');
        View::render('roles/hakim/dashboard', [
            'title' => 'Dashboard Hakim',
            'jumlahKonfirmasi' => DashboardModel::hitungPenugasanHakim(Auth::id()),
        ]);
    }
}
