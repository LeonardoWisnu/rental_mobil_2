@extends('pointakses.owner.layouts.main') 
@section('judul')
    Owner | Edit Mobil
@endsection
@section('container')

<h1 class="text-center mb-4">Edit Data Mobil</h1>

<div class="card mx-5">
    <form
        action="{{ route('mobiledit', $mobil) }}"
        method="post"
        enctype="multipart/form-data"
    >
        {{-- route('mobiledit', $mobil->id) }} --}}
        {{-- wajib csrf untuk form, security --}}
        @csrf

        <div class="card-body">
            <div class="form-group">
                <label for="id" class="form-label">ID Mobil</label>
                <input
                    name="id"
                    type="text"
                    class="form-control"
                    id="id"
                    value="{{ $mobil->id }}"
                    @required(true)
                    @readonly(true)
                />
            </div>

            <div class="form-group">
                <label for="nopol" class="form-label">Nomor Polisi</label>
                <input
                    name="nopol"
                    type="text"
                    class="form-control @error('nopol') is-invalid @enderror"
                    id="nopol"
                    value="{{ old('nopol', $mobil->no_polisi) }}"
                />
                @error('nopol')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="warna" class="form-label">Warna</label>
                <input
                    name="warna"
                    type="text"
                    class="form-control @error('warna') is-invalid @enderror"
                    id="warna"
                    value="{{ old('warna', $mobil->warna) }}"
                />
                @error('warna')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="jenis" class="form-label">Jenis</label>
                <input
                    name="jenis"
                    type="text"
                    class="form-control @error('jenis') is-invalid @enderror"
                    id="jenis"
                    value="{{ old('jenis', $mobil->jenis) }}"
                />
                @error('jenis')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="hargasewa" class="form-label">Harga Sewa</label>
                <input
                    name="hargasewa"
                    type="number"
                    class="form-control @error('hargasewa') is-invalid @enderror"
                    id="hargasewa"
                    value="{{ old('hargasewa', $mobil->harga_sewa) }}"
                />
                @error('hargasewa')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="foto" class="form-label">Foto</label>
                <input
                    type="hidden"
                    name="oldFoto"
                    value="{{ $mobil->foto }}"
                />

                @if ($mobil->foto) <img src={{ asset('storage/'. $mobil->foto) }}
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

            <div class="form-group">
                <label for="status" class="form-label">Status</label>
                <select
                    name="status"
                    class="form-control select"
                    aria-label="Large select example"
                >
                    <option value="1" {{ $mobil->
                        status == 1 ? 'selected' : '' }}>Tersedia
                    </option>
                    <option value="0" {{ $mobil->
                        status == 0 ? 'selected' : '' }}>Tidak Tersedia
                    </option>
                </select>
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
                href="{{ route('mobilindex') }}"
                type="button"
                class="btn btn-secondary"
                >Kembali</a
            >
        </div>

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

@endsection
