@extends('pointakses.owner.layouts.main') 
@section('judul')
    Owner | Edit Pegawai
@endsection
@section('container')
<h1 class="text-center mb-4">Edit Data Pegawai</h1>

<div class="card mx-5">
    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="id" class="form-label">ID Pegawai</label>
                <input
                    name="id"
                    type="text"
                    class="form-control"
                    id="id"
                    aria-describedby="emailHelp"
                    value="{{ $pegawai->id }}"
                    @required(true)
                    @readonly(true)
                />
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input
                    name="nama"
                    type="text"
                    class="form-control @error('nama') is-invalid @enderror"
                    id="nama"
                    aria-describedby="emailHelp"
                    value="{{ old('nama', $pegawai->nama) }}"
                />
                @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                    name="email"
                    type="text"
                    class="form-control @error('email') is-invalid @enderror"
                    id="email"
                    aria-describedby="emailHelp"
                    value="{{ old('email', $user->email) }}"
                />
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input
                    name="password"
                    type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    id="password"
                    aria-describedby="emailHelp"
                    value=""
                />
                @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="nik" class="form-label">NIK</label>
                <input
                    name="nik"
                    type="text"
                    class="form-control @error('nik') is-invalid @enderror"
                    id="nik"
                    aria-describedby="emailHelp"
                    value="{{ old('nik', $pegawai->nik) }}"
                />
                @error('nik')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input
                    name="alamat"
                    type="text"
                    class="form-control @error('alamat') is-invalid @enderror"
                    id="alamat"
                    aria-describedby="emailHelp"
                    value="{{ old('alamat', $pegawai->alamat) }}"
                />
                @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="notelepon" class="form-label">No Telepon</label>
                <input
                    name="notelepon"
                    type="text"
                    class="form-control @error('notelepon') is-invalid @enderror"
                    id="notelepon"
                    aria-describedby="emailHelp"
                    value="{{ old('notelepon', $pegawai->no_telepon) }}"
                />
                @error('notelepon')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="tanggalbekerja" class="form-label"
                    >Tanggal Bekerja</label
                >
                <input
                    name="tanggalbekerja"
                    type="date"
                    class="form-control @error('tanggalbekerja') is-invalid @enderror"
                    id="tanggalbekerja"
                    value="{{ old('tanggalbekerja', $pegawai->tanggal_bekerja) }}"
                />
                @error('tanggalbekerja')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto</label>
                <input
                    type="hidden"
                    name="oldFoto"
                    value="{{ $pegawai->foto }}"
                />

                @if ($pegawai->foto) <img src={{ asset('storage/'. $pegawai->foto) }}
                class="img-preview img-fluid mb-3 col-sm-5 mx-auto d-block" >
                @else
                <img
                    class="img-preview img-fluid mb-3 col-sm-3 mx-auto d-block"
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
                href="{{ route('pegawaiindex') }}"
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
@endsection @section('scripttambahan')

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

    const tanggalInput = document.getElementById("tanggalbekerja");
    const kalenderIcon = document.getElementById("kalender-icon");

    const picker = new Pikaday({
        field: tanggalInput,
        format: "YYYY-MM-DD",
        yearRange: [2000, moment().year()],
        showYearDropdown: true,
        showMonthDropdown: true,
    });

    kalenderIcon.addEventListener("click", function () {
        picker.show();
    });
</script>
@endsection
