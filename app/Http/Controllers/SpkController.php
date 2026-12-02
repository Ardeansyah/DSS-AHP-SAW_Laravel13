<?php

namespace App\Http\Controllers;

use App\Exports\HasilSpkExport;
use App\Exports\TemplatePenilaianExport;
use App\Imports\SiswaPenilaianImport;
use App\Models\AhpComparison;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Services\MilestoneGatekeeper;
use App\Services\SpkAhpSawService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class SpkController extends Controller
{
    public function __construct(
        protected SpkAhpSawService $spkService,
        protected MilestoneGatekeeper $gatekeeper
    ) {}

    // MILESTONE 01: Kriteria (Bebas tanpa batas jumlah)
    public function kriteria()
    {
        $kriterias = Kriteria::orderBy('id')->get();
        $state = $this->gatekeeper->getState();

        return view('spk.kriteria', compact('kriterias', 'state'));
    }

    public function storeKriteria(Request $request)
    {
        $request->merge([
            'kode' => mb_strtoupper(trim((string) $request->input('kode')), 'UTF-8'),
        ]);

        $data = $request->validate([
            'kode'    => 'required|string|max:15|unique:kriterias,kode',
            'nama'    => 'required|string|max:120',
            'atribut' => 'required|in:benefit,cost',
        ]);

        Kriteria::create($data);
        $this->gatekeeper->getState();

        return back()->with('success', "Kriteria {$data['kode']} berhasil ditambahkan.");
    }

    public function destroyKriteria(Kriteria $kriteria)
    {
        $kode = $kriteria->kode;
        $kriteria->delete();
        $this->gatekeeper->getState();

        return back()->with('success', "Kriteria {$kode} berhasil dihapus.");
    }

    // MILESTONE 02: Pembobotan AHP & Uji Konsistensi
    public function ahp()
    {
        $kriterias = Kriteria::orderBy('id')->get();
        $hasilAhp = $this->spkService->hitungAhp(false);

        return view('spk.ahp', compact('kriterias', 'hasilAhp'));
    }

    public function hitungAhp(Request $request)
    {
        $matrix = $request->input('matrix', []);
        $kriterias = Kriteria::orderBy('id')->get();

        foreach ($kriterias as $i => $k1) {
            foreach ($kriterias as $j => $k2) {
                if ($i < $j && isset($matrix[$k1->id][$k2->id])) {
                    AhpComparison::updateOrCreate(
                        ['kriteria_1_id' => $k1->id, 'kriteria_2_id' => $k2->id],
                        ['nilai' => round((float) $matrix[$k1->id][$k2->id], 4)]
                    );
                }
            }
        }

        $hasilAhp = $this->spkService->hitungAhp(true);
        $this->gatekeeper->updateAhpStatus($hasilAhp['cr']);

        if ($hasilAhp['cr'] <= 0.10) {
            return redirect()->route('spk.alternatif')
                ->with('success', sprintf('Matriks AHP Konsisten (CR = %.4f ≤ 0.10). Tahap Data Alternatif kini terbuka.', $hasilAhp['cr']));
        }

        return back()->with('error', sprintf('Matriks AHP Belum Konsisten (CR = %.4f > 0.10). Sesuaikan nilai perbandingan agar CR ≤ 0.10.', $hasilAhp['cr']));
    }

    // MILESTONE 03: Data Alternatif & Matriks Penilaian (Bebas jumlah & reminder nilai kosong)
    public function alternatif()
    {
        $kriterias = Kriteria::orderBy('id')->get();
        $alternatifs = Alternatif::with('penilaians')->orderBy('id')->get();
        $state = $this->gatekeeper->getState();
        $reminder = $this->gatekeeper->getAlternatifReminder();

        return view('spk.alternatif', compact('kriterias', 'alternatifs', 'state', 'reminder'));
    }

    public function importExcel(Request $request)
    {
        $request->validate(['file_excel' => 'required|mimes:xlsx,xls,csv|max:5120']);

        Excel::import(new SiswaPenilaianImport, $request->file('file_excel'));
        $this->gatekeeper->markAlternatifDirty();

        $totalBaru = Alternatif::count();

        return back()->with('success', "Dataset berhasil diperbarui dengan {$totalBaru} alternatif dari file Excel.");
    }

    public function downloadTemplate()
    {
        return Excel::download(new TemplatePenilaianExport, 'Template_Input_Alternatif.xlsx');
    }

    public function validasiAlternatif()
    {
        $res = $this->gatekeeper->validateAlternatifData();

        if (!$res['ok']) {
            return back()->with('error', $res['message']);
        }

        return redirect()->route('spk.perhitungan')->with('success', $res['message']);
    }

    // MILESTONE 04: Proses Perhitungan & Normalisasi SAW
    public function perhitungan()
    {
        $hasilSaw = $this->spkService->hitungSaw();
        $state = $this->gatekeeper->getState();

        return view('spk.perhitungan', compact('hasilSaw', 'state'));
    }

    public function resetSistem()
    {
        DB::transaction(function () {
            Penilaian::query()->delete();
            Alternatif::query()->delete();
            AhpComparison::query()->delete();
            Kriteria::query()->delete();

            DB::table('spk_states')->update([
                'm1_kriteria_valid'         => false,
                'm2_ahp_konsisten'          => false,
                'm3_alternatif_tervalidasi' => false,
                'm4_saw_terhitung'          => false,
                'last_cr'                   => null,
                'm4_calculated_at'          => null,
                'updated_at'                => now(),
            ]);
        });

        return redirect()->route('spk.kriteria')
            ->with('success', 'Sistem berhasil diatur ulang ke kondisi awal.');
    }

    public function finalisasiSaw()
    {
        $this->gatekeeper->completeSawCalculation();

        return redirect()->route('spk.hasil')
            ->with('success', 'Perhitungan SAW selesai difinalisasi. Hasil perangkingan kini terbuka.');
    }

    // MILESTONE 05: Hasil Akhir, Evaluasi & Analisis Sensitivitas
    public function hasil()
    {
        $hasilSaw = $this->spkService->hitungSaw();
        $kriterias = Kriteria::orderBy('id')->get();
        $daftarKelas = Alternatif::select('kelas')->distinct()->orderBy('kelas')->pluck('kelas');

        return view('spk.hasil', compact('hasilSaw', 'kriterias', 'daftarKelas'));
    }

    public function exportExcel()
    {
        return Excel::download(new HasilSpkExport, 'Hasil_Perangkingan_SPK_AHP_SAW.xlsx');
    }
}