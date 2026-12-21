<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('ppdb_pendaftar')
            ->where('status', 'terverifikasi')
            ->update([
                'verif_kk' => 'sesuai',
                'verif_akta' => 'sesuai',
                'verif_foto' => 'sesuai',
            ]);
    }

    public function down(): void
    {
        // Data verifikasi lama tidak bisa dipulihkan.
    }
};
