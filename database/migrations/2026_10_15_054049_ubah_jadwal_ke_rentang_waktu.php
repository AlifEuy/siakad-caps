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
        $indeks = array_column(Schema::getIndexes('jadwal'), 'name');
        $fk = array_column(Schema::getForeignKeys('jadwal'), 'name');

        if (in_array('jadwal_slot_rombel_unique', $indeks, true)) {
            if (in_array('jadwal_rombel_id_foreign', $fk, true)) {
                Schema::table('jadwal', function (Blueprint $table) {
                    $table->dropForeign(['rombel_id']);
                });
            }
            Schema::table('jadwal', function (Blueprint $table) {
                $table->dropUnique('jadwal_slot_rombel_unique');
            });
        }

        if (in_array('jadwal_slot_pengajar_unique', $indeks, true)) {
            if (in_array('jadwal_pengajar_user_id_foreign', $fk, true)) {
                Schema::table('jadwal', function (Blueprint $table) {
                    $table->dropForeign(['pengajar_user_id']);
                });
            }
            if (! in_array('jadwal_tahun_ajaran_id_index', $indeks, true)) {
                Schema::table('jadwal', function (Blueprint $table) {
                    $table->index('tahun_ajaran_id', 'jadwal_tahun_ajaran_id_index');
                });
            }
            Schema::table('jadwal', function (Blueprint $table) {
                $table->dropUnique('jadwal_slot_pengajar_unique');
            });
        }

        if (! in_array('jadwal_pengajar_user_id_foreign', array_column(Schema::getForeignKeys('jadwal'), 'name'), true)) {
            Schema::table('jadwal', function (Blueprint $table) {
                $table->foreign('pengajar_user_id')->references('id')->on('users')->restrictOnDelete();
            });
        }

        if (! Schema::hasColumn('jadwal', 'jam_mulai')) {
            Schema::table('jadwal', function (Blueprint $table) {
                $table->dropColumn('jam_ke');
                $table->time('jam_mulai')->after('hari');
                $table->time('jam_selesai')->after('jam_mulai');
                $table->string('jenis', 20)->default('mapel')->after('jam_selesai');
                $table->foreignId('mapel_id')->nullable()->change();
                $table->foreignId('pengajar_user_id')->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal', function (Blueprint $table) {
            $table->dropColumn(['jam_mulai', 'jam_selesai', 'jenis']);
            $table->unsignedTinyInteger('jam_ke')->after('hari');
            $table->unique(['tahun_ajaran_id', 'rombel_id', 'hari', 'jam_ke'], 'jadwal_slot_rombel_unique');
            $table->unique(['tahun_ajaran_id', 'pengajar_user_id', 'hari', 'jam_ke'], 'jadwal_slot_pengajar_unique');
        });
    }
};
