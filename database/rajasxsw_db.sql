-- MySQL dump 10.13  Distrib 5.5.47-37.7, for Linux (x86_64)
--
-- Host: localhost    Database: rajasxsw_db
-- ------------------------------------------------------
-- Server version	5.5.47-37.7-log

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `aboutrajasthan`
--

DROP TABLE IF EXISTS `aboutrajasthan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `aboutrajasthan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `duration` longtext NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `aboutrajasthan`
--

LOCK TABLES `aboutrajasthan` WRITE;
/*!40000 ALTER TABLE `aboutrajasthan` DISABLE KEYS */;
INSERT INTO `aboutrajasthan` (`id`, `naam`, `metatitle`, `title`, `duration`, `description`, `image`) VALUES (2,'History Of Rajasthan','History-Of-Rajasthan-Rajasthan-Vacations','','','<p>\r\n	<strong style=\"font-size: 12px;\">The history of Rajasthan can be classified into three parts owing to the different epochs-Ancient, Medieval and Modern.</strong></p>\r\n','1462271962SAX_28912.jpg'),(3,'Culture Of Rajasthan','Culture-Of-Rajasthan','','','<p>\r\n	<strong>Rajasthan has artistic and cultural traditions, rich and varied folk culture from villages which is often depicted symbolic of the state.</strong></p>\r\n','1462272612RIFF-hero.jpg'),(6,'Cuisines Of Rajasthan','Cuisines-Of-Rajasthan','','','<p>\r\n	<strong>Rajasthani cuisine was influenced by both the war-like lifestyles of its inhabitants and the availability of ingredients in this arid region.</strong></p>\r\n','1462274287india-jaipur-5.jpg'),(7,'Climate Of Rajasthan','Climate-Of-Rajasthan','','','<p>\r\n	<strong style=\"font-size: 12px;\">The Climate of Rajasthan is generally Hot, Cold, Rainy and Dry.&nbsp;</strong><strong style=\"font-size: 12px;\">There are distinct temperature range variations diurnal and seasonally.</strong></p>\r\n','1462275564IMG_9892.JPG'),(9,'Fairs Of Rajasthan','Fairs-Of-Rajasthan','','','<p>\r\n	<strong>Rajasthani life is full of celebrations, Countless fairs packed with fun, rituals are observed over the year.</strong></p>\r\n','1462276561Pushkar-Fair.jpg1'),(10,'Art Of Rajasthan','Art-Of-Rajasthan','','','<p>\r\n	<strong>Raj. is a home to outstanding varieties of traditional arts. Rajasthan have been captivating the heart of entire world.</strong></p>\r\n','1462276746Kachi-ghodi-dance.jpg'),(11,'Festivals Of Rajasthan','Festivals-Of-Rajasthan','','','<p>\r\n	<strong>Festivals of Rajasthan bring the desert into life and fill colours of joy. Festivals provide a platform to folk dancers and singers.</strong></p>\r\n','1462276829rajasthan-fairs-festivals.jpg'),(12,'Music Of Rajasthan','Music-Of-Rajasthan','','','<p>\r\n	<strong>Music of Rajasthan is the heart touching music &amp; several important centers of Indian musical development.</strong></p>\r\n','1462277083background-slide4.jpg'),(13,'Folk Instruments Rajasthan','Folk-Instruments-Rajasthan','','','<p>\r\n	<strong>The vast array of Rajasthani folk insturments is made ingeniously from a variety of materials. Flutes and many more.</strong></p>\r\n','146227816412331590_213359865663569_1936021084_n.jpg'),(14,'Architecture Of Rajasthan','Architecture-Of-Rajasthan','','','<p>\r\n	<strong>Architecture in Rajasthan represents many types of buildings, which may be classed either as secular or religious.</strong></p>\r\n','1462278674562059.jpg'),(15,'Handicraft Of Rajasthan','Handicraft-Of-Rajasthan','','','<p>\r\n	<strong>Rajasthan is among the richest state in terms of handicraft items. Some handicraft products are creating by manufacturers.</strong></p>\r\n','14622788586a1.jpg'),(16,'Jewellery Of Rajasthan','Jewellery-Of-Rajasthan','','','<p>\r\n	<strong>Rajasthan is famous especially for ornaments. Each part of Rajasthan is known for its own distinct style of Silver &amp; Gold Jewellery.</strong></p>\r\n','1462279114RAJASTHANI-TRADITIONAL-NECKLACE-KANTHI-b4c68e85-bcce-4507-a1ca-4540ebf9f025.jpg'),(17,'Folk Dance Of Rajasthan','Folk-Dance-Rajasthan','','','<p>\r\n	<strong>Rajasthan has many forms of folk dances which are attractive and enjoyable. Rajasthani folk dances are popular all around the globe.</strong></p>\r\n','1462279627ghoomer-2.jpg'),(19,'Palace Of Rajasthan','Palaces-Of-Rajasthan','','','<p>\r\n	<strong>Rajasthan is famous all over the world for its stunning Palaces that have been gloriously standing since decades in this princely state.</strong></p>\r\n','1462280588sariska-palace.jpg'),(20,'Lakes Of Rajasthan','Lakes-Of-Rajasthan','','','<p>\r\n	<strong>There are several lakes in Rajasthan which also describe the rich culture. The lakes are Pichola Lake, Nakki Lake etc.</strong></p>\r\n','1462281601boat-ride-on-lake-pichola-udaipur.jpg'),(21,'Museums Of Rajasthan','Museums-Of-Rajasthan','','','<p>\r\n	<strong>Museums are the surest way of gaining a clear and detailed understanding of the culture, traditions, arts, history, crafts, etc.</strong></p>\r\n','14625367414594607468_21460cb012_b.jpg'),(22,'Shopping In Rajasthan','Shopping-In-Rajasthan','','','<p>\r\n	<strong>Rajasthan is truly a shopper&#39;s paradise that has been able to preserve its cultural and traditional art &amp; craft forms.</strong></p>\r\n','14625370397c985-beautifulrajasthan.jpg'),(23,'Spiritual Places In Rajasthan','Spiritual-Places-In-Rajasthan','','','<p>\r\n	<strong>Rajasthan encompasses almost all the religions of the world. People of different religious inclinations live peacefully and in harmony.</strong></p>\r\n','1462537407slide5.jpg'),(25,'Hotels Of Rajasthan','Hotels-Rajasthan','','','<p>\r\n	<strong style=\"font-size: 12px;\">The hotels are budget friendly and provide a good service. Apart from providing you with a stay the hotels also organizes guided tours.</strong></p>\r\n','1464352173aim_bn_1_1311834188.jpg');
/*!40000 ALTER TABLE `aboutrajasthan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banner`
--

DROP TABLE IF EXISTS `banner`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `banner` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `description` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banner`
--

LOCK TABLES `banner` WRITE;
/*!40000 ALTER TABLE `banner` DISABLE KEYS */;
INSERT INTO `banner` (`id`, `name`, `title`, `photo`, `description`) VALUES (25,'Amber Fort, Jaipur - Rajasthan','','Jaipur-Amber-fort-bigstock-India-in-Raj-48548195.jpg',''),(26,'Pushkar Fair, Ajmer - Rajasthan','','10996511413_454e2f6985_o.jpg',''),(29,'Trinetra Ganesh Temple, Ranthambore - Sawai Madhopur - Rajasthan','','ganesh ji1.jpg',''),(30,'Kalbelia Folk Dance, Jaisalmer - Rajasthan','','dancing_in_the_desert_.jpg',''),(31,'Art & Craft - Rajasthan','','img_6644.jpg',''),(32,'Desert Camps - Rajasthan','','getlstd-property-photo.jpg',''),(33,'Havelis - Rajasthan','','khatu-haveli.jpg',''),(34,'Lake Palace Udaipur - Rajasthan','','taj-palace-udaipur.jpg',''),(35,'Traditional Camel Polo Sport - Rajasthan','','img_1789.jpg',''),(36,'Teej Festival, Jaipur - Rajasthan','','Jaipur-TeejProcession.jpg',''),(37,'Red Fort, Delhi - India','','delhi lal qila.jpg',''),(38,'Umaid Bhawan Palace, Jodhpur - Rajasthan','','Wedding-Destination-Rajasthan1.jpg',''),(40,'Ranthambore National Park, Sawai Madhopur - Rajasthan','','tiger-home-page-1.jpg',''),(42,'Juha Waterfall, Banswara - Rajasthan','','Juha.jpg',''),(43,'Camel Safari, Jaisalmer - Rajasthan','','jaisalmer-desert-safari (1).jpg',''),(45,'Palace On Wheels Train - Rajasthan - India','','905560_1058688090821827_3380887370156102908_o.jpg',''),(46,'Aravali Mountain Hills, Siliserh Lake, Alwar - Rajasthan','','Blue-Waters-Siliserh-Lake-Aravali-Hills-Alwar-Rajasthan.jpg',''),(47,'Guru Shikhar, Mount Abu, Sirohi - Rajasthan','','Gurushikhr.jpg',''),(48,'Hot Air Balloon Safari - Rajasthan','','HotAirBallooning-Ranthambore.jpg',''),(49,'Taj Mahal, Agra - Uttar Pradesh','','taj-mahal-full-hd-pics.jpg','');
/*!40000 ALTER TABLE `banner` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blog`
--

DROP TABLE IF EXISTS `blog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `blog` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blog`
--

LOCK TABLES `blog` WRITE;
/*!40000 ALTER TABLE `blog` DISABLE KEYS */;
INSERT INTO `blog` (`id`, `naam`, `metatitle`, `date`, `description`, `image`) VALUES (32,'A LESSON IN KINDESS WHILE HITCHHIKING THROUGH ICELAND','blog','2016-04-26 23:31:29','<p>\r\n	<span style=\"color: rgb(7, 37, 63); font-family: &quot;Open Sans&quot;, sans-serif; font-size: 15px; line-height: 30px;\">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span></p>\r\n','blog2.jpg'),(33,'What is Lorem Lpsum','blogs','2016-04-26 23:32:40','<p>\r\n	<span style=\"color: rgb(7, 37, 63); font-family: &quot;Open Sans&quot;, sans-serif; font-size: 15px; line-height: 30px;\">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span></p>\r\n','blog2.jpg');
/*!40000 ALTER TABLE `blog` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `camps`
--

DROP TABLE IF EXISTS `camps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `camps` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `duration` longtext NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `camps`
--

LOCK TABLES `camps` WRITE;
/*!40000 ALTER TABLE `camps` DISABLE KEYS */;
/*!40000 ALTER TABLE `camps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `distance`
--

DROP TABLE IF EXISTS `distance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `distance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `description` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `distance`
--

LOCK TABLES `distance` WRITE;
/*!40000 ALTER TABLE `distance` DISABLE KEYS */;
INSERT INTO `distance` (`id`, `name`, `title`, `photo`, `description`) VALUES (40,'','','distance.205235700_std.JPG','<p>\r\n	distance chart</p>\r\n');
/*!40000 ALTER TABLE `distance` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dropdown`
--

DROP TABLE IF EXISTS `dropdown`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dropdown` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dropdown`
--

LOCK TABLES `dropdown` WRITE;
/*!40000 ALTER TABLE `dropdown` DISABLE KEYS */;
/*!40000 ALTER TABLE `dropdown` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `email`
--

DROP TABLE IF EXISTS `email`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `email` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email`
--

LOCK TABLES `email` WRITE;
/*!40000 ALTER TABLE `email` DISABLE KEYS */;
INSERT INTO `email` (`id`, `email`) VALUES (1,'adasd'),(2,'a@gmail.com'),(4,'amitsharma@gmail.com');
/*!40000 ALTER TABLE `email` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event`
--

DROP TABLE IF EXISTS `event`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `description` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event`
--

LOCK TABLES `event` WRITE;
/*!40000 ALTER TABLE `event` DISABLE KEYS */;
INSERT INTO `event` (`id`, `name`, `title`, `photo`, `description`) VALUES (38,'Event & Conferance','','11222690_799275776861481_2021232995894538508_n.png','');
/*!40000 ALTER TABLE `event` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `exclusive`
--

DROP TABLE IF EXISTS `exclusive`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `exclusive` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `duration` longtext NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exclusive`
--

LOCK TABLES `exclusive` WRITE;
/*!40000 ALTER TABLE `exclusive` DISABLE KEYS */;
INSERT INTO `exclusive` (`id`, `naam`, `metatitle`, `title`, `duration`, `description`, `image`) VALUES (1,'Rajasthan Wildlife Tour','Rajasthan-Wildlife-Tour','Alwar, Sawai Madhopur, Chittorgarh, Udaipur, Bharatpur, Kota, Bundi, Rajsamand','','','1462201817Sambhar-deer-wearily-watch-a-tiger-pass-as-the-sun-dies-on-Ranthambhore-Aditya-Singh.jpg'),(2,'Rajasthan Desert Tour','Rajasthan-Desert-Tour','Jaisalmer, Bikaner, Jodhpur, Nagour, Jhunjhunu, Ajmer','','','1462202270jaiselmer.jpg'),(3,'Rajasthan Spiritual Tour','Rajasthan-Spiritual-Tour','Jaipur-Govind Dev Ji , Ajmer-Khwaja Moinuddin Chisti & Pushkar-Brahma, Rajsamand-Nathdwara, Churu-Salasar, Sikar-Khatu Shaym, Dausa-Mehandipur Balaji, Bikaner-Deshnok, Sirohi-Ranakpur, Chittorgarh-Sawaliya Seth, Barmer-Nakoda Ji, Jaisalmer-Ramdevra','','','1462204242177212491.png'),(4,'Rajasthan Forts & Palaces Tour','Rajasthan-Forts-Palaces-Tour','Jaipur, Jodhpur, Jaisalmer, Udaipur, Bikaner, Jhalawar, Kumbhal Garh, Chittorgarh, Ranthambore, Alwar','','','1462205591shutterstock_98886164.jpg'),(5,'Rajasthan Luxury Tour','Rajasthan-Luxury-Tour','Jaipur, Mandawa, Bikaner, Jaisalmer, Jodhpur, Udaipur, Samode, Bharatpur, Shahpura Bagh','','','1462206438oberoi-udaivilas-semi-private-pools-luxury-hotel-udaipur-rajasthan.jpg'),(7,'Rajasthan Heritage Tour','Rajasthan-Heritage-Tour','Neemrana, Nawalgarh, Bikaner, Jaisalmer, Jodhpur, Jaipur, Udaipur, Jodhpur, Khimsar, Mandawa, Samode, Pushkar','','','1462248990Castle_Mandawa_-_Main_Gate_-_Copy.JPG');
/*!40000 ALTER TABLE `exclusive` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `email` varchar(500) NOT NULL,
  `comment` mediumtext NOT NULL,
  `ap` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feedback`
--

LOCK TABLES `feedback` WRITE;
/*!40000 ALTER TABLE `feedback` DISABLE KEYS */;
INSERT INTO `feedback` (`id`, `name`, `photo`, `email`, `comment`, `ap`) VALUES (10,'amit','1.jpg','aksales@rediffmail.com','Maecenas scelerisque, arcu et accumsan consectetur, tortor sapien euismod est, ac mattis justo neque eu lorem. ','1'),(11,'prem','2.jpg','prem@gmail.com','Maecenas scelerisque, arcu et accumsan consectetur, tortor sapien euismod est, ac mattis justo neque eu lorem.','1');
/*!40000 ALTER TABLE `feedback` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fleetlist`
--

DROP TABLE IF EXISTS `fleetlist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fleetlist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fleetlist`
--

LOCK TABLES `fleetlist` WRITE;
/*!40000 ALTER TABLE `fleetlist` DISABLE KEYS */;
INSERT INTO `fleetlist` (`id`, `name`, `title`) VALUES (15,'Coaches','Bus-Rental-Jaipur-Rajasthan'),(16,'Economy Cars','Car-Rental-Jaipur-Rajasthan'),(17,'Luxury Cars','Luxury-Cars-Rental-Jaipur-Rajasthan'),(18,'Xuv & Muv','Suv-and-Muv-Car-Rental-Jaipur-Rajasthan');
/*!40000 ALTER TABLE `fleetlist` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fleets`
--

DROP TABLE IF EXISTS `fleets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fleets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(500) NOT NULL,
  `name` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `manufacture` varchar(500) NOT NULL,
  `air` varchar(500) NOT NULL,
  `seat` varchar(500) NOT NULL,
  `km` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fleets`
--

LOCK TABLES `fleets` WRITE;
/*!40000 ALTER TABLE `fleets` DISABLE KEYS */;
INSERT INTO `fleets` (`id`, `title`, `name`, `metatitle`, `manufacture`, `air`, `seat`, `km`, `photo`) VALUES (9,'Bus-Rental-Jaipur-Rajasthan','Volvo','Car in Jaipur','','Yes','45','Maecenas scelerisque, arcu et accumsan consectetur, tortor sapien euismod est, ac mattis justo neque eu lorem.','Mercedes-Benz-Coach.jpg'),(10,'Bus-Rental-Jaipur-Rajasthan','Ashoka Leyland','Car in Bikaner','','Yes','50','Maecenas scelerisque, arcu et accumsan consectetur, tortor sapien euismod est, ac mattis justo neque eu lorem. ','shutterstock_63633430.jpg');
/*!40000 ALTER TABLE `fleets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gallery`
--

DROP TABLE IF EXISTS `gallery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `description` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gallery`
--

LOCK TABLES `gallery` WRITE;
/*!40000 ALTER TABLE `gallery` DISABLE KEYS */;
INSERT INTO `gallery` (`id`, `name`, `title`, `photo`, `description`) VALUES (34,'','','2-1024x791.jpg',''),(35,'','','biblical-counseling-certificate-1024x781.jpg',''),(36,'','','certificate11-1024x774.jpg',''),(37,'','','Museum-of-Favorite-Shirts-Certificate-of-Induction-web-1024x791.jpg','');
/*!40000 ALTER TABLE `gallery` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `golden`
--

DROP TABLE IF EXISTS `golden`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `golden` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `golden`
--

LOCK TABLES `golden` WRITE;
/*!40000 ALTER TABLE `golden` DISABLE KEYS */;
INSERT INTO `golden` (`id`, `naam`, `metatitle`, `title`, `description`, `image`) VALUES (32,'Golden Triangle Tour','Golden-Triangle-Tour-Rajasthan-Vacations','Delhi, Agra, Jaipur','<p>\r\n	<span style=\"font-size:12px;\"><strong>The Incredible Golden Triangle Tour - Covering Delhi, Agra and Jaipur&nbsp;having grandeur, glory &amp; history. Golden Triangle Tour is the most popular tourist choice in India.</strong></span></p>\r\n','goldentrianglesss.png');
/*!40000 ALTER TABLE `golden` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `heritage`
--

DROP TABLE IF EXISTS `heritage`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `heritage` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `heritage`
--

LOCK TABLES `heritage` WRITE;
/*!40000 ALTER TABLE `heritage` DISABLE KEYS */;
/*!40000 ALTER TABLE `heritage` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `indiatour`
--

DROP TABLE IF EXISTS `indiatour`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `indiatour` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `duration` longtext NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `indiatour`
--

LOCK TABLES `indiatour` WRITE;
/*!40000 ALTER TABLE `indiatour` DISABLE KEYS */;
INSERT INTO `indiatour` (`id`, `naam`, `metatitle`, `title`, `duration`, `description`, `image`) VALUES (27,'Goa Tour','goa-tour','Tekaddy','<p>\r\n	10 Days</p>\r\n','<p>\r\n	Lorem Ipsum is simply dummy text. Lorem Ipsum is simply dummy text of the printing.</p>\r\n','Lake Palace, Udaipur.jpg'),(28,'Romantic Paris','romantic-paris','France','<p>\r\n	9 Days</p>\r\n','<p>\r\n	Lorem Ipsum is simply dummy text. Lorem Ipsum is simply dummy text of the printing.</p>\r\n','145971090752ac099496033wildlife.jpg'),(29,'Romantic Paris','romantic-paris','France','','<p>\r\n	Lorem Ipsum is simply dummy text. Lorem Ipsum is simply dummy text of the printing.</p>\r\n','1459710907526a0ca6b83c2hawa-mahal.jpg'),(30,'Blue Beach','blue-beach','Dubai','<p>\r\n	12 Days</p>\r\n','<p>\r\n	Lorem Ipsum is simply dummy text. Lorem Ipsum is simply dummy text of the printing.</p>\r\n','14597111585385b9fdf1572A_copy.png'),(31,'Blue Beach','blue-beach','Dubai','','<p>\r\n	Lorem Ipsum is simply dummy text. Lorem Ipsum is simply dummy text of the printing.</p>\r\n','1459711158hawa-mahal.jpg');
/*!40000 ALTER TABLE `indiatour` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `media` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `description` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
INSERT INTO `media` (`id`, `name`, `title`, `photo`, `description`) VALUES (38,'rajsthan','','abouut.php','');
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `photo_change`
--

DROP TABLE IF EXISTS `photo_change`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `photo_change` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `topic` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `photo_change`
--

LOCK TABLES `photo_change` WRITE;
/*!40000 ALTER TABLE `photo_change` DISABLE KEYS */;
INSERT INTO `photo_change` (`id`, `topic`, `photo`) VALUES (1,'aboutus','about.jpg'),(2,'why us','03.jpg');
/*!40000 ALTER TABLE `photo_change` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rajasthanvacation`
--

DROP TABLE IF EXISTS `rajasthanvacation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rajasthanvacation` (
  `id` int(11) NOT NULL,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `duration` longtext NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rajasthanvacation`
--

LOCK TABLES `rajasthanvacation` WRITE;
/*!40000 ALTER TABLE `rajasthanvacation` DISABLE KEYS */;
/*!40000 ALTER TABLE `rajasthanvacation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `romantic`
--

DROP TABLE IF EXISTS `romantic`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `romantic` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(500) NOT NULL,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `fortname` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=168 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `romantic`
--

LOCK TABLES `romantic` WRITE;
/*!40000 ALTER TABLE `romantic` DISABLE KEYS */;
INSERT INTO `romantic` (`id`, `type`, `naam`, `metatitle`, `fortname`, `title`, `description`, `image`) VALUES (34,'Rajasthan Wildlife Sanctuaries','Rajasthan Wildlife Sanctuaries','Rajasthan-Wildlife-Sanctuaries-Rajasthan-Vacations','','Alwar, Sawai Madhopur, Chittorgarh, Udaipur, Bharatpur, Kota, Bundi, Rajsamand, Etc.','<div>\r\n	Rajasthan Wildlife, Rajasthan Wildlife Tour, Rajasthan Wildlife Tour Package, Rajasthan Wildlife Sanctuaries, Rajasthan Wildlife Safari, Wildlife Sanctuaries In Rajasthan, Ranthambore Tour.</div>\r\n','1469618971Ranthambhore_Tiger_park.jpg'),(59,'Rajasthan Forts','Nahargarh Fort','Nahargarh-Fort-Rajasthan-Vacations','','Jaipur-Rajasthan','','1469862149DSC00865-1.jpg'),(60,'Rajasthan Forts','Ranthambore Fort','Ranthambore-Fort-Rajasthan-Vacations','','Ranthambore - Sawai Madhopur - Rajasthan ','','1469863344Ranthambore.jpg'),(61,'Rajasthan Forts','Mehrangarh Fort','Mehrangarh-Fort-Rajasthan-Vacations','','Jodhpur - Rajasthan','','1469868126Gozer_Jodhpur.jpg'),(62,'Rajasthan Forts','Gagron Fort','Gagron-Fort-Jhalawar-Rajasthan-Vacations','','Jhalawar - Rajasthan','','1469868605IMG_6774_opt.jpeg'),(63,'Rajasthan Forts','Kumbhalgarh Fort','Kumbhalgarh-Fort-Rajsamand-Rajasthan-Vacations','','Rajsamand - Rajasthan','','1469868763Kumbhalgarh-Fort-img.jpg'),(64,'Rajasthan Forts','Chittorgarh Fort','Chittorgarh-Fort-Chittorgarh-Rajasthan-Vacations','','Chittorgarh - Rajasthan','','1469868931Chittorgarh_Fort_in_India-High-Resolution-Wallpapers-1920x1080.jpg'),(65,'Rajasthan Forts','Sajjangarh Fort','Sajjangarh-Fort-Udaipur-Rajasthan-Vacations','','Udaipur - Rajasthan','','1469869654sajjangarh-fort.jpg'),(66,'Rajasthan Forts','Sonar Fort','Sonar-Fort-Jaisalmer-Rajasthan-Vacations','','Jaisalmer - Rajasthan','','1469870194Jaisalmer-Fort-123rf.jpg'),(67,'Rajasthan Forts','Ahhichatragarh Fort','Ahhichatragarh-Fort-Nagaur-Rajasthan-Vacations','','Nagaur - Rajasthan','','1469870422Nagaur_03.jpg'),(68,'Rajasthan Forts','Bhainsrorgarh Fort','Bhainsrorgarh-Fort-Kota-Rajasthan-Vacations','','Bhainsrorgarh - Kota - Rajasthan','','1469870747bhainsrorgarh-fort-hotel.jpg'),(69,'Rajasthan Forts','Kota Garh Fort','Kota-Garh-Fort-Kota-Rajasthan-Vacations','','Kota - Rajasthan','','1469871888kota_garh_fort.jpg'),(70,'Rajasthan Forts','Taragarh Fort','Taragarh-Fort-Bundi-Rajasthan-Vacations','','Bundi - Rajasthan','','1469872526NawalSagar.JPG'),(71,'Rajasthan Forts','Indergarh Fort','Indergarh-Fort-Bundi-Rajasthan-Vacations','','Bundi - Rajasthan','','1469873253INDERGARH.jpg'),(72,'Rajasthan Forts','Neemrana Fort','Neemrana-Fort-Alwar-Rajasthan-Vacations','','Alwar - Rajasthan','','1469873940Neemrana-Fort.jpg'),(73,'Rajasthan Forts','Bhangarh Fort','Bhangarh-Fort-Alwar-Rajasthan-Vacations','','Alwar - Rajasthan','','1469874320Bhangarh-Fort-Rajasthan.JPG'),(74,'Rajasthan Forts','Bala Fort','Bala-Fort-Alwar-Rajasthan-Vacations','','Alwar - Rajasthan','','1469874812bala-kila-alwar.jpg1'),(75,'Rajasthan Forts','Ajabgarh Fort','Ajabgarh-Fort-Alwar-Rajasthan-Vacations','','Alwar - Rajasthan','','1469875079ajabgarh_fort.JPG'),(76,'Rajasthan Forts','Dadhikar Fort','Dadhikar-Fort-Alwar-Rajasthan-Vacations','','Alwar - Rajasthan','','1469875404dadhikar-fort-alwar.jpg4'),(77,'Rajasthan Forts','Tijara Fort','Tijara-Fort-Alwar-Rajasthan-Vacations','','Alwar - Rajasthan','','1469875968Tijara_Fort_October_2013_Arjun.  Uberoi Nikon P520 (1)'),(78,'Rajasthan Forts','Junagarh Fort','Junagarh-Fort-Bikaner-Rajasthan-Vacations','','Bikaner - Rajasthan','','1469882637shareiq_312_1386866121.069621'),(79,'Rajasthan Forts','Ramathra Fort','Ramathra-Fort-Karauli-Rajasthan-Vacatioins','','Karauli - Rajasthan','','1469883640Ramathra_Fort_Heritage_Hotel-01.jpg'),(80,'Rajasthan Forts','Sardargarh Fort','Sardargarh-Fort-Udaipur-Rajasthan-Vacations','','Udaipur - Rajasthan','','1469883827sardargarh-fort2.jpg'),(81,'Rajasthan Forts','Timangarh Fort','Timangarh-Fort-Karauli-Rajasthan-Vacations','','Karauli - Rajasthan','','1469884130timangarh_fort.jpg'),(82,'Rajasthan Forts','Dundlod Fort','Dundlod-Fort-Jhunjhunu-Rajasthan-Vacations','','Jhunjhunu - Rajasthan','','1469885492dundlod-fort-dundlod-2418.jpg'),(84,'Rajasthan Forts','Laxmangarh Fort','Laxmangarh-Fort-Sikar-Rajasthan-Vacations','','Sikar - Rajasthan','','1469936082laxmangarh_fort.jpg'),(85,'Rajasthan Forts','Mandawa Fort','Mandawa-Fort-Jhunjhunu-Rajasthan-Vacations','','Jhunjhunu - Rajasthan','','1469936301mandawa-fort.jpg'),(86,'Rajasthan Forts','Ramgarh Fort','Ramgarh-Fort-Churu-Rajasthan-Vacations','','Churu - Rajasthan','','1469937156Ramgarh-Fort-Churu.jpg'),(87,'Rajasthan Forts','Ratangarh Fort','Ratangarh-Fort-Churu-Rajasthan-Vacations','','Churu - Rajasthan','','1469937336ratangarh_fort.jpg'),(88,'Rajasthan Forts','Lohagarh Fort','Lohagarh-Fort-Bharatpur-Rajasthan-Vacations','','Bharatpur - Rajasthan','','1469937833lohagarh_fort.jpg'),(89,'Rajasthan Forts','Chanoud Garh Fort','Chanoud-Garh-Fort-Pali-Rajasthan-Vacations','','Pali - Rajasthan','','1469938670chanaudgarh_fort.jpg'),(90,'Rajasthan Forts','Begu Fort','Begu-Fort-Chittorgarh-Rajasthan-Vacations','','Chittorgarh - Rajasthan','','1469939710begu_fort.jpg'),(91,'Rajasthan Forts','Amber Fort','Amber-Fort-Jaipur-Rajasthan-Vacations','Amber Fort ','Jaipur-Rajasthan','','146994968810-amer-fort.jpg'),(92,'Rajasthan Forts','Amber Fort','Amber-Fort-Jaipur-Rajasthan-Vacations','Amber Fort ','Jaipur-Rajasthan','','146994968922.jpg'),(93,'Rajasthan Forts','Amber Fort','Amber-Fort-Jaipur-Rajasthan-Vacations','Amber Fort ','Jaipur-Rajasthan','','1469949689Amber-fort.jpg'),(94,'Rajasthan Forts','Amber Fort','Amber-Fort-Jaipur-Rajasthan-Vacations','Amber Fort ','Jaipur-Rajasthan','','1469949689amber-fort1.jpg'),(96,'Rajasthan Forts','Jaigarh Fort','Jaigarh Fort-Jaipur-Rajasthan-Vacations','','Jaipur-Rajasthan','','146995123326-jpg.jpg'),(97,'Rajasthan Forts','Swarngiri Fort','Swarngiri-Fort-Jalore-Fort-Rajasthan-Vacations','','Jalore - Rajasthan','','1469952873jalorecity.com-26'),(98,'Rajasthan Forts','Kot Kastha Fort ','Kot-Kastha-Fort-Jalore-Rajasthan-Vacations','','Jalore - Rajasthan','','1469953776fort-of-kot-kasta.jpg'),(99,'Rajasthan Forts','Badnor Fort','Badnor-Fort-Bhilwara-Rajasthan-Vacations','','Bhilwara - Rajasthan','','1469954331st_20160221_mfraj_2075196.jpg'),(100,'Rajasthan Forts','Hill Fort Kesroli','Hill-Fort-Kesroli-Alwar-Rajasthan-Vacations','','Alwar - Rajasthan','','1469956814HillFort_Kesroli.jpg'),(102,'Rajasthan Forts','Khandar Fort','Khandar-Fort-Ranthambore-Sawai-Madhopur-Rajasthan-Vacations','','Ranthambore - Sawai Madhopur - Rajasthan ','','1469960484khandar_fort.jpg'),(103,'Rajasthan Forts','Shiwar Fort','Shiwar-Fort-Tonk-Rajasthan-Vacations','','Tonk - Rajasthan','','1469960834shiwar_fort.jpg'),(105,'Rajasthan Forts','Amargarh Fort','Amargarh-Fort-Karauli-Rajasthan-Vacations','','Karauli - Rajasthan','','1469962630_MG_0895.jpg'),(106,'Rajasthan Forts','Mandrayal Fort','Mandrayal-Fort-Karauli-Rajasthan-Vacations','','Karauli - Rajasthan','','1469963711Mandrayal_fort_(3).JPG'),(107,'Rajasthan Forts','Kishangarh Fort','Kishangarh-Fort-Ajmer-Rajasthan-Vacations','','Ajmer - Rajasthan','','1469965622kishangarh-fort-ajmer-1.jpg'),(108,'Rajasthan Forts','Roopangarh Fort','Roopangarh-Fort-Ajmer-Rajasthan-Vacations','','Ajmer - Rajasthan','','1469965978Roopangarh_Fort,_Kishangarh,_Rajasthan4545.jpg'),(109,'Rajasthan Forts','Taragarh Fort','Taragarh-Fort-Ajmer-Rajasthan-Vacations','','Ajmer - Rajasthan','','1469967612taragarh.jpg'),(110,'Rajasthan Forts','Shergarh Fort','Shergarh-Fort-Baran-Rajasthan-Vacations','','Baran - Rajasthan','','1469969653shergarh_final.jpg'),(111,'Rajasthan Forts','Shahabad Fort','Shahabad-Fort-Baran-Rajasthan-Vacations','','Baran - Rajasthan','','1469969835Rohtas_Fort_Shahi_Mosque_Prayer_Chamber.jpg'),(112,'Rajasthan Forts','Nahargarh Fort','Nahargarh-Fort-Baran-Rajasthan-Vacations','','Baran - Rajasthan','','1469970869nahargarh.jpg'),(113,'Rajasthan Forts','Mandalgarh Fort','Mandalgarh-Fort-Bhilwara-Rajasthan-Vacations','','Bhilwara - Rajasthan','','1469972264Ruined_fort-Mandalgarh.jpg'),(114,'Rajasthan Forts','Shergarh Fort','Shergarh-Fort-Dholpur-Rajasthan-Vacations','','Dholpur - Rajasthan','','1469972909shergarh_fort.jpg'),(115,'Rajasthan Forts','Deogarh Fort','Deogarh-Fort-Pratapgarh-Rajasthan-Vacations','','Pratapgarh - Rajasthan','','1469973335slide-1a.jpg'),(116,'Rajasthan Forts','Rajmahal Fort','Rajmahal-Fort-Tonk-Rajasthan-Vacations','','Tonk - Rajasthan','','1469975323rajmahal_fort.jpg4'),(117,'Rajasthan Forts','Moti Doongri Fort','Moti-Doongri-Fort-Jaipur-Rajasthan-Vacations','','Jaipur-Rajasthan','','1469975967Lord_Shiva_Temple_Near_Birla_Mandir_Jaipur2.jpg'),(118,'Rajasthan Forts','Tonk Fort','Tonk-Fort-Tonk-Rajasthan-Vacations','','Tonk - Rajasthan','','1469976209tonk_Fort.jpg'),(119,'Rajasthan Forts','Achalgarh Fort','Achalgarh-Fort-Mount-Abu-Sirohi-Rajasthan-Vacations','','Sirohi - Rajasthan','','1469977324achalgarh_fort.jpg1'),(120,'Rajasthan Forts','Bhatner Fort','Bhatner-Fort-Hanumangarh-Rajasthan-Vacations','','Hanumangarh - Rajasthan','','1469978002bhatner_fort1.jpg'),(121,'Rajasthan Forts','Siwana Fort','Siwana-Fort-Barmer-Rajasthan-Vacations','','Barmer - Rajasthan','','1469979016Entry_of_Fort_from_the_top_of_Fort_-_Gadh_Siwana.jpg'),(122,'Rajasthan Wildlife Sanctuaries','Ranthambore National Park','Ranthambore-National-Park-Ranthambore-Sawai-Madhopur','','Ranthambore - Sawai Madhopur - Rajasthan ','','1470022347tiger-home-page-1.jpg'),(123,'Rajasthan Wildlife Sanctuaries','Sariska National Park','Sarishka-National-Park-Alwar-Rajasthan-Vacations','','Alwar - Rajasthan','','14700230833651.jpg'),(124,'Rajasthan Wildlife Sanctuaries','Keoladeo Ghana Bird Sanctuary','Keoladeo-Ghana-Bird-Sanctuary-Bharatpur-Rajasthan-Vacations','','Bharatpur - Rajasthan','','1470283200Bharatpur-Bird-Sanctuary.jpg'),(125,'Rajasthan Wildlife Sanctuaries','Desert National Sanctuary','Desert-National-Sanctuary-Jaisalmer-Rajasthan-Vacations','','Jaisalmer - Rajasthan','','1470283419ROYALRIDEFORU-DESERT-NATIONAL-PARK.png'),(126,'Rajasthan Wildlife Sanctuaries','Kumbhalgarh Wildlife Sanctuary','Kumbhalgarh-Wildlife-Sanctuary-Kumbhalgarh-Rajasthan-Vacations','','Chittorgarh - Rajasthan','','1470283901kumbhalgarh-wildlife-sanctuary.jpg'),(127,'Rajasthan Wildlife Sanctuaries','Darrah Sanctuary','Darrah-Sanctuary-Kota-Rajasthan-Rajasthan-Vacations','','Kota - Rajasthan','','1470284510bera-leopard-safari-rajasthan-India.jpg'),(128,'Rajasthan Wildlife Sanctuaries','Mount Abu Sanctuary','Mount-Abu-Sanctuary-Mount-Abu-Sirohi-Rajasthan-Vacations','','Sirohi - Rajasthan','','1470284798-63371_10039.jpg'),(129,'Rajasthan Wildlife Sanctuaries','Sita Mata Sanctuary','Sita-Mata-Sanctuary-Pratapgarh-Rajasthan-Vacations','','Pratapgarh - Rajasthan','','1470285409Jakham_River_in_Sitamata_sanctuary.JPG'),(130,'Rajasthan Wildlife Sanctuaries','Keladevi Wildlife Sanctuary','Keladevi-Wildlife-Sanctuary-Karauli-Rajasthan-Vacations','','Karauli - Rajasthan','','1470285672Crocodile_senture_in_chamble_devghat1.jpg'),(131,'Rajasthan Wildlife Sanctuaries','National Chambal Wildlife Sanctuary','National-Chambal-Wildlife-Sanctuary-Kota-Rajasthan-Vacations','','Kota - Rajasthan','','1470285951Chambal-3.jpg'),(132,'Rajasthan Wildlife Sanctuaries','Sajjangarh Wildlife Sanctuary','Sajjangarh-Wildlife-Sanctuary-Udaipur-Rajasthan-Vacations','','Udaipur - Rajasthan','','1470286273Aravalli-Hills.jpg'),(133,'Rajasthan Wildlife Sanctuaries','Tal Chapper Sanctuary','Tal-Chapper-Sanctuary-Churu-Rajasthan-Vacations','','Churu - Rajasthan','','1470286507Black-Buck.jpg'),(134,'Rajasthan Wildlife Sanctuaries','Van Vihar Wildlife Sanctuary','Van-Vihar-Wildlife-Sanctuary-Dholpur-Rajasthan-Vacations','','Dholpur - Rajasthan','','1470287493-13121_10989.jpg'),(135,'Rajasthan Wildlife Sanctuaries','Jaisamand Wildlife Sanctuary','Jaisamand-Wildlife-Sanctuary-Rajasthan-Vacations','','Udaipur - Rajasthan','','1470287823jaisamand-wildlife-sanctuary-5.jpg'),(136,'Rajasthan Wildlife Sanctuaries','Bassi Wildlife Sanctuary','Bassi-Wildlife-Sanctuary-Chittorgarh-Rajasthan-Vacations','','Chittorgarh - Rajasthan','','1470288321shareiq_333_1454130922.499322'),(137,'Rajasthan Wildlife Sanctuaries','Gajner Wildlife Sanctuary','Gajner-Wildlife-Sanctuary-Bikaner-Rajasthan-Vacations','','Bikaner - Rajasthan','','1470288522Gajner_Wildlife_Sanctuary1a.jpg'),(138,'Rajasthan Wildlife Sanctuaries','Todgarh Raoli Wildlife Sanctuary','Todgarh-Raoli-Wildlife-Sanctuary-Ajmer-Rajasthan-Vacations','','Ajmer - Rajasthan','','1470289021An_inside_view_of_Todgargh_Rawali_Sanctuary.'),(140,'Rajasthan Wildlife Sanctuaries','Dhawa Doli Wildlife Sanctuary','Dhawa-Doli-Wildlife-Sanctuary-Jodhpur-Rajasthan-Vacations','','Jodhpur - Rajasthan','','1470289532Dhawa-Doli-Wildlife-Sanctuary-1.jpg'),(141,'Rajasthan Wildlife Sanctuaries','Machiya Safari Park','MachiyaSafari-Park-Jodhpur-Rajasthan-Vacations','','Jodhpur - Rajasthan','','1470290179Machiya-Safari-Park-3.jpg'),(142,'Rajasthan Wildlife Sanctuaries','Jamwa Ramgarh Wildlife Sanctuary','Jamwa-Ramgarh-Wildlife-Sanctuary-Rajasthan-Vacations','','Jaipur-Rajasthan','','1470290934jamva-ramgarh-wildlife-sanctuary-2.jpg'),(143,'Rajasthan Wildlife Sanctuaries','Ramgarh Vishdhari Wildlife Sanctuary','Ramgarh-Vishdhari-Wildlife-Sanctuary-Bundi','','Bundi - Rajasthan','','14702923201466659527.3'),(144,'Rajasthan Wildlife Sanctuaries','Phulwari Wildlife Sanctuary','Phulwari-Wildlife-Sanctuary-Pratapgarh-Rajasthan-Vacations','','Pratapgarh - Rajasthan','','1470292906phulwari-wildlife-sanctuary-6.jpg'),(145,'Rajasthan Wildlife Sanctuaries','Shergarh Wildlife Sanctuary','Shergarh-Wildlife-Sanctuary-Baran-Rajasthan-Vacations','','Baran - Rajasthan','','1470293029Shergarh-Wildlife-Sanctuary-4.jpg'),(146,'Rajasthan Wildlife Sanctuaries','Ranakpur Wildlife Sanctuary','Ranakpur-Wildlife-Sanctuary-Pali-Rajasthan-Vacations','','Pali - Rajasthan','','1470370424ranakpur_wildlife.jpg'),(147,'Rajasthan Wildlife Sanctuaries','Baretha Wildlife Sanctuary','Baretha-Wildlife-Sanctuary-Rajasthan-Vacations','','Bharatpur - Rajasthan','','1470370735baretha-wildlife-sanctuary-4.jpg'),(148,'Rajasthan Wildlife Sanctuaries','Bhainsrorgarh Wildlife Sanctuary','Bhainsrorgarh-Wildlife-Sanctuary-Kota-Rajasthan-Vacations','','Kota - Rajasthan','','1470371115chambal-river-birds-wildlife-rajasthan.jpg'),(149,'Rajasthan Wildlife Sanctuaries','Jawahar Sagar Wildlife Sanctuary','Jawahar-Sagar-Wildlife-Sanctuary-Rajasthan-Vacations','','Kota - Rajasthan','','1470372223tumblr_ljvjqy9Zta1qatyxoo1_r1_1280.jpg'),(150,'Rajasthan Forts','Khaba Fort','Khaba-Fort-Jaisalmer-Rajasthan-Vacations','','Jaisalmer - Rajasthan','','1470374155kabha_fort_entrance_front.jpg'),(151,'Rajasthan Forts','Bijolia Fort','Bijolia-Fort-Bhilwara-Rajasthan-Vacations','','Bhilwara - Rajasthan','','1470383051bijolia.JPG'),(152,'Rajasthan Forts','Kakor Fort','Kakor-Fort-Tonk-Rajasthan-Vacations','','Tonk - Rajasthan','','1470384294Kakor_Fort_near_Ranthambore.jpg'),(153,'Rajasthan Forts','Pansal Fort','Pansal-Fort-Bhilwara-Rajasthan-Vacations','','Bhilwara - Rajasthan','','1470386072fort_pansal.jpg'),(154,'Rajasthan Forts','Rajgarh Fort','Rajgarh-Fort-Alwar-Rajasthan-Vacations','','Alwar - Rajasthan','','1470386322Rajgarh-fort.jpg'),(155,'Rajasthan Forts','Kankwari Fort','Kankwari-Fort-Alwar-Rajasthan-Vacations','','','','1470386757kankwari_fort.jpg'),(156,'Rajasthan Forts','Mihir Garh Fort','Mihir-Garh-Fort-Jodhpur-Rajasthan-Vacations','','Jodhpur - Rajasthan','','14703896512.jpg'),(157,'Rajasthan Forts','Deeg Fort','Deeg-Fort-Bharatpur-Rajasthan-Vacations','','Bharatpur - Rajasthan','','1470390223deeg-rajasthan-ride201522.jpg'),(158,'Rajasthan Forts','Bagru Fort','Bagru-Fort-Jaipur-Rajasthan-Vacations','','Jaipur-Rajasthan','','1470391113bagru_ananta_nitai_in_turban_smaller.jpg'),(159,'Rajasthan Forts','Anupgarh Fort','Anupgarh-Fort-Sri-Ganganagar-Rajasthan-Vacations','','Sri Ganganagar - Rajasthan','','1470391773Anupgarh_fort.jpg'),(160,'Rajasthan Forts','Jahazpur Fort','Jahazpur-Fort-Bhilwara-Rajasthan-Vacations','','Bhilwara - Rajasthan','','1470392138jahajpur_fort.jpg'),(161,'Rajasthan Forts','Badalgarh Fort','Badalgarh-Fort-Jhunjhunu-Rajasthan-Vacations','','Jhunjhunu - Rajasthan','','1470392414badalgarh_fort.jpg'),(162,'Rajasthan Forts','Kuchaman Fort','Kuchaman-Fort-Nagaur-Rajasthan-Vacations','','Nagaur - Rajasthan','','1470394394kuchaman_fort_1.jpg'),(163,'Rajasthan Forts','Dhikola Fort','Dhikola-Fort-Bhilwara-Rajasthan-Vacations','','Bhilwara - Rajasthan','','1470395387shahpura-bagh-ac5.jpg'),(164,'Rajasthan Forts','Khimsar Fort','Khimsar-Fort-Nagaur-Rajasthan-Vacations','','Nagaur - Rajasthan','','1470396153Hotel-Welcomheritage-Khimsar-Fort.jpg'),(165,'Rajasthan Forts','Sojat Fort','Sojat-Fort-Pali-Rajasthan-Vacations','','Pali - Rajasthan','','1470396507sojat-fort.jpg'),(166,'Rajasthan Forts','Madhogarh Fort','Madhogarh-Fort-Dausa-Rajasthan-Vacations','','Dausa - Rajasthan','','1470399541madhogarh.jpg'),(167,'Rajasthan Forts','Luni Fort','Luni-Fort-Jodhpur-Rajasthan-Vacations','','Jodhpur - Rajasthan','','1470475743slide1.jpg');
/*!40000 ALTER TABLE `romantic` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rural`
--

DROP TABLE IF EXISTS `rural`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rural` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rural`
--

LOCK TABLES `rural` WRITE;
/*!40000 ALTER TABLE `rural` DISABLE KEYS */;
/*!40000 ALTER TABLE `rural` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `duration` longtext NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` (`id`, `naam`, `metatitle`, `title`, `duration`, `description`, `image`) VALUES (27,'Jaipur Tour','jaipur-tour','Hawa Mahal','<p>\r\n	Lorem Ipsum is simply dummy text. Lorem Ipsum is simply dummy text of the printing.</p>\r\n','<p>\r\n	Lorem Ipsum is simply dummy text. Lorem Ipsum is simply dummy text of the printing.</p>\r\n','cruise3.jpg'),(28,'Romantic Paris','romantic-paris','France','','<p>\r\n	Lorem Ipsum is simply dummy text. Lorem Ipsum is simply dummy text of the printing.</p>\r\n','145971090752ac099496033wildlife.jpg'),(29,'Romantic Paris','romantic-paris','France','','<p>\r\n	Lorem Ipsum is simply dummy text. Lorem Ipsum is simply dummy text of the printing.</p>\r\n','1459710907526a0ca6b83c2hawa-mahal.jpg'),(30,'Blue Beach','blue-beach','Dubai','','<p>\r\n	Lorem Ipsum is simply dummy text. Lorem Ipsum is simply dummy text of the printing.</p>\r\n','14597111585385b9fdf1572A_copy.png'),(31,'Blue Beach','blue-beach','Dubai','','<p>\r\n	Lorem Ipsum is simply dummy text. Lorem Ipsum is simply dummy text of the printing.</p>\r\n','1459711158hawa-mahal.jpg'),(32,'Jaisalmer Tour','jaisalmer-tour','Desert','<p>\r\n	sgh jvkjhjjkgjkljhl</p>\r\n','<p>\r\n	sgh jvkjhjjkgjkljhl</p>\r\n','1459958098Jaisalmer-DesertFestival-CamelRace.jpg');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spiritual`
--

DROP TABLE IF EXISTS `spiritual`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `spiritual` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spiritual`
--

LOCK TABLES `spiritual` WRITE;
/*!40000 ALTER TABLE `spiritual` DISABLE KEYS */;
/*!40000 ALTER TABLE `spiritual` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subservices`
--

DROP TABLE IF EXISTS `subservices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `subservices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title1` varchar(500) NOT NULL,
  `name` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `description` longtext NOT NULL,
  `sub_menu_id` varchar(500) NOT NULL,
  `sub_id` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subservices`
--

LOCK TABLES `subservices` WRITE;
/*!40000 ALTER TABLE `subservices` DISABLE KEYS */;
INSERT INTO `subservices` (`id`, `title1`, `name`, `photo`, `description`, `sub_menu_id`, `sub_id`) VALUES (5,'gold-scale','JEWELLERY GOLD SCALE (UEG-01)','C82A6875.jpg','<ul style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-stretch: inherit; font-size: 14px; line-height: 24px; font-family: Raleway; vertical-align: baseline; list-style: none; color: rgb(68, 68, 68);\">\r\n	<li class=\"active\" style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Tare/zero facility</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Bright LED display with intensity control</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Overload Protection</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Single &amp; dual accuracy auto calibration facility</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Net gross weight facility</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Battery low alarm &amp; indication</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">International quality load cell</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Longer battery back-up upto 50 hrs</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Rs-232 port/printer port connection option</span></li>\r\n</ul>\r\n','21',''),(6,'gold-scale','JEWELLERY GOLD SCALE (UEG-02)','C82A6774.jpg','<ul style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-stretch: inherit; font-size: 14px; line-height: 24px; font-family: Raleway; vertical-align: baseline; list-style: none; color: rgb(68, 68, 68);\">\r\n	<li class=\"active\" style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Tare/zero facility</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Bright LED display with intensity control</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Overload Protection</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Single &amp; dual accuracy auto calibration facility</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Net gross weight facility</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Battery low alarm &amp; indication</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">International quality load cell</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Longer battery back-up upto 50 hrs</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Rs-232 port/printer port connection option</span></li>\r\n</ul>\r\n','21',''),(7,'gold-scale','JEWELLERY GOLD SCALE (UEG-03)','C82A6771.jpg','<ul style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-stretch: inherit; font-size: 14px; line-height: 24px; font-family: Raleway; vertical-align: baseline; list-style: none; color: rgb(68, 68, 68);\">\r\n	<li class=\"active\" style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Tare/zero facility</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Bright LED display with intensity control</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Overload Protection</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Single &amp; dual accuracy auto calibration facility</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Net gross weight facility</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Battery low alarm &amp; indication</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">International quality load cell</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Longer battery back-up upto 50 hrs</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Rs-232 port/printer port connection option</span></li>\r\n</ul>\r\n','21',''),(8,'silver-scale','JEWELLERY SILVER SCALE (UES-01)','finalUES-01.jpg','<div>\r\n	&nbsp;</div>\r\n<div>\r\n	<ul style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-stretch: inherit; font-size: 14px; line-height: 24px; font-family: Raleway; vertical-align: baseline; list-style: none; color: rgb(68, 68, 68);\">\r\n		<li class=\"active\" style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n			<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Tare/zero facility</span></li>\r\n		<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n			<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Bright LED display with intensity control</span></li>\r\n		<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n			<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Overload Protection</span></li>\r\n		<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n			<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Single &amp; dual accuracy auto calibration facility</span></li>\r\n		<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n			<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Net gross weight facility</span></li>\r\n		<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n			<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Battery low alarm &amp; indication</span></li>\r\n		<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n			<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">International quality load cell</span></li>\r\n		<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n			<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Longer battery back-up upto 50 hrs</span></li>\r\n		<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n			<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Rs-232 port/printer port connection option</span></li>\r\n	</ul>\r\n</div>\r\n','22',''),(9,'silver-scale','JEWELLERY SILVER SCALE (UES-02)','finalUES-02.jpg','<ul style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-stretch: inherit; font-size: 14px; line-height: 24px; font-family: Raleway; vertical-align: baseline; list-style: none; color: rgb(68, 68, 68);\">\r\n	<li class=\"active\" style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Tare/zero facility</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Bright LED display with intensity control</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Overload Protection</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Single &amp; dual accuracy auto calibration facility</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Net gross weight facility</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Battery low alarm &amp; indication</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">International quality load cell</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Longer battery back-up upto 50 hrs</span></li>\r\n	<li style=\"outline: none; padding: 0px 0px 0px 26px; margin: 0px 0px 13px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline; list-style-type: none; position: relative;\">\r\n		<span style=\"outline: none; padding: 0px; margin: 0px; box-sizing: border-box; border: 0px; font-style: inherit; font-variant: inherit; font-weight: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-family: inherit; vertical-align: baseline;\">Rs-232 port/printer port connection option</span></li>\r\n</ul>\r\n','22','');
/*!40000 ALTER TABLE `subservices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_class`
--

DROP TABLE IF EXISTS `tbl_class`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_class` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `photo2` varchar(500) NOT NULL,
  `photo3` varchar(500) NOT NULL,
  `photo4` varchar(500) NOT NULL,
  `features` longtext NOT NULL,
  `specification` longtext NOT NULL,
  `description` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_class`
--

LOCK TABLES `tbl_class` WRITE;
/*!40000 ALTER TABLE `tbl_class` DISABLE KEYS */;
INSERT INTO `tbl_class` (`id`, `name`, `title`, `photo`, `photo2`, `photo3`, `photo4`, `features`, `specification`, `description`) VALUES (4,'FRANCE','france','tour1.jpg','','','','','',''),(5,'DUBAI','dubai','tour2.jpg','','','','','',''),(6,'BANGKOK','bangkok','tour3.jpg','','','','','',''),(7,'AFRICA','africa','tour4.jpg','','','','','',''),(8,'BELGIUM','belgium','tour5.jpg','','','','','',''),(9,'AUSTRIA','austria','tour6.jpg','','','','','','');
/*!40000 ALTER TABLE `tbl_class` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_course`
--

DROP TABLE IF EXISTS `tbl_course`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_course` (
  `id` int(11) NOT NULL,
  `cname` varchar(500) NOT NULL,
  `level` varchar(500) NOT NULL,
  `length` varchar(500) NOT NULL,
  `start` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_course`
--

LOCK TABLES `tbl_course` WRITE;
/*!40000 ALTER TABLE `tbl_course` DISABLE KEYS */;
INSERT INTO `tbl_course` (`id`, `cname`, `level`, `length`, `start`) VALUES (3,'Maria Jackson','Teacher','The doctors and nurses and aides were excellent. The food was excellent. I am feeling fine, back to my old self again and it feels great. Thank God for clinics such as yours.',''),(4,'Amit Sharma','Software Engineer','Great co workers, really good environment and excellent patient care. They are continuously innovating themselves which is why they remain a premier dental clinic.',''),(6,'Vijay Chandwani','Doctor','It was a pleasure getting to know Dr Arun and having my otherwise painful treatment done, which actually became less troublesome with his constant monitoring and not to forget his strong team of skilled doctors. I was introduced to Dr Arun by my wife who had some dental treatment done by him.','');
/*!40000 ALTER TABLE `tbl_course` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_department`
--

DROP TABLE IF EXISTS `tbl_department`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_department` (
  `id` int(11) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `class` varchar(500) NOT NULL,
  `period` varchar(500) NOT NULL,
  `schedule` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_department`
--

LOCK TABLES `tbl_department` WRITE;
/*!40000 ALTER TABLE `tbl_department` DISABLE KEYS */;
INSERT INTO `tbl_department` (`id`, `subject`, `class`, `period`, `schedule`) VALUES (1,'Physcis','','',''),(4,'Chemistry','','','');
/*!40000 ALTER TABLE `tbl_department` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_event`
--

DROP TABLE IF EXISTS `tbl_event`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_event` (
  `id` int(11) NOT NULL,
  `name` varchar(500) NOT NULL,
  `date` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `description` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_event`
--

LOCK TABLES `tbl_event` WRITE;
/*!40000 ALTER TABLE `tbl_event` DISABLE KEYS */;
INSERT INTO `tbl_event` (`id`, `name`, `date`, `photo`, `description`) VALUES (2,'Dental Tourism','Dental Tourism','post_image_3.jpg','<div style=\"text-align: justify;\">\r\n	<p style=\"color: red;\">\r\n		<span style=\"font-family:georgia,serif;\"><small><samp><span style=\"font-size:14px;\"><strong>Dental tourism is a niche sector which attracts a lot of medical tourists to India and contributes about 10 percent to the total medical tourism in India. The cost for dental treatments in developed nations has been increasing rapidly. The Dental Insurance coverage is low and the treatment costs are exorbitant. India is a very attractive alternative as the quality of the treatments offered here is of International standards but the cost is very less compared to that in the developed nations.</strong></span></samp></small></span></p>\r\n	<p style=\"color: red;\">\r\n		<span style=\"font-family:georgia,serif;\"><small><samp><span style=\"font-size:14px;\"><strong>Dr. Ramani&rsquo;s Dental Practice in Jaipur is the perfect destination for all types of dental treatment. Here&rsquo;s why you should plan your treatment with us.</strong></span></samp></small></span></p>\r\n	<ul>\r\n		<li style=\"text-align: left;\">\r\n			<p style=\"color: red;\">\r\n				<span style=\"font-family:georgia,serif;\"><small><samp><span style=\"font-size:14px;\"><strong>The quality of treatment is as per the International Standards where we ensure strict sterilization and asepsis but the cost is much lesser compared to that in your own country.</strong></span></samp></small></span></p>\r\n		</li>\r\n		<li style=\"text-align: left;\">\r\n			<p style=\"color: red;\">\r\n				<span style=\"font-family:georgia,serif;\"><small><samp><span style=\"font-size:14px;\"><strong>The treatment is done only by specialist doctors who hold a Master&rsquo;s degree in their branch of specialization.</strong></span></samp></small></span></p>\r\n		</li>\r\n		<li style=\"text-align: left;\">\r\n			<p style=\"color: red;\">\r\n				<span style=\"font-family:georgia,serif;\"><small><samp><span style=\"font-size:14px;\"><strong>We offer the most recent modality of treatment.</strong></span></samp></small></span></p>\r\n		</li>\r\n		<li style=\"text-align: left;\">\r\n			<p style=\"color: red;\">\r\n				<span style=\"font-family:georgia,serif;\"><small><samp><span style=\"font-size:14px;\"><strong>Jaipur is a historical city with many famous tourist places to visit and also offers many business opportunities. Also, the National Capital Delhi and the city of Agra are nearby. Club your next business trip or vacation with your dental treatment and experience the Indian Hospitality.</strong></span></samp></small></span></p>\r\n		</li>\r\n		<li style=\"text-align: left;\">\r\n			<p style=\"color: red;\">\r\n				<span style=\"font-family:georgia,serif;\"><small><samp><span style=\"font-size:14px;\"><strong>We will plan your entire trip including your stay and visit to the tourist places.</strong></span></samp></small></span></p>\r\n		</li>\r\n	</ul>\r\n	<p style=\"color: red;\">\r\n		<span style=\"font-family:georgia,serif;\"><small><samp><span style=\"font-size:14px;\"><strong>Contact the Doctor at info@dentalpracticejaipur.com for all your queries.</strong></span></samp></small></span></p>\r\n</div>\r\n');
/*!40000 ALTER TABLE `tbl_event` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_schedule`
--

DROP TABLE IF EXISTS `tbl_schedule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_schedule` (
  `id` int(11) NOT NULL,
  `schedule` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_schedule`
--

LOCK TABLES `tbl_schedule` WRITE;
/*!40000 ALTER TABLE `tbl_schedule` DISABLE KEYS */;
INSERT INTO `tbl_schedule` (`id`, `schedule`) VALUES (1,'Yesterday'),(2,'Today'),(3,'Tomorrow');
/*!40000 ALTER TABLE `tbl_schedule` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_section`
--

DROP TABLE IF EXISTS `tbl_section`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_section` (
  `id` int(11) NOT NULL,
  `section` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_section`
--

LOCK TABLES `tbl_section` WRITE;
/*!40000 ALTER TABLE `tbl_section` DISABLE KEYS */;
INSERT INTO `tbl_section` (`id`, `section`) VALUES (1,'Section A'),(2,'Section B');
/*!40000 ALTER TABLE `tbl_section` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_teacherschedule`
--

DROP TABLE IF EXISTS `tbl_teacherschedule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_teacherschedule` (
  `id` int(11) NOT NULL,
  `user_id` varchar(500) NOT NULL,
  `email` varchar(500) NOT NULL,
  `schedule` varchar(500) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `class` varchar(500) NOT NULL,
  `section` varchar(500) NOT NULL,
  `period` varchar(500) NOT NULL,
  `topic` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_teacherschedule`
--

LOCK TABLES `tbl_teacherschedule` WRITE;
/*!40000 ALTER TABLE `tbl_teacherschedule` DISABLE KEYS */;
INSERT INTO `tbl_teacherschedule` (`id`, `user_id`, `email`, `schedule`, `subject`, `class`, `section`, `period`, `topic`) VALUES (6,'19','amitsharma6681@gmail.com','','Physcis','1st year','Section A','10am to 11am','mohitttttttt'),(7,'19','amitsharma6681@gmail.com','','Chemistry','2nd year','Section B','11am to 12am','lesson 1'),(8,'21','Terry@gmail.com','','Physcis','Final','Section A','10am to 11am','Chapter no. 12'),(9,'21','Terry@gmail.com','','Chemistry','1st year','Section A','10am to 11am','lesson 10'),(11,'18','aksales@rediffmail.com','','Chemistry','1st year','Section A','10am to 11am','chapter 3'),(12,'20','Sonya@gmail.com','','Physcis','1st year','Section A','10am to 11am','chanpterrrrrrrrrrrrr'),(13,'19','amitsharma6681@gmail.com','','Physcis','1st year','Section B','11am to 12am','amit'),(15,'19','amitsharma6681@gmail.com','','Chemistry','2nd year','Section B','10am to 11am','vcvfdgfdsgsfd'),(16,'18','aksales@rediffmail.com','','Physcis','1st year','Section A','10am to 11am','sadsadf'),(17,'23','chanchu@gmail.com','','Physcis','1st year','Section A','10am to 11am','asgasd');
/*!40000 ALTER TABLE `tbl_teacherschedule` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_user`
--

DROP TABLE IF EXISTS `tbl_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(500) NOT NULL,
  `password` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_user`
--

LOCK TABLES `tbl_user` WRITE;
/*!40000 ALTER TABLE `tbl_user` DISABLE KEYS */;
INSERT INTO `tbl_user` (`user_id`, `username`, `password`) VALUES (1,'admin','admin@');
/*!40000 ALTER TABLE `tbl_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `text_change`
--

DROP TABLE IF EXISTS `text_change`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `text_change` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `topic` varchar(500) NOT NULL,
  `description` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `text_change`
--

LOCK TABLES `text_change` WRITE;
/*!40000 ALTER TABLE `text_change` DISABLE KEYS */;
INSERT INTO `text_change` (`id`, `topic`, `description`) VALUES (5,'address','<div style=\"text-align: justify;\">\r\n	<span>C-13, Vaishali &nbsp;Marg, Vaishali Nagar,<br />\r\n	Jaipur -21, (Raj.) India</span></div>\r\n<div style=\"text-align: justify;\">\r\n	&nbsp;</div>\r\n'),(8,'aboutus','<div style=\"text-align: justify;\">\r\n	<div>\r\n		<div>\r\n			At Rajasthan Vacations we&#39;ve variety of specialised Rajasthan Tour Packages to produce tour schedules for individual or cluster travellers. we offer the travel packages like Golden Triangle Tours, Rajasthan life Tour Packages, Rajasthan Cultural And Heritage Tour Packages, Royal Rajasthan And Religious Tour Packages, Raj. Luxury Tour Packages.</div>\r\n		<div>\r\n			&nbsp;</div>\r\n		<div>\r\n			&nbsp;</div>\r\n		<div>\r\n			We provide the travellers a whole travel resolution with top quality services and acceptable rates. we have a tendency to also are AN veteran Tour Operator in Rajasthan World Health Organization helps to produce some unforgettable travel expertise in Rajasthan for all the guests.</div>\r\n		<div>\r\n			&nbsp;</div>\r\n		<div>\r\n			The main aim of Rajasthan Vacations is to assist the travellers to grant the simplest support and help for traveling and travel in Rajasthan. we have a tendency to ar engaged with knowledgeable team World Health Organization manages Rajasthan Hotels Booking data, lease in Rajasthan, Tour Package Management, Cost, Guide and price tag Booking Services.</div>\r\n		<div>\r\n			&nbsp;</div>\r\n		<div>\r\n			Rajasthan Vacations pronto provides the shoppers AN choice with custom created Tours Packages of Rajasthan wherever within the folks will choose the required destinations and therefore the period. once it involves the custom tour packages, the soul will select the required itineraries. Rajasthan Vacations is widespread for providing the foremost reliable and fast services in travel trade that makes the traveling with America simple. we have a tendency to make sure that you&#39;ll have the simplest travel expertise.</div>\r\n		<div>\r\n			&nbsp;</div>\r\n		<div>\r\n			Cost Effective</div>\r\n		<div>\r\n			&nbsp;</div>\r\n		<div>\r\n			We provide the shoppers with the simplest value that are on the market. we have a tendency to make sure the tour operators the promising quality within the building and different services that &nbsp;are definitely worth the payment.</div>\r\n		<div>\r\n			Our representatives ar on-line for any queries and queries around the clock. we have a tendency to guarantee with a fast and useful response for all the travellers.</div>\r\n		<div>\r\n			With these options we have a tendency to, Rajasthan Vacations with pride gift ourselves for the higher service for the shoppers.</div>\r\n		<div>\r\n			&nbsp;</div>\r\n		<div>\r\n			Speciality Of Rajasthan Vacations&nbsp;</div>\r\n		<div>\r\n			&nbsp;</div>\r\n		<div>\r\n			Flexible Package Programing</div>\r\n		<div>\r\n			Affordable Tour Packages</div>\r\n		<div>\r\n			Hotel Booking Services</div>\r\n		<div>\r\n			Guides With Multi Language knowledge</div>\r\n		<div>\r\n			A.C. Vehicles For Transportation</div>\r\n		<div>\r\n			Expert Consultative Team</div>\r\n		<div>\r\n			Customer Created Rajasthan Tour Packages</div>\r\n		<div>\r\n			&nbsp;</div>\r\n	</div>\r\n</div>\r\n'),(10,'emailid','<p>\r\n	booking@rajasthanvacations.com</p>\r\n'),(11,'phone','<p>\r\n	+91 - 141 - 4108242<br />\r\n	+91 9829036458</p>\r\n');
/*!40000 ALTER TABLE `text_change` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `theme`
--

DROP TABLE IF EXISTS `theme`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `theme` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `theme`
--

LOCK TABLES `theme` WRITE;
/*!40000 ALTER TABLE `theme` DISABLE KEYS */;
/*!40000 ALTER TABLE `theme` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vacation`
--

DROP TABLE IF EXISTS `vacation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vacation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `duration` longtext NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vacation`
--

LOCK TABLES `vacation` WRITE;
/*!40000 ALTER TABLE `vacation` DISABLE KEYS */;
INSERT INTO `vacation` (`id`, `naam`, `metatitle`, `title`, `duration`, `description`, `image`) VALUES (32,'Vacation','vacation','','','<p>\r\n	asfasfxvfvasdfas</p>\r\n','3.Ramathra_Fort_03__large.jpg'),(33,'aaaaaaaaaaa','aaaaaaaaaaaaaaaaaaa','','','<p>\r\n	azzz</p>\r\n','1470498505abouut.php');
/*!40000 ALTER TABLE `vacation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wildlife`
--

DROP TABLE IF EXISTS `wildlife`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wildlife` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wildlife`
--

LOCK TABLES `wildlife` WRITE;
/*!40000 ALTER TABLE `wildlife` DISABLE KEYS */;
/*!40000 ALTER TABLE `wildlife` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wonder`
--

DROP TABLE IF EXISTS `wonder`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wonder` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(500) NOT NULL,
  `metatitle` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `name` varchar(500) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=80 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wonder`
--

LOCK TABLES `wonder` WRITE;
/*!40000 ALTER TABLE `wonder` DISABLE KEYS */;
INSERT INTO `wonder` (`id`, `naam`, `metatitle`, `title`, `name`, `description`, `image`) VALUES (36,'Wonderful Rajasthan','Wonderful-Rajasthan-Colourful-Rajasthan-Delightful-Rajasthan','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Garadia Mahadev Temple, Kota, Rajasthan','','146228616410016.jpg'),(38,'Wonderful Rajasthan','Dausa-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Chand Baori, Abhaneri, Dausa, Rajasthan','','1462286164Chand_Baori.jpg'),(40,'Wonderful Rajasthan','Wonderful-Rajasthan-Colourful-Rajasthan-Delightful-Rajasthan','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Gagron Fort, Jhalawar, Rajasthan','','1462286164gagron.jpg'),(41,'Wonderful Rajasthan','Wonderful-Rajasthan-Colourful-Rajasthan-Delightful-Rajasthan','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Bhangarh Fort, Alwar, Rajasthan','','1462286164Haunted_fort_of_Bhangarh.jpg'),(42,'Kuldhara, Jaisalmer','Jaisalmer-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Kuldhara Village, Jaisalmer, Rajasthan','','1462286164kuldhara.jpg'),(44,'Wonderful Rajasthan','Nagaur-Fort-Ahhichatragarh-Nagaur-Rajasthan','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Nagaur Fort (Ahhichatragarh), Nagaur, Rajasthan','','1462286165nagaur_new.jpg'),(47,'Wonderful Rajasthan','Chittor Fort-Chittorgarh-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Chittor Fort, Chittorgarh, Rajasthan','','1463654157Chittor_fort__1(p)_opt.jpeg'),(48,'Wonderful Rajasthan','Ranthambore-National-Park-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Ranthambore, Sawai Madhopur, Rajasthan','','1463654424in-161.jpg'),(49,'Wonderful Rajasthan','Ranakpur-Jain-Temple-Rajasthan-Vacations',' Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Chaumukha Jain Temple, Ranakpur, Pali, Rajasthan','','photo-601.jpg'),(50,'Wonderful Rajasthan','Dungarpur-Tour-Rajasthan-Vacations',' Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Surpur Temple Ghat, Dungarpur, Rajasthan','','surpur.jpg'),(51,'Wonderful Rajasthan','Jaisamand-Lake-Udaipur-Rajasthan-Vacations',' Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Jaisamand Lake, Udaipur, Rajasthan','','Jaisamand-Lake-New-img.jpg'),(52,'Wonderful Rajasthan','Bharatpur-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Keoladeo National Park, Bharatpur, Rajasthan','','untitled-518-of-1529 (1).jpg'),(53,'Wonderful Rajasthan','Bhilwara-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Mandalgarh Fort, Bhilwara, Rajasthan','','1185.jpg'),(55,'Wonderful Rajasthan','Sirohi-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Chyavan Rishi Ashram, Dhosi Hill, Mount Abu, Sirohi, Rajasthan','','Ancient_Shiva_Temple_at_Dhosi_Hill,_Chyvan_Rishi_Ashram.JPG'),(56,'Wonderful Rajasthan','Karauli-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Ramathra Fort, Karauli, Rajasthan','','2.Ramathra-Fort-03.jpg'),(57,'Wonderful Rajasthan','Bikaner-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Gajner Palace & Lake, Bikaner, Rajasthan','','gajner palace.JPG55.JPG'),(58,'Wonderful Rajasthan','Bundi-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Bhimlat Mahadev Temple Waterfall, Bundi, Rajasthan','','bhimlat.jpg'),(59,'Wonderful Rajasthan','Ajmer-Pushkar-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Pushkar Fair, Ajmer, Rajasthan','','pushkar mela.png'),(60,'Wonderful Rajasthan','Baran-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Bhand Devra Temple (Mini Khajuraho), Baran, Rajasthan','','Ramgarh A (33).jpg'),(63,'Wonderful Rajasthan','Swarnagiri-Fort-Jalore-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Swarnagiri Fort, Jalore, Rajasthan','','jalorecity.com-26.JPG'),(64,'Wonderful Rajasthan','Churu-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Sethani Ka Johara, Churu, Rajasthan','','82152660.jpg'),(65,'Wonderful Rajasthan','Jodhpur-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Balsamand Lake, Jodhpur, Rajasthan','','256634_14070717420020175472.jpg'),(67,'Wonderful Rajasthan','Barmer-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Kiradu Temple, Sihani, Barmer','','kiradu temples 5.jpg'),(68,'Wonderful Rajasthan','Jhunjhunu-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Khetri Fort, Jhunjhunu, Rajasthan','','Khetri Fort, Jhunjhunu, Rajasthan45.jpg'),(69,'Wonderful Rajasthan','Dholpur-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Chambal River, Dholpur, Rajasthan','','DSC03225 1.jpg'),(71,'Wonderful Rajasthan','Shiwar-Fort-Tonk-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Shiwar Fort, Tonk, Rajasthan','','rajmahal palace.jpg'),(72,'Wonderful Rajasthan','Sikar-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Harshnath Shiv Temple, Sikar, Rajasthan','','49348366.jpg'),(73,'Wonderful Rajasthan','Sri-Ganganagar-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Laila Majnu Mazar, Sri Ganaganagar, Rajasthan','','Laila_majnu_mazar(Mausoleum),Anupgarh_Sivender.jpg'),(74,'Wonderful Rajasthan','Rajsamand-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Kumbhalgarh Fort, Rajsamand, Rajasthan','','Kumbhalgarh_fort.JPG'),(76,'Wonderful Rajasthan','Hanumangarh-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Kalibanga Civilization, Hanumangarh, Rajasthan','','FotorCreated2.png'),(77,'Wonderful Rajasthan','Banswara-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Arthuna Shiv Temple, Banswara, Rajasthan','','arthuna.jpg'),(78,'Wonderful Rajasthan','Pratapgarh-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Sita Mata Wildlife Sanctuary, Pratapgarh, Rajasthan','','Sita-Mata-Wildlife-Sanctuary1.jpg'),(79,'Wonderful Rajasthan','Jaipur-Tour-Rajasthan-Vacations','Ajmer, Alwar, Banswara, Baran, Barmer, Bharatpur, Bhilwara, Bikaner, Bundi, Chittorgarh, Churu, Dausa, Dholpur, Dungarpur, Hanumangarh, Jaipur, Jaisalmer, Jalore, Jhalawar, Jhunjhunu, Jodhpur, Karauli, Kota, Nagaur, Pali, Pratapgarh, Rajsamand, Sawai Madhopur, Sikar, Sirhoi, Sri Ganganagar, Tonk, Udaipur','Jal Mahal, Jaipur, Rajasthan','','14.jpg');
/*!40000 ALTER TABLE `wonder` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'rajasxsw_db'
--

--
-- Dumping routines for database 'rajasxsw_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2016-09-26  8:33:24
