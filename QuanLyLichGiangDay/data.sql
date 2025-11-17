-- MySQL dump 10.13  Distrib 8.0.43, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: btl_se
-- ------------------------------------------------------
-- Server version	8.0.43

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `announcements` (
  `id` int NOT NULL AUTO_INCREMENT,
  `author_id` int NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `author_id` (`author_id`),
  KEY `recipient_id` (`recipient_id`),
  CONSTRAINT `fk_announcement_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_announcement_recipient` FOREIGN KEY (`recipient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcements`
--

LOCK TABLES `announcements` WRITE;
/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
INSERT INTO `announcements` VALUES (1,1,'Thông báo nghỉ tết','Tất cả cán bộ giảng viên được nghỉ tết 15 ngày bắt đầu từ ../../.. đến ../../...',NULL,'2025-10-31 16:18:53'),(2,1,'Thông báo nghỉ hè','Tất cả cán bộ giảng viên được nghỉ hè 30 ngày bắt đầu từ ../../.. đến ../../...',NULL,'2025-10-31 18:10:23'),(4,1,'Đề xuất lịch mới: Tất Thành','Giảng viên Tất Thành vừa gửi một đề xuất lịch giảng dạy mới. Vui lòng vào trang \'Duyệt Lịch Đăng Ký\' để xem.',1,'2025-11-02 15:23:52'),(5,1,'Đề xuất lịch đã được duyệt','Đề xuất của bạn cho ngày 2025-11-03 (ID: 1) đã được Admin phê duyệt và thêm vào lịch dạy.',4,'2025-11-02 15:24:57'),(6,1,'Yêu cầu mới: Tất Thành','Giảng viên Tất Thành đã gửi một yêu cầu loại: \'Dạy bù\'.\n\nLý do: đổi ngày.\n\nHãy vào trang \'Quản lý Yêu cầu\' để xem chi tiết.',1,'2025-11-02 15:29:58'),(7,1,'Yêu cầu của bạn đã được duyệt','Yêu cầu \'Dạy bù\' (ID: 1) của bạn đã được Admin phê duyệt và lịch trình đã được cập nhật.',4,'2025-11-02 15:30:46'),(8,1,'Đề xuất lịch mới: Tất Thành','Giảng viên Tất Thành vừa gửi một đề xuất lịch giảng dạy mới. Vui lòng vào trang \'Duyệt Lịch Đăng Ký\' để xem.',1,'2025-11-02 15:45:28'),(9,1,'Đề xuất lịch đã được duyệt','Đề xuất của bạn cho ngày 2025-11-03 (ID: 2) đã được Admin phê duyệt và thêm vào lịch dạy.',4,'2025-11-02 15:45:52'),(10,1,'Yêu cầu mới: Tất Thành','Giảng viên Tất Thành đã gửi một yêu cầu loại: \'Lý do khác\'.\n\nLý do: lí do khác.\n\nHãy vào trang \'Quản lý Yêu cầu\' để xem chi tiết.',1,'2025-11-03 17:27:56');
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `classes`
--

DROP TABLE IF EXISTS `classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `classes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Ví dụ: K65-A',
  `faculty_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `faculty_id` (`faculty_id`),
  CONSTRAINT `fk_class_faculty` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `classes`
--

LOCK TABLES `classes` WRITE;
/*!40000 ALTER TABLE `classes` DISABLE KEYS */;
INSERT INTO `classes` VALUES (4,'CNTT-09',1),(6,'CNTT-01',1),(7,'CNTT-02',1),(8,'CNTT-03',1),(9,'CNTT-04',1),(10,'CNTT-05',1),(11,'CNTT-06',1),(12,'CNTT-07',1),(13,'CNTT-08',1),(14,'CNTT-10',1),(15,'CNTT-11',1),(16,'CNTT-12',1),(17,'CNTT-13',1),(18,'CNTT-14',1),(19,'CNTT-15',1),(20,'CNTT-16',1),(21,'CNTT-17',1),(22,'CNTT-18',1),(23,'CNTT-19',1),(24,'CNTT-20',1),(25,'CNTT-21',1),(26,'CNTT-22',1);
/*!40000 ALTER TABLE `classes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faculties`
--

DROP TABLE IF EXISTS `faculties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faculties` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faculties`
--

LOCK TABLES `faculties` WRITE;
/*!40000 ALTER TABLE `faculties` DISABLE KEYS */;
INSERT INTO `faculties` VALUES (8,'Công nghệ bán dẫn'),(7,'Công nghệ kỹ thuật điện, điện tử'),(9,'Công nghệ kỹ thuật Ô tô'),(1,'Công nghệ Thông tin'),(22,'Du lịch'),(5,'Dược'),(6,'Điều Dưỡng'),(14,'Kế toán'),(3,'Khoa học máy tính'),(12,'Kiến trúc và xây dựng'),(13,'Kinh tế và Quản lý'),(15,'Logistics và Kinh doanh quốc tế'),(16,'Luật'),(25,'Mỹ thuật & Thiết kế'),(18,'Ngôn ngữ Anh'),(21,'Ngôn ngữ và văn hóa Hàn Quốc'),(20,'Ngôn ngữ và văn hóa Nhật Bản'),(19,'Ngôn ngữ và văn hóa Trung Quốc'),(11,'Quản trị kinh doanh & Marketing'),(17,'Tài chính ngân hàng'),(24,'Tâm lí & Khoa học giáo dục'),(23,'Truyền thông'),(4,'Y Khoa');
/*!40000 ALTER TABLE `faculties` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rooms` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Ví dụ: Phòng 301-A2',
  `building` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ví dụ: Tòa nhà A2',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rooms`
--

LOCK TABLES `rooms` WRITE;
/*!40000 ALTER TABLE `rooms` DISABLE KEYS */;
INSERT INTO `rooms` VALUES (8,'101','GD1'),(9,'102','GD1'),(10,'103','GD1'),(11,'104','GD1'),(12,'105','GD1'),(13,'Hội trường lớn','GD1'),(14,'Hội trường 01','GD2'),(15,'Hội trường 02','GD2'),(16,'106','GD1'),(17,'107','GD1'),(18,'108','GD1'),(19,'109','GD1'),(20,'110','GD1'),(21,'201','GD2'),(22,'202','GD2'),(23,'203','GD2'),(24,'204','GD2'),(25,'205','GD2'),(26,'301','GD3'),(27,'302','GD3'),(28,'303','GD3'),(29,'304','GD3'),(30,'305','GD3'),(31,'Phòng họp 1','GD3'),(32,'Phòng họp 2','GD3'),(33,'Phòng máy A','GD4'),(34,'Phòng máy B','GD4'),(35,'Phòng máy C','GD4'),(36,'Phòng lab 1','GD4'),(37,'Phòng lab 2','GD4'),(38,'Phòng lab 3','GD4');
/*!40000 ALTER TABLE `rooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `schedule_proposals`
--

DROP TABLE IF EXISTS `schedule_proposals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `schedule_proposals` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lecturer_id` int NOT NULL,
  `semester_id` int NOT NULL,
  `subject_id` int NOT NULL,
  `class_id` int DEFAULT NULL,
  `room_id` int DEFAULT NULL,
  `schedule_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `rejection_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `lecturer_id` (`lecturer_id`),
  KEY `semester_id` (`semester_id`),
  CONSTRAINT `fk_proposal_lecturer` FOREIGN KEY (`lecturer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_proposal_semester` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `schedule_proposals`
--

LOCK TABLES `schedule_proposals` WRITE;
/*!40000 ALTER TABLE `schedule_proposals` DISABLE KEYS */;
INSERT INTO `schedule_proposals` VALUES (1,4,1,5,4,7,'2025-11-03','07:20:00','11:50:00','approved',NULL,'2025-11-02 15:23:52'),(2,4,1,5,4,7,'2025-11-03','13:50:00','17:50:00','approved',NULL,'2025-11-02 15:45:28'),(3,5,1,6,6,8,'2025-11-04','07:20:00','11:50:00','approved',NULL,'2025-11-03 09:15:00'),(4,5,1,6,6,9,'2025-11-05','13:50:00','17:50:00','pending',NULL,'2025-11-04 14:32:00'),(5,6,1,7,7,10,'2025-11-06','07:20:00','11:50:00','approved',NULL,'2025-11-05 16:20:00'),(6,6,1,7,7,11,'2025-11-07','13:50:00','17:50:00','rejected','Phòng trùng lịch với lớp khác','2025-11-06 08:41:00'),(7,7,1,8,8,12,'2025-11-08','07:20:00','11:50:00','approved',NULL,'2025-11-07 09:00:00'),(8,7,1,8,8,13,'2025-11-09','13:50:00','17:50:00','pending',NULL,'2025-11-08 10:25:00'),(9,8,1,9,9,14,'2025-11-10','07:20:00','11:50:00','approved',NULL,'2025-11-09 18:10:00'),(10,8,1,9,9,15,'2025-11-11','13:50:00','17:50:00','approved',NULL,'2025-11-10 11:02:00'),(11,9,1,10,10,16,'2025-11-12','07:20:00','11:50:00','pending',NULL,'2025-11-11 08:45:00'),(12,9,1,10,10,17,'2025-11-13','13:50:00','17:50:00','rejected','Giảng viên bận họp khoa','2025-11-12 14:10:00'),(13,10,1,11,11,18,'2025-11-14','07:20:00','11:50:00','approved',NULL,'2025-11-13 09:30:00'),(14,10,1,11,11,19,'2025-11-15','13:50:00','17:50:00','pending',NULL,'2025-11-14 15:00:00'),(15,11,1,12,12,20,'2025-11-17','07:20:00','11:50:00','approved',NULL,'2025-11-16 07:45:00'),(16,11,1,12,12,21,'2025-11-18','13:50:00','17:50:00','approved',NULL,'2025-11-17 09:18:00'),(17,12,1,13,13,22,'2025-11-19','07:20:00','11:50:00','approved',NULL,'2025-11-18 10:05:00'),(18,12,1,13,13,23,'2025-11-20','13:50:00','17:50:00','rejected','Phòng không đủ chỗ','2025-11-19 08:50:00'),(19,13,1,14,14,24,'2025-11-21','07:20:00','11:50:00','approved',NULL,'2025-11-20 10:40:00'),(20,13,1,14,14,25,'2025-11-22','13:50:00','17:50:00','pending',NULL,'2025-11-21 13:05:00'),(21,14,1,15,15,26,'2025-11-25','07:20:00','11:50:00','approved',NULL,'2025-11-24 09:15:00'),(22,14,1,15,15,27,'2025-12-05','13:50:00','17:50:00','approved',NULL,'2025-12-03 15:00:00'),(23,4,1,5,4,16,'2025-11-25','07:20:00','11:50:00','pending',NULL,'2025-11-24 08:10:00'),(24,5,1,6,6,17,'2025-11-25','13:50:00','17:50:00','pending',NULL,'2025-11-24 09:15:00'),(25,6,1,7,7,18,'2025-11-26','07:20:00','11:50:00','pending',NULL,'2025-11-24 10:20:00'),(26,7,1,8,8,19,'2025-11-26','13:50:00','17:50:00','pending',NULL,'2025-11-24 11:30:00'),(27,8,1,9,9,20,'2025-11-27','07:20:00','11:50:00','pending',NULL,'2025-11-25 07:45:00'),(28,9,1,10,10,21,'2025-11-27','13:50:00','17:50:00','pending',NULL,'2025-11-25 08:55:00'),(29,10,1,11,11,22,'2025-11-28','07:20:00','11:50:00','pending',NULL,'2025-11-25 10:05:00'),(30,11,1,12,12,23,'2025-11-28','13:50:00','17:50:00','pending',NULL,'2025-11-26 14:10:00'),(31,12,1,13,13,24,'2025-11-29','07:20:00','11:50:00','pending',NULL,'2025-11-26 15:00:00'),(32,13,1,14,14,25,'2025-11-29','13:50:00','17:50:00','pending',NULL,'2025-11-27 08:00:00');
/*!40000 ALTER TABLE `schedule_proposals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `schedule_requests`
--

DROP TABLE IF EXISTS `schedule_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `schedule_requests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `schedule_id` int NOT NULL,
  `requester_id` int NOT NULL,
  `request_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'e.g., Dạy bù, Đổi phòng',
  `new_date` date DEFAULT NULL,
  `new_start_time` time DEFAULT NULL,
  `new_end_time` time DEFAULT NULL,
  `new_location` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `schedule_id` (`schedule_id`),
  KEY `requester_id` (`requester_id`),
  CONSTRAINT `fk_requester_id` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_schedule_request` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `schedule_requests`
--

LOCK TABLES `schedule_requests` WRITE;
/*!40000 ALTER TABLE `schedule_requests` DISABLE KEYS */;
INSERT INTO `schedule_requests` VALUES (1,6,4,'Dạy bù','2025-11-04','07:20:00','11:50:00',NULL,'đổi ngày','approved','2025-11-02 15:29:58'),(2,6,4,'Lý do khác',NULL,NULL,NULL,NULL,'lí do khác','pending','2025-11-03 17:27:56'),(3,7,5,'Đổi phòng',NULL,NULL,NULL,'Phòng 102 GD1','Phòng cũ đang sửa chữa','approved','2025-11-04 10:20:00'),(4,8,5,'Dạy bù','2025-11-05','13:50:00','17:50:00',NULL,'Lịch cũ trùng môn khác','approved','2025-11-04 15:45:00'),(5,9,6,'Hoãn buổi','2025-11-07',NULL,NULL,NULL,'Giảng viên bị ốm','pending','2025-11-06 09:12:00'),(6,10,6,'Đổi phòng',NULL,NULL,NULL,'Phòng 205 GD2','Cần phòng có máy chiếu','approved','2025-11-07 08:50:00'),(7,11,7,'Lý do khác',NULL,NULL,NULL,NULL,'Có việc đột xuất','approved','2025-11-08 11:00:00'),(8,12,7,'Dạy bù','2025-11-10','07:20:00','11:50:00',NULL,'Dạy bù do hoãn trước đó','approved','2025-11-09 16:10:00'),(9,13,8,'Đổi phòng',NULL,NULL,NULL,'Phòng máy A GD4','Cần sử dụng máy tính','pending','2025-11-10 08:25:00'),(10,14,8,'Hoãn buổi','2025-11-15',NULL,NULL,NULL,'Lịch trùng họp hội đồng','approved','2025-11-14 12:40:00'),(11,15,9,'Dạy bù','2025-11-17','13:50:00','17:50:00',NULL,'Bù do nghỉ lễ','approved','2025-11-15 14:35:00'),(12,16,9,'Lý do khác',NULL,NULL,NULL,NULL,'Thay đổi phân công giảng dạy','pending','2025-11-16 09:10:00'),(13,17,10,'Đổi phòng',NULL,NULL,NULL,'Phòng 303 GD3','Phòng cũ không đủ chỗ','approved','2025-11-17 10:20:00'),(14,18,10,'Hoãn buổi','2025-11-19',NULL,NULL,NULL,'Giảng viên đi công tác','rejected','2025-11-18 15:00:00'),(15,19,11,'Dạy bù','2025-11-21','07:20:00','11:50:00',NULL,'Bù do thời tiết xấu','approved','2025-11-20 08:00:00'),(16,20,11,'Lý do khác',NULL,NULL,NULL,NULL,'Hỗ trợ lớp khác','pending','2025-11-21 09:50:00'),(17,21,12,'Đổi phòng',NULL,NULL,NULL,'Phòng lab 1 GD4','Cần thiết bị thí nghiệm','approved','2025-11-22 11:05:00'),(18,22,12,'Hoãn buổi','2025-11-25',NULL,NULL,NULL,'Sinh viên thi giữa kỳ','approved','2025-11-23 13:20:00'),(19,23,13,'Dạy bù','2025-11-27','07:20:00','11:50:00',NULL,'Hoãn trước đó do cúp điện','pending','2025-11-26 09:30:00'),(20,24,13,'Lý do khác',NULL,NULL,NULL,NULL,'Giảng viên đổi ca dạy','approved','2025-11-27 08:15:00'),(21,25,14,'Đổi phòng',NULL,NULL,NULL,'Phòng 304 GD3','Phòng cũ có sự cố kỹ thuật','approved','2025-11-28 14:00:00'),(22,26,14,'Hoãn buổi','2025-12-02',NULL,NULL,NULL,'Trường tổ chức hội nghị','pending','2025-11-30 10:30:00'),(23,5,4,'Đổi phòng',NULL,NULL,NULL,'Phòng 301 GD3','Phòng 101 GD1 bị hỏng máy chiếu','pending','2025-11-20 08:15:00'),(24,6,4,'Hoãn buổi','2025-11-25',NULL,NULL,NULL,'Bận họp đột xuất với Ban Giám hiệu','pending','2025-11-20 09:30:00'),(25,7,5,'Dạy bù','2025-11-28','07:20:00','11:50:00',NULL,'Bù cho ngày 2025-11-03 đã nghỉ ốm','pending','2025-11-21 10:00:00'),(26,8,5,'Lý do khác',NULL,NULL,NULL,NULL,'Xin cho sinh viên nghỉ buổi học để tham gia hội thảo khoa học','pending','2025-11-21 11:25:00'),(27,9,6,'Đổi phòng',NULL,NULL,NULL,'Phòng máy C GD4','Cần phòng máy để thực hành code','pending','2025-11-22 14:05:00'),(28,10,6,'Hoãn buổi','2025-11-30',NULL,NULL,NULL,'Trùng lịch coi thi','pending','2025-11-22 15:00:00'),(29,11,7,'Dạy bù','2025-12-01','13:50:00','17:50:00',NULL,'Bù cho buổi hoãn ngày 2025-11-08','pending','2025-11-23 07:45:00'),(30,12,7,'Đổi phòng',NULL,NULL,NULL,'Hội trường 01 GD2','Cần không gian lớn để thuyết trình nhóm','pending','2025-11-23 09:10:00'),(31,13,8,'Lý do khác',NULL,NULL,NULL,NULL,'Xin đổi giảng viên (Giảng viên A bận, Giảng viên B dạy thay)','pending','2025-11-24 10:30:00'),(32,14,8,'Hoãn buổi','2025-12-03',NULL,NULL,NULL,'Giảng viên đi công tác nước ngoài','pending','2025-11-24 11:00:00'),(33,15,9,'Dạy bù','2025-12-04','07:20:00','11:50:00',NULL,'Bù do nghỉ lễ','pending','2025-11-25 08:00:00'),(34,16,10,'Đổi phòng',NULL,NULL,NULL,'Phòng 205 GD2','Phòng 203 GD2 không đủ chỗ cho sinh viên','pending','2025-11-25 09:15:00');
/*!40000 ALTER TABLE `schedule_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `schedules`
--

DROP TABLE IF EXISTS `schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `schedules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `semester_id` int NOT NULL,
  `lecturer_id` int NOT NULL,
  `subject_id` int NOT NULL,
  `schedule_date` date DEFAULT NULL,
  `class_id` int DEFAULT NULL,
  `room_id` int DEFAULT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  PRIMARY KEY (`id`),
  KEY `lecturer_id` (`lecturer_id`),
  KEY `subject_id` (`subject_id`),
  KEY `fk_semester_id` (`semester_id`),
  KEY `class_id` (`class_id`),
  KEY `room_id` (`room_id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `schedules`
--

LOCK TABLES `schedules` WRITE;
/*!40000 ALTER TABLE `schedules` DISABLE KEYS */;
INSERT INTO `schedules` VALUES (5,1,4,5,'2025-11-01',4,8,'07:20:00','11:50:00'),(6,1,4,5,'2025-11-04',4,9,'07:20:00','11:50:00'),(7,1,4,5,'2025-11-03',4,10,'07:20:00','11:50:00'),(8,1,4,5,'2025-11-03',4,11,'13:50:00','17:50:00'),(9,1,5,6,'2025-11-05',6,12,'07:20:00','11:50:00'),(10,1,5,6,'2025-11-07',6,13,'13:50:00','17:50:00'),(11,1,6,7,'2025-11-08',7,14,'07:20:00','11:50:00'),(12,1,6,7,'2025-11-10',7,15,'13:50:00','17:50:00'),(13,1,7,8,'2025-11-11',8,16,'07:20:00','11:50:00'),(14,1,7,8,'2025-11-13',8,17,'13:50:00','17:50:00'),(15,1,8,9,'2025-11-14',9,18,'07:20:00','11:50:00'),(16,1,8,9,'2025-11-15',9,19,'13:50:00','17:50:00'),(17,1,9,10,'2025-11-17',10,20,'07:20:00','11:50:00'),(18,1,9,10,'2025-11-19',10,21,'13:50:00','17:50:00'),(19,1,10,11,'2025-11-20',11,22,'07:20:00','11:50:00'),(20,1,10,11,'2025-11-22',11,23,'13:50:00','17:50:00'),(21,1,11,12,'2025-11-24',12,24,'07:20:00','11:50:00'),(22,1,11,12,'2025-11-25',12,25,'13:50:00','17:50:00'),(23,1,12,13,'2025-11-26',13,26,'07:20:00','11:50:00'),(24,1,12,13,'2025-11-28',13,27,'13:50:00','17:50:00'),(25,1,13,14,'2025-11-29',14,28,'07:20:00','11:50:00'),(26,1,13,14,'2025-11-30',14,29,'13:50:00','17:50:00'),(27,1,14,15,'2025-12-01',15,30,'07:20:00','11:50:00'),(28,1,14,15,'2025-12-02',15,31,'13:50:00','17:50:00');
/*!40000 ALTER TABLE `schedules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `semesters`
--

DROP TABLE IF EXISTS `semesters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `semesters` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Ví dụ: Học kỳ 1 - 2025-2026',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 là học kỳ hiện tại, 0 là không',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `semesters`
--

LOCK TABLES `semesters` WRITE;
/*!40000 ALTER TABLE `semesters` DISABLE KEYS */;
INSERT INTO `semesters` VALUES (1,'Học kỳ 1 (2025-2026)','2025-09-05','2026-01-15',1,'2025-10-31 14:16:12'),(3,'Học kỳ 2 (2025-2026)','2026-01-30','2026-05-30',0,'2025-10-31 15:25:35'),(4,'Học kỳ 1 (2020-2021)','2020-09-01','2021-01-15',0,'2020-08-10 09:00:00'),(5,'Học kỳ 2 (2020-2021)','2021-02-01','2021-06-05',0,'2021-01-10 09:00:00'),(6,'Học kỳ 1 (2021-2022)','2021-09-05','2022-01-20',0,'2021-08-15 09:00:00'),(7,'Học kỳ 2 (2021-2022)','2022-02-01','2022-06-05',0,'2022-01-10 09:00:00'),(8,'Học kỳ 1 (2022-2023)','2022-09-01','2023-01-15',0,'2022-08-10 09:00:00'),(9,'Học kỳ 2 (2022-2023)','2023-02-01','2023-06-05',0,'2023-01-15 09:00:00'),(10,'Học kỳ hè (2022-2023)','2023-07-01','2023-08-15',0,'2023-06-20 10:00:00'),(11,'Học kỳ 1 (2023-2024)','2023-09-05','2024-01-20',0,'2023-08-20 10:00:00'),(12,'Học kỳ 2 (2023-2024)','2024-02-01','2024-06-05',0,'2024-01-15 10:00:00'),(13,'Học kỳ hè (2023-2024)','2024-07-01','2024-08-20',0,'2024-06-10 10:00:00'),(14,'Học kỳ 1 (2024-2025)','2024-09-05','2025-01-15',0,'2024-08-20 10:00:00'),(15,'Học kỳ 2 (2024-2025)','2025-02-01','2025-06-05',0,'2025-01-10 10:00:00'),(16,'Học kỳ hè (2024-2025)','2025-07-01','2025-08-20',0,'2025-06-15 10:00:00'),(17,'Học kỳ 1 (2026-2027)','2026-09-05','2027-01-20',0,'2026-08-20 10:00:00'),(18,'Học kỳ 2 (2026-2027)','2027-02-01','2027-06-05',0,'2027-01-10 10:00:00'),(19,'Học kỳ 1 (2027-2028)','2027-09-05','2028-01-20',0,'2027-08-15 10:00:00'),(20,'Học kỳ 2 (2027-2028)','2028-02-01','2028-06-05',0,'2028-01-15 10:00:00'),(21,'Học kỳ 1 (2028-2029)','2028-09-05','2029-01-20',0,'2028-08-20 10:00:00'),(22,'Học kỳ 2 (2028-2029)','2029-02-01','2029-06-05',0,'2029-01-15 10:00:00'),(23,'Học kỳ 1 (2029-2030)','2029-09-05','2030-01-20',0,'2029-08-20 10:00:00');
/*!40000 ALTER TABLE `semesters` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subjects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `subject_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `credits` int NOT NULL,
  `faculty_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subject_code` (`subject_code`),
  KEY `fk_subject_faculty` (`faculty_id`),
  CONSTRAINT `fk_subject_faculty` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subjects`
--

LOCK TABLES `subjects` WRITE;
/*!40000 ALTER TABLE `subjects` DISABLE KEYS */;
INSERT INTO `subjects` VALUES (6,'QTK101','Quản trị học',3,11),(7,'QTK102','Marketing căn bản',3,11),(8,'QTK201','Quản trị nhân sự',3,11),(9,'QTK205','Tài chính doanh nghiệp',3,11),(10,'NNA101','Ngữ âm - Âm vị học',2,18),(11,'NNA102','Cú pháp học',2,18),(12,'NNA201','Kỹ năng Biên dịch 1',3,18),(13,'NNA202','Văn học Anh-Mỹ',3,18),(14,'DUO101','Hóa dược 1',4,5),(15,'DUO102','Bào chế 1',4,5),(16,'DUO201','Dược lý',3,5),(17,'DUO202','Dược liệu',3,5),(18,'LAW101','Lý luận chung về Nhà nước và Pháp luật',3,16),(19,'LAW102','Luật Hiến pháp',3,16),(20,'LAW201','Luật Dân sự',4,16),(21,'LAW202','Luật Hình sự',4,16),(22,'KTM101','Kinh tế vi mô',3,13),(23,'TCB101','Truyền thông đại cương',3,23),(24,'DL101','Tổng quan du lịch',2,22),(25,'MTT101','Thiết kế cơ sở',3,25);
/*!40000 ALTER TABLE `subjects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_last_seen`
--

DROP TABLE IF EXISTS `user_last_seen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_last_seen` (
  `user_id` int NOT NULL,
  `last_seen_announcements` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  CONSTRAINT `fk_user_last_seen` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_last_seen`
--

LOCK TABLES `user_last_seen` WRITE;
/*!40000 ALTER TABLE `user_last_seen` DISABLE KEYS */;
INSERT INTO `user_last_seen` VALUES (1,'2025-11-05 15:55:00'),(4,'2025-11-03 14:39:16'),(5,'2025-10-31 20:30:28'),(6,'2025-11-02 09:10:00'),(7,'2025-11-02 09:15:00'),(8,'2025-11-02 09:20:00'),(9,'2025-11-02 09:25:00'),(10,'2025-11-02 09:30:00'),(11,'2025-11-02 09:35:00'),(12,'2025-11-02 09:40:00'),(13,'2025-11-02 09:45:00'),(14,'2025-11-02 09:50:00'),(15,'2025-11-02 09:55:00'),(16,'2025-11-02 10:00:00'),(17,'2025-11-02 10:05:00'),(18,'2025-11-02 10:10:00'),(19,'2025-11-02 10:15:00'),(20,'2025-11-02 10:20:00'),(21,'2025-11-02 10:25:00'),(22,'2025-11-02 10:30:00'),(23,'2025-11-02 10:35:00');
/*!40000 ALTER TABLE `user_last_seen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `office_location` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `role` enum('admin','lecturer') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lecturer',
  `faculty_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `faculty_id` (`faculty_id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$10$RLeKI7jmvVJCZBX/aiPi0e9xeYJ4/T3HNdAscKn4.mo.hSn2Y7hTO','Quan Tri Vien','admin@test.com','','','','admin',NULL,'2025-10-30 17:15:59'),(4,'TatThanh','$2y$10$UJe/TysZQnUIOY0NV7MipetBSrmvPjDRjcbP0WG/IUPg3bIrU5BTG','Tat Thanh','dumaphewad@gmail.com','','','','lecturer',1,'2025-10-30 17:20:30'),(5,'HoangMinh','HoangMinh','Hoang Minh','hoangminh@gmail.com','','','123','lecturer',1,'2025-10-31 20:10:20'),(6,'NgocAnh','NgocAnh','Ngoc Anh','ngocanh@univ.edu.vn','0912345678','P201','','lecturer',1,'2025-11-01 08:00:00'),(7,'ThanhLong','ThanhLong','Thanh Long','thanhlong@univ.edu.vn','0987654321','P202','','lecturer',2,'2025-11-01 08:10:00'),(8,'MinhQuan','MinhQuan','Minh Quan','minhquan@univ.edu.vn','0905123456','P203','','lecturer',2,'2025-11-01 08:15:00'),(9,'PhuongThao','PhuongThao','Phuong Thao','phuongthao@univ.edu.vn','0911222333','P204','','lecturer',3,'2025-11-01 08:20:00'),(10,'AnhTuan','AnhTuan','Anh Tuan','anhtuan@univ.edu.vn','0903111222','P205','','lecturer',3,'2025-11-01 08:25:00'),(11,'VanNam','VanNam','Van Nam','vannam@univ.edu.vn','0909888777','P206','','lecturer',4,'2025-11-01 08:30:00'),(12,'ThuTrang','ThuTrang','Thu Trang','thutrang@univ.edu.vn','0916778899','P207','','lecturer',4,'2025-11-01 08:35:00'),(13,'KimAnh','KimAnh','Kim Anh','kimanh@univ.edu.vn','0912333444','P208','','lecturer',5,'2025-11-01 08:40:00'),(14,'DucManh','DucManh','Duc Manh','ducmanh@univ.edu.vn','0905123987','P209','','lecturer',5,'2025-11-01 08:45:00'),(15,'HoaiNam','HoaiNam','Hoai Nam','hoainam@univ.edu.vn','0933444555','P210','','lecturer',6,'2025-11-01 08:50:00'),(16,'BaoNgoc','BaoNgoc','Bao Ngoc','baongoc@univ.edu.vn','0944555666','P211','','lecturer',6,'2025-11-01 08:55:00'),(17,'TuanAnh','TuanAnh','Tuan Anh','tuananh@univ.edu.vn','0977555444','P212','','lecturer',7,'2025-11-01 09:00:00'),(18,'HongSon','HongSon','Hong Son','hongson@univ.edu.vn','0966444333','P213','','lecturer',7,'2025-11-01 09:05:00'),(19,'ThanhHuyen','ThanhHuyen','Thanh Huyen','thanhhuyen@univ.edu.vn','0933444222','P214','','lecturer',8,'2025-11-01 09:10:00'),(20,'HaiDang','HaiDang','Hai Dang','haidang@univ.edu.vn','0922333444','P215','','lecturer',8,'2025-11-01 09:15:00'),(21,'MinhTam','MinhTam','Minh Tam','minhtam@univ.edu.vn','0911222444','P216','','lecturer',9,'2025-11-01 09:20:00'),(22,'NgocHa','NgocHa','Ngoc Ha','ngocha@univ.edu.vn','0933444666','P217','','lecturer',9,'2025-11-01 09:25:00'),(23,'QuocViet','QuocViet','Quoc Viet','quocviet@univ.edu.vn','0988777666','P218','','lecturer',10,'2025-11-01 09:30:00');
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

-- Dump completed on 2025-11-14 23:31:06
