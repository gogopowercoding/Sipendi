<?php
declare(strict_types=1);

final class KesekretariatanController
{
    public function index(): void
    {
        Auth::require('kesekretariatan');
        View::render('roles/kesekretariatan/dashboard', [
            'title' => 'Dashboard Kesekretariatan',
            'jumlahPerluPenempatan' => DashboardModel::hitungPengajuan('disetujui'),
        ]);
    }
}
