<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_rapor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finalisasi_rapor_id')->constrained('finalisasi_rapor')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->json('data');
            $table->timestamps();
            $table->unique(['finalisasi_rapor_id', 'siswa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_rapor');
    }
};
