<?php

namespace App\Services;

use App\Models\Mahasiswa;
use App\Models\Jurusan;
use App\Models\MataKuliah;

class MahasiswaService
{
    public function getIndexData($request)
    {
        $query = Mahasiswa::with(['jurusan', 'kartuMahasiswa', 'mataKuliahs']);
        if ($request->filled('jurusan')) {
            $query->whereHas('jurusan', fn($q) => $q->where('kode_jurusan', $request->jurusan));
        }
        return ['mahasiswas' => $query->latest()->get(), 'jurusans' => Jurusan::all()];
    }

    public function storeData($validated)
    {
        $mahasiswa = Mahasiswa::create($validated);
        $mahasiswa->kartuMahasiswa()->create(['no_kartu' => 'KTM-' . $mahasiswa->nim]);
        return $mahasiswa;
    }

    public function getShowData($id)
    {
        $mahasiswa = Mahasiswa::with(['jurusan', 'kartuMahasiswa', 'mataKuliahs'])->findOrFail($id);
        return [
            'mahasiswa' => $mahasiswa,
            'mataKuliahs' => MataKuliah::all(),
            'ipk' => $mahasiswa->ipk,
            'totalSks' => $mahasiswa->mataKuliahs->sum('sks')
        ];
    }
}
