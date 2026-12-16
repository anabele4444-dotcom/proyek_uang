<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cashflow', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // user dihapus -> catatannya ikut terhapus
            $table->enum('status', ['income', 'outcome']);
            $table->string('kategori', 30);            // teks biasa, tanpa tabel kategori
            $table->decimal('total', 12, 2);
            $table->dateTime('dates_time');            // diisi otomatis saat mencatat
            $table->string('catatan', 100)->nullable();
            $table->index(['user_id', 'dates_time']);  // mempercepat filter per bulan
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cashflow');
    }
};