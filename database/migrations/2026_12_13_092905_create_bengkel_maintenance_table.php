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
        Schema::create('bengkel_maintenance', function (Blueprint $table) {
            $table->string('nama_bengkel', 100);
            $table->integer('id_bengkel', true);
            $table->text('lokasi')->nullable();
            $table->string('kontak', 20)->nullable();
            $table->string('jenis_layanan', 100)->nullable();
            $table->string('aksi', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bengkel_maintenance');
    }
};
