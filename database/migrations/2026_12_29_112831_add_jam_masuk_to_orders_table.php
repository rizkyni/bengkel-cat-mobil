<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // tambah kolom jam antar mobil tanpa menghapus data lama
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('jam_masuk', 5)->nullable()->after('tgl_masuk');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('jam_masuk');
        });
    }
};