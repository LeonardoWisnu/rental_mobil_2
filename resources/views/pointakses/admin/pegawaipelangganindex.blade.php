@extends('pointakses.admin.layouts.main')
@section('judul')
    Admin | Daftar Pelanggan
@endsection
 @section('container')

<h1 class="text-center mb-4">Daftar Pelanggan</h1>

<div class="card">
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr class="text-center">
                    <th scope="col">No</th>
                    <th scope="col">ID Pelanggan</th>
                    <th scope="col">Nama</th> 
                    <th scope="col">NIK</th>
                    <th scope="col">Alamat</th>
                    <th scope="col">No Telepon</th>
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
                    <td class="text-center">
                        <a
                            href="{{ route('pegawaipelangganupdate', $row->id) }}"
                            class="btn btn-success"
                        >
                           <i class="fas fa-pen"></i>
                        </a>

                     
                        <a
                            href="{{ route('pegawaipelanggandelete', $row->id) }}"
                            class="btn btn-danger hapus-btn"
                            data-toggle="modal"
                            data-target="#konfirmasi-modal"
                            data-id-hapus ={{ $row->id }} 
                            data-nama-hapus ={{ $row->nama }} 

                        >
                           <i class="fas fa-trash-alt"></i>
                        </a>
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
                <p>Anda yakin akan menghapus data pelanggan <strong id="nama-hapus"></strong> dengan ID <strong id="id-hapus"></strong> ini?</p>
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
