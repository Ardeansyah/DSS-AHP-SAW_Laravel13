@extends('layouts.skote')

@section('title', 'Selamat Datang — Arsipa DSS')

@push('styles')
<style>
    .welcome-hero {
        position: relative;
        border-radius: 14px;
        overflow: hidden;
        min-height: 390px;
        display: flex;
        align-items: center;
        padding: 3rem 3.25rem;
        margin-bottom: 1.75rem;
        background-color: #1F221D;
        /* Otomatis memprioritaskan welcome-bg.jpg / welcome-bg.png jika sudah Anda tambahkan, jika belum memakai placeholder welcome-bg.svg */
        background-image:
            linear-gradient(95deg, rgba(22, 24, 21, 0.90) 0%, rgba(28, 32, 26, 0.78) 55%, rgba(28, 32, 26, 0.52) 100%),
            url('{{ asset("images/welcome-bg.jpg") }}'),
            url('{{ asset("images/welcome-bg.png") }}'),
            url('{{ asset("images/welcome-bg.svg") }}');
        background-size: cover;
        background-position: center;
        border: 1px solid #2F332C;
        box-shadow: 0 10px 28px rgba(26, 27, 25, 0.12);
        color: #FFFFFF;
    }

    .welcome-hero-content {
        max-width: 720px;
        position: relative;
        z-index: 2;
    }

    .welcome-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        background-color: rgba(143, 168, 118, 0.22);
        border: 1px solid rgba(183, 204, 158, 0.35);
        color: #D6E6C3;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 1.1rem;
    }

    .welcome-title {
        font-size: 2.15rem;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.025em;
        color: #FFFFFF;
        margin: 0 0 0.85rem 0;
    }

    .welcome-desc {
        font-size: 15px;
        line-height: 1.65;
        color: #E2E5DE;
        margin: 0 0 1.75rem 0;
    }

    .welcome-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.85rem;
    }

    .btn-welcome-start {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        background-color: #637B4C;
        color: #FFFFFF;
        border: 1px solid #78935E;
        padding: 0.8rem 1.5rem;
        font-size: 14.5px;
        font-weight: 700;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.18s ease;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
    }

    .btn-welcome-start:hover {
        background-color: #4E613C;
        color: #FFFFFF;
        transform: translateY(-1px);
    }

    .welcome-placeholder-note {
        position: absolute;
        right: 1.25rem;
        bottom: 1rem;
        z-index: 2;
        background: rgba(20, 22, 19, 0.72);
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #D2D5CE;
        font-size: 11.5px;
        padding: 0.35rem 0.75rem;
        border-radius: 6px;
    }

    .feature-step-card {
        background: #FFFFFF;
        border: 1px solid var(--ed-border);
        border-radius: 10px;
        padding: 1.35rem;
        height: 100%;
    }

    .feature-step-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background-color: var(--ed-olive-light);
        color: var(--ed-olive);
        font-weight: 800;
        font-size: 13px;
        margin-bottom: 0.85rem;
    }

    @media (max-width: 767.98px) {
        .welcome-hero {
            padding: 2rem 1.5rem;
            min-height: 340px;
        }
        .welcome-title {
            font-size: 1.65rem;
        }
        .welcome-placeholder-note {
            position: static;
            margin-top: 1.25rem;
            display: inline-block;
        }
    }
</style>
@endpush

@section('content')
@php
    $milestones = app(\App\Services\MilestoneGatekeeper::class)->getMilestones();
    $firstStep = collect($milestones)->first();
    $startUrl = ($firstStep && !empty($firstStep['route']) && \Illuminate\Support\Facades\Route::has($firstStep['route']))
        ? route($firstStep['route'])
        : url('/spk/kriteria');
@endphp

<!-- Hero Banner dengan Placeholder Background Image -->
<section class="welcome-hero">
    <div class="welcome-hero-content">
        <div class="welcome-kicker">
            <i class="bx bx-layer"></i> SPK Hybrid AHP &amp; SAW
        </div>
        <h1 class="welcome-title">Selamat Datang di Sistem Pendukung Keputusan Arsipa</h1>
        <p class="welcome-desc">
            Platform evaluasi dan pemeringkatan siswa eligible jalur <strong>Seleksi Nasional Berdasarkan Prestasi (SNBP)</strong> pada <strong>SMKN 8 Surabaya</strong>. Menggabungkan <em>Analytical Hierarchy Process</em> (AHP) untuk pembobotan kriteria pakar dan <em>Simple Additive Weighting</em> (SAW) untuk perhitungan skor akhir yang objektif dan transparan.
        </p>

        <div class="welcome-actions">
            <a href="{{ $startUrl }}" class="btn-welcome-start">
                <span>Mulai Perhitungan</span>
                <i class="bx bx-right-arrow-alt fs-4"></i>
            </a>
        </div>
    </div>

    <div class="welcome-placeholder-note">
        <i class="bx bx-image-add me-1"></i> Background Placeholder: <code>/home/yore/Documents/Kuliah/SPK/spk-ahp-saw/public/images/welcome-bg.png</code>
    </div>
</section>

<!-- Ringkasan Alur Sistem -->
<div class="row g-3">
    <div class="col-md-4">
        <div class="feature-step-card">
            <div class="feature-step-num">01</div>
            <h3 class="h6 fw-bold mb-2">Pembobotan Kriteria (AHP)</h3>
            <p class="text-muted small mb-0">
                Kriteria dan bobot prioritas hasil kuesioner pakar tersimpan permanen. Anda tidak perlu mengulang perbandingan berpasangan kecuali terdapat perubahan kebijakan kriteria.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="feature-step-card">
            <div class="feature-step-num">02</div>
            <h3 class="h6 fw-bold mb-2">Normalisasi &amp; Skor SAW</h3>
            <p class="text-muted small mb-0">
                Unggah data siswa per angkatan atau jurusan untuk menghitung matriks keputusan ($X$), matriks normalisasi ($R$), dan nilai preferensi akhir ($V_i$) secara otomatis.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="feature-step-card">
            <div class="feature-step-num">03</div>
            <h3 class="h6 fw-bold mb-2">Reset Khusus Data SAW</h3>
            <p class="text-muted small mb-0">
                Gunakan tombol <strong>Reset Data SAW</strong> di sidebar kapan saja untuk mengganti dataset siswa baru tanpa menghapus konfigurasi kriteria dan bobot AHP.
            </p>
        </div>
    </div>
</div>
@endsection
