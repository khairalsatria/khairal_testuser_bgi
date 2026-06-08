<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('dosen', function (Blueprint $table) {
            $table->string('kd_dosen', 6)->primary();
            $table->string('nama_dosen', 40);
            $table->string('alamat', 40)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('dosen'); }
};
