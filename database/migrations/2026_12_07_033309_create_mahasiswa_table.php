<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->string('npm', 20)->primary();
            $table->string('nama', 120);
            $table->foreignId('prodi_id')
                ->constrained('prodi')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('kelas', 30);
            $table->string('email', 120)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};