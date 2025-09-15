@extends('pointakses.user.layouts.main') 
@section('judul')
    User | Profile
@endsection
@section('container')

    <div class="row">
    <div class="col-lg-12">
        <!-- Profile Card -->
        <div class="card card-primary card-outline mt-2">
            <div class="card-body box-profile">
                <div class="card-body text-center mx-auto mb-3">
				@if ($pelanggan->foto)
				<img
					src="{{  asset('storage/' . $pelanggan->foto) }} "
					alt="fotoprofil"
					class="rounded-circle img-fluid border"
					style="width: 150px"
				/>
				@else
				<img
					src="{{ asset('/') }}img/defprofile.png"
					class="img-circle elevation-2"
					alt="User Image"
				/>

				@endif
				</div>
                <h3 class="profile-username text-center">{{ $pelanggan->nama }}</h3>
                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>ID Pelanggan</b> <span class="float-right">{{ $pelanggan->id }}</span>
                    </li>
					<li class="list-group-item">
                        <b>NIK</b> <span class="float-right">{{ $pelanggan->nik }}</span>
                    </li>
                    <li class="list-group-item">
                        <b>Email</b> <span class="float-right">{{ $user->email }}</span>
                    </li>
                    <li class="list-group-item">
                        <b>No. Telepon</b> <span class="float-right">{{ $pelanggan->no_telepon }}</span>
                    </li>
                    <li class="list-group-item">
                        <b>Alamat</b> <span class="float-right">{{ $pelanggan->alamat }}</span>
                    </li>
                </ul>
                <a href="{{ route('profileupdate', $pelanggan->id) }}" class="btn btn-success btn-block"><b>Edit Profile</b></a>
            </div>
        </div>
        
        <!-- Riwayat Transaksi Card -->
        <div class="card mt-5 mb-4">
            <div class="card-body">
                <h3>Riwayat Transaksi</h3>
                <table id="example2" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Jenis Mobil</th>
                            <th scope="col">Mulai Rental</th>
                            <th scope="col">Akhir Rental</th>
                            <th scope="col">Status</th>
                            <th scope="col">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $nomor = 1; @endphp 
                        @foreach ($history as $row)
                            <tr>
                                <th scope="row">{{ $nomor++ }}</th>
                                <td>{{ $jenis[$row->id_mobil] }}</td>
                                <td>{{ $row->tanggal_keluar }}</td>
                                <td>{{ $row->tanggal_masuk }}</td>
                                <td>
                                    @if($row->status == 0) Selesai 
                                    @elseif($row->status == 1) Proses 
                                    @else Status Tidak Valid @endif
                                </td>
                                <td>Rp. {{ number_format($row->total, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection