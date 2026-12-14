<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

require_once __DIR__ . '/vendor/autoload.php';

use App\Exceptions\NilaiTidakValidException;
use App\Exceptions\SaldoTidakCukupException;
use App\Rekening;
use App\Siswa;

try {
    (new Siswa())->setNilai(150);
} catch (NilaiTidakValidException $e) {
    echo 'Tertangkap: ' . $e->getMessage() . "\n";
}

try {
    $rekening = new Rekening(100000.0);
    $rekening->tarik(40000.0);
    echo 'Sisa saldo: ' . $rekening->getSaldo() . "\n";

    $rekening->tarik(90000.0);
} catch (SaldoTidakCukupException $e) {
    echo 'Tertangkap: ' . $e->getMessage() . "\n";
}
