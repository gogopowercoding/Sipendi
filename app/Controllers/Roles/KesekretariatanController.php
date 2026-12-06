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
            try {
                $aksi = (string) ($_POST['aksi'] ?? '');
                $id = filter_var($_POST['pengajuan_id'] ?? null, FILTER_VALIDATE_INT);
                if ($id === false || $id < 1) {
                    throw new DomainException('Pengajuan tidak valid.');
                }

                if ($aksi === 'ubah_status') {
                    $status = (string) ($_POST['status'] ?? '');
                    PengajuanService::perbaruiStatusKegiatan($id, Auth::id(), 'kesekretariatan', $status);
                    flash('Status kegiatan PKL/Magang berhasil diperbarui.');
                    redirect('dashboard', ['view' => 'jadwal']);
                }
                if ($aksi !== 'tempatkan') {
                    throw new DomainException('Aksi pengajuan tidak valid.');
                }

                $pesertaUnit = $_POST['peserta_unit'] ?? null;
                $catatan = trim((string) ($_POST['catatan'] ?? ''));
                if (!is_array($pesertaUnit)) {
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
                if ($aksi === 'ubah_status') {
                    error_log('Gagal memperbarui status kegiatan PKL/Magang: ' . $e->getMessage());
                    flash('Status kegiatan gagal diperbarui. Silakan coba kembali atau hubungi administrator.', 'error');
                } else {
                    error_log('Gagal menetapkan penempatan atau menerbitkan surat balasan: ' . $e->getMessage());
                    flash('Penempatan gagal diproses karena surat balasan PDF tidak berhasil diterbitkan. Silakan coba kembali atau hubungi administrator.', 'error');
                }
            }
            redirect('dashboard', ['view' => $aksi === 'ubah_status' ? 'jadwal' : 'antrean']);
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
