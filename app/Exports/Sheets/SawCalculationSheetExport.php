<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SawCalculationSheetExport implements Export, FromArray, WithTitle, ShouldAutoSize, WithStrictNullComparison, WithStyles
{
    public function __construct(protected array $data) {}

    public function title(): string
    {
        return '2. Perhitungan SAW';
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

        $rows[] = ['DOKUMENTASI TAHAPAN PERHITUNGAN — SIMPLE ADDITIVE WEIGHTING (SAW)'];
        $rows[] = ['Total Alternatif', $this->data['peringkat']->count() . ' Siswa'];
        $rows[] = [];

        $rows[] = ['1. PARAMETER PEMBAGI & BOBOT AKTIF KRITERIA'];
        $rows[] = ['Kode', 'Nama Kriteria', 'Atribut', 'Nilai Pembagi (Max/Min)', 'Bobot Aktif (w)'];
        foreach ($kriterias as $k) {
            $rows[] = [
                $k->kode,
                $k->nama,
                strtoupper($k->atribut),
                round($this->data['pembagi'][$k->id] ?? 0, 4),
                round($this->data['weights'][$k->id] ?? 0, 4),
            ];
        }
        $rows[] = [];

        $rows[] = ['2. PENELUSURAN MATRIKS KEPUTUSAN (X), NORMALISASI (R), DAN NILAI TERBOBOT (Y = w * R)'];
        $header = ['Peringkat', 'Kode', 'Nama Siswa', 'Kelas'];
        foreach ($kriterias as $k) {
            $header[] = 'Nilai ' . $k->kode;
        }
        foreach ($kriterias as $k) {
            $header[] = 'Norm R_' . $k->kode;
        }
        foreach ($kriterias as $k) {
            $header[] = 'Terbobot Y_' . $k->kode;
        }
        $header[] = 'Skor Akhir (Vi)';
        $rows[] = $header;

        foreach ($this->data['peringkat'] as $item) {
            $line = [$item['rank'], $item['kode'], $item['nama'], $item['kelas']];
            foreach ($kriterias as $k) {
                $line[] = round($item['raw'][$k->id] ?? 0, 4);
            }
            foreach ($kriterias as $k) {
                $line[] = round($item['norm'][$k->id] ?? 0, 4);
            }
            foreach ($kriterias as $k) {
                $line[] = round($item['terbobot'][$k->id] ?? 0, 4);
            }
            $line[] = round($item['skor'] ?? 0, 4);
            $rows[] = $line;
        }

        return $rows;
    }
}
