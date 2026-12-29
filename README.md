# Lumen CRUD - Dummy REST API (Employees) + Login

CRUD (list, tambah, detail, edit, hapus) ke Dummy API
http://dummy.restapiexample.com/api/v1 memakai Lumen 10 dan cURL, dengan form login (session).

Login default: **admin / admin123** (diubah lewat `.env`).

## Fitur
- Login / logout (session PHP, token CSRF)
- Tabel daftar data + tombol "+ Tambah Data"
- View (detail), Edit (form terisi data lama), Delete (konfirmasi `confirm()` dulu)
- Pesan sukses/gagal, validasi form
- `API_DRIVER=local` sebagai cadangan jika Dummy API mati / error 429

## Endpoint Dummy API yang dipakai
| Aksi | Method | URL |
|---|---|---|
| List | GET | /employees |
| Detail | GET | /employee/{id} |
| Tambah | POST | /create |
| Edit | PUT | /update/{id} |
| Hapus | DELETE | /delete/{id} |

Catatan: Dummy API tidak menyimpan perubahan (data asli tetap), dan sering membalas 429.

## Cara install
1. `composer create-project --prefer-dist laravel/lumen lumen-crud`
2. `cd lumen-crud`
3. Jika diblokir advisories: `composer config policy.advisories.block false` lalu `composer install`
4. Salin folder `app`, `resources`, `storage`, `routes/web.php` dari repo ini ke project (copy-paste, jangan drag-Replace).
5. Edit `bootstrap/app.php` sesuai `bootstrap_app_tambahan.txt`.
6. Tambahkan isi `env_tambahan.txt` ke `.env` dan `.env.example`.
7. Jalankan: `php -S localhost:8000 -t public`
8. Buka http://localhost:8000/login

## Struktur
- `app/Support/Web.php` helper session, CSRF, flash
- `app/Http/Middleware/StartSession.php`, `AuthSession.php`
- `app/Http/Controllers/AuthController.php`, `EmployeeController.php`
- `app/Services/RestApiExampleClient.php` (cURL ke Dummy API), `LocalEmployeeStore.php`, `EmployeeApiFactory.php`
- `resources/views/` (layout, auth, employees)
- `routes/web.php`

## Troubleshooting
- 429 Too Many Requests: tunggu beberapa detik, atau set `API_DRIVER=local`.
- cURL error 60 (SSL, Windows): set `API_SSL_VERIFY=false`.
