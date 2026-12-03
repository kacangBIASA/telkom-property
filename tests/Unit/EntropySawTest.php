<?php

namespace Tests\Unit;

use App\Services\EntropyService;
use App\Services\SawService;
use DomainException;
use PHPUnit\Framework\TestCase;

class EntropySawTest extends TestCase
{
    // 8 aset Jember (C1 luas idle, C2 lebar jalan); angka pembanding dari hitung manual terpisah.
    private array $x = [[1896.12, 8], [57.65, 10], [63, 10], [73.92, 6], [79, 16], [59.85, 10], [1753, 15], [4752.29, 20]];

    public function test_bobot_entropy_sama_dengan_hitung_manual(): void
    {
        $h = (new EntropyService)->hitung($this->x);
        $this->assertEqualsWithDelta(0.932087, $h['w'][0], 1e-4);
        $this->assertEqualsWithDelta(0.067913, $h['w'][1], 1e-4);
    }

    public function test_preferensi_dan_peringkat_saw(): void
    {
        $w = (new EntropyService)->hitung($this->x)['w'];
        $h = (new SawService)->hitung($this->x, $w, ['benefit', 'benefit']);
        $this->assertEqualsWithDelta(0.399059, $h['v'][0], 1e-4);
        $this->assertEqualsWithDelta(1.0, $h['v'][7], 1e-4);
        $this->assertSame([2, 7, 5, 8, 4, 6, 3, 1], $h['peringkat']);
    }

    public function test_peringkat_sama_dan_kriteria_cost(): void
    {
        $h = (new SawService)->hitung([[1], [1], [2]], [1.0], ['cost']);
        $this->assertSame([1, 1, 3], $h['peringkat']);
    }

    public function test_satu_kriteria_seragam_berbobot_nol(): void
    {
        $w = (new EntropyService)->hitung([[10, 1], [10, 2], [10, 3]])['w'];
        $this->assertEqualsWithDelta(0, $w[0], 1e-9);
        $this->assertEqualsWithDelta(1, $w[1], 1e-9);
    }

    public function test_semua_kriteria_seragam_ditolak(): void
    {
        $this->expectException(DomainException::class);
        (new EntropyService)->hitung([[5, 5], [5, 5]]);
    }
}
