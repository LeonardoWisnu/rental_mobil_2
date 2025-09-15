<?php

namespace App\Models;

use App\Models\User;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pegawai extends Model
{
    use HasFactory;

    // protected $table = 'pegawais';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'id_user',
        'nama',
        'nik',
        'alamat',
        'no_telepon',
        'tanggal_bekerja',  
        'foto'
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'id_user'); // Sesuaikan dengan nama field foreign key di tabel Pegawai
    }
    public function transaksis()
    {
        return $this->hasOne(Transaksi::class);
    }
    // public function mobil()
    // {
    //     return $this->belongsTo(Mobil::class, 'id_mobil');
    // }
}
