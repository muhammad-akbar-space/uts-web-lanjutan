<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\KartuMahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function index(Request $request)
    {
        $query = Mahasiswa::with(['jurusan', 'kartuMahasiswa', 'mataKuliahs']);

        if ($request->filled('jurusan')) {
            $query->whereHas('jurusan', function ($q) use ($request) {
                $q->where('kode_jurusan', $request->jurusan);
            });
        }

        $mahasiswas = $query->latest()->get();
        $jurusans   = Jurusan::all();

        return view('mahasiswa.index', compact('mahasiswas', 'jurusans'));
    }

    public function create()
    {
        $jurusans = Jurusan::all();
        return view('mahasiswa.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'           => 'required|unique:mahasiswas,nim',
            'nama'          => 'required|string|max:255',
            'email'         => 'required|email|unique:mahasiswas,email',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'nullable|string',
            'jurusan_id'    => 'required|exists:jurusans,id',
        ], [
            'nim.required'           => 'NIM wajib diisi.',
            'nim.unique'             => 'NIM sudah terdaftar.',
            'nama.required'          => 'Nama wajib diisi.',
            'email.required'         => 'Email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
            'email.unique'           => 'Email sudah digunakan.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in'       => 'Jenis kelamin harus L atau P.',
            'jurusan_id.required'    => 'Jurusan wajib dipilih.',
            'jurusan_id.exists'      => 'Jurusan tidak valid.',
        ]);

        $mahasiswa = Mahasiswa::create($validated);

        KartuMahasiswa::create([
            'mahasiswa_id' => $mahasiswa->id,
            'no_kartu'     => 'KTM-' . $mahasiswa->nim,
        ]);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Mahasiswa ' . $mahasiswa->nama . ' berhasil ditambahkan & KTM otomatis diterbitkan!');
    }

    public function show($id)
    {
        $mahasiswa   = Mahasiswa::with(['jurusan', 'kartuMahasiswa', 'mataKuliahs'])->findOrFail($id);
        $mataKuliahs = MataKuliah::all();

        $totalSks   = 0;
        $totalBobot = 0;

        foreach ($mahasiswa->mataKuliahs as $mk) {
            $angka       = $mk->pivot->angka;
            $bobot       = $this->angkaKeBobot($angka);
            $totalSks   += $mk->sks;
            $totalBobot += $bobot * $mk->sks;
        }

        $ipk = $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0;

        return view('mahasiswa.show', compact('mahasiswa', 'mataKuliahs', 'totalSks', 'ipk'));
    }

    public function inputNilai(Request $request, $id)
    {
        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'angka'          => 'required|integer|min:0|max:100',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->mataKuliahs()->syncWithoutDetaching([
            $request->mata_kuliah_id => ['angka' => $request->angka],
        ]);

        return redirect()->route('mahasiswa.show', $id)
            ->with('success', 'Nilai berhasil disimpan!');
    }

    public function statistik()
    {
        $jurusans = Jurusan::withCount('mahasiswas')->get();
        $totalMhs = $jurusans->sum('mahasiswas_count');

        return view('statistik.index', compact('jurusans', 'totalMhs'));
    }

    public function angkaKeBobot(int $angka): float
    {
        if ($angka >= 85) return 4.0;
        if ($angka >= 75) return 3.0;
        if ($angka >= 65) return 2.0;
        if ($angka >= 55) return 1.0;
        return 0.0;
    }

    public static function angkaKeHuruf(int $angka): string
    {
        if ($angka >= 85) return 'A';
        if ($angka >= 75) return 'B';
        if ($angka >= 65) return 'C';
        if ($angka >= 55) return 'D';
        return 'E';
    }
}
