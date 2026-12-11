<?php

namespace App\Services;

use App\Models\AhpComparison;
use App\Models\Alternatif;
use App\Models\Kriteria;

class SpkAhpSawService
{
    private const RI_TABLE = [
        1  => 0.00, 2  => 0.00, 3  => 0.58, 4  => 0.90, 5  => 1.12,
        6  => 1.24, 7  => 1.32, 8  => 1.41, 9  => 1.45, 10 => 1.49,
        11 => 1.51, 12 => 1.48, 13 => 1.56, 14 => 1.57, 15 => 1.59,
    ];

    public function hitungAhp(bool $simpanBobot = false): array
    {
        $kriterias = Kriteria::orderBy('id')->get();
        $n = $kriterias->count();

        if ($n === 0) {
            return [
                'kriterias' => $kriterias, 'matriks' => [], 'matrix' => [],
                'jumlah_kolom' => [], 'colSums' => [], 'normalisasi' => [],
                'normMatrix' => [], 'bobot' => [], 'weights' => [], 'aw' => [],
                'lambda_max' => 0.0, 'lambdaMax' => 0.0, 'ci' => 0.0,
                'ri' => 0.0, 'cr' => 0.0, 'konsisten' => false,
            ];
        }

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
        $weights = [];
        $exactWeights = [];
        foreach ($kriterias as $k1) {
            $rowSum = 0.0;
            foreach ($kriterias as $k2) {
                $normVal = $colSums[$k2->id] > 0 ? ($matrix[$k1->id][$k2->id] / $colSums[$k2->id]) : 0.0;
                $normMatrix[$k1->id][$k2->id] = $normVal;
                $rowSum += $normVal;
            }
            $bobot = $rowSum / $n;
            $exactWeights[$k1->id] = $bobot;
            $weights[$k1->id] = round($bobot, 4);

            if ($simpanBobot) {
                $k1->update(['bobot' => round($bobot, 6)]);
            }
        }

        $aw = [];
        $lambdaSum = 0.0;
        foreach ($kriterias as $k1) {
            $ws = 0.0;
            foreach ($kriterias as $k2) {
                $ws += $matrix[$k1->id][$k2->id] * $exactWeights[$k2->id];
            }
            $aw[$k1->id] = round($ws, 4);
            $lambdaSum += $exactWeights[$k1->id] > 0 ? ($ws / $exactWeights[$k1->id]) : 0.0;
        }

        $lambdaMax = $lambdaSum / $n;
        $ci = $n > 1 ? ($lambdaMax - $n) / ($n - 1) : 0.0;
        $ri = self::RI_TABLE[$n] ?? ($n > 2 ? (1.98 * ($n - 2) / $n) : 0.0);
        $cr = $ri > 0 ? ($ci / $ri) : 0.0;

        return [
            'kriterias'    => $kriterias,
            'matriks'      => $matrix,
            'matrix'       => $matrix,
            'jumlah_kolom' => $colSums,
            'colSums'      => $colSums,
            'normalisasi'  => $normMatrix,
            'normMatrix'   => $normMatrix,
            'bobot'        => $weights,
            'weights'      => $weights,
            'aw'           => $aw,
            'lambda_max'   => round($lambdaMax, 4),
            'lambdaMax'    => round($lambdaMax, 4),
            'ci'           => round($ci, 4),
            'ri'           => round($ri, 4),
            'cr'           => round($cr, 4),
            'konsisten'    => $cr <= 0.10,
        ];
    }

    public function hitungSaw(): array
    {
        $kriterias = Kriteria::orderBy('id')->get();
        $alternatifs = Alternatif::with('penilaians')->orderBy('id')->get();

        $maxKriteria = [];
        $minKriteria = [];
        $pembagi = [];
        $bobotAktif = [];

        foreach ($kriterias as $k) {
            $bobotAktif[$k->id] = round((float) $k->bobot, 4);
            $vals = $alternatifs->map(function ($alt) use ($k) {
                return (float) ($alt->penilaians->firstWhere('kriteria_id', $k->id)->nilai ?? 0);
            });

            $positiveVals = $vals->filter(fn($v) => $v > 0);
            $maxVal = (float) $vals->max();
            $minVal = $positiveVals->isNotEmpty() ? (float) $positiveVals->min() : 0.0;

            $maxKriteria[$k->id] = $maxVal;
            $minKriteria[$k->id] = $minVal;
            $pembagi[$k->id] = $k->atribut === 'cost' ? $minVal : $maxVal;
        }

        $matriksX = [];
        $matriksR = [];
        $matriksTerbobot = [];

        $hasil = $alternatifs->map(function ($alt) use ($kriterias, $pembagi, &$matriksX, &$matriksR, &$matriksTerbobot) {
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

                $w = (float) $k->bobot;
                $y = $r * $w;

                $raw[$k->id] = $x;
                $norm[$k->id] = $r;
                $terbobot[$k->id] = $y;
                $skorTotal += $y;
            }

            $matriksX[$alt->id] = $raw;
            $matriksR[$alt->id] = $norm;
            $matriksTerbobot[$alt->id] = $terbobot;
            $skorFinal = round($skorTotal, 4);

            return [
                'id'         => $alt->id,
                'kode'       => $alt->kode,
                'nama'       => $alt->nama,
                'kelas'      => $alt->kelas,
                'alternatif' => $alt,
                'raw'        => $raw,
                'norm'       => $norm,
                'terbobot'   => $terbobot,
                'skor'       => $skorFinal,
                'nilai_v'    => $skorFinal,
            ];
        })->sortByDesc('skor')->values()->map(function ($item, $idx) {
            $item['rank'] = $idx + 1;
            $item['peringkat'] = $idx + 1;
            return $item;
        });

        return [
            'kriterias'        => $kriterias,
            'alternatifs'      => $alternatifs,
            'bobot_aktif'      => $bobotAktif,
            'max_kriteria'     => $maxKriteria,
            'min_kriteria'     => $minKriteria,
            'pembagi'          => $pembagi,
            'matriks_x'        => $matriksX,
            'matriks_r'        => $matriksR,
            'matriks_terbobot' => $matriksTerbobot,
            'hasil'            => $hasil,
            'peringkat'        => $hasil,
        ];
    }
}
