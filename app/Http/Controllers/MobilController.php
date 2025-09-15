<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Validated;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;

class MobilController extends Controller
{

 
    function index()
    {
        // $data = Mobil::paginate(5);
        $data = Mobil::get();

        //passing / kembalikan  ['data'] data yg akan ditangkap di index.blade contoh: {{ $data['nama_kolom'] }}
        // return view('admin.mobilindex', ['data' => $data]);
        return view('pointakses.owner.mobilindex', ['data' => $data]);
        // return view('landingpage');
    }

    function create()
    {
        return view('pointakses.owner.mobiltambah');
    }



    //logic untuk menarima req dari form : store data
    public function tambah(Request $request)
    {
        // Validasi
        $request->validate(
            [
                "nopol" => 'required',
                "warna" => 'required|string',
                "jenis" => 'required',
                "foto" => 'required|image',
                "hargasewa" => 'required|numeric',
                "status" => 'required',
            ],
            [
                'nopol.required' => 'No. Polisi wajib diisi',
                'warna.required' => 'Warna wajib diisi',
                'warna.string' => 'Warna harus berupa huruf',
                'jenis.required' => 'Jenis mobil wajib diisi',
                'foto.image' => 'File harus berupa gambar',
                'foto.required' => 'Foto wajib diisi',


                'hargasewa.required' => 'Harga sewa wajib diisi',
                'hargasewa.numeric' => 'Harga harus berupa angka',
                'status.required' => 'Status wajib diisi',


            ]
        );

        try {
            // Simpan file foto ke direktori 'foto-mobil'
            $fotoPath = $request->file('foto')->store('foto-mobil');

            // Buat entitas Mobil dan simpan path file foto di dalam database
            $mobil = new Mobil;

            $mobil->no_polisi = $request->nopol;
            $mobil->warna = $request->warna;
            $mobil->jenis = $request->jenis;
            $mobil->foto = $fotoPath; // Simpan path file foto
            $mobil->harga_sewa = $request->hargasewa;
            $mobil->status = $request->status;
            $mobil->save();

            return redirect()->route('mobilindex')->with('success', 'Data mobil berhasil ditambahkan!');
        } catch (\Exception $e) {

            return redirect()->route('mobilindex')->with('error', 'Gagal enambahkan data mobil, harap cek kembali kelengkapan data');
        }
    }


    function update($idmobil)
    {
        $mobil = Mobil::find($idmobil);

        if ($mobil) {
            return view('pointakses.owner.mobiledit', compact('mobil'));
        } else {
            // Handle jika tidak ada data mobil yang cocok dengan 'id' yang diberikan.
            return redirect()->route('mobilindex')->with('error', 'Data mobil tidak ditemukan.');
        }
    }


    function edit(Request $request)
    {

        $request->validate(
            [
                "nopol" => 'required',
                "warna" => 'required',
                "jenis" => 'required',
                "foto" => 'image',
                "hargasewa" => 'required|numeric',
                "status" => 'required',


            ],
            [
                'nopol.required' => 'No. Polisi wajib diisi',
                'warna.required' => 'Warna wajib diisi',

                'jenis.required' => 'Jenis mobil wajib diisi',

                'foto.image' => 'File foto harus berupa gambar',


                'hargasewa.required' => 'Harga sewa wajib diisi',
                'hargasewa.numeric' => 'Harga harus berupa angka',
                'status.required' => 'Status wajib diisi',
            ]
        );


        try {
            // Periksa apakah ada file gambar yang diunggah
            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('foto-mobil');

                if ($request->oldFoto) {
                    Storage::delete($request->oldFoto);
                }


                // Jika ada file gambar yang diunggah, update dengan gambar yang baru
                Mobil::find($request->id)->update([
                    'id' => $request->id,
                    'no_polisi' => $request->nopol,
                    'warna' => $request->warna,
                    'jenis' => $request->jenis,
                    'harga_sewa' => $request->hargasewa,
                    'foto' => $path,
                    'status' => $request->status,
                ]);
            } else {
                // Jika tidak ada file gambar yang diunggah, update tanpa mengubah gambar
                Mobil::find($request->id)->update([
                    'id' => $request->id,
                    'no_polisi' => $request->nopol,
                    'warna' => $request->warna,
                    'jenis' => $request->jenis,
                    'harga_sewa' => $request->hargasewa,

                    'status' => $request->status,
                ]);
            }

            return Redirect::route('mobilindex')->with('success', 'Data mobil berhasil diperbarui!');
        } catch (\Exception $e) {

            return Redirect::route('mobilindex')->with('error', 'Gagal memperbaharui data mobil, harap cek kembali kelengkapan data!');
        }
    }



    function delete($idmobil)
    {
        $mobil = Mobil::find($idmobil);
        if ($mobil) {
            // Menggunakan id mobil untuk mengambil data mobil
            if ($mobil->foto) {
                Storage::delete($mobil->foto);
            }

            $mobil->delete();
            return redirect()->route('mobilindex')->with('success', 'Data mobil berhasil dihapus!');;
        } else {
            // Handle jika tidak ada data yang cocok dengan 'id' yang diberikan.
            return redirect()->route('mobilindex')->with('error', 'Data mobil tidak ditemukan.');
        }
    }

    function show(Mobil $mobil)
    {
        return view('pointakses.owner.mobildetail', compact('mobil'));
    }
}
