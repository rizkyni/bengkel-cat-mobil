<?php

namespace App\Bengkel;

class Order
{
    public function __construct(
        public int $id,
        public string $nama,
        public string $noHp,
        public string $platNomor,
        public string $warna,
        public string $layanan,
        public int $jumlah,
        public float $totalHarga,
        public string $tglMasuk,
        public string $tglSelesai,
        public string $status = 'proses'
    ) {}
}
