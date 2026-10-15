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
        Schema::create('kktp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tp_id')->unique()->constrained('tp')->cascadeOnDelete();
            $table->unsignedTinyInteger('ambang')->comment('0-100, ditetapkan guru');
            $table->text('perlu_bimbingan');
            $table->text('cukup');
            $table->text('baik');
            $table->text('sangat_baik');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kktp');
    }
};
