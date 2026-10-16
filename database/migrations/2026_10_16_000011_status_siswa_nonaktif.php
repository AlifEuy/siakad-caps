<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('siswa')->whereIn('status', ['pindah', 'keluar'])->update(['status' => 'nonaktif']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {}
};
