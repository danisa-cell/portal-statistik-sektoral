<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
CREATE TABLE IF NOT EXISTS `ms_role` (
  `id_role` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_role` varchar(45) NOT NULL,
  `deskripsi` varchar(60) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_role`),
  UNIQUE KEY `nama_role_UNIQUE` (`nama_role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);

        DB::statement(<<<'SQL'
INSERT INTO `ms_role` (`nama_role`, `deskripsi`, `created_at`, `updated_at`)
VALUES
  ('SUPERADMIN', 'Admin BPS / Pembina Data & akses penuh', NOW(), NOW()),
  ('WALIDATA', 'Admin Diskominfo / Walidata & INDAH', NOW(), NOW()),
  ('PRODUSEN_DATA', 'Admin OPD / input & revisi metadata', NOW(), NOW())
ON DUPLICATE KEY UPDATE
  `deskripsi` = VALUES(`deskripsi`),
  `updated_at` = NOW()
SQL);

        DB::statement(<<<'SQL'
CREATE TABLE IF NOT EXISTS `ms_pengguna` (
  `id_pengguna` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_role` int(10) UNSIGNED NOT NULL,
  `id_opd` int(10) UNSIGNED DEFAULT NULL,
  `nip` varchar(18) NOT NULL,
  `nama` varchar(45) NOT NULL,
  `email` varchar(45) DEFAULT NULL,
  `no_whatsapp` varchar(15) DEFAULT NULL,
  `password` varchar(64) NOT NULL,
  `remember_token` varchar(60) DEFAULT NULL,
  `status` enum('Aktif','Tidak Aktif') NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `nip_UNIQUE` (`nip`),
  UNIQUE KEY `email_UNIQUE` (`email`),
  KEY `fk_ms_pengguna_ms_role_idx` (`id_role`),
  CONSTRAINT `fk_ms_pengguna_ms_role`
    FOREIGN KEY (`id_role`) REFERENCES `ms_role` (`id_role`)
    ON DELETE NO ACTION ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);

        if (Schema::hasTable('ms_pengguna') && ! Schema::hasColumn('ms_pengguna', 'id_opd')) {
            DB::statement('ALTER TABLE `ms_pengguna` ADD COLUMN `id_opd` int(10) UNSIGNED DEFAULT NULL AFTER `id_role`');
        }

        DB::statement(<<<'SQL'
CREATE TABLE IF NOT EXISTS `tr_log_audit` (
  `id_log` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengguna` int(10) UNSIGNED NOT NULL,
  `aksi` enum('Login','Logout','Create','Update','Delete','Export') NOT NULL,
  `tabel` varchar(64) DEFAULT NULL,
  `id_record` varchar(40) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_log`),
  KEY `fk_tr_log_audit_ms_pengguna_idx` (`id_pengguna`),
  CONSTRAINT `fk_tr_log_audit_ms_pengguna`
    FOREIGN KEY (`id_pengguna`) REFERENCES `ms_pengguna` (`id_pengguna`)
    ON DELETE NO ACTION ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS `tr_log_audit`');
        DB::statement('DROP TABLE IF EXISTS `ms_pengguna`');
        DB::statement('DROP TABLE IF EXISTS `ms_role`');
    }
};
