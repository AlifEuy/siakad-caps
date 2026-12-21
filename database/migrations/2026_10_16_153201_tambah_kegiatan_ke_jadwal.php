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
        Schema::table('jadwal', function (Blueprint $table) {
            $table->string('kegiatan', 50)->nullable()->after('mapel_id');
        });

        DB::table('jadwal')->where('jenis', 'ngaji')->update(['jenis' => 'custom', 'kegiatan' => 'Ngaji']);
        DB::table('jadwal')->where('jenis', 'upacara')->update(['jenis' => 'custom', 'kegiatan' => 'Upacara']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal', function (Blueprint $table) {
            $table->dropColumn('kegiatan');
        });
    }
};
