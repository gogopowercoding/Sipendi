<?php
declare(strict_types=1);

final class Router
{
    public static function dispatch(): void
    {
        $page = (string) ($_GET['page'] ?? 'home');

        switch ($page) {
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
            case 'dokumen-balasan':
                (new PemohonController())->dokumenBalasan();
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
