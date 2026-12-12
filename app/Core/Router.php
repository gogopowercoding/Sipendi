<?php
declare(strict_types=1);

final class Router
{
    public static function dispatch(): void
    {
        $page = (string) ($_GET['page'] ?? 'home');

        switch ($page) {
            case 'logo':
                $logoPath = UPLOAD_PATH . DIRECTORY_SEPARATOR . 'sipendi_logo.png';
                if (!is_file($logoPath) || !is_readable($logoPath)) {
                    http_response_code(404);
                    return;
                }

                header('Content-Type: image/png');
                header('X-Content-Type-Options: nosniff');
                header('Cache-Control: public, max-age=86400');
                if (readfile($logoPath) === false) {
                    http_response_code(500);
                }
                return;
            case 'home':
                (new HomeController())->index();
                return;
            case 'pkl':
                (new PklController())->index();
                return;
            case 'riset':
            case 'skripsi':
            case 'narasumber':
                (new HomeController())->layanan($page);
                return;
            case 'login':
                (new AuthController())->login();
                return;
            case 'register':
                (new AuthController())->register();
                return;
            case 'cek-pengajuan':
                (new AuthController())->cekPengajuan();
                return;
            case 'buat-akun-pemohon':
                (new AuthController())->buatAkunPemohon();
                return;
            case 'logout':
                (new AuthController())->logout();
                return;
            case 'dashboard':
                $role = Auth::role();
                $controllers = [
                    'pemohon' => PemohonController::class,
                    'hukum' => HukumController::class,
                    'kesekretariatan' => KesekretariatanController::class,
                    'hakim' => HakimController::class,
                ];
                if ($role === null || !isset($controllers[$role])) {
                    redirect('login');
                }
                (new $controllers[$role]())->index();
                return;
            case 'hakim-profil':
                (new HakimController())->profil();
                return;
            case 'hakim-pengaturan':
                (new HakimController())->pengaturan();
                return;
            case 'hakim-konfirmasi-penugasan':
                (new HakimController())->konfirmasiPenugasan();
                return;
            case 'notifikasi-baca':
                (new NotificationController())->markRead();
                return;
            case 'hukum-verifikasi':
                (new HukumController())->verifikasiPengajuan();
                return;
            case 'hukum-kegiatan':
                (new HukumController())->manajemenKegiatan();
                return;
            case 'hukum-penunjukkan-hakim':
                (new HukumController())->penunjukkanHakim();
                return;
            case 'hukum-pelatihan-hakim':
                (new HukumController())->dataPelatihanHakim();
                return;
            case 'hukum-jadwal-kegiatan':
                (new HukumController())->jadwalKegiatan();
                return;
            case 'hukum-laporan':
                (new HukumController())->laporan();
                return;
            case 'hukum-dokumentasi':
                (new HukumController())->dokumentasi();
                return;
            case 'hukum-dokumentasi-file':
                (new HukumController())->fileDokumentasi();
                return;
            case 'dokumen-balasan':
                (new PemohonController())->dokumenBalasan();
                return;
            case 'chat-hakim':
                (new ChatHakimController())->index();
                return;
            case 'surat-balasan':
                (new KesekretariatanController())->suratBalasan();
                return;
            case 'dokumen':
                (new PklController())->dokumen();
                return;
            case 'dokumen-pengajuan':
                (new HukumController())->dokumen();
                return;
            default:
                http_response_code(404);
                View::render('errors/404', ['title' => 'Halaman tidak ditemukan']);
        }
    }
}
