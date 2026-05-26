@extends('layouts.app')
@section('title', 'Detail — ' . $mahasiswa->nama)

@push('styles')
<style>
    @media print {

        .no-print,
        .modal {
            display: none !important;
        }

        .glass-card {
            background: #fff !important;
            border: 1px solid #ddd !important;
            box-shadow: none !important;
            backdrop-filter: none !important;
        }

        body {
            background: #fff !important;
            background-image: none !important;
        }

        * {
            color: #000 !important;
        }
    }
</style>
@endpush

@section('content')
@php
$genderCode = strtoupper($mahasiswa->jenis_kelamin);
$photoIndex = $mahasiswa->id % 4;

$malePhotos = [
"https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80",
"https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=500&q=80",
"https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=500&q=80",
"https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=500&q=80",
];
$femalePhotos = [
"https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80",
"https://images.unsplash.com/photo-1589156280159-27698a70f29e?auto=format&fit=crop&w=500&q=80",
"https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?auto=format&fit=crop&w=500&q=80",
"https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=500&q=80",
];

if ($genderCode == 'L' || $genderCode == 'LAKI-LAKI') {
$fotoUrl = $malePhotos[$photoIndex];
$genderLabel = "Laki-laki";
} else {
$fotoUrl = $femalePhotos[$photoIndex];
$genderLabel = "Perempuan";
}
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <div>
        <p style="font-size:0.7rem;letter-spacing:3px;color:var(--sage);font-weight:600;text-transform:uppercase;margin-bottom:0;">Profil & Transkrip</p>
        <h2 class="mb-0" style="color:var(--charcoal);">Detail Mahasiswa</h2>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn-sage-outline" style="font-size:0.82rem;">
            <i class="fa-solid fa-print me-1"></i>Cetak Transkrip
        </button>
        <a href="{{ route('mahasiswa.index') }}" class="btn-sage-outline" style="font-size:0.82rem;">
            <i class="fa-solid fa-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Kiri: Biodata --}}
    <div class="col-lg-4">
        <div class="glass-card p-4 text-center" style="position:sticky;top:90px;">
            <img src="{{ $fotoUrl }}" alt="Foto {{ $mahasiswa->nama }}"
                style="width:110px;height:110px;border-radius:50%;object-fit:cover;border:3px solid var(--sage);margin-bottom:16px;box-shadow:0 4px 16px rgba(90,120,111,0.2);">
            <h4 class="mb-1" style="color:var(--charcoal);">{{ $mahasiswa->nama }}</h4>
            <code style="font-size:0.82rem;color:var(--sage);">{{ $mahasiswa->nim }}</code>
            <div class="mt-2 mb-3">
                <span class="badge-jurusan">{{ $mahasiswa->jurusan->kode_jurusan ?? '-' }}</span>
            </div>
            <div style="text-align:left;border-top:1px solid rgba(90,120,111,0.12);padding-top:16px;">
                @foreach([
                ['fa-envelope', 'Email', $mahasiswa->email],
                ['fa-venus-mars', 'Jenis Kelamin', $genderLabel],
                ['fa-building-columns','Jurusan', $mahasiswa->jurusan->nama_jurusan ?? '-'],
                ['fa-location-dot', 'Alamat', $mahasiswa->alamat ?? '-'],
                ['fa-id-card', 'No. KTM', $mahasiswa->kartuMahasiswa->no_kartu ?? '-'],
                ] as $row)
                <div class="d-flex gap-3 mb-3">
                    <i class="fa-solid {{ $row[0] }}" style="color:var(--sage);width:16px;font-size:0.82rem;margin-top:3px;flex-shrink:0;"></i>
                    <div>
                        <div style="font-size:0.7rem;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">{{ $row[1] }}</div>
                        <div style="font-size:0.83rem;color:var(--charcoal);">{{ $row[2] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            <div style="background:rgba(90,120,111,0.08);border-radius:12px;padding:16px;margin-top:8px;">
                <div style="font-size:0.72rem;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">IPK</div>
                <div style="font-family:'Playfair Display',serif;font-size:2.2rem;font-weight:700;color:var(--sage);">{{ number_format($ipk, 2) }}</div>
                <div style="font-size:0.75rem;color:var(--muted);">Total SKS: {{ $totalSks }}</div>
            </div>
            <button class="btn-sage no-print mt-3" style="width:100%;" data-bs-toggle="modal" data-bs-target="#modalNilai">
                <i class="fa-solid fa-plus me-2"></i>Input Nilai MK
            </button>
        </div>
    </div>

    {{-- Kanan: Transkrip --}}
    <div class="col-lg-8">
        <div class="glass-card" style="overflow:hidden;">
            <div class="p-4" style="border-bottom:1px solid rgba(90,120,111,0.1);">
                <h5 class="mb-0" style="color:var(--charcoal);">
                    <i class="fa-solid fa-scroll me-2" style="color:var(--sage);"></i>
                    Transkrip Nilai Akademik
                </h5>
            </div>
            @if($mahasiswa->mataKuliahs->count() > 0)
            <div class="table-responsive">
                <table class="table table-sakti mb-0">
                    <thead>
                        <tr>
                            <th style="width:40px;">#</th>
                            <th>Kode MK</th>
                            <th>Nama Mata Kuliah</th>
                            <th style="text-align:center;">SKS</th>
                            <th style="text-align:center;">Angka</th>
                            <th style="text-align:center;">Huruf</th>
                            <th style="text-align:center;" class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mahasiswa->mataKuliahs as $i => $mk)
                        @php
                        $angka = $mk->pivot->angka;
                        $huruf = \App\Http\Controllers\MahasiswaController::angkaKeHuruf($angka);
                        $hColor = match($huruf) {
                        'A' => '#2d7a4f',
                        'B' => '#1d6fa5',
                        'C' => '#a06010',
                        'D' => '#a03020',
                        default => '#888'
                        };
                        @endphp
                        <tr>
                            <td style="color:var(--muted);">{{ $i + 1 }}</td>
                            <td><code style="font-size:0.78rem;color:var(--sage);">{{ $mk->kode_mk }}</code></td>
                            <td style="font-weight:500;">{{ $mk->nama_mk }}</td>
                            <td style="text-align:center;">{{ $mk->sks }}</td>
                            <td style="text-align:center;font-weight:600;">{{ $angka }}</td>
                            <td style="text-align:center;">
                                <span style="background:{{ $hColor }}18;color:{{ $hColor }};border-radius:50px;padding:3px 12px;font-size:0.8rem;font-weight:700;">{{ $huruf }}</span>
                            </td>
                            <td style="text-align:center;" class="no-print">
                                <button class="btn-sage-outline btn-sm-sage"
                                    onclick="setEditNilai({{ $mk->id }}, '{{ $mk->nama_mk }}', {{ $angka }})"
                                    data-bs-toggle="modal" data-bs-target="#modalNilai">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align:right;font-weight:600;font-size:0.82rem;color:var(--muted);padding:12px 16px;border:none;">Total</td>
                            <td style="text-align:center;font-weight:700;color:var(--sage);border:none;">{{ $totalSks }}</td>
                            <td colspan="3" style="border:none;"></td>
                        </tr>
                        <tr>
                            <td colspan="7" style="border:none;padding:16px;">
                                <div style="background:rgba(90,120,111,0.08);border-radius:12px;padding:16px;display:flex;gap:32px;flex-wrap:wrap;">
                                    <div>
                                        <div style="font-size:0.72rem;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:1px;">Total SKS</div>
                                        <div style="font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:700;color:var(--charcoal);">{{ $totalSks }}</div>
                                    </div>
                                    <div style="border-left:1px solid rgba(90,120,111,0.2);padding-left:32px;">
                                        <div style="font-size:0.72rem;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:1px;">IPK</div>
                                        <div style="font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:700;color:var(--sage);">{{ number_format($ipk, 2) }}</div>
                                    </div>
                                    <div style="border-left:1px solid rgba(90,120,111,0.2);padding-left:32px;">
                                        <div style="font-size:0.72rem;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:1px;">Predikat</div>
                                        <div style="font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:700;color:var(--charcoal);">
                                            @if($ipk >= 3.5) Cumlaude
                                            @elseif($ipk >= 3.0) Sangat Memuaskan
                                            @elseif($ipk >= 2.5) Memuaskan
                                            @else Cukup @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            @else
            <div style="text-align:center;padding:48px;color:var(--muted);">
                <i class="fa-solid fa-scroll" style="font-size:2rem;display:block;margin-bottom:10px;"></i>
                Belum ada nilai. Klik "Input Nilai MK" untuk menambahkan.
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal Input Nilai --}}
<div class="modal fade" id="modalNilai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content"
            style="background:rgba(244,246,240,0.95);backdrop-filter:blur(20px);border:var(--glass-border);border-radius:var(--radius);box-shadow:var(--shadow-soft);">
            <div class="modal-header" style="border-bottom:1px solid rgba(90,120,111,0.1);">
                <h5 class="modal-title" id="modalNilaiLabel" style="font-size:1rem;color:var(--charcoal);">
                    <i class="fa-solid fa-star me-2" style="color:var(--sage);"></i>Input Nilai Mata Kuliah
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('mahasiswa.nilai', $mahasiswa->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Mata Kuliah <span style="color:#dc3545">*</span></label>
                        <select name="mata_kuliah_id" id="mk-select" class="form-select" required>
                            <option value="">— Pilih Mata Kuliah —</option>
                            @foreach($mataKuliahs as $mk)
                            <option value="{{ $mk->id }}">{{ $mk->kode_mk }} — {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Nilai Angka (0–100) <span style="color:#dc3545">*</span></label>
                        <input type="number" name="angka" id="angka-input" min="0" max="100"
                            class="form-control" placeholder="Masukkan nilai" required>
                        <div style="font-size:0.75rem;color:var(--muted);margin-top:6px;">
                            ≥85=A &nbsp;|&nbsp; ≥75=B &nbsp;|&nbsp; ≥65=C &nbsp;|&nbsp; ≥55=D &nbsp;|&nbsp; &lt;55=E
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-sage" style="flex:1;">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Nilai
                        </button>
                        <button type="button" class="btn-sage-outline" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function setEditNilai(mkId, mkNama, angka) {
        document.getElementById('mk-select').value = mkId;
        document.getElementById('angka-input').value = angka;
        document.getElementById('modalNilaiLabel').innerHTML =
            '<i class="fa-solid fa-pen-to-square me-2" style="color:var(--sage);"></i>Edit Nilai: ' + mkNama;
    }
</script>
@endpush