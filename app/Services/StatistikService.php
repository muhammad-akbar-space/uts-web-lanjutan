<?php

namespace App\Services;

use App\Models\Jurusan;

class StatistikService
{
    public function getStatistikData()
    {
        $jurusans = Jurusan::withCount('mahasiswas')->get();

        return [
            'jurusans' => $jurusans,
            'totalMhs' => $jurusans->sum('mahasiswas_count')
        ];
    }
}
