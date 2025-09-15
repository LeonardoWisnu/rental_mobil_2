@extends('pointakses.owner.layouts.main') 
@section('judul')
    Owner | Tambah Mobil
@endsection
@section('container')

<h1 class="text-center mb-4">Tambah Mobil</h1>

<div class="card mx-5">
    <!-- <div class="card-header"> 
    </div> -->
    <!-- /.card-header -->
    <!-- form start -->
    <form
        action="{{ route('mobiltambah') }}"
        method="post"
        enctype="multipart/form-data"
    > 
        @csrf

        <div class="card-body">
            <div class="form-group">
                <label for="nopol" class="form-label">Nomor Polisi</label>
                <input
                    name="nopol"
                    type="text"
                    class="form-control @error('nopol') is-invalid @enderror"
                    id="nopol"
                    
                    value="{{ old('nopol') }}"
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
                    
                    value="{{ old('warna') }}"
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
                    
                    value="{{ old('jenis') }}"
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
                    
                    value="{{ old('hargasewa') }}"
                />
                @error('hargasewa')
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
            <div class="form-group">
                <label for="status" class="form-label">Status</label>
                <select
                    name="status"
                    class="form-control select @error('status') is-invalid @enderror"
                    aria-label="Large select example"
                    
                >
                    <option value="1">Tersedia</option>
                    <option value="0">Tidak Tersedia</option>
                </select>
                @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('mobilindex') }}" type="button" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>

 

@endsection
@section('scripttambahan')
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