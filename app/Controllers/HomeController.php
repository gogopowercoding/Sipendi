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
            ],
            'skripsi' => [
                'title' => 'Skripsi / Tugas Akhir',
                'description' => 'Dapatkan informasi untuk mengajukan penelitian atau pengumpulan data di lingkungan peradilan.',
                'audience' => 'Mahasiswa peneliti',
                'summary' => 'Layanan bagi mahasiswa yang memerlukan izin penelitian, wawancara, atau data untuk skripsi dan tugas akhir.',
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
            ],
            'narasumber' => [
                'title' => 'Narasumber',
                'description' => 'Ajukan permohonan narasumber untuk kegiatan edukasi, diskusi, seminar, atau pelatihan.',
                'audience' => 'Sekolah, kampus, dan instansi',
                'summary' => 'Layanan permohonan hakim atau pegawai sebagai narasumber kegiatan pendidikan dan edukasi hukum.',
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
            ],
        ];

        View::render('home/service', $layanan[$jenis]);
    }
}
