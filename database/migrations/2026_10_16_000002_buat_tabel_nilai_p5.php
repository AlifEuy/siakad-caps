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
        Schema::create('nilai_p5', function (Blueprint $table) {
            $table->id();
            $table->foreignId('projek_id')->constrained('projek_p5')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->string('predikat', 10)->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->unique(['projek_id', 'siswa_id']);
            $table->index(['siswa_id', 'projek_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_p5');
    }
};
