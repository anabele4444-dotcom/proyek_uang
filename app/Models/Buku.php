<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    public $timestamps = false;
    protected $fillable = ['user_id', 'nama'];

    public function cashflows() { return $this->hasMany(Cashflow::class); }
}
