@extends('layouts.app')
@section('title', 'Home — Portal Akademik Kebangsawanan')

@section('content')
<div class="row align-items-center" style="min-height:72vh;">
    <div class="col-lg-6">
        <p style="font-size:0.72rem;letter-spacing:3px;color:var(--sage);font-weight:600;text-transform:uppercase;margin-bottom:8px;">
            INTEGRATED ACADEMIC SYSTEM
        </p>
        <h1 style="font-size:clamp(2rem,4vw,3.2rem);line-height:1.2;color:var(--charcoal);margin-bottom:20px;">
            Integrasi Data Dan<br>
            <span style="color:var(--sage);">Akademik Modern</span>
        </h1>
        <p style="font-size:0.9rem;color:var(--muted);line-height:1.8;max-width:460px;margin-bottom:32px;">
            Platform terpusat untuk manajemen data mahasiswa, transkrip nilai, dan laporan statistik akademik
            dengan teknologi Laravel terkini.
        </p>
        <div class="d-flex gap-3 flex-wrap">
            <a href="{{ route('mahasiswa.index') }}" class="btn-sage" style="padding:12px 28px;">
                <i class="fa-solid fa-users me-2"></i>Lihat Mahasiswa
            </a>
            <a href="{{ route('mahasiswa.create') }}" class="btn-sage-outline" style="padding:12px 28px;">
                <i class="fa-solid fa-plus me-2"></i>Tambah Mahasiswa
            </a>
        </div>
        <div class="d-flex gap-4 mt-5">
            <div>
                <div style="font-family:'Playfair Display',serif;font-size:1.8rem;color:var(--sage);font-weight:700;">5+</div>
                <div style="font-size:0.75rem;color:var(--muted);">Relasi Tabel</div>
            </div>
            <div style="border-left:1px solid var(--sage-pale);padding-left:24px;">
                <div style="font-family:'Playfair Display',serif;font-size:1.8rem;color:var(--sage);font-weight:700;">MVC</div>
                <div style="font-size:0.75rem;color:var(--muted);">Arsitektur Elegant</div>
            </div>
            <div style="border-left:1px solid var(--sage-pale);padding-left:24px;">
                <div style="font-family:'Playfair Display',serif;font-size:1.8rem;color:var(--sage);font-weight:700;">IPK</div>
                <div style="font-size:0.75rem;color:var(--muted);">Kalkulasi Otomatis</div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 d-none d-lg-flex justify-content-end">
        <div class="glass-card p-4" style="max-width:340px;width:100%;">
            <p style="font-size:0.72rem;text-transform:uppercase;letter-spacing:2px;color:var(--muted);margin-bottom:16px;">
                Core System Blueprint
            </p>
            @foreach([
            ['fa-database', 'Migration & Seeder', '5 Tabel Relasional'],
            ['fa-cubes', 'Eloquent ORM', 'Eager Loading & withCount'],
            ['fa-id-card', 'Auto KTM', 'Format: KTM-NIM'],
            ['fa-calculator', 'Kalkulasi IPK', 'Konversi Angka → Huruf'],
            ['fa-print', 'Cetak Transkrip', 'Print-mode Optimized'],
            ] as $item)
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:36px;height:36px;border-radius:10px;background:var(--sage-pale);display:flex;align-items:center;justify-content:center;">
                    <i class="fa-solid {{ $item[0] }}" style="color:var(--sage);font-size:0.85rem;"></i>
                </div>
                <div>
                    <div style="font-size:0.83rem;font-weight:600;color:var(--charcoal);">{{ $item[1] }}</div>
                    <div style="font-size:0.74rem;color:var(--muted);">{{ $item[2] }}</div>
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
        min-height: 85vh;
    }

    .portal-digital {
        position: absolute;
        color: rgba(143, 162, 149, 0.16);
        /* Sage transparan */
        pointer-events: none;
        z-index: 0;
        animation: portalMasuk 9s infinite linear;
    }

    .pt1 {
        top: 12%;
        left: 6%;
        font-size: 1.4rem;
        animation-duration: 7s;
    }

    .pt2 {
        top: 45%;
        left: 5%;
        font-size: 1.1rem;
        animation-delay: 2.5s;
        animation-duration: 8s;
    }

    .pt3 {
        bottom: 15%;
        left: 8%;
        font-size: 1.5rem;
        animation-delay: 4.5s;
        animation-duration: 7.5s;
    }

    .pt4 {
        top: 10%;
        right: 7%;
        font-size: 1.6rem;
        animation-delay: 1.5s;
        animation-duration: 9s;
    }

    .pt5 {
        top: 50%;
        right: 6%;
        font-size: 1.2rem;
        animation-delay: 5s;
        animation-duration: 8.5s;
    }

    .pt6 {
        bottom: 18%;
        right: 9%;
        font-size: 1.7rem;
        animation-delay: 0.5s;
        animation-duration: 10s;
    }

    @keyframes portalMasuk {
        0% {
            transform: scale(0.6) rotate(0deg);
            opacity: 0;
        }

        50% {
            opacity: 0.75;
        }

        100% {
            transform: scale(1.4) rotate(360deg);
            opacity: 0;
        }
    }

    .portal-container {
        position: absolute;
        top: 40%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 1px;
        height: 1px;
        z-index: 0;
        pointer-events: none;
    }

    .ring-layer-1 {
        position: absolute;
        width: 190px;
        height: 190px;
        margin-top: -95px;
        margin-left: -95px;
        border: 1.5px dashed rgba(143, 162, 149, 0.25);
        border-radius: 50%;
        animation: putarPortal 12s infinite linear;
    }

    .ring-layer-1::before {
        content: '';
        position: absolute;
        top: 22px;
        left: 22px;
        width: 8px;
        height: 8px;
        background: rgba(143, 162, 149, 0.4);
        border-radius: 50%;
    }

    .ring-layer-2 {
        position: absolute;
        width: 340px;
        height: 340px;
        margin-top: -170px;
        margin-left: -170px;
        border: 1px dashed rgba(143, 162, 149, 0.15);
        border-radius: 50%;
        animation: putarPortalTerbalik 18s infinite linear;
    }

    .ring-layer-2::before {
        content: '';
        position: absolute;
        bottom: 45px;
        right: 45px;
        width: 6px;
        height: 6px;
        background: rgba(143, 162, 149, 0.3);
        border-radius: 50%;
    }

    .ring-layer-2::after {
        content: '';
        position: absolute;
        top: 50%;
        left: -5px;
        width: 10px;
        height: 10px;
        background: rgba(143, 162, 149, 0.2);
        border-radius: 50%;
    }

    @keyframes putarPortal {
        0% {
            transform: rotate(0deg) scale(0.95);
            opacity: 0.4;
        }

        50% {
            opacity: 0.8;
            transform: rotate(180deg) scale(1.02);
        }

        100% {
            transform: rotate(360deg) scale(0.95);
            opacity: 0.4;
        }
    }

    @keyframes putarPortalTerbalik {
        0% {
            transform: rotate(360deg) scale(1);
            opacity: 0.3;
        }

        50% {
            opacity: 0.6;
            transform: rotate(180deg) scale(0.97);
        }

        100% {
            transform: rotate(0deg) scale(1);
            opacity: 0.3;
        }
    }

    .glass-card {
        position: relative;
        z-index: 1;
    }
</style>

<i class="fa-solid fa-code portal-digital pt1"></i>
<i class="fa-solid fa-network-wired portal-digital pt2"></i>
<i class="fa-solid fa-terminal portal-digital pt3"></i>

<i class="fa-solid fa-key portal-digital pt4"></i>
<i class="fa-solid fa-lock-open portal-digital pt5"></i>
<i class="fa-solid fa-display portal-digital pt6"></i>

<div class="portal-container">
    <div class="ring-layer-1"></div>
    <div class="ring-layer-2"></div>
</div>