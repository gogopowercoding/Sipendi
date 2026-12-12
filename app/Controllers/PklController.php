<?php
declare(strict_types=1);

final class PklController
{
    public function index(): void
    {
        $user = Auth::user();
        $isPemohon = $user !== null && $user['role'] === 'pemohon';
        $isTamu = $user === null;
        $activePage = (string) ($_GET['view'] ?? 'info');
        if (!in_array($activePage, ['info', 'kuota', 'formulir', 'status'], true)) {
            $activePage = 'info';
        }
        $bulan = (string) ($_GET['bulan'] ?? date('Y-m'));
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $bulan = date('Y-m');
        }

        $profile = $isPemohon ? PklModel::profilPemohon((int) $user['id']) : null;
        $pengajuan = $isPemohon ? PklModel::pengajuanPemohon((int) $user['id']) : [];
        $error = null;
        $form = $_POST;
        $hasilTamu = $_SESSION['pkl_hasil_tamu'] ?? null;
        unset($_SESSION['pkl_hasil_tamu']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();

            try {
                if (!$isPemohon && !$isTamu) {
                    throw new DomainException('Keluar dari akun internal untuk mengajukan sebagai pemohon tamu.');
                }
                if ($isPemohon && !$profile) {
                    throw new DomainException('Profil pemohon belum tersedia. Hubungi pengelola SIPENDI untuk melengkapi data profil.');
                }
                $pemohonTamu = $isTamu ? $this->validatedPemohonTamu() : null;
                $dataPemohon = $isPemohon ? $profile : $pemohonTamu;

                $data = $this->validatedForm($dataPemohon);
                $file = $_FILES['surat_pengantar'] ?? [];
                $uploadError = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
                if ($uploadError === UPLOAD_ERR_NO_FILE) {
                    throw new DomainException('Unggah surat pengantar untuk mengirim permohonan.');
                }
                if (in_array($uploadError, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
                    throw new DomainException('Ukuran surat pengantar maksimal 5 MB.');
                }
                if ($uploadError !== UPLOAD_ERR_OK) {
                    throw new DomainException('Surat pengantar gagal diunggah. Silakan coba kembali.');
                }

                $dokumen = [['jenis' => 'surat_pengantar', 'file' => $file]];
                if ($isPemohon) {
                    $id = PengajuanService::ajukan(
                        (int) $user['id'],
                        'pkl_magang',
                        $data['data'],
                        $data['detail'],
                        $data['peserta'],
                        $dokumen
                    );
                    flash('Permohonan berhasil dikirim. Nomor pengajuan: ' . $this->nomorPengajuan($id));
                    redirect('pkl', ['view' => 'formulir']);
                }

                $hasilTamu = PengajuanService::ajukanTamu(
                    $pemohonTamu,
                    'pkl_magang',
                    $data['data'],
                    $data['detail'],
                    $data['peserta'],
                    $dokumen
                );
                $_SESSION['pkl_hasil_tamu'] = $hasilTamu;
                redirect('pkl', ['view' => 'formulir']);
            } catch (DomainException | InvalidArgumentException $e) {
                $error = $e->getMessage();
                if ($isPemohon) {
                    $pengajuan = PklModel::pengajuanPemohon((int) $user['id']);
                }
            }
        }

        $periode = $bulan . '-01';
        $bulanSebelumnya = (new DateTimeImmutable($periode))->modify('-1 month')->format('Y-m');
        $bulanBerikutnya = (new DateTimeImmutable($periode))->modify('+1 month')->format('Y-m');
        $awalBulan = new DateTimeImmutable($periode);
        $akhirBulan = $awalBulan->modify('last day of this month');
        $hariIni = date('Y-m-d');
        $tanggalTerpilih = (string) ($_GET['tanggal'] ?? '');
        if (
            !$this->validDate($tanggalTerpilih)
            || substr($tanggalTerpilih, 0, 7) !== $bulan
        ) {
            $tanggalTerpilih = substr($hariIni, 0, 7) === $bulan ? $hariIni : $periode;
        }

        $jadwalTanggal = [];
        $jadwalBulan = PklModel::jadwalBulan($periode, $akhirBulan->format('Y-m-d'));
        foreach ($jadwalBulan as $jadwal) {
            $tanggalMulai = max($periode, $jadwal['tgl_mulai']);
            $tanggalSelesai = min($akhirBulan->format('Y-m-d'), $jadwal['tgl_selesai']);
            for (
                $tanggal = new DateTimeImmutable($tanggalMulai);
                $tanggal <= new DateTimeImmutable($tanggalSelesai);
                $tanggal = $tanggal->modify('+1 day')
            ) {
                $jadwalTanggal[$tanggal->format('Y-m-d')][] = $jadwal;
            }
        }

        $hari = [];
        $jumlahHari = (int) $awalBulan->format('t');
        for ($nomorHari = 1; $nomorHari <= $jumlahHari; $nomorHari++) {
            $tanggal = $awalBulan->setDate(
                (int) $awalBulan->format('Y'),
                (int) $awalBulan->format('n'),
                $nomorHari
            )->format('Y-m-d');
            $hari[] = [
                'tanggal' => $tanggal,
                'nomor' => $nomorHari,
                'dipilih' => $tanggal === $tanggalTerpilih,
                'hari_ini' => $tanggal === $hariIni,
                'jadwal' => $jadwalTanggal[$tanggal] ?? [],
            ];
        }

        View::render('home/pkl', [
            'title' => 'PKL / Magang',
            'activePage' => $activePage,
            'user' => $user,
            'isPemohon' => $isPemohon,
            'jenisPengajuanPemohon' => $isPemohon
                ? DashboardModel::jenisPengajuanPemohon((int) $user['id'])
                : [],
            'isTamu' => $isTamu,
            'profile' => $profile,
            'bulan' => $bulan,
            'bulanSebelumnya' => $bulanSebelumnya,
            'bulanBerikutnya' => $bulanBerikutnya,
            'tanggalTerpilih' => $tanggalTerpilih,
            'offsetHari' => (int) $awalBulan->format('N') - 1,
            'hari' => $hari,
            'jadwalTerpilih' => $jadwalTanggal[$tanggalTerpilih] ?? [],
            'kuota' => PklModel::kuota($periode),
            'units' => PklModel::unitAktif(),
            'pesertaAktif' => PklModel::pesertaAktif(date('Y-m-d')),
            'pengajuan' => $pengajuan,
            'hasilTamu' => $hasilTamu,
            'error' => $error,
            'form' => $form,
        ]);
    }

