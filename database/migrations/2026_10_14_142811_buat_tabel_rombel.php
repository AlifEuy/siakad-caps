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
        Schema::create('rombel', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->unsignedTinyInteger('tingkat')->comment('1-6');
            $table->string('nama', 10)->comment('Contoh: 1A');
            $table->foreignId('wali_user_id')->constrained('users')->restrictOnDelete();
            $table->unsignedSmallInteger('kapasitas')->default(28);
            $table->timestamps();

            $table->unique(['tahun_ajaran_id', 'tingkat', 'nama']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rombel');
    }
};
