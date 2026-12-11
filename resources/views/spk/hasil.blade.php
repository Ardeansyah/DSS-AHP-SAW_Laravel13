@extends('layouts.skote')
@section('title', '05 — Hasil Perangkingan & Analisis Sensitivitas')

@section('content')
@php
    $rawCollection = collect($hasilSaw['hasil'] ?? $hasilSaw['peringkat'] ?? []);
    $matriksR      = $hasilSaw['matriks_r'] ?? [];
    $fmtCalc       = fn($val) => number_format((float) $val, 4, ',', '.');

    $hasil = $rawCollection->values()->map(function ($item, $idx) use ($matriksR) {
        $altObj = is_array($item['alternatif'] ?? null) ? (object) $item['alternatif'] : ($item['alternatif'] ?? null);
        $altId  = $item['id'] ?? $altObj?->id ?? null;
        return [
            'id'    => $altId,
            'rank'  => $item['rank'] ?? $item['peringkat'] ?? ($idx + 1),
            'kode'  => $item['kode'] ?? $altObj?->kode ?? '-',
            'nama'  => $item['nama'] ?? $altObj?->nama ?? '-',
            'kelas' => $item['kelas'] ?? $altObj?->kelas ?? '-',
            'norm'  => $item['norm'] ?? ($altId ? ($matriksR[$altId] ?? []) : []),
            'skor'  => round((float) ($item['skor'] ?? $item['nilai_v'] ?? 0), 4),
        ];
    });

    $topThree     = $hasil->take(3);
    $tertinggi    = $hasil->first();
    $terendah     = $hasil->last();
    $dominantKrit = $kriterias->sortByDesc('bobot')->first();
@endphp

<div class="ed-page-header">
    <div>
        <div class="ed-eyebrow-script">Tahap Kelima</div>
        <h1 class="ed-display-title">Hasil Perangkingan &amp; Analisis Sensitivitas</h1>
        <p class="ed-subtitle mb-0">
            Rekomendasi peringkat akhir berdasarkan integrasi pembobotan AHP dan metode SAW, dilengkapi evaluasi keputusan serta simulator perubahan bobot.
        </p>
    </div>

    <a href="{{ route('spk.hasil.export') }}" class="btn-olive">
        <i class="bx bx-spreadsheet fs-5"></i> Unduh Laporan Excel (.xlsx)
    </a>
</div>

