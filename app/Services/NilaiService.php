<?php

namespace App\Services;

use App\Models\Mahasiswa;

class NilaiService
{
    public function storeNilai($id, array $data)
    {
        return Mahasiswa::findOrFail($id)->mataKuliahs()->syncWithoutDetaching([
            $data['mata_kuliah_id'] => ['angka' => $data['angka']],
        ]);
    }
}
