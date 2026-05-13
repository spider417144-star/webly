-- MySQL dump 10.13  Distrib 5.5.47-37.7, for Linux (x86_64)
--
-- Host: localhost    Database: rajasxsw_welcome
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
-- Table structure for table `admin_login`
--

DROP TABLE IF EXISTS `admin_login`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin_login` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(500) NOT NULL,
  `password` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_login`
--

LOCK TABLES `admin_login` WRITE;
/*!40000 ALTER TABLE `admin_login` DISABLE KEYS */;
INSERT INTO `admin_login` (`id`, `username`, `password`) VALUES (1,'admin','12345');
/*!40000 ALTER TABLE `admin_login` ENABLE KEYS */;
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
  `photo` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banner`
--

LOCK TABLES `banner` WRITE;
/*!40000 ALTER TABLE `banner` DISABLE KEYS */;
INSERT INTO `banner` (`id`, `name`, `photo`) VALUES (51,'Ranthambore','maxresdefault.jpg'),(52,'Ranthambore Fort','Ranthambore-Fort-1.jpg'),(53,'Ranthambore Ganesh ','ganesha.jpg'),(55,'Ranthambore Sanctuary','-42388_7946.jpg'),(56,'Ranthambore Tiger','ranthambhore_tigers_sunny.jpg'),(57,'Ranthambore Lake','49B9776.jpg');
/*!40000 ALTER TABLE `banner` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `camps_safari`
--

DROP TABLE IF EXISTS `camps_safari`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `camps_safari` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(500) NOT NULL,
  `name` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `description` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `camps_safari`
--

LOCK TABLES `camps_safari` WRITE;
/*!40000 ALTER TABLE `camps_safari` DISABLE KEYS */;
INSERT INTO `camps_safari` (`id`, `title`, `name`, `photo`, `description`) VALUES (5,'safari','Ranthambore National Park','52ca948826b91royal bengal tiger.jpg','<p>\r\n	Ranthambore National Park&nbsp;Ranthambore National Park&nbsp;Ranthambore National Park&nbsp;Ranthambore National Park&nbsp;Ranthambore National Park&nbsp;Ranthambore National Park&nbsp;Ranthambore National Park&nbsp;Ranthambore National Park&nbsp;Ranthambore National Park&nbsp;Ranthambore National Park&nbsp;</p>\r\n'),(6,'safari','Camel Safari Jaisalmer','52ca952e29bb3caravan4.jpg','<p>\r\n	<span style=\"color: rgb(0, 0, 0); font-family: Arial, Helvetica, sans-serif;\">Camel Safari Jaisalmer&nbsp;</span><span style=\"color: rgb(0, 0, 0); font-family: Arial, Helvetica, sans-serif;\">Camel Safari Jaisalmer&nbsp;</span><span style=\"color: rgb(0, 0, 0); font-family: Arial, Helvetica, sans-serif;\">Camel Safari Jaisalmer&nbsp;</span><span style=\"color: rgb(0, 0, 0); font-family: Arial, Helvetica, sans-serif;\">Camel Safari Jaisalmer&nbsp;</span><span style=\"color: rgb(0, 0, 0); font-family: Arial, Helvetica, sans-serif;\">Camel Safari Jaisalmer&nbsp;</span><span style=\"color: rgb(0, 0, 0); font-family: Arial, Helvetica, sans-serif;\">Camel Safari Jaisalmer&nbsp;</span><span style=\"color: rgb(0, 0, 0); font-family: Arial, Helvetica, sans-serif;\">Camel Safari Jaisalmer&nbsp;</span><span style=\"color: rgb(0, 0, 0); font-family: Arial, Helvetica, sans-serif;\">Camel Safari Jaisalmer&nbsp;</span><span style=\"color: rgb(0, 0, 0); font-family: Arial, Helvetica, sans-serif;\">Camel Safari Jaisalmer&nbsp;</span><span style=\"color: rgb(0, 0, 0); font-family: Arial, Helvetica, sans-serif;\">Camel Safari Jaisalmer&nbsp;</span></p>\r\n'),(7,'camps','Jaisalmer Camps','52c6971a86b76Camp-Sorrounded-By-Tress-High-Resolution-Wallpaper.jpg','<p>\r\n	<span style=\"color: rgb(0, 0, 0); font-family: Arial, Helvetica, sans-serif;\">Jaisalmer will enchant you, will uplift your soul, making you feel that you belong to the chosen few. Every visitor enjoys personal attention. Every encounter is an opportunity to discover a friendly face. Behind each smile lies the promise of a unique holiday. The contrast of a multitude of colours and tastes, the island, set in its turquoise sea, is an oasis of peace and tranquillity. Mauritius, a melting pot where past and present are smoothly blended together, offers an essential beauty that will compel to return to its shores time and time again. May your stay with us remain engraved in your memory forever.</span></p>\r\n'),(8,'camps','Manali Camps','52c6a0042fd2dca1.jpg','<p>\r\n	<span style=\"color: rgb(0, 0, 0); font-family: Arial, Helvetica, sans-serif;\">Manali will enchant you, will uplift your soul, making you feel that you belong to the chosen few. Every visitor enjoys personal attention. Every encounter is an opportunity to discover a friendly face. Behind each smile lies the promise of a unique holiday. The contrast of a multitude of colours and tastes, the island, set in its turquoise sea, is an oasis of peace and tranquillity. Mauritius, a melting pot where past and present are smoothly blended together, offers an essential beauty that will compel to return to its shores time and time again. May your stay with us remain engraved in your memory forever.&nbsp;</span></p>\r\n'),(10,'camps','Shimla Camps','52c6a014da4a5ca2.jpg','<p>\r\n	<span style=\"color: rgb(0, 0, 0); font-family: Arial, Helvetica, sans-serif;\">Shimla will enchant you, will uplift your soul, making you feel that you belong to the chosen few. Every visitor enjoys personal attention. Every encounter is an opportunity to discover a friendly face. Behind each smile lies the promise of a unique holiday. The contrast of a multitude of colours and tastes, the island, set in its turquoise sea, is an oasis of peace and tranquillity. Mauritius, a melting pot where past and present are smoothly blended together, offers an essential beauty that will compel to return to its shores time and time again. May your stay with us remain engraved in your memory forever.&nbsp;</span></p>\r\n'),(11,'safari','Sariska National Park ','52ca95b0937c7download.jpg','<p>\r\n	&nbsp;</p>\r\n<p>\r\n	Sariska National Park&nbsp;Sariska National Park&nbsp;Sariska National Park&nbsp;Sariska National Park&nbsp;Sariska National Park&nbsp;Sariska National Park&nbsp;Sariska National Park&nbsp;Sariska National Park&nbsp;Sariska National Park&nbsp;Sariska National Park&nbsp;Sariska National Park&nbsp;</p>\r\n');
/*!40000 ALTER TABLE `camps_safari` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `city_tour`
--

DROP TABLE IF EXISTS `city_tour`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `city_tour` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `description` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `city_tour`
--

LOCK TABLES `city_tour` WRITE;
/*!40000 ALTER TABLE `city_tour` DISABLE KEYS */;
INSERT INTO `city_tour` (`id`, `name`, `photo`, `description`) VALUES (21,'Washroom','DSC_01 (36).JPG',''),(27,'','13006492_1135237746527818_6075504309166646228_n (1).jpg',''),(29,'','12963698_1135237776527815_4710403564391164413_n.jpg',''),(31,'','deluxe (2) (1).jpg',''),(32,'','DSC01212.jpg',''),(35,'','image.jpg',''),(36,'','HG_reception4_4_505x305_FitToBoxSmallDimension_Center.jpg',''),(37,'','caro-hotels-restaurant.jpg','');
/*!40000 ALTER TABLE `city_tour` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fair`
--

