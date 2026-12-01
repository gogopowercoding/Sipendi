<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';
require_once BASE_PATH . '/app/Core/View.php';
require_once BASE_PATH . '/app/Models/DashboardModel.php';
require_once BASE_PATH . '/app/Controllers/HomeController.php';
require_once BASE_PATH . '/app/Controllers/AuthController.php';
require_once BASE_PATH . '/app/Controllers/Roles/PemohonController.php';
require_once BASE_PATH . '/app/Controllers/Roles/HukumController.php';
require_once BASE_PATH . '/app/Controllers/Roles/KesekretariatanController.php';
require_once BASE_PATH . '/app/Controllers/Roles/HakimController.php';

$page = (string) ($_GET['page'] ?? 'home');

switch ($page) {
    case 'home':
        (new HomeController())->index();
        break;
    case 'pkl':
    case 'skripsi':
    case 'narasumber':
        (new HomeController())->layanan($page);
        break;
    case 'login':
        (new AuthController())->login();
        break;
    case 'logout':
        (new AuthController())->logout();
        break;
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
        break;
    default:
        http_response_code(404);
        View::render('errors/404', ['title' => 'Halaman tidak ditemukan']);
}
