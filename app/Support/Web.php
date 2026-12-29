<?php

namespace App\Support;

/**
 * Fungsi bantu untuk sesi, token CSRF, pesan flash, dan redirect.
 * Lumen tidak punya sesi bawaan, jadi dipakai sesi PHP biasa.
 */
class Web
{
    public static function boot()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            // simpan file sesi di storage/framework/sessions (aman dari masalah folder temp Windows)
            $dir = storage_path('framework/sessions');
            if (!is_dir($dir)) {
                @mkdir($dir, 0777, true);
            }
            if (is_dir($dir) && is_writable($dir)) {
                session_save_path($dir);
            }
            session_set_cookie_params(['path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
            session_start();
        }
        if (empty($_SESSION['_token'])) {
            $_SESSION['_token'] = bin2hex(random_bytes(32));
        }
    }

    /** Escape teks sebelum ditampilkan di HTML (cegah XSS). */
    public static function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    /** Input tersembunyi berisi token CSRF untuk setiap form POST. */
    public static function csrf()
    {
        return '<input type="hidden" name="_token" value="' . self::e(isset($_SESSION['_token']) ? $_SESSION['_token'] : '') . '">';
    }

    public static function validToken($token)
    {
        return isset($_SESSION['_token']) && is_string($token) && hash_equals($_SESSION['_token'], $token);
    }

    /** Simpan pesan (dengan $message) atau ambil lalu hapus pesan (tanpa $message). */
    public static function flash($key, $message = null)
    {
        if ($message !== null) {
            $_SESSION['_flash'][$key] = $message;
            return null;
        }
        $value = isset($_SESSION['_flash'][$key]) ? $_SESSION['_flash'][$key] : null;
        unset($_SESSION['_flash'][$key]);
        return $value;
    }

    public static function user()
    {
        return isset($_SESSION['user']) ? $_SESSION['user'] : null;
    }

    public static function redirect($url)
    {
        return response('', 302)->header('Location', $url);
    }
}
