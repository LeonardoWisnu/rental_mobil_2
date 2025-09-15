<?php

namespace App\Models;

use App\Models\Mobil;
use App\Models\Pegawai;
use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    // public $incrementing = false;
    // protected $keyType = 'string'; 

    protected $fillable = [
        'id',
        'id_mobil',
        'id_pelanggan',
        'id_pegawai',
        'tanggal_keluar',
        'tanggal_masuk',
        'total',
        'foto'
    ]; 
 

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }
    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'id_mobil');
    }
 

}
