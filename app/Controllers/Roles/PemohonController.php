<?php
declare(strict_types=1);

final class PemohonController
{
    public function index(): void
    {
        Auth::require('pemohon');
        $user = Auth::user();
        View::render('roles/pemohon/dashboard', [
            'title' => 'Dashboard Pemohon',
            'nama' => $user['nama'],
            'ringkasan' => DashboardModel::ringkasanPemohon((int) $user['id']),
            'jenisPengajuanPemohon' => DashboardModel::jenisPengajuanPemohon((int) $user['id']),
            'pengajuanTerbaru' => PklModel::pengajuanPemohon((int) $user['id']),
            'suratBalasan' => DashboardModel::suratBalasanPemohon((int) $user['id']),
            'notifikasiTerbaru' => DashboardModel::notifikasiTerbaru((int) $user['id']),
        ]);
    }

    public function dokumenBalasan(): void
    {
        Auth::require('pemohon');
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            http_response_code(404);
            exit('Dokumen tidak ditemukan.');
        }

        $dokumen = Database::one(
            "SELECT d.nama_asli, d.path, d.mime
             FROM pengajuan_dokumen d
             JOIN pengajuan pj ON pj.id = d.pengajuan_id
             JOIN surat_balasan sb ON sb.pengajuan_id = pj.id
             WHERE d.id = ? AND d.jenis = 'surat_balasan'
               AND pj.pemohon_id = ?
               AND pj.status IN ('ditempatkan', 'berjalan', 'selesai')",
            [$id, Auth::id()]
        );
        $folder = realpath(UPLOAD_PATH);
        $path = $dokumen ? realpath(UPLOAD_PATH . DIRECTORY_SEPARATOR . basename($dokumen['path'])) : false;
        if (
            !$dokumen
            || !$folder
            || !$path
            || !str_starts_with($path, $folder . DIRECTORY_SEPARATOR)
            || !is_file($path)
            || !is_readable($path)
            || $dokumen['mime'] !== 'application/pdf'
        ) {
            http_response_code(404);
            exit('Dokumen tidak ditemukan.');
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename*=UTF-8\'\'' . rawurlencode($dokumen['nama_asli']));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        if (readfile($path) === false) {
            throw new RuntimeException('Surat balasan gagal dibaca.');
        }
        exit;
    }
}
