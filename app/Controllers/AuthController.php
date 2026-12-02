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
        if (Auth::user()) {
            redirect('dashboard');
        }

        $error = null;
        $form = $_POST;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();

            try {
                $data = $this->validatedRegistration();
                $role = Database::one('SELECT id FROM roles WHERE kode = ?', ['pemohon']);
                if (!$role) {
                    throw new RuntimeException('Role pemohon belum tersedia. Jalankan seed role terlebih dahulu.');
                }

                $pdo = Database::pdo();
                $pdo->beginTransaction();
                try {
                    $userId = Database::insert(
                        'INSERT INTO users (role_id, nama, email, password_hash, no_hp) VALUES (?,?,?,?,?)',
                        [
                            (int) $role['id'],
                            $data['nama'],
                            $data['email'],
                            password_hash($data['password'], PASSWORD_DEFAULT),
                            $data['no_hp'],
                        ]
                    );
                    Database::run(
                        'INSERT INTO profil_pemohon (user_id, jenis_pemohon, no_identitas, institusi, fakultas, program_studi, semester, alamat)
                         VALUES (?,?,?,?,?,?,?,?)',
                        [
                            $userId,
                            $data['jenis_pemohon'],
                            $data['no_identitas'],
                            $data['institusi'],
                            $data['fakultas'],
                            $data['program_studi'],
                            $data['semester'],
                            $data['alamat'],
                        ]
                    );
                    $pdo->commit();
                } catch (PDOException $e) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    if (($e->errorInfo[1] ?? null) === 1062) {
                        throw new DomainException('Email tersebut sudah terdaftar. Silakan masuk atau gunakan email lain.');
                    }
                    throw $e;
                } catch (Throwable $e) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    throw $e;
                }

                if (Auth::attempt($data['email'], $data['password'])) {
                    redirect('dashboard');
                }

                flash('Akun berhasil dibuat. Silakan masuk dengan email dan kata sandi Anda.');
                redirect('login');
            } catch (DomainException $e) {
                $error = $e->getMessage();
            }
        }

        View::render('auth/register', [
            'title' => 'Buat Akun Pemohon',
            'error' => $error,
            'form' => $form,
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

    private function validatedRegistration(): array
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
            'password' => (string) ($_POST['password'] ?? ''),
            'konfirmasi_password' => (string) ($_POST['konfirmasi_password'] ?? ''),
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
            if ($semester === false || $semester < 1 || $semester > 20) {
                throw new DomainException('Semester harus berupa angka antara 1 dan 20.');
            }
            $data['semester'] = $semester;
        } else {
            $data['semester'] = null;
        }
        if (mb_strlen($data['alamat']) > 5000) {
            throw new DomainException('Alamat maksimal 5.000 karakter.');
        }
        if (mb_strlen($data['password']) < 8 || strlen($data['password']) > 72) {
            throw new DomainException('Kata sandi harus minimal 8 karakter dan maksimal 72 byte.');
        }
        if (!hash_equals($data['password'], $data['konfirmasi_password'])) {
            throw new DomainException('Konfirmasi kata sandi tidak sama.');
        }

        foreach (['no_hp', 'fakultas', 'program_studi', 'alamat'] as $field) {
            $data[$field] = $data[$field] !== '' ? $data[$field] : null;
        }

        return $data;
    }
}
