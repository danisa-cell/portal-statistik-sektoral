<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ms_opd')) {
            return;
        }

        Schema::create('ms_opd', function (Blueprint $table) {
            $table->increments('id_opd'); // PK
            $table->string('kode_opd', 20)->unique();
            $table->string('nama_opd', 90);
            $table->string('alamat_opd', 120)->nullable();
            $table->string('telepon_opd', 20)->nullable();
            $table->string('email_opd', 80)->nullable();

            $table->string('narahubung_nama', 60)->nullable();
            $table->string('narahubung_jabatan', 60)->nullable();
            $table->string('narahubung_wa', 20)->nullable();
            $table->string('narahubung_email', 80)->nullable();

            $table->string('tim_pembina_bps', 50)->nullable();
            $table->string('pembina_bps_nama', 60)->nullable();
            $table->char('pembina_bps_nip', 18)->nullable();
            $table->string('pembina_bps_wa', 20)->nullable();

            // Opsional FK jika tabel ms_pengguna sudah ada
            $table->unsignedInteger('id_user_admin')->nullable()->index();

            $table->boolean('aktif')->default(true);
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();

            $table->index(['aktif', 'tim_pembina_bps'], 'idx_ms_opd_aktif_tim');

            if (Schema::hasTable('ms_pengguna')) {
                $table->foreign('id_user_admin', 'fk_ms_opd_ms_pengguna')
                    ->references('id_pengguna')
                    ->on('ms_pengguna')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ms_opd');
    }
};