    public function dokumen(): void
    {
        Auth::require();
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $dokumen = $id !== false && $id > 0 ? PklModel::dokumen($id) : null;
        $user = Auth::user();
        $hakimMemilikiDokumen = false;
        if (
            $dokumen
            && $user['role'] === 'hakim'
            && in_array($dokumen['jenis'], ['proposal', 'surat_tugas'], true)
        ) {
            $hakimId = Auth::hakimId();
            $hakimMemilikiDokumen = $hakimId !== null && Database::one(
                "SELECT ph.id
                 FROM penugasan_hakim ph
                 JOIN pengajuan pj ON pj.id = ph.pengajuan_id
                 WHERE ph.pengajuan_id = ? AND ph.hakim_id = ?
                   AND ph.status NOT IN ('ditolak', 'dibatalkan')
                   AND (d.jenis <> 'surat_tugas' OR ph.peran <> 'informasi')
                   AND pj.status NOT IN ('ditolak', 'dibatalkan')
                 LIMIT 1",
                [(int) $dokumen['pengajuan_id'], $hakimId]
            ) !== null;
        }
        if (
            !$dokumen
            || ($dokumen['jenis'] === 'surat_balasan'
                && !in_array($dokumen['status'], ['ditempatkan', 'berjalan', 'selesai'], true))
            || (
                !in_array($user['role'], ['hukum', 'kesekretariatan'], true)
                && ($user['role'] !== 'pemohon' || (int) $user['id'] !== (int) $dokumen['pemohon_id'])
                && !$hakimMemilikiDokumen
            )
        ) {
            http_response_code(404);
            exit('Dokumen tidak ditemukan.');
        }

        $nama = basename((string) $dokumen['path']);
        $path = realpath(UPLOAD_PATH . DIRECTORY_SEPARATOR . $nama);
        $root = realpath(UPLOAD_PATH);
        if ($path === false || $root === false || dirname($path) !== $root || !is_file($path)) {
            http_response_code(404);
            exit('Dokumen tidak ditemukan.');
        }

        header('Content-Type: ' . $dokumen['mime']);
        header('Content-Disposition: inline; filename="' . rawurlencode((string) $dokumen['nama_asli']) . '"');
        header('Content-Length: ' . (string) filesize($path));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        if (readfile($path) === false) {
            throw new RuntimeException('Dokumen pengajuan gagal dibaca.');
        }
    }

