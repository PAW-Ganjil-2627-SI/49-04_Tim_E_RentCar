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
        Schema::create('armada_kendaraan', function (Blueprint $table) {
            $table->integer('id_kendaraan', true);
            $table->string('nomor_plat', 20);
            $table->string('merk', 100);
            $table->integer('tahun_pembuatan');
            $table->string('transmisi', 20);
            $table->string('status', 30);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('armada_kendaraan');
    }
};
