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
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->foreignId('rombel_id')->constrained('rombel')->cascadeOnDelete();
            $table->string('hari', 10);
            $table->unsignedTinyInteger('jam_ke');
            $table->foreignId('mapel_id')->constrained('mapel')->restrictOnDelete();
            $table->foreignId('pengajar_user_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['tahun_ajaran_id', 'rombel_id', 'hari', 'jam_ke'], 'jadwal_slot_rombel_unique');
            $table->unique(['tahun_ajaran_id', 'pengajar_user_id', 'hari', 'jam_ke'], 'jadwal_slot_pengajar_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
