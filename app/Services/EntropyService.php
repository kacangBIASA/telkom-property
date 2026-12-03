<?php

namespace App\Services;

use DomainException;

/** Murni hitungan, tanpa akses database (NF-05). */
class EntropyService
{
    /** @param float[][] $matriks [alternatif][kriteria] */
    public function hitung(array $matriks): array
    {
        $m = count($matriks);
        $n = count($matriks[0]);
        $p = $e = $d = [];

        for ($j = 0; $j < $n; $j++) {
            $sum = array_sum(array_column($matriks, $j));
            $s = 0.0;
            foreach ($matriks as $i => $row) {
                $p[$i][$j] = $row[$j] / $sum;
                if ($p[$i][$j] > 0) {
                    $s += $p[$i][$j] * log($p[$i][$j]);
                }
            }
            $e[$j] = -$s / log($m);
            $dj = 1 - $e[$j];
            $d[$j] = abs($dj) < 1e-12 ? 0.0 : $dj; // kriteria seragam: e=1, d=0
        }

        $total = array_sum($d);
        if ($total < 1e-12) {
            throw new DomainException('Semua kriteria seragam; bobot tidak dapat dihitung.');
        }

        return ['p' => $p, 'e' => $e, 'd' => $d, 'w' => array_map(fn ($x) => $x / $total, $d)];
    }
}
