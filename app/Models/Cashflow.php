<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cashflow extends Model
{
    protected $table = 'cashflow';
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'buku_id', 'status', 'kategori',
        'total', 'dates_time', 'catatan', 'transfer_id',
    ];

    protected $casts = [
        'dates_time' => 'datetime',
        'total'      => 'float',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function buku() { return $this->belongsTo(Buku::class); }
}
