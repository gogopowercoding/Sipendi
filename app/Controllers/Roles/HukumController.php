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
            'notifikasi' => DashboardModel::notifikasiTerbaru(Auth::id()),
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
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            try {
                if ((string) ($_POST['aksi'] ?? '') !== 'ubah_status') {
                    throw new DomainException('Aksi status kegiatan tidak valid.');
                }
                $id = filter_var($_POST['pengajuan_id'] ?? null, FILTER_VALIDATE_INT);
                $status = (string) ($_POST['status'] ?? '');
                if ($id === false || $id < 1) {
                    throw new DomainException('Pengajuan tidak valid.');
                }
                PengajuanService::perbaruiStatusKegiatan($id, Auth::id(), 'hukum', $status);
                flash('Status kegiatan berhasil diperbarui.');
                redirect('hukum-kegiatan');
            } catch (DomainException | InvalidArgumentException $e) {
                $error = $e->getMessage();
            } catch (RuntimeException $e) {
                error_log('Gagal memperbarui status kegiatan Hukum: ' . $e->getMessage());
                $error = 'Status kegiatan gagal diperbarui. Silakan coba kembali atau hubungi administrator.';
            }
        }

        View::render('roles/hukum/manajemen-kegiatan', [
            'title' => 'Manajemen Kegiatan',
            'error' => $error,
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
                $aksi = (string) ($_POST['aksi'] ?? '');
                if ($aksi === 'unggah_surat_tugas') {
                    $pengajuanId = filter_var($_POST['pengajuan_id'] ?? null, FILTER_VALIDATE_INT);
                    if ($pengajuanId === false || $pengajuanId < 1) {
                        throw new DomainException('Pengajuan tidak valid.');
                    }
                    if (!HukumModel::hakimTerkonfirmasiUntukPengajuan($pengajuanId)) {
                        throw new DomainException('Surat tugas dapat diunggah setelah Hakim menerima penugasan.');
                    }

                    $file = $_FILES['surat_tugas'] ?? [];
                    $uploadError = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
                    if ($uploadError === UPLOAD_ERR_NO_FILE) {
                        throw new DomainException('Unggah surat tugas dalam format PDF.');
                    }
                    if (in_array($uploadError, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
                        throw new DomainException('Ukuran surat tugas maksimal 5 MB.');
                    }
                    if ($uploadError !== UPLOAD_ERR_OK) {
                        throw new DomainException('Surat tugas gagal diunggah. Silakan coba kembali.');
                    }

                    $temporaryPath = (string) ($file['tmp_name'] ?? '');
                    if (!is_uploaded_file($temporaryPath)) {
                        throw new DomainException('Berkas surat tugas tidak valid.');
                    }
                    $size = (int) filesize($temporaryPath);
                    if ($size < 1 || $size > 5 * 1024 * 1024) {
                        throw new DomainException('Ukuran surat tugas harus antara 1 byte dan 5 MB.');
                    }
                    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
                    if ($mime !== 'application/pdf') {
                        throw new DomainException('Surat tugas harus berformat PDF.');
                    }

                    PengajuanService::simpanDokumen($pengajuanId, 'surat_tugas', $file, Auth::id());
                    try {
                        foreach (HukumModel::akunHakimTerkonfirmasi($pengajuanId) as $akunHakim) {
                            PengajuanService::notif(
                                (int) $akunHakim['user_id'],
                                $pengajuanId,
                                'Surat tugas tersedia',
                                'Surat tugas PDF telah diunggah. Buka menu Surat Tugas.'
                            );
                        }
                    } catch (Throwable $e) {
                        error_log('Surat tugas tersimpan, tetapi notifikasi kepada Hakim gagal: ' . $e->getMessage());
                        flash('Surat tugas tersimpan, tetapi notifikasi kepada Hakim gagal dikirim.', 'error');
                        redirect('hukum-penunjukkan-hakim');
                    }
                    flash('Surat tugas berhasil diunggah dan tersedia untuk Hakim yang ditugaskan.');
                    redirect('hukum-penunjukkan-hakim');
                }

                if ($aksi !== 'tunjuk_hakim') {
                    throw new DomainException('Aksi penunjukkan tidak valid.');
                }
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
            } catch (RuntimeException $e) {
                error_log('Gagal memproses penunjukkan atau surat tugas: ' . $e->getMessage());
                $error = 'Penunjukkan atau unggah surat tugas gagal diproses. Silakan coba kembali atau hubungi administrator.';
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
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            try {
                $aksi = (string) ($_POST['aksi'] ?? '');
                $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
                if ($aksi === 'hapus') {
                    if ($id === false || $id < 1) {
                        throw new DomainException('Data pelatihan tidak valid.');
                    }
                    HukumModel::hapusPelatihanHakim($id);
                    flash('Data pelatihan berhasil dihapus.');
                    redirect('hukum-pelatihan-hakim');
                }
                if (!in_array($aksi, ['tambah', 'ubah'], true)) {
                    throw new DomainException('Aksi data pelatihan tidak valid.');
                }
                if ($aksi === 'ubah' && ($id === false || $id < 1)) {
                    throw new DomainException('Data pelatihan tidak valid.');
                }

                $hakimId = filter_var($_POST['hakim_id'] ?? null, FILTER_VALIDATE_INT);
                $namaPelatihan = trim((string) ($_POST['nama_pelatihan'] ?? ''));
                $penyelenggara = trim((string) ($_POST['penyelenggara'] ?? ''));
                $tanggal = trim((string) ($_POST['tanggal'] ?? ''));
                $status = (string) ($_POST['status'] ?? '');
                $hakimAktifIds = array_map('intval', array_column(HukumModel::hakimAktif(), 'id'));
                $hakimTetap = $aksi === 'ubah'
                    && $id !== false
                    && HukumModel::hakimPelatihanId($id) === $hakimId;
                if (
                    $hakimId === false
                    || $hakimId < 1
                    || (!in_array($hakimId, $hakimAktifIds, true) && !$hakimTetap)
                ) {
                    throw new DomainException('Pilih hakim aktif yang valid.');
                }
                if ($namaPelatihan === '' || mb_strlen($namaPelatihan, 'UTF-8') > 200) {
                    throw new DomainException('Nama pelatihan wajib diisi (maksimal 200 karakter).');
                }
                if ($penyelenggara === '' || mb_strlen($penyelenggara, 'UTF-8') > 150) {
                    throw new DomainException('Penyelenggara wajib diisi (maksimal 150 karakter).');
                }
                if (!$this->validDate($tanggal)) {
                    throw new DomainException('Tanggal pelatihan tidak valid.');
                }
                if (!in_array($status, ['direncanakan', 'selesai'], true)) {
                    throw new DomainException('Status pelatihan tidak valid.');
                }

                if ($aksi === 'ubah') {
                    HukumModel::perbaruiPelatihanHakim(
                        $id,
                        $hakimId,
                        $namaPelatihan,
                        $penyelenggara,
                        $tanggal,
                        $status
                    );
                    flash('Data pelatihan berhasil diperbarui.');
                } else {
                    HukumModel::tambahPelatihanHakim(
                        $hakimId,
                        $namaPelatihan,
                        $penyelenggara,
                        $tanggal,
                        $status,
                        Auth::id()
                    );
                    flash('Data pelatihan berhasil ditambahkan.');
                }
                redirect('hukum-pelatihan-hakim');
            } catch (DomainException | InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }

        View::render('roles/hukum/data-pelatihan-hakim', [
            'title' => 'Data Pelatihan Hakim',
            'error' => $error,
            'pelatihan' => HukumModel::dataPelatihanHakim(),
            'hakim' => HukumModel::hakimAktif(),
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
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $aksi = (string) ($_POST['aksi'] ?? '');
            if ($aksi === 'hapus') {
                $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
                if ($id === false || $id < 1) {
                    $error = 'Data dokumentasi tidak valid.';
                } else {
                    $dokumentasi = HukumModel::hapusDokumentasi($id);
                    if (!$dokumentasi) {
                        $error = 'Dokumentasi tidak ditemukan.';
                    } else {
                        $path = $this->storedUploadPath((string) $dokumentasi['path']);
                        if ($path !== null && is_file($path) && !unlink($path)) {
                            error_log('Gagal menghapus berkas dokumentasi hukum: ' . $path);
                            flash('Data dokumentasi dihapus, tetapi berkas fisiknya gagal dihapus.', 'error');
                        } else {
                            flash('Dokumentasi berhasil dihapus.');
                        }
                        redirect('hukum-dokumentasi');
                    }
                }
            } elseif ($aksi === 'tambah') {
                try {
                    $judul = trim((string) ($_POST['judul'] ?? ''));
                    $kategori = trim((string) ($_POST['kategori'] ?? ''));
                    $tanggal = trim((string) ($_POST['tanggal'] ?? ''));
                    $keterangan = trim((string) ($_POST['keterangan'] ?? ''));
                    if ($judul === '' || mb_strlen($judul, 'UTF-8') > 200) {
                        throw new DomainException('Judul dokumentasi wajib diisi (maksimal 200 karakter).');
                    }
                    if ($kategori === '' || mb_strlen($kategori, 'UTF-8') > 100) {
                        throw new DomainException('Kategori wajib diisi (maksimal 100 karakter).');
                    }
                    if (!$this->validDate($tanggal)) {
                        throw new DomainException('Tanggal dokumentasi tidak valid.');
                    }
                    if (mb_strlen($keterangan, 'UTF-8') > 5000) {
                        throw new DomainException('Keterangan maksimal 5000 karakter.');
                    }

                    $file = $this->storeDocumentationFile($_FILES['berkas'] ?? []);
                    try {
                        HukumModel::tambahDokumentasi([
                            'judul' => $judul,
                            'kategori' => $kategori,
                            'tanggal' => $tanggal,
                            'keterangan' => $keterangan !== '' ? $keterangan : null,
                            'nama_asli' => $file['nama_asli'],
                            'path' => $file['path'],
                            'mime' => $file['mime'],
                            'ukuran_byte' => $file['ukuran_byte'],
                            'created_by' => Auth::id(),
                        ]);
                    } catch (Throwable $e) {
                        if (is_file($file['full_path']) && !unlink($file['full_path'])) {
                            error_log('Gagal menghapus unggahan dokumentasi yang tidak tersimpan: ' . $file['full_path']);
                        }
                        throw $e;
                    }

                    flash('Dokumentasi berhasil ditambahkan.');
                    redirect('hukum-dokumentasi');
                } catch (DomainException | InvalidArgumentException $e) {
                    $error = $e->getMessage();
                } catch (RuntimeException $e) {
                    error_log('Gagal menyimpan dokumentasi hukum: ' . $e->getMessage());
                    $error = 'Dokumentasi gagal disimpan. Silakan coba kembali atau hubungi administrator.';
                }
            } else {
                $error = 'Aksi dokumentasi tidak valid.';
            }
        }

        View::render('roles/hukum/dokumentasi', [
            'title' => 'Dokumentasi',
            'error' => $error,
            'dokumentasi' => HukumModel::dokumentasi(),
        ]);
    }

    public function fileDokumentasi(): void
    {
        Auth::require('hukum');
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $dokumentasi = $id !== false && $id > 0 ? HukumModel::dokumentasiById($id) : null;
        $path = $dokumentasi ? $this->storedUploadPath((string) $dokumentasi['path']) : null;
        if (
            !$dokumentasi
            || !in_array($dokumentasi['mime'], ['application/pdf', 'image/jpeg', 'image/png'], true)
            || $path === null
            || !is_file($path)
            || !is_readable($path)
        ) {
            http_response_code(404);
            exit('Dokumentasi tidak ditemukan.');
        }

        header('Content-Type: ' . $dokumentasi['mime']);
        header('Content-Disposition: inline; filename*=UTF-8\'\'' . rawurlencode($dokumentasi['nama_asli']));
        header('Content-Length: ' . (string) filesize($path));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        if (readfile($path) === false) {
            throw new RuntimeException('Berkas dokumentasi gagal dibaca.');
        }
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

        $disposition = ($_GET['preview'] ?? '') === '1' ? 'inline' : 'attachment';
        header('Content-Type: ' . $dokumen['mime']);
        header('Content-Disposition: ' . $disposition . '; filename*=UTF-8\'\'' . rawurlencode($dokumen['nama_asli']));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        if (readfile($path) === false) {
            throw new RuntimeException('Dokumen pengajuan gagal dibaca.');
        }
        exit;
    }

    /** @return array{nama_asli:string,path:string,mime:string,ukuran_byte:int,full_path:string} */
    private function storeDocumentationFile(array $file): array
    {
        $uploadError = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($uploadError === UPLOAD_ERR_NO_FILE) {
            throw new DomainException('Unggah berkas dokumentasi.');
        }
        if (in_array($uploadError, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            throw new DomainException('Ukuran berkas dokumentasi maksimal 5 MB.');
        }
        if ($uploadError !== UPLOAD_ERR_OK) {
            throw new DomainException('Berkas dokumentasi gagal diunggah. Silakan coba kembali.');
        }

        $temporaryPath = (string) ($file['tmp_name'] ?? '');
        $size = is_uploaded_file($temporaryPath) ? (int) filesize($temporaryPath) : 0;
        if ($size < 1 || $size > 5 * 1024 * 1024) {
            throw new DomainException('Ukuran berkas dokumentasi harus antara 1 byte dan 5 MB.');
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
        $extensions = [
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
        ];
        if (!is_string($mime) || !isset($extensions[$mime])) {
            throw new DomainException('Format berkas harus PDF, JPG, atau PNG.');
        }
        if (!is_dir(UPLOAD_PATH) || !is_writable(UPLOAD_PATH)) {
            throw new RuntimeException('Folder unggahan SIPENDI tidak tersedia atau tidak dapat ditulis.');
        }

        $filename = 'hukum-' . bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        $fullPath = UPLOAD_PATH . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($temporaryPath, $fullPath)) {
            throw new RuntimeException('Berkas dokumentasi gagal dipindahkan ke penyimpanan.');
        }

        return [
            'nama_asli' => basename((string) ($file['name'] ?? 'dokumentasi')),
            'path' => $filename,
            'mime' => $mime,
            'ukuran_byte' => $size,
            'full_path' => $fullPath,
        ];
    }

    private function storedUploadPath(string $relativePath): ?string
    {
        $root = realpath(UPLOAD_PATH);
        $path = realpath(UPLOAD_PATH . DIRECTORY_SEPARATOR . basename($relativePath));
        if ($root === false || $path === false || dirname($path) !== $root) {
            return null;
        }
        return $path;
    }

    private function validDate(string $value): bool
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }
}
