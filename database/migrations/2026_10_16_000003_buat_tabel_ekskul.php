<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ekskul', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jenis', 10)->default('pilihan');
            $table->foreignId('pembina_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        if (! DB::table('ekskul')->where('nama', 'Pramuka')->exists()) {
            DB::table('ekskul')->insert([
                'nama' => 'Pramuka',
                'jenis' => 'wajib',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ekskul');
    }
};
