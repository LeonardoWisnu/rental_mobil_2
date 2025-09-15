@extends('pointakses.owner.layouts.main')
@section('judul')
    Owner | Laporan
@endsection
@section('container')

<h1 class="text-center mb-4">Laporan Keuangan</h1>
    <div class="card">
    <div class="card-header">
 
    <form action="{{ route('laporan') }}" method="GET" class="card-title">
        <select class="custom-select" name="periode" onchange="this.form.submit()">
            <option value="1hari" {{ $periode == '1hari' ? 'selected' : '' }}>1 Hari Terakhir</option>
            <option value="1minggu" {{ $periode == '1minggu' ? 'selected' : '' }}>1 Minggu Terakhir</option>
            <option value="1bulan" {{ $periode == '1bulan' ? 'selected' : '' }}>1 Bulan Terakhir</option>
            <option value="3bulan" {{ $periode == '3bulan' ? 'selected' : '' }}>3 Bulan Terakhir</option>
            <option value="6bulan" {{ $periode == '6bulan' ? 'selected' : '' }}>6 Bulan Terakhir</option>
            <option value="1tahun" {{ $periode == '1tahun' ? 'selected' : '' }}>1 Tahun Terakhir</option>
            <option value="5tahun" {{ $periode == '5tahun' ? 'selected' : '' }}>5 Tahun Terakhir</option>
        </select>
        
    </form> 
        
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <button onclick="cetakHasilKeuangan()" class="btn btn-primary">Print</button>
 
        <table id="example2" class="table table-bordered table-striped">
        <thead>
            <tr class="text-center">
                <th scope="col">No</th>
                <th scope="col">ID Transaksi</th>
                <th scope="col">ID Mobil</th>
                <th scope="col">Jenis Mobil</th>
                <th scope="col">No Polisi</th>
                <th scope="col">Nama Pegawai</th>
                <th scope="col">Nama Pelanggan</th>
                <th scope="col">Mulai Rental</th>
                <th scope="col">Akhir Rental</th>
                <th scope="col">Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $nomor = 1;
                $totalKeseluruhan = 0; // Inisialisasi total keseluruhan
            @endphp
            @foreach ($data as $row)
            <tr>
                <th scope="row">{{ $nomor++ }}</th>
                <td>{{ $row->id }}</td>
                <td>{{ $row->id_mobil }}</td>
                <td>{{  $jenis[$row->id_mobil] }}</td>
                <td>{{  $nopol[$row->id_mobil] }}</td>
                <td>{{ $namapegawai[$row->id_pegawai] }}</td>
                <td>{{ $namapelanggan[$row->id_pelanggan] }}</td>
                <td>{{ $row->tanggal_keluar }}</td>
                <td>{{ $row->tanggal_masuk }}</td>
                <td>Rp. {{ number_format($row->total, 0, ',', '.') }}</td>
            </tr>
            @php
                $totalKeseluruhan += $row->total; // Akumulasi total keseluruhan
            @endphp
            @endforeach
        
        </tbody>
        <!-- Tambahkan baris ini setelah data -->
        <tfoot>
            <tr>
                <td colspan="9" style="text-align: center; font-weight: bold; color: black;">Total Keseluruhan:</td>
                <td style="font-weight: bold; color: black;">Rp. {{ number_format($totalKeseluruhan, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
    </div>   
    </div>   
   
 
@endsection


@section('scripttambahan')
<script>
function cetakHasilKeuangan() {
    // Mengambil konten tabel
    var tabel = document.querySelector('.table');

    // Buka jendela baru untuk mencetak
    var printWindow = window.open('', '_blank');

    // Menambahkan konten kop surat ke jendela cetak
    printWindow.document.write('<html><head>');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: "Arial", sans-serif; }');
    printWindow.document.write('.table { border-collapse: collapse; width: 100%; }');
    printWindow.document.write('.table, .table th, .table td { border: 1px solid black; }');
    printWindow.document.write('h1, h2, p { text-align: center; }');
    printWindow.document.write('</style></head><body>');
    printWindow.document.write('<div>');
    printWindow.document.write('<h2>KEDAN & TOUR</h2>');
    printWindow.document.write('<p>Krodan, Maguwoharjo, Kec. Depok, Yogyakarta,<br>Daerah Istimewa Yogyakarta 55282</p>');
    printWindow.document.write('</div>');
    printWindow.document.write('<hr>'); // Garis pemisah
    printWindow.document.write('<h1 class="text-center mb-4">Laporan Keuangan</h1>');
    printWindow.document.write(tabel.outerHTML);
    printWindow.document.write('</body></html>');

    // Menutup dokumen jendela cetak setelah menunggu sebentar agar kontennya dimuat
    printWindow.setTimeout(() => {
        printWindow.document.close();
        printWindow.print();
        printWindow.close();
    }, 500);
}

</script>
  
    
@endsection