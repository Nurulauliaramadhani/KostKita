<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penghuni_id')->constrained('penghunis')->cascadeOnDelete();
            $table->date('periode');                      // selalu tanggal 1 pada bulan terkait
            $table->date('tanggal_bayar')->nullable();
            $table->unsignedInteger('jumlah_bayar');
            $table->string('status_pembayaran', 20)->default('Belum Lunas'); // Lunas | Belum Lunas
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
