@extends('layouts.skote')
@section('title', '01 — Definisi Kriteria')

@section('content')
<div class="ed-page-header">
    <div>
        <div class="ed-eyebrow-script">Tahap Pertama</div>
        <h1 class="ed-display-title">Definisi Kriteria Seleksi</h1>
        <p class="ed-subtitle mb-0">
            Susun kriteria penilaian beserta sifat atributnya (Benefit atau Cost). Jumlah kriteria bersifat fleksibel dan dapat disesuaikan dengan kebutuhan studi kasus.
        </p>
    </div>

    @if($kriterias->count() >= 1)
        <a href="{{ route('spk.ahp') }}" class="btn-olive">
            Lanjut ke Pembobotan AHP <i class="bx bx-right-arrow-alt fs-5"></i>
        </a>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="ed-card">
            <div class="ed-card-header">
                <h2 class="ed-card-title">Tambah Kriteria Baru</h2>
            </div>
            <div class="ed-card-body">
                <form action="{{ route('spk.kriteria.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Kode Kriteria</label>
                        <input type="text" name="kode" class="form-control" placeholder="Contoh: C1" required maxlength="15">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Kriteria</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Rapor Akademik" required maxlength="120">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Jenis Atribut</label>
                        <select name="atribut" class="form-select" required>
                            <option value="benefit">Benefit — Semakin tinggi semakin baik</option>
                            <option value="cost">Cost — Semakin rendah semakin baik</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-olive w-100 justify-content-center">
                        Simpan Kriteria <i class="bx bx-plus fs-5"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="ed-card">
            <div class="ed-card-header">
                <h2 class="ed-card-title">Daftar Kriteria Terdaftar</h2>
                <span class="ed-pill ed-pill-stone num-tabular">{{ $kriterias->count() }} Kriteria Aktif</span>
            </div>
            <div class="table-responsive">
                <table class="table-editorial">
                    <thead>
                        <tr>
                            <th width="14%">Kode</th>
                            <th>Nama Kriteria</th>
                            <th width="18%">Atribut</th>
                            <th width="18%" class="text-end">Bobot AHP</th>
                            <th width="12%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kriterias as $k)
                            <tr>
                                <td class="fw-semibold">{{ $k->kode }}</td>
                                <td>{{ $k->nama }}</td>
                                <td>
                                    @if($k->atribut === 'benefit')
                                        <span class="ed-pill ed-pill-sage">Benefit</span>
                                    @else
                                        <span class="ed-pill ed-pill-amber">Cost</span>
                                    @endif
                                </td>
                                <td class="text-end num-tabular">
                                    {{ $k->bobot > 0 ? number_format($k->bobot, 4) : '—' }}
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('spk.kriteria.destroy', $k) }}" method="POST"
                                          onsubmit="return confirm('Hapus kriteria {{ $k->kode }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm text-muted border-0 bg-transparent" title="Hapus">
                                            <i class="bx bx-trash fs-5"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    Belum ada kriteria yang ditambahkan. Silakan isi formulir di samping untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection