<?php

namespace App\Providers;

use App\Models\Pegawai;
use App\Models\Pelanggan;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        // Paginator::useBootstrap();

        // Menggunakan View Composer untuk mengirimkan data ke sidebar di berbagai layout
        View::composer('pointakses.*.main', function ($view) {

            $user = Auth::user();

            if ($user->role === 'admin') {
                $data = Pegawai::where('id_user', $user->id)->first();
            } else if ($user->role === 'user') {
                $data = Pelanggan::where('id_user', $user->id)->first();
            }else if($user->role === 'owner'){
                $data = Pegawai::where('id_user', $user->id)->first();

            }

            $view->with('data', $data);
        });

    }
}
