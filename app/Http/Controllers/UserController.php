<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Mobil;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function homeuser(Request $request)
    {
        // Ambil parameter dari URL
        $status = $request->input('status', 'semua'); // Default 'semua' jika tidak ada parameter

        // Tentukan tanggal awal berdasarkan status yang dipilih
        switch ($status) {
            case 'tersedia':
                $mobil = Mobil::where('status', '1')->get();
                // dd($mobil);
                break;
            case 'murah':
                $mobil = Mobil::orderBy('harga_sewa', 'asc')->get();

                break;
            case 'mahal':
                $mobil = Mobil::orderBy('harga_sewa', 'desc')->get();

                break;

            default:
                $mobil = Mobil::get();
                break;
        }

        $data = $mobil;

        return view('pointakses.user.homeuser', compact('data', 'status'));
    }
}
