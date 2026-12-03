-- ============================================================
-- UTS Desain dan Pemrograman Web Lanjutan
-- Nama : INDRA IRIANSA
-- NIM  : 2522510005  (3 digit terakhir = 005)
--
-- Cara pakai: buka phpMyAdmin -> tab Import -> pilih file ini -> Go
-- ============================================================

CREATE DATABASE IF NOT EXISTS `db_rental005` DEFAULT CHARACTER SET utf8mb4;
USE `db_rental005`;

DROP TABLE IF EXISTS `penyewa`;
CREATE TABLE `penyewa` (
  `user_plg005`    VARCHAR(50)  NOT NULL,
  `Sandi005`       VARCHAR(225) NOT NULL,
  `Nik005`         VARCHAR(20)  NOT NULL,
  `nm_lngkp005`    VARCHAR(100) NOT NULL,
  `no_hp005`       VARCHAR(20)  NOT NULL,
  `almt_lngkp005`  VARCHAR(20)  NOT NULL,
  `ft_ktp`         VARCHAR(255) DEFAULT NULL,
  `ft_sim_a`       VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`user_plg005`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Jika tabel penyewa SUDAH ADA dari pertemuan sebelumnya dan
-- Anda tidak ingin menghapusnya, jangan jalankan DROP/CREATE di
-- atas. Jalankan ALTER berikut (sesuaikan nama field lama):
--
-- ALTER TABLE `penyewa`
--   CHANGE `user_plg`   `user_plg005`   VARCHAR(50)  NOT NULL,
--   CHANGE `sandi`      `Sandi005`      VARCHAR(225) NOT NULL,
--   CHANGE `nik`        `Nik005`        VARCHAR(20)  NOT NULL,
--   CHANGE `nm_lngkp`   `nm_lngkp005`   VARCHAR(100) NOT NULL,
--   CHANGE `no_hp`      `no_hp005`      VARCHAR(20)  NOT NULL,
--   CHANGE `almt_lngkp` `almt_lngkp005` VARCHAR(20)  NOT NULL,
--   CHANGE `ft_ktp`     `ft_ktp`        VARCHAR(255) NULL,
--   CHANGE `ft_sim_a`   `ft_sim_a`      VARCHAR(255) NULL;
-- ------------------------------------------------------------
