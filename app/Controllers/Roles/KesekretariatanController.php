<?php
declare(strict_types=1);

final class KesekretariatanController
{
    public function index(): void
    {
        Auth::require('kesekretariatan');
        $activeView = (string) ($_GET['view'] ?? 'overview');
        if (!in_array($activeView, ['overview', 'antrean', 'jadwal', 'dokumen', 'notifikasi', 'rekap'], true)) {
            $activeView = 'overview';
        }
        $pageTitles = [
            'overview' => 'Dashboard Kepegawaian',
            'antrean' => 'Antrean Penempatan',
            'jadwal' => 'Jadwal Penempatan',
            'dokumen' => 'Dokumen Terbaru',
            'notifikasi' => 'Notifikasi',
            'rekap' => 'Rekapitulasi',
        ];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $id = filter_var($_POST['pengajuan_id'] ?? null, FILTER_VALIDATE_INT);
            $pesertaUnit = $_POST['peserta_unit'] ?? null;
            $catatan = trim((string) ($_POST['catatan'] ?? ''));
            try {
                if ($id === false || $id < 1 || !is_array($pesertaUnit)) {
                    throw new DomainException('Data penempatan tidak valid.');
                }
                $dokumenId = PengajuanService::tempatkan(
                    $id,
                    Auth::id(),
                    $pesertaUnit,
                    $catatan !== '' ? $catatan : null
                );
                flash('Penempatan berhasil ditetapkan. Surat balasan PDF telah diterbitkan Sekretariat.');
                redirect('dokumen', ['id' => $dokumenId]);
            } catch (DomainException | InvalidArgumentException $e) {
                flash($e->getMessage(), 'error');
            } catch (RuntimeException $e) {
                error_log('Gagal menetapkan penempatan atau menerbitkan surat balasan: ' . $e->getMessage());
                flash('Penempatan gagal diproses karena surat balasan PDF tidak berhasil diterbitkan. Silakan coba kembali atau hubungi administrator.', 'error');
            }
            redirect('dashboard', ['view' => 'antrean']);
        }

        $antrian = PklModel::antrianPenempatan();
        foreach ($antrian as &$pengajuan) {
            $pengajuan['peserta'] = PklModel::pesertaPengajuan((int) $pengajuan['id']);
        }
        unset($pengajuan);

        $userId = Auth::id();
        View::render('roles/kesekretariatan/dashboard', [
            'title' => $pageTitles[$activeView],
            'activeView' => $activeView,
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
        $dokumen = $id !== false && $id > 0 ? PklModel::dokumenSuratBalasan($id) : null;
        $user = Auth::user();
        if (!$dokumen || (!in_array($user['role'], ['kesekretariatan', 'pemohon'], true)
            || ($user['role'] === 'pemohon' && (int) $user['id'] !== (int) $dokumen['pemohon_id']))) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Surat balasan tidak ditemukan']);
            return;
        }
        redirect('dokumen', ['id' => (int) $dokumen['id']]);
    }
}
