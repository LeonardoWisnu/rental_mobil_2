@extends('pointakses.admin.layouts.main') 
@section('judul')
    Admin | Daftar Pegawai
@endsection

@section('container')

<h1 class="text-center mb-4">Edit Data Pelanggan</h1>

<div class="card mx-5">
    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="id" class="form-label">ID Pelanggan</label>
                <input
                    name="id"
                    type="text"
                    class="form-control"
                    id="id"
                    aria-describedby="emailHelp"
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
                    aria-describedby="emailHelp" 
                    value="{{ old('nama', $pelanggan->nama) }}"

                    
                />
                @error('nama')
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
                    value="{{ old('nik',  $pelanggan->nik) }}"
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
                    value="{{ old('alamat', $pelanggan->alamat) }}"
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
                    value="{{ old('notelepon', $pelanggan->no_telepon) }}"
                />
                @error('notelepon')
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
                href="{{ route('pegawaipelangganindex') }}"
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

@endsection @section('scripttambahan') @endsection
