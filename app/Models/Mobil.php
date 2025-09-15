<?php

namespace App\Models;

use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mobil extends Model
{
    use HasFactory;
    // $protected
    protected $primaryKey = 'id';
    // public $incrementing = false;
    // protected $keyType = 'string'; 

    protected $fillable = [
        'id',
        'no_polisi',
        'warna',
        'jenis',
        'harga_sewa',
        'status',
        'foto'
    ];

    public function transaksis()
    {
        return $this->hasOne(Transaksi::class);
    }

    
}
