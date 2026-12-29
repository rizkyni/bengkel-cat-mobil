<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanans';

    protected $fillable = [
        'nama',
        'harga',
        'lama_hari',
        'deskripsi',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
