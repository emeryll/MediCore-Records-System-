/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: medicore_records
-- ------------------------------------------------------
-- Server version	10.11.19-MariaDB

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
-- Current Database: `medicore_records`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `medicore_records` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `medicore_records`;

--
-- Table structure for table `accounts`
--

DROP TABLE IF EXISTS `accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `accounts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` varchar(20) NOT NULL,
  `first_name` varchar(80) DEFAULT NULL,
  `middle_name` varchar(80) DEFAULT NULL,
  `last_name` varchar(80) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(30) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active',
  `department` varchar(100) NOT NULL DEFAULT '',
  `specialty` varchar(120) NOT NULL DEFAULT '',
  `license_number` varchar(60) NOT NULL DEFAULT '',
  `birthdate` varchar(40) NOT NULL DEFAULT '',
  `last_login` varchar(60) NOT NULL DEFAULT 'Never',
  `created_at` varchar(40) NOT NULL,
  `phone` varchar(50) NOT NULL DEFAULT '',
  `phone_verified` int(11) NOT NULL DEFAULT 0,
  `country` varchar(100) NOT NULL DEFAULT 'Philippines',
  `province` varchar(100) NOT NULL DEFAULT '',
  `city` varchar(100) NOT NULL DEFAULT '',
  `barangay` varchar(100) NOT NULL DEFAULT '',
  `street` varchar(255) NOT NULL DEFAULT '',
  `postal_code` varchar(30) NOT NULL DEFAULT '',
  `sex` varchar(30) NOT NULL DEFAULT 'Not specified',
  `force_password_change` int(11) NOT NULL DEFAULT 0,
  `set_password_token` varchar(120) NOT NULL DEFAULT '',
  `set_password_expires_at` bigint(20) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts`
--

