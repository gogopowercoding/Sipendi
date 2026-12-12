<?php
declare(strict_types=1);

session_start();
date_default_timezone_set('Asia/Jakarta');

define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'uploads');

$composerAutoload = BASE_PATH . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
}

// Muat .env sederhana
$envFile = BASE_PATH . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        $_ENV[trim($k)] = trim($v);
    }
}

function env(string $key, string $default = ''): string
{
    return $_ENV[$key] ?? getenv($key) ?: $default;
}

require_once __DIR__ . '/Core/Database.php';
require_once __DIR__ . '/Core/helpers.php';
require_once __DIR__ . '/Core/Auth.php';
require_once __DIR__ . '/Services/PengajuanService.php';
require_once __DIR__ . '/Services/SuratBalasanService.php';
require_once __DIR__ . '/Core/View.php';
require_once __DIR__ . '/Models/DashboardModel.php';
require_once __DIR__ . '/Models/HukumModel.php';
require_once __DIR__ . '/Models/HakimModel.php';
require_once __DIR__ . '/Models/PklModel.php';
require_once __DIR__ . '/Models/ChatHakimModel.php';
require_once __DIR__ . '/Controllers/HomeController.php';
require_once __DIR__ . '/Controllers/PklController.php';
require_once __DIR__ . '/Controllers/AuthController.php';
require_once __DIR__ . '/Controllers/ChatHakimController.php';
require_once __DIR__ . '/Controllers/Roles/PemohonController.php';
require_once __DIR__ . '/Controllers/Roles/HukumController.php';
require_once __DIR__ . '/Controllers/Roles/KesekretariatanController.php';
require_once __DIR__ . '/Controllers/Roles/HakimController.php';
require_once __DIR__ . '/Controllers/NotificationController.php';
require_once __DIR__ . '/Core/Router.php';
