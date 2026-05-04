<?php

use App\Enums\StatusPengiriman;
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
        Schema::create('pengiriman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kredit')->nullable()->constrained('kredit')->nullOnDelete();
            $table->foreignId('id_user_kurir')->nullable()->constrained('users')->nullOnDelete();
            $table->string('no_invoice')->nullable();
            $table->dateTime('tanggal_kirim')->nullable();
            $table->dateTime('tanggal_tiba')->nullable();
            $table->enum('status_kirim', StatusPengiriman::values())->default(StatusPengiriman::SEDANG_DIKIRIM->value);
            $table->string('nama_kurir', 30)->nullable();
            $table->string('telepon_kurir', 15)->nullable();
            $table->string('bukti_foto')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengiriman');
    }
};
