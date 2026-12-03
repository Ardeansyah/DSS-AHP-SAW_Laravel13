@extends('layouts.skote')
@section('title', '03 — Data Alternatif')

@section('content')
<div class="ed-page-header">
    <div>
        <div class="ed-eyebrow-script">Tahap Ketiga</div>
        <h1 class="ed-display-title">Data Alternatif &amp; Matriks Penilaian</h1>
        <p class="ed-subtitle mb-0">
            Unggah dataset alternatif dalam format Excel (.xlsx / .csv). Jumlah baris alternatif tidak dibatasi; setiap unggahan baru akan menggantikan dataset lama secara bersih.
        </p>
    </div>

    <form action="{{ route('spk.alternatif.validasi') }}" method="POST" class="m-0">
        @csrf
        <button type="submit" class="btn-olive">
            Lanjut ke Perhitungan SAW <i class="bx bx-right-arrow-alt fs-5"></i>
        </button>
    </form>
</div>

@if($reminder)
    <div class="ed-notice reminder">
        <i class="bx bx-info-circle fs-5 mt-1"></i>
        <div>
            <strong>Reminder Kelengkapan Nilai:</strong> Ditemukan <strong>{{ $reminder['sel_kosong'] }} sel nilai kosong atau bernilai 0</strong> pada <strong>{{ $reminder['total_alt'] }} alternatif</strong>
            ({{ implode(', ', $reminder['daftar_kode']) }}{{ $reminder['sisa_alt'] > 0 ? ', dan ' . $reminder['sisa_alt'] . ' lainnya' : '' }}).
            Anda tetap dapat melanjutkan perhitungan tanpa batasan; sel kosong akan otomatis dihitung sebagai <strong>0.0000</strong>.
        </div>
    </div>
@endif

<div class="ed-card">
    <div class="ed-card-body d-flex flex-wrap justify-content-between align-items-center gap-4">
        <div class="d-flex align-items-center gap-3">
            <div class="ed-medallion">
                <i class="bx bx-group"></i>
            </div>
            <div>
                <div class="small text-uppercase text-muted fw-semibold" style="letter-spacing: 0.08em;">Total Alternatif Terdaftar</div>
                <div class="fs-4 fw-semibold num-tabular">{{ $alternatifs->count() }} <span class="fs-6 fw-normal text-muted">Alternatif</span></div>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3">
            <a href="{{ route('spk.alternatif.template') }}" class="btn-editorial-outline">
                <i class="bx bx-download"></i> Contoh Template (.xlsx)
            </a>

            <form action="{{ route('spk.alternatif.import') }}" method="POST" enctype="multipart/form-data" class="m-0">
                @csrf
                <div class="input-group" style="min-width: 340px;">
                    <input type="file" name="file_excel" class="form-control" accept=".xlsx,.xls,.csv" required>
                    <button type="submit" class="btn-olive">
                        <i class="bx bx-upload"></i> Import Excel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="ed-card">
    <div class="ed-card-header">
        <h2 class="ed-card-title">Matriks Data Penilaian ($X$)</h2>
        <span class="small text-muted">Menampilkan seluruh kriteria aktif ({{ $kriterias->pluck('kode')->join(', ') }})</span>
    </div>
    <div class="table-responsive" style="max-height: 560px;">
        <table class="table-editorial">
            <thead class="sticky-top">
                <tr>
                    <th width="9%">Kode</th>
                    <th>Nama Alternatif</th>
                    <th width="18%">Kelas / Kategori</th>
                    @foreach($kriterias as $k)
                        <th class="text-end">{{ $k->kode }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($alternatifs as $alt)
                    @php $pMap = $alt->penilaians->keyBy('kriteria_id'); @endphp
                    <tr>
                        <td class="fw-semibold">{{ $alt->kode }}</td>
                        <td>{{ $alt->nama }}</td>
                        <td><span class="ed-pill ed-pill-stone">{{ $alt->kelas }}</span></td>
                        @foreach($kriterias as $k)
                            @php
                                $hasVal = isset($pMap[$k->id]) && $pMap[$k->id]->nilai !== null;
                                $val = $hasVal ? (float) $pMap[$k->id]->nilai : 0.0;
                            @endphp
                            <td class="text-end num-tabular {{ !$hasVal || $val == 0 ? 'text-muted' : '' }}">
                                {{ number_format($val, 2) }}
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 3 + $kriterias->count() }}" class="text-center py-5 text-muted">
                            Belum ada data alternatif. Unduh contoh template Excel, isi data Anda, lalu unggah menggunakan tombol Import di atas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection