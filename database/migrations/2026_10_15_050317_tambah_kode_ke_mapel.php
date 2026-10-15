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
        Schema::table('mapel', function (Blueprint $table) {
            $table->string('kode', 20)->nullable()->unique()->after('id');
            $table->unique('nama');
        });

        $kode = [
            'Pendidikan Agama dan Budi Pekerti' => 'PAI',
            'Pendidikan Pancasila' => 'PP',
            'Bahasa Indonesia' => 'BIND',
            'Matematika' => 'MTK',
            'IPAS' => 'IPAS',
            'PJOK' => 'PJOK',
            'Seni dan Budaya' => 'SBDP',
            'Bahasa Inggris' => 'BING',
            'Koding dan Kecerdasan Artifisial' => 'KKA',
            'Muatan Lokal' => 'MULOK',
        ];

        foreach ($kode as $nama => $singkatan) {
            DB::table('mapel')->where('nama', $nama)->whereNull('kode')->update(['kode' => $singkatan]);
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `mapel` MODIFY `kode` VARCHAR(20) NOT NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mapel', function (Blueprint $table) {
            $table->dropUnique(['kode']);
            $table->dropUnique(['nama']);
            $table->dropColumn('kode');
        });
    }
};
