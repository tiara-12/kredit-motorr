<?php

use App\Enums\StatusPengajuan;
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
        Schema::create('pengajuan_kredit', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_pengajuan')->nullable();
            $table->foreignId('id_pelanggan')->nullable()->constrained('pelanggan')->nullOnDelete();
            $table->foreignId('id_motor')->nullable()->constrained('motor')->nullOnDelete();
            $table->integer('harga_cash')->nullable();
            $table->integer('dp')->nullable();
            $table->foreignId('id_jenis_cicilan')->nullable()->constrained('jenis_cicilan')->nullOnDelete();
            $table->double('harga_kredit')->nullable();
            $table->foreignId('id_asuransi')->nullable()->constrained('asuransi')->nullOnDelete();
            $table->double('biaya_asuransi_per_bulan')->nullable();
            $table->double('cicilan_per_bulan')->nullable();
            $table->string('url_kk')->nullable();
            $table->string('url_ktp')->nullable();
            $table->string('url_npwp')->nullable();
            $table->string('url_slip_gaji')->nullable();
            $table->string('url_foto')->nullable();
            $table->enum('status_pengajuan', StatusPengajuan::values())->default(StatusPengajuan::MENUNGGU_KONFIRMASI->value);
            $table->string('keterangan_status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_kredit');
    }
};
