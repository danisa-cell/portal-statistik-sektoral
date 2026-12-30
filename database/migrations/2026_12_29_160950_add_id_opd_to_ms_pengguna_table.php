<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ms_pengguna')) {
            return;
        }

        Schema::table('ms_pengguna', function (Blueprint $table) {
            if (! Schema::hasColumn('ms_pengguna', 'id_opd')) {
                $table->unsignedInteger('id_opd')->nullable()->after('id_role');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('ms_pengguna')) {
            return;
        }

        Schema::table('ms_pengguna', function (Blueprint $table) {
            if (Schema::hasColumn('ms_pengguna', 'id_opd')) {
                $table->dropColumn('id_opd');
            }
        });
    }
};
