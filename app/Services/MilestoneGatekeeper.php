<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\Kriteria;
use Illuminate\Support\Facades\DB;

class MilestoneGatekeeper
{
    public function getState(): object
    {
        $state = DB::table('spk_states')->first();

        if (!$state) {
            DB::table('spk_states')->insert([
                'm1_kriteria_valid'         => Kriteria::count() >= 1,
                'm2_ahp_konsisten'          => false,
                'm3_alternatif_tervalidasi' => false,
                'm4_saw_terhitung'          => false,
                'created_at'                => now(),
                'updated_at'                => now(),
            ]);
            $state = DB::table('spk_states')->first();
        }

        $m1Valid = Kriteria::count() >= 1;
        if ((bool) $state->m1_kriteria_valid !== $m1Valid) {
            DB::table('spk_states')->where('id', $state->id)->update([
                'm1_kriteria_valid' => $m1Valid,
                'updated_at'        => now(),
            ]);
            $state->m1_kriteria_valid = $m1Valid;
        }

        return $state;
    }

    public function getMilestones(): array
    {
        $state = $this->getState();

        $m1Done = (bool) $state->m1_kriteria_valid;
        $m2Done = $m1Done && (bool) $state->m2_ahp_konsisten;
        $m3Done = $m2Done && (bool) $state->m3_alternatif_tervalidasi;
        $m4Done = $m3Done && (bool) $state->m4_saw_terhitung;

        return [
            1 => [
                'step'      => 1,
                'title'     => 'Definisi Kriteria',
                'route'     => 'spk.kriteria',
                'unlocked'  => true,
                'completed' => $m1Done,
            ],
            2 => [
                'step'      => 2,
                'title'     => 'Pembobotan AHP',
                'route'     => 'spk.ahp',
                'unlocked'  => $m1Done,
                'completed' => $m2Done,
            ],
            3 => [
                'step'      => 3,
                'title'     => 'Data Alternatif',
                'route'     => 'spk.alternatif',
                'unlocked'  => $m2Done,
                'completed' => $m3Done,
            ],
            4 => [
                'step'      => 4,
                'title'     => 'Perhitungan SAW',
                'route'     => 'spk.perhitungan',
                'unlocked'  => $m3Done,
                'completed' => $m4Done,
            ],
            5 => [
                'step'      => 5,
                'title'     => 'Hasil & Evaluasi',
                'route'     => 'spk.hasil',
                'unlocked'  => $m4Done,
                'completed' => $m4Done,
            ],
        ];
    }

    public function updateAhpStatus(float $cr): void
    {
        $state = $this->getState();
        $konsisten = $cr <= 0.10;

        DB::table('spk_states')->where('id', $state->id)->update([
            'm2_ahp_konsisten' => $konsisten,
            'last_cr'          => round($cr, 4),
            'm4_saw_terhitung' => false,
            'updated_at'       => now(),
        ]);
    }

    public function markAlternatifDirty(): void
    {
        $state = $this->getState();

        DB::table('spk_states')->where('id', $state->id)->update([
            'm3_alternatif_tervalidasi' => false,
            'm4_saw_terhitung'          => false,
            'updated_at'                => now(),
        ]);
    }

    public function getAlternatifReminder(): ?array
    {
        $totalAlt = Alternatif::count();
        if ($totalAlt === 0) {
            return null;
        }

        $kriterias = Kriteria::orderBy('id')->get();
        $alternatifs = Alternatif::with('penilaians')->get();

        $selKosong = 0;
        $altTerdampak = [];

        foreach ($alternatifs as $alt) {
            $pMap = $alt->penilaians->keyBy('kriteria_id');
            $adaKosong = false;

            foreach ($kriterias as $k) {
                $nilai = $pMap[$k->id]->nilai ?? null;
                if ($nilai === null || (float) $nilai == 0.0) {
                    $selKosong++;
                    $adaKosong = true;
                }
            }

            if ($adaKosong) {
                $altTerdampak[] = $alt->kode;
            }
        }

        if ($selKosong === 0) {
            return null;
        }

        return [
            'sel_kosong'  => $selKosong,
            'total_alt'   => count($altTerdampak),
            'daftar_kode' => array_slice($altTerdampak, 0, 8),
            'sisa_alt'    => max(0, count($altTerdampak) - 8),
        ];
    }

    public function validateAlternatifData(): array
    {
        $state = $this->getState();
        $totalAlt = Alternatif::count();

        if ($totalAlt === 0) {
            return [
                'ok'      => false,
                'message' => 'Belum ada data alternatif. Silakan unggah file Excel terlebih dahulu.',
            ];
        }

        $reminder = $this->getAlternatifReminder();

        DB::table('spk_states')->where('id', $state->id)->update([
            'm3_alternatif_tervalidasi' => true,
            'updated_at'                => now(),
        ]);

        if ($reminder) {
            return [
                'ok'      => true,
                'message' => "Data {$totalAlt} alternatif siap diproses. Reminder: terdapat {$reminder['sel_kosong']} sel nilai kosong/0 pada {$reminder['total_alt']} alternatif (tetap dihitung sebagai 0 pada matriks SAW).",
            ];
        }

        return [
            'ok'      => true,
            'message' => "Seluruh data {$totalAlt} alternatif tervalidasi lengkap. Milestone 04 kini terbuka.",
        ];
    }

    public function completeSawCalculation(): void
    {
        $state = $this->getState();

        DB::table('spk_states')->where('id', $state->id)->update([
            'm4_saw_terhitung' => true,
            'm4_calculated_at' => now(),
            'updated_at'       => now(),
        ]);
    }
}
