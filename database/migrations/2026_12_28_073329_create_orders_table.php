<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('layanan_id')->constrained('layanans')->cascadeOnDelete();
            $table->string('nama', 100);
            $table->string('no_hp', 20);
            $table->string('plat_nomor', 15);
            $table->string('warna', 30);
            $table->integer('jumlah')->default(1);
            $table->unsignedBigInteger('total_harga');
            $table->date('tgl_masuk');
            $table->date('tgl_selesai');
            $table->enum('status', ['proses', 'selesai', 'batal'])->default('proses');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
