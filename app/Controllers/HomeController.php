<?php
declare(strict_types=1);

final class HomeController
{
    public function index(): void
    {
        View::render('home/index', ['title' => 'Beranda']);
    }

    public function layanan(string $jenis): void
    {
        $activePage = (string) ($_GET['view'] ?? 'info');
        if (!in_array($activePage, ['info', 'formulir', 'status'], true)) {
            $activePage = 'info';
        }
        $layanan = [
            'pkl' => [
                'title' => 'PKL / Magang',
                'description' => 'Belajar langsung tentang lingkungan kerja dan pelayanan di Pengadilan Negeri Yogyakarta.',
                'audience' => 'Mahasiswa dan siswa',
                'summary' => 'Layanan praktik kerja dan magang untuk mengenal kegiatan administrasi serta lingkungan peradilan.',
                'preparations' => [
                    'Surat pengantar resmi dari sekolah atau perguruan tinggi.',
                    'Rencana kegiatan dan periode magang yang diusulkan.',
                    'Data pemohon dan peserta lain jika mengajukan secara berkelompok.',
                ],
                'steps' => [
                    ['title' => 'Siapkan permohonan', 'detail' => 'Lengkapi surat pengantar, data peserta, dan rencana kegiatan.'],
                    ['title' => 'Pemeriksaan administrasi', 'detail' => 'Bagian Hukum memeriksa kelengkapan dan kesesuaian permohonan.'],
                    ['title' => 'Penempatan dan jadwal', 'detail' => 'Kesekretariatan mengatur unit serta jadwal jika permohonan disetujui.'],
                    ['title' => 'Pelaksanaan kegiatan', 'detail' => 'Peserta mengikuti kegiatan sesuai jadwal dan ketentuan yang diberikan.'],
                ],
            ],
            'riset' => [
                'title' => 'Penelitian / Riset',
                'description' => 'Dukung penelitian yang berkontribusi pada pengembangan pengetahuan dan peningkatan kualitas peradilan.',
                'audience' => 'Mahasiswa, peneliti, dan institusi',
                'summary' => 'Layanan informasi bagi pihak yang ingin melakukan penelitian di Pengadilan Negeri Yogyakarta melalui proses yang tertib.',
                'activities' => [
                    ['title' => 'Penelitian bidang peradilan', 'detail' => 'Ajukan rencana penelitian yang relevan dengan tugas dan layanan Pengadilan.'],
                    ['title' => 'Koordinasi kebutuhan data', 'detail' => 'Jelaskan data atau informasi yang dibutuhkan agar dapat ditinjau sesuai ketentuan.'],
                    ['title' => 'Wawancara atau pengumpulan data', 'detail' => 'Rencanakan metode, narasumber, dan jadwal untuk dikoordinasikan setelah permohonan ditinjau.'],
                ],
                'preparations' => [
                    'Surat permohonan penelitian dari institusi pendidikan atau lembaga.',
                    'Proposal atau ringkasan penelitian yang menjelaskan topik dan tujuan.',
                    'Surat pengantar dari fakultas atau instansi, jika diperlukan.',
                    'Identitas peneliti atau mahasiswa.',
                    'Kesediaan menaati tata tertib dan menjaga kerahasiaan data.',
                    'Dokumen pendukung lain sesuai kebutuhan penelitian.',
                ],
                'steps' => [
                    ['title' => 'Ajukan permohonan', 'detail' => 'Sampaikan tujuan, topik, jadwal, dan dokumen penelitian.'],
                    ['title' => 'Verifikasi administrasi', 'detail' => 'Kelengkapan dan kesesuaian permohonan akan diperiksa.'],
                    ['title' => 'Koordinasi jadwal', 'detail' => 'Jika disetujui, jadwal dan kebutuhan penelitian dikoordinasikan.'],
                    ['title' => 'Pelaksanaan penelitian', 'detail' => 'Lakukan penelitian sesuai izin dan tata tertib yang berlaku.'],
                    ['title' => 'Penyampaian hasil', 'detail' => 'Sampaikan laporan hasil apabila diminta dalam persetujuan.'],
                    ['title' => 'Penelitian selesai', 'detail' => 'Akhiri kegiatan setelah seluruh ketentuan dipenuhi.'],
                ],
                'faqs' => [
                    ['question' => 'Siapa yang dapat mengajukan penelitian?', 'answer' => 'Mahasiswa, peneliti, atau institusi pendidikan yang menyampaikan tujuan dan rencana penelitian secara jelas.'],
                    ['question' => 'Apakah semua data dapat diakses?', 'answer' => 'Tidak. Akses data dan pelaksanaan penelitian mengikuti izin, ketentuan, serta perlindungan informasi yang berlaku.'],
                    ['question' => 'Apakah jadwal penelitian langsung disetujui?', 'answer' => 'Belum. Jadwal perlu dikoordinasikan setelah permohonan dan kebutuhan penelitian ditinjau.'],
                ],
            ],
            'skripsi' => [
                'title' => 'Skripsi / Tugas Akhir',
                'description' => 'Dapatkan informasi untuk mengajukan penelitian atau pengumpulan data di lingkungan peradilan.',
                'audience' => 'Mahasiswa peneliti',
                'summary' => 'Layanan bagi mahasiswa yang memerlukan izin penelitian, wawancara, atau data untuk skripsi dan tugas akhir.',
                'activities' => [
                    ['title' => 'Pengumpulan data skripsi', 'detail' => 'Sampaikan topik, metode, dan kebutuhan data yang berkaitan dengan lingkungan peradilan.'],
                    ['title' => 'Permohonan wawancara', 'detail' => 'Jelaskan narasumber yang dibutuhkan, pokok pertanyaan, dan perkiraan durasi.'],
                    ['title' => 'Koordinasi jadwal penelitian', 'detail' => 'Usulkan periode kegiatan agar dapat ditinjau dan dikoordinasikan oleh Pengadilan.'],
                ],
                'preparations' => [
                    'Surat pengantar resmi dari perguruan tinggi.',
                    'Proposal atau ringkasan penelitian yang menjelaskan topik dan tujuan.',
                    'Rencana waktu serta jenis data atau kegiatan yang dibutuhkan.',
                ],
                'steps' => [
                    ['title' => 'Siapkan rencana penelitian', 'detail' => 'Jelaskan topik, tujuan, metode, dan kebutuhan penelitian secara ringkas.'],
                    ['title' => 'Ajukan permohonan', 'detail' => 'Sertakan surat pengantar dan dokumen penelitian yang relevan.'],
                    ['title' => 'Pemeriksaan administrasi', 'detail' => 'Bagian Hukum memeriksa kelengkapan dan meneruskan permohonan.'],
                    ['title' => 'Koordinasi penelitian', 'detail' => 'Jika disetujui, ikuti arahan jadwal dan ketentuan dari Pengadilan.'],
                ],
                'faqs' => [
                    ['question' => 'Apakah layanan ini khusus untuk mahasiswa?', 'answer' => 'Ya, layanan ini ditujukan bagi mahasiswa yang sedang menyusun skripsi atau tugas akhir.'],
                    ['question' => 'Apa yang perlu dijelaskan dalam proposal?', 'answer' => 'Cantumkan topik, tujuan, metode, rencana waktu, serta jenis data atau kegiatan yang dibutuhkan.'],
                    ['question' => 'Apakah pengajuan menjamin data atau wawancara diberikan?', 'answer' => 'Tidak. Permohonan ditinjau terlebih dahulu dan pelaksanaannya mengikuti izin serta ketentuan yang berlaku.'],
                ],
            ],
            'narasumber' => [
                'title' => 'Narasumber',
                'description' => 'Ajukan permohonan narasumber untuk kegiatan edukasi, diskusi, seminar, atau pelatihan.',
                'audience' => 'Sekolah, kampus, dan instansi',
                'summary' => 'Layanan permohonan hakim atau pegawai sebagai narasumber kegiatan pendidikan dan edukasi hukum.',
                'activities' => [
                    ['title' => 'Seminar dan kuliah umum', 'detail' => 'Ajukan narasumber untuk berbagi wawasan tentang hukum dan peradilan.'],
                    ['title' => 'Diskusi dan edukasi hukum', 'detail' => 'Rancang kegiatan edukasi atau diskusi sesuai kebutuhan peserta dan penyelenggara.'],
                    ['title' => 'Pelatihan dan kegiatan akademik', 'detail' => 'Sampaikan tema, sasaran peserta, format, dan kebutuhan teknis kegiatan.'],
                ],
                'preparations' => [
                    'Surat permohonan resmi dari penyelenggara kegiatan.',
                    'Tema, tujuan, waktu, dan lokasi kegiatan.',
                    'Perkiraan jumlah peserta dan informasi penyelenggara.',
                ],
                'steps' => [
                    ['title' => 'Rencanakan kegiatan', 'detail' => 'Tentukan tema, waktu, lokasi, dan sasaran peserta.'],
                    ['title' => 'Kirim permohonan', 'detail' => 'Sertakan surat resmi dan informasi kegiatan secara lengkap.'],
                    ['title' => 'Pemeriksaan dan koordinasi', 'detail' => 'Permohonan ditinjau dan ketersediaan narasumber dikoordinasikan.'],
                    ['title' => 'Konfirmasi kegiatan', 'detail' => 'Penyelenggara mengikuti konfirmasi jadwal dan kebutuhan teknis.'],
                ],
                'faqs' => [
                    ['question' => 'Kegiatan apa yang dapat mengajukan narasumber?', 'answer' => 'Seminar, kuliah umum, diskusi, pelatihan, dan kegiatan edukasi hukum dapat disampaikan untuk ditinjau.'],
                    ['question' => 'Apakah narasumber dan jadwal dapat dipilih langsung?', 'answer' => 'Permintaan akan dikoordinasikan berdasarkan tema, ketersediaan, dan ketentuan Pengadilan.'],
                    ['question' => 'Kapan permohonan sebaiknya disampaikan?', 'answer' => 'Sampaikan rencana sedini mungkin dengan waktu dan informasi kegiatan yang lengkap agar dapat dikoordinasikan.'],
                ],
            ],
        ];

        $service = $layanan[$jenis];
        $isPemohon = Auth::role() === 'pemohon';
        $profile = $isPemohon ? PklModel::profilPemohon((int) Auth::user()['id']) : null;
        $jenisPengajuan = [
            'riset' => 'penelitian_riset',
            'skripsi' => 'skripsi_ta',
            'narasumber' => 'narasumber',
        ][$jenis];
        $pengajuan = $isPemohon
            ? Database::all(
                'SELECT nomor_pengajuan, judul, tgl_mulai, tgl_selesai, status
                 FROM pengajuan WHERE pemohon_id = ? AND jenis = ? ORDER BY created_at DESC',
                [(int) Auth::user()['id'], $jenisPengajuan]
            )
            : [];
        $error = null;
        $form = $_POST;
        $hasil = $_SESSION['_hasil_layanan'] ?? null;
        unset($_SESSION['_hasil_layanan']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            try {
                if (Auth::user() !== null && !$isPemohon) {
                    throw new DomainException('Keluar dari akun internal untuk mengajukan sebagai pemohon.');
                }
                if ($isPemohon && !$profile) {
                    throw new DomainException('Profil pemohon belum tersedia. Hubungi pengelola SIPENDI untuk melengkapi data profil.');
                }

                $pemohon = $isPemohon ? $profile : $this->validatedPemohonTamu();
                [$data, $detail] = $this->validatedPengajuan($jenis, $pemohon);
                $dokumen = $this->validatedDokumen($jenis);
                if ($isPemohon) {
                    $id = PengajuanService::ajukan((int) Auth::user()['id'], $jenisPengajuan, $data, $detail, [], $dokumen);
                    $pengajuan = Database::one('SELECT nomor_pengajuan FROM pengajuan WHERE id = ?', [$id]);
                    if (!$pengajuan) {
                        throw new RuntimeException('Pengajuan tersimpan, tetapi nomor pengajuan tidak dapat dibaca.');
                    }
                    flash('Permohonan berhasil dikirim. Nomor pengajuan: ' . $pengajuan['nomor_pengajuan']);
                } else {
                    $hasil = PengajuanService::ajukanTamu($pemohon, $jenisPengajuan, $data, $detail, [], $dokumen);
                    $_SESSION['_hasil_layanan'] = $hasil;
                }
                redirect($jenis, ['view' => 'formulir']);
            } catch (DomainException | InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }

        View::render('home/service', $service + [
            'serviceType' => $jenis,
            'activePage' => $activePage,
            'isPemohon' => $isPemohon,
            'jenisPengajuanPemohon' => $isPemohon
                ? DashboardModel::jenisPengajuanPemohon((int) Auth::id())
                : [],
            'profile' => $profile,
            'pengajuan' => $pengajuan,
            'error' => $error,
            'form' => $form,
            'hasil' => $hasil,
        ]);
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

    private function validatedPengajuan(string $serviceType, array $pemohon): array
    {
        $judul = trim((string) ($_POST['judul'] ?? ''));
        $mulai = trim((string) ($_POST['tgl_mulai'] ?? ''));
        $selesai = trim((string) ($_POST['tgl_selesai'] ?? ''));
        $keterangan = trim((string) ($_POST['keterangan'] ?? ''));
        if ($judul === '' || mb_strlen($judul) > ($serviceType === 'narasumber' ? 200 : 255)) {
            throw new DomainException('Judul atau rencana kegiatan wajib diisi dan tidak melebihi batas karakter.');
        }
        if (!$this->validDate($mulai) || !$this->validDate($selesai) || $mulai < date('Y-m-d') || $selesai < $mulai) {
            throw new DomainException('Tanggal mulai harus hari ini atau sesudahnya, dan tanggal selesai tidak boleh mendahului tanggal mulai.');
        }
        if (mb_strlen($keterangan) > 5000) {
            throw new DomainException('Keterangan tambahan maksimal 5.000 karakter.');
        }

        $jumlahPeserta = 1;
        $detail = [];
        if ($serviceType === 'narasumber') {
            $tema = trim((string) ($_POST['tema'] ?? ''));
            $lokasi = trim((string) ($_POST['lokasi'] ?? ''));
            $waktuMulai = trim((string) ($_POST['waktu_mulai'] ?? ''));
            $waktuSelesai = trim((string) ($_POST['waktu_selesai'] ?? ''));
            $jumlahPeserta = filter_var($_POST['jumlah_peserta'] ?? null, FILTER_VALIDATE_INT);
            if ($tema === '' || mb_strlen($tema) > 200 || $lokasi === '' || mb_strlen($lokasi) > 200) {
                throw new DomainException('Tema dan lokasi kegiatan wajib diisi (maksimal 200 karakter).');
            }
            if (!$this->validTime($waktuMulai) || !$this->validTime($waktuSelesai)) {
                throw new DomainException('Waktu mulai dan selesai kegiatan harus diisi dengan format yang valid.');
            }
            if ($mulai === $selesai && $waktuSelesai <= $waktuMulai) {
                throw new DomainException('Waktu selesai harus setelah waktu mulai.');
            }
            if ($jumlahPeserta === false || $jumlahPeserta < 1 || $jumlahPeserta > 65535) {
                throw new DomainException('Perkiraan jumlah peserta harus berupa angka positif.');
            }
            $detail = [
                'nama_acara' => $judul,
                'tema' => $tema,
                'waktu_mulai' => $waktuMulai,
                'waktu_selesai' => $waktuSelesai,
                'lokasi' => $lokasi,
                'perkiraan_audiens' => $jumlahPeserta,
            ];
        } else {
            $jenjang = (string) ($_POST['jenjang'] ?? '');
            $bidang = trim((string) ($_POST['bidang_penelitian'] ?? ''));
            $metode = trim((string) ($_POST['metode_penelitian'] ?? ''));
            $rumusan = trim((string) ($_POST['rumusan_masalah'] ?? ''));
            $jenjangTersedia = $serviceType === 'riset'
                ? ['d3', 'd4', 's1', 's2', 's3', 'lainnya']
                : ['d3', 'd4', 's1', 's2', 's3'];
            if (!in_array($jenjang, $jenjangTersedia, true)) {
                throw new DomainException('Pilih jenjang pendidikan yang tersedia.');
            }
            if (mb_strlen($bidang) > 150 || mb_strlen($metode) > 150 || mb_strlen($rumusan) > 5000) {
                throw new DomainException('Bidang, metode, atau rumusan penelitian melebihi batas karakter.');
            }
            $detail = [
                'jenjang' => $jenjang,
                'rumusan_masalah' => $rumusan !== '' ? $rumusan : null,
                'metode_penelitian' => $metode !== '' ? $metode : null,
            ];
            if ($serviceType === 'riset') {
                $detail['bidang_penelitian'] = $bidang !== '' ? $bidang : null;
            } else {
                $pembimbing = trim((string) ($_POST['dosen_pembimbing'] ?? ''));
                if (mb_strlen($pembimbing) > 150) {
                    throw new DomainException('Nama dosen pembimbing maksimal 150 karakter.');
                }
                $detail['dosen_pembimbing'] = $pembimbing !== '' ? $pembimbing : null;
            }
        }

        return [[
            'instansi_asal' => $pemohon['institusi'],
            'judul' => $judul,
            'tgl_mulai' => $mulai,
            'tgl_selesai' => $selesai,
            'jumlah_peserta' => $jumlahPeserta,
            'keterangan' => $keterangan !== '' ? $keterangan : null,
        ], $detail];
    }

    private function validatedDokumen(string $serviceType): array
    {
        $surat = $_FILES['surat_pengantar'] ?? [];
        $this->validateUpload($surat, 'Surat permohonan');
        $dokumen = [['jenis' => 'surat_pengantar', 'file' => $surat]];

        $proposal = $_FILES['proposal'] ?? [];
        $proposalRequired = $serviceType !== 'narasumber';
        if (($proposal['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            if ($proposalRequired) {
                throw new DomainException('Unggah proposal atau ringkasan rencana kegiatan.');
            }
        } else {
            $this->validateUpload($proposal, 'Proposal');
            $dokumen[] = ['jenis' => 'proposal', 'file' => $proposal];
        }
        return $dokumen;
    }

    private function validateUpload(array $file, string $label): void
    {
        $uploadError = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($uploadError === UPLOAD_ERR_NO_FILE) {
            throw new DomainException('Unggah ' . $label . ' untuk mengirim permohonan.');
        }
        if (in_array($uploadError, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            throw new DomainException($label . ' maksimal berukuran 5 MB.');
        }
        if ($uploadError !== UPLOAD_ERR_OK) {
            throw new DomainException($label . ' gagal diunggah. Silakan coba kembali.');
        }
        if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
            throw new DomainException($label . ' maksimal berukuran 5 MB.');
        }
    }

    private function validDate(string $value): bool
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }

    private function validTime(string $value): bool
    {
        $time = DateTimeImmutable::createFromFormat('!H:i', $value);
        return $time !== false && $time->format('H:i') === $value;
    }
}
