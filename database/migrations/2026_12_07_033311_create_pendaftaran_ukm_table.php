<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_ukm', function (Blueprint $table) {
            $table->id();
            $table->string('npm', 20);
            $table->foreignId('ukm_id')
                ->constrained('ukm')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('periode', 20);
            $table->text('alasan');
            $table->string('jabatan', 50)->default('Anggota');
            $table->enum('status', ['menunggu', 'diterima', 'ditolak', 'dibatalkan'])
                ->default('menunggu');
            $table->dateTime('tanggal_daftar')->useCurrent();
            $table->dateTime('tanggal_diputuskan')->nullable();
            $table->string('nomor_surat', 100)->nullable()->unique();
            $table->timestamps();

            $table->foreign('npm')
                ->references('npm')
                ->on('mahasiswa')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->unique(['npm', 'ukm_id', 'periode'], 'uq_mhs_ukm_periode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_ukm');
    }
};