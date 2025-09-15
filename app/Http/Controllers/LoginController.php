<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\AuthMail;
use App\Models\Pelanggan;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    public function login()
    {
        // Logika untuk halaman login
        return view('login'); // Contoh nama tampilan login.blade.php
    }

    public function loginproses(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi',
            'password.required'  => 'Password wajib diisi',
        ]);
        $infologin = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        // dd($infologin);
        if (Auth::attempt($infologin)) {
            if (Auth::user()->email_verified_at != null) {
                if (Auth::user()->role === 'user') {
                    // Set session nama pengguna setelah login user
                    $profile = Pelanggan::where('id_user', Auth::user()->id)->first();

                    return redirect()->route('homeuser')->with(['success' =>'Selamat datang ' . $profile->nama, 'profile' => $profile]);
                     
                }
            } else if (Auth::user()->email_verified_at == null || Auth::user()->email_verified_at != null) {

                // else if (Auth::user()->email_verified_at == null || Auth::user()->email_verified_at != null ) {
                if (Auth::user()->role === 'admin') {
                    // Set session nama pengguna setelah login admin
                    session(['username' => Auth::user()->name]);

                    return redirect()->route('homeadmin')->with('success', 'Selamat datang ' . Auth::user()->name);
                } else if (Auth::user()->role === 'owner') {
                    // Set session nama pengguna setelah login owner
                    session(['username' => Auth::user()->name]);

                    return redirect()->route('homeowner')->with('success', 'Selamat datang ' . Auth::user()->name);
                }
            } else {
                Auth::logout();
                return redirect()->route('login')->withErrors('Akun Anda belum diverifikasi, harap verifikasi terlebih dahulu');
            }
            return "Login sukses";
        } else {
            return redirect('login')->withErrors('Email atau password salah');
        }
    }


    public function register()
    {
        // Logika untuk halaman registrasi
        return view('register'); // Pastikan tampilan register.blade.php ada di direktori 'resources/views'
    }



    public function registeruser(Request $request)
    {
        $str = Str::random(100);
        $request->validate([
            'name' => 'required |min:5',
            'email' => 'required|unique:users|email',
            'password' => 'required |min:6',
            'nik' => 'required|unique:pelanggans',
        ], [
            'name.required' => 'Nama wajib diisi',
            'name.min' => 'Nama minimal 5 karakter',
            'email.required ' => 'Email wajib diisi',
            'email.unique' => 'Email ini telah terdaftar',
            'email.email' => 'Harap isikan email yang benar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
            'nik.required' => 'NIK wajib diisi',
            'nik.unique' => 'NIK sudah terdaftar',
            
        ]);

        $inforegister = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'verify_key' => $str
        ];


        // Simpan data user baru Tabel Users
        User::create($inforegister);


        //============================================================

        // Dapatkan id_user dari id terakhir
        $lastUserId = User::latest('id')->value('id');
        $id_user = $lastUserId;

        // Simpan data pelanggan baru
        Pelanggan::create([
            'nama' => $request->name,
            'id_user' => $id_user,
            'alamat' => $request->alamat, // Sesuaikan dengan atribut yang sesuai
            'nik' => $request->nik, // Sesuaikan dengan atribut yang sesuai
            'no_telepon' => $request->notelepon, // Sesuaikan dengan atribut yang sesuai
        ]);


        $details = [
            'name' => $inforegister['name'],
            'role' => 'user',
            'datetime' => date('Y-m-d H:i:s'),
            'website' => 'laravel- daftar member rental mobil',
            'url' => 'http://' . request()->getHttpHost() . "/" . "verify/" . $inforegister['verify_key']
        ];

        Mail::to($inforegister['email'])->send(new AuthMail($details));


        return redirect()->route('login')->with('success', 'Link verifikasi telah dikirim ke email anda. Cek email untuk verifikasi!');
    }



    function verify($verify_key)
    {
        $keyCheck = User::select('verify_key')
            ->where('verify_key', $verify_key)
            ->exists();

        if ($keyCheck) {
            User::where('verify_key', $verify_key)->update(['email_verified_at' => date('Y-m-d H:i:s')]);

            return redirect()->route('login')->with('success', 'Verifikasi berhasil. Akun anda telah aktif');
        } else {
            return redirect()->route('login')->withErrors('Keys tidak valid. Pastikan anda telah melakukan registrasi')->withInput();
        }
    }

    public function syarat(){
        return view('syarat');
    }


    function logout()
    {
        Auth::logout();
        return redirect()->route('landingpage');
    }
}
