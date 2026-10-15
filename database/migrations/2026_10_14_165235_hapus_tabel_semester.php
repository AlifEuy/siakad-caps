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
        foreach (DB::table('semester')->orderBy('id')->get() as $semester) {
            $tahun = DB::table('tahun_ajaran')->where('id', $semester->tahun_ajaran_id)->first();

            if (! $tahun) {
                continue;
            }

            DB::table('tahun_ajaran')->insert([
                'nama' => $tahun->nama,
                'semester' => $semester->nama,
                'aktif' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::dropIfExists('semester');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('semester', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->string('nama', 10);
            $table->boolean('aktif')->default(false);
            $table->timestamps();

            $table->unique(['tahun_ajaran_id', 'nama']);
        });
    }
};
