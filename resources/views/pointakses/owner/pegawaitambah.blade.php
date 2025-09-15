@extends('pointakses.owner.layouts.main') 
@section('judul')
    Owner | Tambah Pegawai
@endsection

@section('container')
<h1 class="text-center mb-4">Tambah Pegawai</h1>

<div class="card mx-5">
    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input
                    name="nama" 
                    type="text"
                    class="form-control @error('nama') is-invalid @enderror"
                    id="nama"
                    aria-describedby="emailHelp"
                    value="{{ old('nama') }}"
                />
                @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                    name="email"
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    id="email"
                    aria-describedby="emailHelp"
                    value="{{ old('email') }}"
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
                    class="form-control "
                    id="password"
                    aria-describedby="emailHelp"
                    value="{{ old('password') }}"
                />
                
            </div>
            <div class="mb-3">
                <label for="nik" class="form-label">NIK</label>
                <input
                    name="nik"
                    type="number"
                    class="form-control @error('nik') is-invalid @enderror"
                    id="nik"
                    aria-describedby="emailHelp"
                    value="{{ old('nik') }}"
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
                    value="{{ old('alamat') }}"
                />
                @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="notelepon" class="form-label">No Telepon</label>
                <input
                    name="notelepon"
                    type="number"
                    class="form-control @error('notelepon') is-invalid @enderror"
                    id="notelepon"
                    aria-describedby="emailHelp"
                    value="{{ old('notelepon') }}"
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
                    value="{{ old('tanggalbekerja') }}"
                />
                @error('tanggalbekerja')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="foto" class="form-label">Foto</label>
                <img
                    class="img-preview img-fluid form-group col-sm-4 mx-auto"
                    style="display: none"
                />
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

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('pegawaiindex') }}" class="btn btn-secondary">Kembali</a>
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
</script>
<script>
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
