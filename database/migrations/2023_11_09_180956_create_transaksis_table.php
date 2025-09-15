<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_mobil')->constrained('mobils')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('id_pegawai')->nullable()->constrained('pegawais')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('id_pelanggan')->constrained('pelanggans')->cascadeOnUpdate()->cascadeOnDelete();
            $table->datetime('tanggal_keluar');
            $table->datetime('tanggal_masuk');
            $table->double('total');
            $table->integer('status');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
