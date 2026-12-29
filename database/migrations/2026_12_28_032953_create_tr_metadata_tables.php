<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('ms_opd')) {
            Schema::create('ms_opd', function (Blueprint $table) {
                $table->bigIncrements('id_opd');
                $table->string('kode_opd', 30)->unique();
                $table->string('nama_opd', 150);
                $table->string('email_opd', 120)->nullable();
                $table->string('narahubung', 100)->nullable();
                $table->string('no_wa', 25)->nullable();
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diperbarui_pada')->nullable();
            });
        }

        if (!Schema::hasTable('tr_pengajuan_metadata')) {
            Schema::create('tr_pengajuan_metadata', function (Blueprint $table) {
                $table->bigIncrements('id_pengajuan');
                $table->unsignedBigInteger('id_opd');
                $table->smallInteger('tahun')->default(2026);
                $table->unsignedInteger('versi')->default(1);
                $table->string('status', 30)->default('DRAFT');
                $table->timestamp('dikunci_pada')->nullable();
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diperbarui_pada')->nullable();

                $table->foreign('id_opd', 'fk_pengajuan_opd')
                    ->references('id_opd')
                    ->on('ms_opd')
                    ->onUpdate('cascade')
                    ->onDelete('restrict');
            });
        }

        if (!Schema::hasTable('tr_ms_kegiatan')) {
            Schema::create('tr_ms_kegiatan', function (Blueprint $table) {
                $table->bigIncrements('id_ms_kegiatan');
                $table->unsignedBigInteger('id_pengajuan')->unique();
                $table->string('judul_kegiatan', 255)->nullable();
                $table->string('kode_kegiatan_petugas', 50)->nullable();
                $table->date('jadwal_mulai')->nullable();
                $table->date('jadwal_selesai')->nullable();
                $table->text('latar_belakang')->nullable();
                $table->text('tujuan_kegiatan')->nullable();
                $table->longText('detail_blok_json')->nullable();
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diperbarui_pada')->nullable();

                $table->foreign('id_pengajuan', 'fk_ms_kegiatan_pengajuan')
                    ->references('id_pengajuan')
                    ->on('tr_pengajuan_metadata')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('tr_ms_variabel')) {
            Schema::create('tr_ms_variabel', function (Blueprint $table) {
                $table->bigIncrements('id_ms_variabel');
                $table->unsignedBigInteger('id_pengajuan');
                $table->unsignedSmallInteger('nomor_variabel')->default(1);
                $table->string('nama_variabel', 200);
                $table->string('alias', 100)->nullable();
                $table->text('konsep')->nullable();
                $table->text('definisi')->nullable();
                $table->text('referensi_pemilihan')->nullable();
                $table->string('referensi_waktu', 150)->nullable();
                $table->string('tipe_data', 60)->nullable();
                $table->text('klasifikasi_isian')->nullable();
                $table->text('aturan_validasi')->nullable();
                $table->text('kalimat_pertanyaan')->nullable();
                $table->unsignedTinyInteger('akses_umum')->default(1);
                $table->string('kode_sdsn', 50)->nullable();
                $table->boolean('sesuai_sdsn')->default(false);
                $table->string('berkas_dasar', 255)->nullable();
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diperbarui_pada')->nullable();

                $table->foreign('id_pengajuan', 'fk_ms_variabel_pengajuan')
                    ->references('id_pengajuan')
                    ->on('tr_pengajuan_metadata')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('tr_ms_indikator')) {
            Schema::create('tr_ms_indikator', function (Blueprint $table) {
                $table->bigIncrements('id_ms_indikator');
                $table->unsignedBigInteger('id_pengajuan');
                $table->unsignedSmallInteger('nomor_indikator')->default(1);
                $table->string('nama_indikator', 200);
                $table->text('konsep')->nullable();
                $table->text('definisi')->nullable();
                $table->text('interpretasi')->nullable();
                $table->text('metode_rumus')->nullable();
                $table->string('ukuran', 120)->nullable();
                $table->string('satuan', 80)->nullable();
                $table->text('klasifikasi_penyajian')->nullable();
                $table->unsignedTinyInteger('komposit')->default(2);
                $table->string('indikator_pembangunan', 200)->nullable();
                $table->string('variabel_pembangunan', 200)->nullable();
                $table->string('level_estimasi', 120)->nullable();
                $table->string('kode_kegiatan_kol14', 50)->nullable();
                $table->unsignedTinyInteger('akses_umum')->default(1);
                $table->string('publikasi_nama', 200)->nullable();
                $table->string('publikasi_kode_keg', 50)->nullable();
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diperbarui_pada')->nullable();

                $table->foreign('id_pengajuan', 'fk_ms_indikator_pengajuan')
                    ->references('id_pengajuan')
                    ->on('tr_pengajuan_metadata')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
            });
        }

        // Data awal agar /metadata/1 langsung bisa dibuka
        if (!DB::table('ms_opd')->where('id_opd', 1)->exists()) {
            DB::table('ms_opd')->insert([
                'id_opd'          => 1,
                'kode_opd'        => 'OPD-01',
                'nama_opd'        => 'Dinas Lingkungan Hidup Kota Madiun',
                'dibuat_pada'     => now(),
                'diperbarui_pada' => now(),
            ]);
        }

        if (!DB::table('tr_pengajuan_metadata')->where('id_pengajuan', 1)->exists()) {
            DB::table('tr_pengajuan_metadata')->insert([
                'id_pengajuan'    => 1,
                'id_opd'          => 1,
                'tahun'           => 2026,
                'versi'           => 1,
                'status'          => 'DRAFT',
                'dibuat_pada'     => now(),
                'diperbarui_pada' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tr_ms_indikator');
        Schema::dropIfExists('tr_ms_variabel');
        Schema::dropIfExists('tr_ms_kegiatan');
        Schema::dropIfExists('tr_pengajuan_metadata');
    }
};
