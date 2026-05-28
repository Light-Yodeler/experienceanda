-- MySQL dump 10.13  Distrib 9.0.1, for macos14.7 (arm64)
--
-- Host: localhost    Database: project
-- ------------------------------------------------------
-- Server version	9.0.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-spatie.permission.cache','a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:16:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:10:\"view-users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:12:\"create-users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:10:\"edit-users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:12:\"delete-users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:10:\"view-roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:12:\"create-roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:10:\"edit-roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:12:\"delete-roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:16:\"view-permissions\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:18:\"create-permissions\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:18:\"delete-permissions\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:20:\"view-admin-dashboard\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:11:\"view-guests\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:13:\"create-guests\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:11:\"edit-guests\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:13:\"delete-guests\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}}s:5:\"roles\";a:3:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:4:\"user\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:12:\"Receptionist\";s:1:\"c\";s:3:\"web\";}}}',1780043272);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `guest_room`
--

DROP TABLE IF EXISTS `guest_room`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `guest_room` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `guest_id` bigint unsigned NOT NULL,
  `room_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `guest_room_guest_id_foreign` (`guest_id`),
  KEY `guest_room_room_id_foreign` (`room_id`),
  CONSTRAINT `guest_room_guest_id_foreign` FOREIGN KEY (`guest_id`) REFERENCES `guests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `guest_room_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=95 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guest_room`
--

