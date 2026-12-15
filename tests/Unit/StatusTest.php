<?php

namespace Tests\Unit;

use App\Support\Status;
use PHPUnit\Framework\TestCase;

class StatusTest extends TestCase
{
    public function test_suhu_diberi_label_sesuai_sebabnya(): void
    {
        $this->assertSame('Normal', Status::temperature(28.0)['label']);
        $this->assertSame('Terlalu panas', Status::temperature(28.5)['label']);
        $this->assertSame('Terlalu dingin', Status::temperature(21.5)['label']);
        $this->assertSame('Normal', Status::temperature(22.0)['label']);
    }

    public function test_kelembapan_diberi_label_sesuai_sebabnya(): void
    {
        $this->assertSame('Normal', Status::humidity(55)['label']);
        $this->assertSame('Terlalu lembap', Status::humidity(71)['label']);
        $this->assertSame('Terlalu kering', Status::humidity(39)['label']);
    }

    public function test_label_umum_perlu_perhatian_tidak_dipakai_lagi(): void
    {
        foreach ([15.0, 21.0, 26.0, 28.5, 33.0] as $suhu) {
            $this->assertNotSame('Perlu perhatian', Status::temperature($suhu)['label']);
        }
        foreach ([10, 39, 55, 71, 95] as $lembap) {
            $this->assertNotSame('Perlu perhatian', Status::humidity($lembap)['label']);
        }
    }
}
