@extends('layouts.skote')
@section('title', '04 — Perhitungan & Normalisasi SAW')

@section('content')
@php
    $kriterias   = $hasilSaw['kriterias'] ?? \App\Models\Kriteria::orderBy('id')->get();
    $maxKriteria = $hasilSaw['max_kriteria'] ?? [];
    $minKriteria = $hasilSaw['min_kriteria'] ?? [];
    $pembagi     = $hasilSaw['pembagi'] ?? [];
    $rawList     = collect($hasilSaw['hasil'] ?? $hasilSaw['peringkat'] ?? []);

    $hasil = $rawList->values()->map(function ($row, $idx) use ($hasilSaw) {
        $altObj = is_array($row['alternatif'] ?? null) ? (object) $row['alternatif'] : ($row['alternatif'] ?? null);
        $altId  = $row['id'] ?? $altObj?->id ?? null;
        return [
            'id'       => $altId,
            'kode'     => $row['kode'] ?? $altObj?->kode ?? '-',
            'nama'     => $row['nama'] ?? $altObj?->nama ?? '-',
            'kelas'    => $row['kelas'] ?? $altObj?->kelas ?? '-',
            'raw'      => $row['raw'] ?? ($altId ? ($hasilSaw['matriks_x'][$altId] ?? []) : []),
            'norm'     => $row['norm'] ?? ($altId ? ($hasilSaw['matriks_r'][$altId] ?? []) : []),
            'terbobot' => $row['terbobot'] ?? ($altId ? ($hasilSaw['matriks_terbobot'][$altId] ?? []) : []),
            'skor'     => $row['skor'] ?? $row['nilai_v'] ?? 0,
        ];
    });

    $fmtRaw = function ($val) {
        $num = round((float) $val, 4);
        if (fmod($num, 1.0) == 0.0) {
            return number_format($num, 0, ',', '.');
        }
        return rtrim(rtrim(number_format($num, 4, ',', '.'), '0'), ',');
    };

    $fmtCalc = fn($val) => number_format((float) $val, 4, ',', '.');
@endphp

<div class="ed-page-header">
    <div>
        <div class="ed-eyebrow-script">Tahap Keempat</div>
        <h1 class="ed-display-title">Perhitungan Simple Additive Weighting</h1>
        <p class="ed-subtitle mb-0">
            Penelusuran parameter pembagi, matriks ternormalisasi ($R_{ij}$), dan nilai preferensi akhir ($V_i = \sum w_j r_{ij}$) dengan presisi 4 angka di belakang koma.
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
        <h2 class="ed-card-title">1. Parameter Pembagi &amp; Bobot Aktif AHP</h2>
        <span class="small text-muted">Benefit: $r_{ij} = x_{ij} / \max(x_j)$ &nbsp;|&nbsp; Cost: $r_{ij} = \min(x_j) / x_{ij}$</span>
    </div>
    <div class="ed-card-body">
        <div class="row g-3">
            @foreach($kriterias as $k)
                @php
                    $divVal = $pembagi[$k->id] ?? ($k->atribut === 'cost' ? ($minKriteria[$k->id] ?? 0) : ($maxKriteria[$k->id] ?? 0));
                @endphp
                <div class="col-6 col-md-4 col-xl">
                    <div class="p-3 border h-100" style="background-color: var(--ed-alabaster); border-color: var(--ed-border) !important;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold">{{ $k->kode }}</span>
                            <span class="ed-pill {{ $k->atribut === 'benefit' ? 'ed-pill-sage' : 'ed-pill-amber' }}">{{ $k->atribut }}</span>
                        </div>
                        <div class="small text-muted text-truncate mb-2">{{ $k->nama }}</div>
                        <div class="d-flex justify-content-between small num-tabular pt-2 border-top">
                            <span>{{ $k->atribut === 'cost' ? 'Min' : 'Max' }}: <strong>{{ $fmtRaw($divVal) }}</strong></span>
                            <span>Bobot: <strong>{{ $fmtCalc($k->bobot) }}</strong></span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="ed-card">
    <div class="ed-card-header">
        <h2 class="ed-card-title">2. Matriks Ternormalisasi ($R_{ij}$) &amp; Nilai Preferensi ($V_i$)</h2>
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
                            <td class="text-end num-tabular">{{ $fmtCalc($row['norm'][$k->id] ?? 0) }}</td>
                        @endforeach
                        <td class="text-end num-tabular fw-bold" style="color: var(--ed-olive);">
                            {{ $fmtCalc($row['skor']) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