    private function validatedPemohonTamu(): array
    {
        $data = [
            'nama' => trim((string) ($_POST['nama'] ?? '')),
            'email' => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'no_hp' => trim((string) ($_POST['no_hp'] ?? '')),
            'jenis_pemohon' => (string) ($_POST['jenis_pemohon'] ?? ''),
            'no_identitas' => trim((string) ($_POST['no_identitas'] ?? '')),
            'institusi' => trim((string) ($_POST['institusi'] ?? '')),
            'fakultas' => trim((string) ($_POST['fakultas'] ?? '')),
            'program_studi' => trim((string) ($_POST['program_studi'] ?? '')),
            'semester' => trim((string) ($_POST['semester'] ?? '')),
            'alamat' => trim((string) ($_POST['alamat'] ?? '')),
        ];

        if ($data['nama'] === '' || mb_strlen($data['nama']) > 150) {
            throw new DomainException('Nama lengkap wajib diisi (maksimal 150 karakter).');
        }
        if (strlen($data['email']) > 150 || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new DomainException('Masukkan alamat email yang valid (maksimal 150 karakter).');
        }
        if ($data['no_hp'] !== '' && !preg_match('/\A[0-9+().\-\s]{6,20}\z/', $data['no_hp'])) {
            throw new DomainException('Nomor telepon harus berisi 6–20 karakter angka atau tanda telepon yang valid.');
        }
        if (!in_array($data['jenis_pemohon'], ['mahasiswa', 'siswa', 'umum'], true)) {
            throw new DomainException('Pilih jenis pemohon yang tersedia.');
        }
        if ($data['no_identitas'] === '' || mb_strlen($data['no_identitas']) > 30) {
            throw new DomainException('Nomor identitas wajib diisi (maksimal 30 karakter).');
        }
        if ($data['institusi'] === '' || mb_strlen($data['institusi']) > 150) {
            throw new DomainException('Nama sekolah, perguruan tinggi, atau instansi wajib diisi (maksimal 150 karakter).');
        }
        if (mb_strlen($data['fakultas']) > 100 || mb_strlen($data['program_studi']) > 100) {
            throw new DomainException('Fakultas dan program studi maksimal 100 karakter.');
        }
        if ($data['semester'] !== '') {
            $semester = filter_var($data['semester'], FILTER_VALIDATE_INT);
            if ($semester === false || $semester < 1 || $semester > 16) {
                throw new DomainException('Semester harus berupa angka antara 1 dan 16.');
            }
            $data['semester'] = $semester;
        } else {
            $data['semester'] = null;
        }
        if (mb_strlen($data['alamat']) > 5000) {
            throw new DomainException('Alamat maksimal 5.000 karakter.');
        }

        foreach (['no_hp', 'fakultas', 'program_studi', 'alamat'] as $field) {
            $data[$field] = $data[$field] !== '' ? $data[$field] : null;
        }
        return $data;
    }

