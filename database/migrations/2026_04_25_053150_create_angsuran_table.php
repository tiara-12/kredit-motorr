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
        Schema::create('angsuran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kredit')->nullable()->constrained('kredit')->nullOnDelete();
            $table->foreignId('id_metode_pembayaran')->constrained('metode_pembayaran')->cascadeOnDelete();
            $table->date('tanggal_bayar')->nullable();
            $table->integer('angsuran_ke')->nullable();
            $table->double('total_bayar')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('midtrans_id')->nullable();
            $table->string('biller_code')->nullable();
            $table->string('bill_key')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('angsuran');
    }
};
