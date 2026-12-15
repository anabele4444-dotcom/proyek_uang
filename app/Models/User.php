<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['username', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function buku()      { return $this->hasMany(Buku::class); }
    public function kategori()  { return $this->hasMany(Kategori::class); }
    public function cashflows() { return $this->hasMany(Cashflow::class); }

    // Dipanggil sekali saat user dibuat: buku dan kategori bawaan.
    public function buatDataAwal(): void
    {
        foreach (['Tabungan', 'Bank'] as $nama) {
            $this->buku()->create(['nama' => $nama]);
        }

        $default = [
            'income'  => ['Uang Saku', 'Gaji', 'Beasiswa', 'Lainnya'],
            'outcome' => ['Makan', 'Transport', 'Kos & tagihan', 'Belanja',
                          'Pulsa & data', 'Kuliah', 'Hiburan', 'Lainnya'],
        ];
        foreach ($default as $tipe => $daftar) {
            foreach ($daftar as $nama) {
                $this->kategori()->create(['tipe' => $tipe, 'nama' => $nama]);
            }
        }
    }
}
