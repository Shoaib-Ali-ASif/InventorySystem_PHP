-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: inventory_system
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
-- Table structure for table `active_sessions`
--

DROP TABLE IF EXISTS `active_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `active_sessions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `device_id` int(11) unsigned DEFAULT NULL,
  `session_id` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `login_time` datetime NOT NULL,
  `last_activity` datetime NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `session_id` (`session_id`),
  KEY `user_id` (`user_id`),
  KEY `device_id` (`device_id`),
  KEY `is_active` (`is_active`),
  CONSTRAINT `FK_session_device` FOREIGN KEY (`device_id`) REFERENCES `device_tracking` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FK_session_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `active_sessions`
--

LOCK TABLES `active_sessions` WRITE;
/*!40000 ALTER TABLE `active_sessions` DISABLE KEYS */;
INSERT INTO `active_sessions` VALUES (1,1,NULL,'ntg1fb5gi4ug9erid9k32jpoh9','::1','2025-12-08 20:54:47','2025-12-08 22:06:07',0),(2,1,1,'bjfp1tagg4152e4rn5okjdm8ls','::1','2025-12-08 22:53:48','2025-12-08 22:54:26',0),(3,1,1,'l5f1hgf1ok4m4f134c190snlt2','::1','2025-12-08 22:55:12','2025-12-08 22:55:18',0),(4,1,1,'gu5gom0m8l2ni5lv4e0316d3t9','::1','2025-12-08 23:06:41','2025-12-08 23:16:17',0),(5,1,1,'k22qn71j852plg8mfifq8o5aov','::1','2025-12-08 23:17:36','2025-12-08 23:29:11',0),(6,1,1,'t21fmdrlkvl2vhuhdnmt4mfa5n','::1','2025-12-08 23:31:01','2025-12-08 23:41:05',0),(7,1,1,'m7gu4eglc39ufa56bq0th1dc6m','::1','2025-12-08 23:48:22','2025-12-08 23:51:02',0),(8,1,1,'2iblctdanbrj2d1qef3rgks4ke','::1','2025-12-08 23:51:15','2025-12-08 23:51:33',1),(9,1,1,'6ouuf48355qgi8b77u445teb7j','::1','2025-12-08 23:56:37','2025-12-09 00:01:04',1),(10,1,1,'m6hneu1j5fr5mvui6hv0ai6efo','::1','2025-12-09 00:09:00','2025-12-09 00:23:45',1),(11,1,1,'a1rfavkdc8hcbg51flj52ff6dm','::1','2025-12-09 00:37:31','2025-12-09 00:47:37',1),(12,1,1,'13nubq31419vqbsasdq9vckd8n','::1','2025-12-09 18:38:51','2025-12-09 19:08:39',1),(13,1,2,'emq81api9p2dhuc5jep8a78gn7','::1','2025-12-09 19:38:36','2025-12-09 20:42:39',1),(14,1,1,'1qe1fsdhnstn2kfe7e38jhfh06','::1','2025-12-09 22:23:41','2025-12-09 22:24:29',1),(15,1,1,'64pts3f0c8fkm2hvi3i4mkd5km','::1','2025-12-11 01:17:33','2025-12-11 01:23:18',1);
/*!40000 ALTER TABLE `active_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_log`
--

DROP TABLE IF EXISTS `audit_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audit_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `entity_type` varchar(50) NOT NULL,
  `entity_id` int(11) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_log`
--

LOCK TABLES `audit_log` WRITE;
/*!40000 ALTER TABLE `audit_log` DISABLE KEYS */;
INSERT INTO `audit_log` VALUES (1,1,'Added Product','product',44,'{\"product-title\":\"missclicks\",\"product-categorie\":\"3\",\"product-photo\":\"6\",\"product-quantity\":\"12\",\"buying-price\":\"12\",\"saleing-price\":\"14\",\"expiry-date\":\"2025-12-04\",\"add_product\":\"\"}','::1','2025-12-04 10:17:38'),(2,1,'Deleted Product','product',44,'{\"id\":\"44\",\"name\":\"missclicks\",\"quantity\":\"12\",\"buy_price\":\"12.00\",\"sale_price\":\"14.00\",\"categorie_id\":\"3\",\"media_id\":\"6\",\"date\":\"2025-12-04 15:17:38\",\"expiry_date\":\"2025-12-04\"}','::1','2025-12-04 10:17:50'),(3,1,'Added Sale','sale',26,'{\"product_id\":\"21\",\"qty\":\"7\",\"price\":\"750.00\",\"total\":\"5250.00\",\"date\":\"2025-12-04\",\"generated_date\":\"2025-12-04 15:18:17\",\"invoice_number\":\"INV-1764843497\",\"invoice_id\":11}','::1','2025-12-04 10:18:17'),(4,1,'Edited Product','product',43,'{\"product-title\":\"pens\",\"product-categorie\":\"8\",\"product-photo\":\"12\",\"product-quantity\":\"199\",\"buying-price\":\"15.00\",\"saleing-price\":\"25.00\",\"expiry-date\":\"2027-07-31\",\"product\":\"\"}','::1','2025-12-04 10:27:33'),(5,1,'Added Product','product',45,'{\"product-title\":\"PC\",\"product-categorie\":\"5\",\"product-photo\":\"6\",\"product-quantity\":\"121\",\"buying-price\":\"100\",\"saleing-price\":\"120\",\"expiry-date\":\"2025-12-27\",\"add_product\":\"\"}','::1','2025-12-04 10:32:51'),(6,1,'Deleted Product','product',21,'{\"id\":\"21\",\"name\":\"mouse\",\"quantity\":\"1\",\"buy_price\":\"600.00\",\"sale_price\":\"750.00\",\"categorie_id\":\"5\",\"media_id\":\"10\",\"date\":\"2025-12-03 15:26:02\",\"expiry_date\":\"2025-12-04\"}','::1','2025-12-04 10:33:23'),(7,7,'Added Product','product',46,'{\"product-title\":\"keyboard\",\"product-categorie\":\"5\",\"product-photo\":\"13\",\"product-quantity\":\"15\",\"buying-price\":\"6000\",\"saleing-price\":\"6500\",\"expiry-date\":\"2026-11-26\",\"add_product\":\"\"}','::1','2025-12-04 10:46:13'),(8,1,'Added Product','product',47,'{\"product-title\":\"hi\",\"product-categorie\":\"1\",\"product-quantity\":\"11\",\"buying-price\":\"10\",\"saleing-price\":\"13\",\"expiry-date\":\"2025-12-13\",\"add_product\":\"\"}','::1','2025-12-04 10:51:38'),(9,1,'Deleted Product','product',47,'{\"id\":\"47\",\"name\":\"hi\",\"quantity\":\"11\",\"buy_price\":\"10.00\",\"sale_price\":\"13.00\",\"categorie_id\":\"1\",\"media_id\":\"0\",\"date\":\"2025-12-04 15:51:38\",\"expiry_date\":\"2025-12-13\"}','::1','2025-12-04 11:08:05'),(10,1,'Added Sale','sale',27,'{\"product_id\":\"46\",\"qty\":\"7\",\"price\":\"6500.00\",\"total\":\"45500.00\",\"date\":\"2025-12-04\",\"generated_date\":\"2025-12-04 16:08:26\",\"invoice_number\":\"INV-1764846506\",\"invoice_id\":12}','::1','2025-12-04 11:08:26'),(11,1,'Added Product','product',48,'{\"product-title\":\"phone\",\"product-categorie\":\"5\",\"product-photo\":\"8\",\"product-quantity\":\"13\",\"buying-price\":\"20000\",\"saleing-price\":\"30000\",\"expiry-date\":\"2025-12-20\",\"add_product\":\"\"}','::1','2025-12-04 11:58:18'),(12,1,'Added Product','product',49,'{\"product-title\":\"noman\",\"product-categorie\":\"3\",\"product-photo\":\"4\",\"product-quantity\":\"12\",\"buying-price\":\"100\",\"saleing-price\":\"1222\",\"expiry-date\":\"2025-12-19\",\"add_product\":\"\"}','::1','2025-12-04 12:49:45'),(13,1,'Edited Product','product',46,'{\"product-title\":\"keyboard\",\"product-categorie\":\"5\",\"product-photo\":\"13\",\"product-quantity\":\"100\",\"buying-price\":\"6000.00\",\"saleing-price\":\"6500.00\",\"expiry-date\":\"2026-11-26\",\"product\":\"\"}','::1','2025-12-04 16:43:03'),(14,1,'Deleted Product','product',49,'{\"id\":\"49\",\"name\":\"noman\",\"quantity\":\"10\",\"buy_price\":\"100.00\",\"sale_price\":\"1222.00\",\"categorie_id\":\"3\",\"media_id\":\"4\",\"date\":\"2025-12-04 17:49:45\",\"expiry_date\":\"2025-12-19\"}','::1','2025-12-04 16:43:08'),(15,1,'Deleted Sale','sale',28,'{\"id\":\"28\",\"product_id\":\"45\",\"qty\":\"1\",\"price\":\"120.00\",\"date\":\"0000-00-00\"}','::1','2025-12-04 18:05:09'),(16,1,'Deleted Sale','sale',29,'{\"id\":\"29\",\"product_id\":\"43\",\"qty\":\"1\",\"price\":\"25.00\",\"date\":\"0000-00-00\"}','::1','2025-12-04 18:05:10'),(17,1,'Deleted Sale','sale',30,'{\"id\":\"30\",\"product_id\":\"43\",\"qty\":\"3\",\"price\":\"75.00\",\"date\":\"0000-00-00\"}','::1','2025-12-04 18:06:38'),(18,1,'Deleted Sale','sale',31,'{\"id\":\"31\",\"product_id\":\"43\",\"qty\":\"4\",\"price\":\"100.00\",\"date\":\"0000-00-00\"}','::1','2025-12-04 18:06:39'),(19,1,'Deleted Sale','sale',32,'{\"id\":\"32\",\"product_id\":\"43\",\"qty\":\"1\",\"price\":\"25.00\",\"date\":\"0000-00-00\"}','::1','2025-12-04 18:15:28'),(20,1,'Added Sale','sale',33,'{\"product_id\":\"48\",\"qty\":\"3\",\"price\":\"30000.00\",\"total\":\"90000.00\",\"date\":\"2025-12-04\",\"generated_date\":\"2025-12-04 23:15:43\",\"invoice_number\":\"INV-1764872143\",\"invoice_id\":15}','::1','2025-12-04 18:15:43'),(21,1,'Deleted Sale','sale',34,'{\"id\":\"34\",\"product_id\":\"46\",\"qty\":\"1\",\"price\":\"6500.00\",\"date\":\"0000-00-00\"}','::1','2025-12-04 18:28:26'),(22,1,'Deleted Sale','sale',33,'{\"id\":\"33\",\"product_id\":\"48\",\"qty\":\"3\",\"price\":\"30000.00\",\"date\":\"2025-12-04\"}','::1','2025-12-04 18:28:28'),(23,1,'Deleted Sale','sale',27,'{\"id\":\"27\",\"product_id\":\"46\",\"qty\":\"7\",\"price\":\"6500.00\",\"date\":\"2025-12-04\"}','::1','2025-12-04 18:28:30'),(24,1,'Added Sale','sale',36,'{\"product_id\":\"45\",\"qty\":\"5\",\"price\":\"120.00\",\"total\":\"600.00\",\"date\":\"2025-12-04\",\"generated_date\":\"2025-12-04 23:34:43\",\"invoice_number\":\"INV-1764873283\",\"invoice_id\":16}','::1','2025-12-04 18:34:43'),(25,1,'Added Sale','sale',38,'{\"product_id\":\"48\",\"qty\":\"1\",\"price\":\"30000.00\",\"total\":\"30000.00\",\"date\":\"2025-12-07\",\"generated_date\":\"2025-12-07 20:41:39\",\"invoice_number\":\"INV-1765122099\",\"invoice_id\":17}','::1','2025-12-07 15:41:39'),(26,1,'Edited Product','product',48,'{\"product-title\":\"phone\",\"product-categorie\":\"5\",\"product-photo\":\"8\",\"product-quantity\":\"20\",\"buying-price\":\"20000.00\",\"saleing-price\":\"30000.00\",\"expiry-date\":\"2025-12-20\",\"product\":\"\"}','::1','2025-12-07 16:00:00'),(27,1,'Added Product','product',50,'{\"product-title\":\"Laptop\",\"product-categorie\":\"6\",\"product-photo\":\"\",\"product-quantity\":\"09\",\"buying-price\":\"130000\",\"saleing-price\":\"135000\",\"expiry-date\":\"2027-11-29\",\"add_product\":\"\"}','::1','2025-12-07 16:16:27'),(28,1,'Edited Product','product',50,'{\"product-title\":\"Laptop\",\"product-categorie\":\"6\",\"product-photo\":\"14\",\"product-quantity\":\"09\",\"buying-price\":\"130000.00\",\"saleing-price\":\"135000.00\",\"expiry-date\":\"2027-11-29\",\"product\":\"\"}','::1','2025-12-07 16:17:09'),(29,1,'Edited Product','product',50,'{\"product-title\":\"Laptop\",\"product-categorie\":\"6\",\"product-photo\":\"14\",\"product-quantity\":\"09\",\"buying-price\":\"130000.00\",\"saleing-price\":\"135000.00\",\"expiry-date\":\"2027-11-29\",\"product\":\"\"}','::1','2025-12-07 16:17:11'),(30,1,'Edited Product','product',50,'{\"product-title\":\"Laptop\",\"product-categorie\":\"6\",\"product-photo\":\"14\",\"product-quantity\":\"09\",\"buying-price\":\"130000.00\",\"saleing-price\":\"135000.00\",\"expiry-date\":\"2027-11-29\",\"product\":\"\"}','::1','2025-12-07 16:17:13'),(31,1,'Edited Product','product',50,'{\"product-title\":\"Laptop\",\"product-categorie\":\"6\",\"product-photo\":\"14\",\"product-quantity\":\"09\",\"buying-price\":\"130000.00\",\"saleing-price\":\"135000.00\",\"expiry-date\":\"2027-11-29\",\"product\":\"\"}','::1','2025-12-07 16:17:15'),(32,1,'order_completed','order',2,'{\"order_id\":2,\"sale_id\":48,\"invoice_id\":20,\"invoice_number\":\"INV-1765209716\",\"product_id\":43,\"quantity\":1,\"total_price\":\"25.00\"}','::1','2025-12-08 16:01:56'),(33,1,'order_completed','order',18,'{\"order_id\":18,\"sale_id\":49,\"invoice_id\":21,\"invoice_number\":\"INV-1765209926\",\"product_id\":45,\"product_name\":\"PC\",\"quantity\":9,\"total_price\":\"1080.00\",\"completed_by_user\":\"Shoaib Ali Asif\",\"completed_by_username\":\"Shoaib\"}','::1','2025-12-08 16:05:26'),(34,1,'order_created','order',38,'{\"product_id\":43,\"product_name\":\"pens\",\"quantity\":1,\"total_price\":25,\"customer_name\":\"Taimooor\",\"customer_phone\":\"923-350-5923\",\"customer_address\":\"Sasdasdasda\",\"payment_method\":\"cash_on_delivery\",\"order_source\":\"admin_user\"}','::1','2025-12-08 16:15:45'),(35,1,'Edited Product','product',50,'{\"product_id\":\"50\",\"product_name\":\"Laptop\",\"old_name\":\"Laptop\",\"category_id\":6,\"quantity\":\"09\",\"buy_price\":\"130000.00\",\"sale_price\":\"135000.00\",\"vendor_id\":1,\"media_id\":\"14\",\"expiry_date\":\"2027-11-29\"}','::1','2025-12-08 16:46:10'),(36,1,'Edited Product','product',50,'{\"product_id\":\"50\",\"product_name\":\"Laptop\",\"old_name\":\"Laptop\",\"category_id\":6,\"quantity\":\"09\",\"buy_price\":\"130000.00\",\"sale_price\":\"135000.00\",\"vendor_id\":1,\"media_id\":\"14\",\"expiry_date\":\"2027-11-29\"}','::1','2025-12-08 16:46:12'),(37,1,'Edited Product','product',48,'{\"product_id\":\"48\",\"product_name\":\"Vandal\",\"old_name\":\"phone\",\"category_id\":5,\"quantity\":\"20\",\"buy_price\":\"20000.00\",\"sale_price\":\"30000.00\",\"vendor_id\":null,\"media_id\":\"8\",\"expiry_date\":\"2025-12-20\"}','::1','2025-12-08 18:50:15'),(38,1,'Edited Product','product',45,'{\"product_id\":\"45\",\"product_name\":\"Phone\",\"old_name\":\"PC\",\"category_id\":5,\"quantity\":\"91\",\"buy_price\":\"100.00\",\"sale_price\":\"120.00\",\"vendor_id\":null,\"media_id\":\"6\",\"expiry_date\":\"2025-12-27\"}','::1','2025-12-08 18:50:21'),(39,1,'todo_created','todo',1,'{\"title\":\"Make Slides\",\"priority\":\"high\",\"status\":\"pending\",\"due_date\":\"2025-12-10\"}','::1','2025-12-09 14:39:39'),(40,1,'todo_updated','todo',1,'{\"title\":\"Make Slides\",\"priority\":\"high\",\"status\":\"in_progress\",\"due_date\":\"2025-12-10\",\"old_status\":\"pending\"}','::1','2025-12-09 14:39:55'),(41,1,'todo_status_toggled','todo',1,'{\"old_status\":\"in_progress\",\"new_status\":\"completed\"}','::1','2025-12-09 14:54:15'),(42,1,'todo_status_toggled','todo',1,'{\"old_status\":\"completed\",\"new_status\":\"pending\"}','::1','2025-12-09 14:54:21'),(43,1,'todo_status_toggled','todo',1,'{\"old_status\":\"pending\",\"new_status\":\"completed\"}','::1','2025-12-10 20:18:25'),(44,1,'todo_status_toggled','todo',1,'{\"old_status\":\"completed\",\"new_status\":\"pending\"}','::1','2025-12-10 20:18:28'),(45,1,'order_completed','order',38,'{\"order_id\":38,\"sale_id\":50,\"invoice_id\":22,\"invoice_number\":\"INV-1765398177\",\"product_id\":43,\"product_name\":\"pens\",\"quantity\":1,\"total_price\":\"25.00\",\"payment_method\":\"cash_on_delivery\",\"completed_by_user\":\"Shoaib Ali Asif\",\"completed_by_username\":\"Shoaib\"}','::1','2025-12-10 20:22:57');
/*!40000 ALTER TABLE `audit_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blocked_devices`
--

DROP TABLE IF EXISTS `blocked_devices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `blocked_devices` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` int(11) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `block_type` enum('device','ip','both') NOT NULL,
  `reason` text DEFAULT NULL,
  `blocked_by` int(11) unsigned DEFAULT NULL,
  `blocked_at` datetime NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `device_id` (`device_id`),
  KEY `ip_address` (`ip_address`),
  KEY `is_active` (`is_active`),
  KEY `FK_blocked_by_user` (`blocked_by`),
  CONSTRAINT `FK_blocked_by_user` FOREIGN KEY (`blocked_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FK_blocked_device` FOREIGN KEY (`device_id`) REFERENCES `device_tracking` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blocked_devices`
--

LOCK TABLES `blocked_devices` WRITE;
/*!40000 ALTER TABLE `blocked_devices` DISABLE KEYS */;
/*!40000 ALTER TABLE `blocked_devices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(60) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Demo Category'),(3,'Finished Goods'),(5,'Machinery'),(4,'Packing Materials'),(2,'Raw Materials'),(8,'Stationery Items'),(6,'Work in Progress');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `device_alerts`
--

DROP TABLE IF EXISTS `device_alerts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `device_alerts` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `alert_type` enum('unrecognized_device','unrecognized_ip','multiple_failed_logins','suspicious_activity','device_blocked','ip_blocked') NOT NULL,
  `user_id` int(11) unsigned DEFAULT NULL,
  `device_id` int(11) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `message` text NOT NULL,
  `severity` enum('low','medium','high','critical') DEFAULT 'medium',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `device_id` (`device_id`),
  KEY `alert_type` (`alert_type`),
  KEY `is_read` (`is_read`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `FK_alert_device` FOREIGN KEY (`device_id`) REFERENCES `device_tracking` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FK_alert_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `device_alerts`
--

LOCK TABLES `device_alerts` WRITE;
/*!40000 ALTER TABLE `device_alerts` DISABLE KEYS */;
INSERT INTO `device_alerts` VALUES (1,'unrecognized_device',1,2,'::1','Unrecognized device detected for user','medium',1,'2025-12-09 19:38:36');
/*!40000 ALTER TABLE `device_alerts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `device_tracking`
--

DROP TABLE IF EXISTS `device_tracking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `device_tracking` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `device_fingerprint` varchar(255) NOT NULL,
  `device_name` varchar(255) DEFAULT NULL,
  `device_type` varchar(50) DEFAULT NULL,
  `operating_system` varchar(100) DEFAULT NULL,
  `browser` varchar(100) DEFAULT NULL,
  `browser_version` varchar(50) DEFAULT NULL,
  `public_ip` varchar(45) DEFAULT NULL,
  `local_ip` varchar(45) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `region` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `is_trusted` tinyint(1) DEFAULT 0,
  `is_blocked` tinyint(1) DEFAULT 0,
  `first_seen` datetime NOT NULL,
  `last_activity` datetime NOT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','disconnected') DEFAULT 'active',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `device_fingerprint` (`device_fingerprint`),
  KEY `public_ip` (`public_ip`),
  KEY `session_id` (`session_id`),
  KEY `last_activity` (`last_activity`),
  CONSTRAINT `FK_device_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `device_tracking`
--

LOCK TABLES `device_tracking` WRITE;
/*!40000 ALTER TABLE `device_tracking` DISABLE KEYS */;
INSERT INTO `device_tracking` VALUES (1,1,'1dc6126','Desktop - Windows 10/11 (Chrome)','Desktop','Windows 10/11','Chrome','142.0.0.0','::1','::1','Local','Local Network','Local',NULL,NULL,1,0,'2025-12-08 21:47:18','2025-12-11 01:23:18','64pts3f0c8fkm2hvi3i4mkd5km','active'),(2,1,'7cdd8497','Desktop - Windows 10/11 (Chrome)','Desktop','Windows 10/11','Chrome','142.0.0.0','::1','::1','Local','Local Network','Local',NULL,NULL,1,0,'2025-12-09 19:38:36','2025-12-09 20:42:39','emq81api9p2dhuc5jep8a78gn7','active');
/*!40000 ALTER TABLE `device_tracking` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoice_items`
--

DROP TABLE IF EXISTS `invoice_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_items`
--

LOCK TABLES `invoice_items` WRITE;
/*!40000 ALTER TABLE `invoice_items` DISABLE KEYS */;
INSERT INTO `invoice_items` VALUES (11,16,45,5,120.00,600.00),(12,17,48,1,30000.00,30000.00),(13,18,46,2,6500.00,13000.00),(14,19,43,1,25.00,25.00),(15,20,43,1,25.00,25.00),(16,21,45,9,120.00,1080.00),(17,22,43,1,25.00,25.00);
/*!40000 ALTER TABLE `invoice_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(50) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoices`
--

LOCK TABLES `invoices` WRITE;
/*!40000 ALTER TABLE `invoices` DISABLE KEYS */;
INSERT INTO `invoices` VALUES (16,'INV-1764873283',36,600.00,'2025-12-04 23:34:43'),(17,'INV-1765122099',38,30000.00,'2025-12-07 20:41:39'),(18,'INV-1765209576',46,13000.00,'2025-12-08 20:59:36'),(19,'INV-1765209655',47,25.00,'2025-12-08 21:00:55'),(20,'INV-1765209716',48,25.00,'2025-12-08 21:01:56'),(21,'INV-1765209926',49,1080.00,'2025-12-08 21:05:26'),(22,'INV-1765398177',50,25.00,'2025-12-11 01:22:57');
/*!40000 ALTER TABLE `invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `login_activities`
--

DROP TABLE IF EXISTS `login_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `login_activities` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `device_id` int(11) unsigned DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `login_status` enum('success','failed') NOT NULL,
  `failure_reason` varchar(255) DEFAULT NULL,
  `session_duration` int(11) DEFAULT NULL COMMENT 'Duration in seconds',
  `login_time` datetime NOT NULL,
  `logout_time` datetime DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `device_id` (`device_id`),
  KEY `ip_address` (`ip_address`),
  KEY `login_time` (`login_time`),
  KEY `login_status` (`login_status`),
  CONSTRAINT `FK_login_device` FOREIGN KEY (`device_id`) REFERENCES `device_tracking` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FK_login_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login_activities`
--

LOCK TABLES `login_activities` WRITE;
/*!40000 ALTER TABLE `login_activities` DISABLE KEYS */;
INSERT INTO `login_activities` VALUES (1,7,'user',1,'::1','success',NULL,NULL,'2025-12-08 21:47:18','2025-12-08 21:47:49','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(2,1,'shoaib',1,'::1','success',NULL,NULL,'2025-12-08 21:47:52',NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(3,1,'shoaib',1,'::1','success',NULL,NULL,'2025-12-08 22:53:48',NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(4,1,'shoaib',1,'::1','success',NULL,NULL,'2025-12-08 22:55:12',NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(5,1,'shoaib',1,'::1','success',NULL,NULL,'2025-12-08 23:06:41',NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(6,1,'shoaib',1,'::1','success',NULL,NULL,'2025-12-08 23:17:36',NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(7,1,'shoaib',1,'::1','success',NULL,NULL,'2025-12-08 23:31:01',NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(8,1,'shoaib',1,'::1','success',NULL,NULL,'2025-12-08 23:48:22','2025-12-08 23:51:02','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(9,1,'shoaib',1,'::1','success',NULL,NULL,'2025-12-08 23:51:15',NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(10,1,'shoaib',1,'::1','success',NULL,NULL,'2025-12-08 23:56:37',NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(11,1,'shoaib',1,'::1','success',NULL,NULL,'2025-12-09 00:09:00',NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(12,1,'shoaib',1,'::1','success',NULL,NULL,'2025-12-09 00:37:31',NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(13,1,'shoaib',1,'::1','success',NULL,NULL,'2025-12-09 18:38:51',NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(14,1,'shoaib',2,'::1','success',NULL,NULL,'2025-12-09 19:38:36',NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(15,1,'shoaib',1,'::1','success',NULL,NULL,'2025-12-09 22:23:41',NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36'),(16,1,'shoaib',1,'::1','success',NULL,NULL,'2025-12-11 01:17:33',NULL,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36');
/*!40000 ALTER TABLE `login_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `media` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `file_name` varchar(255) NOT NULL,
  `file_type` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
INSERT INTO `media` VALUES (5,'Best-Black-Wallpaper-in-HD.jpg','image/jpeg'),(6,'427-600-white.png.thumb_.webp','image/webp'),(7,'1362038-nightmare-fred-bear-wallpaper-1920x1080-images.jpg','image/jpeg'),(8,'WhatsApp Image 2025-05-21 at 08.46.32_dacbdd60.jpg','image/jpeg'),(10,'5d60a2ac-8034-5a2d-8d4c-fd69357b342f_1024x1024@2x.webp','image/webp'),(11,'Black Blue White Tactical eSports Discord Logo (1).png','image/png'),(12,'ink-pen.jpg','image/jpeg'),(13,'keyboard.jpg','image/jpeg'),(14,'laptop.jpg','image/jpeg');
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `total_price` decimal(25,2) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_phone` varchar(50) DEFAULT NULL,
  `customer_address` text DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT 'cash_on_delivery',
  `status` varchar(50) NOT NULL DEFAULT 'Pending',
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,45,1,120.00,NULL,NULL,NULL,'cash_on_delivery','Pending','2025-12-04 16:47:33'),(2,43,1,25.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 16:49:25'),(3,46,1,6500.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 16:57:38'),(4,48,1,30000.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 17:50:12'),(5,49,1,1222.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 17:50:12'),(6,46,1,6500.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 17:50:12'),(7,48,1,30000.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 20:40:37'),(8,46,1,6500.00,NULL,NULL,NULL,'cash_on_delivery','Pending','2025-12-04 20:40:37'),(9,0,1,0.00,NULL,NULL,NULL,'cash_on_delivery','Pending','2025-12-04 20:40:37'),(10,43,1,25.00,NULL,NULL,NULL,'cash_on_delivery','Pending','2025-12-04 20:40:37'),(11,0,2,0.00,NULL,NULL,NULL,'cash_on_delivery','Pending','2025-12-04 20:47:56'),(12,46,2,13000.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 20:47:56'),(13,45,1,120.00,NULL,NULL,NULL,'cash_on_delivery','Pending','2025-12-04 20:47:56'),(14,43,1,25.00,NULL,NULL,NULL,'cash_on_delivery','Pending','2025-12-04 21:27:20'),(15,43,2,50.00,NULL,NULL,NULL,'cash_on_delivery','Pending','2025-12-04 21:40:02'),(16,49,1,1222.00,NULL,NULL,NULL,'cash_on_delivery','Pending','2025-12-04 21:40:02'),(17,46,3,19500.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 21:40:02'),(18,45,9,1080.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 22:01:14'),(19,43,1,25.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 22:01:14'),(20,0,1,0.00,NULL,NULL,NULL,'cash_on_delivery','Pending','2025-12-04 22:01:14'),(21,43,4,100.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 22:06:42'),(22,48,2,60000.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 22:06:52'),(23,46,1,6500.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 22:06:52'),(24,45,1,120.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 22:06:52'),(25,43,1,25.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 22:06:52'),(26,43,3,75.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 22:08:57'),(27,43,1,25.00,NULL,NULL,NULL,'cash_on_delivery','Completed','2025-12-04 22:13:51'),(28,45,1,120.00,'Shoaib Ali Asif','03350591876','Street # 1 .','cash_on_delivery','Completed','2025-12-04 22:46:47'),(29,43,2,50.00,'Shoaib Ali Asif','03350591876','Street # 1 .','cash_on_delivery','Completed','2025-12-04 22:46:47'),(30,46,1,6500.00,'ali','03173053544','morgah','cash_on_delivery','Completed','2025-12-04 23:09:42'),(31,48,2,60000.00,'ahmed','03156660990','Shadaban Colony,Streer#1 , morgah','cash_on_delivery','Completed','2025-12-04 23:38:24'),(32,46,2,13000.00,'ahmed','03156660990','Shadaban Colony,Streer#1 , morgah','cash_on_delivery','Completed','2025-12-04 23:38:24'),(33,45,3,360.00,'ahmed','03156660990','Shadaban Colony,Streer#1 , morgah','cash_on_delivery','Completed','2025-12-04 23:38:24'),(34,43,10,250.00,'ahmed','03156660990','Shadaban Colony,Streer#1 , morgah','cash_on_delivery','Completed','2025-12-04 23:38:24'),(35,43,1,25.00,'Shoaib Ali Asif','923-350-5918','Street # 1 .','cash_on_delivery','Completed','2025-12-07 20:40:40'),(36,48,1,30000.00,'Shoaib Ali Asif','923-350-5918','Street # 1 .','cash_on_delivery','Completed','2025-12-07 20:40:40'),(37,48,2,60000.00,'Shoaib Ali Asif','923-350-5918','Street # 1 .','cash_on_delivery','Completed','2025-12-07 20:59:25'),(38,43,1,25.00,'Taimooor','923-350-5923','Sasdasdasda','cash_on_delivery','Completed','2025-12-08 21:15:45');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders_main`
--

DROP TABLE IF EXISTS `orders_main`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders_main` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders_main`
--

LOCK TABLES `orders_main` WRITE;
/*!40000 ALTER TABLE `orders_main` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders_main` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `quantity` varchar(50) DEFAULT NULL,
  `buy_price` decimal(25,2) DEFAULT NULL,
  `sale_price` decimal(25,2) NOT NULL,
  `categorie_id` int(11) unsigned NOT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `media_id` int(11) DEFAULT 0,
  `date` datetime NOT NULL,
  `expiry_date` date DEFAULT NULL,
  `isdeleted` bit(1) NOT NULL DEFAULT b'0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `categorie_id` (`categorie_id`),
  KEY `media_id` (`media_id`),
  KEY `vendor_id` (`vendor_id`),
  CONSTRAINT `FK_products` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (43,'pens','168',15.00,25.00,8,NULL,12,'2025-12-03 21:34:50','2027-07-31',''),(45,'Phone','91',100.00,120.00,5,NULL,6,'2025-12-04 15:32:51','2025-12-27','\0'),(46,'keyboard','94',6000.00,6500.00,5,NULL,13,'2025-12-04 15:46:13','2026-11-26','\0'),(48,'Vandal','20',20000.00,30000.00,5,NULL,8,'2025-12-04 16:58:18','2025-12-20','\0'),(50,'Laptop','09',130000.00,135000.00,6,1,14,'2025-12-07 21:16:27','2027-11-29','\0');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(25,2) NOT NULL,
  `date` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `SK` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales`
--

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
INSERT INTO `sales` VALUES (35,45,1,120.00,'0000-00-00'),(36,45,5,120.00,'2025-12-04'),(37,48,1,30000.00,'0000-00-00'),(38,48,1,30000.00,'2025-12-07'),(39,48,2,60000.00,'0000-00-00'),(40,43,1,25.00,'0000-00-00'),(41,43,10,250.00,'0000-00-00'),(42,45,3,360.00,'0000-00-00'),(43,46,2,13000.00,'0000-00-00'),(44,48,2,60000.00,'0000-00-00'),(45,46,1,6500.00,'0000-00-00'),(46,46,2,6500.00,'2025-12-08'),(47,43,1,25.00,'2025-12-08'),(48,43,1,25.00,'2025-12-08'),(49,45,9,120.00,'2025-12-08'),(50,43,1,25.00,'2025-12-11');
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `todos`
--

DROP TABLE IF EXISTS `todos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `todos` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `status` enum('pending','in_progress','completed','cancelled') DEFAULT 'pending',
  `due_date` date DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `status` (`status`),
  KEY `priority` (`priority`),
  KEY `due_date` (`due_date`),
  KEY `idx_user_status` (`user_id`,`status`),
  KEY `idx_due_date` (`due_date`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `FK_todo_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `todos`
--

LOCK TABLES `todos` WRITE;
/*!40000 ALTER TABLE `todos` DISABLE KEYS */;
INSERT INTO `todos` VALUES (1,1,'Make Slides','need to make slides for presentation','high','pending','2025-12-10',NULL,'2025-12-09 19:39:39','2025-12-11 01:18:28');
/*!40000 ALTER TABLE `todos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_groups`
--

DROP TABLE IF EXISTS `user_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_groups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_name` varchar(150) NOT NULL,
  `group_level` int(11) NOT NULL,
  `group_status` int(1) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `group_level` (`group_level`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_groups`
--

LOCK TABLES `user_groups` WRITE;
/*!40000 ALTER TABLE `user_groups` DISABLE KEYS */;
INSERT INTO `user_groups` VALUES (1,'Admin',1,1),(3,'User',3,1),(4,'special',2,1);
/*!40000 ALTER TABLE `user_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(60) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_level` int(11) NOT NULL,
  `image` varchar(255) DEFAULT 'no_image.jpg',
  `status` int(1) NOT NULL,
  `last_login` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_level` (`user_level`),
  CONSTRAINT `FK_user` FOREIGN KEY (`user_level`) REFERENCES `user_groups` (`group_level`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Shoaib Ali Asif','Shoaib','d033e22ae348aeb5660fc2140aec35850c4da997',1,'y7yrl6v1.jpg',1,'2025-12-11 01:17:33'),(6,'Ahmed Sher ','Ahmed','d033e22ae348aeb5660fc2140aec35850c4da997',1,'tc4e8vk6.jpg',1,'2025-12-04 15:20:32'),(7,'User','User','7110eda4d09e062aa5e4a390b0a572ac0d2c0220',3,'no_image.jpg',1,'2025-12-08 21:47:18'),(8,'Me','hello','7110eda4d09e062aa5e4a390b0a572ac0d2c0220',2,'no_image.jpg',1,'2025-12-04 16:29:37');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendor_delivery_history`
--

DROP TABLE IF EXISTS `vendor_delivery_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_delivery_history` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL,
  `expected_delivery_date` date DEFAULT NULL,
  `actual_delivery_date` date DEFAULT NULL,
  `product_id` int(11) unsigned DEFAULT NULL,
  `quantity_ordered` int(11) DEFAULT NULL,
  `quantity_received` int(11) DEFAULT NULL,
  `on_time` tinyint(1) DEFAULT 1,
  `quality_rating` int(1) DEFAULT 5 COMMENT '1-5 rating',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `vendor_id` (`vendor_id`),
  KEY `product_id` (`product_id`),
  KEY `order_date` (`order_date`),
  CONSTRAINT `FK_delivery_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FK_delivery_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendor_delivery_history`
--

LOCK TABLES `vendor_delivery_history` WRITE;
/*!40000 ALTER TABLE `vendor_delivery_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `vendor_delivery_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendor_products`
--

DROP TABLE IF EXISTS `vendor_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_products` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `product_id` int(11) unsigned NOT NULL,
  `supply_price` decimal(25,2) DEFAULT NULL,
  `is_primary_supplier` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `vendor_product_unique` (`vendor_id`,`product_id`),
  KEY `vendor_id` (`vendor_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `FK_vendor_products_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_vendor_products_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendor_products`
--

LOCK TABLES `vendor_products` WRITE;
/*!40000 ALTER TABLE `vendor_products` DISABLE KEYS */;
INSERT INTO `vendor_products` VALUES (1,1,50,130000.00,1,'2025-12-08 21:46:10');
/*!40000 ALTER TABLE `vendor_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendor_ratings`
--

DROP TABLE IF EXISTS `vendor_ratings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_ratings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `rated_by` int(11) unsigned DEFAULT NULL COMMENT 'User ID who rated',
  `overall_rating` decimal(3,2) DEFAULT 0.00 COMMENT '1.00 to 5.00',
  `price_rating` int(1) DEFAULT 5 COMMENT '1-5',
  `quality_rating` int(1) DEFAULT 5 COMMENT '1-5',
  `delivery_rating` int(1) DEFAULT 5 COMMENT '1-5',
  `service_rating` int(1) DEFAULT 5 COMMENT '1-5',
  `communication_rating` int(1) DEFAULT 5 COMMENT '1-5',
  `comments` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `vendor_id` (`vendor_id`),
  KEY `rated_by` (`rated_by`),
  CONSTRAINT `FK_rating_user` FOREIGN KEY (`rated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FK_rating_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendor_ratings`
--

LOCK TABLES `vendor_ratings` WRITE;
/*!40000 ALTER TABLE `vendor_ratings` DISABLE KEYS */;
/*!40000 ALTER TABLE `vendor_ratings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendors`
--

DROP TABLE IF EXISTS `vendors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contact` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `payment_terms` text DEFAULT NULL,
  `rating` decimal(3,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_name` (`name`),
  KEY `idx_status` (`status`),
  KEY `idx_rating` (`rating`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendors`
--

LOCK TABLES `vendors` WRITE;
/*!40000 ALTER TABLE `vendors` DISABLE KEYS */;
INSERT INTO `vendors` VALUES (1,'Shoaib Ali Asif',NULL,'03173053544',NULL,'03173053544','Street # 1 . 2 3',NULL,0.00,NULL,'active','2025-12-08 21:45:18','2025-12-08 21:45:18');
/*!40000 ALTER TABLE `vendors` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-11  1:23:19
