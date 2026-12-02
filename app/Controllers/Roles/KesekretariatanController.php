<?php
declare(strict_types=1);

final class KesekretariatanController
{
    public function index(): void
    {
        Auth::require('kesekretariatan');
        $userId = Auth::id();

        View::render('roles/kesekretariatan/dashboard', [
            'title' => 'Dashboard Kesekretariatan',
            'ringkasan' => DashboardModel::ringkasanKesekretariatan($userId),
            'antreanPenempatan' => DashboardModel::antreanPenempatan(),
            'jadwalPenempatan' => DashboardModel::jadwalPenempatan(),
            'notifikasiTerbaru' => DashboardModel::notifikasiTerbaru($userId),
            'dokumenTerbaru' => DashboardModel::dokumenTerbaru(),
            'rekapLayanan' => DashboardModel::rekapLayananKesekretariatan(),
        ]);
    }
}
