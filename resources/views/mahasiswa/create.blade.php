@extends('layouts.app')
@section('title', 'Tambah Mahasiswa — SAKTI-Premium')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <p style="font-size:0.7rem;letter-spacing:3px;color:var(--sage);font-weight:600;text-transform:uppercase;margin-bottom:4px;">Registrasi</p>
        <h2 class="mb-4" style="color:var(--charcoal);">Tambah Mahasiswa Baru</h2>

        <div class="glass-card p-4">

            @if($errors->any())
            <div class="mb-4 p-3" style="background:rgba(220,53,69,0.08);border:1px solid rgba(220,53,69,0.2);border-radius:12px;font-size:0.83rem;color:#842029;">
                <i class="fa-solid fa-triangle-exclamation me-2"></i><strong>Terdapat kesalahan:</strong>
                <ul class="mb-0 mt-2 ps-3">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('mahasiswa.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">NIM <span style="color:#dc3545">*</span></label>
                        <input type="text" name="nim" value="{{ old('nim') }}"
                            class="form-control @error('nim') is-invalid @enderror"
                            placeholder="Contoh: 2021009">
                        @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap <span style="color:#dc3545">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama') }}"
                            class="form-control @error('nama') is-invalid @enderror"
                            placeholder="Nama lengkap mahasiswa">
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Email <span style="color:#dc3545">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="email@institusi.ac.id">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jenis Kelamin <span style="color:#dc3545">*</span></label>
                        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                            <option value="">— Pilih —</option>
                            <option value="L" {{ old('jenis_kelamin')=='L' ? 'selected' : '' }}>Laki-laki (L)</option>
                            <option value="P" {{ old('jenis_kelamin')=='P' ? 'selected' : '' }}>Perempuan (P)</option>
                        </select>
                        @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jurusan <span style="color:#dc3545">*</span></label>
                        <select name="jurusan_id" class="form-select @error('jurusan_id') is-invalid @enderror">
                            <option value="">— Pilih Jurusan —</option>
                            @foreach($jurusans as $j)
                            <option value="{{ $j->id }}" {{ old('jurusan_id')==$j->id ? 'selected' : '' }}>
                                {{ $j->kode_jurusan }} — {{ $j->nama_jurusan }}
                            </option>
                            @endforeach
                        </select>
                        @error('jurusan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"
                            placeholder="Alamat lengkap (opsional)">{{ old('alamat') }}</textarea>
                    </div>
                </div>
                <div class="d-flex gap-3 mt-4">
                    <button type="submit" class="btn-sage" style="padding:10px 28px;">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Simpan & Terbitkan KTM
                    </button>
                    <a href="{{ route('mahasiswa.index') }}" class="btn-sage-outline" style="padding:10px 22px;">
                        <i class="fa-solid fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </form>
        </div>

        <div class="mt-3 d-flex align-items-center gap-2" style="font-size:0.78rem;color:var(--muted);">
            <i class="fa-solid fa-id-card" style="color:var(--sage);"></i>
            Nomor KTM otomatis: <code style="color:var(--sage);">KTM-{NIM}</code>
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

    /* Animasi */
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