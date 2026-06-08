<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->string('nim', 9)->primary();
            $table->string('nama', 25);
            $table->string('alamat', 30)->nullable();
            $table->string('kd_prodi', 2)->nullable();
            $table->foreign('kd_prodi')->references('kd_prodi')->on('prodi')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('mahasiswa'); }
};
