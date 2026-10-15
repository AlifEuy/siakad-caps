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
        Schema::create('ppdb_pendaftar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('ppdb_periode')->cascadeOnDelete();
            $table->string('no_registrasi', 30)->nullable()->unique();
            $table->string('jalur', 20)->comment('zonasi|afirmasi|pindah');
            $table->string('nama');
            $table->string('nik', 16);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('jk', 1);
            $table->string('agama', 30);
            $table->unsignedInteger('jarak_meter')->nullable();
            $table->text('alamat');
            $table->string('ortu_nama')->nullable();
            $table->string('ortu_nik', 16)->nullable();
            $table->string('ortu_pekerjaan')->nullable();
            $table->string('ortu_kontak', 30)->nullable();
            $table->text('ortu_alamat')->nullable();
            $table->string('dok_kk')->nullable();
            $table->string('dok_akta')->nullable();
            $table->string('dok_foto')->nullable();
            $table->string('status', 25)->default('draf')->comment('draf|menunggu_verifikasi|terverifikasi|lolos|cadangan|ditolak|daftar_ulang');
            $table->text('catatan_verifikasi')->nullable();
            $table->foreignId('siswa_id')->nullable()->constrained('siswa')->nullOnDelete();
            $table->timestamps();

            $table->unique(['periode_id', 'nik']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppdb_pendaftar');
    }
};
