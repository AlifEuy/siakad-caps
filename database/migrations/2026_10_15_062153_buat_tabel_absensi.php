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
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rombel_id')->constrained('rombel')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('status', 10)->default('hadir')->comment('hadir|izin|sakit|alpa');
            $table->string('catatan')->nullable();
            $table->string('bukti_path')->nullable();
            $table->boolean('terverifikasi')->default(false);
            $table->timestamps();

            $table->unique(['rombel_id', 'siswa_id', 'tanggal']);
            $table->index(['rombel_id', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
