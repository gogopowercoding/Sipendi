<?php
declare(strict_types=1);

final class HukumController
{
    public function index(): void
    {
        Auth::require('hukum');
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            try {
                $id = filter_var($_POST['pengajuan_id'] ?? null, FILTER_VALIDATE_INT);
                $keputusan = (string) ($_POST['keputusan'] ?? '');
                $catatan = trim((string) ($_POST['catatan'] ?? ''));
                if ($id === false || $id < 1) {
                    throw new DomainException('Pengajuan tidak valid.');
                }
                PengajuanService::verifikasiHukum(
                    $id,
                    Auth::id(),
                    $keputusan,
                    $catatan !== '' ? $catatan : null
                );
                flash('Keputusan verifikasi berhasil disimpan.');
                redirect('dashboard');
            } catch (DomainException | InvalidArgumentException $e) {
                $error = $e->getMessage();
            } catch (RuntimeException $e) {
                error_log('Gagal memproses keputusan hukum: ' . $e->getMessage());
                $error = 'Keputusan belum disimpan karena surat balasan gagal dibuat. Periksa instalasi PDF dan aset surat resmi.';
            }
        }

        $antrian = PklModel::antrianVerifikasiHukum();
        foreach ($antrian as &$pengajuan) {
            $pengajuan['dokumen'] = PklModel::dokumenPengajuan((int) $pengajuan['id']);
        }
        unset($pengajuan);

        View::render('roles/hukum/dashboard', [
            'title' => 'Dashboard Bagian Hukum',
            'jumlahMenunggu' => DashboardModel::hitungPengajuan('menunggu_verifikasi')
                + DashboardModel::hitungPengajuan('dalam_proses'),
            'antrian' => $antrian,
            'error' => $error,
        ]);
    }

    public function dokumen(): void
    {
        Auth::require('hukum');
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            http_response_code(404);
            exit('Dokumen tidak ditemukan.');
        }

        $dokumen = Database::one(
            "SELECT d.nama_asli, d.path, d.mime
             FROM pengajuan_dokumen d
             JOIN pengajuan pj ON pj.id = d.pengajuan_id
             WHERE d.id = ? AND pj.status IN ('menunggu_verifikasi', 'dalam_proses')",
            [$id]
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
            || !in_array($dokumen['mime'], ['application/pdf', 'image/jpeg', 'image/png'], true)
        ) {
            http_response_code(404);
            exit('Dokumen tidak ditemukan.');
        }

        header('Content-Type: ' . $dokumen['mime']);
        header('Content-Disposition: attachment; filename*=UTF-8\'\'' . rawurlencode($dokumen['nama_asli']));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        if (readfile($path) === false) {
            throw new RuntimeException('Dokumen pengajuan gagal dibaca.');
        }
        exit;
    }
}
