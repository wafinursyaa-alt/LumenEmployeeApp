<?php

namespace App\Http\Controllers;

use App\Support\Web;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /** GET /login: tampilkan form login. */
    public function showLogin(Request $request)
    {
        if (Web::user()) {
            return Web::redirect('/employees');
        }

        return view('auth/login', [
            'error'  => null,
            'old'    => '',
            'logout' => (bool) $request->query('logout'),
        ]);
    }

    /** POST /login: periksa username dan password dari file .env. */
    public function login(Request $request)
    {
        $username = trim((string) $request->input('username'));
        $password = (string) $request->input('password');

        // hash_equals mencegah timing attack; kedua pengecekan selalu dijalankan
        $okUser = hash_equals((string) env('LOGIN_USERNAME', 'admin'), $username);
        $okPass = hash_equals((string) env('LOGIN_PASSWORD', 'admin123'), $password);

        if ($okUser && $okPass) {
            session_regenerate_id(true);
            $_SESSION['user'] = $username;
            Web::flash('success', 'Login berhasil. Selamat datang, ' . $username . '.');
            return Web::redirect('/employees');
        }

        return view('auth/login', [
            'error'  => 'Username atau password salah.',
            'old'    => $username,
            'logout' => false,
        ]);
    }

    /** POST /logout: hapus sesi. */
    public function logout()
    {
        $_SESSION = [];
        session_destroy();

        return Web::redirect('/login?logout=1');
    }
}
