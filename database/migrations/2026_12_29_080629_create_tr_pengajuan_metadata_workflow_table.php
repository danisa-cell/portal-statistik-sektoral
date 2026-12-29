<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tr_pengajuan_metadata')) {
            return;
        }

        Schema::table('tr_pengajuan_metadata', function (Blueprint $table) {
            if (! Schema::hasColumn('tr_pengajuan_metadata', 'status_verifikasi')) {
                $table->string('status_verifikasi', 30)->default('menunggu');
            }
            if (! Schema::hasColumn('tr_pengajuan_metadata', 'catatan_revisi')) {
                $table->text('catatan_revisi')->nullable();
            }
            if (! Schema::hasColumn('tr_pengajuan_metadata', 'diperiksa_oleh')) {
                $table->unsignedBigInteger('diperiksa_oleh')->nullable();
            }
            if (! Schema::hasColumn('tr_pengajuan_metadata', 'diperiksa_pada')) {
                $table->timestamp('diperiksa_pada')->nullable();
            }
            if (! Schema::hasColumn('tr_pengajuan_metadata', 'status_indah')) {
                $table->string('status_indah', 30)->default('belum_entry');
            }
            if (! Schema::hasColumn('tr_pengajuan_metadata', 'id_indah_referensi')) {
                $table->string('id_indah_referensi', 60)->nullable();
            }
            if (! Schema::hasColumn('tr_pengajuan_metadata', 'catatan_indah')) {
                $table->text('catatan_indah')->nullable();
            }
            if (! Schema::hasColumn('tr_pengajuan_metadata', 'tanggal_entry_indah')) {
                $table->timestamp('tanggal_entry_indah')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('tr_pengajuan_metadata')) {
            return;
        }

        Schema::table('tr_pengajuan_metadata', function (Blueprint $table) {
            foreach ([
                'status_verifikasi',
                'catatan_revisi',
                'diperiksa_oleh',
                'diperiksa_pada',
                'status_indah',
                'id_indah_referensi',
                'catatan_indah',
                'tanggal_entry_indah',
            ] as $col) {
                if (Schema::hasColumn('tr_pengajuan_metadata', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
