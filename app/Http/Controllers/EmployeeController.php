<?php

namespace App\Http\Controllers;

use App\Services\ApiException;
use App\Services\EmployeeApiFactory;
use App\Support\Web;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    private function api()
    {
        return EmployeeApiFactory::make();
    }

    /** Ambil dan rapikan input form. */
    private function formInput(Request $request)
    {
        return [
            'name'   => trim((string) $request->input('name')),
            'salary' => trim((string) $request->input('salary')),
            'age'    => trim((string) $request->input('age')),
        ];
    }

    /** Validasi sederhana. Mengembalikan array pesan error (kosong kalau valid). */
    private function validateInput(array $in)
    {
        $errors = [];
        $len = mb_strlen($in['name']);
        if ($len < 2 || $len > 100) {
            $errors['name'] = 'Nama wajib diisi, 2 sampai 100 karakter.';
        }
        if (!ctype_digit($in['salary'])) {
            $errors['salary'] = 'Gaji wajib diisi dengan angka bulat (tanpa titik atau koma).';
        }
        if (!ctype_digit($in['age']) || (int) $in['age'] < 1 || (int) $in['age'] > 120) {
            $errors['age'] = 'Umur wajib diisi dengan angka 1 sampai 120.';
        }
        return $errors;
    }

    private function validId($id)
    {
        return ctype_digit((string) $id);
    }

    private function notFound()
    {
        Web::flash('error', 'Data tidak ditemukan.');
        return Web::redirect('/employees');
    }

    /** GET /employees: daftar karyawan dari JSONPlaceholder. */
    public function index()
    {
        $url = 'https://jsonplaceholder.typicode.com/users';
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        $users = $response ? json_decode($response, true) : [];
        $rows = [];

        if (is_array($users)) {
            foreach ($users as $u) {
                $rows[] = [
                    'id'     => $u['id'],
                    'name'   => $u['name'],
                    // JSONPlaceholder tidak punya salary & age, diisi nilai simulasi dari id
                    'salary' => (string) ($u['id'] * 150000),
                    'age'    => (string) (22 + $u['id']),
                ];
            }
        }

        return view('employees/index', [
            'rows'   => $rows,
            'driver' => 'jsonplaceholder',
            'error'  => $curlError ?: null,
        ]);
    }

    /** GET /employees/create: form tambah data. */
    public function create()
    {
        return view('employees/create', [
            'old'    => ['name' => '', 'salary' => '', 'age' => ''],
            'errors' => [],
            'error'  => null,
        ]);
    }

    /** POST /employees: simpan data baru lewat API. */
    public function store(Request $request)
    {
        $in     = $this->formInput($request);
        $errors = $this->validateInput($in);
        $error  = null;

        if (!$errors) {
            try {
                $this->api()->create($in);
                Web::flash('success', 'Data "' . $in['name'] . '" berhasil ditambahkan.');
                return Web::redirect('/employees');
            } catch (ApiException $e) {
                $error = $e->getMessage();
            }
        }

        return view('employees/create', ['old' => $in, 'errors' => $errors, 'error' => $error]);
    }

    /** GET /employees/{id}: halaman detail. */
    public function show($id)
    {
        if (!$this->validId($id)) {
            return $this->notFound();
        }
        try {
            $row = $this->api()->find($id);
        } catch (ApiException $e) {
            Web::flash('error', $e->getMessage());
            return Web::redirect('/employees');
        }
        if (!$row) {
            return $this->notFound();
        }

        return view('employees/show', ['row' => $row]);
    }

    /** GET /employees/{id}/edit: form edit berisi data sebelumnya. */
    public function edit($id)
    {
        if (!$this->validId($id)) {
            return $this->notFound();
        }
        try {
            $row = $this->api()->find($id);
        } catch (ApiException $e) {
            Web::flash('error', $e->getMessage());
            return Web::redirect('/employees');
        }
        if (!$row) {
            return $this->notFound();
        }

        return view('employees/edit', [
            'id'     => $row['id'],
            'old'    => ['name' => $row['name'], 'salary' => $row['salary'], 'age' => $row['age']],
            'errors' => [],
            'error'  => null,
        ]);
    }

    /** POST /employees/{id}/update: simpan hasil edit. */
    public function update(Request $request, $id)
    {
        if (!$this->validId($id)) {
            return $this->notFound();
        }

        $in     = $this->formInput($request);
        $errors = $this->validateInput($in);
        $error  = null;

        if (!$errors) {
            try {
                $this->api()->update($id, $in);
                Web::flash('success', 'Data "' . $in['name'] . '" berhasil diubah.');
                return Web::redirect('/employees');
            } catch (ApiException $e) {
                $error = $e->getMessage();
            }
        }

        return view('employees/edit', ['id' => $id, 'old' => $in, 'errors' => $errors, 'error' => $error]);
    }

    /** POST /employees/{id}/delete: hapus data (konfirmasi dilakukan di browser). */
    public function destroy($id)
    {
        if (!$this->validId($id)) {
            return $this->notFound();
        }
        try {
            $this->api()->delete($id);
            Web::flash('success', 'Data berhasil dihapus.');
        } catch (ApiException $e) {
            Web::flash('error', $e->getMessage());
        }

        return Web::redirect('/employees');
    }
}
