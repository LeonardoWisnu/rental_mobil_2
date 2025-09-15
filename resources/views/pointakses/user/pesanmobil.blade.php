@extends('pointakses.user.layouts.main') @section('judul') User | Pesan Mobil
@endsection @section('container')
<h1 class="text-center mb-4">Pesan Mobil</h1>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-8">
            <div class="card">
                <div class="card-body">
                    <form action="" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <img src={{ asset('storage/' . $mobil->foto) }}
                            class="img-fluid mb-3 col-sm-5 mx-auto d-block">
                        </div>
                        <div class="mb-3">
                            {{-- Hidden --}}
                            <input
                                name="idmobil"
                                type="hidden"
                                class="form-control"
                                id="idmobil"
                                aria-describedby="emailHelp"
                                value="{{ $mobil->id }}"
                                @required(true)
                                @readonly(true)
                            />
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label"
                                >ID Pelanggan</label
                            >
                            <input
                                name="idpelanggan"
                                type="text"
                                class="form-control"
                                id="idpelanggan"
                                aria-describedby="emailHelp"
                                value="{{ $pelanggan->id }}"
                                @required(true)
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
                                class="form-control @error('tanggalkeluar') is-invalid @enderror"
                                id="tanggalkeluar"
                                aria-describedby="emailHelp"
                                required
                                onchange="hitungTotal()"
                                value="{{ old('tanggalkeluar') }}"
                            />
                            @error('tanggalkeluar')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggalmasuk" class="form-label"
                                >Akhir Rental</label
                            >
                            <input
                                name="tanggalmasuk"
                                type="datetime-local"
                                class="form-control @error('tanggalmasuk') is-invalid @enderror"
                                id="tanggalmasuk"
                                aria-describedby="emailHelp"
                                required
                                onchange="hitungTotal()"
                                value="{{ old('tanggalmasuk') }}"
                            />
                            @error('tanggalmasuk')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="total" class="form-label">Total</label>
                            <input
                                name="total"
                                type="number"
                                class="form-control @error('total') is-invalid @enderror"
                                id="total"
                                aria-describedby="emailHelp"
                                @required(true)
                                @readonly(true)
                                value="{{ old('total') }}"
                            />
                            @error('total')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label"
                                >Upload Bukti Transaksi
                                <br />
                                <small>No. Rek : 12345678</small>
                            </label>

                            <img
                                class="img-preview img-fluid mb-3 col-sm-3 mx-auto d-block"
                            />

                            <input
                                class="form-control @error('foto') is-invalid @enderror"
                                type="file"
                                id="foto"
                                name="foto"
                                onchange="previewImage()"
                                @required(true)
                            />
                        </div>

                        <button
                            type="button"
                            class="btn btn-primary"
                            data-toggle="modal"
                            data-target="#konfirmasiModal"
                        >
                            Pesan
                        </button>
                        <a
                            href="{{ route('homeuser') }}"
                            type="button"
                            class="btn btn-secondary"
                            >Kembali</a
                        >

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
                                        <h5
                                            class="modal-title"
                                            id="exampleModalLabel"
                                        >
                                            Konfirmasi Pemesanan
                                        </h5>
                                        <button
                                            type="button"
                                            class="close"
                                            data-dismiss="modal"
                                            aria-label="Close"
                                        >
                                            <span aria-hidden="true"
                                                >&times;</span
                                            >
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        Apakah Anda yakin ingin memesan mobil
                                        ini?
                                    </div>
                                    <div class="modal-footer">
                                        <button
                                            type="button"
                                            class="btn btn-secondary"
                                            data-dismiss="modal"
                                        >
                                            Tidak
                                        </button>
                                        <button
                                            type="submit"
                                            class="btn btn-primary"
                                        >
                                            Ya
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 

@section('scripttambahan')
{{--
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
    crossorigin="anonymous"
></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pikaday/1.8.0/pikaday.min.js"></script>
--}}

<script>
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
        var hargaSewa = parseFloat("{{ $mobil->harga_sewa }}");

        // Hitung total
        var total = (selisihHari + 1) * hargaSewa;

        // Update nilai input total
        document.getElementById("total").value = total;
    }
</script>
@endsection
