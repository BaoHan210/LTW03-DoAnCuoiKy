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
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Dumping data for table `vai_tro`
--

/*!40000 ALTER TABLE `vai_tro` DISABLE KEYS */;
INSERT INTO `vai_tro` VALUES (1,'customer','Khách hàng','2026-12-04 20:24:31','2026-12-04 20:53:35'),(2,'kitchen','Nhân viên nhà bếp','2026-12-04 20:24:31','2026-12-04 20:53:35'),(3,'admin','Quản trị viên','2026-12-04 20:24:31','2026-12-04 20:53:35');
/*!40000 ALTER TABLE `vai_tro` ENABLE KEYS */;

--
-- Dumping data for table `danh_muc`
--

/*!40000 ALTER TABLE `danh_muc` DISABLE KEYS */;
INSERT INTO `danh_muc` VALUES (1,'Cơm và món chính',NULL,0,1,'2026-12-04 20:24:31','2026-12-04 20:24:31'),(2,'Bún và món nước',NULL,0,1,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(3,'Bánh mì',NULL,0,1,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(4,'Mì và món xào',NULL,0,1,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(5,'Đồ uống',NULL,0,1,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(6,'Món tráng miệng','Danh mục dành cho các món tráng miệng.',6,1,'2026-12-04 20:32:01','2026-12-04 20:32:01');
/*!40000 ALTER TABLE `danh_muc` ENABLE KEYS */;

--
-- Dumping data for table `mon`
--

/*!40000 ALTER TABLE `mon` DISABLE KEYS */;
INSERT INTO `mon` VALUES (1,1,'MA001','Cơm gà','Cơm gà ăn kèm rau và nước sốt.',35000,'images/MonAn/com-ga.jpg','dang_kinh_doanh','2026-12-04 20:24:31','2026-12-04 20:24:31'),(2,1,'MA002','Cơm sườn','Cơm trắng ăn kèm sườn nướng.',35000,'images/MonAn/com-suon.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(3,1,'MA003','Cơm gà xé','Cơm ăn kèm thịt gà xé.',30000,'images/MonAn/com-ga.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(4,1,'MA004','Cơm gà đặc biệt','Phần cơm gà đặc biệt của căng tin.',45000,'images/MonAn/com-ga.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(5,1,'MA005','Cơm sườn trứng','Cơm sườn nướng ăn kèm trứng.',41000,'images/MonAn/com-suon.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(6,2,'MA006','Bún bò','Bún bò với nước dùng đậm đà.',35000,'images/MonAn/bun-bo.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(7,2,'MA007','Bún bò tái','Bún bò với thịt bò tái.',40000,'images/MonAn/bun-bo.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(8,2,'MA008','Bún bò chả','Bún bò ăn kèm chả.',38000,'images/MonAn/bun-bo.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(9,2,'MA009','Bún bò đặc biệt','Phần bún bò đầy đủ đồ ăn kèm.',50000,'images/MonAn/bun-bo.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(10,2,'MA010','Bún bò phần nhỏ','Phần bún bò nhỏ.',25000,'images/MonAn/bun-bo.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(11,3,'MA011','Bánh mì thịt','Bánh mì thịt ăn kèm rau.',20000,'images/MonAn/banh-mi.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(12,3,'MA012','Bánh mì trứng','Bánh mì với nhân trứng.',15000,'images/MonAn/banh-mi.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(13,3,'MA013','Bánh mì chả','Bánh mì chả ăn kèm rau.',18000,'images/MonAn/banh-mi.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(14,3,'MA014','Bánh mì pate','Bánh mì với nhân pate.',17000,'images/MonAn/banh-mi.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(15,3,'MA015','Bánh mì đặc biệt','Bánh mì đầy đủ các loại nhân.',30000,'images/MonAn/banh-mi.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(16,4,'MA016','Mì xào bò','Mì xào thịt bò và rau củ.',35000,'images/MonAn/mi-xao.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(17,4,'MA017','Mì xào trứng','Mì xào với trứng và rau.',25000,'images/MonAn/mi-xao.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(18,4,'MA018','Mì xào gà','Mì xào thịt gà và rau củ.',32000,'images/MonAn/mi-xao.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(19,4,'MA019','Mì xào rau củ','Mì xào với các loại rau củ.',22000,'images/MonAn/mi-xao.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(20,4,'MA020','Mì xào đặc biệt','Phần mì xào đầy đủ đồ ăn kèm.',45000,'images/MonAn/mi-xao.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(21,5,'MA021','Trà đào','Trà đào thanh mát.',20000,'images/MonAn/tra-dao.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(22,5,'MA022','Trà đào cam sả','Trà đào kết hợp cam và sả.',25000,'images/MonAn/tra-dao.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(23,5,'MA023','Trà đào mật ong','Trà đào kết hợp mật ong.',25000,'images/MonAn/tra-dao.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(24,5,'MA024','Trà đào chanh','Trà đào kết hợp nước chanh.',22000,'images/MonAn/tra-dao.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(25,5,'MA025','Trà đào size lớn','Trà đào phần lớn.',30000,'images/MonAn/tra-dao.jpg','dang_kinh_doanh','2026-12-04 20:24:32','2026-12-04 20:24:32'),(26,1,'MA026','Cơm gà sốt tiêu','Cơm gà ăn kèm sốt tiêu đậm đà.',38000,'images/MonAn/com-ga.jpg','dang_kinh_doanh','2026-12-04 20:32:01','2026-12-04 20:32:01'),(27,2,'MA027','Bún bò đặc biệt','Bún bò đặc biệt với nước dùng đậm đà.',45000,'images/MonAn/bun-bo.jpg','dang_kinh_doanh','2026-12-04 20:32:01','2026-12-04 20:32:01'),(28,3,'MA028','Bánh mì Chef\'s Special','Bánh mì đặc biệt của căng tin.',30000,'images/MonAn/banh-mi.jpg','dang_kinh_doanh','2026-12-04 20:32:01','2026-12-04 20:32:01'),(29,4,'MA029','Mì xào trứng','Mì xào kết hợp trứng và rau củ.',28000,'images/MonAn/mi-xao.jpg','dang_kinh_doanh','2026-12-04 20:32:01','2026-12-04 20:32:01'),(30,5,'MA030','Trà đào nhiệt đới','Trà đào kết hợp hương vị trái cây nhiệt đới.',25000,'images/MonAn/tra-dao.jpg','tam_het','2026-12-04 20:32:01','2026-12-04 20:32:01');
/*!40000 ALTER TABLE `mon` ENABLE KEYS */;

--
-- Dumping data for table `nhom_tuy_chon`
--

/*!40000 ALTER TABLE `nhom_tuy_chon` DISABLE KEYS */;
INSERT INTO `nhom_tuy_chon` VALUES (1,'Kích cỡ',NULL,1,'2026-12-04 20:24:31','2026-12-04 20:24:31'),(2,'Đồ ăn kèm',NULL,1,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(3,'Đồ ăn thêm cho bún',NULL,1,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(4,'Nhân bánh mì bổ sung',NULL,1,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(5,'Đồ ăn thêm cho mì',NULL,1,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(6,'Mức đá',NULL,1,'2026-12-04 20:24:32','2026-12-04 20:24:32');
/*!40000 ALTER TABLE `nhom_tuy_chon` ENABLE KEYS */;

--
-- Dumping data for table `tuy_chon`
--

/*!40000 ALTER TABLE `tuy_chon` DISABLE KEYS */;
INSERT INTO `tuy_chon` VALUES (1,1,'Vừa',0,1,0,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(2,1,'Lớn',8000,1,1,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(3,2,'Trứng ốp la',6000,1,0,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(4,2,'Dưa leo',0,1,1,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(5,2,'Canh',5000,1,2,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(6,3,'Thêm bún',5000,1,0,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(7,3,'Thêm thịt bò',10000,1,1,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(8,3,'Thêm chả',7000,1,2,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(9,3,'Thêm rau',0,1,3,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(10,4,'Thêm trứng',5000,1,0,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(11,4,'Thêm thịt',7000,1,1,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(12,4,'Thêm chả',5000,1,2,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(13,4,'Thêm pate',3000,1,3,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(14,5,'Thêm mì',5000,1,0,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(15,5,'Thêm bò',10000,1,1,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(16,5,'Thêm trứng',6000,1,2,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(17,5,'Thêm rau củ',3000,1,3,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(18,6,'Không đá',0,1,0,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(19,6,'Ít đá',0,1,1,'2026-12-04 20:24:32','2026-12-04 20:24:32'),(20,6,'Đá bình thường',0,1,2,'2026-12-04 20:24:32','2026-12-04 20:24:32');
/*!40000 ALTER TABLE `tuy_chon` ENABLE KEYS */;

--
-- Dumping data for table `mon_nhom_tuy_chon`
--

/*!40000 ALTER TABLE `mon_nhom_tuy_chon` DISABLE KEYS */;
INSERT INTO `mon_nhom_tuy_chon` VALUES (1,1,1,1,1,1,0,'2026-12-04 20:24:32','2026-12-04 20:53:35'),(2,1,2,0,0,2,1,'2026-12-04 20:24:32','2026-12-04 20:53:35'),(3,2,2,0,0,2,0,'2026-12-04 20:24:32','2026-12-04 20:53:36'),(4,6,3,0,0,3,0,'2026-12-04 20:24:32','2026-12-04 20:53:36'),(5,11,4,0,0,3,0,'2026-12-04 20:24:32','2026-12-04 20:53:36'),(6,16,5,0,0,3,0,'2026-12-04 20:24:32','2026-12-04 20:53:36'),(7,21,6,1,1,1,0,'2026-12-04 20:24:32','2026-12-04 20:53:36');
/*!40000 ALTER TABLE `mon_nhom_tuy_chon` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-05 11:31:33
