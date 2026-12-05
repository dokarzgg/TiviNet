-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: tivi_internet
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
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `articles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` varchar(300) DEFAULT NULL,
  `content` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_user_id_foreign` (`user_id`),
  KEY `articles_status_index` (`status`),
  KEY `articles_published_at_index` (`published_at`),
  CONSTRAINT `articles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,1,'Cara Memilih Kecepatan WiFi yang Sesuai untuk Rumah dan Kos','cara-memilih-kecepatan-wifi-yang-sesuai-untuk-rumah-dan-kos','Panduan menentukan paket 10 Mbps hingga 100 Mbps berdasarkan jumlah perangkat dan aktivitas harian keluarga.','Memilih kecepatan internet sering kali membingungkan karena kebutuhan setiap rumah berbeda. Jika koneksi hanya dipakai 1 sampai 3 perangkat untuk browsing, chat, dan belajar online, paket 10 sampai 20 Mbps sudah cukup nyaman.\n\nUntuk keluarga dengan 5 hingga 8 perangkat yang aktif bersamaan (video call kerja, sekolah daring, dan streaming Full HD), kecepatan 30 sampai 50 Mbps membantu koneksi tetap lancar tanpa saling berebut bandwidth.\n\nSementara itu, rumah besar, konten kreator, atau penghobi game online disarankan memilih paket 100 hingga 150 Mbps agar unduhan besar dan live streaming tetap stabil sepanjang hari.','articles/artikel-1.png','publish','2026-11-22 17:25:39','2026-12-04 17:25:39','2026-12-04 17:25:39'),(2,1,'5 Posisi Terbaik Meletakkan Router WiFi agar Sinyal Merata','5-posisi-terbaik-meletakkan-router-wifi-agar-sinyal-merata','Penempatan router di titik tengah ruangan dan jauh dari halangan logam membantu jangkauan WiFi lebih optimal.','Kualitas sinyal WiFi di dalam rumah sangat dipengaruhi posisi router. Banyak pengguna meletakkan router di sudut rumah atau di dalam lemari tertutup sehingga sinyal melemah di kamar lain.\n\n1. Letakkan router di bagian tengah rumah dan di posisi agak tinggi (sekitar 1 sampai 1,5 meter).\n2. Hindari menaruh router di balik dinding beton tebal, cermin, atau dekat perangkat elektronik seperti microwave.\n3. Pastikan antena mengarah tegak atau sedikit menyilang untuk jangkauan ruangan bertingkat.\n\nJika rumah memiliki dua lantai atau area luas, konsultasikan dengan tim teknis kami saat survei pemasangan.','articles/artikel-2.png','publish','2026-11-27 17:25:39','2026-12-04 17:25:39','2026-12-04 17:25:39'),(3,1,'Perbedaan Band 2.4 GHz dan 5 GHz pada Router WiFi Modern','perbedaan-band-24-ghz-dan-5-ghz-pada-router-wifi-modern','Kenali fungsi masing-masing frekuensi agar penggunaan smartphone, laptop, dan smart TV semakin maksimal.','Router dual-band umumnya memancarkan dua nama jaringan sekaligus: 2.4 GHz dan 5 GHz. Keduanya memiliki karakter berbeda yang saling melengkapi.\n\nFrekuensi 2.4 GHz memiliki jangkauan lebih jauh dan lebih kuat menembus tembok, cocok untuk perangkat di kamar yang agak jauh atau perangkat smart home.\n\nSedangkan frekuensi 5 GHz menawarkan kecepatan lebih tinggi dan minim gangguan interferensi untuk jarak dekat hingga sedang, ideal untuk rapat online, bermain game, dan streaming 4K.','articles/artikel-3.png','publish','2026-12-01 17:25:39','2026-12-04 17:25:39','2026-12-04 17:25:39'),(4,1,'Persiapan Sebelum Teknisi Datang Memasang WiFi Baru','persiapan-sebelum-teknisi-datang-memasang-wifi-baru','Catatan singkat lokasi penempatan router dan sumber listrik sebelum jadwal instalasi dimulai.','Artikel draft ini berisi panduan persiapan pelanggan sebelum teknisi tiba di lokasi: penentuan titik colokan listrik terdekat, jalur kabel yang aman, serta penentuan nama SSID dan kata sandi WiFi yang mudah diingat penghuni rumah.','articles/artikel-4.png','draft',NULL,'2026-12-04 17:25:39','2026-12-04 17:25:39');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