<div class="row g-4 mb-4">
    @foreach($topThree as $idx => $top)
        <div class="col-md-4">
            <div class="ed-card h-100 mb-0" style="{{ $idx === 0 ? 'border-color: var(--ed-olive); border-width: 1.5px;' : '' }}">
                <div class="ed-card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="ed-pill {{ $idx === 0 ? 'ed-pill-sage' : 'ed-pill-stone' }}">
                            Peringkat #{{ $top['rank'] }}
                        </span>
                        <span class="fs-4 fw-semibold num-tabular" style="color: var(--ed-olive);">
                            {{ $fmtCalc($top['skor']) }}
                        </span>
                    </div>
                    <div>
                        <div class="fw-semibold fs-6 mb-1">{{ $top['nama'] }}</div>
                        <div class="small text-muted">{{ $top['kode'] }} &bull; {{ $top['kelas'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

@if($tertinggi && $dominantKrit)
<div class="ed-card">
    <div class="ed-card-header">
        <h2 class="ed-card-title">Ringkasan Evaluasi Hasil Keputusan</h2>
        <span class="small text-muted">Presisi 4 Angka di Belakang Koma</span>
    </div>
    <div class="ed-card-body">
        <div class="row g-4 small">
            <div class="col-md-4">
                <div class="text-uppercase text-muted fw-semibold mb-1" style="letter-spacing: 0.06em;">Alternatif Peringkat Tertinggi</div>
                <p class="mb-0">
                    <strong>{{ $tertinggi['nama'] }}</strong> ({{ $tertinggi['kode'] }} — {{ $tertinggi['kelas'] }}) menempati peringkat pertama dengan nilai preferensi
                    <strong class="num-tabular">{{ $fmtCalc($tertinggi['skor']) }}</strong>.
                </p>
            </div>
            <div class="col-md-4">
                <div class="text-uppercase text-muted fw-semibold mb-1" style="letter-spacing: 0.06em;">Alternatif Peringkat Terendah</div>
                <p class="mb-0">
                    <strong>{{ $terendah['nama'] }}</strong> ({{ $terendah['kode'] }} — {{ $terendah['kelas'] }}) berada pada peringkat ke-{{ $terendah['rank'] }} dengan skor
                    <strong class="num-tabular">{{ $fmtCalc($terendah['skor']) }}</strong>.
                </p>
            </div>
            <div class="col-md-4">
                <div class="text-uppercase text-muted fw-semibold mb-1" style="letter-spacing: 0.06em;">Kontribusi Kriteria Dominan</div>
                <p class="mb-0">
                    Kriteria <strong>{{ $dominantKrit->kode }} ({{ $dominantKrit->nama }})</strong> memiliki bobot prioritas tertinggi sebesar
                    <strong class="num-tabular">{{ $fmtCalc($dominantKrit->bobot) }}</strong> ({{ number_format($dominantKrit->bobot * 100, 2, ',', '.') }}%).
                </p>
            </div>
        </div>
    </div>
</div>
@endif

<div class="ed-card">
    <div class="ed-card-header">
        <div>
            <h2 class="ed-card-title">Simulator Analisis Sensitivitas Bobot</h2>
            <small class="text-muted">Geser bobot kriteria di bawah ini untuk mengamati perubahan peringkat secara langsung ($\sum w_j = 1{,}0000$)</small>
        </div>
        <button type="button" id="btnResetSim" class="btn-editorial-outline">
            <i class="bx bx-reset"></i> Kembalikan Bobot AHP
        </button>
    </div>
    <div class="ed-card-body">
        <div class="row g-3">
            @foreach($kriterias as $k)
                <div class="col-md-4 col-xl">
                    <div class="p-3 border" style="background-color: var(--ed-alabaster); border-color: var(--ed-border) !important;">
                        <div class="d-flex justify-content-between small mb-1">
                            <strong>{{ $k->kode }}</strong>
                            <span class="num-tabular fw-semibold" id="sim-label-{{ $k->id }}">{{ $fmtCalc($k->bobot) }}</span>
                        </div>
                        <div class="small text-muted text-truncate mb-2">{{ $k->nama }}</div>
                        <input type="range"
                               class="form-range sim-slider"
                               data-id="{{ $k->id }}"
                               data-default="{{ number_format($k->bobot, 4, '.', '') }}"
                               min="0.01"
                               max="1.00"
                               step="0.01"
                               value="{{ number_format($k->bobot, 4, '.', '') }}">
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="ed-card">
    <div class="ed-card-header">
        <h2 class="ed-card-title">Tabel Perangkingan Lengkap</h2>
        <div class="d-flex flex-wrap gap-2">
            <select id="filterKelas" class="form-select form-select-sm" style="min-width: 190px;">
                <option value="">Semua Kelas / Kategori</option>
                @foreach($daftarKelas as $kls)
                    <option value="{{ $kls }}">{{ $kls }}</option>
                @endforeach
            </select>
            <input type="text" id="searchSiswa" class="form-control form-control-sm" placeholder="Cari kode atau nama..." style="min-width: 220px;">
        </div>
    </div>
    <div class="table-responsive" style="max-height: 620px;">
        <table class="table-editorial" id="tableRanking">
            <thead class="sticky-top">
                <tr>
                    <th width="10%" class="text-center">Rank Asli</th>
                    <th width="11%" class="text-center">Rank Simulasi</th>
                    <th width="9%">Kode</th>
                    <th>Nama Alternatif</th>
                    <th width="18%">Kelas / Kategori</th>
                    <th width="13%" class="text-end">Skor Asli</th>
                    <th width="14%" class="text-end">Skor Simulasi</th>
                </tr>
            </thead>
            <tbody id="rankingBody"></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const rawHasil = @json($hasil);
const kriterias = @json($kriterias->values());
const fmtId = (num) => Number(num).toFixed(4).replace('.', ',');

function renderRanking() {
    const sliders = Array.from(document.querySelectorAll('.sim-slider'));
    const rawMap = {};
    let totalRaw = 0;

    sliders.forEach(s => {
        const val = parseFloat(s.value) || 0;
        rawMap[s.dataset.id] = val;
        totalRaw += val;
    });

    const normWeights = {};
    kriterias.forEach(k => {
        const w = totalRaw > 0 ? Number((rawMap[k.id] / totalRaw).toFixed(4)) : 0;
        normWeights[k.id] = w;
        const lbl = document.getElementById(`sim-label-${k.id}`);
        if (lbl) lbl.textContent = fmtId(w);
    });

    const simulated = rawHasil.map(item => {
        let simSkor = 0;
        kriterias.forEach(k => {
            const rVal = Number(Number((item.norm && item.norm[k.id]) || 0).toFixed(4));
            simSkor += Number((rVal * normWeights[k.id]).toFixed(4));
        });
        return {
            ...item,
            simSkor: Number(simSkor.toFixed(4))
        };
    });

    simulated.sort((a, b) => b.simSkor - a.simSkor);
    simulated.forEach((item, idx) => item.simRank = idx + 1);

    const kelasFilter = document.getElementById('filterKelas').value.toLowerCase();
    const queryFilter = document.getElementById('searchSiswa').value.toLowerCase();
    const tbody = document.getElementById('rankingBody');
    tbody.innerHTML = '';

    simulated.forEach(item => {
        if (kelasFilter && item.kelas.toLowerCase() !== kelasFilter) return;
        if (queryFilter && !item.nama.toLowerCase().includes(queryFilter) && !item.kode.toLowerCase().includes(queryFilter)) return;

        const diff = item.rank - item.simRank;
        let diffBadge = '';
        if (diff > 0) diffBadge = `<span class="text-success small ms-1">▲${diff}</span>`;
        else if (diff < 0) diffBadge = `<span class="text-danger small ms-1">▼${Math.abs(diff)}</span>`;

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="text-center num-tabular fw-semibold">#${item.rank}</td>
            <td class="text-center num-tabular">#${item.simRank}${diffBadge}</td>
            <td class="fw-semibold">${item.kode}</td>
            <td>${item.nama}</td>
            <td><span class="ed-pill ed-pill-stone">${item.kelas}</span></td>
            <td class="text-end num-tabular">${fmtId(item.skor)}</td>
            <td class="text-end num-tabular fw-semibold" style="color: var(--ed-olive);">${fmtId(item.simSkor)}</td>
        `;
        tbody.appendChild(tr);
    });
}

document.querySelectorAll('.sim-slider').forEach(s => s.addEventListener('input', renderRanking));
document.getElementById('filterKelas').addEventListener('change', renderRanking);
document.getElementById('searchSiswa').addEventListener('input', renderRanking);
document.getElementById('btnResetSim').addEventListener('click', () => {
    document.querySelectorAll('.sim-slider').forEach(s => s.value = s.dataset.default);
    renderRanking();
});

renderRanking();
</script>
@endpush
