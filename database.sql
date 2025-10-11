-- MariaDB dump 10.19  Distrib 10.5.19-MariaDB, for Linux (x86_64)
--
-- Host: mysql    Database: news
-- ------------------------------------------------------
-- Server version	11.6.2-MariaDB-ubu2404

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
-- Current Database: `news`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `news` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_uca1400_ai_ci */;

USE `news`;

--
-- Table structure for table `article`
--

DROP TABLE IF EXISTS `article`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `article` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `categoryId` varchar(45) DEFAULT NULL,
  `title` varchar(45) DEFAULT NULL,
  `description` varchar(4500) DEFAULT NULL,
  `date` varchar(45) DEFAULT NULL,
  `staff_id` varchar(45) DEFAULT NULL,
  `image` varchar(1000) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `article`
--

LOCK TABLES `article` WRITE;
/*!40000 ALTER TABLE `article` DISABLE KEYS */;
INSERT INTO `article` VALUES (4,'1','Man Wins Prizes','Mauris sed eros mollis elit suscipit blandit. Suspendisse tristique vestibulum tortor eu aliquet. Curabitur a lacus vestibulum, efficitur sapien nec, ultricies sapien. Nam consequat cursus fermentum. Nullam sed facilisis justo. Donec non placerat urna. Cras feugiat vel lacus nec pellentesque. Aenean sed arcu ex. Duis elit ligula, tincidunt quis porta sed, iaculis ac sapien. Integer congue accumsan dui sit amet mattis. Sed at ipsum ac est blandit hendrerit eget quis orci. Aenean at porta turpis. Aliquam sit amet interdum mi. Praesent nec nisl id tortor bibendum commodo non sed nunc. Cras eu metus placerat, laoreet lectus a, lobortis turpis.','2025-01-19 09:05:09','6',NULL),(6,'3','Northampton football team wins championships','Integer tempus commodo quam, vitae vulputate ipsum porttitor sed. Vivamus hendrerit sapien eu placerat lacinia. Aliquam malesuada scelerisque ultricies. Proin vitae pellentesque ligula. Aliquam feugiat, ante fermentum scelerisque iaculis, purus mi ornare tortor, condimentum accumsan dolor mauris sed dui. Ut sit amet orci tincidunt, scelerisque nibh nec, dictum justo. In tempor lectus sed vulputate lobortis. Fusce quam lacus, feugiat in placerat eu, consectetur eget felis. Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Curabitur semper tortor et tellus tempor, non rhoncus est varius. Sed elementum tellus non arcu dictum convallis. In non posuere quam, at interdum ligula. Nullam vestibulum arcu et pulvinar ornare. Ut varius arcu sit amet turpis rutrum, vitae ultricies est porta. ','2025-01-19 09:05:49','7',NULL),(7,'2','Northampton Christmas Lights Turned Off',' Mauris sed eros mollis elit suscipit blandit. Suspendisse tristique vestibulum tortor eu aliquet. Curabitur a lacus vestibulum, efficitur sapien nec, ultricies sapien. Nam consequat cursus fermentum. Nullam sed facilisis justo. Donec non placerat urna. Cras feugiat vel lacus nec pellentesque. Aenean sed arcu ex. Duis elit ligula, tincidunt quis porta sed, iaculis ac sapien. Integer congue accumsan dui sit amet mattis. Sed at ipsum ac est blandit hendrerit eget quis orci. Aenean at porta turpis. Aliquam sit amet interdum mi. Praesent nec nisl id tortor bibendum commodo non sed nunc. Cras eu metus placerat, laoreet lectus a, lobortis turpis. ','2025-01-19 09:09:24','5',NULL),(11,'3','Man City downfall has began','ccccccccccwoijifer0wooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooocjopiweid0cweic09weikci9ewdi9-ed9-qwed9qedi-9eid--q-oqiqdq-i-qid-9-dqi-idq-0i9-qid-9qdi-9iqd0=0-di-0w0-di0-dq0-wid-9qwid-0wqi0-diq-dikowd-','2025-01-19 08:43:41','1',NULL),(17,'21','The Enchanted Forest','In the heart of the Enchanted Forest, where the trees whispered secrets to the wind, lived a curious fox named Fennel. Fennel had fur as red as the autumn leaves and eyes that sparkled like the morning dew. Every day, he would explore the forest, discovering hidden paths and ancient ruins.\r\n\r\nOne misty morning, Fennel stumbled upon a shimmering pond. As he gazed into the water, he saw not his reflection, but a vision of a distant land filled with towering castles and flying dragons. Intrigued, Fennel decided to embark on a journey to find this magical place.','2025-01-19 08:46:05','1',NULL),(18,'1','tesytryftuy','rsxctcytuv','2025-01-19 13:12:18','5',NULL),(19,'20','dfochfr;oj','noicl4chfou4iuo','2025-01-19 13:17:21','5','uploads/articles/678cfb614b131-itachi.jpg'),(20,'21','fox','tuifogyftri7fo68gyi7fog86','2025-01-19 13:48:43','5','uploads/articles/678d02bad159e-OIP.jpeg'),(21,'19','Last','Last','2025-01-19 21:03:44','5','uploads/articles/678d6892d6d61-Background_07.png');
/*!40000 ALTER TABLE `article` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category`
--

LOCK TABLES `category` WRITE;
/*!40000 ALTER TABLE `category` DISABLE KEYS */;
INSERT INTO `category` VALUES (1,'Local News'),(2,'Local Events'),(3,'Sports'),(19,'Weather'),(20,'Celebrities'),(21,'Stories'),(22,'Last');
/*!40000 ALTER TABLE `category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact`
--

DROP TABLE IF EXISTS `contact`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  `telephone` varchar(13) DEFAULT NULL,
  `email` varchar(45) DEFAULT NULL,
  `message` varchar(5000) DEFAULT NULL,
  `status` varchar(45) DEFAULT 'NOT RESPONDED',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact`
--

LOCK TABLES `contact` WRITE;
/*!40000 ALTER TABLE `contact` DISABLE KEYS */;
INSERT INTO `contact` VALUES (1,'abi','9-1084219-12','abi@gmail.com','kmqojhd9uqqqqqqqqqqqqqqqqqeowfdjuewjuejfuj9ujfuujfuwjfueju9fwu9fnjwnuewju9eufjwujfrjfijwufju9eufhufu9cudjfcu9fwjcurhcubr8cnruhcu9iwehvu9rjhunci9eojrc8uiiuer','RESPONDED'),(2,'abi','9-1084219-12','abi@gmail.com','jcdwooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooucdjcuwidncuwdcjnwiojncncuiowcl','NOT RESPONDED'),(3,'hhd','12345674','ahhd@gmail.com','mcdwpicou89roicjuweiojicmjoicoiwr98uojcx9wocmwjfcu9ywrjocijhuw','NOT RESPONDED'),(4,'TEST','2783','test@gmail.com','TEST','NOT RESPONDED'),(5,'TEST','2783','test@gmail.com','XJOE[JCH97RUQJ97','RESPONDED'),(6,'Final','12345674','Final@test.org','cjiopew;jvpo[ivkjuwoiepjuepoiwpowipviwepou','NOT RESPONDED'),(7,'Last','1445585420','last@example.org','9840jvmejouv9eimlkvwmomlkwefikmvwel','RESPONDED'),(8,'test run','1445585420','last@example.org','fehip7yu;jcwhyU8OJW','RESPONDED');
/*!40000 ALTER TABLE `contact` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff`
--

DROP TABLE IF EXISTS `staff`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `staff` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `owner` varchar(45) DEFAULT 'NO',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff`
--

LOCK TABLES `staff` WRITE;
/*!40000 ALTER TABLE `staff` DISABLE KEYS */;
INSERT INTO `staff` VALUES (1,'admin','$2y$12$Qi.0gXZpDc.U2jGQOd.6Ieiko3v7D.TwnSKF4tsqcoPPCmBIOWpZu','YES'),(4,'sue','$2y$12$3..mfcvqXSOH.3NFTQRWouUd/fORn7rqBFZVHjXQHUjj8y8w4kKq6','NO'),(5,'Jack','$2y$12$u8lecfpgM2FaHhL4mbHYBeOx/iaZh3mJUVarPVdMFThhkSAe7YdEe','NO'),(6,'Robin','$2y$12$VmidticWvmmNWXo5rzMOwO5XxYTMlrHLliqQHJxzT8YLtlXb2YKZW','NO'),(7,'Amanda','$2y$12$SslD2CNvLUiydcRqFfZZ.OGRS2j0MzGYowLBKp3UOR1XX0GatkdDS','NO'),(9,'Test run','$2y$12$65SjHShB9vYJRABsY2jk/eQTd1KZJX1/1JacX3FRdyIQNSHqiGLXW','NO');
/*!40000 ALTER TABLE `staff` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'john doe','john.doe@example.org','$2y$12$/T1FoFp0KgQZI3l9xTJyNe/UmJBEM48C03SB.WHzMuh0sIp/PutPy'),(2,'Bruce Wayne','brucewayne@example.org','$2y$12$pFKjvj5Nw4i8OVkd6qjROu16D7DAsNM6tVGM9Ssd93BfzZWYcyUby'),(3,'test','test@example.org','$2y$12$1aM/mjnxMF5q6QWk3RZ88.JFmi9DW8lGe6fMINg/mkSFJap.mYu7a'),(4,'new','new@example.org','$2y$12$zeWn4P32YNG1eqTgk2jqYeMTKS3mZzHXLz5G/6cj4zWHGf6OAoCEW'),(5,'emmanuel','emmanuel@example.org','$2y$12$pInbjRJcSL0VFYRKjWLgl.4A30D8ObItxjcbt03ts3xzxm9IIDpUG'),(6,'Tori','tori@example.org','$2y$12$iECgvZuEfylZYMHsekj7xOwfhnkVRa4xHw57YjhK8aupXCGPU.F3.'),(7,'korinna','korinna@example.org','$2y$12$l4pU0sxEq4NA0SjkOcOKuuukFnianhchRNuGoC8IiGFUfscS9pVlS'),(8,'korinna','korinna@example.org','$2y$12$AeBAwaJJADp6uf/esD3YpuIPd1e1AeOa99etshprElvHgPE63ZdwK');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_comments`
--

DROP TABLE IF EXISTS `user_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `article_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `comment` varchar(1000) DEFAULT NULL,
  `date` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_comments`
--

LOCK TABLES `user_comments` WRITE;
/*!40000 ALTER TABLE `user_comments` DISABLE KEYS */;
INSERT INTO `user_comments` VALUES (1,4,3,'FIRST COMMENT!!!!','2025-01-18 20:27:55'),(2,17,5,'Very Interesting story really enjoyed it ','2025-01-19 09:55:21'),(3,11,7,'JUST wait the come back is coming!!!!!!!!!','2025-01-19 10:17:45'),(4,17,6,'Incredible story too short!!!!!!!!\r\n','2025-01-19 16:27:13');
/*!40000 ALTER TABLE `user_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'news'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-02-06 11:16:22
