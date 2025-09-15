<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mobils', function (Blueprint $table) {
            $table->id();
            $table->string('no_polisi');
            $table->string('warna');
            $table->string('jenis');
            $table->double('harga_sewa');
            $table->string('foto')->nullable();
            $table->integer('status');
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
        Schema::dropIfExists('mobils');
        // Storage::deleteDirectory('public/foto-mobil');
        // Hapus seluruh file di folder storage/foto-mobil
    }
};
