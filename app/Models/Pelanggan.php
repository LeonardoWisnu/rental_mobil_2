<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pelanggan extends Model
{
    use HasFactory;

    
    protected $primaryKey = 'id';

    protected $fillable = [
        
        'id_user',
        'nama',
        'alamat',
        'nik',
        'no_telepon',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
    public function transaksis()
    {
        return $this->hasOne(Transaksi::class);
    }
    
}
