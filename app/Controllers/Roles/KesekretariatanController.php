<?php
declare(strict_types=1);

final class KesekretariatanController
{
    public function index(): void
    {
        Auth::require('kesekretariatan');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $id = filter_var($_POST['pengajuan_id'] ?? null, FILTER_VALIDATE_INT);
            $pesertaUnit = $_POST['peserta_unit'] ?? null;
            $catatan = trim((string) ($_POST['catatan'] ?? ''));
            try {
                if ($id === false || $id < 1 || !is_array($pesertaUnit)) {
                    throw new DomainException('Data penempatan tidak valid.');
                }
                PengajuanService::tempatkan(
                    $id,
                    Auth::id(),
                    $pesertaUnit,
                    $catatan !== '' ? $catatan : null
                );
                flash('Penempatan berhasil ditetapkan. Surat balasan dummy sudah tersedia untuk dicetak.');
                redirect('surat-balasan', ['id' => $id]);
            } catch (DomainException | InvalidArgumentException $e) {
                flash($e->getMessage(), 'error');
            }
            redirect('dashboard');
        }

        $antrian = PklModel::antrianPenempatan();
        foreach ($antrian as &$pengajuan) {
            $pengajuan['peserta'] = PklModel::pesertaPengajuan((int) $pengajuan['id']);
        }
        unset($pengajuan);

        $userId = Auth::id();
        View::render('roles/kesekretariatan/dashboard', [
            'title' => 'Dashboard Kepegawaian',
            'ringkasan' => DashboardModel::ringkasanKesekretariatan($userId),
            'antreanPenempatan' => $antrian,
            'antrian' => $antrian,
            'jumlahPerluPenempatan' => count($antrian),
            'units' => PklModel::unitAktif(),
            'jadwalPenempatan' => DashboardModel::jadwalPenempatan(),
            'notifikasiTerbaru' => DashboardModel::notifikasiTerbaru($userId),
            'dokumenTerbaru' => DashboardModel::dokumenTerbaru(),
            'rekapLayanan' => DashboardModel::rekapLayananKesekretariatan(),
        ]);
    }

    public function suratBalasan(): void
    {
        Auth::require();
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $data = $id !== false && $id > 0 ? PklModel::dataSuratBalasan($id) : null;
        $user = Auth::user();
        if (!$data || (!in_array($user['role'], ['kesekretariatan', 'pemohon'], true)
            || ($user['role'] === 'pemohon' && (int) $user['id'] !== (int) $data['pemohon_id']))) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Surat balasan tidak ditemukan']);
            return;
        }
        View::render('roles/kesekretariatan/surat-balasan', [
            'title' => 'Surat Balasan Dummy',
            'surat' => $data,
        ]);
    }
}
