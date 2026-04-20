@extends('layout')
@section('title', 'Profile')
@section('content')
@section('title', 'Profile Mahasiswa' )

@section('content')
<div class="animate__animated animate__zoomIn text-center">
    <div class="mb-4">
        <img src="{{ asset('BarNews.jpeg') }}"
            class="rounded-circle shadow"
            alt="Profile Photo"
            style="width: 150px; height: 150px; object-fit: cover; border: 5px solid #EDE0D4;">
    </div>

    <h2 class="fw-bold" style="color: #5D4037;">Profil Mahasiswa</h2>
    <p class="text-muted">Informasi Akademik</p>
    <hr class="my-4">

    <div class="d-flex justify-content-center">
        <div class="text-start">
            <p class="mb-2"><strong>Nama Lengkap:</strong> Muhammad Akbar Firnanda</p>
            <p class="mb-2"><strong>NIM:</strong> 2410051</p>
            <p class="mb-2"><strong>Kampus:</strong> STMIK Antar Bangsa</p>
            <p class="mb-2"><strong>Prodi:</strong> Teknik Informatika</p>
            <p class="mb-2"><strong>Status:</strong> Mahasiswa Aktif (Active Student)</p>
            <p class="mb-2"><strong>Skill:</strong> Visual Arts,Creative Media,Web Development,Adaptive Learning</p>
        </div>
    </div>

    <div class="mt-5">
        <a href="/" class="btn btn-primary">Kembali ke Home</a>
    </div>
</div>
@endsection