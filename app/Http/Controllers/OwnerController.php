<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pegawai;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OwnerController extends Controller
{

    

    function homeowner()
    {        // Mengambil jumlah baris dari tabel pelanggan
        $totalPelanggan = Pelanggan::count();

        // Mengambil jumlah baris dari tabel pegawai dan dikurangi 1
        $totalPegawai = Pegawai::count() - 1;

        // Mengambil jumlah baris dari tabel mobil
        $totalMobil = Mobil::count();

        $currentMonth = Carbon::now()->format('m');

        // Calculate the total transactions
        $totalTransaksi = Transaksi::where('status', 0)
        ->whereMonth('tanggal_masuk', $currentMonth)
        ->sum('total');

        return view('pointakses.owner.homeowner', ['totalPelanggan' => $totalPelanggan, 'totalPegawai' => $totalPegawai, 'totalMobil' => $totalMobil, 'totalTransaksi' => $totalTransaksi]);
    
    }
    // function tampilmobil()
    // {
    //     //keknya enak pakai $mobils - > $mobil
    //     $data = Mobil::orderBy('created_at', 'asc')->get();

    //     //passing / kembalikan  ['data'] data yg akan ditangkap di index.blade contoh: {{ $data['nama_kolom'] }}
    //     // return view('owner.mobilindex', ['data' => $data]);
    //     return view('pointakses.owner.mobilindex', ['data' => $data]);

    //     // return view('landingpage');
    // }

    // function create()
    // {
    //     return view('pointakses.owner.mobiltambah');
    // }


   
    // public function tambah(Request $request)
    // {
    //     // Validasi
    //     $request->validate([
    //         "foto" => 'image',
    //     ]);

    //     // Simpan file foto ke direktori 'foto-mobil'
    //     $fotoPath = $request->file('foto')->store('foto-mobil');

    //     // Buat entitas Mobil dan simpan path file foto di dalam database
    //     $mobil = new Mobil;

    //     $mobil->no_polisi = $request->nopol;
    //     $mobil->warna = $request->warna;
    //     $mobil->jenis = $request->jenis;
    //     $mobil->foto = $fotoPath; // Simpan path file foto
    //     $mobil->harga_sewa = $request->hargasewa;
    //     $mobil->status = $request->status;
    //     $mobil->save();

    //     return redirect()->route('mobilindexowner');
    // }


    // function update($idmobil)
    // {
    //     $mobil = Mobil::find($idmobil);

    //     if ($mobil) {
    //         return view('pointakses.owner.mobiledit', compact('mobil'));
    //     } else {
    //         // Handle jika tidak ada data mobil yang cocok dengan 'id' yang diberikan.
    //         return redirect()->route('mobilindex')->with('error', 'Data mobil tidak ditemukan.');
    //     }
    // }


    // function edit(Request $request, Mobil $mobil)
    // {
    //     Mobil::find($request->id)->update([
    //         'id' => $request->id,
    //         'no_polisi' => $request->nopol,
    //         'warna' => $request->warna,
    //         'jenis' => $request->jenis,
    //         'harga_sewa' => $request->hargasewa,
    //         'status' => $request->status,
    //     ]);

    //     return Redirect::route('mobilindex')->with('success', 'Data mobil berhasil diperbarui');
    //     // Menambahkan pesan sukses dan menggunakan Redirect::route untuk redirect ke route dengan nama 'index'
    // }
    // function delete($idmobil)
    // {
    //     $mobil = Mobil::find($idmobil);
    //     if ($mobil) {
    //         $mobil->delete();
    //         return redirect()->route('mobilindex');
    //     } else {
    //         // Handle jika tidak ada data yang cocok dengan 'id' yang diberikan.
    //         return redirect()->route('mobilindex')->with('error', 'Data mobil tidak ditemukan.');
    //     }
    // }

    // function show(Mobil $mobil)
    // {
    //     return view('pointakses.owner.mobildetail', compact('mobil'));
    // }
    
}
