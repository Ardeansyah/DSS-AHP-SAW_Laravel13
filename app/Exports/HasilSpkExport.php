<?php

namespace App\Exports;

use App\Exports\Sheets\AhpSheetExport;
use App\Exports\Sheets\HasilRankingSheetExport;
use App\Exports\Sheets\SawCalculationSheetExport;
use App\Models\AhpComparison;
use App\Models\Alternatif;
use App\Models\Kriteria;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class HasilSpkExport implements Export, WithMultipleSheets
{
    public function __construct(...$args)
    {
    }

    public function sheets(): array
    {
        $data = self::buildCompleteReportData();

        return [
            new AhpSheetExport($data),
            new SawCalculationSheetExport($data),
            new HasilRankingSheetExport($data),
        ];
    }

    public static function buildCompleteReportData(): array
    {
        $kriterias = Kriteria::orderBy('id')->get();
        $n = $kriterias->count();
        $comparisons = AhpComparison::all()->keyBy(fn($c) => $c->kriteria_1_id . '-' . $c->kriteria_2_id);

        $matrix = [];
        foreach ($kriterias as $i => $k1) {
            foreach ($kriterias as $j => $k2) {
                if ($i === $j) {
                    $matrix[$k1->id][$k2->id] = 1.0;
                } elseif (isset($comparisons[$k1->id . '-' . $k2->id])) {
                    $matrix[$k1->id][$k2->id] = (float) $comparisons[$k1->id . '-' . $k2->id]->nilai;
                } elseif (isset($comparisons[$k2->id . '-' . $k1->id]) && (float) $comparisons[$k2->id . '-' . $k1->id]->nilai > 0) {
                    $matrix[$k1->id][$k2->id] = 1.0 / (float) $comparisons[$k2->id . '-' . $k1->id]->nilai;
                } else {
                    $matrix[$k1->id][$k2->id] = 1.0;
                }
            }
        }

        $colSums = [];
        foreach ($kriterias as $k2) {
            $sum = 0.0;
            foreach ($kriterias as $k1) {
                $sum += $matrix[$k1->id][$k2->id];
            }
            $colSums[$k2->id] = $sum;
        }

        $normMatrix = [];
        $exactWeights = [];
        foreach ($kriterias as $k1) {
            $rowSum = 0.0;
            foreach ($kriterias as $k2) {
                $normVal = $colSums[$k2->id] > 0 ? ($matrix[$k1->id][$k2->id] / $colSums[$k2->id]) : 0.0;
                $normMatrix[$k1->id][$k2->id] = $normVal;
                $rowSum += $normVal;
            }
            $calcWeight = $n > 0 ? ($rowSum / $n) : 0.0;
            $exactWeights[$k1->id] = ($comparisons->isEmpty() && (float) $k1->bobot > 0)
                ? (float) $k1->bobot
                : $calcWeight;
        }

        $lambdaSum = 0.0;
        foreach ($kriterias as $k1) {
            $ws = 0.0;
            foreach ($kriterias as $k2) {
                $ws += $matrix[$k1->id][$k2->id] * $exactWeights[$k2->id];
            }
            $lambdaSum += $exactWeights[$k1->id] > 0 ? ($ws / $exactWeights[$k1->id]) : 0.0;
        }

        $riTable = [
            1 => 0.00, 2 => 0.00, 3 => 0.58, 4 => 0.90, 5 => 1.12,
            6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.45, 10 => 1.49,
        ];

        $lambdaMax = $n > 0 ? ($lambdaSum / $n) : 0.0;
        $ci = $n > 1 ? (($lambdaMax - $n) / ($n - 1)) : 0.0;
        $ri = $riTable[$n] ?? ($n > 2 ? (1.98 * ($n - 2) / $n) : 0.0);
        $cr = $ri > 0 ? ($ci / $ri) : 0.0;

        $alternatifs = Alternatif::with('penilaians')->orderBy('id')->get();
        $pembagi = [];
        $bobotAktif = [];

        foreach ($kriterias as $k) {
            $bobotAktif[$k->id] = (float) $k->bobot > 0 ? (float) $k->bobot : $exactWeights[$k->id];
            $vals = $alternatifs->map(fn($alt) => (float) ($alt->penilaians->firstWhere('kriteria_id', $k->id)->nilai ?? 0));
            $posVals = $vals->filter(fn($v) => $v > 0);
            $pembagi[$k->id] = $k->atribut === 'cost'
                ? ($posVals->isNotEmpty() ? (float) $posVals->min() : 0.0)
                : (float) $vals->max();
        }

        $peringkat = $alternatifs->map(function ($alt) use ($kriterias, $pembagi, $bobotAktif) {
            $pMap = $alt->penilaians->keyBy('kriteria_id');
            $raw = [];
            $norm = [];
            $terbobot = [];
            $skorTotal = 0.0;

            foreach ($kriterias as $k) {
                $x = (float) ($pMap[$k->id]->nilai ?? 0);
                $div = $pembagi[$k->id];

                if ($div <= 0) {
                    $r = 0.0;
                } elseif ($k->atribut === 'cost') {
                    $r = $x > 0 ? ($div / $x) : 0.0;
                } else {
                    $r = $x / $div;
                }

                $y = $r * $bobotAktif[$k->id];
                $raw[$k->id] = $x;
                $norm[$k->id] = $r;
                $terbobot[$k->id] = $y;
                $skorTotal += $y;
            }

            return [
                'kode'     => $alt->kode,
                'nama'     => $alt->nama,
                'kelas'    => $alt->kelas,
                'raw'      => $raw,
                'norm'     => $norm,
                'terbobot' => $terbobot,
                'skor'     => $skorTotal,
            ];
        })->sortByDesc('skor')->values()->map(function ($item, $idx) {
            $item['rank'] = $idx + 1;
            return $item;
        });

        return [
            'kriterias'  => $kriterias,
            'matrix'     => $matrix,
            'colSums'    => $colSums,
            'normMatrix' => $normMatrix,
            'weights'    => $bobotAktif,
            'lambdaMax'  => $lambdaMax,
            'ci'         => $ci,
            'ri'         => $ri,
            'cr'         => $cr,
            'pembagi'    => $pembagi,
            'peringkat'  => $peringkat,
        ];
    }
}
