<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Mobil;
use App\Models\Pegawai;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Validated;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;

class PelangganController extends Controller
{
    function index()
    {
        //keknya enak pakai $mobils - > $mobil
        $data = Pelanggan::get();

        //passing / kembalikan  ['data'] data yg akan ditangkap di index.blade contoh: {{ $data['nama_kolom'] }}
        return view('pointakses.admin.pegawaipelangganindex', ['data' => $data]);
    }

    // function create()
    // {
    //     return view('pointakses.admin.pegawaipelanggantambah');
    // }


    // //logic untuk menarima req dari form : store data
    // public function tambah(Request $request)
    // {
    //     // Validasi
    //     $request->validate([]);

    //     // Buat entitas Pegawai dan simpan path file foto di dalam database
    //     $pelanggan = new Pelanggan;

    //     //  $pegawai->id = $request->idpegawai;
    //     $pelanggan->nama = $request->nama;
    //     $pelanggan->nik = $request->nik;
    //     $pelanggan->alamat = $request->alamat;
    //     $pelanggan->no_telepon = $request->notelepon;


    //     $pelanggan->save();


    //     return redirect()->route('pegawaipelangganindex');
    // }

    
    function update($idpelanggan)
    {
        $pelanggan = Pelanggan::find($idpelanggan);

        if ($pelanggan) {
            return view('pointakses.admin.pegawaipelangganedit', compact('pelanggan'));
        } else {
            // Handle jika tidak ada data mobil yang cocok dengan 'id' yang diberikan.
            return redirect()->route('pegawaipelangganindex')->with('error', 'Data pelanggan tidak ditemukan.');
        }
    }


    function edit(Request $request)
    {
        // Validasi
        $request->validate(
            [
                "nama" => 'required',
                "nik" => 'required|numeric',
                "notelepon" => 'required|numeric',
                "alamat" => 'required',
            ],
            [
                'nama.required' => 'Nama wajib diisi',
                'nik.required' => 'NIK wajib diisi',
                'nik.numeric' => 'NIK harus berupa angka',
                'notelepon.required' => 'No. Telepon wajib diisi',
                'notelepon.numeric' => 'No. Telepon harus berupa angka',
                'alamat.required' => 'Alamat wajib diisi',
            ]
        );

        try {
            Pelanggan::find($request->id)->update([
                'nama' => $request->nama,
                'nik' => $request->nik,
                'alamat' => $request->alamat,
                'no_telepon' => $request->notelepon, // Sesuaikan dengan nama kolom yang benar
            ]);

            return Redirect::route('pegawaipelangganindex')->with('success', 'Data pelanggan berhasil diperbarui');
        } catch (\Exception $e) {

            return Redirect::route('pegawaipelangganindex')->with('error', 'Gagal memperbarui data pelanggan. Harap cek kembali, NIK pelanggan tidak boleh duplikat!');
        }
    }

    function delete($id)
    {
        $pelanggan = Pelanggan::find($id);
        $user = User::find($pelanggan->id_user);

        if ($pelanggan->foto) {
            Storage::delete($pelanggan->foto);
        }

        try {
            $pelanggan->delete();
            $user->delete();

            return redirect()->route('pegawaipelangganindex')->with('success', 'Data pelanggan berhasil dihapus!');;
        } catch (\Exception $e) {
            return redirect()->route('pegawaipelangganindex')->with('error', 'Gagal menghapus data pelanggan, data user tidak ditemuakan!');;
        }
    }


    //======== SISI PELANGGAN ==========

    function pelangganprofile()
    {
        $user = Auth::user();

        // Mengambil data pelanggan berdasarkan foreign key yang sesuai
        $pelanggan = Pelanggan::where('id_user', $user->id)->first();
        $history = Transaksi::where('id_pelanggan', $pelanggan->id)->get();

        // $data = Transaksi::with('mobil')->orderBy('created_at', 'asc')->get();
        $data = Transaksi::with('mobil')->get();

        // Retrieve unique Mobil IDs from the Transaksi data
        $mobilIds = $data->pluck('id_mobil')->unique();

        // Retrieve Mobil status for each unique Mobil ID
        $jenis = Mobil::whereIn('id', $mobilIds)->pluck('jenis', 'id');




        // Mengirim data ke view
        return view('pointakses.user.pelangganprofile', ['user' => $user, 'pelanggan' => $pelanggan, 'history' => $history, 'jenis' => $jenis]);
    }

    function historypelanggan()
    {
        $user = Auth::user();
        $pelanggan = Pelanggan::where('id_user', $user->id)->first();

        // Mengambil data pelanggan berdasarkan foreign key yang sesuai
        $history = Transaksi::where('id_pelanggan', $pelanggan->id)->get();

        // Mengirim data ke view
        return view('pointakses.user.pelangganprofile', ['history' => $history]);
    }


    function profileupdate($id)
    {

        $pelanggan = Pelanggan::find($id);

        if ($pelanggan) {
            return view('pointakses.user.pelangganprofileedit', compact('pelanggan'));
        } else {
            // Handle jika tidak ada data mobil yang cocok dengan 'id' yang diberikan.
            return redirect()->route('pelangganprofile')->with('error', 'Profile pelanggan tidak ditemukan.');
        }
    }

