<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ms_periode_metadata')) {
            return;
        }

        Schema::create('ms_periode_metadata', function (Blueprint $table) {
            $table->increments('id_periode');
            $table->string('kode_periode', 20)->unique();
            $table->year('tahun');
            $table->string('nama_periode', 25);

            $table->date('tgl_mulai_opd')->nullable();
            $table->date('tgl_tenggat_opd')->nullable();
            $table->date('tgl_tenggat_bps')->nullable();
            $table->date('tgl_tenggat_indah')->nullable();

            $table->unsignedTinyInteger('toleransi_hari')->default(0);
            $table->boolean('auto_lock')->default(true);
            $table->string('status', 20)->default('draft');
            $table->boolean('aktif')->default(true);

            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();

            $table->index(['tahun', 'status'], 'idx_periode_tahun_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ms_periode_metadata');
    }
};
