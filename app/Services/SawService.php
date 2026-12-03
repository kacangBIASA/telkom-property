<?php

namespace App\Services;

class SawService
{
    /**
     * @param float[][] $matriks [alternatif][kriteria]
     * @param float[]   $bobot
     * @param string[]  $tipe 'benefit'|'cost'
     */
    public function hitung(array $matriks, array $bobot, array $tipe): array
    {
        $r = $v = [];
        foreach ($tipe as $j => $t) {
            $kol = array_column($matriks, $j);
            $max = max($kol);
            $min = min($kol);
            foreach ($matriks as $i => $row) {
                $r[$i][$j] = $t === 'cost' ? $min / $row[$j] : $row[$j] / $max;
            }
        }
        foreach ($r as $i => $row) {
            $v[$i] = 0.0;
            foreach ($row as $j => $x) {
                $v[$i] += $bobot[$j] * $x;
            }
        }

        // Peringkat kompetisi (1,2,2,4); V sama pada 6 desimal = peringkat sama.
        $rank = [];
        foreach ($v as $i => $x) {
            $rank[$i] = 1 + count(array_filter($v, fn ($y) => round($y, 6) > round($x, 6)));
        }

        return ['r' => $r, 'v' => $v, 'peringkat' => $rank];
    }
}
