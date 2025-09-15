@extends('pointakses.user.layouts.main')
@section('judul')
    User | Home
@endsection
@section('container')
    <div class="container">
        <div class="row justify-content-start mb-3">
            <div class="col-12 col-md-auto">
                <form action="{{ route('homeuser') }}" method="get" class="card-title">
                    @csrf
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <label class="input-group-text" for="status">Pilih Berdasarkan</label>
                        </div>
                        <select class="custom-select" id="status" name="status" onchange="this.form.submit()">
                            <option value="semua" {{ isset($status) && $status == 'semua' ? 'selected' : '' }}>Semua
                            </option>
                            <option value="tersedia" {{ isset($status) && $status == 'tersedia' ? 'selected' : '' }}>
                                Tersedia</option>
                                <option value="murah" {{ isset($status) && $status == 'murah' ? 'selected' : '' }}>
                                Murah</option>
                                <option value="mahal" {{ isset($status) && $status == 'mahal' ? 'selected' : '' }}>
                                Mahal</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <div class="row gx-4 gx-lg-5 row-cols-1 row-cols-md-2 row-cols-xl-4 justify-content-center">
            @foreach ($data as $row)
                <div class="col mb-4">
                    <div class="card h-100">
                        <!-- Product image -->
                        <div class="m-3">
                        <img class="card-img-top img-preview img-fluid" src="{{ asset('storage/' . $row->foto) }}"
                            alt="Mobil" />
                        </div>
                        <!-- Product details -->
                        <div class="card-body p-1">
                            <div class="text-center">
                                <!-- Product name -->
                                <h5 class="fw-bold">{{ $row->jenis }}</h5>
                                <h6 class="fw-bold">No. Polisi : {{ $row->no_polisi }}</h6>
                                <!-- Product price -->
                                <h6 class="fw-bold" style="color: blue;">Rp.
                                    {{ number_format($row->harga_sewa, 0, ',', '.') }}</h6>
                            <div class="mt-4">
                                 @if ($row->status === 0)
                                    <span class="btn btn-danger" disabled>Tidak Tersedia</span>
                                @else
                                    <a href="{{ url('pesanmobil/' . $row->id) }}" class="btn btn-success">Rental</a>
                                @endif
                            </div>
                            
                            
                                </div>
                        </div>
                        
                        
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
