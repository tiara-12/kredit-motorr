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
        Schema::create('motor', function (Blueprint $table) {
            $table->id();
            $table->string('nama_motor', 100)->nullable();
            $table->foreignId('id_jenis')->nullable()->constrained('jenis_motor')->nullOnDelete();
            $table->integer('harga_jual')->nullable();
            $table->text('deskripsi_motor')->nullable();
            $table->string('warna', 50)->nullable();
            $table->string('kapasitas_mesin', 10)->nullable();
            $table->string('tahun_produksi', 4)->nullable();
            $table->string('foto_1')->nullable();
            $table->string('foto_2')->nullable();
            $table->string('foto_3')->nullable();
            $table->integer('stok')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motor');
    }
};
