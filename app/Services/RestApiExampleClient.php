<?php

namespace App\Services;

/**
 * Client untuk Dummy API http://dummy.restapiexample.com
 *
 *   GET    /employees        daftar karyawan
 *   GET    /employee/{id}    detail karyawan
 *   POST   /create           tambah karyawan   (name, salary, age)
 *   PUT    /update/{id}      ubah karyawan     (name, salary, age)
 *   DELETE /delete/{id}      hapus karyawan
 *
 * Catatan: Dummy API tidak benar-benar menyimpan perubahan.
 */
class RestApiExampleClient
{
    private $base;
    private $verifySsl;

    public function __construct($base, $verifySsl = true)
    {
        $this->base      = rtrim($base, '/');
        $this->verifySsl = $verifySsl;
    }

    /**
     * Kirim request dengan cURL. Mengembalikan hasil json_decode (array).
     */
    private function request($method, $path, $data = null)
    {
        $headers = ['Accept: application/json'];

        // Initiate curl
        $ch = curl_init();
        // Will return the response, if false it print the response
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $this->base . $path);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $this->verifySsl);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $this->verifySsl ? 2 : 0);

        if ($data !== null) {
            $headers[] = 'Content-Type: application/json';
            // convert to JSON string
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Execute
        $result = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error  = curl_error($ch);

        if ($result === false) {
            throw new ApiException('Tidak bisa terhubung ke API (' . $error . '). Periksa koneksi internet, '
                . 'atau ubah API_DRIVER=local di file .env.');
        }
        if ($status == 429) {
            throw new ApiException('API publik membatasi jumlah permintaan (429 Too Many Requests). '
                . 'Tunggu beberapa detik lalu coba lagi, atau pakai API_DRIVER=local di file .env.');
        }
        if ($status >= 400) {
            throw new ApiException('API membalas dengan status ' . $status . '.');
        }

        // parse json response from request to be php array
        $decoded = json_decode($result, true);
        if (!is_array($decoded)) {
            throw new ApiException('Respons API bukan JSON yang valid.');
        }
        if (isset($decoded['status']) && $decoded['status'] !== 'success') {
            $msg = isset($decoded['message']) ? $decoded['message'] : 'gagal';
            throw new ApiException('API menolak permintaan: ' . $msg);
        }

        return $decoded;
    }

    /** Samakan nama kolom: employee_name/name, employee_salary/salary, employee_age/age. */
    private function normalize($row)
    {
        if (!is_array($row)) {
            return null;
        }
        return [
            'id'     => isset($row['id']) ? (int) $row['id'] : 0,
            'name'   => isset($row['employee_name']) ? $row['employee_name'] : (isset($row['name']) ? $row['name'] : ''),
            'salary' => isset($row['employee_salary']) ? $row['employee_salary'] : (isset($row['salary']) ? $row['salary'] : ''),
            'age'    => isset($row['employee_age']) ? $row['employee_age'] : (isset($row['age']) ? $row['age'] : ''),
        ];
    }

    public function all()
    {
        $res  = $this->request('GET', '/employees');
        $rows = isset($res['data']) && is_array($res['data']) ? $res['data'] : [];
        return array_map([$this, 'normalize'], $rows);
    }

    public function find($id)
    {
        $res = $this->request('GET', '/employee/' . (int) $id);
        return isset($res['data']) ? $this->normalize($res['data']) : null;
    }

    public function create(array $data)
    {
        $res = $this->request('POST', '/create', $data);
        return isset($res['data']) ? $this->normalize($res['data']) : null;
    }

    public function update($id, array $data)
    {
        $res = $this->request('PUT', '/update/' . (int) $id, $data);
        return isset($res['data']) ? $this->normalize($res['data']) : null;
    }

    public function delete($id)
    {
        $this->request('DELETE', '/delete/' . (int) $id);
        return true;
    }
}
