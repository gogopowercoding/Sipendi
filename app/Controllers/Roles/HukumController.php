<?php
declare(strict_types=1);

final class HukumController
{
    public function index(): void
    {
        Auth::require('hukum');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $id = filter_var($_POST['pengajuan_id'] ?? null, FILTER_VALIDATE_INT);
            $keputusan = (string) ($_POST['keputusan'] ?? '');
            $catatan = trim((string) ($_POST['catatan'] ?? ''));
            if ($keputusan === 'tolak' && $catatan === '') {
                flash('Catatan wajib diisi saat menolak pengajuan.', 'error');
                redirect('dashboard');
            }
            try {
                if ($id === false || $id < 1) {
                    throw new DomainException('Pengajuan tidak valid.');
                }
                PengajuanService::verifikasiHukum(
                    $id,
                    Auth::id(),
                    $keputusan,
                    $catatan !== '' ? $catatan : null
                );
                flash('Keputusan verifikasi berhasil disimpan.');
            } catch (DomainException | InvalidArgumentException $e) {
                flash($e->getMessage(), 'error');
            }
            redirect('dashboard');
        }

        $antrian = PklModel::antrianVerifikasiHukum();
        foreach ($antrian as &$pengajuan) {
            $pengajuan['dokumen'] = PklModel::dokumenPengajuan((int) $pengajuan['id']);
        }
        unset($pengajuan);

        View::render('roles/hukum/dashboard', [
            'title' => 'Dashboard Bagian Hukum',
            'jumlahMenunggu' => DashboardModel::hitungPengajuan('menunggu_verifikasi')
                + DashboardModel::hitungPengajuan('dalam_proses'),
            'antrian' => $antrian,
        ]);
    }
}
