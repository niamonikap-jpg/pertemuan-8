<?php

declare(strict_types=1);

namespace Tests;

use App\Exceptions\NilaiTidakValidException;
use App\Exceptions\SaldoTidakCukupException;
use App\Rekening;
use App\Siswa;
use PHPUnit\Framework\TestCase;

// Nama: Nia Monika Putri | NIM: 24.24.029898

class SiswaRekeningTest extends TestCase
{
    public function testSetNilaiValidBerhasil(): void
    {
        $siswa = new Siswa();
        $siswa->setNilai(88);

        $this->assertSame(88, $siswa->getNilai());
    }

    public function testTarikSaldoValidBerhasil(): void
    {
        $rekening = new Rekening(100000.0);
        $rekening->tarik(40000.0);

        $this->assertSame(60000.0, $rekening->getSaldo());
    }

    public function testBatasNilaiBawahDanAtasBerhasil(): void
    {
        $siswa = new Siswa();
        $siswa->setNilai(0);
        $this->assertSame(0, $siswa->getNilai());

        $siswa->setNilai(100);
        $this->assertSame(100, $siswa->getNilai());
    }

    public function testSetNilaiLebihDari100MelemparException(): void
    {
        $this->expectException(NilaiTidakValidException::class);

        $siswa = new Siswa();
        $siswa->setNilai(150);
    }

    public function testTarikMelebihiSaldoMelemparException(): void
    {
        $this->expectException(SaldoTidakCukupException::class);

        $rekening = new Rekening(50000.0);
        $rekening->tarik(75000.0);
    }
}
