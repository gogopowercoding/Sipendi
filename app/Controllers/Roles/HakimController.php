<?php
declare(strict_types=1);

final class HakimController
{
    public function index(): void
    {
        Auth::require('hakim');
        $activeView = (string) ($_GET['view'] ?? 'overview');
        if (!in_array($activeView, ['overview', 'jadwal', 'pengingat', 'dokumen', 'surat-tugas', 'pengajuan-terkait'], true)) {
            $activeView = 'overview';
        }
        $pageTitles = [
            'overview' => 'Dashboard Hakim',
            'jadwal' => 'Jadwal Kegiatan',
            'pengingat' => 'Pengingat',
            'dokumen' => 'Proposal / Makalah',
            'surat-tugas' => 'Surat Tugas',
            'pengajuan-terkait' => 'Pengajuan Terkait',
        ];
        View::render('roles/hakim/dashboard', [
            'title' => $pageTitles[$activeView],
            'activeView' => $activeView,
            'dashboard' => HakimModel::dashboard(Auth::id()),
            'notifikasi' => DashboardModel::notifikasiTerbaru(Auth::id()),
        ]);
    }

    public function profil(): void
    {
        Auth::require('hakim');
        View::render('roles/hakim/profil', [
            'title' => 'Profil Saya',
            'profil' => HakimModel::profil(Auth::id()),
        ]);
    }

    public function pengaturan(): void
    {
        Auth::require('hakim');
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $kataSandiSaatIni = (string) ($_POST['kata_sandi_saat_ini'] ?? '');
            $kataSandiBaru = (string) ($_POST['kata_sandi_baru'] ?? '');
            $konfirmasi = (string) ($_POST['konfirmasi_kata_sandi'] ?? '');
            $akun = Database::one(
                'SELECT password_hash FROM users WHERE id = ? AND aktif = 1',
                [Auth::id()]
            );

            if (!$akun || !password_verify($kataSandiSaatIni, $akun['password_hash'])) {
                $error = 'Kata sandi saat ini tidak sesuai.';
            } elseif (mb_strlen($kataSandiBaru, 'UTF-8') < 8 || strlen($kataSandiBaru) > 72) {
                $error = 'Kata sandi baru harus minimal 8 karakter dan maksimal 72 byte.';
            } elseif (!hash_equals($kataSandiBaru, $konfirmasi)) {
                $error = 'Konfirmasi kata sandi baru tidak sama.';
            } elseif (password_verify($kataSandiBaru, $akun['password_hash'])) {
                $error = 'Kata sandi baru harus berbeda dari kata sandi saat ini.';
            } else {
                Database::run(
                    'UPDATE users SET password_hash = ? WHERE id = ?',
                    [password_hash($kataSandiBaru, PASSWORD_DEFAULT), Auth::id()]
                );
                session_regenerate_id(true);
                flash('Kata sandi berhasil diperbarui.');
                redirect('hakim-pengaturan');
            }
        }

        View::render('roles/hakim/pengaturan', [
            'title' => 'Pengaturan Hakim',
            'error' => $error,
        ]);
    }

    public function konfirmasiPenugasan(): void
    {
        Auth::require('hakim');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        csrf_check();
        $penugasanId = filter_var($_POST['penugasan_id'] ?? null, FILTER_VALIDATE_INT);
        $keputusan = (string) ($_POST['keputusan'] ?? '');
        if ($penugasanId === false || $penugasanId < 1 || !in_array($keputusan, ['terima', 'tolak'], true)) {
            flash('Data konfirmasi penugasan tidak valid.', 'error');
            redirect('dashboard', ['view' => 'pengajuan-terkait']);
        }

        try {
            PengajuanService::konfirmasiHakim($penugasanId, Auth::hakimId() ?? 0, $keputusan === 'terima');
            flash($keputusan === 'terima' ? 'Penugasan berhasil diterima.' : 'Penugasan berhasil ditolak.');
        } catch (DomainException $e) {
            flash($e->getMessage(), 'error');
        }

        redirect('dashboard', ['view' => 'pengajuan-terkait']);
    }
}
