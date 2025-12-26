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
        Schema::create('rekam_medis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('janji_temu_id')->constrained();
            $table->foreignId('dokter_id')->constrained('dokters');
            $table->foreignId('pasien_id')->constrained('pasiens');
            $table->text('diagnosa');
            $table->text('tindakan');
            $table->text('catatan')->nullable();
            $table->date('tanggal_periksa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekam_medis');
    }
};
