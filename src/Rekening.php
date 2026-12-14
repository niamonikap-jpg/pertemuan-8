<?php

declare(strict_types=1);

namespace App;

use App\Exceptions\SaldoTidakCukupException;

// Nama: Nia Monika Putri | NIM: 24.24.029898

class Rekening
{
    public function __construct(
        private float $saldo,
    ) {
    }

    /**
     * @throws SaldoTidakCukupException
     */
    public function tarik(float $jumlah): void
    {
        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException(
                "Saldo tidak cukup untuk menarik {$jumlah}. Saldo saat ini: {$this->saldo}."
            );
        }

        $this->saldo -= $jumlah;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}
