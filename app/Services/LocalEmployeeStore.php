<?php

namespace App\Services;

/**
 * Penyimpanan lokal (file JSON) dengan method yang sama seperti RestApiExampleClient.
 * Dipakai kalau Dummy API sedang mati (API_DRIVER=local). Data benar-benar tersimpan.
 */
class LocalEmployeeStore
{
    private $file;

    public function __construct($file)
    {
        $this->file = $file;
    }

    private function load()
    {
        if (!file_exists($this->file)) {
            $dir = dirname($this->file);
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            $this->save($this->seed());
        }
        $rows = json_decode((string) file_get_contents($this->file), true);
        return is_array($rows) ? $rows : [];
    }

    private function save(array $rows)
    {
        file_put_contents($this->file, json_encode(array_values($rows), JSON_PRETTY_PRINT), LOCK_EX);
    }

    private function seed()
    {
        $names = [
            ['Tiger Nixon', 320800, 61], ['Garrett Winters', 170750, 63], ['Ashton Cox', 86000, 66],
            ['Cedric Kelly', 433060, 22], ['Airi Satou', 162700, 33], ['Brielle Williamson', 372000, 61],
            ['Herrod Chandler', 137500, 59], ['Rhona Davidson', 327900, 55],
        ];
        $rows = [];
        foreach ($names as $i => $n) {
            $rows[] = ['id' => $i + 1, 'name' => $n[0], 'salary' => $n[1], 'age' => $n[2]];
        }
        return $rows;
    }

    public function all()
    {
        $rows = $this->load();
        usort($rows, function ($a, $b) {
            return $a['id'] <=> $b['id'];
        });
        return $rows;
    }

    public function find($id)
    {
        foreach ($this->load() as $row) {
            if ($row['id'] == $id) {
                return $row;
            }
        }
        return null;
    }

    public function create(array $data)
    {
        $rows = $this->load();
        $max  = 0;
        foreach ($rows as $r) {
            $max = max($max, $r['id']);
        }
        $new = ['id' => $max + 1, 'name' => $data['name'], 'salary' => $data['salary'], 'age' => $data['age']];
        $rows[] = $new;
        $this->save($rows);
        return $new;
    }

    public function update($id, array $data)
    {
        $rows = $this->load();
        foreach ($rows as $i => $r) {
            if ($r['id'] == $id) {
                $rows[$i] = ['id' => $r['id'], 'name' => $data['name'], 'salary' => $data['salary'], 'age' => $data['age']];
                $this->save($rows);
                return $rows[$i];
            }
        }
        return null;
    }

    public function delete($id)
    {
        $rows = $this->load();
        $left = array_filter($rows, function ($r) use ($id) {
            return $r['id'] != $id;
        });
        $this->save($left);
        return count($left) < count($rows);
    }
}