LOCK TABLES `guest_room` WRITE;
/*!40000 ALTER TABLE `guest_room` DISABLE KEYS */;
INSERT INTO `guest_room` VALUES (39,10,1,'2026-05-27 03:52:50','2026-05-27 03:52:50'),(40,10,2,'2026-05-27 03:52:50','2026-05-27 03:52:50'),(41,10,3,'2026-05-27 03:52:50','2026-05-27 03:52:50'),(42,10,4,'2026-05-27 03:52:50','2026-05-27 03:52:50'),(43,10,5,'2026-05-27 03:52:50','2026-05-27 03:52:50'),(44,10,6,'2026-05-27 03:52:50','2026-05-27 03:52:50'),(45,10,7,'2026-05-27 03:52:50','2026-05-27 03:52:50'),(46,10,8,'2026-05-27 03:52:50','2026-05-27 03:52:50'),(47,10,9,'2026-05-27 03:52:50','2026-05-27 03:52:50'),(48,10,10,'2026-05-27 03:52:50','2026-05-27 03:52:50'),(49,10,11,'2026-05-27 03:52:50','2026-05-27 03:52:50'),(50,10,12,'2026-05-27 03:52:50','2026-05-27 03:52:50'),(51,10,13,'2026-05-27 03:52:50','2026-05-27 03:52:50'),(52,10,14,'2026-05-27 03:52:50','2026-05-27 03:52:50'),(53,11,1,'2026-05-27 03:53:49','2026-05-27 03:53:49'),(54,11,2,'2026-05-27 03:53:49','2026-05-27 03:53:49'),(55,11,3,'2026-05-27 03:53:49','2026-05-27 03:53:49'),(56,11,4,'2026-05-27 03:53:49','2026-05-27 03:53:49'),(57,11,5,'2026-05-27 03:53:49','2026-05-27 03:53:49'),(58,11,6,'2026-05-27 03:53:49','2026-05-27 03:53:49'),(59,11,7,'2026-05-27 03:53:49','2026-05-27 03:53:49'),(60,11,8,'2026-05-27 03:53:49','2026-05-27 03:53:49'),(61,11,9,'2026-05-27 03:53:49','2026-05-27 03:53:49'),(62,11,10,'2026-05-27 03:53:49','2026-05-27 03:53:49'),(63,11,11,'2026-05-27 03:53:49','2026-05-27 03:53:49'),(64,11,12,'2026-05-27 03:53:49','2026-05-27 03:53:49'),(65,11,13,'2026-05-27 03:53:49','2026-05-27 03:53:49'),(66,11,14,'2026-05-27 03:53:49','2026-05-27 03:53:49'),(67,12,1,'2026-05-27 03:55:47','2026-05-27 03:55:47'),(68,12,2,'2026-05-27 03:55:47','2026-05-27 03:55:47'),(69,12,3,'2026-05-27 03:55:47','2026-05-27 03:55:47'),(70,12,4,'2026-05-27 03:55:47','2026-05-27 03:55:47'),(71,12,5,'2026-05-27 03:55:47','2026-05-27 03:55:47'),(72,12,6,'2026-05-27 03:55:47','2026-05-27 03:55:47'),(73,12,7,'2026-05-27 03:55:47','2026-05-27 03:55:47'),(74,12,8,'2026-05-27 03:55:47','2026-05-27 03:55:47'),(75,12,9,'2026-05-27 03:55:47','2026-05-27 03:55:47'),(76,12,10,'2026-05-27 03:55:47','2026-05-27 03:55:47'),(77,12,11,'2026-05-27 03:55:47','2026-05-27 03:55:47'),(78,12,12,'2026-05-27 03:55:47','2026-05-27 03:55:47'),(79,12,13,'2026-05-27 03:55:47','2026-05-27 03:55:47'),(80,12,14,'2026-05-27 03:55:47','2026-05-27 03:55:47'),(81,13,1,'2026-05-27 06:25:06','2026-05-27 06:25:06'),(82,13,5,'2026-05-27 06:25:06','2026-05-27 06:25:06'),(83,13,12,'2026-05-27 06:25:06','2026-05-27 06:25:06'),(84,14,1,'2026-05-27 07:10:31','2026-05-27 07:10:31'),(85,15,5,'2026-05-27 07:28:19','2026-05-27 07:28:19'),(88,16,3,'2026-05-27 07:50:57','2026-05-27 07:50:57'),(89,17,14,'2026-05-27 08:31:31','2026-05-27 08:31:31'),(90,18,2,'2026-05-28 08:29:49','2026-05-28 08:29:49'),(91,19,9,'2026-05-28 08:44:14','2026-05-28 08:44:14'),(92,20,4,'2026-05-28 08:58:07','2026-05-28 08:58:07'),(93,21,3,'2026-05-28 09:01:03','2026-05-28 09:01:03'),(94,22,2,'2026-05-28 09:12:54','2026-05-28 09:12:54');
/*!40000 ALTER TABLE `guest_room` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `guests`
--

DROP TABLE IF EXISTS `guests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `guests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `registration_date` date NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_person` int NOT NULL DEFAULT '1',
  `booking_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nationality` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `room_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `total_nights` int NOT NULL,
  `rate` decimal(15,2) NOT NULL DEFAULT '0.00',
  `payment_total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `type` enum('online','walk_in') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'checked_in',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `early_checkout_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `guests_created_by_foreign` (`created_by`),
  CONSTRAINT `guests_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guests`
--

LOCK TABLES `guests` WRITE;
/*!40000 ALTER TABLE `guests` DISABLE KEYS */;
INSERT INTO `guests` VALUES (10,'2026-05-27','Rama',14,NULL,'Indonesia','01, 02, 04, 05, 07, 08, 10, 12, 13, 14, 03, 06, 09, 11','2026-05-15','2026-05-28',13,500000.00,91000000.00,'walk_in','checked_out',NULL,NULL,1,'2026-05-27 03:52:50','2026-05-27 03:53:04'),(11,'2026-05-27','Rama',1,NULL,'Indonesia','01, 02, 04, 05, 07, 08, 10, 12, 13, 14, 03, 06, 09, 11','2026-05-16','2026-05-31',15,500000.00,105000000.00,'walk_in','checked_out',NULL,NULL,1,'2026-05-27 03:53:49','2026-05-27 03:53:57'),(12,'2026-05-27','Rama',14,NULL,'Indonesia','01, 02, 04, 05, 07, 08, 10, 12, 13, 14, 03, 06, 09, 11','2026-05-01','2026-05-15',14,500000.00,98000000.00,'walk_in','checked_out',NULL,NULL,1,'2026-05-27 03:55:47','2026-05-27 04:07:42'),(13,'2026-05-27','Rama',3,NULL,'Indonesia','01, 07, 06','2026-05-27','2026-05-30',3,700000.00,6300000.00,'walk_in','checked_out',NULL,NULL,1,'2026-05-27 06:25:06','2026-05-27 06:25:47'),(14,'2026-05-27','Rama',1,'bk98437','Indonesia','01','2026-05-27','2026-05-28',1,500000.00,500000.00,'online','checked_out',NULL,NULL,2,'2026-05-27 07:10:31','2026-05-27 07:10:54'),(15,'2026-05-27','Rama',1,NULL,'Indonesia','07','2026-05-27','2026-05-28',1,399999.00,399999.00,'walk_in','checked_out',NULL,NULL,2,'2026-05-27 07:28:19','2026-05-27 07:29:05'),(16,'2026-05-27','Rama',1,NULL,'Indonesia','04','2026-05-27','2026-05-28',1,500000.00,500000.00,'walk_in','checked_out',NULL,NULL,2,'2026-05-27 07:32:11','2026-05-28 08:17:44'),(17,'2026-05-27','Lana',1,'shjds-871261','Indonesia','11','2026-05-27','2026-05-28',1,700000.00,700000.00,'online','checked_out','extra bed',NULL,2,'2026-05-27 08:31:31','2026-05-28 08:17:49'),(18,'2026-05-28','Lana',1,'HgC-287HtB','Malaysia','02','2026-05-28','2026-05-29',1,500000.00,500000.00,'online','checked_out',NULL,'AC tidak dingin',1,'2026-05-28 08:29:49','2026-05-28 09:10:21'),(19,'2026-05-28','user',1,'fjkhfds7757676','Malaysia','13','2026-05-28','2026-05-31',3,500000.00,1500000.00,'online','checked_in','Extra bed',NULL,1,'2026-05-28 08:44:14','2026-05-28 08:51:41'),(20,'2026-05-28','Ronaldo',2,'GD-1026G56','Malaysia','05','2026-05-28','2026-05-30',2,600000.00,1200000.00,'online','checked_in','Late check in',NULL,1,'2026-05-28 08:58:07','2026-05-28 08:58:07'),(21,'2026-05-28','Ronaldo',1,'FG-488YYJFJH','Indonesia','04','2026-05-28','2026-05-30',2,700000.00,1400000.00,'online','checked_in','late check in',NULL,1,'2026-05-28 09:01:03','2026-05-28 09:02:19'),(22,'2026-05-28','Diki',1,NULL,'Indonesia','02','2026-05-28','2026-05-29',1,780000.00,780000.00,'walk_in','expected',NULL,NULL,1,'2026-05-28 09:12:54','2026-05-28 09:12:54');
/*!40000 ALTER TABLE `guests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_05_27_090913_create_permission_tables',1),(5,'2026_05_27_094353_create_guests_table',1),(6,'2026_05_27_100620_create_rooms_table',1),(7,'2026_05_27_101658_create_settings_table',1),(8,'2026_05_27_150627_add_status_to_rooms_table',2),(9,'2026_05_27_154539_add_notes_to_rooms_table',3),(10,'2026_05_28_163809_change_status_column_in_guests_table',4),(11,'2026_05_28_170659_add_early_checkout_reason_to_guests_table',5);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` VALUES (1,'App\\Models\\User',1),(2,'App\\Models\\User',2),(1,'App\\Models\\User',3);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'view-users','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(2,'create-users','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(3,'edit-users','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(4,'delete-users','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(5,'view-roles','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(6,'create-roles','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(7,'edit-roles','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(8,'delete-roles','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(9,'view-permissions','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(10,'create-permissions','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(11,'delete-permissions','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(12,'view-admin-dashboard','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(13,'view-guests','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(14,'create-guests','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(15,'edit-guests','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(16,'delete-guests','web','2026-05-27 02:46:29','2026-05-27 02:46:29');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` VALUES (1,1),(2,1),(3,1),(4,1),(5,1),(6,1),(7,1),(8,1),(9,1),(10,1),(11,1),(12,1),(13,1),(14,1),(15,1),(16,1),(13,2),(14,2),(15,2),(13,3),(14,3),(15,3);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'admin','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(2,'user','web','2026-05-27 02:46:29','2026-05-27 02:46:29'),(3,'Receptionist','web','2026-05-28 08:27:39','2026-05-28 08:27:39');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rooms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `room_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('double','twin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('ready','dirty') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ready',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rooms_room_number_unique` (`room_number`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rooms`
--

LOCK TABLES `rooms` WRITE;
/*!40000 ALTER TABLE `rooms` DISABLE KEYS */;
INSERT INTO `rooms` VALUES (1,'01','double','dirty','AC bocor','2026-05-27 02:46:30','2026-05-27 07:49:31'),(2,'02','double','ready',NULL,'2026-05-27 02:46:30','2026-05-28 09:11:40'),(3,'04','double','ready',NULL,'2026-05-27 02:46:30','2026-05-28 08:18:03'),(4,'05','double','ready',NULL,'2026-05-27 02:46:30','2026-05-28 08:58:07'),(5,'07','double','ready',NULL,'2026-05-27 02:46:30','2026-05-28 08:18:05'),(6,'08','double','ready',NULL,'2026-05-27 02:46:30','2026-05-27 02:46:30'),(7,'10','double','ready',NULL,'2026-05-27 02:46:30','2026-05-27 02:46:30'),(8,'12','double','ready',NULL,'2026-05-27 02:46:30','2026-05-27 02:46:30'),(9,'13','double','ready',NULL,'2026-05-27 02:46:30','2026-05-27 02:46:30'),(10,'14','double','dirty','Rusak','2026-05-27 02:46:30','2026-05-27 07:55:12'),(11,'03','twin','ready',NULL,'2026-05-27 02:46:30','2026-05-27 02:46:30'),(12,'06','twin','ready',NULL,'2026-05-27 02:46:30','2026-05-27 02:46:30'),(13,'09','twin','ready',NULL,'2026-05-27 02:46:30','2026-05-27 02:46:30'),(14,'11','twin','ready',NULL,'2026-05-27 02:46:30','2026-05-28 08:18:11');
/*!40000 ALTER TABLE `rooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('IdhPW0iJ95LHNhCgQmPlsT49CUkBgGnEhS0Fib3E',1,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZ2hFczE3UVZ1RXloaWxiWm5ZazlacHA3aFRqNUJzeHNUYVRkaUpmWCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czozOiJ1cmwiO2E6MDp7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==',1779960320);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'hotel_name','Anda Bungalows and Restaurant','2026-05-27 02:46:30','2026-05-27 02:46:30'),(2,'hotel_logo','storage/logos/YwsicropRHg57adEWlWWPQ3E8Oy3QrWeWamCfIDE.png','2026-05-27 02:46:30','2026-05-28 09:25:00'),(3,'hotel_copyright','&copy; 2026 Anda Bungalows and Restaurant. All Rights Reserved.','2026-05-27 02:46:30','2026-05-27 02:46:30');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator','admin@example.com',NULL,'$2y$12$gQ85cLReE7ywTGZYlbHbcekG1JhaG8gGPUda.ebccnoGWrtm/NieK',NULL,'2026-05-27 02:46:30','2026-05-27 02:46:30'),(2,'Sample User','user@example.com',NULL,'$2y$12$8GPICuqq5ojo3tfaAutQ.eDr2TzjoYibRlemgooc.F5pn3Uz/TmAi',NULL,'2026-05-27 02:46:30','2026-05-27 02:46:30'),(3,'Rama','rama@gmail.com',NULL,'$2y$12$CoL90oxmoxaqAatS3nKpSexQRoeaM7d2zxVZvbY2iN7io9L/F27cC',NULL,'2026-05-27 03:02:16','2026-05-27 03:02:16');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-28 17:29:42
