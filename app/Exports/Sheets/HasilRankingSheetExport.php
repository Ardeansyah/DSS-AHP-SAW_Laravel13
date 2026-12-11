<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HasilRankingSheetExport implements Export, FromArray, WithTitle, ShouldAutoSize, WithStrictNullComparison, WithStyles
{
    public function __construct(protected array $data) {}

    public function title(): string
    {
        return '3. Hasil Perangkingan';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
            4 => ['font' => ['bold' => true]],
        ];
    }

    public function array(): array
    {
        $kriterias = $this->data['kriterias'];
        $rows = [];

        $rows[] = ['HASIL PERANGKINGAN AKHIR SISWA ELIGIBLE SNBP — SPK HYBRID AHP & SAW'];
        $rows[] = ['Instansi', 'SMKN 8 Surabaya'];
        $rows[] = [];

        $header = ['Peringkat', 'Kode', 'Nama Siswa', 'Kelas'];
        foreach ($kriterias as $k) {
            $header[] = $k->kode . ' (' . $k->nama . ')';
        }
        $header[] = 'Skor Preferensi (Vi)';
        $rows[] = $header;

        foreach ($this->data['peringkat'] as $item) {
            $line = [$item['rank'], $item['kode'], $item['nama'], $item['kelas']];
            foreach ($kriterias as $k) {
                $line[] = round($item['raw'][$k->id] ?? 0, 4);
            }
            $line[] = round($item['skor'] ?? 0, 4);
            $rows[] = $line;
        }

        return $rows;
    }
}
