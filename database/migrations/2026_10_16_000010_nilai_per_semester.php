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
        if (! Schema::hasColumn('nilai', 'tahun_ajaran_id')) {
            Schema::table('nilai', function (Blueprint $table) {
                $table->foreignId('tahun_ajaran_id')->nullable()->after('siswa_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            });
        }

        DB::statement('UPDATE nilai SET tahun_ajaran_id = (SELECT rombel.tahun_ajaran_id FROM siswa JOIN rombel ON rombel.id = siswa.rombel_id WHERE siswa.id = nilai.siswa_id) WHERE tahun_ajaran_id IS NULL');

        $indeks = array_column(Schema::getIndexes('nilai'), 'name');

        Schema::table('nilai', function (Blueprint $table) use ($indeks) {
            if (! in_array('nilai_tp_id_siswa_id_tahun_ajaran_id_unique', $indeks, true)) {
                $table->unique(['tp_id', 'siswa_id', 'tahun_ajaran_id']);
            }

            if (! in_array('nilai_siswa_id_tp_id_index', $indeks, true)) {
                $table->index(['siswa_id', 'tp_id']);
            }

            if (in_array('nilai_tp_id_siswa_id_unique', $indeks, true)) {
                $table->dropUnique(['tp_id', 'siswa_id']);
            }
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `nilai` MODIFY `tahun_ajaran_id` BIGINT UNSIGNED NOT NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nilai', function (Blueprint $table) {
            $table->dropUnique(['tp_id', 'siswa_id', 'tahun_ajaran_id']);
            $table->dropIndex(['siswa_id', 'tp_id']);
            $table->unique(['tp_id', 'siswa_id']);
            $table->dropColumn('tahun_ajaran_id');
        });
    }
};
