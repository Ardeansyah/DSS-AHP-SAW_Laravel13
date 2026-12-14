<?php

namespace App\Services;

use App\Models\AhpComparison;
use App\Models\Alternatif;
use App\Models\Kriteria;

class SpkAhpSawService
{
    private const RI_TABLE = [
        1  => 0.00,
        2  => 0.00,
        3  => 0.58,
        4  => 0.90,
        5  => 1.12,
        6  => 1.24,
        7  => 1.32,
        8  => 1.41,
        9  => 1.45,
        10 => 1.49,
        11 => 1.51,
        12 => 1.48,
        13 => 1.56,
        14 => 1.57,
        15 => 1.59,
    ];

    /**
     * Kembalikan nilai pecahan Saaty eksak (1/2 s.d. 1/9) agar konsisten dengan Google Sheets/Excel
     */
    private function normalizeSaatyValue(float $val): float
    {
        if ($val <= 0) {
            return 1.0;
        }
        for ($d = 2; $d <= 9; $d++) {
            if (abs($val - (1.0 / $d)) < 0.0005) {
                return 1.0 / $d;
            }
            if (abs($val - (float) $d) < 0.0005) {
                return (float) $d;
            }
        }
        return $val;
    }

    public function hitungAhp(bool $simpanBobot = false): array
    {
        $kriterias = Kriteria::orderBy('id')->get();
        $n = $kriterias->count();

        if ($n === 0) {
            return [
                'kriterias'    => $kriterias,
                'matrix'       => [],
                'matriks'      => [],
                'normMatrix'   => [],
                'normalisasi'  => [],
                'colSums'      => [],
                'jumlah_kolom' => [],
                'weights'      => [],
                'bobot'        => [],
                'lambdaMax'    => 0.0,
                'lambda_max'   => 0.0,
                'ci'           => 0.0,
                'ri'           => 0.0,
                'cr'           => 0.0,
                'konsisten'    => false,
            ];
        }

        $comparisons = AhpComparison::all()->keyBy(fn($c) => $c->kriteria_1_id . '-' . $c->kriteria_2_id);

        // 1. Matriks perbandingan berpasangan (presisi penuh seperti Google Sheets)
        $matrix = [];
        foreach ($kriterias as $i => $k1) {
            foreach ($kriterias as $j => $k2) {
                if ($i === $j) {
                    $matrix[$k1->id][$k2->id] = 1.0;
                } elseif (isset($comparisons[$k1->id . '-' . $k2->id])) {
                    $matrix[$k1->id][$k2->id] = $this->normalizeSaatyValue((float) $comparisons[$k1->id . '-' . $k2->id]->nilai);
                } elseif (isset($comparisons[$k2->id . '-' . $k1->id]) && (float) $comparisons[$k2->id . '-' . $k1->id]->nilai > 0) {
                    $v = $this->normalizeSaatyValue((float) $comparisons[$k2->id . '-' . $k1->id]->nilai);
                    $matrix[$k1->id][$k2->id] = 1.0 / $v;
                } else {
                    $matrix[$k1->id][$k2->id] = 1.0;
                }
            }
        }

        // 2. Jumlah tiap kolom
        $colSums = [];
        foreach ($kriterias as $k2) {
            $sum = 0.0;
            foreach ($kriterias as $k1) {
                $sum += $matrix[$k1->id][$k2->id];
            }
            $colSums[$k2->id] = $sum;
        }

        // 3. Normalisasi eigen & vektor prioritas (bobot w)
        $normMatrix = [];
        $weights = [];
        foreach ($kriterias as $k1) {
            $rowSum = 0.0;
            foreach ($kriterias as $k2) {
                $normVal = $colSums[$k2->id] > 0 ? ($matrix[$k1->id][$k2->id] / $colSums[$k2->id]) : 0.0;
                $normMatrix[$k1->id][$k2->id] = $normVal;
                $rowSum += $normVal;
            }
            $bobotExact = $rowSum / $n;
            $weights[$k1->id] = $bobotExact;

            if ($simpanBobot) {
                $k1->update(['bobot' => round($bobotExact, 6)]);
            }
        }

        // 4. Uji Konsistensi (Lambda Max, CI, RI, CR)
        $lambdaSum = 0.0;
        foreach ($kriterias as $k1) {
            $ws = 0.0;
            foreach ($kriterias as $k2) {
                $ws += $matrix[$k1->id][$k2->id] * $weights[$k2->id];
            }
            $lambdaSum += $weights[$k1->id] > 0 ? ($ws / $weights[$k1->id]) : 0.0;
        }

        $lambdaMax = $lambdaSum / $n;
        $ci = $n > 1 ? (($lambdaMax - $n) / ($n - 1)) : 0.0;
        $ri = self::RI_TABLE[$n] ?? ($n > 2 ? (1.98 * ($n - 2) / $n) : 0.0);
        $cr = $ri > 0 ? ($ci / $ri) : 0.0;

        return [
            'kriterias'    => $kriterias,
            'matrix'       => $matrix,
            'matriks'      => $matrix,
            'normMatrix'   => $normMatrix,
            'normalisasi'  => $normMatrix,
            'colSums'      => $colSums,
            'jumlah_kolom' => $colSums,
            'weights'      => $weights,
            'bobot'        => $weights,
            'lambdaMax'    => round($lambdaMax, 4),
            'lambda_max'   => round($lambdaMax, 4),
            'ci'           => round($ci, 4),
            'ri'           => round($ri, 4),
            'cr'           => round($cr, 4),
            'konsisten'    => round($cr, 4) <= 0.10,
        ];
    }

    public function hitungSaw(array $customWeights = []): array
    {
        $kriterias = Kriteria::orderBy('id')->get();
        $alternatifs = Alternatif::with('penilaians')->orderBy('id')->get();

        // Pembagi Max (Benefit) atau Min (Cost)
        $pembagi = [];
        foreach ($kriterias as $k) {
            $vals = $alternatifs->map(function ($alt) use ($k) {
                return (float) ($alt->penilaians->firstWhere('kriteria_id', $k->id)->nilai ?? 0);
            });

            if ($k->atribut === 'cost') {
                $positiveVals = $vals->filter(fn($v) => $v > 0);
                $pembagi[$k->id] = $positiveVals->isNotEmpty() ? (float) $positiveVals->min() : 0.0;
            } else {
                $pembagi[$k->id] = (float) $vals->max();
            }
        }

        // Normalisasi R_ij & Nilai Preferensi V_i (presisi SUMPRODUCT seperti Google Sheets)
        $hasil = $alternatifs->map(function ($alt) use ($kriterias, $pembagi, $customWeights) {
            $pMap = $alt->penilaians->keyBy('kriteria_id');
            $raw = [];
            $norm = [];
            $skorExact = 0.0;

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

                $w = isset($customWeights[$k->id]) ? (float) $customWeights[$k->id] : (float) $k->bobot;
                $raw[$k->id] = $x;
                $norm[$k->id] = $r;
                $skorExact += ($r * $w);
            }

            return [
                'id'         => $alt->id,
                'kode'       => $alt->kode,
                'nama'       => $alt->nama,
                'kelas'      => $alt->kelas,
                'raw'        => $raw,
                'norm'       => $norm,
                'skor'       => round($skorExact, 4),
                'skor_exact' => $skorExact,
            ];
        })->sortByDesc('skor_exact')->values()->map(function ($item, $idx) {
            $item['rank'] = $idx + 1;
            return $item;
        });

        return [
            'kriterias' => $kriterias,
            'pembagi'   => $pembagi,
            'hasil'     => $hasil,
        ];
    }
}
