<?php

use App\Http\Middleware\UserAkses;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// grub yang bisa di akses tanpa perlu login \

Route::middleware(['guest'])->group(function () {
  Route::view('/', 'landingpage')->name('landingpage');
  Route::get('/login', [LoginController::class, 'login'])->name('login');
  Route::post('/loginproses', [LoginController::class, 'loginproses'])->name('loginproses');
  Route::get('/register', [LoginController::class, 'register'])->name('register');
  Route::post('/registeruser', [LoginController::class, 'registeruser'])->name('registeruser');
  // untuk menangkap verify 
  Route::get('/verify/{verify_key}', [LoginController::class, 'verify']);
  Route::get('/syarat', [LoginController::class, 'syarat'])->name('syarat');
});


// ================= OWNER ==================
Route::middleware(['auth', 'UserAkses:owner'])->group(function () {
  Route::redirect('/home', '/user');

  Route::get('/owner', [OwnerController::class, 'homeowner'])->name('homeowner');
  Route::get('/test', [MobilController::class, 'test'])->name('test');


  //Mobil
  Route::get('/mobilindex', [MobilController::class, 'index'])->name('mobilindex');
  Route::get('/mobiltambah', [MobilController::class, 'create'])->name('tambahmobil'); //jalankan fn create untuk menampilkan form mobiltambah
  Route::post('/mobiltambah', [MobilController::class, 'tambah'])->name('mobiltambah');

  // route sama boleh asalkan methodnya beda
  Route::get('/mobiledit/{id_mobil}', [MobilController::class, 'update'])->name('mobilupdate');
  Route::post('/mobiledit/{id_mobil}', [MobilController::class, 'edit'])->name('mobiledit');

  Route::get('/delete/{id_mobil}', [MobilController::class, 'delete'])->name('mobildelete');
  Route::get('/mobildetail/{mobil}', [MobilController::class, 'show'])->name('mobildetail');
  // Route::get('/mobiledit/{mobil}', [MobilController::class, 'update'])->name('update');


  //Pegawai
  Route::get('/pegawaiindex', [PegawaiController::class, 'index'])->name('pegawaiindex');
  Route::get('/pegawaitambah', [PegawaiController::class, 'create']); //jalankan fn create untuk menampilkan form pegawaitambah
  Route::post('/pegawaitambah', [PegawaiController::class, 'tambah'])->name('pegawaitambah');

  // route sama boleh asalkan methodnya beda
  Route::get('/pegawaiedit/{id_pegawai}', [PegawaiController::class, 'update'])->name('pegawaiupdate');
  Route::post('/pegawaiedit/{id_pegawai}', [PegawaiController::class, 'edit'])->name('pegawaiedit');

  //patch dan delete ?
  Route::get('/pegawaidelete/{id_pegawai}', [PegawaiController::class, 'delete'])->name('pegawaidelete');
  // Route::get('/pegawaidetail/{pegawai}', [PegawaiController::class, 'show'])->name('pegawaidetail'); 

  Route::get('/laporankeuangan', [TransaksiController::class, 'laporan'])->name('laporan');
});





// ================= ADMIN ==================
Route::middleware(['auth', 'UserAkses:admin'])->group(function () {
  Route::redirect('/home', '/user');
  Route::get('/admin', [AdminController::class, 'homeadmin'])->name('homeadmin');


  Route::get('/mobilindexadmin', [AdminController::class, 'mobilindexadmin'])->name('mobilindexadmin');
  Route::get('/mobildetailadmin/{mobil}', [AdminController::class, 'mobildetailadmin'])->name('mobildetailadmin');



  // Transaksi Controller
  Route::get('/transaksiindex', [TransaksiController::class, 'index'])->name('transaksiindex');

  Route::get('/transaksitambah/{id}', [TransaksiController::class, 'create'])->name('transaksicreate');  
  Route::post('/transaksitambah/{id}', [TransaksiController::class, 'tambah'])->name('transaksitambah');
  // tambah transaksinya dari daftar mobil aja (indexmobil admin)


  // route sama boleh asalkan methodnya beda
  Route::get('/transaksiedit/{id_transaksi}', [TransaksiController::class, 'update'])->name('transaksiupdate');
  Route::post('/transaksiedit/{id_transaksi}', [TransaksiController::class, 'edit'])->name('transaksiedit');

  //patch dan delete ?
  Route::get('/deletetransaksi/{id_transaksi}', [TransaksiController::class, 'delete'])->name('transaksidelete');

  Route::get('/transaksiselesai/{id_transaksi}', [TransaksiController::class, 'selesaitumadrid'])->name('transaksiselesai');

  // Pelanggan Controller
  Route::get('/pegawaipelangganindex', [PelangganController::class, 'index'])->name('pegawaipelangganindex');
  // Route::get('/pegawaipelanggantambah', [PelangganController::class, 'create']); //jalankan fn create untuk menampilkan form pegawaitambah
  // Route::post('/pegawaipelanggantambah', [PelangganController::class, 'tambah'])->name('pegawaipelanggantambah');




  // route sama boleh asalkan methodnya beda
  Route::get('/pegawaipelangganedit/{id_pelanggan}', [PelangganController::class, 'update'])->name('pegawaipelangganupdate');
  Route::post('/pegawaipelangganedit/{id_pelanggan}', [PelangganController::class, 'edit'])->name('pegawaipelangganedit');

  //patch dan delete ?
  Route::get('/pegawaipelanggandelete/{id_pelanggan}', [PelangganController::class, 'delete'])->name('pegawaipelanggandelete');
  // Route::get('/pegawaidetail/{pegawai}', [PegawaiController::class, 'show'])->name('pegawaidetail'); 


});





// ================= USER ==================
Route::middleware(['auth', 'UserAkses:user'])->group(function () {
  Route::redirect('/home', '/user');

  Route::get('/user', [UserController::class, 'homeuser'])->name('homeuser');

  // Route::get('/pelanggan', [PelangganController::class, 'mobiltersedia'])->name('halamanpelanggan');
  Route::get('/pelangganprofile', [PelangganController::class, 'pelangganprofile'])->name('pelangganprofile');
  Route::get('/editprofilepelanggan/{id}', [PelangganController::class, 'profileupdate'])->name('profileupdate');
  Route::post('/editprofilepelanggan/{id}', [PelangganController::class, 'profileedit'])->name('profileedit');

  Route::get('/pesanmobil/{id}', [PelangganController::class, 'pesanmobilview'])->name('pesanmobil');
  Route::post('/pesanmobil/{id}', [PelangganController::class, 'tambahpesanmobil'])->name('tambahpesanmobil');
});

// logout 
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
