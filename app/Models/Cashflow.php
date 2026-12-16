<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cashflow extends Model
{
    protected $table = 'cashflow';
    public $timestamps = false;

    // Daftar kategori tetap. Mau tambah kategori? Cukup tambah di sini.
    const KATEGORI = [
        'outcome' => ['Makan', 'Transport', 'Tagihan', 'Belanja', 'Hiburan', 'Pulsa & Data', 'Lainnya'],
        'income'  => ['Uang Saku', 'Gaji', 'Beasiswa', 'Lainnya'],
    ];

    protected $fillable = ['user_id', 'status', 'kategori', 'total', 'dates_time', 'catatan'];

    protected $casts = [
        'dates_time' => 'datetime',
        'total'      => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}