    private function validatedForm(array $profile): array
    {
        $judul = trim((string) ($_POST['judul'] ?? ''));
        $mulai = trim((string) ($_POST['tgl_mulai'] ?? ''));
        $selesai = trim((string) ($_POST['tgl_selesai'] ?? ''));
        $jumlah = filter_var($_POST['jumlah_peserta'] ?? null, FILTER_VALIDATE_INT);
        $jenjang = (string) ($_POST['jenjang'] ?? '');
        $unitId = (string) ($_POST['unit_diminta_id'] ?? '');

        if ($judul === '' || mb_strlen($judul) > 255) {
            throw new DomainException('Judul atau rencana kegiatan wajib diisi (maksimal 255 karakter).');
        }
        if (!$this->validDate($mulai) || !$this->validDate($selesai) || $mulai < date('Y-m-d') || $selesai < $mulai) {
            throw new DomainException('Tanggal mulai harus hari ini atau sesudahnya, dan tanggal selesai tidak boleh mendahului tanggal mulai.');
        }
        if ($selesai < $this->tanggalSatuBulanSetelah($mulai)) {
            throw new DomainException('Periode PKL/Magang harus berlangsung minimal satu bulan.');
        }
        if ($jumlah === false || $jumlah < 1 || $jumlah > 100) {
            throw new DomainException('Jumlah peserta harus antara 1 dan 100 orang.');
        }
        $keterangan = trim((string) ($_POST['keterangan'] ?? ''));
        if (mb_strlen($keterangan) > 5000) {
            throw new DomainException('Keterangan tambahan maksimal 5.000 karakter.');
        }
        if (!in_array($jenjang, ['smk', 'd3', 'd4', 's1', 's2', 'lainnya'], true)) {
            throw new DomainException('Pilih jenjang pendidikan yang tersedia.');
        }

        $units = PklModel::unitAktif();
        $unitIds = array_map('intval', array_column($units, 'id'));
        if ($unitId !== '' && (!ctype_digit($unitId) || !in_array((int) $unitId, $unitIds, true))) {
            throw new DomainException('Unit penempatan yang dipilih tidak valid.');
        }
        $unitTerpilih = null;
        foreach ($units as $unit) {
            if ($unitId !== '' && (int) $unit['id'] === (int) $unitId) {
                $unitTerpilih = $unit;
                break;
            }
        }
        $kodeUnitPendampingHakim = ['PIDANA', 'PERDATA', 'PHI', 'TIPIKOR'];
        $butuhPendampingan = $unitTerpilih !== null
            && in_array($unitTerpilih['kode'], $kodeUnitPendampingHakim, true);
        $bidangPendampingan = $butuhPendampingan ? $unitTerpilih['nama'] : null;

        $anggota = [];
        $baris = preg_split('/\R/u', trim((string) ($_POST['anggota'] ?? '')), -1, PREG_SPLIT_NO_EMPTY);
        foreach ($baris as $line) {
            $fields = array_map('trim', explode('|', $line));
            if (count($fields) < 2 || $fields[0] === '' || $fields[1] === '') {
                throw new DomainException('Data anggota tambahan harus berformat Nama | NIM/NIS.');
            }
            if (mb_strlen($fields[0]) > 150 || mb_strlen($fields[1]) > 30 || mb_strlen($fields[2] ?? '') > 100) {
                throw new DomainException('Nama, nomor identitas, atau program studi anggota terlalu panjang.');
            }
            $anggota[] = [
                'nama' => $fields[0],
                'no_identitas' => $fields[1],
                'program_studi' => $fields[2] ?? null,
            ];
        }

        if (count($anggota) + 1 !== $jumlah) {
            throw new DomainException('Jumlah peserta harus sama dengan pemohon ditambah anggota yang dicantumkan.');
        }

        return [
            'data' => [
                'instansi_asal' => $profile['institusi'],
                'judul' => $judul,
                'tgl_mulai' => $mulai,
                'tgl_selesai' => $selesai,
                'jumlah_peserta' => $jumlah,
                'keterangan' => $keterangan !== '' ? $keterangan : null,
            ],
            'detail' => [
                'jenjang' => $jenjang,
                'unit_diminta_id' => $unitId !== '' ? (int) $unitId : null,
                'butuh_pendampingan_hakim' => $butuhPendampingan,
                'bidang_pendampingan' => $bidangPendampingan,
            ],
            'peserta' => array_merge([[
                'nama' => $profile['nama'],
                'no_identitas' => $profile['no_identitas'],
                'program_studi' => $profile['program_studi'],
            ]], $anggota),
        ];
    }

    private function validDate(string $value): bool
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }

    private function tanggalSatuBulanSetelah(string $tanggal): string
    {
        $tanggalMulai = new DateTimeImmutable($tanggal);
        $bulanBerikutnya = $tanggalMulai->modify('first day of next month');
        $hari = min((int) $tanggalMulai->format('j'), (int) $bulanBerikutnya->format('t'));

        return $bulanBerikutnya
            ->setDate((int) $bulanBerikutnya->format('Y'), (int) $bulanBerikutnya->format('n'), $hari)
            ->format('Y-m-d');
    }

    private function nomorPengajuan(int $id): string
    {
        $row = Database::one('SELECT nomor_pengajuan FROM pengajuan WHERE id = ?', [$id]);
        if (!$row) {
            throw new RuntimeException('Pengajuan tersimpan, tetapi nomor pengajuan tidak dapat dibaca.');
        }
        return (string) $row['nomor_pengajuan'];
    }
}
