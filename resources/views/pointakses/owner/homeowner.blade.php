@extends('pointakses.owner.layouts.main') 

@section('judul')
    Owner | Home
@endsection

@section('container')

<section class="content">
    <div class="container-fluid">
        <div class="row mt-3">
            <div class="col-lg-3 col-6">
                <!-- small card -->
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $totalPegawai }}</h3>

                        <p>Pegawai</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <a href="{{ route('pegawaiindex') }}" class="small-box-footer">
                        Info lebih lanjut <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-6">
                <!-- small card -->
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $totalMobil }}</h3>

                        <p>Mobil</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <a href="{{ route('mobilindex') }}" class="small-box-footer">
                        Info lebih lanjut <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <!-- ./col -->

            <div class="col-lg-3 col-6">
                <!-- small card -->
                <div class="small-box bg-warning">
                    <div class="inner ">
                        <h3 >{{ $totalPelanggan }}</h3>

                        <p>Pelanggan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <a href="#" class="small-box-footer">
                        <i style="opacity: 0%;">icon</i>
                         
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>Rp {{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
 
                <p>Pendapatan Bulan Ini</p>
              </div>
              <div class="icon">
                <i class="fas fa-dollar-sign"></i>

              </div>
              <a href="{{ route('laporan') }}" class="small-box-footer">Info lebih lanjut <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>


            <!-- ./col -->
        </div>

 
    </div>

</section>
@endsection
