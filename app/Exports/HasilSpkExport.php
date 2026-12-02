<?php

namespace App\Exports;

use App\Services\SpkAhpSawService;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HasilSpkExport implements FromArray, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    public function title(): string
    {
        return 'Hasil_Perangkingan_SAW';
    }

    public function headings(): array
    {
        $service = app(SpkAhpSawService::class);
        $data = $service->hitungSaw();
        $rHeaders = $data['kriterias']->map(fn($k) => 'R_' . $k->kode)->toArray();

        return array_merge(['Peringkat', 'Kode', 'Nama Alternatif', 'Kelas / Kategori'], $rHeaders, ['Skor Akhir (V)']);
    }

    public function columnWidths(): array
    {
        $widths = [
            'A' => 12,
            'B' => 10,
            'C' => 36,
            'D' => 22,
        ];

        $totalCols = count($this->headings());
        for ($i = 5; $i < $totalCols; $i++) {
            $widths[Coordinate::stringFromColumnIndex($i)] = 14;
        }
        $widths[Coordinate::stringFromColumnIndex($totalCols)] = 18;

        return $widths;
    }

    public function array(): array
    {
        $service = app(SpkAhpSawService::class);
        $data = $service->hitungSaw();
        $kriterias = $data['kriterias'];

        $rows = [];
        foreach ($data['hasil'] as $item) {
            $rCols = [];
            foreach ($kriterias as $k) {
                $rCols[] = number_format((float) ($item['norm'][$k->id] ?? 0), 4, '.', '');
            }

            $rows[] = array_merge(
                [
                    $item['rank'],
                    $item['kode'],
                    $item['nama'],
                    $item['kelas'],
                ],
                $rCols,
                [number_format((float) $item['skor'], 4, '.', '')]
            );
        }

        return $rows;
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