<?php

namespace App\Services;

use App\Models\Aset;
use App\Models\Kriteria;
use App\Models\Perhitungan;
use DomainException;
use Illuminate\Support\Facades\DB;

class PerhitunganService
{
    public function __construct(private EntropyService $entropy, private SawService $saw) {}

    public function alternatif(?string $jenis, ?int $wilayahId)
    {
        return Aset::alternatif()
            ->when($jenis, fn ($q) => $q->where('jenis', $jenis))
            ->when($wilayahId, fn ($q) => $q->where('wilayah_id', $wilayahId))
            ->orderBy('kode_aset')->get();
    }

    /** Aset yang nilai C1/C2-nya belum terisi (>0). */
    public function belumLengkap($alternatif)
    {
        return $alternatif->filter(fn ($a) => $a->luas_idle <= 0 || (float) $a->lebar_jalan <= 0);
    }

    /** @return string|null pesan alasan perhitungan tidak dapat dijalankan */
    public function masalah($alternatif): ?string
    {
        if ($alternatif->count() < 2) {
            return 'Alternatif kurang dari 2; perhitungan tidak dapat dijalankan.';
        }
        if ($this->belumLengkap($alternatif)->isNotEmpty()) {
            return 'Ada aset yang belum memiliki nilai kriteria lengkap.';
        }

        return null;
    }

    public function jalankan(int $userId, string $judul, ?string $jenis, ?int $wilayahId): Perhitungan
    {
        $alt = $this->alternatif($jenis, $wilayahId)->values();
        if ($msg = $this->masalah($alt)) {
            throw new DomainException($msg);
        }
        $kriteria = Kriteria::orderBy('kode')->get()->values(); // C1, C2
        $x = $alt->map(fn ($a) => [$a->luas_idle, (float) $a->lebar_jalan])->all();

        $ent = $this->entropy->hitung($x); // DomainException bila semua seragam
        $saw = $this->saw->hitung($x, $ent['w'], $kriteria->pluck('tipe')->all());

        return DB::transaction(function () use ($userId, $judul, $jenis, $wilayahId, $alt, $kriteria, $x, $ent, $saw) {
            $p = Perhitungan::create([
                'user_id' => $userId, 'judul' => $judul, 'filter_jenis' => $jenis,
                'filter_wilayah_id' => $wilayahId, 'jumlah_alternatif' => $alt->count(),
            ]);
            foreach ($kriteria as $j => $k) {
                $p->bobot()->create([
                    'kriteria_id' => $k->id, 'tipe' => $k->tipe, 'entropy' => $ent['e'][$j],
                    'diversifikasi' => $ent['d'][$j], 'bobot' => $ent['w'][$j],
                ]);
            }
            foreach ($alt as $i => $a) {
                foreach ($kriteria as $j => $k) {
                    $p->detail()->create([
                        'aset_id' => $a->id, 'kriteria_id' => $k->id, 'nilai_awal' => $x[$i][$j],
                        'nilai_normal_entropy' => $ent['p'][$i][$j], 'nilai_normal_saw' => $saw['r'][$i][$j],
                    ]);
                }
                $p->hasil()->create([
                    'aset_id' => $a->id, 'nilai_preferensi' => $saw['v'][$i], 'peringkat' => $saw['peringkat'][$i],
                ]);
            }

            return $p;
        });
    }
}
