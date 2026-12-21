<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ppdb_pendaftar', function (Blueprint $table) {
            $table->string('verif_kk', 20)->default('menunggu')->after('dok_foto');
            $table->string('verif_akta', 20)->default('menunggu')->after('verif_kk');
            $table->string('verif_foto', 20)->default('menunggu')->after('verif_akta');
            $table->text('catatan_kk')->nullable()->after('verif_foto');
            $table->text('catatan_akta')->nullable()->after('catatan_kk');
            $table->text('catatan_foto')->nullable()->after('catatan_akta');
        });
    }

    public function down(): void
    {
        Schema::table('ppdb_pendaftar', function (Blueprint $table) {
            $table->dropColumn([
                'verif_kk',
                'verif_akta',
                'verif_foto',
                'catatan_kk',
                'catatan_akta',
                'catatan_foto',
            ]);
        });
    }
};
