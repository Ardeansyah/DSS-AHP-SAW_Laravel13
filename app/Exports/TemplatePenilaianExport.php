<?php

namespace App\Exports;

use App\Models\Kriteria;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TemplatePenilaianExport implements FromArray, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    public function title(): string
    {
        return 'Template_Input_Alternatif';
    }

    public function headings(): array
    {
        $kriterias = Kriteria::orderBy('id')->get();
        $kodeCols = $kriterias->isNotEmpty()
            ? $kriterias->map(fn($k) => strtolower(trim($k->kode)))->toArray()
            : ['c1', 'c2', 'c3', 'c4', 'c5'];

        return array_merge(['kode', 'nama', 'kelas'], $kodeCols);
    }

    public function columnWidths(): array
    {
        $widths = [
            'A' => 10,
            'B' => 32,
            'C' => 20,
        ];

        $totalCols = count($this->headings());
        for ($i = 4; $i <= $totalCols; $i++) {
            $colLetter = Coordinate::stringFromColumnIndex($i);
            $widths[$colLetter] = 12;
        }

        return $widths;
    }

    public function array(): array
    {
        $kriterias = Kriteria::orderBy('id')->get();
        $count = $kriterias->isNotEmpty() ? $kriterias->count() : 5;

        $samples = [
            ['A1', 'CONTOH SISWA PERTAMA', 'XII RPL 1'],
            ['A2', 'CONTOH SISWA KEDUA',   'XII TKJ 2'],
            ['A3', 'CONTOH SISWA KETIGA',  'XII DKV 1'],
        ];

        $sampleValues = [
            [88.50, 90.00, 4, 2, 85.40, 80.00, 91.20],
            [86.20, 88.75, 0, 3, 82.10, 75.50, 84.00],
            [91.00, 92.30, 5, 0, 89.00, 88.00, 93.50],
        ];

        foreach ($samples as $idx => &$row) {
            for ($c = 0; $c < $count; $c++) {
                $row[] = $sampleValues[$idx][$c] ?? round(80 + ($c * 1.5) - $idx, 2);
            }
        }

        return $samples;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'F7F5F0']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1A1A19']],
            ],
        ];
    }
}