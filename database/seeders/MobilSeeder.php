<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MobilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //ctrl alt I
        DB::table('mobils')->insert([
            [
                'no_polisi' => 'AB1000ZA',
                'warna' => 'Silver',
                'status' => 1,
                'jenis' => 'Avanza',
                'harga_sewa' => 200000,
                'foto' => 'foto-mobil/Mobil_1.png'

            ],

            [
                'no_polisi' => 'B2000FH',
                'warna' => 'Hitam',
                'status' => 1,
                'jenis' => 'Pajero',
                'harga_sewa' => 450000,
                'foto' => 'foto-mobil/Mobil_2.png'

            ],
            [
                'no_polisi' => 'AB3000ZB',
                'warna' => 'Hitam',
                'status' => 1,
                'jenis' => 'Innova',
                'harga_sewa' => 300000,
                'foto' => 'foto-mobil/Mobil_3.png'

            ],

            [
                'no_polisi' => 'B4000FG',
                'warna' => 'Hitam',
                'status' => 1,
                'jenis' => 'Ertiga',
                'harga_sewa' => 200000,
                'foto' => 'foto-mobil/Mobil_4.png'

            ],
            [
                'no_polisi' => 'AB5000ZC',
                'warna' => 'Hitam',
                'status' => 1,
                'jenis' => 'Alphard',
                'harga_sewa' => 500000,
                'foto' => 'foto-mobil/Mobil_5.png'

            ],

            [
                'no_polisi' => 'B6000FI',
                'warna' => 'Silver',
                'status' => 1,
                'jenis' => 'Hiace',
                'harga_sewa' => 450000,
                'foto' => 'foto-mobil/Mobil_6.png'

            ],
            [
                'no_polisi' => 'AB7000ZD',
                'warna' => 'Hitam',
                'status' => 1,
                'jenis' => 'Terios',
                'harga_sewa' => 250000,
                'foto' => 'foto-mobil/Mobil_7.png'

            ],

            [
                'no_polisi' => 'B8000FJ',
                'warna' => 'Putih',
                'status' => 1,
                'jenis' => 'Mini Cooper',
                'harga_sewa' => 450000,
                'foto' => 'foto-mobil/Mobil_8.png'

            ],
            [
                'no_polisi' => 'AB9000ZE',
                'warna' => 'Silver',
                'status' => 1,
                'jenis' => 'Hilux',
                'harga_sewa' => 400000,
                'foto' => 'foto-mobil/Mobil_9.png'

            ],

            [
                'no_polisi' => 'B1100FK',
                'warna' => 'Putih',
                'status' => 1,
                'jenis' => 'X-Trail',
                'harga_sewa' => 300000,
                'foto' => 'foto-mobil/Mobil_10.png'

            ],
            [
                'no_polisi' => 'AB120ZF',
                'warna' => 'Hijau',
                'status' => 1,
                'jenis' => 'HRV',
                'harga_sewa' => 300000,
                'foto' => 'foto-mobil/Mobil_11.png'

            ],

            [
                'no_polisi' => 'B1300FL',
                'warna' => 'Putih',
                'status' => 1,
                'jenis' => 'Agya',
                'harga_sewa' => 150000,
                'foto' => 'foto-mobil/Mobil_12.png'

            ],
            [
                'no_polisi' => 'AB1400ZG',
                'warna' => 'Orange',
                'status' => 1,
                'jenis' => 'Yaris',
                'harga_sewa' => 150000,
                'foto' => 'foto-mobil/Mobil_13.png'

            ],

            [
                'no_polisi' => 'B1500FM',
                'warna' => 'Kuning',
                'status' => 1,
                'jenis' => 'Brio',
                'harga_sewa' => 150000,
                'foto' => 'foto-mobil/Mobil_14.png'

            ],
            [
                'no_polisi' => 'AB1600ZH',
                'warna' => 'Putih',
                'status' => 1,
                'jenis' => 'Spin',
                'harga_sewa' => 350000,
                'foto' => 'foto-mobil/Mobil_15.png'

            ],

            [
                'no_polisi' => 'B1700FN',
                'warna' => 'Silver',
                'status' => 1,
                'jenis' => 'Grand Max',
                'harga_sewa' => 300000,
                'foto' => 'foto-mobil/Mobil_16.png'

            ],
            [
                'no_polisi' => 'AB1800ZI',
                'warna' => 'Merah',
                'status' => 1,
                'jenis' => 'Mazda',
                'harga_sewa' => 400000,
                'foto' => 'foto-mobil/Mobil_17.png'

            ],

            [
                'no_polisi' => 'B1900FO',
                'warna' => 'Putih',
                'status' => 1,
                'jenis' => 'Juke',
                'harga_sewa' => 400000,
                'foto' => 'foto-mobil/Mobil_18.png'

            ],
            [
                'no_polisi' => 'AB2000ZJ',
                'warna' => 'Merah',
                'status' => 1,
                'jenis' => 'Range Rover',
                'harga_sewa' => 500000,
                'foto' => 'foto-mobil/Mobil_19.png'

            ],

            [
                'no_polisi' => 'B2100FP',
                'warna' => 'Putih',
                'status' => 1,
                'jenis' => 'Palisade',
                'harga_sewa' => 400000,
                'foto' => 'foto-mobil/Mobil_20.png'

            ],
            [
                'no_polisi' => 'B2200FP',
                'warna' => 'Hitam',
                'status' => 1,
                'jenis' => 'Mercedes',
                'harga_sewa' => 900000,
                'foto' => 'foto-mobil/Mobil_21.png'

            ],
            [
                'no_polisi' => 'B2300FP',
                'warna' => 'Silver',
                'status' => 1,
                'jenis' => 'Veloz',
                'harga_sewa' => 300000,
                'foto' => 'foto-mobil/Mobil_22.png'

            ],
            [
                'no_polisi' => 'B2400FP',
                'warna' => 'Putih',
                'status' => 1,
                'jenis' => 'Rush',
                'harga_sewa' => 400000,
                'foto' => 'foto-mobil/Mobil_23.png'

            ],

        ]);

        // php artisan db:seed --class=MobilSeeder

    }
}
