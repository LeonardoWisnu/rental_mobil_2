<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pegawais')->insert([
            [
                'id_user' =>1,
                'nama' => 'Wenda',
                'nik' => '215314190',
                'alamat' => 'Jalan Contoh No. 123',
                'no_telepon' => '0862896300',
                'tanggal_bekerja' => '2022-01-15',
                
            ],
            [
                'id_user' => 2,
                'nama' => 'Damar',
                'nik' => '215314203',
                'alamat' => 'Jalan Contoh No. 203',
                'no_telepon' => '0862896200',
                'tanggal_bekerja' => '2022-01-15',
                
            ],
            [
                'id_user' => 3,
                'nama' => 'Wendy',
                'nik' => '215314192',
                'alamat' => 'Jalan Lain No. 456',
                'no_telepon' => '0862896100',
                'tanggal_bekerja' => '2022-02-20',
                
            ],
            // Tambahkan data lain sesuai kebutuhan
        ]);
    }
}
