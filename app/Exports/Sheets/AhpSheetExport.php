<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AhpSheetExport implements Export, FromArray, WithTitle, ShouldAutoSize, WithStrictNullComparison, WithStyles
{
    public function __construct(protected array $data) {}

    public function title(): string
    {
        return '1. Pembobotan AHP';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
            4 => ['font' => ['bold' => true]],
            5 => ['font' => ['bold' => true]],
        ];
    }

    public function array(): array
    {
        $kriterias = $this->data['kriterias'];
        $rows = [];

        $rows[] = ['DOKUMENTASI PEMBOBOTAN KRITERIA — METODE ANALYTICAL HIERARCHY PROCESS (AHP)'];
        $rows[] = ['Studi Kasus', 'Pemilihan Siswa Eligible Jalur SNBP — SMKN 8 Surabaya'];
        $rows[] = [];

        $rows[] = ['1. MATRIKS PERBANDINGAN BERPASANGAN'];
        $header = ['Kriteria'];
        foreach ($kriterias as $k) {
            $header[] = $k->kode . ' (' . $k->nama . ')';
        }
        $rows[] = $header;

        foreach ($kriterias as $k1) {
            $line = [$k1->kode . ' — ' . $k1->nama];
            foreach ($kriterias as $k2) {
                $line[] = round($this->data['matrix'][$k1->id][$k2->id] ?? 0, 4);
            }
            $rows[] = $line;
        }

        $sumLine = ['Jumlah Kolom'];
        foreach ($kriterias as $k) {
            $sumLine[] = round($this->data['colSums'][$k->id] ?? 0, 4);
        }
        $rows[] = $sumLine;
        $rows[] = [];

        $rows[] = ['2. MATRIKS NORMALISASI EIGEN & BOBOT PRIORITAS'];
        $normHeader = ['Kriteria'];
        foreach ($kriterias as $k) {
            $normHeader[] = $k->kode;
        }
        $normHeader[] = 'Bobot Prioritas (w)';
        $normHeader[] = 'Persentase (%)';
        $rows[] = $normHeader;

        foreach ($kriterias as $k1) {
            $w = $this->data['weights'][$k1->id] ?? 0;
            $line = [$k1->kode . ' — ' . $k1->nama];
            foreach ($kriterias as $k2) {
                $line[] = round($this->data['normMatrix'][$k1->id][$k2->id] ?? 0, 4);
            }
            $line[] = round($w, 4);
            $line[] = round($w * 100, 2);
            $rows[] = $line;
        }
        $rows[] = [];

        $cr = $this->data['cr'] ?? 0;
        $rows[] = ['3. PENGUJIAN RASIO KONSISTENSI (CONSISTENCY RATIO)'];
        $rows[] = ['Parameter', 'Nilai', 'Keterangan'];
        $rows[] = ['Jumlah Kriteria (n)', $kriterias->count(), 'Kriteria seleksi SNBP'];
        $rows[] = ['Eigen Value Maksimum (Lambda Max)', round($this->data['lambdaMax'] ?? 0, 4), 'Rata-rata vektor konsistensi'];
        $rows[] = ['Consistency Index (CI)', round($this->data['ci'] ?? 0, 4), '(Lambda Max - n) / (n - 1)'];
        $rows[] = ['Random Index (RI)', round($this->data['ri'] ?? 0, 4), 'Indeks acak Saaty untuk n = ' . $kriterias->count()];
        $rows[] = ['Consistency Ratio (CR)', round($cr, 4), 'CI / RI'];
        $rows[] = ['Status Konsistensi', $cr <= 0.10 ? 'KONSISTEN' : 'TIDAK KONSISTEN', 'Syarat kelayakan: CR <= 0,10'];

        return $rows;
    }
}