DROP TABLE IF EXISTS `fair`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fair` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(500) NOT NULL,
  `name` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `description` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fair`
--

LOCK TABLES `fair` WRITE;
/*!40000 ALTER TABLE `fair` DISABLE KEYS */;
INSERT INTO `fair` (`id`, `type`, `name`, `photo`, `description`) VALUES (7,'Indian Fairs','Camel Festival, Bikaner','festival.jpg','<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-size: 14px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0); text-align: justify; line-height: 20px;\">\r\n	<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-weight: inherit; font-style: inherit; font-family: inherit; vertical-align: baseline;\">\r\n		Bikaner was founded in 1488 AD , by the Rathore prince,Bika,the liveliest and most enterprising son of Rao Jodha of Marwar.The harsh desert surrounds this rich city, no doubt few could gather courage to venture into this part of the globe. Situated directly on the ancient caravan routes which linked West/Central Asia and North India,made Bikaner a flourishing trade centre in the medieval period.It was then known as Jangaldesh and was coveted by Gurjar-Pratihars,Chauhans and the Bhatis.</div>\r\n	<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-weight: inherit; font-style: inherit; font-family: inherit; vertical-align: baseline;\">\r\n		&nbsp;</div>\r\n	<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-weight: inherit; font-style: inherit; font-family: inherit; vertical-align: baseline;\">\r\n		The fortified town still preserves the aura of medieval times,as it is protected by harsh desert and remained untouched by outside influence. The city is an exercise in architecture, one gapes in awe at the embattled wall with ornate gates.The lofty houses with excellent carvings still survive averring to the craftsmanship and prosperity of the people.</div>\r\n	<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-weight: inherit; font-style: inherit; font-family: inherit; vertical-align: baseline;\">\r\n		&nbsp;</div>\r\n	<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-weight: inherit; font-style: inherit; font-family: inherit; vertical-align: baseline;\">\r\n		The enlightened ruler Maharaja Ganga Singh (1880 &ndash; 1943 AD), is remembered for his work towards upliftment of the locals and constructing the Gang Canal for irrigating the arid land. Now Bikaner treasures the precious Himalayan waters which comes through the Canal.The town is also famous for delicacies like Rasgullas, Bhujias and Papads. It has become a big wool production center, and has a unique Camel Research Farm.</div>\r\n</div>\r\n'),(8,'Indian Fairs','Desert Festival, Jaisalmer','52ac0a7104a60colors.jpg','<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0);\">\r\n	Jaisalmer The &ldquo;Golden City Of India&rdquo; known primarily for Its Mighty Gold coloured Sand Stone fortress &ldquo;Sonar Qila&rdquo; perched on top of the Trikuta hill with its 99 Bastions was built in the 12th Century and was named Jaisalmer after its founder Maharawal Jaisal of the Bhati clan of Rajputs. Jaisalmer was Located strategically on the caravan routes to Afganistan and Central Asia and the rulers of Jaisalmer prospered by collecting levies and tributes in silk, gemstones, opium and gold from all the passing caravans.&nbsp;</div>\r\n<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0);\">\r\n	&nbsp;</div>\r\n<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0);\">\r\n	The traders and rulers of Jaisalmer were rich and prosperous and constructed for themselves beautiful and grand &ldquo;Havelis&rdquo; &amp; Palaces. Carved and built by master stone smiths and sculptors from the locally abundant gold hued Jaisalmer sand stone. With the discovery of sea routes and popularity of the seaports at Bombay &amp; Surat the Popularity of the land route &amp; Jaisalmer diminished.&nbsp;</div>\r\n<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0);\">\r\n	&nbsp;</div>\r\n<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0);\">\r\n	However even today the Golden Fortress of Jaisalmer with its intricately, elaborate and exquisitely carved Palaces, Temples and Haveli&rsquo;s stands tall, reminiscent of the past grandeur and the rich heritage of this desert outpost in the Indian Thar desert. The Jaisalmer fort is a living fort and even today its markets, haveli&rsquo;s ,houses are inhabited by artisans, merchants and families most of whom have been living here for generations.</div>\r\n<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0);\">\r\n	&nbsp;</div>\r\n<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0);\">\r\n	Jaisalmer hosts the annual Desert Festival which is more popularly known as the Jaisalmer Desert festival in the month of February every year. The next Jaisalmer Desert festival is scheduled to be held between &nbsp;February 2014. Please contact us to help you plan your visit to Jaisalmer during the Jaisalmer Desert Festival 2014. We can also plan your tour of Rajasthan or other places of interest in India.</div>\r\n'),(9,'Indian Fairs','Teej Festival, Jaipur','52aab5f0c8468teej.jpg','<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0);\">\r\n	Jaipur, the land that is always covered with the colours of fairs and festivals, enchants whoever experiences the glory of fests. Festival of every religion is celebrated with similar passion and beauty, be it welcoming or bidding farewell to a season, praying for a healthy life of the spouse or any other occasion for that matter. Each of these festivals holds significant position in the lives of people of Jaipur. One can not only feel the liveliness of people during these festivals, but can even witness the rich culture of Rajasthan. And one such festival is Teej, which falls in the monsoon months of July-August. On this occasion, married women pray to Lord Shiva and Parvati to bless them with happy and long married life. Celebrated in and around Rajasthan this festival of swings welcomes monsoon. The swings are decked with flowers and hung from trees, women dressed in green clothes make merry and sing songs. This festival that symbolises growth continues for two days, women observe fasts for the long life of their husbands and men pray for good rain and crop.</div>\r\n<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0);\">\r\n	&nbsp;</div>\r\n'),(10,'Indian festivals','Diwali','52b2dede56b2814.jpg','<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0);\">\r\n	Diwali is a five day festival that represents the start of the Hindu New Year. It&#39;s known as the &quot;Festival of Lights&quot; for all the fireworks, small clay lamps, and candles that are lit during the celebrations. These lights are said to represent the victory of good over evil, and brightness over darkness. The candlelight makes Diwali a very warm and atmospheric festival, and it&#39;s observed with much joy and happiness.</div>\r\n'),(11,'Indian festivals','Holi','52b2dee89d9a115.jpg','<p>\r\n	<span style=\"color: rgb(0, 0, 0); font-family: Arial, Helvetica, sans-serif;\">Holi is a two day festival that also celebrates the victory of good over evil, as well as the abundance of the spring harvest season. It&#39;s commonly referred to as the &quot;Festival of Colors&quot;. People exuberantly throw colored powder and water all over each other, have parties, and dance under water sprinklers. Bhang (a paste made from cannabis plants) is also traditionally consumed during the celebrations. Holi is a very carefree festival that&#39;s great fun to participate in if you don&rsquo;t mind getting wet and dirty.</span></p>\r\n'),(12,'Indian Shopping','Exquisite Furniture','th.jpg','<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-size: 14px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0); line-height: 20px; text-align: justify;\">\r\n	Rajasthani furniture is an exquisite patchwork of intricate and arty designs. Rajasthan boasts of furniture ranging from wood, silver, marble to Meenakari. Extremely artistic and elegant to look at, these can create the aura of traditions of about hundreds of years back. Wooden Rajasthani furniture is a fine arty blend of elaborated lattice work and delicate ornamental designs. Choose from a wide range of furniture including chairs, swings, chowkis, mirrors and centre tables. The wood that goes in the making is Sheesham, Mango and Babool. Jodhpuri wood furniture are extremely gorgeous and have an antique touch to it.&nbsp;</div>\r\n<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-size: 14px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0); line-height: 20px; text-align: justify;\">\r\n	&nbsp;</div>\r\n<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-size: 14px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0); line-height: 20px; text-align: justify;\">\r\n	Says designer Chitralekha Ghosh, &ldquo;Rajasthani mirrors look exquisite in a living room.&rdquo;Rajasthani furnishings also boast of its silver furniture. Delicate and beautiful</div>\r\n'),(13,'Indian Shopping','Leather Products','52aac6ffbe725leather.jpg','<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-size: 14px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0); text-align: justify; line-height: 20px;\">\r\n	<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-weight: inherit; font-style: inherit; font-family: inherit; vertical-align: baseline;\">\r\n		The use of camel leather in Rajasthan is very old. The beautifully designed and embroidered leather shoes and belts are well known items in the world market. Leather is embroidered, punched, studded and stitched in various eye-catching designs.</div>\r\n	<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-weight: inherit; font-style: inherit; font-family: inherit; vertical-align: baseline;\">\r\n		&nbsp;</div>\r\n	<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-weight: inherit; font-style: inherit; font-family: inherit; vertical-align: baseline;\">\r\n		Also well known are the leather diaries that are now being exported all over the world. Also one can look for accessories like mobile and Ipod covers, leather file folders, handbags and luggage bags, key chains, coin cases, waist pouches, sandals, footwear, jackets, hats and horse saddles. You name it, it&acute;s available! Just look in the right place!</div>\r\n</div>\r\n'),(14,'Indian Shopping','Indian Jewellery','52aaca5ae392cIndiaJewelry.jpg','<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-size: 14px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0); line-height: 20px; text-align: justify;\">\r\n	Rajasthan is best known for its marvellous and beautiful jewellery. The jewellery is being crafted by the craftsmen in the champleve and raised freestyle which looks very attractive and charming. Rajsthan is one of the world&rsquo;s largest centre for hand cutting of gems and precious and semi precious stones namely Ruby, Emerald, Garnets, Agate, Amethyst, Topaz, Lapis lazuli, Carnelian, etc.</div>\r\n<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-size: 14px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0); line-height: 20px; text-align: justify;\">\r\n	&nbsp;</div>\r\n<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-size: 14px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0); line-height: 20px; text-align: justify;\">\r\n	Rural or tribal women wear tribal jewellery made up of animal bones, ivory, brass, silver, beads, and colorful threads. Tribal jewellery is considered as a handicraft heritage of Rajasthan.</div>\r\n<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-size: 14px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0); line-height: 20px; text-align: justify;\">\r\n	&nbsp;</div>\r\n<div style=\"margin: 0px; padding: 0px; border: 0px; outline: 0px; font-size: 14px; font-family: Arial, Helvetica, sans-serif; vertical-align: baseline; color: rgb(0, 0, 0); line-height: 20px; text-align: justify;\">\r\n	Rajasthani women love to adorn themselves with lots of jewellery beginning from anklets to earrings to head gears. Rakhri, tika, shishphool are the ornaments for head in Rajasthan.</div>\r\n');
/*!40000 ALTER TABLE `fair` ENABLE KEYS */;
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
  `email` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `comment` mediumtext NOT NULL,
  `ap` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feedback`
--

LOCK TABLES `feedback` WRITE;
/*!40000 ALTER TABLE `feedback` DISABLE KEYS */;
INSERT INTO `feedback` (`id`, `name`, `email`, `photo`, `comment`, `ap`) VALUES (7,'Dr. Kunal','kunalsaini@gmail.com','summer-testimonial.jpg','If you chose to stay with us you will enjoy modern home comforts in a traditional setting. Whether you are looking for a short weekend break or a longer holiday, we offer a range of packages that we think cater for all.','1'),(8,'Prasoon','prasoonmeena625@gmail.com','summer-testimonial-3.jpg','If you chose to stay with us you will enjoy modern home comforts in a traditional setting. Whether you are looking for a short weekend break or a longer holiday, we offer a range of packages that we think cater for all.','1');
/*!40000 ALTER TABLE `feedback` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fleets`
--

