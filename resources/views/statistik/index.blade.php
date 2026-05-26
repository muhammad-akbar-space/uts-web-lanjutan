@extends('layouts.app')
@section('title', 'Statistik — SAKTI-Premium')

@section('content')
<div class="mb-4">
    <p style="font-size:0.7rem;letter-spacing:3px;color:var(--sage);font-weight:600;text-transform:uppercase;margin-bottom:4px;">Analitik</p>
    <h2 class="mb-0" style="color:var(--charcoal);">Statistik Mahasiswa per Jurusan</h2>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="glass-card p-4 text-center">
            <div style="font-size:0.72rem;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Total Mahasiswa</div>
            <div style="font-family:'Playfair Display',serif;font-size:2.5rem;font-weight:700;color:var(--sage);">{{ $totalMhs }}</div>
            <div style="font-size:0.78rem;color:var(--muted);">seluruh program studi</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 text-center">
            <div style="font-size:0.72rem;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Program Studi Aktif</div>
            <div style="font-family:'Playfair Display',serif;font-size:2.5rem;font-weight:700;color:var(--sage);">{{ $jurusans->count() }}</div>
            <div style="font-size:0.78rem;color:var(--muted);">jurusan terdaftar</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 text-center">
            <div style="font-size:0.72rem;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Rata-rata per Jurusan</div>
            <div style="font-family:'Playfair Display',serif;font-size:2.5rem;font-weight:700;color:var(--sage);">
                {{ $jurusans->count() > 0 ? number_format($totalMhs / $jurusans->count(), 1) : 0 }}
            </div>
            <div style="font-size:0.78rem;color:var(--muted);">mahasiswa / jurusan</div>
        </div>
    </div>
</div>

<div class="row g-4">
    @forelse($jurusans as $j)
    @php $persen = $totalMhs > 0 ? round($j->mahasiswas_count / $totalMhs * 100) : 0; @endphp
    <div class="col-md-4">
        <div class="glass-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div style="width:48px;height:48px;border-radius:14px;background:rgba(90,120,111,0.12);display:flex;align-items:center;justify-content:center;">
                    <span style="font-family:'Playfair Display',serif;font-size:1rem;font-weight:700;color:var(--sage);">{{ $j->kode_jurusan }}</span>
                </div>
                <span style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:var(--sage);">{{ $j->mahasiswas_count }}</span>
            </div>
            <div style="font-weight:600;font-size:0.9rem;color:var(--charcoal);margin-bottom:4px;">{{ $j->nama_jurusan }}</div>
            <div style="font-size:0.78rem;color:var(--muted);margin-bottom:16px;">{{ $j->mahasiswas_count }} mahasiswa terdaftar</div>
            <div style="background:var(--sage-pale);border-radius:50px;height:6px;margin-bottom:6px;">
                <div style="background:var(--sage);width:{{ $persen }}%;height:6px;border-radius:50px;"></div>
            </div>
            <div style="font-size:0.75rem;color:var(--muted);">{{ $persen }}% dari total mahasiswa</div>
            <div class="mt-3 pt-3" style="border-top:1px solid rgba(90,120,111,0.1);">
                <a href="{{ route('mahasiswa.index', ['jurusan' => $j->kode_jurusan]) }}"
                    class="btn-sage-outline btn-sm-sage">
                    <i class="fa-solid fa-users me-1"></i>Lihat Mahasiswa
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="glass-card p-4 text-center" style="color:var(--muted);">Belum ada data jurusan.</div>
    </div>
    @endforelse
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


        /* Animasi portal */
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
            /* Menyesuaikan agar pas di belakang glass card profil */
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

        /* Animasi putar searah jarum jam */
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