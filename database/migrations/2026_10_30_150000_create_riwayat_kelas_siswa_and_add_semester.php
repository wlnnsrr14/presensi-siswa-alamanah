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
        if (!Schema::hasTable('riwayat_kelas_siswa')) {
            Schema::create('riwayat_kelas_siswa', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('siswa_id');
                $table->unsignedInteger('kelas_id');
                $table->string('tahun_akademik', 20);
                $table->enum('semester', ['Ganjil', 'Genap', 'Semua'])->default('Semua');
                $table->enum('status', ['aktif', 'lulus', 'tinggal'])->default('aktif');
                $table->timestamps();

                $table->foreign('siswa_id')->references('id')->on('siswa')->onDelete('cascade')->onUpdate('cascade');
                $table->foreign('kelas_id')->references('id')->on('kelas')->onDelete('cascade')->onUpdate('cascade');
                $table->index(['siswa_id', 'tahun_akademik']);
                $table->index(['kelas_id', 'tahun_akademik']);
            });
        }

        Schema::table('siswa', function (Blueprint $table) {
            if (!Schema::hasColumn('siswa', 'semester')) {
                $table->enum('semester', ['Ganjil', 'Genap', 'Semua'])->default('Ganjil')->after('tahun_akademik');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_kelas_siswa');

        Schema::table('siswa', function (Blueprint $table) {
            if (Schema::hasColumn('siswa', 'semester')) {
                $table->dropColumn('semester');
            }
        });
    }
};

