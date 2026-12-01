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
            'pkl' => ['title' => 'PKL / Magang', 'description' => 'Informasi layanan PKL dan magang. Pengajuan akan dibuka pada tahap berikutnya.'],
            'skripsi' => ['title' => 'Skripsi / Tugas Akhir', 'description' => 'Informasi layanan penelitian skripsi dan tugas akhir. Pengajuan akan dibuka pada tahap berikutnya.'],
            'narasumber' => ['title' => 'Narasumber', 'description' => 'Informasi layanan permohonan narasumber. Pengajuan akan dibuka pada tahap berikutnya.'],
        ];

        View::render('home/service', $layanan[$jenis]);
    }
}
