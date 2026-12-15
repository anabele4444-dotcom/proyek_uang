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
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('buku_id')->constrained('buku')->cascadeOnDelete();
            $table->enum('status', ['income', 'outcome']);
            $table->string('kategori', 30);              // teks biasa, tanpa tabel relasi
            $table->decimal('total', 12, 2);
            $table->dateTime('dates_time');
            $table->string('catatan', 100)->nullable();
            $table->uuid('transfer_id')->nullable();     // terisi kalau bagian dari "Pindah"
            $table->index(['user_id', 'buku_id', 'dates_time']);
            $table->index('transfer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cashflow');
    }
};
