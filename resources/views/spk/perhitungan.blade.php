@extends('layouts.skote')
@section('title', '04 — Perhitungan & Normalisasi SAW')

@section('content')
@php
    $kriterias = $hasilSaw['kriterias'];
    $pembagi   = $hasilSaw['pembagi'];
    $hasil     = $hasilSaw['hasil'];
@endphp

<div class="ed-page-header">
    <div>
        <div class="ed-eyebrow-script">Tahap Keempat</div>
        <h1 class="ed-display-title">Perhitungan Simple Additive Weighting</h1>
        <p class="ed-subtitle mb-0">
            Penelusuran matriks keputusan ($X$), matriks ternormalisasi ($R_{ij}$), dan perkalian terbobot ($V_i = \sum w_j r_{ij}$) dengan presisi standar 4 angka di belakang koma.
        </p>
    </div>

    <form action="{{ route('spk.perhitungan.finalisasi') }}" method="POST" class="m-0">
        @csrf
        <button type="submit" class="btn-olive">
            Finalisasi &amp; Lihat Hasil Akhir <i class="bx bx-right-arrow-alt fs-5"></i>
        </button>
    </form>
</div>

<div class="ed-card">
    <div class="ed-card-header">
        <h2 class="ed-card-title">Parameter Pembagi &amp; Bobot Kriteria</h2>
        <span class="small text-muted">Benefit: $r_{ij} = x_{ij} / \max(x_j)$ &nbsp;|&nbsp; Cost: $r_{ij} = \min(x_j) / x_{ij}$</span>
    </div>
    <div class="ed-card-body">
        <div class="row g-3">
            @foreach($kriterias as $k)
                <div class="col-6 col-md-4 col-xl">
                    <div class="p-3 border h-100" style="background-color: var(--ed-alabaster); border-color: var(--ed-border) !important;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold">{{ $k->kode }}</span>
                            <span class="ed-pill {{ $k->atribut === 'benefit' ? 'ed-pill-sage' : 'ed-pill-amber' }}">{{ $k->atribut }}</span>
                        </div>
                        <div class="small text-muted text-truncate mb-2">{{ $k->nama }}</div>
                        <div class="d-flex justify-content-between small num-tabular pt-2 border-top">
                            <span>{{ $k->atribut === 'cost' ? 'Min' : 'Max' }}: <strong>{{ number_format($pembagi[$k->id] ?? 0, 4) }}</strong></span>
                            <span>Bobot: <strong>{{ number_format($k->bobot, 4) }}</strong></span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="ed-card">
    <div class="ed-card-header">
        <h2 class="ed-card-title">Matriks Ternormalisasi ($R$) &amp; Nilai Preferensi ($V_i$)</h2>
        <span class="ed-pill ed-pill-stone num-tabular">{{ $hasil->count() }} Alternatif Dihitung</span>
    </div>
    <div class="table-responsive" style="max-height: 580px;">
        <table class="table-editorial">
            <thead class="sticky-top">
                <tr>
                    <th width="8%">Kode</th>
                    <th>Nama Alternatif</th>
                    @foreach($kriterias as $k)
                        <th class="text-end">$R_{ {{ $k->kode }} }$</th>
                    @endforeach
                    <th class="text-end">Skor Akhir ($V_i$)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hasil as $row)
                    <tr>
                        <td class="fw-semibold">{{ $row['kode'] }}</td>
                        <td>{{ $row['nama'] }}</td>
                        @foreach($kriterias as $k)
                            <td class="text-end num-tabular">{{ number_format($row['norm'][$k->id] ?? 0, 4) }}</td>
                        @endforeach
                        <td class="text-end num-tabular fw-bold" style="color: var(--ed-olive);">
                            {{ number_format($row['skor'], 4) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection