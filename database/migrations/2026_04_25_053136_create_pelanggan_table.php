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
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan')->nullable();
            $table->string('email')->nullable();
            $table->string('password', 255)->nullable();
            $table->string('no_telp', 15)->nullable();
            $table->string('alamat_1')->nullable();
            $table->string('kota_1')->nullable();
            $table->string('provinsi_1')->nullable();
            $table->string('kodepos_1', 10)->nullable();
            $table->string('alamat_2')->nullable();
            $table->string('kota_2')->nullable();
            $table->string('provinsi_2')->nullable();
            $table->string('kodepos_2', 10)->nullable();
            $table->string('alamat_3')->nullable();
            $table->string('kota_3')->nullable();
            $table->string('provinsi_3')->nullable();
            $table->string('kodepos_3', 10)->nullable();
            $table->string('foto')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
