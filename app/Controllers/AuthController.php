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
