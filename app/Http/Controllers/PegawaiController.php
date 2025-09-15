<?php

namespace App\Http\Controllers;




use App\Models\User;
use App\Models\Pegawai;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Validated;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;


class PegawaiController extends Controller
{
    function index()
    {

        // Retrieve all Transaksi data with related Mobil and its status
        $data = Pegawai::with('user')->get();

        // Retrieve unique User IDs from the Pegawai data
        $pegawaiIds = $data->pluck('id_user')->unique();

        // Retrieve User email for each unique User ID
        $email = User::whereIn('id', $pegawaiIds)->pluck('email', 'id');

        $data = Pegawai::with('user')->paginate(5);


        //passing / kembalikan  ['data'] data yg akan ditangkap di index.blade contoh: {{ $data['nama_kolom'] }}
        return view('pointakses.owner.pegawaiindex', ['data' => $data, 'email' => $email]);
    }

    function create()
    {
        return view('pointakses.owner.pegawaitambah');
    }


    //logic untuk menarima req dari form : store data
    public function tambah(Request $request)
    {
        // Validasi
        $request->validate(
            [
                "nama" => 'required',
                "email" => 'required|unique:users|email',
                "password" => 'required|min:6',
                "nik" => 'required|numeric|unique:pegawais',
                "notelepon" => 'required|numeric',
                "tanggalbekerja" => 'required',
                "foto" => 'required|image',
                "alamat" => 'required',
            ],
            [
                'nama.required' => 'Nama wajib diisi',
                'email.required' => 'Email wajib diisi',
                'email.unique' => 'Email ini sudah terdaftar!',
                'email.email' => 'Harap isikan alamat email yang benar!',
                'password.required' => 'Password wajib diisi',
                'password.min' => 'Password minimal 6 karakter',
                'nik.required' => 'NIK wajib diisi',
                'nik.numeric' => 'NIK harus berupa angka',
                'nik.unique' => 'NIK sudah terdaftar',

                'notelepon.required' => 'No. Telepon wajib diisi',
                'notelepon.numeric' => 'No. Telepon harus berupa angka',
                'tanggalbekerja.required' => 'Tanggal bekerja wajib diisi',
                'foto.required' => 'Foto wajib diisi',
                'foto.image' => 'File foto harus berupa gambar',
                'alamat.required' => 'Alamat wajib diisi',

            ]
        );

        $fotoPath = $request->file('foto')->store('foto-pegawai');


        // // Simpan data user baru Tabel Users
        // User::create($inforegister);
        $str = Str::random(100);

        User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => $request->password,
            'verify_key' => $str,
            'role' => 'admin',

        ]);

        $lastUserId = User::latest('id')->value('id');
        $id_user = $lastUserId;



        // Buat entitas Pegawai dan simpan path file foto di dalam database
        $pegawai = new Pegawai;

        // $pegawai->id = $request->idpegawai;
        $pegawai->nama = $request->nama;
        $pegawai->id_user = $id_user;
        $pegawai->nik = $request->nik;
        $pegawai->alamat = $request->alamat;
        $pegawai->no_telepon = $request->notelepon;
        $pegawai->tanggal_bekerja = $request->tanggalbekerja;
        $pegawai->foto = $fotoPath; // Simpan path file foto
        $pegawai->save();


        return redirect()->route('pegawaiindex')->with('success', 'Data pegawai berhasil ditambahkan!');
    }


    function update($idpegawai)
    {
        $pegawai = Pegawai::find($idpegawai);
        $user = User::find($pegawai->id_user);
        // $password = $user->password Hash

        if ($pegawai) {
            return view('pointakses.owner.pegawaiedit', ['pegawai' => $pegawai, 'user' => $user]);
        } else {
            // Handle jika tidak ada data mobil yang cocok dengan 'id' yang diberikan.
            return redirect()->route('pegawaiindex')->with('error', 'Data pegawai tidak ditemukan.');
        }
    }


    function edit(Request $request)
    {

        // validate
        $request->validate(
            [
                "nama" => 'required',
                "email" => 'email',
                "notelepon" => 'required|numeric',
                "tanggalbekerja" => 'required',
                "foto" => 'image',
                "alamat" => 'required'
            ],
            [
                'nama.required' => 'Nama wajib diisi',

                'email.email' => 'Harap isikan alamat email yang benar!',
                'notelepon.required' => 'No. Telepon wajib diisi',
                'notelepon.numeric' => 'No. Telepon harus berupa angka',
                'tanggalbekerja.required' => 'Tanggal bekerja wajib diisi',

                'foto.image' => 'File foto harus berupa gambar',
                'alamat.required' => 'Alamat wajib diisi',

            ]
        );
        $peg = Pegawai::find($request->id);
        $user = User::find($peg->id_user);


        try {

            // Periksa apakah ada file gambar yang diunggah
            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('foto-pegawai');

                if ($request->oldFoto) {
                    Storage::delete($request->oldFoto);
                }

                // Jika ada file gambar yang diunggah, update dengan gambar yang baru
                Pegawai::find($request->id)->update([
                    'id' => $request->id,
                    'id_user' => $user->id,
                    
                    'nama' => $request->nama,
                    'nik' => $request->nik,
                    'alamat' => $request->alamat,
                    'no_telepon' => $request->notelepon,
                    'tanggal_bekerja' => $request->tanggalbekerja,
                    'foto' => $path,
                ]);

                User::find($user->id)->update([
                    'name' => $request->nama,
                    'email'=> $request->email,
                ]);

                if ($request->filled('password')) {
                    $hashedPassword = Hash::make($request->password);
                    User::find($user->id)->update([
                        'email' => $request->email,
                        'password' => $hashedPassword
                    ]);
                }
            } else {
                // Jika tidak ada file gambar yang diunggah, update tanpa mengubah gambar
                Pegawai::find($request->id)->update([
                    'nama' => $request->nama,
                    'nik' => $request->nik,
                    'alamat' => $request->alamat,
                    'no_telepon' => $request->notelepon,
                    'tanggal_bekerja' => $request->tanggalbekerja
                ]);
                User::find($user->id)->update([
                    'name' => $request->nama,
                    'email'=> $request->email,

                ]);
                if ($request->filled('password')) {
                    $hashedPassword = Hash::make($request->password);
                    User::find($user->id)->update([
                        'email' => $request->email,
                        'password' => $hashedPassword
                    ]);
                }
            }
            return Redirect::route('pegawaiindex')->with('success', 'Data pegawai berhasil diperbarui!');
        } catch (\Exception $e) {
            // Jika terjadi kesalahan
             
            return Redirect::route('pegawaiindex')->with('error', 'Gagal memperbarui data pegawai. Harap cek kembali, Email dan/atau NIK tidak boleh duplikat!');

        }


        // Menambahkan pesan sukses dan menggunakan Redirect::route untuk redirect ke route dengan nama 'index'
    }



    function delete($id)
    {
        $pegawai = Pegawai::find($id);
        $user = User::find($pegawai->id_user); 
        if ($pegawai) {
            if ($pegawai->foto) {
                Storage::delete($pegawai->foto);
            }
            $user->delete();
            $pegawai->delete();
            return redirect()->route('pegawaiindex')->with('success', 'Data pegawai berhasil dihapus!');
        } else {
            // Handle jika tidak ada data yang cocok dengan 'id' yang diberikan.
            return redirect()->route('pegawaiindex')->with('error', 'Data pegawai tidak ditemukan.');
        }
    }
}
