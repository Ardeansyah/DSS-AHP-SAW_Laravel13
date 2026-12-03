@extends('layouts.skote')
@section('title', '02 — Pembobotan AHP')

@section('content')
@php
    $saatyOptions = [
        '9'      => '9 — Mutlak lebih penting',
        '8'      => '8 — Mendekati mutlak',
        '7'      => '7 — Sangat jelas lebih penting',
        '6'      => '6 — Di antara jelas & sangat jelas',
        '5'      => '5 — Jelas lebih penting',
        '4'      => '4 — Di antara sedikit & jelas',
        '3'      => '3 — Sedikit lebih penting',
        '2'      => '2 — Mendekati sedikit lebih penting',
        '1'      => '1 — Sama penting',
        '0.5'    => '1/2 — Kebalikan skala 2',
        '0.3333' => '1/3 — Kebalikan skala 3',
        '0.25'   => '1/4 — Kebalikan skala 4',
        '0.2'    => '1/5 — Kebalikan skala 5',
        '0.1667' => '1/6 — Kebalikan skala 6',
        '0.1429' => '1/7 — Kebalikan skala 7',
        '0.125'  => '1/8 — Kebalikan skala 8',
        '0.1111' => '1/9 — Kebalikan skala 9',
    ];
@endphp

<div class="ed-page-header">
    <div>
        <div class="ed-eyebrow-script">Tahap Kedua</div>
        <h1 class="ed-display-title">Pembobotan Analytical Hierarchy Process</h1>
        <p class="ed-subtitle mb-0">
            Bandingkan tingkat kepentingan antarkriteria pada segitiga atas matriks (skala Saaty 1–9). Syarat kelayakan bobot adalah Rasio Konsistensi ($CR \le 0.1000$).
        </p>
    </div>

    <div class="d-flex align-items-center gap-2">
        @if($hasilAhp['konsisten'] && count($hasilAhp['weights']) > 0)
            <span class="ed-pill ed-pill-sage num-tabular">
                CR = {{ number_format($hasilAhp['cr'], 4) }} (Konsisten)
            </span>
        @else
            <span class="ed-pill ed-pill-clay num-tabular">
                CR = {{ number_format($hasilAhp['cr'], 4) }} (Belum Konsisten)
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
                        <h2 class="ed-card-title">Matriks Perbandingan Berpasangan ($N = {{ $kriterias->count() }}$)</h2>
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
                                @foreach($kriterias as $col)
                                    <th class="text-center">{{ $col->kode }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kriterias as $i => $row)
                                <tr>
                                    <td class="fw-semibold" style="min-width: 180px;">
                                        {{ $row->kode }} <span class="fw-normal text-muted">— {{ $row->nama }}</span>
                                    </td>
                                    @foreach($kriterias as $j => $col)
                                        @php
                                            $currentVal = $hasilAhp['matrix'][$row->id][$col->id] ?? 1.0;
                                        @endphp
                                        <td class="text-center num-tabular">
                                            @if($i === $j)
                                                <span class="fw-semibold">1.0000</span>
                                            @elseif($i < $j)
                                                <select name="matrix[{{ $row->id }}][{{ $col->id }}]"
                                                        class="form-select form-select-sm ahp-select"
                                                        data-row="{{ $row->id }}"
                                                        data-col="{{ $col->id }}"
                                                        style="min-width: 125px;">
                                                    @foreach($saatyOptions as $numVal => $label)
                                                        <option value="{{ $numVal }}" {{ abs((float)$numVal - (float)$currentVal) < 0.005 ? 'selected' : '' }}>
                                                            {{ $label }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <span class="text-muted" id="inv-{{ $row->id }}-{{ $col->id }}">
                                                    {{ number_format($currentVal, 4) }}
                                                </span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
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
                        @foreach($kriterias as $k)
                            @php $w = $hasilAhp['weights'][$k->id] ?? 0; @endphp
                            <tr>
                                <td><strong>{{ $k->kode }}</strong> — {{ $k->nama }}</td>
                                <td class="text-end num-tabular fw-semibold">{{ number_format($w, 4) }}</td>
                                <td class="text-end num-tabular text-muted">{{ number_format($w * 100, 2) }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="p-3 border" style="background-color: var(--ed-stone); border-color: var(--ed-border) !important;">
                    <div class="d-flex justify-content-between mb-1 small">
                        <span class="text-muted">Eigen Value ($\lambda_{\max}$)</span>
                        <strong class="num-tabular">{{ number_format($hasilAhp['lambdaMax'], 4) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1 small">
                        <span class="text-muted">Consistency Index ($CI$)</span>
                        <strong class="num-tabular">{{ number_format($hasilAhp['ci'], 4) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1 small">
                        <span class="text-muted">Random Index ($RI$)</span>
                        <strong class="num-tabular">{{ number_format($hasilAhp['ri'], 4) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between pt-2 mt-2 border-top small">
                        <span class="fw-semibold">Consistency Ratio ($CR$)</span>
                        <strong class="num-tabular">{{ number_format($hasilAhp['cr'], 4) }}</strong>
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
            target.textContent = (1 / val).toFixed(4);
        }
    });
});
</script>
@endpush