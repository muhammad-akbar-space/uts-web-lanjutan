<?php

namespace App\Http\Controllers;

use App\Services\NilaiService;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    protected $nilaiService;

    public function __construct(NilaiService $service)
    {
        $this->nilaiService = $service;
    }

    public function inputNilai(Request $request, $id)
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'angka'          => 'required|integer|min:0|max:100',
        ]);

        $this->nilaiService->storeNilai($id, $validated);

        return redirect()->route('mahasiswa.show', $id)
            ->with('success', 'Nilai berhasil disimpan!');
    }
}
