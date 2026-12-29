<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'layanan_id',
        'nama',
        'no_hp',
        'plat_nomor',
        'warna',
        'jumlah',
        'total_harga',
        'tgl_masuk',
        'jam_masuk',
        'tgl_selesai',
        'status', // proses, selesai, batal
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }
}
