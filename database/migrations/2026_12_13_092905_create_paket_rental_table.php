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
        Schema::create('paket_rental', function (Blueprint $table) {
            $table->integer('id_paket', true);
            $table->string('nama_paket', 60);
            $table->string('durasi_sewa', 20);
            $table->string('ketentuan', 100);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_rental');
    }
};