-- Table structure for table `company_profiles`
--

DROP TABLE IF EXISTS `company_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `short_name` varchar(50) NOT NULL DEFAULT 'Tivi',
  `tagline` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `vision` text NOT NULL,
  `mission` text NOT NULL,
  `address` text NOT NULL,
  `maps_url` varchar(500) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `whatsapp` varchar(30) NOT NULL,
  `whatsapp_display` varchar(30) NOT NULL,
  `email` varchar(255) NOT NULL,
  `hours` varchar(120) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `tiktok` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_profiles`
--

LOCK TABLES `company_profiles` WRITE;
/*!40000 ALTER TABLE `company_profiles` DISABLE KEYS */;
INSERT INTO `company_profiles` VALUES (1,'Tivi Internet','Tivi','Internet WiFi cepat, stabil, dan terjangkau untuk rumah & usaha Anda','Tivi Internet (Tivinet) adalah penyedia layanan internet yang menghadirkan koneksi WiFi cepat, stabil, dan terjangkau untuk rumah tangga, kos-kosan, pelaku usaha, hingga perkantoran.','Menjadi penyedia layanan internet yang dipercaya masyarakat dan pelaku usaha, dengan koneksi yang cepat, stabil, dan terjangkau.','Menyediakan paket internet WiFi yang beragam sesuai kebutuhan pelanggan.\nMenjaga kualitas koneksi yang stabil dan dapat diandalkan.\nMemberikan pemasangan dan layanan bantuan yang cepat dan ramah.\nMempermudah pendaftaran melalui website dan WhatsApp.','Universitas Pamulang (Unpam), Tangerang Selatan, Banten','https://maps.google.com/maps?vet=10CAAQoqAOahcKEwjAsbOlwrGXAxUAAAAAHQAAAAAQEw..i&sca_esv=01b898ab40a2c957&udm&fvr=1&pvq=CgsvZy8xMjBqeDBwOSILCgV1bnBhbRACGAM&lqi=CgV1bnBhbUiphbiIiICAgAhaERAAGAAiBXVucGFtKgQIAhAAkgEScHJpdmF0ZV91bml2ZXJzaXR5mgEkQ2hkRFNVaE5NRzluUzBWSlEwRm5TVU14ZEVvdFREUkJSUkFC-gEFCKYBEEg&cs=1&um=1&ie=UTF-8&fb=1&gl=id&sa=X&ftid=0x2e69ef77956ae9a9:0x68c63c11c8d2c0e9','0822748399','62822748399','0822748399','info@tivi.example','Setiap hari, 08.00 – 21.00 WIB',NULL,'https://instagram.com/tivinet.id','https://facebook.com/tivinet.id',NULL,NULL,'2026-12-04 17:25:39','2026-12-04 17:25:39');
/*!40000 ALTER TABLE `company_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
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
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `galleries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `category` varchar(80) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galleries`
--

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
INSERT INTO `galleries` VALUES (1,'Instalasi Router WiFi Rumahan','Instalasi','Pemasangan router dan perapihan jalur kabel di ruang keluarga pelanggan.','galleries/galeri-1.png','2026-12-04 17:25:39','2026-12-04 17:25:39'),(2,'Penarikan Kabel Fiber Optik','Infrastruktur','Distribusi jalur kabel fiber optik dari tiang ODP menuju titik masuk bangunan.','galleries/galeri-2.png','2026-12-04 17:25:39','2026-12-04 17:25:39'),(3,'Pengujian Kecepatan Koneksi','Quality Check','Pengecekan kecepatan unduh, unggah, dan latensi setelah perangkat aktif.','galleries/galeri-3.png','2026-12-04 17:25:39','2026-12-04 17:25:39'),(4,'Perangkat ONT Dual-Band','Perangkat','Konfigurasi SSID 2.4 GHz dan 5 GHz untuk cakupan sinyal ruangan.','galleries/galeri-4.png','2026-12-04 17:25:39','2026-12-04 17:25:39'),(5,'Dukungan Koneksi Area UMKM','Bisnis & UMKM','Pemasangan jaringan WiFi stabil untuk kasir online dan tamu kafe.','galleries/galeri-5.png','2026-12-04 17:25:39','2026-12-04 17:25:39'),(6,'Pemeliharaan Berkala Jaringan','Maintenance','Pemeriksaan redaman sinyal optik agar koneksi pelanggan tetap stabil.','galleries/galeri-6.png','2026-12-04 17:25:39','2026-12-04 17:25:39');
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `installation_requests`
--

DROP TABLE IF EXISTS `installation_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `installation_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text NOT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'baru',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `installation_requests_product_id_foreign` (`product_id`),
  CONSTRAINT `installation_requests_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `installation_requests`
--

LOCK TABLES `installation_requests` WRITE;
/*!40000 ALTER TABLE `installation_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `installation_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_08_000001_create_products_table',1),(5,'2026_10_08_000002_create_contact_messages_table',1),(6,'2026_10_08_000003_create_installation_requests_table',1),(7,'2026_12_01_000001_add_is_admin_to_users_table',1),(8,'2026_12_01_000002_add_image_and_status_to_products_table',1),(9,'2026_12_01_000003_create_company_profiles_table',1),(10,'2026_12_01_000004_create_articles_table',1),(11,'2026_12_01_000005_create_galleries_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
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
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `speed_mbps` int(10) unsigned NOT NULL,
  `price` int(10) unsigned NOT NULL,
  `summary` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `icon` varchar(255) NOT NULL DEFAULT 'bi-wifi',
  `image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_popular` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_index` (`category`),
  KEY `products_speed_mbps_index` (`speed_mbps`),
  KEY `products_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Tivi Lite','tivi-lite-10-mbps','rumahan',10,150000,'Paket hemat untuk browsing, chat, dan media sosial.','Pilihan paling terjangkau untuk penghuni kos atau keluarga kecil yang membutuhkan internet harian untuk chatting, media sosial, dan menonton video dengan kualitas standar.','[\"Cocok untuk 1\\u20133 perangkat\",\"Nyaman untuk browsing & chat\",\"Streaming video kualitas SD\\u2013HD\",\"Instalasi cepat oleh teknisi\",\"Kuota tanpa batas (unlimited)\"]','bi-wifi',NULL,1,0,'aktif','2026-12-04 17:25:39','2026-12-04 17:25:39'),(2,'Tivi Basic','tivi-basic-20-mbps','rumahan',20,185000,'Kecepatan seimbang untuk kebutuhan keluarga kecil.','Paket dengan kecepatan seimbang untuk keluarga kecil: belajar online, bekerja dari rumah ringan, serta hiburan streaming di beberapa perangkat sekaligus.','[\"Cocok untuk 3\\u20135 perangkat\",\"Mendukung belajar online\",\"Streaming video HD lancar\",\"Instalasi cepat oleh teknisi\",\"Kuota tanpa batas (unlimited)\"]','bi-wifi',NULL,0,0,'aktif','2026-12-04 17:25:39','2026-12-04 17:25:39'),(3,'Tivi Home','tivi-home-30-mbps','rumahan',30,225000,'Pilihan nyaman untuk rumah dengan banyak pengguna.','Cocok untuk rumah dengan beberapa pengguna aktif. Video call, unduh berkas, dan streaming dapat berjalan bersamaan tanpa saling mengganggu.','[\"Cocok untuk 4\\u20136 perangkat\",\"Video call lancar\",\"Streaming HD di beberapa layar\",\"Instalasi cepat oleh teknisi\",\"Kuota tanpa batas (unlimited)\"]','bi-wifi',NULL,1,0,'aktif','2026-12-04 17:25:39','2026-12-04 17:25:39'),(4,'Tivi Plus','tivi-plus-50-mbps','rumahan',50,275000,'Paket terlaris untuk keluarga dan pekerja dari rumah.','Paket favorit pelanggan kami. Kecepatan yang lega untuk bekerja dari rumah, sekolah daring, dan hiburan keluarga secara bersamaan.','[\"Cocok untuk 5\\u20138 perangkat\",\"Ideal untuk WFH & sekolah daring\",\"Streaming Full HD stabil\",\"Instalasi cepat oleh teknisi\",\"Kuota tanpa batas (unlimited)\"]','bi-wifi',NULL,1,1,'aktif','2026-12-04 17:25:39','2026-12-04 17:25:39'),(5,'Tivi Family','tivi-family-75-mbps','rumahan',75,335000,'Internet lega untuk keluarga besar dan banyak perangkat.','Dirancang untuk keluarga besar dengan banyak perangkat pintar, TV streaming, dan kebutuhan unduh yang tinggi.','[\"Cocok untuk 8\\u201310 perangkat\",\"Mendukung perangkat smart home\",\"Streaming 4K di satu layar\",\"Instalasi cepat oleh teknisi\",\"Kuota tanpa batas (unlimited)\"]','bi-wifi',NULL,0,0,'aktif','2026-12-04 17:25:39','2026-12-04 17:25:39'),(6,'Tivi Stream','tivi-stream-100-mbps','streaming-gaming',100,399000,'Streaming 4K dan unduhan besar tanpa buffering.','Untuk pecinta film dan konten digital. Nikmati streaming resolusi tinggi di beberapa layar dan unduh berkas besar dalam waktu singkat.','[\"Cocok untuk 10\\u201312 perangkat\",\"Streaming 4K lancar\",\"Unduh berkas besar lebih cepat\",\"Instalasi cepat oleh teknisi\",\"Kuota tanpa batas (unlimited)\"]','bi-wifi',NULL,1,0,'aktif','2026-12-04 17:25:39','2026-12-04 17:25:39'),(7,'Tivi Gamer','tivi-gamer-150-mbps','streaming-gaming',150,499000,'Koneksi responsif untuk game online dan live streaming.','Koneksi stabil dengan respons cepat untuk gamer dan kreator konten yang melakukan live streaming serta unggah video berukuran besar.','[\"Cocok untuk 12\\u201315 perangkat\",\"Stabil untuk game online\",\"Nyaman untuk live streaming\",\"Instalasi cepat oleh teknisi\",\"Kuota tanpa batas (unlimited)\"]','bi-wifi',NULL,0,0,'aktif','2026-12-04 17:25:39','2026-12-04 17:25:39'),(8,'Tivi Pro','tivi-pro-200-mbps','bisnis',200,599000,'Untuk usaha kecil, kafe, dan kantor dengan banyak pengguna.','Solusi untuk UMKM, kafe, dan kantor kecil yang membutuhkan koneksi andal bagi karyawan dan pelanggan.','[\"Cocok untuk 15\\u201320 perangkat\",\"Andal untuk kafe & kantor kecil\",\"Mendukung kasir & CCTV online\",\"Instalasi cepat oleh teknisi\",\"Kuota tanpa batas (unlimited)\"]','bi-wifi',NULL,1,0,'aktif','2026-12-04 17:25:39','2026-12-04 17:25:39'),(9,'Tivi Business','tivi-business-300-mbps','bisnis',300,849000,'Kapasitas besar untuk kantor, toko, dan tempat usaha.','Kapasitas besar untuk tempat usaha yang ramai: rapat daring, pencadangan data ke cloud, dan operasional harian tanpa hambatan.','[\"Cocok untuk 20\\u201330 perangkat\",\"Rapat daring berkualitas\",\"Backup data cloud lebih cepat\",\"Instalasi cepat oleh teknisi\",\"Kuota tanpa batas (unlimited)\"]','bi-wifi',NULL,0,0,'aktif','2026-12-04 17:25:39','2026-12-04 17:25:39'),(10,'Tivi Ultra','tivi-ultra-500-mbps','bisnis',500,1299000,'Performa tertinggi untuk bisnis dengan kebutuhan besar.','Paket tertinggi kami untuk perusahaan dan tempat usaha dengan lalu lintas data besar serta banyak pengguna aktif sekaligus.','[\"Cocok untuk 30+ perangkat\",\"Performa tinggi untuk operasional besar\",\"Prioritas penanganan pelanggan\",\"Instalasi cepat oleh teknisi\",\"Kuota tanpa batas (unlimited)\"]','bi-wifi',NULL,0,0,'aktif','2026-12-04 17:25:39','2026-12-04 17:25:39');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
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
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator Tivinet','admin@example.com','2026-12-04 17:25:38','$2y$12$JrstvqaxBFVcxn8p5oITjuGSeBPDEmh9TSKBbsRHNfZolRXaBD6GK',1,NULL,'2026-12-04 17:25:39','2026-12-04 17:25:39');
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

-- Dump completed on 2026-12-05  0:25:52
