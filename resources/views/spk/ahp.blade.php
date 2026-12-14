@extends('layouts.skote')
@section('title', '02 — Pembobotan AHP')

@section('content')
@php
    $kList      = $kriterias->values();
    $n          = $kList->count();
    $rawMatrix  = $hasilAhp['matrix'] ?? $hasilAhp['matriks'] ?? [];
    $rawColSums = $hasilAhp['colSums'] ?? $hasilAhp['jumlah_kolom'] ?? [];
    $rawNorm    = $hasilAhp['normMatrix'] ?? $hasilAhp['normalisasi'] ?? [];
    $rawWeights = $hasilAhp['weights'] ?? $hasilAhp['bobot'] ?? [];

    // 1. Petakan matriks perbandingan (mendukung key ID, indeks 0..n-1, maupun kode kriteria)
    $matrix = [];
    foreach ($kList as $i => $r) {
        foreach ($kList as $j => $c) {
            $val = $rawMatrix[$r->id][$c->id]
                ?? $rawMatrix[$i][$j]
                ?? $rawMatrix[$r->kode][$c->kode]
                ?? ($i === $j ? 1.0 : null);
            $matrix[$r->id][$c->id] = $val !== null ? (float) $val : 1.0;
        }
    }

    // 2. Ambil atau hitung jumlah tiap kolom
    $colSums = [];
    foreach ($kList as $j => $c) {
        $sumVal = $rawColSums[$c->id] ?? $rawColSums[$j] ?? $rawColSums[$c->kode] ?? null;
        if ($sumVal === null || (float) $sumVal <= 0) {
            $sumVal = 0.0;
            foreach ($kList as $r) {
                $sumVal += $matrix[$r->id][$c->id];
            }
        }
        $colSums[$c->id] = (float) $sumVal;
    }

    // 3. Ambil atau hitung matriks normalisasi eigen & vektor prioritas (bobot w)
    $normMatrix = [];
    $weights    = [];
    foreach ($kList as $i => $r) {
        $rowSum = 0.0;
        foreach ($kList as $j => $c) {
            $nVal = $rawNorm[$r->id][$c->id]
                ?? $rawNorm[$i][$j]
                ?? $rawNorm[$r->kode][$c->kode]
                ?? null;

            if ($nVal === null || (float) $nVal <= 0.0) {
                $nVal = $colSums[$c->id] > 0 ? ($matrix[$r->id][$c->id] / $colSums[$c->id]) : 0.0;
            }
            $normMatrix[$r->id][$c->id] = (float) $nVal;
            $rowSum += (float) $nVal;
        }

        $wVal = $rawWeights[$r->id] ?? $rawWeights[$i] ?? $rawWeights[$r->kode] ?? null;
        if ($wVal === null || (float) $wVal <= 0.0) {
            $wVal = $n > 0 ? ($rowSum / $n) : (float) $r->bobot;
        }
        $weights[$r->id] = (float) $wVal;
    }

    $lambdaMax = (float) ($hasilAhp['lambdaMax'] ?? $hasilAhp['lambda_max'] ?? 0);
    $ci        = (float) ($hasilAhp['ci'] ?? 0);
    $ri        = (float) ($hasilAhp['ri'] ?? 0);
    $cr        = (float) ($hasilAhp['cr'] ?? 0);
    $konsisten = $hasilAhp['konsisten'] ?? ($cr <= 0.10 && $n > 0);
    $fmtCalc   = fn($val) => number_format((float) $val, 4, ',', '.');

    $saatyOptions = [
        ['val' => 9.0,     'label' => '9 — Mutlak lebih penting'],
        ['val' => 8.0,     'label' => '8 — Mendekati mutlak'],
        ['val' => 7.0,     'label' => '7 — Sangat jelas lebih penting'],
        ['val' => 6.0,     'label' => '6 — Di antara jelas & sangat jelas'],
        ['val' => 5.0,     'label' => '5 — Jelas lebih penting'],
        ['val' => 4.0,     'label' => '4 — Di antara sedikit & jelas'],
        ['val' => 3.0,     'label' => '3 — Sedikit lebih penting'],
        ['val' => 2.0,     'label' => '2 — Mendekati sedikit lebih penting'],
        ['val' => 1.0,     'label' => '1 — Sama penting'],
        ['val' => 1.0 / 2, 'label' => '1/2 — Kebalikan skala 2'],
        ['val' => 1.0 / 3, 'label' => '1/3 — Kebalikan skala 3'],
        ['val' => 1.0 / 4, 'label' => '1/4 — Kebalikan skala 4'],
        ['val' => 1.0 / 5, 'label' => '1/5 — Kebalikan skala 5'],
        ['val' => 1.0 / 6, 'label' => '1/6 — Kebalikan skala 6'],
        ['val' => 1.0 / 7, 'label' => '1/7 — Kebalikan skala 7'],
        ['val' => 1.0 / 8, 'label' => '1/8 — Kebalikan skala 8'],
        ['val' => 1.0 / 9, 'label' => '1/9 — Kebalikan skala 9'],
    ];
@endphp

