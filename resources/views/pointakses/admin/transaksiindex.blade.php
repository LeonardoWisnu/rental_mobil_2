@extends('pointakses.admin.layouts.main') 
@section('judul')
    Admin | Daftar Transaksi
@endsection
@section('container')

<h1 class="text-center mb-4">Daftar Transaksi</h1>
<div class="card">
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr class="text-center">
                    <th scope="col">No</th>
                    <th scope="col">ID Transaksi</th>
                    <th scope="col">ID Mobil</th>
                    <th scope="col">ID Pegawai</th>
                    <th scope="col">ID Pelanggan</th>
                    <th scope="col">Tanggal Keluar</th>
                    <th scope="col">Tanggal Masuk</th>
                    <th scope="col">Total</th>
                    <th scope="col">Bukti</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $nomor = 1; @endphp @foreach ($data as $row)
                <tr>
                    <th scope="row">{{ $nomor++ }}</th>
                    <td>{{ $row->id }}</td>
                    <td>{{ $row->id_mobil }}</td>
                    <td>{{ $row->id_pegawai }}</td>
                    <td>{{ $row->id_pelanggan }}</td>
                    <td>{{ $row->tanggal_keluar }}</td>
                    <td>{{ $row->tanggal_masuk }}</td>
                    <td>Rp. {{ number_format($row->total, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <img
                            src="{{ asset('storage/' . $row->foto) }} "
                            height="50"
                        />
                    </td>
                    <td class="text-center">
                        @if($row->status == 0) Selesai @elseif($row->status ==
                        1) Proses @else Status Tidak Valid @endif
                    </td>

                    <td class="text-center">
                        @if ($row->status == 0)
                       <button type="button" class="btn btn-success" disabled>
                            <i class="fas fa-pen"></i>
                        </button>
                        <button type="button" class="btn btn-danger" disabled>
                            <i class="fas fa-trash"></i>
                        </button>
                        <button type="button" class="btn btn-warning" disabled>
                            <i class="fas fa-check"></i>
                        </button>
                       
                        @else
                        
                        <a
                            href="{{ route('transaksiupdate', $row->id) }}"
                            type="button"
                            class="btn btn-success"
                        >
                            <i class="fas fa-pen"></i>
                        </a>

                        
                        <a
                            href="{{ route('transaksidelete', $row->id) }}"
                            class="btn btn-danger hapus-btn"
                            data-toggle="modal"
                            data-target="#konfirmasi-hapus"
                            data-id-hapus ={{ $row->id }} 
                            

                        >
                           <i class="fas fa-trash-alt"></i>
                        </a>
                       
                        <a
                            href="{{ route('transaksiselesai', $row->id) }}"
                            type="button"
                            class="btn btn-warning selesai-btn"
                            data-toggle="modal"
                            data-target="#konfirmasi-selesai"
                            data-id-selesai ={{ $row->id }} 
                        >
                            <i class="fas fa-check"></i>
                        </a>
                        
                        @endif
                        <button
                           
                            class="btn btn-primary detail-btn"
                            data-id="{{ $row->id }}"
                            data-mobil="{{ $row->id_mobil }}"
                            data-pegawai="{{ $row->id_pegawai }}"
                            data-pelanggan="{{ $row->id_pelanggan }}"
                            data-masuk="{{ $row->tanggal_masuk }}"
                            data-keluar="{{ $row->tanggal_keluar }}"
                            data-total="Rp. {{ number_format($row->total, 0, ',', '.') }}"
                            data-foto="{{ $row->foto }}"
                            data-status="{{ $row->status }}"
                            data-toggle="modal"
                            data-target="#detail-modal"
                        >
                            <i class="fas fa-eye"></i>
                        </button>

                        



                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>





<!-- Modal -->
<div
    class="modal fade"
    id="detail-modal"
    tabindex="-1"
    aria-labelledby="exampleModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Detail Transaksi</h5>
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
                <img id="foto-modal" class="img-fluid m-8 mx-auto d-block"  />
                <div class="row mt-3">
                    <div class="mx-auto">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>ID</th>
                                    <td><span id="id-modal"></span></td>
                                </tr>

                                <tr>
                                    <th>ID Pegawai</th>
                                    <td><span id="pegawai-modal"></span></td>
                                </tr>

                                <tr>
                                    <th>ID Pelanggan</th>
                                    <td><span id="pelanggan-modal"></span></td>
                                </tr>

                                <tr>
                                    <th>Tanggal Keluar</th>
                                    <td><span id="keluar-modal"></span></td>
                                </tr>

                                <tr>
                                    <th>Tanggal Masuk</th>
                                    <td><span id="masuk-modal"></span></td>
                                </tr>

                                <tr>
                                    <th>Total</th>
                                    <td><span id="total-modal"></span></td>
                                </tr>

                                <tr>
                                    <th>Status</th>
                                    <td><span id="status-modal"></span></td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
 
                <!-- Add more details as needed -->
            </div>
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-primary"
                    data-dismiss="modal"
                >
                    Kembali
                </button>
            </div>
        </div>
    </div>
</div>



<!-- Modal Konfirmasi Hapus -->
<div
    class="modal fade"
    id="konfirmasi-hapus"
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
                <p>Anda yakin akan menghapus data transaksi dengan ID <strong id="id-hapus"></strong> ini?</p>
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

<!-- Modal Konfirmasi Selesai -->
<div
    class="modal fade"
    id="konfirmasi-selesai"
    tabindex="-1"
    aria-labelledby="exampleModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Konfirmasi Selesai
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
                <p>Apakah transaksi dengan ID <strong id="id-selesai"></strong> akan diselesaikan?</p>
            </div>
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-dismiss="modal"
                >
                    Batal
                </button>
                <a class="btn btn-warning" id="selesai-link" href="#">Selesai</a>
            </div>
        </div>
    </div>
</div>

@endsection


@section('scripttambahan')
<script>
     
        // Handle the "Detail" button click event
        $(".detail-btn").on("click", function () {
            // Get data attributes from the button
            var id_var = $(this).data("id");
            var mobil_var = $(this).data("mobil");
            var pegawai_var = $(this).data("pegawai");
            var pelanggan_var = $(this).data("pelanggan");
            var masuk_var = $(this).data("masuk");
            var keluar_var = $(this).data("keluar");
            var total_var = $(this).data("total");
            var status_var = $(this).data("status");
            var foto_var = $(this).data("foto");

            // Set the modal content
            $("#id-modal").text(id_var);
            $("#mobil-modal").text(mobil_var);
            $("#pegawai-modal").text(pegawai_var);
            $("#pelanggan-modal").text(pelanggan_var);
            $("#masuk-modal").text(masuk_var);
            $("#keluar-modal").text(keluar_var);
            $("#total-modal").text(total_var);
            $("#status-modal").text(status_var); 
            if (foto_var) {
                $("#foto-modal").attr(
                    "src",
                    '{{ asset("storage/") }}/' + foto_var
                    );
            } else {
                $("#foto-modal").attr(
                    "src",
                    "https://img.freepik.com/free-vector/car-sharing-concept-illustration_114360-20860.jpg?size=626&ext=jpg&ga=GA1.1.1826414947.1699315200&semt=ais"
                );
            }
            
            if(status_var == 0){

                $("#status-modal").text("Selesai");
            }else{
                $("#status-modal").text("Proses");

            }

        });
</script>
    
<script>
    // Hapus
    $(".hapus-btn").on("click", function () {
        var id = $(this).attr("href");
        var id_hapus = $(this).data("id-hapus");

         
        $("#hapus-link").attr("href", id);
        $("#id-hapus").text(id_hapus); 
    });
</script>

<script>
    // Selesai
    $(".selesai-btn").on("click", function () {
        var id = $(this).attr("href");
        var id_selesai = $(this).data("id-selesai");

         
        $("#selesai-link").attr("href", id);
        $("#id-selesai").text(id_selesai); 
    });
</script>

@endsection
