<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pegawai;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    function homeadmin()
    {
        // Mengambil jumlah baris dari tabel pelanggan
        $totalPelanggan = Pelanggan::count();

        // Mengambil jumlah baris dari tabel mobil
        $totalMobil = Mobil::count();
        $currentMonth = Carbon::now()->format('m');

        // Calculate the total transactions
        $totalTransaksi = Transaksi::where('status', 0)
            ->whereMonth('tanggal_masuk', $currentMonth)
            ->sum('total');
        return view('pointakses.admin.homeadmin', ['totalPelanggan' => $totalPelanggan, 'totalMobil' => $totalMobil, 'totalTransaksi' => $totalTransaksi]);
    }

    function mobilindexadmin()
    {
        //keknya enak pakai $mobils - > $mobil
        $data = Mobil::orderBy('created_at', 'asc')->get();

        return view('pointakses.admin.mobilindex', ['data' => $data]);
        // return view('landingpage');
    }
    function mobildetailadmin(Mobil $mobil)
    {
        return view('pointakses.admin.mobildetail', compact('mobil'));
    }
}
