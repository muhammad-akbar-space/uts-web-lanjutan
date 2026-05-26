@extends('layouts.app')
@section('title', 'About — Portal Akademik Kebangsawanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <p style="font-size:0.7rem;letter-spacing:3px;color:var(--sage);font-weight:600;text-transform:uppercase;margin-bottom:4px;">Developer</p>
        <h2 class="mb-4" style="color:var(--charcoal);">Tentang Proyek Ini</h2>

        <div class="glass-card p-4 mb-4">
            <div class="d-flex align-items-center gap-4 mb-4">
                <div style="width:72px;height:72px;border-radius:50%;overflow:hidden;border:2px solid var(--sage);display:flex;align-items:center;justify-content:center;">
                    <img src="{{ asset('BarNews.jpeg') }}" alt="Foto Muhammad Akbar Firnanda" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div>

                    <h4 class="mb-0" style="color:var(--charcoal);">Muhammad Akbar Firnanda</h4>
                    <p class="mb-1" style="font-size:0.82rem;color:var(--muted);">NIM: 2410051</p>
                    <span class="badge-jurusan">STMIK Antar Bangsa</span>
                </div>
            </div>
            <div class="row g-3">
                @foreach([
                ['fa-code', 'Framework', 'Laravel 13'],
                ['fa-palette', 'UI Library', 'Bootstrap 5'],
                ['fa-database', 'Database', 'MySQL / SQLite'],
                ['fa-layer-group', 'Arsitektur', 'MVC Clean Architecture'],
                ] as $item)
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-3 p-3" style="background:rgba(90,120,111,0.05);border-radius:12px;">
                        <i class="fa-solid {{ $item[0] }}" style="color:var(--sage);font-size:1rem;width:20px;text-align:center;"></i>
                        <div>
                            <div style="font-size:0.72rem;color:var(--muted);font-weight:600;">{{ $item[1] }}</div>
                            <div style="font-size:0.84rem;color:var(--charcoal);font-weight:500;">{{ $item[2] }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="glass-card p-4">
            <h5 class="mb-3" style="color:var(--sage);">
                <i class="fa-solid fa-sitemap me-2"></i>Core System Blueprint
            </h5>
            @foreach([
            ['Migration & Model', '5 tabel relasional: jurusans, mahasiswas, kartu_mahasiswas, mata_kuliahs, nilais'],
            ['Relasi Eloquent', 'hasOne, belongsTo, belongsToMany dengan pivot angka'],
            ['Eager Loading', 'Semua query menggunakan with() untuk efisiensi N+1'],
            ['withCount()', 'Digunakan pada halaman statistik per jurusan'],
            ['Auto KTM', 'Nomor kartu digenerate otomatis: KTM-{NIM}'],
            ['Kalkulasi IPK', 'Konversi angka ke huruf & kalkulasi IPK otomatis di transkrip'],
            ['Print Mode', 'CSS @media print untuk cetak transkrip bersih tanpa elemen navigasi'],
            ] as $i => $item)
            <div class="d-flex gap-3 mb-3 {{ $i < 6 ? 'pb-3' : '' }}"
                style="{{ $i < 6 ? 'border-bottom:1px solid rgba(0,0,0,0.05)' : '' }}">
                <div style="width:6px;height:6px;border-radius:50%;background:var(--sage);margin-top:7px;flex-shrink:0;"></div>
                <div>
                    <div style="font-size:0.83rem;font-weight:600;color:var(--charcoal);">{{ $item[0] }}</div>
                    <div style="font-size:0.79rem;color:var(--muted);margin-top:2px;">{{ $item[1] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

<style>
    .row.justify-content-center {
        position: relative;
        overflow: hidden;
        padding-top: 20px;
    }

    /* CSS dasar untuk bintang melayang */
    .floating-star {
        position: absolute;
        color: rgba(143, 162, 149, 0.2);
        /* Warna sage transparan biar kalem */
        pointer-events: none;
        z-index: 0;
        animation: bintangGerak 7s infinite ease-in-out;
    }

    /* Sebaran posisi, ukuran, dan delay animasi tiap bintang */
    .b1 {
        top: 5%;
        left: 3%;
        font-size: 1rem;
        animation-duration: 6s;
    }

    .b2 {
        top: 12%;
        right: 5%;
        font-size: 1.4rem;
        animation-delay: 1.5s;
        animation-duration: 8s;
    }

    .b3 {
        top: 40%;
        left: 6%;
        font-size: 0.8rem;
        animation-delay: 3s;
        animation-duration: 5s;
    }

    .b4 {
        top: 65%;
        right: 8%;
        font-size: 1.2rem;
        animation-delay: 0.5s;
        animation-duration: 9s;
    }

    .b5 {
        bottom: 8%;
        left: 12%;
        font-size: 1.5rem;
        animation-delay: 2s;
        animation-duration: 7s;
    }

    .b6 {
        bottom: 15%;
        right: 4%;
        font-size: 0.9rem;
        animation-delay: 4s;
        animation-duration: 6s;
    }

    .b7 {
        top: 25%;
        left: 85%;
        font-size: 1.1rem;
        animation-delay: 1s;
        animation-duration: 7.5s;
    }

    .b8 {
        bottom: 45%;
        left: 4%;
        font-size: 1.3rem;
        animation-delay: 2.5s;
        animation-duration: 8.5s;
    }

    @keyframes bintangGerak {
        0% {
            transform: translateY(0) rotate(0deg) scale(0.8);
            opacity: 0;
        }

        50% {
            opacity: 0.9;
        }

        100% {
            transform: translateY(-35px) rotate(180deg) scale(1.1);
            opacity: 0;
        }
    }

    .glass-card {
        position: relative;
        z-index: 1;
    }
</style>

<i class="fa-solid fa-star floating-star b1"></i>
<i class="fa-solid fa-star floating-star b2"></i>
<i class="fa-solid fa-star floating-star b3"></i>
<i class="fa-solid fa-star floating-star b4"></i>
<i class="fa-solid fa-star floating-star b5"></i>
<i class="fa-solid fa-star floating-star b6"></i>
<i class="fa-solid fa-star floating-star b7"></i>
<i class="fa-solid fa-star floating-star b8"></i>