    function profileedit(Request $request)
    {

        $request->validate(
            [
                "nama" => 'required',
                "notelepon" => 'required|numeric',
                "alamat" => 'required',
                "foto" => 'image',
            ],
            [
                'nama.required' => 'Nama wajib diisi',
                'notelepon.required' => 'No. Telepon wajib diisi',
                'notelepon.numeric' => 'No. Telepon harus berupa angka',
                'alamat.required' => 'Alamat wajib diisi',
                'foto.image' => 'Foto harus berupa file gambar',

            ]
        );
        $user = Auth::user();


        try {

            // Periksa apakah ada file gambar yang diunggah
            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('foto-pelanggan');

                if ($request->oldFoto) {
                    Storage::delete($request->oldFoto);
                }

                // Jika ada file gambar yang diunggah, update dengan gambar yang baru
                Pelanggan::find($request->id)->update([
                    'id' => $request->id,
                    'nama' => $request->nama,
                    'alamat' => $request->alamat,
                    'no_telepon' => $request->notelepon,
                    'foto' => $path
                ]);
                User::find($user->id)->update([
                    'name' => $request->nama,
                ]);
            } else {
                // Jika tidak ada file gambar yang diunggah, update tanpa mengubah gambar
                Pelanggan::find($request->id)->update([
                    'id' => $request->id,
                    'nama' => $request->nama,
                    'alamat' => $request->alamat,
                    'no_telepon' => $request->notelepon,

                ]);
                User::find($user->id)->update([
                    'name' => $request->nama,
                ]);
            }

            return redirect()->route('pelangganprofile')->with('success', 'Profile berhasil diperbarui');
        } catch (\Exception $e) {

            return redirect()->route('pelangganprofile')->with('error', 'Gagal memperbaharui profile');
        }
        // Menambahkan pesan sukses dan menggunakan Redirect::route untuk redirect ke route dengan nama 'index'
    }



    public function pesanmobilview($id)
    {
        try {


            // Ambil informasi mobil berdasarkan $id
            $mobil = Mobil::find($id);

            $user = Auth::user();
            // Mengambil data pelanggan berdasarkan foreign key yang sesuai
            $pelanggan = Pelanggan::where('id_user', $user->id)->first();
            // $pegawai = Pegawai::first();

            // Kirim data mobil ke halaman pesanmobil.blade.php
            return view('pointakses.user.pesanmobil', ['mobil' => $mobil, 'pelanggan' => $pelanggan]);
        } catch (\Exception $e) {

            return redirect()->route('homeuser')->with('error', 'Data mobil tidak ditemukan.');
        }
    }


    function tambahpesanmobil(Request $request)
    {

        $request->validate(
            [
                "idpelanggan" => 'required',
                "tanggalkeluar" => 'required',
                "tanggalmasuk" => 'required',
                "total" => 'required|numeric',
                "foto" => 'image|required',
            ],
            [
                'idpelanggan.required' => 'ID pelanggan wajib diisi',
                'tanggalkeluar.required' => 'Tanggal mulai rental wajib diisi',
                'tanggalmasuk.required' => 'Tanggal akhir rental wajib diisi',
                'total.required' => 'Total wajib diisi',
                'total.numeric' => 'Total harus berisi angka',

                'foto.required' => 'Bukti transaksi wajib diisi',
                'foto.image' => 'Foto harus berupa file gambar',

            ]
        );

        $path = $request->file('foto')->store('foto-transaksi');


        // Buat entitas Pegawai dan simpan path file foto di dalam database
        $transaksi = new Transaksi;

        try {
            //  $pegawai->id = $request->idpegawai;
            $transaksi->id_mobil = $request->idmobil;
            $transaksi->id_pelanggan = $request->idpelanggan;
            // $transaksi->id_pegawai = $pegawai;
            $transaksi->tanggal_keluar = $request->tanggalkeluar;
            $transaksi->tanggal_masuk = $request->tanggalmasuk;
            $transaksi->total = $request->total;
            $transaksi->status = 1;
            $transaksi->foto = $path;
            $mobil = Mobil::find($transaksi->id_mobil);


            // Memeriksa apakah model Mobil ditemukan dan sedang tidak disewa
            if ($mobil->status == 1) {
                // Mengubah nilai atribut 'status' menjadi 0
                $mobil->update(['status' => 0]);
                $transaksi->save();
            } else {
                return Redirect::route('homeuser')->with('error', 'Pemesanan rental gagal atau mobil sedang disewa');
            }

            return Redirect::route('homeuser')->with('success', 'Pemesanan rental berhasil');
            // Menambahkan pesan sukses dan menggunakan Redirect::route untuk redirect ke route dengan nama 'index'

        } catch (\Exception $e) {
            return Redirect::route('homeuser')->with('error', 'Pemesanan rental gagal, cek kembali kelengkapan data pesanan anda');
        }
    }



    public function showProfile()
    {
        // Mengambil data pengguna dari tabel 'users' berdasarkan username dari sesi
        $user = Auth::user();

        // Meneruskan data pengguna ke view
        return view('pointakses.user.pelangganprofile', ['user' => $user]);
    }

    function profilepelanggan()
    {
        // Mengambil data user yang berhasil login
        $user = Auth::user();

        // Mengambil data pelanggan berdasarkan foreign key yang sesuai
        $pelanggan = Pelanggan::where('id_user', $user->id)->first();
        $history = Transaksi::where('id_pelanggan', $pelanggan->id)->get();

        $data = Transaksi::with('mobil')->orderBy('created_at', 'asc')->get();

        // Retrieve unique Mobil IDs from the Transaksi data
        $mobilIds = $data->pluck('id_mobil')->unique();

        // Retrieve Mobil status for each unique Mobil ID
        $jenis = Mobil::whereIn('id', $mobilIds)->pluck('jenis', 'id');




        // Mengirim data ke view
        return view('pointakses.user.pelangganprofile', ['user' => $user, 'pelanggan' => $pelanggan, 'history' => $history, 'jenis' => $jenis]);
    }
}
