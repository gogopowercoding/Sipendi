<?php
declare(strict_types=1);

final class HukumController
{
    public function index(): void
    {
        Auth::require('hukum');
        View::render('roles/hukum/dashboard', [
            'title' => 'Dashboard Bagian Hukum',
            'ringkasan' => HukumModel::ringkasan(),
        ]);
    }

    public function verifikasiPengajuan(): void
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
                redirect('hukum-verifikasi');
            } catch (DomainException | InvalidArgumentException $e) {
                $error = $e->getMessage();
            } catch (RuntimeException $e) {
                error_log('Gagal memproses keputusan hukum: ' . $e->getMessage());
                $error = 'Keputusan verifikasi gagal disimpan. Silakan coba kembali atau hubungi administrator.';
            }
        }

        $antrian = PklModel::antrianVerifikasiHukum();
        foreach ($antrian as &$pengajuan) {
            $pengajuan['dokumen'] = PklModel::dokumenPengajuan((int) $pengajuan['id']);
            $pengajuan['peserta'] = PklModel::pesertaPengajuan((int) $pengajuan['id']);
        }
        unset($pengajuan);

        View::render('roles/hukum/verifikasi-pengajuan', [
            'title' => 'Verifikasi Pengajuan',
            'jumlahMenunggu' => DashboardModel::hitungPengajuan('menunggu_verifikasi')
                + DashboardModel::hitungPengajuan('dalam_proses'),
            'antrian' => $antrian,
            'error' => $error,
        ]);
    }

    public function manajemenKegiatan(): void
    {
        Auth::require('hukum');
        View::render('roles/hukum/manajemen-kegiatan', [
            'title' => 'Manajemen Kegiatan',
            'kegiatan' => HukumModel::kegiatan(),
        ]);
    }

    public function penunjukkanHakim(): void
    {
        Auth::require('hukum');
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            try {
                $pengajuanId = filter_var($_POST['pengajuan_id'] ?? null, FILTER_VALIDATE_INT);
                $hakimId = filter_var($_POST['hakim_id'] ?? null, FILTER_VALIDATE_INT);
                $peran = (string) ($_POST['peran'] ?? '');
                if ($pengajuanId === false || $pengajuanId < 1 || $hakimId === false || $hakimId < 1) {
                    throw new DomainException('Pengajuan dan hakim harus dipilih.');
                }

                PengajuanService::tunjukHakim($pengajuanId, $hakimId, $peran, Auth::id());
                flash('Hakim berhasil ditunjuk.');
                redirect('hukum-penunjukkan-hakim');
            } catch (DomainException | InvalidArgumentException $e) {
                $error = $e->getMessage();
            } catch (PDOException $e) {
                if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
                    throw $e;
                }
                $error = 'Hakim tersebut sudah ditunjuk untuk pengajuan dan peran yang sama.';
            }
        }

        $pengajuan = HukumModel::antrianPenunjukanHakim();
        foreach ($pengajuan as &$item) {
            $item['dokumen'] = HukumModel::dokumenPengajuan((int) $item['id']);
        }
        unset($item);

        View::render('roles/hukum/penunjukkan-hakim', [
            'title' => 'Penunjukkan Hakim',
            'error' => $error,
            'pengajuan' => $pengajuan,
            'hakim' => HukumModel::hakimAktif(),
        ]);
    }

    public function dataPelatihanHakim(): void
    {
        Auth::require('hukum');
        View::render('roles/hukum/data-pelatihan-hakim', [
            'title' => 'Data Pelatihan Hakim',
            'pelatihan' => HukumModel::dataPelatihanHakim(),
        ]);
    }

    public function jadwalKegiatan(): void
    {
        Auth::require('hukum');
        View::render('roles/hukum/jadwal-kegiatan', [
            'title' => 'Jadwal Kegiatan',
            'jadwal' => HukumModel::jadwalKegiatan(),
        ]);
    }

    public function laporan(): void
    {
        Auth::require('hukum');
        View::render('roles/hukum/laporan', [
            'title' => 'Laporan Bagian Hukum',
            'laporan' => HukumModel::laporan(),
        ]);
    }

    public function dokumentasi(): void
    {
        Auth::require('hukum');
        View::render('roles/hukum/dokumentasi', [
            'title' => 'Dokumentasi',
            'dokumentasi' => HukumModel::dokumentasi(),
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
             WHERE d.id = ? AND pj.status IN (
                 'menunggu_verifikasi', 'dalam_proses', 'disetujui', 'ditempatkan', 'berjalan', 'selesai'
             )
               AND (d.jenis <> 'surat_balasan' OR pj.status IN ('ditempatkan', 'berjalan', 'selesai'))",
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
