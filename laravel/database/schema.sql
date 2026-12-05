-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: campusbite_c6_bo_sung
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cache_locks`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `chi_tiet_don`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `chi_tiet_don` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `don_hang_id` bigint(20) unsigned NOT NULL,
  `mon_id` bigint(20) unsigned DEFAULT NULL,
  `ten_mon` varchar(150) NOT NULL,
  `so_luong` int(10) unsigned NOT NULL,
  `gia_mon` bigint(20) unsigned NOT NULL,
  `gia_tuy_chon` bigint(20) unsigned NOT NULL DEFAULT 0,
  `don_gia` bigint(20) unsigned NOT NULL,
  `thanh_tien` bigint(20) unsigned NOT NULL,
  `ghi_chu` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `chi_tiet_don_don_hang_id_foreign` (`don_hang_id`),
  KEY `chi_tiet_don_mon_id_foreign` (`mon_id`),
  CONSTRAINT `chi_tiet_don_don_hang_id_foreign` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chi_tiet_don_mon_id_foreign` FOREIGN KEY (`mon_id`) REFERENCES `mon` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_c6_so_luong_mon` CHECK (`so_luong` between 1 and 20),
  CONSTRAINT `chk_c6_don_gia` CHECK (`don_gia` = `gia_mon` + `gia_tuy_chon`),
  CONSTRAINT `chk_c6_thanh_tien` CHECK (`thanh_tien` = `don_gia` * `so_luong`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `chi_tiet_tuy_chon`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `chi_tiet_tuy_chon` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `chi_tiet_don_id` bigint(20) unsigned NOT NULL,
  `tuy_chon_id` bigint(20) unsigned DEFAULT NULL,
  `ten_tuy_chon` varchar(100) NOT NULL,
  `gia_cong_them` bigint(20) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `chi_tiet_tuy_chon_chi_tiet_don_id_foreign` (`chi_tiet_don_id`),
  KEY `chi_tiet_tuy_chon_tuy_chon_id_foreign` (`tuy_chon_id`),
  CONSTRAINT `chi_tiet_tuy_chon_chi_tiet_don_id_foreign` FOREIGN KEY (`chi_tiet_don_id`) REFERENCES `chi_tiet_don` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chi_tiet_tuy_chon_tuy_chon_id_foreign` FOREIGN KEY (`tuy_chon_id`) REFERENCES `tuy_chon` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `danh_muc`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `danh_muc` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ten` varchar(100) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `thu_tu` int(10) unsigned NOT NULL DEFAULT 0,
  `hoat_dong` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `danh_muc_ten_unique` (`ten`),
  KEY `idx_c6_danh_muc_hoat_dong` (`hoat_dong`,`thu_tu`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `don_hang`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `don_hang` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ma_don` varchar(50) NOT NULL,
  `nguoi_dung_id` bigint(20) unsigned NOT NULL,
  `suat_nhan_id` bigint(20) unsigned NOT NULL,
  `hinh_thuc_nhan` varchar(30) NOT NULL,
  `vi_tri_giao` varchar(255) DEFAULT NULL,
  `ghi_chu` text DEFAULT NULL,
  `tong_tien` bigint(20) unsigned NOT NULL DEFAULT 0,
  `phuong_thuc_thanh_toan` varchar(30) NOT NULL,
  `trang_thai_thanh_toan` varchar(30) NOT NULL DEFAULT 'chua_thanh_toan',
  `han_thanh_toan` datetime DEFAULT NULL,
  `trang_thai` varchar(30) NOT NULL DEFAULT 'moi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `don_hang_ma_don_unique` (`ma_don`),
  KEY `don_hang_suat_nhan_id_foreign` (`suat_nhan_id`),
  KEY `don_hang_trang_thai_created_at_index` (`trang_thai`,`created_at`),
  KEY `idx_c6_don_khach_hang` (`nguoi_dung_id`,`created_at`),
  CONSTRAINT `don_hang_nguoi_dung_id_foreign` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`),
  CONSTRAINT `don_hang_suat_nhan_id_foreign` FOREIGN KEY (`suat_nhan_id`) REFERENCES `suat_nhan` (`id`),
  CONSTRAINT `chk_c6_trang_thai_don` CHECK (`trang_thai` in ('moi','dang_lam','san_sang','da_nhan','da_huy')),
  CONSTRAINT `chk_c6_hinh_thuc_nhan` CHECK (`hinh_thuc_nhan` in ('tai_quay','giao_tan_noi')),
  CONSTRAINT `chk_c6_phuong_thuc_tt` CHECK (`phuong_thuc_thanh_toan` in ('tien_mat','momo'))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `failed_jobs`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `job_batches`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `jobs`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `lich_su_trang_thai`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lich_su_trang_thai` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `don_hang_id` bigint(20) unsigned NOT NULL,
  `nguoi_dung_id` bigint(20) unsigned DEFAULT NULL,
  `trang_thai_cu` varchar(30) DEFAULT NULL,
  `trang_thai_moi` varchar(30) NOT NULL,
  `ghi_chu` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lich_su_trang_thai_don_hang_id_foreign` (`don_hang_id`),
  KEY `lich_su_trang_thai_nguoi_dung_id_foreign` (`nguoi_dung_id`),
  CONSTRAINT `lich_su_trang_thai_don_hang_id_foreign` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang` (`id`) ON DELETE CASCADE,
  CONSTRAINT `lich_su_trang_thai_nguoi_dung_id_foreign` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoi_dung` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_c6_trang_thai_cu` CHECK (`trang_thai_cu` is null or `trang_thai_cu` in ('moi','dang_lam','san_sang','da_nhan','da_huy')),
  CONSTRAINT `chk_c6_trang_thai_moi` CHECK (`trang_thai_moi` in ('moi','dang_lam','san_sang','da_nhan','da_huy'))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `migrations`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `mon`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mon` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `danh_muc_id` bigint(20) unsigned NOT NULL,
  `ma_mon` varchar(50) NOT NULL,
  `ten` varchar(150) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `gia` int(10) unsigned NOT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `tinh_trang` varchar(30) NOT NULL DEFAULT 'dang_kinh_doanh',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mon_ma_mon_unique` (`ma_mon`),
  KEY `mon_danh_muc_id_foreign` (`danh_muc_id`),
  KEY `idx_c6_mon_loc_gia` (`tinh_trang`,`danh_muc_id`,`gia`),
  KEY `idx_c6_mon_ten` (`ten`),
  CONSTRAINT `mon_danh_muc_id_foreign` FOREIGN KEY (`danh_muc_id`) REFERENCES `danh_muc` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `mon_nhom_tuy_chon`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mon_nhom_tuy_chon` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `mon_id` bigint(20) unsigned NOT NULL,
  `nhom_tuy_chon_id` bigint(20) unsigned NOT NULL,
  `bat_buoc` tinyint(1) NOT NULL DEFAULT 0,
  `so_luong_toi_thieu` int(10) unsigned NOT NULL DEFAULT 0,
  `so_luong_toi_da` int(10) unsigned NOT NULL DEFAULT 1,
  `thu_tu` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mon_nhom_tuy_chon_mon_id_nhom_tuy_chon_id_unique` (`mon_id`,`nhom_tuy_chon_id`),
  KEY `mon_nhom_tuy_chon_nhom_tuy_chon_id_foreign` (`nhom_tuy_chon_id`),
  CONSTRAINT `mon_nhom_tuy_chon_mon_id_foreign` FOREIGN KEY (`mon_id`) REFERENCES `mon` (`id`) ON DELETE CASCADE,
  CONSTRAINT `mon_nhom_tuy_chon_nhom_tuy_chon_id_foreign` FOREIGN KEY (`nhom_tuy_chon_id`) REFERENCES `nhom_tuy_chon` (`id`),
  CONSTRAINT `chk_c6_gioi_han_tuy_chon` CHECK (`so_luong_toi_thieu` <= `so_luong_toi_da` and (`bat_buoc` = 0 or `so_luong_toi_da` >= 1))
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `nguoi_dung`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `nguoi_dung` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `vai_tro_id` bigint(20) unsigned NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `so_dien_thoai` varchar(15) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `trang_thai` varchar(30) NOT NULL DEFAULT 'hoat_dong',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nguoi_dung_email_unique` (`email`),
  KEY `nguoi_dung_vai_tro_id_foreign` (`vai_tro_id`),
  CONSTRAINT `nguoi_dung_vai_tro_id_foreign` FOREIGN KEY (`vai_tro_id`) REFERENCES `vai_tro` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `nhom_tuy_chon`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `nhom_tuy_chon` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ten` varchar(100) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `hoat_dong` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `password_reset_tokens`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sessions`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `suat_nhan`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `suat_nhan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ngay_nhan` date NOT NULL,
  `gio_bat_dau` time NOT NULL,
  `gio_ket_thuc` time NOT NULL,
  `so_don_toi_da` int(10) unsigned NOT NULL DEFAULT 10,
  `so_don_da_dat` int(10) unsigned NOT NULL DEFAULT 0,
  `trang_thai` varchar(30) NOT NULL DEFAULT 'mo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `suat_nhan_ngay_nhan_gio_bat_dau_gio_ket_thuc_unique` (`ngay_nhan`,`gio_bat_dau`,`gio_ket_thuc`),
  KEY `idx_c6_suat_nhan` (`trang_thai`,`ngay_nhan`,`gio_bat_dau`),
  CONSTRAINT `chk_c6_suc_chua` CHECK (`so_don_da_dat` <= `so_don_toi_da`),
  CONSTRAINT `chk_c6_thoi_gian_suat` CHECK (time_to_sec(`gio_ket_thuc`) - time_to_sec(`gio_bat_dau`) = 900)
) ENGINE=InnoDB AUTO_INCREMENT=113 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `thanh_toan`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `thanh_toan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `don_hang_id` bigint(20) unsigned NOT NULL,
  `cong_thanh_toan` varchar(30) NOT NULL,
  `ma_yeu_cau` varchar(100) DEFAULT NULL,
  `ma_don_momo` varchar(100) DEFAULT NULL,
  `ma_giao_dich_momo` varchar(100) DEFAULT NULL,
  `so_tien` bigint(20) unsigned NOT NULL,
  `trang_thai` varchar(30) NOT NULL DEFAULT 'cho_thanh_toan',
  `ma_ket_qua` varchar(50) DEFAULT NULL,
  `thong_bao` text DEFAULT NULL,
  `thoi_gian_thanh_toan` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `thanh_toan_ma_yeu_cau_unique` (`ma_yeu_cau`),
  UNIQUE KEY `thanh_toan_ma_don_momo_unique` (`ma_don_momo`),
  UNIQUE KEY `thanh_toan_ma_giao_dich_momo_unique` (`ma_giao_dich_momo`),
  KEY `thanh_toan_don_hang_id_foreign` (`don_hang_id`),
  CONSTRAINT `thanh_toan_don_hang_id_foreign` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tuy_chon`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tuy_chon` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nhom_tuy_chon_id` bigint(20) unsigned NOT NULL,
  `ten` varchar(100) NOT NULL,
  `gia_them` int(10) unsigned NOT NULL DEFAULT 0,
  `hoat_dong` tinyint(1) NOT NULL DEFAULT 1,
  `thu_tu` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_c6_tuy_chon_nhom_ten` (`nhom_tuy_chon_id`,`ten`),
  KEY `idx_c6_tuy_chon_nhom` (`nhom_tuy_chon_id`,`hoat_dong`,`thu_tu`),
  CONSTRAINT `tuy_chon_nhom_tuy_chon_id_foreign` FOREIGN KEY (`nhom_tuy_chon_id`) REFERENCES `nhom_tuy_chon` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `users`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `vai_tro`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vai_tro` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ma_vai_tro` varchar(50) NOT NULL,
  `ten_vai_tro` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vai_tro_ma_vai_tro_unique` (`ma_vai_tro`),
  CONSTRAINT `chk_c6_ma_vai_tro` CHECK (`ma_vai_tro` in ('customer','kitchen','admin'))
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-05 11:31:26
