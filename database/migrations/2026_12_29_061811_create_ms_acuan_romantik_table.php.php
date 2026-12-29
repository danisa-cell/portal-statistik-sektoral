<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ms_acuan_romantik')) {
            Schema::table('ms_acuan_romantik', function (Blueprint $table) {
                if (! Schema::hasColumn('ms_acuan_romantik', 'file_pdf')) {
                    $table->string('file_pdf', 100)->nullable()->after('link_dokumen');
                }
            });
            return;
        }

        Schema::create('ms_acuan_romantik', function (Blueprint $table) {
            $table->increments('id_romantik');
            $table->string('kode_romantik', 30)->unique();
            $table->year('tahun')->nullable();
            $table->string('judul_kegiatan', 150);
            $table->string('instansi_opd', 120)->nullable();
            $table->string('status_rekomendasi', 30)->default('Terdaftar');
            $table->string('link_dokumen', 100)->nullable();
            $table->string('file_pdf', 100)->nullable();
            $table->text('catatan')->nullable();
            $table->boolean('aktif')->default(true);

            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();

            $table->index(['tahun', 'status_rekomendasi'], 'idx_romantik_tahun_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ms_acuan_romantik');
    }
};
