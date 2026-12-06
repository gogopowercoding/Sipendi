<?php
declare(strict_types=1);

function e(?string $s): string { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }

function redirect(string $page, array $query = []): never
{
    $q = http_build_query(['page' => $page] + $query);
    header('Location: index.php?' . $q);
    exit;
}

function flash(?string $msg = null, string $type = 'ok'): ?array
{
    if ($msg !== null) { $_SESSION['flash'] = ['msg' => $msg, 'type' => $type]; return null; }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">';
}

function csrf_check(): void
{
    $ok = isset($_POST['_csrf']) && hash_equals($_SESSION['csrf'] ?? '', (string) $_POST['_csrf']);
    if (!$ok) { http_response_code(419); exit('Sesi kedaluwarsa, muat ulang halaman.'); }
}

function tgl(?string $date): string
{
    if (!$date) return '-';
    $bln = ['', 'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $t = strtotime($date);
    return date('j', $t) . ' ' . $bln[(int) date('n', $t)] . ' ' . date('Y', $t);
}

const STATUS_LABEL = [
    'draft' => 'Draft', 'menunggu_verifikasi' => 'Menunggu Verifikasi', 'dalam_proses' => 'Dalam Proses',
    'disetujui' => 'Disetujui (menunggu penempatan)', 'ditempatkan' => 'Ditempatkan', 'berjalan' => 'Berjalan',
    'selesai' => 'Selesai', 'ditolak' => 'Ditolak', 'dibatalkan' => 'Dibatalkan',
];

const JENIS_LABEL = [
    'pkl_magang' => 'PKL / Magang',
    'penelitian_riset' => 'Penelitian / Riset',
    'skripsi_ta' => 'Skripsi / Tugas Akhir',
    'narasumber' => 'Narasumber',
];

function badge(string $status): string
{
    return '<span class="badge b-' . e($status) . '">' . e(STATUS_LABEL[$status] ?? $status) . '</span>';
}
