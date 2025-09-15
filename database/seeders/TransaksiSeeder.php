<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'id_mobil' => 4,
                'id_pegawai' => 3,
                'id_pelanggan' => 1,
                'tanggal_keluar' => '2023-01-20 10:00:00',
                'tanggal_masuk' => '2023-01-21 22:50:00',
                'total' => 400000,
                'status' => 0,
                'foto' => 'foto-transaksi/Transaksi_1.jpg',
            ],
            [
                'id_mobil' => 5,
                'id_pegawai' => 3,
                'id_pelanggan' => 1,
                'tanggal_keluar' => '2023-01-20 10:00:00',
                'tanggal_masuk' => '2023-01-21 23:50:00',
                'total' => 1000000,
                'status' => 0,
                'foto' => 'foto-transaksi/Transaksi_2.jpg',
            ],
            [
                'id_mobil' => 5,
                'id_pegawai' => 3,
                'id_pelanggan' => 1,
                'tanggal_keluar' => '2023-08-20 10:00:00',
                'tanggal_masuk' => '2023-08-21 23:50:00',
                'total' => 1000000,
                'status' => 0,
                'foto' => 'foto-transaksi/Transaksi_3.jpg',
            ],
            [
                'id_mobil' => 5,
                'id_pegawai' => 3,
                'id_pelanggan' => 1,
                'tanggal_keluar' => '2023-08-22 10:00:00',
                'tanggal_masuk' => '2023-08-23 23:50:00',
                'total' => 1000000,
                'status' => 0,
                'foto' => 'foto-transaksi/Transaksi_4.jpg',
            ], 
            [
                'id_mobil' => 1,
                'id_pegawai' => 2,
                'id_pelanggan'=>1,
                'tanggal_keluar' => '2023-12-10 10:00:00',
                'tanggal_masuk' => '2023-12-11 21:50:00',
                'total' => 400000,
                'status' => 0,
                'foto' => 'foto-transaksi/Transaksi_5.jpg',
            ],
            [
                'id_mobil' => 2,
                'id_pegawai' => 2,
                'id_pelanggan' => 1,
                'tanggal_keluar' => '2023-12-10 10:00:00',
                'tanggal_masuk' => '2023-12-11 21:50:00',
                'total' => 900000,
                'status' => 0,
                'foto' => 'foto-transaksi/Transaksi_6.jpg',
            ],
            [
                'id_mobil' => 3,
                'id_pegawai' => 2,
                'id_pelanggan' => 1,
                'tanggal_keluar' => '2023-12-10 10:00:00',
                'tanggal_masuk' => '2023-12-11 21:50:00',
                'total' => 600000,
                'status' => 0,
                'foto' => 'foto-transaksi/Transaksi_7.jpg',
            ],
            [
                'id_mobil' => 3,
                'id_pegawai' => 2,
                'id_pelanggan' => 1,
                'tanggal_keluar' => '2023-12-12 10:00:00',
                'tanggal_masuk' => '2023-12-14 22:50:00',
                'total' => 1200000,
                'status' => 0,
                'foto' => 'foto-transaksi/Transaksi_8.jpg',
            ],
            


            
        ];

        DB::table('transaksis')->insert($data);
    }
}
 