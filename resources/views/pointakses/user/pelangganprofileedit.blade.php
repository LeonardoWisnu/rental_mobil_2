@extends('pointakses.user.layouts.main') @section('judul') User | Edit Profile
@endsection @section('container')
<h1 class="text-center mb-4">Edit Profile</h1>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-8">
            <div class="card">
                <div class="card-body">
                    <form action="" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="id" class="form-label"
                                >ID Pelanggan</label
                            >
                            <input
                                name="id"
                                type="text"
                                class="form-control"
                                id="id"
                                value="{{ $pelanggan->id }}"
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
                                value="{{ old('nama', $pelanggan->nama) }}"
                            />
                            @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notelepon" class="form-label"
                                >No Telepon</label
                            >
                            <input
                                name="notelepon"
                                type="text"
                                class="form-control @error('notelepon') is-invalid @enderror"
                                id="notelepon"
                                value="{{ old('notelepon', $pelanggan->no_telepon) }}"
                            />
                            @error('notelepon')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label"
                                >Alamat</label
                            >
                            <input
                                name="alamat"
                                type="text"
                                class="form-control @error('alamat') is-invalid @enderror"
                                id="alamat"
                                value="{{ old('alamat', $pelanggan->alamat) }}"
                            />
                            @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto</label>
                            <input
                                type="hidden"
                                name="oldFoto"
                                value="{{ $pelanggan->foto }}"
                            />

                            @if ($pelanggan->foto) <img src={{ asset('storage/' . $pelanggan->foto) }}
                            class="img-preview img-fluid mb-3 col-sm-5 mx-auto
                            d-block"> @else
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

                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                        <a
                            type="button"
                            href="{{ route('pelangganprofile') }}"
                            class="btn btn-secondary btn-kembali"
                            >Kembali</a
                        >
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection @section('scripttambahan')
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
    crossorigin="anonymous"
></script>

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
