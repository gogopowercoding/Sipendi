<?php
declare(strict_types=1);

final class AuthController
{
    public function login(): void
    {
        if (Auth::user()) {
            redirect('dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if (Auth::attempt($email, $password)) {
                redirect('dashboard');
            }

            flash('Email atau kata sandi tidak valid.', 'error');
        }

        View::render('auth/login', ['title' => 'Masuk']);
    }

    public function register(): void
    {
        redirect('cek-pengajuan');
    }

    public function cekPengajuan(): void
    {
        $service = (string) ($_POST['service'] ?? $_GET['service'] ?? '');
        if (!in_array($service, ['pkl', 'riset', 'skripsi', 'narasumber'], true)) {
            $service = '';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $nomorPengajuan = trim((string) ($_POST['nomor_pengajuan'] ?? ''));
            $kodeAkses = trim((string) ($_POST['kode_akses'] ?? ''));
            $state = [
                'error' => null,
                'form' => ['nomor_pengajuan' => $nomorPengajuan],
                'pengajuan' => null,
            ];
            try {
                $state['pengajuan'] = PengajuanService::cekStatusTamu($nomorPengajuan, $kodeAkses);
                $state['form']['kode_akses'] = $kodeAkses;
            } catch (DomainException $e) {
                $state['error'] = $e->getMessage();
            }

            $_SESSION['_cek_pengajuan_result'] = $state;
            redirect('cek-pengajuan', $service !== '' ? ['service' => $service] : []);
        }

        $state = $_SESSION['_cek_pengajuan_result'] ?? [];
        unset($_SESSION['_cek_pengajuan_result']);
        if (!is_array($state)) {
            $state = [];
        }

        View::render('auth/cek-pengajuan', [
            'title' => 'Cek Status Pengajuan',
            'error' => $state['error'] ?? null,
            'form' => $state['form'] ?? [],
            'pengajuan' => $state['pengajuan'] ?? null,
            'service' => $service,
        ]);
    }

    public function buatAkunPemohon(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('cek-pengajuan');
        }
        csrf_check();

        $error = null;
        $form = $_POST;
        $pengajuan = null;
        $nomor = trim((string) ($_POST['nomor_pengajuan'] ?? ''));
        $kode = trim((string) ($_POST['kode_akses'] ?? ''));
        try {
            $pengajuan = PengajuanService::cekStatusTamu($nomor, $kode);
            $password = (string) ($_POST['password'] ?? '');
            $konfirmasi = (string) ($_POST['konfirmasi_password'] ?? '');
            if (!hash_equals($password, $konfirmasi)) {
                throw new DomainException('Konfirmasi kata sandi tidak sama.');
            }
            PengajuanService::buatAkunDariPengajuan($nomor, $kode, $password);
            if (!Auth::attempt($pengajuan['email'], $password)) {
                throw new RuntimeException('Akun berhasil dibuat, tetapi sesi masuk otomatis gagal. Silakan masuk dengan email dan kata sandi yang baru dibuat.');
            }
            redirect('dashboard');
        } catch (DomainException $e) {
            $error = $e->getMessage();
        }

        View::render('auth/buat-akun-pemohon', [
            'title' => 'Buat Akun Pemohon',
            'error' => $error,
            'form' => $form,
            'pengajuan' => $pengajuan,
        ]);
    }

    public function logout(): void
    {
        Auth::require();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        csrf_check();
        Auth::logout();
        redirect('home');
    }

}
