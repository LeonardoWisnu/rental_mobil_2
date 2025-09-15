<?php

namespace App\Http\Controllers;


use Carbon\Carbon;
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

class TransaksiController extends Controller
{
    function index()
    {
        // Retrieve all Transaksi data with related Mobil and its status
        $data = Transaksi::with('mobil')->get();

        // Retrieve unique Mobil IDs from the Transaksi data
        $mobilIds = $data->pluck('id_mobil')->unique();

        // Retrieve Mobil status for each unique Mobil ID
        $status = Mobil::whereIn('id', $mobilIds)->pluck('status', 'id');

        return view('pointakses.admin.transaksiindex', ['data' => $data, 'status' => $status]);
    }

    function create($id)
    {

        // Ambil informasi mobil berdasarkan $id
        $mobil = Mobil::find($id);


        return view('pointakses.admin.transaksitambah', ['mobil' => $mobil]);
    }


    //logic untuk menarima req dari form : store data
    public function tambah(Request $request)
    {

        $request->validate(
            [
                "foto" => 'required|image',
                "idpelanggan" => 'required',
                "tanggalkeluar" => 'required',
                "tanggalmasuk" => 'required',
            ],
            [
                'foto.required' => 'Bukti transaksi wajib diisi',
                'foto.image' => 'Bukti transaksi harus berupa file gambar',
                'idpelanggan.required' => 'ID Pelanggan wajib diisi',
                'tanggalkeluar.required' => 'Tanggal keluar wajib diisi',
                'tanggalmasuk.required' => 'Tanggal masuk wajib diisi',
            ]

        );


        $path = $request->file('foto')->store('foto-transaksi');

        $mobil = Mobil::find($request->idmobil);
        $user = Auth::user();
        // Mengambil data pelanggan berdasarkan foreign key yang sesuai
        $pegawai = Pegawai::where('id_user', $user->id)->first();



        // Buat entitas Transaksi dan simpan
        $transaksi = new Transaksi;
        $transaksi->id_mobil = $request->idmobil;
        $transaksi->id_pegawai = $pegawai->id_pegawai;
        $transaksi->id_pelanggan = $request->idpelanggan;
        $transaksi->tanggal_keluar = $request->tanggalkeluar;
        $transaksi->tanggal_masuk = $request->tanggalmasuk;
        $transaksi->total = $request->total; // Simpan total biaya sewa
        $transaksi->status = 1;
        $transaksi->foto = $path;

        $pelanggan = Pelanggan::find($transaksi->id_pelanggan);
        $mobil = Mobil::find($transaksi->id_mobil);



        if ($pelanggan) {
            if ($mobil->status == 1) {

                // Mengubah nilai atribut 'status' menjadi 0
                $mobil->update(['status' => 0]);
                $transaksi->save();
                return redirect()->route('mobilindexadmin')->with('success', 'Mobil berhasil direntalkan!');
            } else {
                return Redirect::route('mobilindexadmin')->with('error', 'Rental gagal, mobil sedang disewa!');
            }
        } else {
            return Redirect::route('mobilindexadmin')->with('error', 'Rental gagal, ID Pelanggan tidak ditemukan!');
        }
    }



    function update($idtransaksi)
    {
        $transaksi = Transaksi::find($idtransaksi);
        $mobil = Mobil::find($transaksi->id_mobil);
        if ($transaksi) {
            return view('pointakses.admin.transaksiedit', ["transaksi" => $transaksi, "mobil" => $mobil]);
        } else {
            // Handle jika tidak ada data mobil yang cocok dengan 'id' yang diberikan.
            return redirect()->route('transaksiindex')->with('error', 'Data transaksi tidak ditemukan!');
        }
    }

    function selesaitumadrid($idtransaksi)
    {
        $transaksi = Transaksi::find($idtransaksi);

        if ($transaksi) {
            // Ambil id_mobil dari transaksi
            $idMobil = $transaksi->id_mobil;

            // Ubah status di tabel mobil menjadi 1
            $mobil = Mobil::find($idMobil);
            $user = Auth::user();
            $pegawai = Pegawai::where('id_user', $user->id)->first();

            if ($mobil) {
                $mobil->status = 1;
                $mobil->save();
                $transaksi->id_pegawai = $pegawai->id; //mntb

                $transaksi->status = 0;
                $transaksi->save();
            } else {
                // Handle jika tidak ada data mobil yang cocok dengan 'id_mobil' yang diberikan.
                return redirect()->route('transaksiindex')->with('error', 'Data mobil tidak ditemukan.');
            }

            return redirect()->route('transaksiindex')->with('success', 'Rental berhasil diselesaikan!');
        } else {
            // Handle jika tidak ada data transaksi yang cocok dengan 'id' yang diberikan.
            return redirect()->route('transaksiindex')->with('error', 'Data transaksi tidak ditemukan.');
        }
    }


