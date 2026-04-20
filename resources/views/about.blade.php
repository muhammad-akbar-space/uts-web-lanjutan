@extends('layout')

@section('title', 'About - Akademik App')

@section('content')
<div class="animate__animated animate__fadeIn">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color: #5D4037;"> The Application About</h2>
        <p class="text-muted">Creating Harmony between Logic and Aesthetics.</p>
        <hr class="mx-auto" style="width: 50px; border-top: 3px solid #A68069; border-radius: 10px;">
    </div>

    <p class="text-center mb-5" style="color: #6d4c41;">
        <strong>Akademik-App</strong> adalah proyek aplikasi berbasis web yang dikembangkan sebagai bagian dari tugas mata kuliah Pemrograman Web di<strong>STMIK Antar Bangsa</strong> </strong>. Proyek ini memfokuskan pada penerapan dasar-dasar <em>framework</em> <strong>Laravel 13</strong>, khususnya dalam pengelolaan <em>Routing</em>, <em>Controller</em>, dan penggunaan <em>Blade Templating</em> untuk menghasilkan antarmuka yang dinamis.
    </p>

    <div class="row g-3 text-center">
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 shadow-sm" style="background: #FFF2E2; border: 1px solid #EDE0D4;">
                <h3 class="mb-1">🐘</h3>
                <h6 class="fw-bold mb-0">PHP 8.2.12 </h6>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 shadow-sm" style="background: #FFF2E2; border: 1px solid #EDE0D4;">
                <h3 class="mb-1">🔥</h3>
                <h6 class="fw-bold mb-0">Laravel 13</h6>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 shadow-sm" style="background: #FFF2E2; border: 1px solid #EDE0D4;">
                <h3 class="mb-1">🎨</h3>
                <h6 class="fw-bold mb-0">Bootstrap 5</h6>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 shadow-sm" style="background: #FFF2E2; border: 1px solid #EDE0D4;">
                <h3 class="mb-1">💻</h3>
                <h6 class="fw-bold mb-0">VS Code</h6>
            </div>
        </div>
    </div>

    <div class="mt-5 p-4 rounded-4" style="background-color: #5D4037; color: #FFF2E2;">
        <p class="fst-italic mb-0 text-center">
            "Silence is a source of great strength."
        </p>
    </div>
</div>
@endsection