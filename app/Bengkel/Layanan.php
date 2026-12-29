<?php

namespace App\Bengkel;

class Layanan
{
    public function __construct(
        public int $id,
        public string $nama,
        public float $harga,
        public int $lamaHari
    ) {}
}
