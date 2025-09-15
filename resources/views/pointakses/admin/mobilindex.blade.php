@extends('pointakses.admin.layouts.main') 
@section('judul')
    Admin | Daftar Mobil
@endsection

@section('container')

<h1 class="text-center mb-4">Daftar Mobil</h1>

<div class="card">
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr class="text-center">
                    <th scope="col">No</th>
                    <th scope="col">ID Mobil</th>
                    <th scope="col">No.Pol</th>
                    <th scope="col">Warna</th>
                    <th scope="col">Jenis</th>
                    <th scope="col">Harga Sewa</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Status</th>

                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $nomor=1; @endphp @foreach ($data as $row)

                <tr>
                    <th scope="row">{{ $nomor++ }}</th>
                    <td>{{ $row->id }}</td>

                    <td>{{ $row->no_polisi }}</td>
                    <td>{{ $row->warna }}</td>
                    <td>{{ $row->jenis }}</td>
                    <td>{{ $row->harga_sewa }}</td>
                    <td class="text-center">
                        <img
                            src="{{ asset('storage/' . $row->foto) }} "
                            height="50"
                        />
                    </td>

                    <td class="text-center">
                        @if ($row->status === 0) 
                        <span
                            style="background-color: red; color: white"
                            class="badge"
                            >Tidak tersedia</span
                        >
                        @else
                        <span
                            style="background-color: blue; color: white"
                            class="badge"
                            >Tersedia</span
                        >
                        @endif
                    </td>

                    <td class="text-center">
                        <button
                           
                            class="btn btn-primary detail-btn"
                            data-id="{{ $row->id }}"
                            data-nopol="{{ $row->no_polisi }}"
                            data-warna="{{ $row->warna }}"
                            data-jenis="{{ $row->jenis }}"
                            data-hargasewa="Rp. {{ number_format($row->harga_sewa, 0, ',', '.') }}"
                            data-foto="{{ $row->foto }}"
                            data-status="{{ $row->status }}"
                            data-toggle="modal"
                            data-target="#detail-modal"
                        >
                            <i class="fas fa-eye"></i>
                        </button>


                    {{-- Tambah Transaksi --}}
                        @if ($row->status == 1)
                        
                        <a
                            href="{{ route('transaksicreate', $row->id) }}"
                            type="button"
                            class="btn btn-success"
                        >
                            <i class="nav-icon fas fa-cart-plus"></i>
                        </a>
                        @endif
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
                <h5 class="modal-title" id="exampleModalLabel">Detail Mobil</h5>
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
                <img id="foto-modal" class="img-fluid mx-auto d-block"  />
                <div class="row mt-3">
                    <div class="col-7 mx-auto">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>ID</th>
                                    <td><span id="id-modal"></span></td>
                                </tr>
                                <tr>
                                    <th>No. Polisi</th>
                                    <td><span id="nopol-modal"></span></td>
                                </tr>
                                <tr>
                                    <th>Warna</th>
                                    <td><span id="warna-modal"></span></td>
                                </tr>
                                <tr>
                                    <th>Jenis</th>
                                    <td><span id="jenis-modal"></span></td>
                                </tr>
                                <tr>
                                    <th>Harga Sewa</th>
                                    <td>
                                        <span id="hargasewa-modal"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <span id="status-modal"></span>
                                          
                                    </td>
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


@endsection


@section('scripttambahan')
<script>
     
        // Handle the "Detail" button click event
        $(".detail-btn").on("click", function () {
            // Get data attributes from the button
            var id_var = $(this).data("id");
            var nopol_var = $(this).data("nopol");
            var warna_var = $(this).data("warna");
            var jenis_var = $(this).data("jenis");
            var hargasewa_var = $(this).data("hargasewa");
            var status_var = $(this).data("status");
            var foto_var = $(this).data("foto");

            // Set the modal content
            $("#id-modal").text(id_var);
            $("#nopol-modal").text(nopol_var);
            $("#warna-modal").text(warna_var);
            $("#jenis-modal").text(jenis_var);
            $("#hargasewa-modal").text(hargasewa_var);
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

                $("#status-modal").text("Tidak Tersedia");
            }else{
                $("#status-modal").text("Tersedia");

            }

        });
</script>
    
@endsection
