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
        Schema::create('tp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mapel_id')->constrained('mapel')->cascadeOnDelete();
            $table->string('fase', 1)->comment('A|B|C');
            $table->unsignedSmallInteger('urutan')->default(1);
            $table->text('kompetensi');
            $table->text('lingkup_materi')->nullable();
            $table->timestamps();

            $table->index(['mapel_id', 'fase']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tp');
    }
};
