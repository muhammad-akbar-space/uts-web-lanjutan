@extends('layout')

@section('title', 'Home - Welcome')

@section('content')
<div class="animate__animated animate__fadeInUp text-center">

    <div class="mb-5 animate__animated animate__jackInTheBox">
        <img src="{{ asset('instansiseluler.jpg') }}"
            alt="School Supplies"
            class="img-fluid"
            style="max-height: 250px; border-radius: 20px;">
    </div>

    <div class="px-4">
        <h1 class="fw-bold mb-3" style="color: #5D4037; letter-spacing: -1px;">
            Welcome To Akademik App
        </h1>
        <p class="lead text-muted mb-4" style="font-size: 1.1rem; max-width: 500px; margin: 0 auto;">
            Proyek sederhana ini dibuat sebagai langkah awal saya dalam mempelajari <strong>Laravel 13</strong>. Di sini saya mencoba mempraktikkan cara membuat struktur website yang rapi menggunakan <em>Blade Templating</em> untuk menampilkan profil Pribadi.
        </p>
    </div>

    <hr class="my-5" style="border-top: 2px dashed #A68069; opacity: 0.2;">

    <div class="d-grid gap-2 col-md-8 mx-auto">
        <a href="/profile" class="btn btn-primary btn-lg shadow animate__animated animate__pulse animate__infinite animate__slow">
            <i class="fas fa-user-grad me-2"></i> Lihat Profil Mahasiswa
        </a>
    </div>

</div>
@endsection