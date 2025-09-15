<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
 
                'id_user'=> 4,
                'nama' => 'Kaleb',
                'alamat' => 'Yogyakarta',
                'nik' => '340406001',
                'no_telepon' => '0862890011',
            ],
            [
                'id_user' => 5,
                 
                'nama' => 'Cinta',
                'alamat' => 'Surabaya',
                'nik' => '340406002',
                'no_telepon' => '0862890022',
            ],
            [
                'id_user' => 6,                
                'nama' => 'Wisnu',
                'alamat' => 'Jakarta',
                'nik' => '340406003',
                'no_telepon' => '0862890033',
            ],
            [
                'id_user' => 7,
                'nama' => 'Pelanggan 1',
                'alamat' => 'Jakarta',
                'nik' => '340406004',
                'no_telepon' => '0862890044',
            ],
            [
                'id_user' => 8,
                'nama' => 'Pelanggan 2',
                'alamat' => 'Bandung',
                'nik' => '340406005',
                'no_telepon' => '0862890055',
            ],
            [
                'id_user' => 9,
                'nama' => 'Pelanggan 3',
                'alamat' => 'Surabaya',
                'nik' => '340406006',
                'no_telepon' => '0862890066',
            ],
        ];

        DB::table('pelanggans')->insert($data);
    }
}
