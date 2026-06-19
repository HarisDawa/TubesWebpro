-- Smart Traffic Finder - Satu-satunya file database
-- Buat/pilih database terlebih dahulu, lalu import file ini.
-- Aman digunakan untuk instalasi baru maupun pembaruan database lama.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `telepon` VARCHAR(20) DEFAULT '-',
  `lokasi` VARCHAR(100) DEFAULT '-',
  `status` VARCHAR(100) DEFAULT 'Pengguna Aktif',
  `role` ENUM('user','admin','dishub') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `laporan` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `pelapor_id` INT(11) DEFAULT NULL,
  `nama_pelapor` VARCHAR(100) NOT NULL,
  `lokasi` VARCHAR(255) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `foto` VARCHAR(255) NOT NULL DEFAULT '',
  `waktu_laporan` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status_verifikasi` ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `verified_by` VARCHAR(100) DEFAULT NULL,
  `verified_at` DATETIME DEFAULT NULL,
  `catatan_admin` TEXT DEFAULT NULL,
  `kondisi_jalan` ENUM('belum_dicek','dalam_penanganan','aman') NOT NULL DEFAULT 'belum_dicek',
  PRIMARY KEY (`id`),
  KEY `idx_laporan_waktu` (`waktu_laporan`),
  KEY `idx_laporan_pelapor_id` (`pelapor_id`),
  KEY `idx_laporan_pelapor` (`nama_pelapor`),
  KEY `idx_laporan_status` (`status_verifikasi`),
  CONSTRAINT `fk_laporan_pelapor`
    FOREIGN KEY (`pelapor_id`) REFERENCES `users` (`id`)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Lengkapi struktur apabila file ini diimpor ke database versi lama.
ALTER TABLE `users`
  ADD COLUMN IF NOT EXISTS `role` ENUM('user','admin','dishub') NOT NULL DEFAULT 'user' AFTER `status`;

ALTER TABLE `users`
  MODIFY `role` ENUM('user','admin','dishub') NOT NULL DEFAULT 'user';

ALTER TABLE `laporan`
  ADD COLUMN IF NOT EXISTS `pelapor_id` INT(11) DEFAULT NULL AFTER `id`,
  ADD COLUMN IF NOT EXISTS `status_verifikasi` ENUM('pending','verified','rejected') NOT NULL DEFAULT 'verified' AFTER `waktu_laporan`,
  ADD COLUMN IF NOT EXISTS `verified_by` VARCHAR(100) DEFAULT NULL AFTER `status_verifikasi`,
  ADD COLUMN IF NOT EXISTS `verified_at` DATETIME DEFAULT NULL AFTER `verified_by`,
  ADD COLUMN IF NOT EXISTS `catatan_admin` TEXT DEFAULT NULL AFTER `verified_at`,
  ADD COLUMN IF NOT EXISTS `kondisi_jalan` ENUM('belum_dicek','dalam_penanganan','aman') NOT NULL DEFAULT 'belum_dicek' AFTER `catatan_admin`;

UPDATE `laporan` AS `l`
INNER JOIN (
  SELECT `nama_lengkap`, MIN(`id`) AS `id`
  FROM `users`
  GROUP BY `nama_lengkap`
  HAVING COUNT(*) = 1
) AS `u` ON `u`.`nama_lengkap` = `l`.`nama_pelapor`
SET `l`.`pelapor_id` = `u`.`id`
WHERE `l`.`pelapor_id` IS NULL;

ALTER TABLE `laporan`
  MODIFY `status_verifikasi` ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  ADD INDEX IF NOT EXISTS `idx_laporan_pelapor_id` (`pelapor_id`),
  ADD INDEX IF NOT EXISTS `idx_laporan_status` (`status_verifikasi`);

SET @fk_laporan_pelapor_exists = (
  SELECT COUNT(*)
  FROM `information_schema`.`TABLE_CONSTRAINTS`
  WHERE `CONSTRAINT_SCHEMA` = DATABASE()
    AND `TABLE_NAME` = 'laporan'
    AND `CONSTRAINT_NAME` = 'fk_laporan_pelapor'
);
SET @fk_laporan_pelapor_sql = IF(
  @fk_laporan_pelapor_exists = 0,
  'ALTER TABLE `laporan` ADD CONSTRAINT `fk_laporan_pelapor` FOREIGN KEY (`pelapor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL',
  'SELECT 1'
);
PREPARE fk_laporan_pelapor_statement FROM @fk_laporan_pelapor_sql;
EXECUTE fk_laporan_pelapor_statement;
DEALLOCATE PREPARE fk_laporan_pelapor_statement;

CREATE TABLE IF NOT EXISTS `messages` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `sender` VARCHAR(100) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_messages_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `likes` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `laporan_id` INT(11) NOT NULL,
  `user_nama` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_likes_laporan_user` (`laporan_id`, `user_nama`),
  KEY `idx_likes_laporan` (`laporan_id`),
  CONSTRAINT `fk_likes_laporan`
    FOREIGN KEY (`laporan_id`) REFERENCES `laporan` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `comments` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `laporan_id` INT(11) NOT NULL,
  `user_nama` VARCHAR(100) NOT NULL,
  `komentar` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_comments_laporan` (`laporan_id`),
  CONSTRAINT `fk_comments_laporan`
    FOREIGN KEY (`laporan_id`) REFERENCES `laporan` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pengecekan_dishub` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `laporan_id` INT(11) NOT NULL,
  `dishub_id` INT(11) NOT NULL,
  `dishub_nama` VARCHAR(100) NOT NULL,
  `foto` VARCHAR(255) NOT NULL,
  `catatan` TEXT NOT NULL,
  `status_verifikasi` ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `admin_nama` VARCHAR(100) DEFAULT NULL,
  `catatan_admin` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `verified_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pengecekan_laporan` (`laporan_id`),
  KEY `idx_pengecekan_status` (`status_verifikasi`),
  CONSTRAINT `fk_pengecekan_laporan`
    FOREIGN KEY (`laporan_id`) REFERENCES `laporan` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `notifications` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `link` VARCHAR(255) DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user` (`user_id`, `is_read`),
  CONSTRAINT `fk_notifications_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User default:
-- Email: admin@smarttraffic.id
-- Password: admin123
INSERT INTO `users` (`nama_lengkap`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@smarttraffic.id', '$2y$10$67D028TMUPduol3pDWHGNOOusx4WH4u85Veo9RWUOkgot30xU4.t2', 'admin')
ON DUPLICATE KEY UPDATE
  `password` = VALUES(`password`),
  `role` = VALUES(`role`);

INSERT INTO `users` (`nama_lengkap`, `email`, `password`, `role`, `status`) VALUES
('Petugas Dishub', 'dishub@smarttraffic.id', '$2y$10$67D028TMUPduol3pDWHGNOOusx4WH4u85Veo9RWUOkgot30xU4.t2', 'dishub', 'Petugas Dishub')
ON DUPLICATE KEY UPDATE `role` = VALUES(`role`);

SET FOREIGN_KEY_CHECKS = 1;
