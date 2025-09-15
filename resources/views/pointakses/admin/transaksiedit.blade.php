@extends('pointakses.admin.layouts.main')
@section('judul')
    Admin | Edit Transaksi
@endsection

@section('container')

<h1 class="text-center mb-4">Edit Transaksi</h1>

<div class="card mx-5">

    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">
            @csrf
            <input
                    name="idmobil"
                    type="hidden"
                    class="form-control"
                    id="hargasewamobil"
                    value="{{ $mobil->harga_sewa }}"
                    

                />
            <div class="mb-3">
                <label for="idtransaksi" class="form-label">ID Transaksi</label>
                <input
                    name="idtransaksi"
                    type="text"
                    class="form-control"
                    id="idtransaksi"
                    aria-describedby="emailHelp"
                    value="{{ $transaksi->id }}"
                    @readonly(true)
                />
            </div>

            <div class="mb-3">
                <label for="idmobil" class="form-label">ID Mobil</label>
                <input
                    name="idmobil"
                    type="number"
                    class="form-control"
                    id="idmobil"
                    value="{{ $transaksi->id_mobil }}"
                    @readonly(true)

                />
            </div> 
            <div class="mb-3">
                <label for="idmobil" class="form-label">ID Pelanggan</label>
                <input
                    name="idpelanggan"
                    type="number"
                    class="form-control"
                    id="idmobil"
                    value="{{ $transaksi->id_pelanggan }}"
                    @readonly(true)

                />
            </div> 
        
          
            
            <div class="mb-3">
                <label for="tanggalkeluar" class="form-label"
                    >Mulai Rental</label
                >
                <input
                    name="tanggalkeluar"
                    type="datetime-local"
                    class="form-control"
                    id="tanggalkeluar"
                    aria-describedby="emailHelp" 
                    value="{{ $transaksi->tanggal_keluar }}"
                    onchange="hitungTotal()"
                />
            </div>

            <div class="mb-3">
                <label for="tanggalmasuk" class="form-label"
                    >Akhir Rental</label
                >
                <input
                    name="tanggalmasuk"
                    type="datetime-local"
                    class="form-control"
                    id="tanggalmasuk"
                    aria-describedby="emailHelp" 
                    value="{{ $transaksi->tanggal_keluar }}"
                    onchange="hitungTotal()"
                />
            </div>

            <div class="mb-3">
                <label for="total" class="form-label">Total</label>
                <input
                    name="total"
                    type="number"
                    class="form-control"
                    id="total"
                    aria-describedby="emailHelp"
                    value="{{ $transaksi->total }}"
                    @readonly(true)
                    
                />
            </div>
            <div class="form-group">
                <label for="foto" class="form-label">Upload Bukti Transaksi</label>
                <input
                    type="hidden"
                    name="oldFoto"
                    value="{{ $transaksi->foto }}"
                />

                @if ($transaksi->foto) <img src={{ asset('storage/'. $transaksi->foto) }}
                class="img-preview img-fluid mb-3 col-sm-4 mx-auto d-block" >
                @else
                <img
                    class="img-preview img-fluid mb-3 col-sm-4 mx-auto d-block"
                />

                @endif

                <input
                    class="form-control @error('foto') is-invalid @enderror"
                    type="file"
                    id="foto"
                    name="foto"
                    onchange="previewImage()"
                />
                @error('foto')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button
                type="button"
                class="btn btn-success"
                data-toggle="modal"
                data-target="#konfirmasiModal"
            >
                Simpan
            </button>
            <a
                href="{{ route('transaksiindex') }}"
                type="button"
                class="btn btn-secondary"
                >Kembali</a>

            <!-- Modal Konfirmasi -->
        <div
            class="modal fade"
            id="konfirmasiModal"
            tabindex="-1"
            role="dialog"
            aria-labelledby="exampleModalLabel"
            aria-hidden="true"
        >
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">
                            Konfirmasi Simpan Data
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
                        Apakah Anda yakin ingin menyimpan data ini?
                    </div>
                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal"
                        >
                            Tidak
                        </button>
                        <button type="submit" class="btn btn-success">
                            Ya
                        </button>
                    </div>
                </div>
            </div>
        </div>

        </form>
    </div>
</div>
@endsection

@section('scripttambahan') 


<script>
    function hitungTotal() {
        var tanggalkeluar = new Date(
            document.getElementById("tanggalkeluar").value
        );
        var tanggalmasuk = new Date(
            document.getElementById("tanggalmasuk").value
        );
       


        // Mengubah nilai tanggal menjadi hanya tanggal tanpa jam dan menit
        tanggalkeluar.setHours(0, 0, 0, 0);
        tanggalmasuk.setHours(0, 0, 0, 0);
        // Hitung selisih tanggal dan konversi ke hari
        var selisihHari = Math.abs(
            (tanggalkeluar - tanggalmasuk) / (1000 * 60 * 60 * 24)
        );

        // Ambil harga sewa dari PHP (mungkin menggunakan Blade)
        // var hargaSewa = parseFloat("{{ $mobil->harga_sewa }}");
        var hargaSewa = parseFloat(document.getElementById("hargasewamobil").value);
        

        // Hitung total
        var total = (selisihHari + 1) * hargaSewa;

        // Update nilai input total
        document.getElementById("total").value = total;
    }
</script>

<script>
    // Preview image
    function previewImage() {
        const foto = document.querySelector("#foto");
        const imgPreview = document.querySelector(".img-preview");

        imgPreview.style.display = "block";

        const reader = new FileReader();
        reader.readAsDataURL(foto.files[0]);

        reader.onload = function (e) {
            imgPreview.src = e.target.result;
        };
    }
</script>

@endsection
