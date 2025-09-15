@extends('pointakses.owner.layouts.main')
@section('judul')
    Owner | Daftar Pegawai
@endsection
@section('container')

<h1 class="text-center mb-4">Daftar Pegawai</h1>

<a href="{{ route('pegawaitambah') }}" type="button" class="btn btn-primary mb-3"
    >Tambah +</a
>
<div class="card">
    <!-- <div class="card-header">
        <h3 class="card-title">DataTable with default features</h3>
    </div> -->
    <!-- /.card-header -->
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr class="text-center">
                    <th scope="col">No</th>
                    <th scope="col">ID Pegawai</th>
                    <th scope="col">Nama</th>
                    <th scope="col">NIK</th>
                    <th scope="col">Alamat</th>
                    <th scope="col">No Telepon</th>
                    <th scope="col">Tanggal Bekerja</th>
                    <th scope="col">Email</th> 
                    <th scope="col">Foto</th>

                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $nomor = 1; @endphp @foreach ($data as $row)
                <tr>
                    <th scope="row">{{ $nomor++ }}</th>
                    <td>{{ $row->id }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>{{ $row->nik }}</td>
                    <td>{{ $row->alamat }}</td>
                    <td>{{ $row->no_telepon }}</td>
                    <td>{{ $row->tanggal_bekerja }}</td>
                    <td>{{ $email[$row->id_user] }}</td>

                    <td class="text-center">
                        <img
                            src="{{ asset('storage/' . $row->foto) }} "
                            height="50"
                        />
                    </td>
                    <td class="text-center" style="white-space: nowrap;">
                        <a
                            href="{{ route('pegawaiupdate', $row->id) }}"
                            class="btn btn-success"
                        >
                            <i class="fas fa-pen"></i>
                        </a>

                        @if ($row->id != 1)
                        <a
                            href="{{ route('pegawaidelete', $row->id) }}"
                            type="button"
                            class="btn btn-danger hapus-btn"
                            data-toggle="modal"
                            data-target="#konfirmasi-modal"
                            data-id-hapus ={{ $row->id }} 
                            data-nama-hapus ={{ $row->nama }} 
                        >
                            <i class="fas fa-trash-alt"></i>
                        </a> 
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
    </div>
</div>



<!-- Modal Konfirmasi Hapus -->
<div
    class="modal fade"
    id="konfirmasi-modal"
    tabindex="-1"
    aria-labelledby="exampleModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Konfirmasi Hapus
                </h5>
                <button
                    type="button"
                    class="close"
                    data-dismiss="modal"
                    aria-label="Close"
                >
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Anda yakin akan menghapus data pegawai <strong id="nama-hapus"></strong> dengan ID <strong id="id-hapus"></strong> ini?</p>
            </div>
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-dismiss="modal"
                >
                    Batal
                </button>
                <a class="btn btn-danger" id="hapus-link" href="#">Hapus</a>
            </div>
        </div>
    </div>
</div>
@endsection


@section('scripttambahan')
    <script>
    // Menggunakan JavaScript untuk menyesuaikan link hapus berdasarkan tombol yang ditekan
    $(".hapus-btn").on("click", function () {
        var id = $(this).attr("href");
        var id_hapus = $(this).data("id-hapus");

        var nama_hapus = $(this).data("nama-hapus");
        $("#hapus-link").attr("href", id);
        $("#id-hapus").text(id_hapus);
        $("#nama-hapus").text(nama_hapus);
    });
</script>
@endsection