<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('prodi', function (Blueprint $table) {
            $table->string('kd_prodi', 2)->primary();
            $table->string('nama_prodi', 40);
            $table->string('kd_dosen', 6)->nullable();
            $table->foreign('kd_dosen')->references('kd_dosen')->on('dosen')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('prodi'); }
};