<div class="ed-page-header">
    <div>
        <div class="ed-eyebrow-script">Tahap Kedua</div>
        <h1 class="ed-display-title">Pembobotan Analytical Hierarchy Process</h1>
        <p class="ed-subtitle mb-0">
            Bandingkan tingkat kepentingan antarkriteria pada segitiga atas matriks (skala Saaty 1–9). Syarat kelayakan bobot adalah Rasio Konsistensi ($CR \le 0{,}1000$).
        </p>
    </div>

    <div class="d-flex align-items-center gap-2">
        @if($konsisten && count($weights) > 0)
            <span class="ed-pill ed-pill-sage num-tabular">
                CR = {{ $fmtCalc($cr) }} (Konsisten)
            </span>
        @else
            <span class="ed-pill ed-pill-clay num-tabular">
                CR = {{ $fmtCalc($cr) }} (Belum Konsisten)
            </span>
        @endif
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <form action="{{ route('spk.ahp.hitung') }}" method="POST">
            @csrf
            <div class="ed-card">
                <div class="ed-card-header">
                    <div>
                        <h2 class="ed-card-title">1. Matriks Perbandingan Berpasangan ($N = {{ $n }}$)</h2>
                        <small class="text-muted">Sel segitiga bawah ($1/x$) diperbarui otomatis saat nilai segitiga atas diubah</small>
                    </div>
                    <button type="submit" class="btn-olive">
                        Hitung &amp; Validasi Konsistensi <i class="bx bx-right-arrow-alt fs-5"></i>
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table-editorial">
                        <thead>
                            <tr>
                                <th>Kriteria</th>
                                @foreach($kList as $col)
                                    <th class="text-center">{{ $col->kode }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kList as $i => $row)
                                <tr>
                                    <td class="fw-semibold" style="min-width: 180px;">
                                        {{ $row->kode }} <span class="fw-normal text-muted">— {{ $row->nama }}</span>
                                    </td>
                                    @foreach($kList as $j => $col)
                                        @php
                                            $currentVal = $matrix[$row->id][$col->id] ?? 1.0;
                                        @endphp
                                        <td class="text-center num-tabular">
                                            @if($i === $j)
                                                <span class="fw-semibold">1,0000</span>
                                            @elseif($i < $j)
                                                <select name="matrix[{{ $row->id }}][{{ $col->id }}]"
                                                        class="form-select form-select-sm ahp-select"
                                                        data-row="{{ $row->id }}"
                                                        data-col="{{ $col->id }}"
                                                        style="min-width: 125px;">
                                                    @foreach($saatyOptions as $opt)
                                                        <option value="{{ $opt['val'] }}" {{ abs((float)$opt['val'] - (float)$currentVal) < 0.005 ? 'selected' : '' }}>
                                                            {{ $opt['label'] }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <span class="text-muted" id="inv-{{ $row->id }}-{{ $col->id }}">
                                                    {{ $fmtCalc($currentVal) }}
                                                </span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                        @if(count($colSums) > 0)
                            <tfoot>
                                <tr style="background-color: var(--ed-stone);">
                                    <th class="small text-uppercase">Jumlah Kolom ($\sum$)</th>
                                    @foreach($kList as $col)
                                        <th class="text-center num-tabular">{{ $fmtCalc($colSums[$col->id] ?? 0) }}</th>
                                    @endforeach
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </form>

        @if($n > 0)
            <div class="ed-card">
                <div class="ed-card-header">
                    <h2 class="ed-card-title">2. Matriks Normalisasi Eigen &amp; Vektor Prioritas</h2>
                    <span class="small text-muted">Setiap sel dibagi jumlah kolomnya, lalu dirata-rata per baris</span>
                </div>
                <div class="table-responsive">
                    <table class="table-editorial">
                        <thead>
                            <tr>
                                <th>Kriteria</th>
                                @foreach($kList as $col)
                                    <th class="text-end">{{ $col->kode }}</th>
                                @endforeach
                                <th class="text-end">Bobot ($w$)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kList as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row->kode }}</td>
                                    @foreach($kList as $col)
                                        <td class="text-end num-tabular">{{ $fmtCalc($normMatrix[$row->id][$col->id] ?? 0) }}</td>
                                    @endforeach
                                    <td class="text-end num-tabular fw-bold" style="color: var(--ed-olive);">
                                        {{ $fmtCalc($weights[$row->id] ?? 0) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    <div class="col-xl-4">
        <div class="ed-card">
            <div class="ed-card-header">
                <h2 class="ed-card-title">Ringkasan Bobot Prioritas</h2>
            </div>
            <div class="ed-card-body">
                <table class="table-editorial mb-4">
                    <thead>
                        <tr>
                            <th>Kriteria</th>
                            <th class="text-end">Bobot ($w$)</th>
                            <th class="text-end">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kList as $k)
                            @php $w = $weights[$k->id] ?? (float) $k->bobot; @endphp
                            <tr>
                                <td><strong>{{ $k->kode }}</strong> — {{ $k->nama }}</td>
                                <td class="text-end num-tabular fw-semibold">{{ $fmtCalc($w) }}</td>
                                <td class="text-end num-tabular text-muted">{{ number_format($w * 100, 2, ',', '.') }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="p-3 border" style="background-color: var(--ed-stone); border-color: var(--ed-border) !important;">
                    <div class="d-flex justify-content-between mb-1 small">
                        <span class="text-muted">Eigen Value ($\lambda_{\max}$)</span>
                        <strong class="num-tabular">{{ $fmtCalc($lambdaMax) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1 small">
                        <span class="text-muted">Consistency Index ($CI$)</span>
                        <strong class="num-tabular">{{ $fmtCalc($ci) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1 small">
                        <span class="text-muted">Random Index ($RI$)</span>
                        <strong class="num-tabular">{{ $fmtCalc($ri) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between pt-2 mt-2 border-top small">
                        <span class="fw-semibold">Consistency Ratio ($CR$)</span>
                        <strong class="num-tabular">{{ $fmtCalc($cr) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.ahp-select').forEach(select => {
    select.addEventListener('change', function () {
        const val = parseFloat(this.value);
        const r = this.dataset.row;
        const c = this.dataset.col;
        const target = document.getElementById(`inv-${c}-${r}`);
        if (target && val > 0) {
            target.textContent = (1 / val).toFixed(4).replace('.', ',');
        }
    });
});
</script>
@endpush
