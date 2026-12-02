<?php
declare(strict_types=1);

final class PklController
{
    public function index(): void
    {
        $user = Auth::user();
        $isPemohon = $user !== null && $user['role'] === 'pemohon';
        $bulan = (string) ($_GET['bulan'] ?? date('Y-m'));
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $bulan = date('Y-m');
        }

        $profile = $isPemohon ? PklModel::profilPemohon((int) $user['id']) : null;
        $pengajuan = $isPemohon ? PklModel::pengajuanPemohon((int) $user['id']) : [];
        $pengajuanAktif = $isPemohon ? PklModel::pengajuanAktifPemohon((int) $user['id']) : null;
        $error = null;
        $form = $_POST;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            Auth::require('pemohon');

            try {
                if ($pengajuanAktif) {
                    throw new DomainException('Anda masih memiliki permohonan PKL/Magang yang sedang diproses atau sudah disetujui.');
                }
                if (!$profile) {
                    throw new DomainException('Profil pemohon belum tersedia. Hubungi pengelola SIPENDI untuk melengkapi data profil.');
                }

                $data = $this->validatedForm($profile);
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

                $id = PengajuanService::ajukan(
                    (int) $user['id'],
                    'pkl_magang',
                    $data['data'],
                    $data['detail'],
                    $data['peserta'],
                    [['jenis' => 'surat_pengantar', 'file' => $file]]
                );

                flash('Permohonan berhasil dikirim. Nomor pengajuan: ' . $this->nomorPengajuan($id));
                redirect('pkl', ['status' => 'pengajuan-dikirim']);
            } catch (DomainException | InvalidArgumentException $e) {
                $error = $e->getMessage();
                $pengajuan = PklModel::pengajuanPemohon((int) $user['id']);
                $pengajuanAktif = PklModel::pengajuanAktifPemohon((int) $user['id']);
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
            'user' => $user,
            'isPemohon' => $isPemohon,
            'profile' => $profile,
            'pengajuanAktif' => $pengajuanAktif,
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
        if (
            !$dokumen
            || (!in_array($user['role'], ['hukum', 'kesekretariatan'], true)
                && ($user['role'] !== 'pemohon' || (int) $user['id'] !== (int) $dokumen['pemohon_id']))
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
        readfile($path);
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
        if ($jumlah === false || $jumlah < 1 || $jumlah > 100) {
            throw new DomainException('Jumlah peserta harus antara 1 dan 100 orang.');
        }
        if (!in_array($jenjang, ['smk', 'd3', 'd4', 's1', 's2', 'lainnya'], true)) {
            throw new DomainException('Pilih jenjang pendidikan yang tersedia.');
        }

        $units = array_column(PklModel::unitAktif(), 'id');
        if ($unitId !== '' && (!ctype_digit($unitId) || !in_array((int) $unitId, array_map('intval', $units), true))) {
            throw new DomainException('Unit penempatan yang dipilih tidak valid.');
        }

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
                'keterangan' => trim((string) ($_POST['keterangan'] ?? '')) ?: null,
            ],
            'detail' => [
                'jenjang' => $jenjang,
                'unit_diminta_id' => $unitId !== '' ? (int) $unitId : null,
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

    private function nomorPengajuan(int $id): string
    {
        $row = Database::one('SELECT nomor_pengajuan FROM pengajuan WHERE id = ?', [$id]);
        if (!$row) {
            throw new RuntimeException('Pengajuan tersimpan, tetapi nomor pengajuan tidak dapat dibaca.');
        }
        return (string) $row['nomor_pengajuan'];
    }
}