LOCK TABLES `accounts` WRITE;
/*!40000 ALTER TABLE `accounts` DISABLE KEYS */;
INSERT INTO `accounts` VALUES
(1,'A-0001','Medea',NULL,'Solon','solonmedea582@gmail.com','$2y$10$oB26t/nrl96ORBdE333Vw.YqRfKLnJdoUynw1KGoX9b7RLZd7lN.y','Admin','Active','','','','','Nov 12, 2026 · 17:05','Oct 29, 2026 · 07:35','09171234567',1,'Philippines','','','','','','Not specified',0,'',0),
(2,'D-1001','Meryll','Silvano','Evangelista','evangelistameryll@gmail.com','$2y$10$Xkcqej5WDf7uEErflfhpKOg/W/PKRksPxXOMfZ7Msa3HTh7uESth.','Doctor','Active','General Medicine','Internal Medicine','12345678','','Dec 13, 2026 · 08:17','Oct 29, 2026 · 09:01','09181234567',1,'Philippines','','','','','','Not specified',0,'',0),
(3,'P-1001',NULL,NULL,NULL,'evangelistamerylljoy@gmail.com','$2y$10$6Vzx2N0F6d6EUUHJEKqOa.Czoqst/QrprDXFJIE2Mf0QqMa667MfO','Patient','Active','','','','Apr 25, 2007','Oct 29, 2026 · 11:02','Oct 29, 2026 · 09:03','09211234567',1,'Philippines','','','','','','Not specified',0,'',0),
(4,'S-1001','Jereme','Silvano','Evangelista','evangelistajereme@gmail.com','$2y$10$RTCglV4cqujJ6nnyH3F/be6MZVE8ZqCZGdDpate6/q9QSnUjrplEe','Staff','Active','General Medicine','','','','Dec 13, 2026 · 08:12','Oct 29, 2026 · 10:04','09191234567',1,'Philippines','','','','','','Not specified',0,'',0),
(5,'C-1001','Jae','Silvano','Evangelista','evangelistamerylljae@gmail.com','$2y$10$uNapGdVaZl6dLOFGMh6dCel1JR4IlwOmdyL83r2FybfTve4hW2N9K','Cashier','Active','General Medicine','','','','Nov 09, 2026 · 07:33','Oct 29, 2026 · 10:49','09201234567',1,'Philippines','','','','','','Not specified',0,'',0),
(7,'P-1003',NULL,NULL,NULL,NULL,'$2y$10$zz6Ziu3FwUUZ0Zr942fv0.M8shOo7tJW6NP0y5saR.Ps1Lnsjn6Ti','Patient','Active','','','','Aug 15, 2016','Nov 08, 2026 · 08:38','Nov 08, 2026 · 08:33','09222222222',1,'Philippines','','','','','','Male',0,'',0),
(9,'S-1002','Mjoy',NULL,'Evangelista','evangelistamerylljoy25@gmail.com','$2y$10$6ZSCO5yFtP7/5J0Aj2ZuwOhQwZRzKd.cU8ZLD/.coJ.waZQ3Hp/f2','Staff','Active','','','','Apr 28, 2007','Nov 12, 2026 · 16:22','Nov 12, 2026 · 16:13','09444444444',0,'Philippines','Zamboanga del Sur','Zamboanga City','Baliwasan','N/A','7000','Female',0,'',0),
(10,'P-1005',NULL,NULL,NULL,NULL,'$2y$12$r.Zvv34L3AQpJ5NW8417/OS6wl4owl.6ed2SCrzj6mAoGBG7kxK8G','Patient','Active','','','','May 09, 2007','Never','Dec 13, 2026 · 08:08','09333333333',1,'Philippines','','','','','','Male',0,'',0);
/*!40000 ALTER TABLE `accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `address_history`
--

DROP TABLE IF EXISTS `address_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `address_history` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `owner_type` varchar(20) NOT NULL,
  `owner_id` varchar(40) NOT NULL,
  `old_country` varchar(100) DEFAULT '',
  `old_province` varchar(100) DEFAULT '',
  `old_city` varchar(100) DEFAULT '',
  `old_barangay` varchar(100) DEFAULT '',
  `old_street` varchar(255) DEFAULT '',
  `old_postal_code` varchar(30) DEFAULT '',
  `old_address` varchar(255) DEFAULT '',
  `new_country` varchar(100) DEFAULT '',
  `new_province` varchar(100) DEFAULT '',
  `new_city` varchar(100) DEFAULT '',
  `new_barangay` varchar(100) DEFAULT '',
  `new_street` varchar(255) DEFAULT '',
  `new_postal_code` varchar(30) DEFAULT '',
  `new_address` varchar(255) DEFAULT '',
  `changed_by_user_id` varchar(40) NOT NULL,
  `active_role` varchar(30) NOT NULL,
  `reason` text DEFAULT NULL,
  `changed_at` varchar(40) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `address_history`
--

LOCK TABLES `address_history` WRITE;
/*!40000 ALTER TABLE `address_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `address_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admissions`
--

DROP TABLE IF EXISTS `admissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `room_number` varchar(40) NOT NULL,
  `admitted_date` varchar(40) NOT NULL,
  `doctor_id` varchar(30) DEFAULT NULL,
  `reason` text NOT NULL,
  `admission_id` varchar(30) NOT NULL DEFAULT '',
  `mrn` varchar(30) NOT NULL DEFAULT '',
  `department` varchar(100) NOT NULL DEFAULT 'Internal Medicine',
  `bed_label` varchar(50) NOT NULL DEFAULT 'Bed A',
  `status` varchar(30) NOT NULL DEFAULT 'Admitted',
  `clinical_notes_json` longtext DEFAULT NULL,
  `discharge_order` text DEFAULT NULL,
  `final_diagnosis` text DEFAULT NULL,
  `billing_clearance` varchar(30) NOT NULL DEFAULT 'Pending',
  `clearance_reason` text DEFAULT NULL,
  `cleared_by` varchar(120) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=91 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admissions`
--

LOCK TABLES `admissions` WRITE;
/*!40000 ALTER TABLE `admissions` DISABLE KEYS */;
INSERT INTO `admissions` VALUES
(90,'Room 102','Oct 29, 2026','D-1001','Assigned via Rooms','ADM-1036','MRN-1001','Internal Medicine','Bed A','Admitted','[]','','','Pending','','');
/*!40000 ALTER TABLE `admissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `app_store`
--

DROP TABLE IF EXISTS `app_store`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_store` (
  `store_key` varchar(64) NOT NULL,
  `store_value` longtext NOT NULL,
  `updated_at` varchar(40) NOT NULL,
  PRIMARY KEY (`store_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `app_store`
--

LOCK TABLES `app_store` WRITE;
/*!40000 ALTER TABLE `app_store` DISABLE KEYS */;
INSERT INTO `app_store` VALUES
('admin_id_claimed','1','2026-10-29 07:35:38'),
('archive','[]','2026-10-29 07:52:14'),
('beds','[{\"bed_id\":\"Room 101 - Bed A\",\"room_no\":\"101\",\"bed_code\":\"Bed A\",\"ward\":\"General Ward\",\"room_type\":\"Ward\",\"floor\":\"1st Floor\",\"rate\":1500,\"status\":\"Vacant\",\"patient\":\"—\",\"mrn\":\"\",\"admitted_date\":\"\",\"doctor\":\"\",\"maintenance_reason\":\"\",\"active\":true},{\"bed_id\":\"Room 101 - Bed B\",\"room_no\":\"101\",\"bed_code\":\"Bed B\",\"ward\":\"General Ward\",\"room_type\":\"Ward\",\"floor\":\"1st Floor\",\"rate\":1500,\"status\":\"Vacant\",\"patient\":\"—\",\"mrn\":\"\",\"admitted_date\":\"\",\"doctor\":\"\",\"maintenance_reason\":\"\",\"active\":true},{\"bed_id\":\"Room 101 - Bed C\",\"room_no\":\"101\",\"bed_code\":\"Bed C\",\"ward\":\"General Ward\",\"room_type\":\"Ward\",\"floor\":\"1st Floor\",\"rate\":1500,\"status\":\"Vacant\",\"patient\":\"—\",\"mrn\":\"\",\"admitted_date\":\"\",\"doctor\":\"\",\"maintenance_reason\":\"\",\"active\":true},{\"bed_id\":\"Room 102 - Bed A\",\"room_no\":\"102\",\"bed_code\":\"Bed A\",\"ward\":\"General Ward\",\"room_type\":\"Ward\",\"floor\":\"1st Floor\",\"rate\":1500,\"status\":\"Vacant\",\"patient\":\"—\",\"mrn\":\"\",\"admitted_date\":\"\",\"doctor\":\"\",\"maintenance_reason\":\"\",\"active\":true},{\"bed_id\":\"Room 102 - Bed B\",\"room_no\":\"102\",\"bed_code\":\"Bed B\",\"ward\":\"General Ward\",\"room_type\":\"Ward\",\"floor\":\"1st Floor\",\"rate\":1500,\"status\":\"Vacant\",\"patient\":\"—\",\"mrn\":\"\",\"admitted_date\":\"\",\"doctor\":\"\",\"maintenance_reason\":\"\",\"active\":true},{\"bed_id\":\"Room 201 - Bed A\",\"room_no\":\"201\",\"bed_code\":\"Bed A\",\"ward\":\"Pediatrics Ward\",\"room_type\":\"Semi-Private\",\"floor\":\"2nd Floor\",\"rate\":2500,\"status\":\"Vacant\",\"patient\":\"—\",\"mrn\":\"\",\"admitted_date\":\"\",\"doctor\":\"\",\"maintenance_reason\":\"\",\"active\":true},{\"bed_id\":\"Room 201 - Bed B\",\"room_no\":\"201\",\"bed_code\":\"Bed B\",\"ward\":\"Pediatrics Ward\",\"room_type\":\"Semi-Private\",\"floor\":\"2nd Floor\",\"rate\":2500,\"status\":\"Vacant\",\"patient\":\"—\",\"mrn\":\"\",\"admitted_date\":\"\",\"doctor\":\"\",\"maintenance_reason\":\"\",\"active\":true},{\"bed_id\":\"Room 202 - Bed A\",\"room_no\":\"202\",\"bed_code\":\"Bed A\",\"ward\":\"Maternal & OB-GYN Ward\",\"room_type\":\"Semi-Private\",\"floor\":\"2nd Floor\",\"rate\":2500,\"status\":\"Vacant\",\"patient\":\"—\",\"mrn\":\"\",\"admitted_date\":\"\",\"doctor\":\"\",\"maintenance_reason\":\"\",\"active\":true},{\"bed_id\":\"Room 202 - Bed B\",\"room_no\":\"202\",\"bed_code\":\"Bed B\",\"ward\":\"Maternal & OB-GYN Ward\",\"room_type\":\"Semi-Private\",\"floor\":\"2nd Floor\",\"rate\":2500,\"status\":\"Vacant\",\"patient\":\"—\",\"mrn\":\"\",\"admitted_date\":\"\",\"doctor\":\"\",\"maintenance_reason\":\"\",\"active\":true},{\"bed_id\":\"Room 301 - Bed 1\",\"room_no\":\"301\",\"bed_code\":\"Bed 1\",\"ward\":\"Medical-Surgical Private\",\"room_type\":\"Private\",\"floor\":\"3rd Floor\",\"rate\":4200,\"status\":\"Vacant\",\"patient\":\"—\",\"mrn\":\"\",\"admitted_date\":\"\",\"doctor\":\"\",\"maintenance_reason\":\"\",\"active\":true},{\"bed_id\":\"Room 302 - Bed 1\",\"room_no\":\"302\",\"bed_code\":\"Bed 1\",\"ward\":\"Heart & Vascular Unit\",\"room_type\":\"Private\",\"floor\":\"3rd Floor\",\"rate\":4500,\"status\":\"Vacant\",\"patient\":\"—\",\"mrn\":\"\",\"admitted_date\":\"\",\"doctor\":\"\",\"maintenance_reason\":\"\",\"active\":true},{\"bed_id\":\"ICU-01 - Bed 1\",\"room_no\":\"ICU-01\",\"bed_code\":\"Bed 1\",\"ward\":\"Intensive Care Unit (ICU)\",\"room_type\":\"ICU\",\"floor\":\"2nd Floor\",\"rate\":7500,\"status\":\"Vacant\",\"patient\":\"—\",\"mrn\":\"\",\"admitted_date\":\"\",\"doctor\":\"\",\"maintenance_reason\":\"\",\"active\":true},{\"bed_id\":\"ICU-01 - Bed 2\",\"room_no\":\"ICU-01\",\"bed_code\":\"Bed 2\",\"ward\":\"Intensive Care Unit (ICU)\",\"room_type\":\"ICU\",\"floor\":\"2nd Floor\",\"rate\":7500,\"status\":\"Vacant\",\"patient\":\"—\",\"mrn\":\"\",\"admitted_date\":\"\",\"doctor\":\"\",\"maintenance_reason\":\"\",\"active\":true},{\"bed_id\":\"Suite 401 - Bed 1\",\"room_no\":\"Suite 401\",\"bed_code\":\"Bed 1\",\"ward\":\"Executive Wing\",\"room_type\":\"Suite\",\"floor\":\"4th Floor\",\"rate\":9500,\"status\":\"Vacant\",\"patient\":\"—\",\"mrn\":\"\",\"admitted_date\":\"\",\"doctor\":\"\",\"maintenance_reason\":\"\",\"active\":true}]','2026-12-13 08:34:20'),
('doctor_schedules','[]','2026-12-13 08:34:20'),
('notifications','{\"0\":{\"title\":\"Payment receipt issued (OR-1002)\",\"detail\":\"Official receipt OR-1002 for $150.00 received via Cash for Bill #BILL-1002 (Balance: $0.00).\",\"time\":\"Just now\",\"unread\":true,\"role\":\"Patient\",\"user_id\":\"P-1001\"},\"1\":{\"title\":\"Payment receipt issued (OR-1001)\",\"detail\":\"Official receipt OR-1001 for $150.00 received via Cash for Bill #BILL-1003 (Balance: $0.00).\",\"time\":\"Just now\",\"unread\":true,\"role\":\"Patient\",\"user_id\":\"P-1001\"},\"2\":{\"title\":\"New visit summary available\",\"detail\":\"Dr. Dr. Meryll Silvano Evangelista completed your consultation summary and prescribed 1 medication(s).\",\"time\":\"Just now\",\"unread\":true,\"role\":\"Patient\",\"user_id\":\"P-1001\"},\"3\":{\"title\":\"New visit summary available\",\"detail\":\"Dr. Dr. Meryll Silvano Evangelista completed your consultation summary and prescribed 0 medication(s).\",\"time\":\"Just now\",\"unread\":true,\"role\":\"Patient\",\"user_id\":\"P-1001\"},\"Admin\":[],\"Staff\":[],\"Doctor\":[],\"Patient\":[]}','2026-12-13 08:34:20'),
('price_list','[{\"code\":\"PRC-101\",\"name\":\"General Outpatient Consultation\",\"category\":\"Consultation\",\"department\":\"Internal Medicine\",\"price\":600,\"status\":\"Active\",\"id\":\"PRC-101\",\"active\":true},{\"code\":\"PRC-102\",\"name\":\"Specialist Consultation\",\"category\":\"Consultation\",\"department\":\"All Departments\",\"price\":850,\"status\":\"Active\",\"id\":\"PRC-102\",\"active\":true},{\"code\":\"PRC-103\",\"name\":\"Follow-up Consultation\",\"category\":\"Consultation\",\"department\":\"All Departments\",\"price\":500,\"status\":\"Active\",\"id\":\"PRC-103\",\"active\":true},{\"code\":\"PRC-104\",\"name\":\"Emergency Room Evaluation\",\"category\":\"Consultation\",\"department\":\"Emergency Medicine\",\"price\":1200,\"status\":\"Active\",\"id\":\"PRC-104\",\"active\":true},{\"code\":\"LAB-201\",\"name\":\"Complete Blood Count (CBC)\",\"category\":\"Laboratory\",\"department\":\"Clinical Laboratory\",\"price\":350,\"status\":\"Active\",\"id\":\"LAB-201\",\"active\":true},{\"code\":\"LAB-202\",\"name\":\"Urinalysis (Routine)\",\"category\":\"Laboratory\",\"department\":\"Clinical Laboratory\",\"price\":200,\"status\":\"Active\",\"id\":\"LAB-202\",\"active\":true},{\"code\":\"LAB-203\",\"name\":\"Fasting Blood Sugar (FBS)\",\"category\":\"Laboratory\",\"department\":\"Clinical Laboratory\",\"price\":280,\"status\":\"Active\",\"id\":\"LAB-203\",\"active\":true},{\"code\":\"LAB-204\",\"name\":\"Lipid Panel (Cholesterol\\/Triglycerides)\",\"category\":\"Laboratory\",\"department\":\"Clinical Laboratory\",\"price\":850,\"status\":\"Active\",\"id\":\"LAB-204\",\"active\":true},{\"code\":\"LAB-205\",\"name\":\"Metabolic Panel (Electrolytes\\/Creatinine)\",\"category\":\"Laboratory\",\"department\":\"Clinical Laboratory\",\"price\":1100,\"status\":\"Active\",\"id\":\"LAB-205\",\"active\":true},{\"code\":\"LAB-206\",\"name\":\"Liver Function Test (SGPT\\/SGOT)\",\"category\":\"Laboratory\",\"department\":\"Clinical Laboratory\",\"price\":750,\"status\":\"Active\",\"id\":\"LAB-206\",\"active\":true},{\"code\":\"LAB-207\",\"name\":\"Thyroid Function (TSH \\/ FT4)\",\"category\":\"Laboratory\",\"department\":\"Clinical Laboratory\",\"price\":1450,\"status\":\"Active\",\"id\":\"LAB-207\",\"active\":true},{\"code\":\"RAD-301\",\"name\":\"Chest X-Ray (PA View)\",\"category\":\"Laboratory\",\"department\":\"Radiology & Diagnostic Imaging\",\"price\":650,\"status\":\"Active\",\"id\":\"RAD-301\",\"active\":true},{\"code\":\"RAD-302\",\"name\":\"Electrocardiogram (ECG)\",\"category\":\"Laboratory\",\"department\":\"Cardiology\",\"price\":600,\"status\":\"Active\",\"id\":\"RAD-302\",\"active\":true},{\"code\":\"RAD-303\",\"name\":\"2D Echocardiography with Doppler\",\"category\":\"Laboratory\",\"department\":\"Cardiology\",\"price\":3500,\"status\":\"Active\",\"id\":\"RAD-303\",\"active\":true},{\"code\":\"RM-501\",\"name\":\"General Ward Bed (Per Day)\",\"category\":\"Room Rate\",\"department\":\"Inpatient\",\"price\":1500,\"status\":\"Active\",\"id\":\"RM-501\",\"active\":true},{\"code\":\"RM-502\",\"name\":\"Semi-Private Room (Per Day)\",\"category\":\"Room Rate\",\"department\":\"Inpatient\",\"price\":2500,\"status\":\"Active\",\"id\":\"RM-502\",\"active\":true},{\"code\":\"RM-503\",\"name\":\"Private Room (Per Day)\",\"category\":\"Room Rate\",\"department\":\"Inpatient\",\"price\":4200,\"status\":\"Active\",\"id\":\"RM-503\",\"active\":true},{\"code\":\"RM-504\",\"name\":\"Intensive Care Unit - ICU (Per Day)\",\"category\":\"Room Rate\",\"department\":\"Inpatient\",\"price\":7500,\"status\":\"Active\",\"id\":\"RM-504\",\"active\":true},{\"code\":\"RM-505\",\"name\":\"Executive Suite (Per Day)\",\"category\":\"Room Rate\",\"department\":\"Inpatient\",\"price\":9500,\"status\":\"Active\",\"id\":\"RM-505\",\"active\":true}]','2026-12-13 08:34:20'),
('roles','[[\"Doctor\",\"Clinical records and appointments\",0,[\"View patients\",\"Edit patients\",\"View medical records\",\"Edit medical records\",\"Manage appointments\",\"Manage admissions\",\"Manage billing\",\"View lab results\"],\"patient\"],[\"Front desk\",\"Registration and scheduling\",0,[\"View patients\",\"Edit patients\",\"Manage appointments\",\"Manage admissions\",\"Manage billing\"],\"users\"],[\"Patient\",\"Patient portal access for appointments, records, and billing\",0,[\"View medical records\",\"Manage appointments\",\"View lab results\"],\"patient\"]]','2026-10-29 07:52:14');
/*!40000 ALTER TABLE `app_store` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `appointments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `patient_id` varchar(20) NOT NULL DEFAULT '',
  `slot_time` varchar(20) NOT NULL,
  `visit_type` varchar(80) NOT NULL DEFAULT 'Consultation',
  `status` varchar(30) NOT NULL DEFAULT 'Confirmed',
  `complaint` text NOT NULL,
  `doctor_id` varchar(30) DEFAULT NULL,
  `department` varchar(100) NOT NULL,
  `appt_date` varchar(40) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `appointments`
--

LOCK TABLES `appointments` WRITE;
/*!40000 ALTER TABLE `appointments` DISABLE KEYS */;
INSERT INTO `appointments` VALUES
(95,'MRN-001002','08:30','Consultation','Scheduled','hello','D-1001','General Medicine','Dec 18, 2026'),
(96,'MRN-001005','15:30','Consultation','In consultation','please','D-1001','General Medicine','Dec 31, 2026'),
(97,'MRN-001005','16:00','Consultation','In consultation','hi','D-1001','General Medicine','Dec 17, 2026'),
(98,'MRN-1001','09:00','Consultation','Completed','knsfkm','D-1001','General Medicine','Oct 30, 2026');
/*!40000 ALTER TABLE `appointments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `archive_records`
--

DROP TABLE IF EXISTS `archive_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `archive_records` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `archive_code` varchar(30) NOT NULL,
  `subject_name` varchar(150) NOT NULL,
  `record_type` varchar(60) NOT NULL,
  `archived_date` varchar(40) NOT NULL,
  `archived_by` varchar(150) NOT NULL,
  `payload_json` longtext DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `archive_code` (`archive_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `archive_records`
--

LOCK TABLES `archive_records` WRITE;
/*!40000 ALTER TABLE `archive_records` DISABLE KEYS */;
/*!40000 ALTER TABLE `archive_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `actor_name` varchar(150) NOT NULL,
  `action` varchar(40) NOT NULL,
  `table_name` varchar(60) NOT NULL,
  `record_id` varchar(60) NOT NULL,
  `logged_at` varchar(60) NOT NULL,
  `actor_role` varchar(40) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1694 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES
(1655,'Medea Solon','Created','accounts','#A-0001','Oct 29, 2026 · 07:35','Administrator'),
(1656,'Medea Solon','Created','users','#D-1001','Oct 29, 2026 · 09:01','Administrator'),
(1657,'Meryll Joy Evangelista','Created','accounts','#MRN-001001','Oct 29, 2026 · 09:03','Patient'),
(1658,'Medea Solon','Created','rooms','Room 102','Oct 29, 2026 · 09:35','Administrator'),
(1659,'Medea Solon','Created','users','#S-1001','Oct 29, 2026 · 10:04','Administrator'),
(1660,'Jereme Silvano Evangelista','Created','rooms','Room 101','Oct 29, 2026 · 10:33','Front desk'),
(1661,'Medea Solon','Created','users','#C-1001','Oct 29, 2026 · 10:49','Administrator'),
(1662,'Meryll Joy Evangelista','Created','appointments','#APT-4296','Oct 29, 2026 · 11:06','Patient'),
(1663,'Dr. Meryll Silvano Evangelista','Created','medical_records','#REC-347C0C','Oct 29, 2026 · 11:09','Doctor'),
(1664,'Dr. Meryll Silvano Evangelista','Created','medical_records','#REC-709B8C','Oct 29, 2026 · 11:39','Doctor'),
(1665,'Dr. Meryll Silvano Evangelista','Created','medical_records','#REC-346859','Oct 29, 2026 · 11:52','Doctor'),
(1666,'Jae Silvano Evangelista','Collected','payments','OR-1001','Oct 29, 2026 · 13:35','Staff'),
(1667,'Jae Silvano Evangelista','Collected','payments','OR-1002','Oct 29, 2026 · 14:14','Staff'),
(1668,'Medea Solon','Sign in','accounts','#A-0001','Nov 06, 2026 · 02:22','Administrator'),
(1669,'Medea Solon','Sign in','accounts','#A-0001','Nov 06, 2026 · 15:18','Administrator'),
(1670,'Jereme Silvano Evangelista','Registered patient','patients','MRN-1003','Nov 08, 2026 · 08:27','Staff'),
(1671,'Tommy Test acting as Patient','Activated account','accounts','#MRN-001003','Nov 08, 2026 · 08:33','Patient'),
(1672,'Jereme Silvano Evangelista acting as Staff','Sign in','accounts','#S-1001','Nov 08, 2026 · 08:34','Staff'),
(1673,'Jereme Silvano Evangelista','Registered patient','patients','MRN-1004','Nov 08, 2026 · 08:36','Staff'),
(1674,'Medea Solon acting as Admin','Linked patient profile','patient_account_links','#MRN-1004','Nov 08, 2026 · 08:38','Administrator'),
(1675,'Tommy Test acting as Patient','Sign in','accounts','#MRN-001003','Nov 08, 2026 · 08:38','Patient'),
(1676,'Jae acting as Cashier','Blocked conflict-of-interest attempt: Ca','bills','#BILL-1001','Nov 08, 2026 · 09:34','Cashier'),
(1677,'Jae Silvano Evangelista acting as Cashier','Sign in','accounts','#C-1001','Nov 09, 2026 · 07:33','Cashier'),
(1678,'Jae Silvano Evangelista acting as Cashier','Collected payment (Cash)','payments','OR-1003','Nov 09, 2026 · 07:35','Cashier'),
(1679,'Medea Solon acting as Admin','Sign in','accounts','#A-0001','Nov 12, 2026 · 16:02','Administrator'),
(1680,'Medea Solon acting as Admin','Created Staff account (Pending activatio','users','#S-1002','Nov 12, 2026 · 16:13','Administrator'),
(1681,'Mjoy Evangelista acting as Staff','Activated account and set personal passw','accounts','#S-1002','Nov 12, 2026 · 16:22','Staff'),
(1682,'Mjoy Evangelista acting as Staff','Sign in','accounts','#S-1002','Nov 12, 2026 · 16:22','Staff'),
(1683,'Jereme Silvano Evangelista acting as Staff','Sign in','accounts','#S-1001','Dec 13, 2026 · 08:01','Staff'),
(1684,'Jereme Silvano Evangelista acting as Staff','Registered patient','patients','MRN-001005','Dec 13, 2026 · 08:04','Staff'),
(1685,'Jereme Silvano Evangelista acting as Staff','Sign out','accounts','#S-1001','Dec 13, 2026 · 08:07','Staff'),
(1686,'Franco Huerta acting as Patient','Linked patient profile','patient_account_links','#MRN-1005','Dec 13, 2026 · 08:08','Patient'),
(1687,'Franco Huerta acting as Patient','Activated account','accounts','#MRN-001005','Dec 13, 2026 · 08:08','Patient'),
(1688,'Franco Huerta acting as Patient','Booked','appointments','#APT-9482','Dec 13, 2026 · 08:09','Patient'),
(1689,'Franco Huerta acting as Patient','Booked','appointments','#APT-8983','Dec 13, 2026 · 08:12','Patient'),
(1690,'Jereme Silvano Evangelista acting as Staff','Sign in','accounts','#S-1001','Dec 13, 2026 · 08:12','Staff'),
(1691,'Jereme Silvano Evangelista acting as Staff','Checked-in','appointments','#APT-1000','Dec 13, 2026 · 08:13','Staff'),
(1692,'Meryll Silvano Evangelista acting as Doctor','Sign in','accounts','#D-1001','Dec 13, 2026 · 08:17','Doctor'),
(1693,'Jereme Silvano Evangelista acting as Staff','Booked','appointments','#APT-3818','Dec 13, 2026 · 08:34','Staff');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bills`
--

DROP TABLE IF EXISTS `bills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bills` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `bill_no` varchar(40) NOT NULL DEFAULT '',
  `patient_id` varchar(30) DEFAULT NULL,
  `amount` varchar(40) NOT NULL,
  `paid_amount` varchar(40) NOT NULL DEFAULT '0',
  `status` varchar(30) NOT NULL DEFAULT 'Unpaid',
  `issued_date` varchar(40) NOT NULL,
  `receipt_path` varchar(255) DEFAULT NULL,
  `items_json` longtext DEFAULT NULL,
  `patient_address` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=281 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bills`
--

LOCK TABLES `bills` WRITE;
/*!40000 ALTER TABLE `bills` DISABLE KEYS */;
INSERT INTO `bills` VALUES
(277,'BILL-1001','MRN-1001','₱240.00','0.00','Unpaid','Oct 29, 2026',NULL,'[[\"Outpatient consultation & physician fee\",1,\"$156.00\",\"$156.00\"],[\"Laboratory & diagnostic services\",1,\"$84.00\",\"$84.00\"]]','—'),
(278,'BILL-1002','MRN-1001','₱150.00','150.00','Paid','Oct 29, 2026',NULL,'[[\"Doctor Consultation Fee (Consultation)\",1,\"$150.00\",\"$150.00\"]]','—'),
(279,'BILL-1003','MRN-1001','₱150.00','150.00','Paid','Oct 29, 2026',NULL,'[[\"Doctor Consultation Fee (Consultation)\",1,\"$150.00\",\"$150.00\"]]','—'),
(280,'BILL-1004','MRN-1001','₱215.00','215.00','Paid','Oct 29, 2026',NULL,'[[\"Doctor Consultation Fee (Consultation)\",1,\"$150.00\",\"$150.00\"],[\"Lipid panel (Diagnostic Lab Order)\",1,\"$65.00\",\"$65.00\"]]','—');
/*!40000 ALTER TABLE `bills` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `departments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `head_doctor_id` varchar(30) DEFAULT NULL,
  `location` varchar(100) NOT NULL DEFAULT 'Main Wing',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=496 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departments`
--

LOCK TABLES `departments` WRITE;
/*!40000 ALTER TABLE `departments` DISABLE KEYS */;
INSERT INTO `departments` VALUES
(487,'Internal Medicine',NULL,'2nd Floor · Main Medical Wing'),
(488,'Cardiology',NULL,'2nd Floor · Heart & Vascular Center'),
(489,'Pediatrics & Neonatology',NULL,'3rd Floor · Maternal & Child Wing'),
(490,'Obstetrics & Gynecology',NULL,'3rd Floor · Maternal & Child Wing'),
(491,'General Surgery',NULL,'2nd Floor · Surgical Pavilion'),
(492,'Orthopedics',NULL,'2nd Floor · Bone & Joint Center'),
(493,'Emergency Medicine',NULL,'Ground Floor · ER Complex'),
(494,'Nephrology & Hemodialysis',NULL,'Ground Floor · Dialysis Center'),
(495,'Radiology & Diagnostic Imaging',NULL,'Ground Floor · Diagnostic Wing');
/*!40000 ALTER TABLE `departments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `discharges`
--

DROP TABLE IF EXISTS `discharges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `discharges` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `room_number` varchar(40) NOT NULL,
  `discharged_date` varchar(40) NOT NULL,
  `proof_path` varchar(255) DEFAULT NULL,
  `discharged_ts` bigint(20) NOT NULL DEFAULT 0,
  `doctor_id` varchar(30) DEFAULT NULL,
  `mrn` varchar(30) NOT NULL DEFAULT '',
  `bed_label` varchar(50) NOT NULL DEFAULT 'Bed A',
  `doctor_name` varchar(150) NOT NULL DEFAULT '',
  `admitted_date` varchar(40) NOT NULL DEFAULT '',
  `discharge_type` varchar(80) NOT NULL DEFAULT 'Recovered / Improved',
  `final_diagnosis` text DEFAULT NULL,
  `length_of_stay` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `discharges`
--

LOCK TABLES `discharges` WRITE;
/*!40000 ALTER TABLE `discharges` DISABLE KEYS */;
/*!40000 ALTER TABLE `discharges` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lab_results`
--

DROP TABLE IF EXISTS `lab_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `lab_results` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `test_code` varchar(30) NOT NULL,
  `record_code` varchar(30) NOT NULL DEFAULT '',
  `patient_id` varchar(20) NOT NULL DEFAULT '',
  `doctor_id` varchar(30) DEFAULT NULL,
  `doctor_name` varchar(150) NOT NULL DEFAULT '',
  `test_name` varchar(120) NOT NULL,
  `priority` varchar(30) NOT NULL DEFAULT 'Routine',
  `status` varchar(30) NOT NULL DEFAULT 'Pending',
  `clinical_notes` text DEFAULT NULL,
  `results_json` text DEFAULT NULL,
  `collected_date` varchar(40) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lab_results`
--

LOCK TABLES `lab_results` WRITE;
/*!40000 ALTER TABLE `lab_results` DISABLE KEYS */;
INSERT INTO `lab_results` VALUES
(73,'LIP-6196','','MRN-1001',NULL,'','Lipid panel','Routine','Done','','','Oct 29, 2026');
/*!40000 ALTER TABLE `lab_results` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `medical_records`
--

DROP TABLE IF EXISTS `medical_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `medical_records` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `record_code` varchar(30) NOT NULL,
  `patient_id` varchar(20) NOT NULL DEFAULT '',
  `doctor_id` varchar(20) NOT NULL DEFAULT '',
  `visit_date` varchar(40) NOT NULL,
  `visit_type` varchar(80) NOT NULL,
  `complaint` text NOT NULL,
  `notes` text NOT NULL,
  `diagnoses_json` text NOT NULL,
  `prescriptions_json` text NOT NULL,
  `lab_orders_json` text NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Completed',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=214 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `medical_records`
--

LOCK TABLES `medical_records` WRITE;
/*!40000 ALTER TABLE `medical_records` DISABLE KEYS */;
INSERT INTO `medical_records` VALUES
(211,'REC-709B8C','MRN-1001','D-1001','Oct 29, 2026','Consultation','knsfkm','','[]','[]','[]','Completed'),
(212,'REC-346859','MRN-1001','D-1001','Oct 29, 2026','Consultation','knsfkm','','[]','[[\"Ibuprofen\",\"10mg\",\"Once daily\",\"30 days\"]]','[]','Completed'),
(213,'REC-347C0C','MRN-1001','D-1001','Oct 29, 2026','Consultation','Persistent cough','ksmlc','[]','[]','[[\"Lipid panel\",\"Urgent\"]]','Completed');
/*!40000 ALTER TABLE `medical_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `patient_account_links`
--

DROP TABLE IF EXISTS `patient_account_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `patient_account_links` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `account_uid` varchar(30) NOT NULL,
  `patient_id` varchar(30) NOT NULL,
  `relationship_label` varchar(60) NOT NULL DEFAULT 'Self',
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `linked_at` varchar(40) NOT NULL,
  `linked_by` varchar(60) NOT NULL DEFAULT 'Self-Service',
  `unlinked_at` varchar(40) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_acc_patient` (`account_uid`,`patient_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `patient_account_links`
--

LOCK TABLES `patient_account_links` WRITE;
/*!40000 ALTER TABLE `patient_account_links` DISABLE KEYS */;
INSERT INTO `patient_account_links` VALUES
(3,'P-1003','MRN-1003','Me',1,'2026-11-08 08:33:15','Initial Account Activation',NULL),
(4,'P-1003','MRN-1004','Dependent',0,'2026-11-08 08:38:00','Activation Link Self-Service',NULL),
(5,'C-1001','MRN-1001','Self',1,'2026-11-08 09:34:27','Test',NULL),
(6,'P-1001','MRN-1001','Self',1,'2026-11-11 05:13:37','System Initial Migration',NULL),
(7,'P-1005','MRN-1005','Me',1,'2026-12-13 08:08:54','Initial Account Activation',NULL);
/*!40000 ALTER TABLE `patient_account_links` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `patients`
--

DROP TABLE IF EXISTS `patients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `patients` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `patient_id` varchar(20) NOT NULL,
  `birthdate` varchar(40) NOT NULL DEFAULT '—',
  `phone` varchar(40) DEFAULT NULL,
  `insurance_no` varchar(60) NOT NULL DEFAULT '—',
  `avatar` varchar(10) NOT NULL DEFAULT 'PT',
  `sex` varchar(30) NOT NULL DEFAULT 'Not specified',
  `blood_type` varchar(30) NOT NULL DEFAULT 'Not specified',
  `country` varchar(100) NOT NULL DEFAULT 'Philippines',
  `province` varchar(100) NOT NULL DEFAULT '',
  `city` varchar(100) NOT NULL DEFAULT '',
  `barangay` varchar(100) NOT NULL DEFAULT '',
  `street` varchar(150) NOT NULL DEFAULT '',
  `postal_code` varchar(20) NOT NULL DEFAULT '',
  `phone_verified` int(11) NOT NULL DEFAULT 0,
  `status` varchar(30) NOT NULL DEFAULT 'Active',
  `created_at` varchar(40) NOT NULL,
  `no_phone` tinyint(1) NOT NULL DEFAULT 0,
  `contact_relationship` varchar(80) DEFAULT NULL,
  `contact_phone` varchar(40) DEFAULT NULL,
  `email` varchar(150) NOT NULL DEFAULT '',
  `mrn` varchar(30) NOT NULL DEFAULT '',
  `registration_status` varchar(30) NOT NULL DEFAULT 'Registered',
  `first_name` varchar(80) NOT NULL DEFAULT '',
  `middle_name` varchar(80) NOT NULL DEFAULT '',
  `last_name` varchar(80) NOT NULL DEFAULT '',
  `id_checked` int(11) NOT NULL DEFAULT 0,
  `consent_given` int(11) NOT NULL DEFAULT 0,
  `created_by` varchar(120) NOT NULL DEFAULT 'Staff',
  `upgraded_by` varchar(120) NOT NULL DEFAULT '',
  `upgraded_at` varchar(50) NOT NULL DEFAULT '',
  `contact_name` varchar(150) DEFAULT NULL,
  `contact_first_name` varchar(80) DEFAULT NULL,
  `contact_middle_name` varchar(80) DEFAULT NULL,
  `contact_last_name` varchar(80) DEFAULT NULL,
  `contact_relationship_other` varchar(80) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `patient_id` (`patient_id`)
) ENGINE=InnoDB AUTO_INCREMENT=253 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `patients`
--

LOCK TABLES `patients` WRITE;
/*!40000 ALTER TABLE `patients` DISABLE KEYS */;
INSERT INTO `patients` VALUES
(248,'MRN-1001','Apr 25, 2007',NULL,'HIN-786-755','MJ','Not specified','Not specified','Philippines','','','','','',0,'Active','2026-11-04 14:20:13',0,NULL,NULL,'evangelistamerylljoy@gmail.com','MRN-1001','Registered','Meryll','Joy','Evangelista',0,0,'Staff','','',NULL,NULL,NULL,NULL,NULL),
(249,'MRN-1002','Mar 03, 2007','09111111111','—','AJ','Male','Not specified','Philippines','Zamboanga del Sur','Zamboanga City','Baliwasan','Bulahan Drive','7000',1,'Active','2026-11-04 16:16:00',0,NULL,NULL,'','MRN-1002','Registered','Albardeen','Jumlani','Kamlon',1,1,'Staff','','',NULL,NULL,NULL,NULL,NULL),
(250,'MRN-1003','Aug 15, 2016','09222222222','—','TT','Male','Not specified','Philippines','Zamboanga del Sur','Zamboanga City','Canelar','N/A','7000',1,'Active','2026-11-08 08:27:39',0,NULL,NULL,'','MRN-1003','Registered','Tommy','','Test',1,0,'Staff','','',NULL,NULL,NULL,NULL,NULL),
(251,'MRN-1004','May 17, 1981','09222222222','—','MJ','Female','Not specified','Philippines','Zamboanga del Sur','Zamboanga City','Canelar','N/A','7000',1,'Active','2026-11-08 08:36:02',0,NULL,NULL,'','MRN-1004','Registered','Mary Jane','Jane','Test',1,0,'Staff','','',NULL,NULL,NULL,NULL,NULL),
(252,'MRN-1005','May 09, 2007','09333333333','—','FH','Male','Not specified','Philippines','Zamboanga del Sur','Zamboanga City','Tumaga','N/A','7000',1,'Active','2026-12-13 08:04:17',0,NULL,NULL,'','MRN-1005','Registered','Franco','','Huerta',1,0,'Staff','','',NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `patients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `receipt_no` varchar(40) NOT NULL,
  `bill_no` varchar(40) NOT NULL,
  `amount_paid` varchar(40) NOT NULL DEFAULT '0.00',
  `amount_received` varchar(40) NOT NULL DEFAULT '0.00',
  `payment_method` varchar(40) NOT NULL DEFAULT 'Cash',
  `reference_no` varchar(80) NOT NULL DEFAULT '',
  `cashier_id` varchar(30) DEFAULT NULL,
  `paid_date` varchar(20) NOT NULL,
  `paid_at` varchar(60) NOT NULL,
  `items_json` longtext DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=157 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES
(154,'OR-1001','BILL-1003','150.00','150.00','Cash','—','C-1001','2026-10-29','Oct 29, 2026 · 13:35','[[\"Doctor Consultation Fee (Consultation)\",1,\"$150.00\",\"$150.00\"]]'),
(155,'OR-1002','BILL-1002','150.00','150.00','Cash','—','C-1001','2026-10-29','Oct 29, 2026 · 14:14','[[\"Doctor Consultation Fee (Consultation)\",1,\"$150.00\",\"$150.00\"]]'),
(156,'OR-1003','BILL-1004','215.00','215.00','Cash','—','C-1001','2026-11-09','Nov 09, 2026 · 07:35','[[\"Doctor Consultation Fee (Consultation)\",1,\"$150.00\",\"$150.00\"],[\"Lipid panel (Diagnostic Lab Order)\",1,\"$65.00\",\"$65.00\"]]');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `phone_otps`
--

DROP TABLE IF EXISTS `phone_otps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `phone_otps` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `phone` varchar(150) NOT NULL,
  `patient_id` varchar(20) NOT NULL DEFAULT '',
  `code_hash` varchar(255) NOT NULL,
  `plain_code` varchar(10) NOT NULL DEFAULT '',
  `purpose` varchar(50) NOT NULL DEFAULT 'verification',
  `expires_at` int(11) NOT NULL,
  `used` int(11) NOT NULL DEFAULT 0,
  `created_at` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `phone_otps`
--

LOCK TABLES `phone_otps` WRITE;
/*!40000 ALTER TABLE `phone_otps` DISABLE KEYS */;
INSERT INTO `phone_otps` VALUES
(1,'09222222222','MRN-1003','$2y$10$EdtlzeMg4fZNz5joKbKi5.mgd33Bm79rzgwY50VWCntVXHoyIRjsS','652190','verification',1794122115,1,1794121515),
(2,'09222222222','MRN-1003','$2y$10$uuHUDH1/014QFBbMNjD3m.02H17FaNyyz2pmpYCT/GEOkGftEc8e2','608253','verification',1794123443,1,1794122843),
(3,'09222222222','MRN-1003','$2y$10$vzixsbkJWDTi4e/Cl.wh6Ottces2XM7UsMfZrcEtprieXqisTa1.K','284770','account_creation',1794123497,1,1794122897),
(4,'09222222222','MRN-1004','$2y$10$TXGn2uco1DeCVU0elWzyy.ierUSfvTcp.0k1xAZwk9xk19Vgg4dH6','515040','verification',1794123948,1,1794123348),
(5,'09222222222','MRN-1003','$2y$10$wiERXRdHiGxNRRG9TI/GI.RKNKzIPRV9XJcC6R9Kje4N9Pj5lNNha','768452','account_creation',1794124020,1,1794123420),
(6,'09333333333','MRN-1005','$2y$12$INhocV8goiQ8fPgy9TyJVOH1hfzgdXXccb7jbAeJekAcXnP3yGPqS','413067','verification',1797146013,1,1797145413),
(7,'09333333333','MRN-1005','$2y$12$Ql/Gz4fCvVnbNEihsV2kUOMxTNtzP.PLsvYJRcBoEYBKzmsTxCRK6','591181','account_creation',1797146279,1,1797145679);
/*!40000 ALTER TABLE `phone_otps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescriptions`
--

DROP TABLE IF EXISTS `prescriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `prescriptions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `rx_code` varchar(30) NOT NULL,
  `record_code` varchar(30) NOT NULL DEFAULT '',
  `patient_id` varchar(20) NOT NULL DEFAULT '',
  `doctor_id` varchar(30) DEFAULT NULL,
  `medication` varchar(150) NOT NULL,
  `dosage` varchar(100) NOT NULL DEFAULT '',
  `frequency` varchar(100) NOT NULL DEFAULT '',
  `duration` varchar(100) NOT NULL DEFAULT '',
  `prescribed_date` varchar(40) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescriptions`
--

LOCK TABLES `prescriptions` WRITE;
/*!40000 ALTER TABLE `prescriptions` DISABLE KEYS */;
INSERT INTO `prescriptions` VALUES
(70,'RX-B015B5','REC-346859','MRN-1001','D-1001','Ibuprofen','10mg','Once daily','30 days','Oct 29, 2026','Active');
/*!40000 ALTER TABLE `prescriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `rooms` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `room_number` varchar(40) NOT NULL,
  `ward` varchar(100) NOT NULL DEFAULT 'General Ward',
  `status` varchar(30) NOT NULL DEFAULT 'Available',
  PRIMARY KEY (`id`),
  UNIQUE KEY `room_number` (`room_number`)
) ENGINE=InnoDB AUTO_INCREMENT=176 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rooms`
--

LOCK TABLES `rooms` WRITE;
/*!40000 ALTER TABLE `rooms` DISABLE KEYS */;
INSERT INTO `rooms` VALUES
(174,'Room 101','General Ward','Available'),
(175,'Room 102','General Ward','Occupied');
/*!40000 ALTER TABLE `rooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_roles`
--

DROP TABLE IF EXISTS `user_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_roles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` varchar(30) NOT NULL,
  `role` varchar(30) NOT NULL,
  `created_at` varchar(40) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_role` (`user_id`,`role`)
) ENGINE=InnoDB AUTO_INCREMENT=345 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_roles`
--

LOCK TABLES `user_roles` WRITE;
/*!40000 ALTER TABLE `user_roles` DISABLE KEYS */;
INSERT INTO `user_roles` VALUES
(1,'A-0001','Admin','Oct 29, 2026 · 07:35'),
(2,'D-1001','Doctor','Oct 29, 2026 · 09:01'),
(3,'P-1001','Patient','Oct 29, 2026 · 09:03'),
(4,'S-1001','Staff','Oct 29, 2026 · 10:04'),
(5,'C-1001','Cashier','Oct 29, 2026 · 10:49'),
(6,'P-1003','Patient','Nov 08, 2026 · 08:33'),
(14,'C-1001','Patient','2026-11-08 09:34:27'),
(226,'S-1002','Staff','2026-11-12 16:13:44'),
(249,'P-1005','Patient','2026-12-13 08:08:54');
/*!40000 ALTER TABLE `user_roles` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-13 15:36:23