    function edit(Request $request)
    {
        $request->validate(
            [
                "foto" => 'required|image',
                "idpelanggan" => 'required',
                "tanggalkeluar" => 'required',
                "tanggalmasuk" => 'required',
            ],
            [
                'foto.required' => 'Bukti terbaru transaksi wajib diisi',
                'foto.image' => 'Bukti transaksi harus berupa file gambar',
                'idpelanggan.required' => 'ID Pelanggan wajib diisi',
                'tanggalkeluar.required' => 'Tanggal keluar wajib diisi',
                'tanggalmasuk.required' => 'Tanggal masuk wajib diisi',
            ]

        );

        // Temukan transaksi berdasarkan ID
        $transaksi = Transaksi::find($request->idtransaksi);
        $user = Auth::user();
        $pegawai = Pegawai::where('id_user', $user->id)->first();

        if ($transaksi) {
            if ($request->hasFile('foto')) {
                $path = $request->file('foto')->store('foto-transaksi');

                if ($request->oldFoto) {
                    Storage::delete($request->oldFoto);
                }


                // Update data transaksi
                $transaksi->update([
                    'id_mobil' => $request->idmobil,
                    'id_pelanggan' => $request->idpelanggan,
                    'id_pegawai' => $pegawai->id,
                    'tanggal_keluar' => $request->tanggalkeluar,
                    'tanggal_masuk' => $request->tanggalmasuk,
                    'total' => $request->total, // Simpan total biaya sewa
                    'foto' => $path,


                ]);
            } else {
                $transaksi->update([
                    'id_mobil' => $request->idmobil,
                    'id_pelanggan' => $request->idpelanggan,
                    'id_pegawai' => $pegawai->id,
                    'tanggal_keluar' => $request->tanggalkeluar,
                    'tanggal_masuk' => $request->tanggalmasuk,
                    'total' => $request->total, // Simpan total biaya sewa
                ]);
            }

            return Redirect::route('transaksiindex')->with('success', 'Data transaksi berhasil diperbarui!');
        } else {
            return Redirect::route('transaksiindex')->with('error', 'Data transaksi tidak ditemukan!');
        }
    }

    public function delete($id)
    {
        $transaksi = Transaksi::find($id);

        if ($transaksi) {
            if ($transaksi->foto) {
                Storage::delete($transaksi->foto);
            }
            // Retrieve the id_mobil from the current transaction
            $idMobil = $transaksi->id_mobil;

            // Delete the transaction
            $transaksi->delete();

            // Update the status of the associated mobil to 1
            $mobil = Mobil::find($idMobil);
            if ($mobil) {
                $mobil->status = 1;
                $mobil->save();
            } else {

                return redirect()->route('transaksiindex')->with('error', 'Data mobil tidak ditemukan!');
            }

            return redirect()->route('transaksiindex')->with('success', 'Data transaksi berhasil dihapus!');
        } else {
            // Handle jika tidak ada data yang cocok dengan 'id' yang diberikan.
            return redirect()->route('transaksiindex')->with('error', 'Data transaksi tidak ditemukan!');
        }
    }






    public function laporan(Request $request)
    {

        // Ambil parameter dari URL
        $periode = $request->input('periode', '1bulan'); // Default 3 bulan jika tidak ada parameter

        // Tentukan tanggal awal berdasarkan periode yang dipilih
        $tanggalAwal = now();
        switch ($periode) {
            case '1hari':
                $tanggalAwal->subDay();
                break;
            case '1minggu':
                $tanggalAwal->subWeek();
                break;
            case '1bulan':
                $tanggalAwal->subMonth();
                break;
            case '3bulan':
                $tanggalAwal->subMonths(3);
                break;
            case '6bulan':
                $tanggalAwal->subMonths(6);
                break;
            case '1tahun':
                $tanggalAwal->subYear();
                break;
            case '5tahun':
                $tanggalAwal->subYears(5);
                break;
            default:
                $tanggalAwal->subMonths(3);
                break;
        }

        // Ambil data transaksi berdasarkan rentang waktu
        $data = Transaksi::whereBetween('tanggal_keluar', [$tanggalAwal, now()])
            ->where('status', 0)
            ->orderBy('tanggal_masuk', 'asc')
            ->get();

        // $transaksi = Transaksi::with('mobil')->orderBy('created_at', 'asc')->get();
        $mobilIds = $data->pluck('id_mobil')->unique();
        $jenis = Mobil::whereIn('id', $mobilIds)->pluck('jenis', 'id');


        $nopol = Mobil::whereIn('id', $mobilIds)->pluck('no_polisi', 'id');

        $pegawaiIds = $data->pluck('id_pegawai')->unique();
        $namapegawai = Pegawai::whereIn('id', $pegawaiIds)->pluck('nama', 'id');

        $pelangganIds = $data->pluck('id_pelanggan')->unique();
        $namapelanggan = Pelanggan::whereIn('id', $pelangganIds)->pluck('nama', 'id');

        // Pass data ke view
        return view('pointakses.owner.laporankeuangan', [
            'data' => $data,
            'periode' => $periode, // Ini bisa digunakan di view untuk menandai opsi periode yang dipilih
            'jenis' => $jenis,
            'namapegawai' => $namapegawai,
            'namapelanggan' => $namapelanggan,
            'nopol' => $nopol,
        ]);
    }
}
