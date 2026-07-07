<?php

namespace App\Http\Controllers;

use App\Services\MahasiswaService;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    protected $mahasiswaService;

    public function __construct(MahasiswaService $service)
    {
        $this->mahasiswaService = $service;
    }

    public function home()
    {
        return view('home');
    }
    public function about()
    {
        return view('about');
    }

    //Memanggil Service
    public function index(Request $request)
    {
        return view('mahasiswa.index', $this->mahasiswaService->getIndexData($request));
    }

    public function create()
    {
        return view('mahasiswa.create', ['jurusans' => Jurusan::all()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswas,nim',
            'nama' => 'required',
            'email' => 'required|email|unique:mahasiswas,email',
            'jenis_kelamin' => 'required',
            'jurusan_id' => 'required'
        ]);

        $this->mahasiswaService->storeData($validated);
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function show($id)
    {
        return view('mahasiswa.show', $this->mahasiswaService->getShowData($id));
    }
}