DROP TABLE IF EXISTS `fleets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fleets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(500) NOT NULL,
  `car` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `seating` varchar(500) NOT NULL,
  `air` varchar(500) NOT NULL,
  `manufacturer` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fleets`
--

LOCK TABLES `fleets` WRITE;
/*!40000 ALTER TABLE `fleets` DISABLE KEYS */;
INSERT INTO `fleets` (`id`, `type`, `car`, `photo`, `seating`, `air`, `manufacturer`) VALUES (5,'our cars','innova','52b1ae90ce063car1.jpg','5','yes','toyota'),(6,'our cars','indigo','52b1ae3f2c814delux.jpg','4','yes','tata'),(9,'our cars','Honda City','531813d3296c05.jpg','5','yes','Honda'),(10,'our cars','Tata Indigo','5318111db0f352.jpg','5','yes','Tata'),(11,'our cars','Audi Q5','Audi_Q3_2.0_TDI_quattro_S_tronic_Karibubraun.JPG','4','yes','Audi');
/*!40000 ALTER TABLE `fleets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `luxury`
--

DROP TABLE IF EXISTS `luxury`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `luxury` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(1000) NOT NULL,
  `car` varchar(1000) NOT NULL,
  `photo` varchar(1000) NOT NULL,
  `seating` varchar(1000) NOT NULL,
  `air` varchar(1000) NOT NULL,
  `manufacturer` varchar(1000) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `luxury`
--

LOCK TABLES `luxury` WRITE;
/*!40000 ALTER TABLE `luxury` DISABLE KEYS */;
INSERT INTO `luxury` (`id`, `type`, `car`, `photo`, `seating`, `air`, `manufacturer`) VALUES (1,'Luxury Coaches','car','52b1ae57b8db0coaches.jpg','12','yes','sada');
/*!40000 ALTER TABLE `luxury` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu`
--

DROP TABLE IF EXISTS `menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu`
--

LOCK TABLES `menu` WRITE;
/*!40000 ALTER TABLE `menu` DISABLE KEYS */;
INSERT INTO `menu` (`id`, `name`, `photo`) VALUES (56,'Juice','fresh-fruit-juice-3840x2400-wide-wallpapers.net_.jpg'),(57,'Shakes','protein-shakes2.jpg'),(58,'Soup','vegetable-soup-ii.jpeg'),(59,'Starters','starters-top.jpg'),(60,'Salad','Armenian-Garden-Salad-Recipe.jpg'),(61,'Vegetable','Smoked_Tofu_Grilled_Vegetable_Salad_thumbnail_1280x800.jpg'),(62,'Rice','DSC_0361.JPG'),(63,'Papad','indian-food-roasted-papad-14696226.jpg'),(64,'Tandoor','Paneer-Kulcha.jpg'),(65,'Sweets','www.meraevents.com_26.jpg'),(66,'Desserts','food-252-dessert.jpg'),(67,'Chaat (Live)','chaat1.jpg'),(68,'South Indian','South-Indian-Thali.jpg'),(69,'Rajasthani','Gujarati-Thali-at-Bhojan-Panjim.jpg'),(70,'Gujrati','gujrati-thali.jpg'),(71,'Baked Dish','Better-Baked-Ziti_Large600_ID-1050117.jpg'),(72,'Chinese','jack-s-chinese-restaurant.jpg'),(73,'Italian','food2.jpg'),(74,'Mocktails','mocktails.jpg'),(75,'Hot-Beverages','shutterstock_63633430.jpg'),(76,'Curd','55badb5519b38c58692230f2a44d5718.png'),(77,'Namkeen on  Buffet Table','poha-chiwda2.jpg'),(78,'Bakery Counter','HK_CWB_Windsor_House_Paul_Lafayet_Bakery_shop_cake_food_counter_May-2012.JPG'),(79,'Sardi Ka Counter','sardi-counter.jpg'),(80,'Russian','8fcac5dc469fb3b2a0fa771296ac19e6.jpg'),(81,'Mexican','t1larg.mexican.food.ts.jpg'),(82,'Swiss','swiss-food-1.jpg'),(83,'Jain Food','38412_0_d02549cacb2ed61047f4a19d1508fcfa.jpg');
/*!40000 ALTER TABLE `menu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `packages`
--

DROP TABLE IF EXISTS `packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `packages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `package` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `photo2` varchar(1000) NOT NULL,
  `photo3` varchar(1000) NOT NULL,
  `photo4` varchar(1000) NOT NULL,
  `duration` varchar(500) NOT NULL,
  `destination` mediumtext NOT NULL,
  `description` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `packages`
--

LOCK TABLES `packages` WRITE;
/*!40000 ALTER TABLE `packages` DISABLE KEYS */;
INSERT INTO `packages` (`id`, `package`, `photo`, `photo2`, `photo3`, `photo4`, `duration`, `destination`, `description`) VALUES (20,'Excecutive Room','hotelroom.jpg','hotel_city_center_brussels.jpg','','','','','<ul>\r\n	<li>\r\n		Most Taste Fully Designed Ac Rooms With Different Interiors to Give You Fresh Feeling Every Time You Check in.</li>\r\n	<li>\r\n		Attached Wash Rooms With Running Hot &amp; Cold Water (24X7)</li>\r\n	<li>\r\n		LCD&rsquo;S With D2h Connection (Mega Plans)</li>\r\n	<li>\r\n		High Speed WI-FI</li>\r\n	<li>\r\n		Sleepers</li>\r\n	<li>\r\n		Rs. 799/- Only</li>\r\n	<li>\r\n		All taxes are exclude</li>\r\n</ul>\r\n\r\n'),(21,'Super Deluxe Room','keio-plaxa-hotel-tokyo.jpg','hotels-4.jpg','hotelroom.jpg','','','','<ul>\r\n	<li>\r\n		Executive Rooms Are Designed With More Floor Area To Make The Stay More Comfortable.</li>\r\n	<li>\r\n		Attached Wash Rooms With Running Hot &amp; Cold Water (24X7)</li>\r\n	<li>\r\n		LCD&rsquo;S With D2h Connection (Mega Plans)</li>\r\n	<li>\r\n		High Speed WIFI</li>\r\n	<li>\r\n		Complementary Guest Stationary And Personal Toiletry</li>\r\n	<li>\r\n		Sleepers</li>\r\n	<li>\r\n		Rs. 999/- Only</li>\r\n	<li>\r\n		All taxes are exclude</li>\r\n</ul>\r\n\r\n'),(23,'Non AC Room','chambers-hotel-new-york-home4-top.jpg','luxury-suite-barcelona.jpg','','','','','<ul>\r\n	<li>\r\n		Executive Rooms Are Designed With More Floor Area To Make The Stay More Comfortable.</li>\r\n	<li>\r\n		Attached Wash Rooms With Running Hot &amp; Cold Water (24X7)</li>\r\n	<li>\r\n		LCD&rsquo;S With D2h Connection (Mega Plans)</li>\r\n	<li>\r\n		High Speed WIFI</li>\r\n	<li>\r\n		Complementary Guest Stationary And Personal Toiletry</li>\r\n	<li>\r\n		Sleepers</li>\r\n	<li>\r\n		Rs. 999/- Only</li>\r\n	<li>\r\n		All taxes are exclude</li>\r\n</ul>\r\n'),(24,'Sweet Room','luxury-suite-barcelona.jpg','chambers-hotel-new-york-home4-top.jpg','','','','','<ul>\r\n	<li>\r\n		Executive Rooms Are Designed With More Floor Area To Make The Stay More Comfortable.</li>\r\n	<li>\r\n		Attached Wash Rooms With Running Hot &amp; Cold Water (24X7)</li>\r\n	<li>\r\n		LCD&rsquo;S With D2h Connection (Mega Plans)</li>\r\n	<li>\r\n		High Speed WIFI</li>\r\n	<li>\r\n		Complementary Guest Stationary And Personal Toiletry</li>\r\n	<li>\r\n		Sleepers</li>\r\n	<li>\r\n		Rs. 999/- Only</li>\r\n	<li>\r\n		All taxes are exclude</li>\r\n</ul>\r\n');
/*!40000 ALTER TABLE `packages` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `photo_change`
--

LOCK TABLES `photo_change` WRITE;
/*!40000 ALTER TABLE `photo_change` DISABLE KEYS */;
INSERT INTO `photo_change` (`id`, `topic`, `photo`) VALUES (1,'aboutus','13006492_1135237746527818_6075504309166646228_n (1).jpg'),(3,'home','DSC_0013.JPG'),(4,'specialoffers','DSC_0013.JPG');
/*!40000 ALTER TABLE `photo_change` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rajasthantours`
--

DROP TABLE IF EXISTS `rajasthantours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rajasthantours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(1000) NOT NULL,
  `photo` varchar(1000) NOT NULL,
  `photo2` varchar(1000) NOT NULL,
  `photo3` varchar(1000) NOT NULL,
  `photo4` varchar(1000) NOT NULL,
  `description` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rajasthantours`
--

LOCK TABLES `rajasthantours` WRITE;
/*!40000 ALTER TABLE `rajasthantours` DISABLE KEYS */;
INSERT INTO `rajasthantours` (`id`, `name`, `photo`, `photo2`, `photo3`, `photo4`, `description`) VALUES (3,'dsad','ah.png','apex.png','chitragupt.png','ips.png','<p>\r\n	asdsadsa</p>\r\n'),(4,'aaaaaa','icon1.png','icon2.png','icon5.png','icon6.png','<p>\r\n	sadasdas</p>\r\n');
/*!40000 ALTER TABLE `rajasthantours` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `description` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` (`id`, `name`, `photo`, `description`) VALUES (16,'Ranthambore Fort','ranthambore-fort.jpg','<p>\r\n	This majestic fort is the landmark of Ranthambore National Park. Situated about 5kms inside the wildlife reserve, Ranthambore Fort is the marvel of the Chauhan dynasty. The construction of the fort began in 944 AD under the rule of King Sapaldaksha but it was during the time period of Rao Hammir Deo Chauhan that the fort took shape. It is recognized by UNESCO World Heritage Site that places it under the title &lsquo;Hill Forts of Rajasthan&rsquo;. The mansion is built upon a 700ft high hill and is one of the major attractions in Ranthambore National Park. Once this fort severed as a royal hunting reserve and had a sprawling jungle around it giving enough space to carry out this adventure sport. However during the 1950s it became a part of the &lsquo;Sawai Madhopur Game Sanctuary&rsquo; that was set up to conserve the dwindling wildlife in the area.</p>\r\n'),(17,'Trinetra Ganesh Temple','The-Trinetra-Ganesha-Temple-Ranthambore.jpg','<p>\r\n	Situated inside Ranthambore Fort, Trinetra Ganesh Temple is yet another attraction in Ranthambore National Park. Trinetra (Three-Eyed) Ganesh or Pratham Ganesh Temple is amongst the oldest temples in Rajasthan. It is one of those temples, where one can find the deities of the entire family of Lord Ganesha. The temple was built by King Hammer, who is believed to be an ardent devotee of Lord Ganesha. The legend has it that while King Hammer was at war here, their stocks of food were running out. Then one night, Lord Ganesha appeared before the King and assured him that the stocks will be filled and his problems will be solved by the next morning. Miraculously, the next day, the war ceased and the food stock replenished; therefore the king decided to build a temple for Lord Gamesha here. A large number of Ganesha devotees throng this temple and five aartis are held each day here.</p>\r\n'),(18,'Surwal Lake','Ranthambore-National-Park.jpg','<p>\r\n	Set amidst quaint settings, Surwal Lake is one of the best places for sightseeing near Ranthambore Park. This lake is the haven for many birds, which are seen here catching fishes especially during winter season. It is a shallow lake, which dries out in summer; therefore it is ideal to visit this place either in monsoon or in winter. The best time of the day to visit here is morning when many birds are seen picking up their breakfast from here. Tucked in isolation, Surwal Lake is ideal for those seeking some solace and peace.</p>\r\n'),(19,'Padam Lake','padam-lake.jpg','<p>\r\n	This is the largest lake in this Wildlife Reserve and is one of the main sources of water for the wild animals. The best time of the day to visit here is early morning, when a large number of animals are seen drinking at the lake. One can also spot the rare Chinkara deer here as well. The lake looks more beautiful during the season of water lilies; in fact this is why the lake got its name as Padam, which literally means flowers.</p>\r\n'),(20,'Kachida Valley','shareiq_535_1413273632.001432.JPG','<p>\r\n	This valley is located close to the outskirts of the Park and is mostly inhabited by Panthers and Bears. The area is surrounded by low jagged hills, which enhances the beauty of this place making it one of the best places to visit in Ranthambore. Animals like deer and wild boars are also found in good numbers while Sloth bears are mostly seen in this area looking for honey combs and fruits.</p>\r\n'),(21,'Jogi Mahal','IMG_1194.jpg','<p>\r\n	Situated on one side of Padam Lake, Jogi Mahal was used as a rest house for the visitors. Due to its scenic location, it has become a popular place in Ranthambore Tiger Reserve; unfortunately accommodation in Jogi Mahal has been restricted now. Near the Mahal is a tall banyan tree, which is considered one of the largest banyan trees in India.</p>\r\n'),(22,'Raj Bagh Ruins','Raj-bagh-Ruins-Ranthambore.jpg','<p>\r\n	The Raj Bagh Ruins add uniqueness to Ranthambore Wildlife Reserve! Situated between Padam Talao and Raj Bagh Talao, Raj Bagh Ruins reminds of the royal era of Rajasthan, the relics of arches, palace outhouses, domes and steps still look majestic and undoubtedly picturesque!</p>\r\n'),(23,'Lakarda and Anantpura','Ranthambhore Tiger park.jpg','<p>\r\n	These regions Lakarda and Anantpura make the Northern and North-Western region of the Park. Along with Indian Sloth Bear, a large number of porcupines and monkeys can be seen here. It is one of those few places in this wildlife reserve, where the pugmarks of the Indian striped Hyenas can be seen. This species of hyena has a very small population in the jungle and Lakarda and Anantpura are amongst those few spots where there is a possibility of sighting these otherwise rare species.</p>\r\n'),(24,'Malik Talao','malik-talao.jpg','<p>\r\n	A small lake in Ranthambore Tiger Reserve, Malik Talao is best known as a haven for birds. This small yet scenic lake is also the home to the Marsh Crocodiles. Kingfishers, egrets, herons, ibis, storks and cranes are some of the commonly spotted birds at Malik Talao making it the perfect place for birdwatching in Ranthambore.</p>\r\n'),(25,'Akaula Region','Akaula-Region.jpg','<p>\r\n	This region is marked by thick forest, a number of water holes and pools and a dense population of wild animals. Since, this region has a thick forest cover, it stays cool during the peak summer season as well, which eventually makes it a favourite haunt of many wildlife species in the park. The probability of tiger spotting is also fair in the Akaula Region.</p>\r\n'),(26,'Village Women Craft','1.jpg','<p>\r\n	Apart from witnessing the varied wildlife in the park, one has the opportunity to explore the culture and tradition of Rajasthan as well. At Village Women Craft, which is situated at Gas Plant Road in Sawai Madhopur, one can find a variety of handmade carpets, woolen carpets, tribal rugs, wildlife paintings, shawls, bed covers and much much more! Village Women Craft is a social initiative that supports rural women in Rajasthan to become independent and economically stable. It is an incredible place to shop in Rajasthan and definitely a perfect memento of Ranthambore National Park.</p>\r\n'),(27,'Wild Dragon','Ranthambore National Park Picture 3.jpg','<p>\r\n	Whether it is a real jungle or the concrete jungle, Ranthambore is always full of adventure! The Wild Dragon Adventure Park is amongst the finest examples of unending fun and excitement here. The park blends perfectly with the rustic environment and offers visitors once in a lifetime experience. Zorbing, horror house and the ATV (All-Terrain Vehicle) ride are the highlight of this adventure park that is situated in an isolated valley near the National Park. Amidst the quietness; Wild Dragon is ideal for embarking some adventure!</p>\r\n');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `special_tours`
--

DROP TABLE IF EXISTS `special_tours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `special_tours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `photo2` varchar(1000) NOT NULL,
  `photo3` varchar(1000) NOT NULL,
  `photo4` varchar(1000) NOT NULL,
  `description` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `special_tours`
--

LOCK TABLES `special_tours` WRITE;
/*!40000 ALTER TABLE `special_tours` DISABLE KEYS */;
INSERT INTO `special_tours` (`id`, `name`, `photo`, `photo2`, `photo3`, `photo4`, `description`) VALUES (21,'Ranthambore At a Glance','ranthambore-tiger-safari-ranthambore-jeep-safari-rajasthan-tour.jpg','6813090497_b521ed19a3_b.jpg','timthumb.png','','<div>\r\n	Established in the year 1955 as a game sanctuary, Ranthambore National Park is one of the most popular places to visit for wildlife lovers. In 1972, the commencement of Project Tiger took place. Ranthambore received the status of a national park in the year 1980. At this point of time, Ranthambore National Park was conferred the status of a tiger reserve in the country.</div>\r\n<div>\r\n	&nbsp;</div>\r\n<div>\r\n	<strong>Opened During</strong>- The park is opened from 1st October to 30th June</div>\r\n<div>\r\n	<strong>Closed During</strong>- 1st July to 30th September</div>\r\n<div>\r\n	<strong>Visiting Shifts</strong>- You can visit the park in two shifts, morning and afternoon from 6:00am to 6:00pm.</div>\r\n<div>\r\n	&nbsp;</div>\r\n<div>\r\n	<strong>Best Time To Visit</strong></div>\r\n<div>\r\n	&nbsp;</div>\r\n<div>\r\n	Ranthambore National Park is one of India&rsquo;s biggest and most popular national parks, well-known for its population of tigers. The hottest period around the park is between the months of April and June and the temperature soars up to as high as 48 degrees celsius. But this is the best time to spot tigers in Ranthambore National Park.</div>\r\n<div>\r\n	&nbsp;</div>\r\n<div>\r\n	However, most tourists visit the park between November and March, as the heat is bearable. Best time for bird spotting in Ranthambore National Park is during the period between November and February, as a lot of migratory birds build their nests here at this time.</div>\r\n<div>\r\n	&nbsp;</div>\r\n<div>\r\n	During November to February the temperature dips to as low as 2 degrees celsius at night. The park stays open from 1st October to 30th June. &nbsp;So it is surely not ideal to visit the park between July and September.</div>\r\n<p>\r\n	&nbsp;</p>\r\n');
/*!40000 ALTER TABLE `special_tours` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tempo`
--

DROP TABLE IF EXISTS `tempo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tempo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(1000) NOT NULL,
  `car` varchar(1000) NOT NULL,
  `photo` varchar(1000) NOT NULL,
  `seating` varchar(1000) NOT NULL,
  `air` varchar(1000) NOT NULL,
  `manufacturer` varchar(1000) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tempo`
--

LOCK TABLES `tempo` WRITE;
/*!40000 ALTER TABLE `tempo` DISABLE KEYS */;
INSERT INTO `tempo` (`id`, `type`, `car`, `photo`, `seating`, `air`, `manufacturer`) VALUES (1,'Tempo Traveller','sfs','download (4).jpg','2','fwe','sdf');
/*!40000 ALTER TABLE `tempo` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `text_change`
--

LOCK TABLES `text_change` WRITE;
/*!40000 ALTER TABLE `text_change` DISABLE KEYS */;
INSERT INTO `text_change` (`id`, `topic`, `description`) VALUES (1,'aboutus','<div style=\"text-align: justify;\">\r\n	<div>\r\n		<strong>Hotel Park Resort</strong>&nbsp;is a progressive name in the hospitality industry of the beautiful Ranthambore. Hotel endeavors to offer a perfect stay to all our cherished guests with the finest facilities and services like fully Designed Ac Rooms With Different Interiors to Give You Fresh Feeling Every Time and hotel provide amenities like LCD televisions With D2h Connection (Mega Plans), air conditioning, high speed wi-fi, and internet access.&nbsp;</div>\r\n	<div>\r\n		<strong>Hotel Park Resort</strong>&nbsp;is one of the Best Budget Hotel in Ranthambore, where one can Relax in Comfort and Luxury While Staying Amid the Beautiful Scenic Beauty of Aravali Hills and Ranthambore Sanctuary. Located in the Heart of Ranthambore, close to all the Tourist Attractions, it is one of the Best Cheap Hotels in Ranthambore. One Can Take Pleasure of Heritage Feel and Royal Treatment while Staying at&nbsp;<strong>Hotel Park Resort</strong>. The Polite staff, rooms with all the facilities and luxury at the hotel will make you Enjoy each Moment of Your Stay in Ranthambore.</div>\r\n	<div>\r\n		&nbsp;</div>\r\n	<div>\r\n		<strong>Luxurious yet Affordable</strong></div>\r\n	<div>\r\n		&nbsp;</div>\r\n	<div>\r\n		We excel in combining luxury and comfort at an affordable price. The facilities of Jenus are equivalent to Star Hotels of Jaipur but prices are comparative to budget hotels of Ranthambore, making it the best value for money hotel in Ranthambore.</div>\r\n	<div>\r\n		&nbsp;</div>\r\n	<div>\r\n		<strong>Something Special&nbsp;</strong></div>\r\n	<div>\r\n		&nbsp;</div>\r\n	<div>\r\n		The legacy of hospitality of&nbsp;<strong>Hotel Park Resort</strong>&nbsp; is our attitude to serve. The attentive staff at&nbsp;<strong>Hotel Park Resort</strong>&nbsp;is always available at your service to take care of all your needs.</div>\r\n	<div>\r\n		At&nbsp;<strong>Hotel Park Resort</strong>&nbsp;we pride ourselves in providing that little bit extra, ensuring that our customers come first and our services are flexible and tailor made to suit the needs of our guests. Should it be a late arrival meal, a very early morning breakfast&nbsp;<strong>Hotel Park Resort</strong>&nbsp;will provide you with whatever you require.</div>\r\n</div>\r\n'),(5,'address','<p>\r\n	<span style=\"font-size:14px;\"><span style=\"color: rgb(34, 34, 34);\">Ranthambore Road,</span></span></p>\r\n<div>\r\n	<span style=\"font-size:14px;\"><span style=\"color: rgb(34, 34, 34);\">Dist - Sanwai Madhopur,</span></span></div>\r\n<p>\r\n	<span style=\"font-size:14px;\"><span style=\"color: rgb(34, 34, 34);\">Rajasthan - India</span></span></p>\r\n<p>\r\n	&nbsp;</p>\r\n'),(8,'home','<p>\r\n	<strong>Hotel Park Resort</strong>&nbsp;extend a very warm welcome to you and present before you a palette of unmatched hospitality at our&nbsp;<strong>Hotel Park Resort</strong>. The services we offerredefine comfort and luxury and make each visit to our Hotels in Ranthambore a cherished memory. Conveniently located in Ranthambore Road in Ranthambore is what makes the hotel even more desirable.</p>\r\n<p>\r\n	<strong>Hotel Park Resort</strong>&nbsp;has spacious and well ventilated, furnished rooms with all modern amenities. The hotel environment is fresh and spirited with our professional team go to extra mile&#39; to provide efficient service and personalized services.</p>\r\n<p>\r\n	Our hotel is delightfully comfortable, exclusive and luxurious, the amenities and services provided add to its sophisticated charm. It graciously blends the warmth of Rajasthani tradional hospitality with contemporary designs and welcomes you into an ambience of refined indulgence. It has been designed keeping the comfort of Traveller in mind. Highly qualified professionals have been hired and no compromises have been made on quality.</p>\r\n'),(11,'facilities','<p style=\"text-align: justify;\">\r\n	<span style=\"font-size:14px;\">A well furnished hotel, we are known for our efficient hospitality services. Located in the centre of Jaipur, we offer the advantage of being easily accessible from various parts of Jaipur. Our well furnished hotel rooms have plush interiors and various facilities that make you feel completely at home. Our hotel offers a range of services that include hotel services, accommodation facility, tour package planning, car rental services, online booking, Wi- Fi facility, Internet facility and reception services etc. We are also empowered with our experienced and well mannered hospitality staff that provides efficient services to our guests. Our hotel staff work together to render best services that give our tourists 100% customer satisfaction to the clients.</span></p>\r\n<div>\r\n	&nbsp;</div>\r\n<ul>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Air Conditioner in Every Room</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">LCD in Super Deluxe and Luxury Suite Rooms</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Bathroom with Shower, Western Style Toilets and all modern facilities</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Telephone</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Coffee tables</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Spacious cupboards</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">24 hours running hot and cold water</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Colour TV with international channels</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Work Desks</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Private Balconies</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">An extra bed for children</span></li>\r\n</ul>\r\n<div>\r\n	<span style=\"font-size:16px;\"><strong>Services</strong></span></div>\r\n<div>\r\n	&nbsp;</div>\r\n<ul>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Multi-Cuisine Kitchen with Room Service</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Pick and Drop from Railway Station/Airport/Bus Stand</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Complimentary Wi-Fi</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Fruit Basket and Welcome Drink</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Flower Arrangement &amp; Cake on request</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Travel Desk</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Doctor on Call</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Taxi on Call</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">Laundry Services</span></li>\r\n	<li style=\"text-align:left;\">\r\n		<span style=\"font-size:14px;\">All Major Credit Cards Accepted</span></li>\r\n</ul>\r\n'),(13,'contactus','<p>\r\n	<strong>Hotel Welcome</strong></p>\r\n<p>\r\n	Mr. L.S. Rathore</p>\r\n<p>\r\n	Ranthambore Road, Sawai Madhopur,</p>\r\n<p>\r\n	Rajasthan - India</p>\r\n<p>\r\n	Phone :-&nbsp;07462-223129,&nbsp;08233182544</p>\r\n');
/*!40000 ALTER TABLE `text_change` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `travel`
--

DROP TABLE IF EXISTS `travel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `travel` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `package` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `photo2` varchar(1000) NOT NULL,
  `photo3` varchar(1000) NOT NULL,
  `photo4` varchar(1000) NOT NULL,
  `duration` varchar(500) NOT NULL,
  `destination` mediumtext NOT NULL,
  `description` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `travel`
--

LOCK TABLES `travel` WRITE;
/*!40000 ALTER TABLE `travel` DISABLE KEYS */;
INSERT INTO `travel` (`id`, `package`, `photo`, `photo2`, `photo3`, `photo4`, `duration`, `destination`, `description`) VALUES (21,'Jaipur Tour','keio-plaxa-hotel-tokyo.jpg','hotels-4.jpg','hotelroom.jpg','','','','<ul>\r\n	<li>\r\n		Executive Rooms Are Designed With More Floor Area To Make The Stay More Comfortable.</li>\r\n	<li>\r\n		Attached Wash Rooms With Running Hot &amp; Cold Water (24X7)</li>\r\n	<li>\r\n		LCD&rsquo;S With D2h Connection (Mega Plans)</li>\r\n	<li>\r\n		High Speed WIFI</li>\r\n	<li>\r\n		Complementary Guest Stationary And Personal Toiletry</li>\r\n	<li>\r\n		Sleepers</li>\r\n	<li>\r\n		Rs. 999/- Only</li>\r\n	<li>\r\n		All taxes are exclude</li>\r\n</ul>\r\n\r\n');
/*!40000 ALTER TABLE `travel` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `zone`
--

DROP TABLE IF EXISTS `zone`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `zone` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `package` varchar(500) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `tour` varchar(500) NOT NULL,
  `tour1` varchar(500) NOT NULL,
  `tour2` varchar(500) NOT NULL,
  `tour3` varchar(500) NOT NULL,
  `description` varchar(50000) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `zone`
--

LOCK TABLES `zone` WRITE;
/*!40000 ALTER TABLE `zone` DISABLE KEYS */;
INSERT INTO `zone` (`id`, `package`, `photo`, `tour`, `tour1`, `tour2`, `tour3`, `description`) VALUES (6,'f','itours.jpg','Mauritius Tour','Singapore Tour','Thailand Tour','Malaysia Tour',''),(8,'q','ctours.jpg','Delhi Tour','Agra Tour','Ahmedabad City Tour','Bengaluru City Tour',''),(9,'e','rfest.jpg','Camel Festival Bikaner','Gangaur Festival Jaipur','Desert Festival Jaisalmer','Elephant Festival Jaipur',''),(10,'a','ptours.jpg','Gangaur Festival Jaipur','Desert Festival Jaisalmer','Elephant Festival Jaipur','Camel Festival Bikaner','');
/*!40000 ALTER TABLE `zone` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'rajasxsw_welcome'
--

--
-- Dumping routines for database 'rajasxsw_welcome'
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
