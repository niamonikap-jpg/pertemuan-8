<?php

declare(strict_types=1);

namespace App;

use App\Exceptions\NilaiTidakValidException;

// Nama: Nia Monika Putri | NIM: 24.24.029898

class Siswa
{
    private int $nilai = 0;

    /**
     * @throws NilaiTidakValidException
     */
    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new NilaiTidakValidException("Nilai {$nilai} tidak valid. Harus di antara 0 sampai 100.");
        }

        $this->nilai = $nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}
