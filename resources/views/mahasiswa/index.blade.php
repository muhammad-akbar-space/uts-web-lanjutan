@extends('layouts.app')
@section('title', 'Daftar Mahasiswa — SAKTI-Premium')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <p style="font-size:0.7rem;letter-spacing:3px;color:var(--sage);font-weight:600;text-transform:uppercase;margin-bottom:0;">Data Akademik</p>
        <h2 class="mb-0" style="color:var(--charcoal);">Daftar Mahasiswa</h2>
    </div>
    <a href="{{ route('mahasiswa.create') }}" class="btn-sage">
        <i class="fa-solid fa-plus me-2"></i>Tambah Mahasiswa
    </a>
</div>

<div class="glass-card p-3 mb-4 d-flex align-items-center gap-2 flex-wrap no-print">
    <span style="font-size:0.78rem;font-weight:600;color:var(--muted);">
        <i class="fa-solid fa-filter me-1"></i>Filter:
    </span>
    <a href="{{ route('mahasiswa.index') }}"
        class="btn-sage-outline btn-sm-sage {{ !request('jurusan') ? 'active' : '' }}">Semua</a>
    @foreach($jurusans as $j)
    <a href="{{ route('mahasiswa.index', ['jurusan' => $j->kode_jurusan]) }}"
        class="btn-sage-outline btn-sm-sage {{ request('jurusan') == $j->kode_jurusan ? 'active' : '' }}">
        {{ $j->kode_jurusan }}
    </a>
    @endforeach
</div>

<div class="glass-card" style="overflow:hidden;">
    <div class="table-responsive">
        <table class="table table-sakti mb-0">
            <thead>
                <tr>
                    <th style="width:42px;">No</th>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Jurusan</th>
                    <th>No Kartu</th>
                    <th>Mata Kuliah & Nilai</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswas as $key => $m)
                <tr>
                    <td style="color:var(--muted);">{{ $key + 1 }}</td>
                    <td><code style="color:var(--sage);font-size:0.8rem;">{{ $m->nim }}</code></td>
                    <td style="font-weight:500;">{{ $m->nama }}</td>
                    <td>
                        <span class="badge-jurusan">{{ $m->jurusan->kode_jurusan ?? '-' }}</span>
                        <span style="font-size:0.78rem;color:var(--muted);margin-left:6px;">{{ $m->jurusan->nama_jurusan ?? '' }}</span>
                    </td>
                    <td>
                        @if($m->kartuMahasiswa)
                        <span style="font-size:0.78rem;color:var(--sage);font-weight:600;">{{ $m->kartuMahasiswa->no_kartu }}</span>
                        @else
                        <span style="color:var(--muted);">—</span>
                        @endif
                    </td>
                    <td>
                        @foreach($m->mataKuliahs->take(2) as $mk)
                        <span style="display:inline-block;background:var(--sage-pale);color:var(--sage);border-radius:50px;padding:2px 9px;font-size:0.72rem;font-weight:600;margin:2px;">
                            {{ $mk->nama_mk }}
                            <span style="background:var(--sage);color:#fff;border-radius:50px;padding:1px 6px;font-size:0.68rem;margin-left:3px;">{{ $mk->pivot->angka }}</span>
                        </span>
                        @endforeach
                        @if($m->mataKuliahs->count() > 2)
                        <span style="font-size:0.72rem;color:var(--muted);">+{{ $m->mataKuliahs->count() - 2 }} lagi</span>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        <a href="{{ route('mahasiswa.show', $m->id) }}" class="btn-sage-outline btn-sm-sage">
                            <i class="fa-solid fa-eye me-1"></i>Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:48px;color:var(--muted);">
                        <i class="fa-solid fa-inbox" style="font-size:2rem;display:block;margin-bottom:8px;"></i>
                        Belum ada data mahasiswa.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

<style>
    /* row utama halaman daftar mahasiswa */
    .row {
        position: relative;
        overflow: hidden;
        padding-top: 20px;
        min-height: 85vh;
    }

    .akademik-floating {
        position: absolute;
        color: rgba(143, 162, 149, 0.16);
        /* Warna green tea transparan */
        pointer-events: none;
        z-index: 0;
        animation: melayangAkademik 10s infinite ease-in-out;
    }

    .ak1 {
        top: 10%;
        left: 4%;
        font-size: 1.5rem;
        animation-duration: 8s;
    }

    /* logo topi */
    .ak2 {
        top: 42%;
        left: 6%;
        font-size: 1.2rem;
        animation-delay: 2s;
        animation-duration: 11s;
    }

    /* logo buku */
    .ak3 {
        bottom: 15%;
        left: 5%;
        font-size: 1.4rem;
        animation-delay: 4s;
        animation-duration: 9s;
    }

    /* logo pena */

    .ak4 {
        top: 12%;
        right: 5%;
        font-size: 1.6rem;
        animation-delay: 1s;
        animation-duration: 10s;
    }

    /* User/Siswa Kanan */
    .ak5 {
        top: 48%;
        right: 7%;
        font-size: 1.3rem;
        animation-delay: 5s;
        animation-duration: 8.5s;
    }

    /* ID Card Kanan */
    .ak6 {
        bottom: 18%;
        right: 4%;
        font-size: 1.5rem;
        animation-delay: 3s;
        animation-duration: 12s;
    }

    /* Wisuda Kanan */
    @keyframes melayangAkademik {
        0% {
            transform: translateY(0) translateX(0) rotate(0deg);
            opacity: 0;
        }

        30% {
            opacity: 0.7;
        }

        50% {
            transform: translateY(-20px) translateX(10px) rotate(10deg);
            opacity: 0.8;
        }

        70% {
            opacity: 0.7;
        }

        100% {
            transform: translateY(-40px) translateX(-5px) rotate(-10deg);
            opacity: 0;
        }
    }

    .card-header,
    .bg-primary {
        background-color: #8fa295 !important;
        color: white !important;
        border-bottom: none;
    }

    .btn-outline-primary {
        color: #8fa295 !important;
        border-color: #8fa295 !important;
    }

    .btn-outline-primary:hover,
    .btn-primary {
        background-color: #8fa295 !important;
        border-color: #8fa295 !important;
        color: white !important;
    }

    .badge.bg-secondary {
        background-color: #a7b8ad !important;
        color: #2f3e46 !important;
    }

    /* Memastikan card tabel di depan background */
    .card,
    .table-responsive {
        position: relative;
        z-index: 1;
        background: rgba(255, 255, 255, 0.95);
        /* Biar teks tabel gak ketabrak ikon belakang */
    }
</style>

<i class="fa-solid fa-graduation-cap akademik-floating ak1"></i>
<i class="fa-solid fa-book akademik-floating ak2"></i>
<i class="fa-solid fa-pen-nib akademik-floating ak3"></i>

<i class="fa-solid fa-user-graduate akademik-floating ak4"></i>
<i class="fa-solid fa-id-card akademik-floating ak5"></i>
<i class="fa-solid fa-award akademik-floating ak6"></i>