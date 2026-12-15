/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.20-11.8.9-MariaDB, for debian-linux-gnu (aarch64)
--
-- Host: localhost    Database: db_amien_sound_crm
-- ------------------------------------------------------
-- Server version	11.8.9-MariaDB-0+deb13u1 from Debian

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `actor_type` varchar(20) NOT NULL DEFAULT 'system',
  `actor_id` int(10) unsigned DEFAULT NULL,
  `actor_name` varchar(120) NOT NULL DEFAULT 'System',
  `actor_role` varchar(20) NOT NULL DEFAULT 'system',
  `module` varchar(50) NOT NULL,
  `action` varchar(50) NOT NULL,
  `target_table` varchar(60) DEFAULT NULL,
  `target_id` int(10) unsigned DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `changes_json` text DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL DEFAULT '127.0.0.1',
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `module_created_at` (`module`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES
(1,'system',NULL,'Sistem','system','sistem','seed_init','profil_toko',1,'Inisialisasi data awal E-CRM Toko Pancing Amien Sound.',NULL,'127.0.0.1','CLI Seeder','2026-12-15 09:20:06');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `complaint_replies`
--

DROP TABLE IF EXISTS `complaint_replies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaint_replies` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `complaint_id` int(10) unsigned NOT NULL,
  `sender_type` enum('member','staff') NOT NULL DEFAULT 'member',
  `sender_id` int(10) unsigned DEFAULT NULL,
  `sender_name` varchar(120) NOT NULL DEFAULT 'Pelanggan',
  `pesan` text NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaint_id` (`complaint_id`),
  CONSTRAINT `complaint_replies_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complaint_replies`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `complaint_replies` WRITE;
/*!40000 ALTER TABLE `complaint_replies` DISABLE KEYS */;
INSERT INTO `complaint_replies` VALUES
(1,1,'member',3,'Dika Mahendra','Halo admin, mohon cek apakah paket joran sudah termasuk sarung kain pelindungnya.','2026-12-15 04:20:07'),
(2,1,'staff',3,'Sari CS & Sales','Sudah termasuk sarung joran original ya Kak Dika, tim gudang kami sedang menyiapkan.','2026-12-15 06:20:07'),
(3,2,'staff',3,'Sari CS & Sales','Packing paralon sudah ditambahkan tanpa biaya tambahan dan paket telah dikirim.','2026-12-13 09:20:07');
/*!40000 ALTER TABLE `complaint_replies` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `complaints`
--

DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaints` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_tiket` varchar(40) NOT NULL,
  `member_id` int(10) unsigned DEFAULT NULL,
  `pesanan_id` int(10) unsigned DEFAULT NULL,
  `assigned_to` int(10) unsigned DEFAULT NULL,
  `merged_into_id` int(10) unsigned DEFAULT NULL,
  `channel` enum('portal','whatsapp','instagram','email','live_chat','toko') NOT NULL DEFAULT 'portal',
  `pelapor_nama` varchar(120) NOT NULL DEFAULT 'Pelanggan',
  `pelapor_email` varchar(150) DEFAULT NULL,
  `pelapor_hp` varchar(40) DEFAULT NULL,
  `pelapor_sosmed` varchar(100) DEFAULT NULL,
  `kategori_masalah` varchar(80) NOT NULL DEFAULT 'Produk & Perlengkapan',
  `judul` varchar(180) NOT NULL,
  `deskripsi` text NOT NULL,
  `prioritas` enum('normal','tinggi','mendesak') NOT NULL DEFAULT 'normal',
  `status` enum('terbuka','diproses','selesai') NOT NULL DEFAULT 'terbuka',
  `resolved_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nomor_tiket` (`nomor_tiket`),
  KEY `complaints_pesanan_id_foreign` (`pesanan_id`),
  KEY `complaints_assigned_to_foreign` (`assigned_to`),
  KEY `member_id_status` (`member_id`,`status`),
  CONSTRAINT `complaints_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `complaints_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `complaints_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complaints`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `complaints` WRITE;
/*!40000 ALTER TABLE `complaints` DISABLE KEYS */;
INSERT INTO `complaints` VALUES
(1,'TKT-AS-0001',3,NULL,3,NULL,'portal','Dika Mahendra','dika@member.local','081367910003',NULL,'Produk & Perlengkapan','Konfirmasi kelengkapan ujung joran spinning','Halo admin, mohon cek apakah paket joran sudah termasuk sarung kain pelindungnya.','normal','diproses',NULL,'2026-12-15 04:20:07','2026-12-15 09:20:06'),
(2,'TKT-AS-0002',2,NULL,3,NULL,'whatsapp','Rizky Pratama','rizky@member.local','081367910002','@rizky_angler','Pengiriman & Packing','Minta tambah pipa paralon packing joran','Pesan lewat WA supaya pengiriman luar kota memakai selongsong pengaman.','tinggi','selesai','2026-12-13 09:20:07','2026-12-12 09:20:07','2026-12-13 09:20:07');
/*!40000 ALTER TABLE `complaints` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `customer_interactions`
--

DROP TABLE IF EXISTS `customer_interactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_interactions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `member_id` int(10) unsigned NOT NULL,
  `staff_id` int(10) unsigned DEFAULT NULL,
  `channel` enum('web','whatsapp','instagram','email','telepon','toko') NOT NULL DEFAULT 'toko',
  `interaction_type` enum('chat','komplain','janji','follow_up','penawaran','pembayaran') NOT NULL DEFAULT 'chat',
  `ringkasan` text NOT NULL,
  `hasil_komitmen` varchar(255) DEFAULT NULL,
  `follow_up_at` datetime DEFAULT NULL,
  `status_tindak_lanjut` enum('perlu_tindak_lanjut','dalam_proses','selesai') NOT NULL DEFAULT 'perlu_tindak_lanjut',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_interactions_staff_id_foreign` (`staff_id`),
  KEY `member_id_created_at` (`member_id`,`created_at`),
  CONSTRAINT `customer_interactions_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `customer_interactions_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_interactions`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `customer_interactions` WRITE;
/*!40000 ALTER TABLE `customer_interactions` DISABLE KEYS */;
INSERT INTO `customer_interactions` VALUES
(1,1,3,'whatsapp','penawaran','Menginfokan restock Essen Oplosan Amis Wangi dan promo CHAMP15 khusus member VIP.','Pelanggan berminat checkout minggu ini','2026-12-17 09:20:07','dalam_proses','2026-12-14 09:20:07','2026-12-15 09:20:06'),
(2,3,3,'instagram','janji','Dika menanyakan paket Joran Carbon 180cm + Tas Pancing via DM IG.','Dijanjikan kirim foto detail & stok sore ini','2026-12-16 09:20:07','perlu_tindak_lanjut','2026-12-15 03:20:07','2026-12-15 09:20:06');
/*!40000 ALTER TABLE `customer_interactions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `email_logs`
--

DROP TABLE IF EXISTS `email_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `email_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `member_id` int(10) unsigned DEFAULT NULL,
  `automation_type` varchar(50) NOT NULL DEFAULT 'manual_broadcast',
  `recipient_email` varchar(150) NOT NULL,
  `recipient_name` varchar(120) NOT NULL DEFAULT 'Pelanggan',
  `subject` varchar(180) NOT NULL,
  `body_preview` varchar(255) DEFAULT NULL,
  `body_html` longtext NOT NULL,
  `delivery_mode` enum('smtp','outbox_preview','outbox_only') NOT NULL DEFAULT 'outbox_preview',
  `status` enum('sent','logged','failed') NOT NULL DEFAULT 'logged',
  `error_message` text DEFAULT NULL,
  `triggered_by` int(10) unsigned DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_logs_member_id_foreign` (`member_id`),
  KEY `email_logs_triggered_by_foreign` (`triggered_by`),
  KEY `automation_type_created_at` (`automation_type`,`created_at`),
  CONSTRAINT `email_logs_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `email_logs_triggered_by_foreign` FOREIGN KEY (`triggered_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email_logs`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `email_logs` WRITE;
/*!40000 ALTER TABLE `email_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `email_logs` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `keranjang_aktif`
--

DROP TABLE IF EXISTS `keranjang_aktif`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `keranjang_aktif` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `member_id` int(10) unsigned NOT NULL,
  `cart_json` longtext NOT NULL,
  `jumlah_item` int(10) unsigned NOT NULL DEFAULT 0,
  `subtotal` int(10) unsigned NOT NULL DEFAULT 0,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `member_id` (`member_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `keranjang_aktif`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `keranjang_aktif` WRITE;
/*!40000 ALTER TABLE `keranjang_aktif` DISABLE KEYS */;
INSERT INTO `keranjang_aktif` VALUES
(1,3,'[{\"id\":1,\"nmproduk\":\"Joran Carbon Spinning 180cm\",\"harga\":265000,\"qty\":1,\"jumlah\":265000,\"gambar\":\"joran-carbon.svg\"},{\"id\":5,\"nmproduk\":\"Essen Oplosan Amis Wangi 30ml\",\"harga\":55000,\"qty\":1,\"jumlah\":55000,\"gambar\":\"essen-galatama.svg\"}]',2,320000,'2026-12-15 07:20:07');
/*!40000 ALTER TABLE `keranjang_aktif` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `kupon`
--

DROP TABLE IF EXISTS `kupon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kupon` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(30) DEFAULT NULL,
  `judul` varchar(120) DEFAULT '',
  `deskripsi` varchar(255) DEFAULT NULL,
  `jenis` varchar(15) DEFAULT NULL,
  `nilai` int(11) NOT NULL DEFAULT 0,
  `maks_diskon` int(11) DEFAULT 0,
  `min_belanja` int(11) NOT NULL DEFAULT 0,
  `kuota` int(11) DEFAULT 0,
  `target_segment` enum('all','non_member','champions','loyal','potential','at_risk','lost') DEFAULT 'all',
  `mulai_tanggal` date DEFAULT NULL,
  `sampai_tanggal` date DEFAULT NULL,
  `aktif` char(1) NOT NULL DEFAULT 'Y',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kupon`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `kupon` WRITE;
/*!40000 ALTER TABLE `kupon` DISABLE KEYS */;
INSERT INTO `kupon` VALUES
(1,'NONMEMBER2K','Voucher Hemat Pembeli Baru & Non-Member','Potongan ringan Rp 2.000 untuk pembeli non-member kasir atau transaksi pertama.','nominal',2000,2000,20000,0,'non_member','2026-12-08','2027-06-13','Y','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(2,'STRIKE10','Promo Umum Strike Hemat 10%','Diskon 10% (maks. Rp 25.000) untuk semua pelanggan dengan minimal belanja Rp 75.000.','persen',10,25000,75000,0,'all','2026-12-08','2027-06-13','Y','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(3,'CHAMP15','Voucher Eksklusif Champions 15%','Apresiasi khusus member segmen Champions, diskon 15% hingga Rp 50.000.','persen',15,50000,100000,0,'champions','2026-12-08','2027-06-13','Y','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(4,'LOYAL12','Bonus Loyal Customers 12%','Potongan 12% khusus member Loyal untuk pembelian alat pancing & essen.','persen',12,35000,80000,0,'loyal','2026-12-08','2027-06-13','Y','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(5,'POTEN10K','Voucher Potential Loyalist Rp 10.000','Potongan langsung Rp 10.000 agar makin rutin berbelanja perlengkapan pancing.','nominal',10000,10000,60000,0,'potential','2026-12-08','2027-06-13','Y','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(6,'WINBACK15K','Promo Kangen Mancing (At Risk)','Potongan Rp 15.000 khusus pelanggan yang sudah lama belum kembali berbelanja.','nominal',15000,15000,50000,0,'at_risk','2026-12-08','2027-06-13','Y','2026-12-15 09:20:06','2026-12-15 09:20:06');
/*!40000 ALTER TABLE `kupon` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `members`
--

DROP TABLE IF EXISTS `members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `members` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(60) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `alamat` text DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `poin` int(11) DEFAULT 0,
  `kategori_pelanggan` enum('Baru','Loyal','VIP') DEFAULT 'Baru',
  `pipeline_stage` enum('prospek','negosiasi','deal','loyal') DEFAULT 'prospek',
  `pipeline_notes` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `uq_members_username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `members`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `members` WRITE;
/*!40000 ALTER TABLE `members` DISABLE KEYS */;
INSERT INTO `members` VALUES
(1,'Salsa Nabila','salsa','salsa@member.local','081367910001','Jl. Pemancingan Raya No. 12','1998-12-15','$2y$12$4Ev4/j/uByqcuJG4SB6HPeVPCjKZU1uE9.k1D7kWsqsxzJyYlTrou','2026-12-05 09:20:07','2026-12-15 09:20:06',225,'VIP','loyal','Pemancing galatama rutin, prioritas info restock essen.'),
(2,'Rizky Pratama','rizky','rizky@member.local','081367910002','Jl. Kolam Galatama Blok B4','1995-05-14','$2y$12$4Ev4/j/uByqcuJG4SB6HPeVPCjKZU1uE9.k1D7kWsqsxzJyYlTrou','2026-08-27 09:20:07','2026-12-15 09:20:06',110,'Loyal','deal','Tertarik upgrade reel baitcasting bulan ini.'),
(3,'Dika Mahendra','dika','dika@member.local','081367910003','Jl. Dermaga Baru No. 8','1999-08-22','$2y$12$4Ev4/j/uByqcuJG4SB6HPeVPCjKZU1uE9.k1D7kWsqsxzJyYlTrou','2026-12-10 09:20:07','2026-12-15 09:20:06',45,'Baru','negosiasi','Tanya paket joran spinning + tas pancing via WA.'),
(4,'Fajar Nugroho','fajar','fajar@member.local','081367910004','Jl. Sungai Indah No. 21','1993-11-03','$2y$12$4Ev4/j/uByqcuJG4SB6HPeVPCjKZU1uE9.k1D7kWsqsxzJyYlTrou','2026-09-11 09:20:07','2026-12-15 09:20:06',20,'Baru','prospek','Sudah >30 hari belum repeat order, target win-back.'),
(5,'Bagas Saputra','bagas','bagas@member.local','081367910005','Jl. Merdeka Selatan No. 5','1991-02-19','$2y$12$4Ev4/j/uByqcuJG4SB6HPeVPCjKZU1uE9.k1D7kWsqsxzJyYlTrou','2026-07-18 09:20:07','2026-12-15 09:20:06',8,'Baru','prospek','Pelanggan pasif, kirim promo WINBACK15K.');
/*!40000 ALTER TABLE `members` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2026-10-27-114313','App\\Database\\Migrations\\CreateProdukTable','default','App',1797301089,1),
(2,'2026-11-19-064610','App\\Database\\Migrations\\CreateUserTable','default','App',1797301090,1),
(3,'2026-12-08-000001','App\\Database\\Migrations\\CreateMembers','default','App',1797301090,1),
(4,'2026-12-08-000002','App\\Database\\Migrations\\CreatePesananTables','default','App',1797301090,1),
(5,'2026-12-13-000001','App\\Database\\Migrations\\UpgradeAmienSoundCrmSchema','default','App',1797301090,1),
(6,'2026-12-14-000001','App\\Database\\Migrations\\UpdateQrisImagePath','default','App',1797301090,1),
(7,'2026-12-14-000002','App\\Database\\Migrations\\AddNmidToProfilToko','default','App',1797301090,1),
(8,'2026-12-15-000001','App\\Database\\Migrations\\UpgradeAmienSoundEcrm','default','App',1797301090,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `notifikasi`
--

DROP TABLE IF EXISTS `notifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifikasi` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `recipient_role` varchar(20) NOT NULL DEFAULT 'admin',
  `recipient_id` int(10) unsigned DEFAULT NULL,
  `judul` varchar(140) NOT NULL,
  `pesan` varchar(255) NOT NULL,
  `link_url` varchar(255) NOT NULL DEFAULT '',
  `tipe` varchar(20) NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `recipient_role_recipient_id_is_read` (`recipient_role`,`recipient_id`,`is_read`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifikasi`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `notifikasi` WRITE;
/*!40000 ALTER TABLE `notifikasi` DISABLE KEYS */;
INSERT INTO `notifikasi` VALUES
(1,'admin',NULL,'Stok Menipis: Kail Carbon Chinu Ring No. 7 (Isi 12)','Tersisa 4 pcs (batas minimum 6 pcs). Segera lakukan restock.','admin/produk','warning',0,'2026-12-15 09:20:06'),
(2,'owner',NULL,'Stok Menipis: Senar PE Braided X8 100m (18lb)','Tersisa 3 pcs (batas minimum 5 pcs). Segera lakukan restock.','owner/produk','warning',0,'2026-12-15 09:20:06'),
(3,'cs',NULL,'Tiket Komplain Baru #TKT-AS-0001','Dika Mahendra melaporkan pertanyaan kelengkapan ring guide joran.','cs/komplain','warning',0,'2026-12-15 09:20:06'),
(4,'member',1,'Pesanan Sedang Dikirim','Pesanan terbaru Anda sedang diantar kurir. Klik Pesanan Diterima jika sudah sampai.','pesanan','info',0,'2026-12-15 09:20:06');
/*!40000 ALTER TABLE `notifikasi` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `omnichannel_messages`
--

DROP TABLE IF EXISTS `omnichannel_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `omnichannel_messages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `member_id` int(10) unsigned DEFAULT NULL,
  `session_key` varchar(64) DEFAULT NULL,
  `channel` enum('live_chat','contact_form','whatsapp','instagram','email') NOT NULL DEFAULT 'contact_form',
  `sender_name` varchar(120) NOT NULL,
  `sender_email` varchar(150) DEFAULT NULL,
  `sender_phone` varchar(40) DEFAULT NULL,
  `sender_handle` varchar(100) DEFAULT NULL,
  `subject` varchar(160) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('baru','dibaca','dibalas','tiket_komplain') NOT NULL DEFAULT 'baru',
  `reply_text` text DEFAULT NULL,
  `replied_by` int(10) unsigned DEFAULT NULL,
  `replied_at` datetime DEFAULT NULL,
  `converted_complaint_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `omnichannel_messages_member_id_foreign` (`member_id`),
  KEY `omnichannel_messages_replied_by_foreign` (`replied_by`),
  KEY `omnichannel_messages_converted_complaint_id_foreign` (`converted_complaint_id`),
  KEY `channel_status` (`channel`,`status`),
  KEY `session_key` (`session_key`),
  CONSTRAINT `omnichannel_messages_converted_complaint_id_foreign` FOREIGN KEY (`converted_complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `omnichannel_messages_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `omnichannel_messages_replied_by_foreign` FOREIGN KEY (`replied_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `omnichannel_messages`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `omnichannel_messages` WRITE;
/*!40000 ALTER TABLE `omnichannel_messages` DISABLE KEYS */;
INSERT INTO `omnichannel_messages` VALUES
(1,1,NULL,'whatsapp','Salsa Nabila','salsa@member.local','081367910001',NULL,'Stok Senar PE Braided X8','Kak, untuk senar PE 18lb apakah ready 3 roll buat lomba minggu depan?','baru',NULL,NULL,NULL,NULL,'2026-12-15 08:20:07','2026-12-15 09:20:06'),
(2,NULL,NULL,'instagram','Andi Pemancing',NULL,NULL,'@andi_mancing_asahan','Jam Buka Toko Akhir Pekan','Min hari Minggu pagi toko buka jam berapa? Mau ambil umpan sebelum berangkat mancing.','dibalas','Halo Kak Andi, setiap hari termasuk Minggu kami buka mulai jam 07.00 WIB ya!',3,'2026-12-15 05:20:07',NULL,'2026-12-15 03:20:07','2026-12-15 09:20:06');
/*!40000 ALTER TABLE `omnichannel_messages` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `pesanan`
--

DROP TABLE IF EXISTS `pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesanan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode_invoice` varchar(30) DEFAULT NULL,
  `member_id` int(10) unsigned DEFAULT NULL,
  `nama_pelanggan` varchar(120) DEFAULT NULL,
  `kupon_id` int(10) unsigned DEFAULT NULL,
  `channel` enum('online','kasir') DEFAULT 'online',
  `metode_pemenuhan` enum('pickup','antar') DEFAULT 'pickup',
  `kurir` varchar(100) DEFAULT NULL,
  `ongkir` int(11) DEFAULT 0,
  `alamat` text DEFAULT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `pembayaran` varchar(20) DEFAULT 'cod',
  `bank_tujuan` varchar(40) DEFAULT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `status_bayar` enum('unpaid','paid') DEFAULT 'unpaid',
  `status` varchar(30) NOT NULL,
  `catatan_tracking` varchar(255) DEFAULT NULL,
  `kode_kupon` varchar(30) DEFAULT NULL,
  `subtotal` int(11) NOT NULL DEFAULT 0,
  `diskon` int(11) NOT NULL DEFAULT 0,
  `poin_dipakai` int(11) NOT NULL DEFAULT 0,
  `total` int(11) NOT NULL DEFAULT 0,
  `poin_didapat` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `received_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pesanan_invoice` (`kode_invoice`),
  KEY `member_id` (`member_id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesanan`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `pesanan` WRITE;
/*!40000 ALTER TABLE `pesanan` DISABLE KEYS */;
INSERT INTO `pesanan` VALUES
(1,'AMS-20260807-001',1,'Salsa Nabila',NULL,'online','antar','Kurir Hemat Lokal (Estimasi 30–45 mnt)',5000,'Jl. Pemancingan Raya No. 12','Pesanan online','transfer','bca',NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.','STRIKE10',555000,25000,0,535000,53,'2026-08-07 09:20:07','2026-08-07 09:20:07','2026-08-07 09:20:07','2026-08-07 09:20:07'),
(2,'AMS-20260904-002',1,'Salsa Nabila',NULL,'online','pickup',NULL,0,'Ambil langsung di Toko Pancing Amien Sound','Pesanan online','qris',NULL,NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.',NULL,185000,0,0,185000,18,'2026-09-04 09:20:07','2026-09-04 09:20:07','2026-09-04 09:20:07','2026-09-04 09:20:07'),
(3,'AMS-20260928-003',1,'Salsa Nabila',NULL,'kasir','pickup',NULL,0,'Ambil langsung di Toko Pancing Amien Sound','Transaksi kasir langsung','cod',NULL,NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.',NULL,401000,0,0,401000,40,'2026-09-28 09:20:07','2026-09-28 09:20:07','2026-09-28 09:20:07','2026-09-28 09:20:07'),
(4,'AMS-20261024-004',1,'Salsa Nabila',NULL,'online','antar','Kurir Hemat Lokal (Estimasi 30–45 mnt)',5000,'Jl. Pemancingan Raya No. 12','Pesanan online','transfer','bri',NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.',NULL,345000,0,0,350000,35,'2026-10-24 09:20:07','2026-10-24 09:20:07','2026-10-24 09:20:07','2026-10-24 09:20:07'),
(5,'AMS-20261111-005',1,'Salsa Nabila',NULL,'online','pickup',NULL,0,'Ambil langsung di Toko Pancing Amien Sound','Pesanan online','qris',NULL,NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.',NULL,224000,0,0,224000,22,'2026-11-11 09:20:07','2026-11-11 09:20:07','2026-11-11 09:20:07','2026-11-11 09:20:07'),
(6,'AMS-20261127-006',1,'Salsa Nabila',NULL,'kasir','pickup',NULL,0,'Ambil langsung di Toko Pancing Amien Sound','Transaksi kasir langsung','cod',NULL,NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.',NULL,215000,0,0,215000,21,'2026-11-27 09:20:07','2026-11-27 09:20:07','2026-11-27 09:20:07','2026-11-27 09:20:07'),
(7,'AMS-20261207-007',1,'Salsa Nabila',NULL,'online','antar','Kurir Hemat Lokal (Estimasi 30–45 mnt)',5000,'Jl. Pemancingan Raya No. 12','Pesanan online','transfer','mandiri',NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.','CHAMP15',375000,45000,0,335000,33,'2026-12-07 09:20:07','2026-12-07 09:20:07','2026-12-07 09:20:07','2026-12-07 09:20:07'),
(8,'AMS-20261213-008',1,'Salsa Nabila',NULL,'online','antar','Kurir Hemat Lokal (Estimasi 30–45 mnt)',5000,'Jl. Pemancingan Raya No. 12','Pesanan online','qris',NULL,NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.',NULL,358000,0,0,363000,36,'2026-12-13 09:20:07','2026-12-13 09:20:07','2026-12-13 09:20:07','2026-12-13 09:20:07'),
(9,'AMS-20261215-009',1,'Salsa Nabila',NULL,'online','antar','Kurir Hemat Lokal (Estimasi 30–45 mnt)',5000,'Jl. Pemancingan Raya No. 12','Pesanan online','transfer','bca',NULL,'paid','Dikirim','Kurir sedang mengantar pesanan perlengkapan pancing ke alamat Anda.',NULL,140000,0,0,145000,14,'2026-12-15 09:20:07','2026-12-15 09:20:07',NULL,'2026-12-15 09:20:07'),
(10,'AMS-20260906-010',2,'Rizky Pratama',NULL,'online','antar','Kurir Hemat Lokal (Estimasi 30–45 mnt)',5000,'Jl. Kolam Galatama Blok B4','Pesanan online','transfer','bri',NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.',NULL,301000,0,0,306000,30,'2026-09-06 09:20:07','2026-09-06 09:20:07','2026-09-06 09:20:07','2026-09-06 09:20:07'),
(11,'AMS-20261008-011',2,'Rizky Pratama',NULL,'kasir','pickup',NULL,0,'Ambil langsung di Toko Pancing Amien Sound','Transaksi kasir langsung','cod',NULL,NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.',NULL,186000,0,0,186000,18,'2026-10-08 09:20:07','2026-10-08 09:20:07','2026-10-08 09:20:07','2026-10-08 09:20:07'),
(12,'AMS-20261103-012',2,'Rizky Pratama',NULL,'online','pickup',NULL,0,'Ambil langsung di Toko Pancing Amien Sound','Pesanan online','qris',NULL,NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.','LOYAL12',290000,20000,0,270000,27,'2026-11-03 09:20:07','2026-11-03 09:20:07','2026-11-03 09:20:07','2026-11-03 09:20:07'),
(13,'AMS-20261121-013',2,'Rizky Pratama',NULL,'online','antar','Kurir Hemat Lokal (Estimasi 30–45 mnt)',5000,'Jl. Kolam Galatama Blok B4','Pesanan online','transfer','bca',NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.',NULL,140000,0,0,145000,14,'2026-11-21 09:20:07','2026-11-21 09:20:07','2026-11-21 09:20:07','2026-11-21 09:20:07'),
(14,'AMS-20261205-014',2,'Rizky Pratama',NULL,'online','pickup',NULL,0,'Ambil langsung di Toko Pancing Amien Sound','Pesanan online','qris',NULL,NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.',NULL,140000,0,0,140000,14,'2026-12-05 09:20:07','2026-12-05 09:20:07','2026-12-05 09:20:07','2026-12-05 09:20:07'),
(15,'AMS-20261110-015',3,'Dika Mahendra',NULL,'online','pickup',NULL,0,'Ambil langsung di Toko Pancing Amien Sound','Pesanan online','cod',NULL,NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.','NONMEMBER2K',86000,2000,0,84000,8,'2026-11-10 09:20:07','2026-11-10 09:20:07','2026-11-10 09:20:07','2026-11-10 09:20:07'),
(16,'AMS-20261123-016',3,'Dika Mahendra',NULL,'online','antar','Kurir Hemat Lokal (Estimasi 30–45 mnt)',5000,'Jl. Dermaga Baru No. 8','Pesanan online','transfer','mandiri',NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.',NULL,123000,0,0,128000,12,'2026-11-23 09:20:07','2026-11-23 09:20:07','2026-11-23 09:20:07','2026-11-23 09:20:07'),
(17,'AMS-20261130-017',3,'Dika Mahendra',NULL,'kasir','pickup',NULL,0,'Ambil langsung di Toko Pancing Amien Sound','Transaksi kasir langsung','cod',NULL,NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.','POTEN10K',115000,10000,0,105000,10,'2026-11-30 09:20:07','2026-11-30 09:20:07','2026-11-30 09:20:07','2026-11-30 09:20:07'),
(18,'AMS-20260921-018',4,'Fajar Nugroho',NULL,'online','pickup',NULL,0,'Ambil langsung di Toko Pancing Amien Sound','Pesanan online','cod',NULL,NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.',NULL,265000,0,0,265000,26,'2026-09-21 09:20:07','2026-09-21 09:20:07','2026-09-21 09:20:07','2026-09-21 09:20:07'),
(19,'AMS-20261028-019',4,'Fajar Nugroho',NULL,'kasir','pickup',NULL,0,'Ambil langsung di Toko Pancing Amien Sound','Transaksi kasir langsung','cod',NULL,NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.',NULL,105000,0,0,105000,10,'2026-10-28 09:20:07','2026-10-28 09:20:07','2026-10-28 09:20:07','2026-10-28 09:20:07'),
(20,'AMS-20260822-020',5,'Bagas Saputra',NULL,'kasir','pickup',NULL,0,'Ambil langsung di Toko Pancing Amien Sound','Transaksi kasir langsung','cod',NULL,NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.',NULL,68000,0,0,68000,6,'2026-08-22 09:20:07','2026-08-22 09:20:07','2026-08-22 09:20:07','2026-08-22 09:20:07'),
(21,'AMS-20261212-021',NULL,'Pembeli Umum Kasir',NULL,'kasir','pickup',NULL,0,'Ambil langsung di Toko Pancing Amien Sound','Transaksi kasir langsung','cod',NULL,NULL,'paid','Selesai','Pesanan selesai diterima pelanggan.','NONMEMBER2K',65000,2000,0,63000,6,'2026-12-12 09:20:07','2026-12-12 09:20:07','2026-12-12 09:20:07','2026-12-12 09:20:07');
/*!40000 ALTER TABLE `pesanan` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `pesanan_item`
--

DROP TABLE IF EXISTS `pesanan_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesanan_item` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pesanan_id` int(10) unsigned NOT NULL,
  `produk_id` int(10) unsigned NOT NULL,
  `nmproduk` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL DEFAULT 0,
  `qty` int(11) NOT NULL DEFAULT 0,
  `subtotal_item` int(11) DEFAULT 0,
  `catatan_item` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pesanan_id` (`pesanan_id`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesanan_item`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `pesanan_item` WRITE;
/*!40000 ALTER TABLE `pesanan_item` DISABLE KEYS */;
INSERT INTO `pesanan_item` VALUES
(1,1,1,'Joran Carbon Spinning 180cm',265000,1,265000,'Galatama'),
(2,1,2,'Reel Spinning Power Handle 3000',290000,1,290000,'Galatama'),
(3,2,5,'Essen Oplosan Amis Wangi 30ml',55000,2,110000,'Galatama'),
(4,2,6,'Umpan Pelet Jitu Serbaguna 250gr',25000,3,75000,'Target Lele & Patin'),
(5,3,1,'Joran Carbon Spinning 180cm',265000,1,265000,'Galatama'),
(6,3,4,'Senar PE Braided X8 100m (18lb)',68000,2,136000,'Kolam'),
(7,4,2,'Reel Spinning Power Handle 3000',290000,1,290000,'Galatama'),
(8,4,5,'Essen Oplosan Amis Wangi 30ml',55000,1,55000,'Galatama'),
(9,5,8,'Kotak Pancing Tackle Box 2 Susun',85000,2,170000,'Pemula'),
(10,5,3,'Kail Carbon Chinu Ring No. 7 (Isi 12)',18000,3,54000,'Target Ikan Mas'),
(11,6,5,'Essen Oplosan Amis Wangi 30ml',55000,3,165000,'Galatama'),
(12,6,6,'Umpan Pelet Jitu Serbaguna 250gr',25000,2,50000,'Target Lele & Patin'),
(13,7,1,'Joran Carbon Spinning 180cm',265000,1,265000,'Galatama'),
(14,7,5,'Essen Oplosan Amis Wangi 30ml',55000,2,110000,'Galatama'),
(15,8,2,'Reel Spinning Power Handle 3000',290000,1,290000,'Galatama'),
(16,8,4,'Senar PE Braided X8 100m (18lb)',68000,1,68000,'Kolam'),
(17,9,5,'Essen Oplosan Amis Wangi 30ml',55000,2,110000,'Galatama'),
(18,9,7,'Pelampung Anti Badai Sensitif',15000,2,30000,'Harian'),
(19,10,1,'Joran Carbon Spinning 180cm',265000,1,265000,'Galatama'),
(20,10,3,'Kail Carbon Chinu Ring No. 7 (Isi 12)',18000,2,36000,'Target Ikan Mas'),
(21,11,4,'Senar PE Braided X8 100m (18lb)',68000,2,136000,'Kolam'),
(22,11,6,'Umpan Pelet Jitu Serbaguna 250gr',25000,2,50000,'Target Lele & Patin'),
(23,12,2,'Reel Spinning Power Handle 3000',290000,1,290000,'Galatama'),
(24,13,5,'Essen Oplosan Amis Wangi 30ml',55000,2,110000,'Galatama'),
(25,13,7,'Pelampung Anti Badai Sensitif',15000,2,30000,'Harian'),
(26,14,8,'Kotak Pancing Tackle Box 2 Susun',85000,1,85000,'Pemula'),
(27,14,5,'Essen Oplosan Amis Wangi 30ml',55000,1,55000,'Galatama'),
(28,15,6,'Umpan Pelet Jitu Serbaguna 250gr',25000,2,50000,'Target Lele & Patin'),
(29,15,3,'Kail Carbon Chinu Ring No. 7 (Isi 12)',18000,2,36000,'Target Ikan Mas'),
(30,16,4,'Senar PE Braided X8 100m (18lb)',68000,1,68000,'Kolam'),
(31,16,5,'Essen Oplosan Amis Wangi 30ml',55000,1,55000,'Galatama'),
(32,17,8,'Kotak Pancing Tackle Box 2 Susun',85000,1,85000,'Pemula'),
(33,17,7,'Pelampung Anti Badai Sensitif',15000,2,30000,'Harian'),
(34,18,1,'Joran Carbon Spinning 180cm',265000,1,265000,'Galatama'),
(35,19,5,'Essen Oplosan Amis Wangi 30ml',55000,1,55000,'Galatama'),
(36,19,6,'Umpan Pelet Jitu Serbaguna 250gr',25000,2,50000,'Target Lele & Patin'),
(37,20,6,'Umpan Pelet Jitu Serbaguna 250gr',25000,2,50000,'Target Lele & Patin'),
(38,20,3,'Kail Carbon Chinu Ring No. 7 (Isi 12)',18000,1,18000,'Target Ikan Mas'),
(39,21,6,'Umpan Pelet Jitu Serbaguna 250gr',25000,2,50000,'Target Lele & Patin'),
(40,21,7,'Pelampung Anti Badai Sensitif',15000,1,15000,'Harian');
/*!40000 ALTER TABLE `pesanan_item` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `produk`
--

DROP TABLE IF EXISTS `produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `produk` (
  `id` int(5) unsigned NOT NULL AUTO_INCREMENT,
  `kdproduk` varchar(20) DEFAULT NULL,
  `nmproduk` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `spesifikasi` varchar(150) DEFAULT NULL,
  `rekomendasi_label` varchar(80) DEFAULT 'Harian',
  `ukuran` varchar(50) DEFAULT '-',
  `warna` varchar(50) DEFAULT '-',
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `min_stok` int(11) DEFAULT 5,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT 'noimage.jpg',
  `aktif` enum('Y','N') DEFAULT 'Y',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produk`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `produk` WRITE;
/*!40000 ALTER TABLE `produk` DISABLE KEYS */;
INSERT INTO `produk` VALUES
(1,'TP-001','Joran Carbon Spinning 180cm','Joran','180cm | Action Medium | Carbon Hollow','Galatama','180cm','Hitam Merah',265000,14,5,'Joran carbon ringan dan kuat, cocok untuk strike ikan mas dan patin di kolam galatama.','joran-carbon.svg','Y','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(2,'TP-002','Reel Spinning Power Handle 3000','Reel','Size 3000 | 8+1 Ball Bearing | Gear 5.2:1','Galatama','3000','Gunmetal',290000,10,4,'Reel putaran halus dengan drag kuat dan spool aluminium anti karat.','reel-spinning.svg','Y','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(3,'TP-003','Kail Carbon Chinu Ring No. 7 (Isi 12)','Kail','No. 7 | Baja Carbon | Isi 12 pcs','Target Ikan Mas','No. 7','Hitam',18000,4,6,'Mata kail tajam dan lentur untuk ikan mas dan bawal harian maupun lomba.','kail-carbon.svg','Y','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(4,'TP-004','Senar PE Braided X8 100m (18lb)','Senar','100m | 18lb | 0.18mm | X8 Braided','Kolam','100m','Hijau Lumut',68000,3,5,'Senar PE halus, anti keriting, dan tahan gesekan untuk tarikan ikan besar.','senar-pe.svg','Y','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(5,'TP-005','Essen Oplosan Amis Wangi 30ml','Umpan & Essen','30ml | Aroma Tuna Melon Sereh','Galatama','30ml','Amber',55000,18,5,'Racikan essen andalan untuk mengumpulkan ikan lebih cepat di segala cuaca air kolam.','essen-galatama.svg','Y','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(6,'TP-006','Umpan Pelet Jitu Serbaguna 250gr','Umpan & Essen','250gr | Siap Seduh Air Hangat','Target Lele & Patin','250gr','Cokelat',25000,26,8,'Pelet beraroma amis gurih, praktis tinggal seduh untuk mancing harian dan lomba.','umpan-pelet.svg','Y','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(7,'TP-007','Pelampung Anti Badai Sensitif','Aksesoris','18cm | Serat Fiber | Sensitif','Harian','18cm','Oranye Neon',15000,20,5,'Pelampung stabil saat berangin dengan warna mencolok mudah dipantau dari jauh.','pelampung-led.svg','Y','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(8,'TP-008','Kotak Pancing Tackle Box 2 Susun','Aksesoris','30x18x14cm | Plastik Tebal | Sekat Lepas','Pemula','Medium','Abu-abu',85000,11,4,'Wadah rapi untuk menyimpan kail, timah, senar, dan essen agar mudah dibawa.','kotak-pancing.svg','Y','2026-12-15 09:20:06','2026-12-15 09:20:06');
/*!40000 ALTER TABLE `produk` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `profil_toko`
--

DROP TABLE IF EXISTS `profil_toko`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `profil_toko` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama_toko` varchar(150) NOT NULL DEFAULT 'Toko Pancing Amien Sound',
  `nama_pemilik` varchar(120) NOT NULL DEFAULT 'xyz',
  `nmid` varchar(40) DEFAULT 'xyz',
  `alamat` text DEFAULT NULL,
  `maps_url` varchar(255) NOT NULL DEFAULT 'xyz',
  `jam_buka` varchar(120) NOT NULL DEFAULT 'xyz',
  `no_wa` varchar(30) NOT NULL DEFAULT 'xyz',
  `contact_email` varchar(150) DEFAULT NULL,
  `contact_instagram` varchar(100) DEFAULT NULL,
  `rekening_json` longtext DEFAULT NULL,
  `qris_image` varchar(255) DEFAULT NULL,
  `foto_outlet` varchar(255) DEFAULT NULL,
  `foto_owner` varchar(255) DEFAULT NULL,
  `foto_suasana` varchar(255) DEFAULT NULL,
  `rfm_config_json` longtext DEFAULT NULL,
  `automation_config_json` longtext DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profil_toko`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `profil_toko` WRITE;
/*!40000 ALTER TABLE `profil_toko` DISABLE KEYS */;
INSERT INTO `profil_toko` VALUES
(1,'Toko Pancing Amien Sound','xyz','xyz','Jl. Lintas Sumatera, Bunut, Kec. Kota Kisaran Barat, Kabupaten Asahan, Sumatera Utara 21211','https://maps.app.goo.gl/ctZETzXSsHTGE6kBA?g_st=ac','Setiap Hari, 07.00 - 22.00 WIB','+62 812-6435-474','halo@amiensound.id','@amiensound.pancing','[{\"kode\":\"bca\",\"bank\":\"Bank BCA\",\"nomor\":\"1840562910\",\"atas_nama\":\"Toko Pancing Amien Sound\"},{\"kode\":\"bri\",\"bank\":\"Bank BRI\",\"nomor\":\"012401008452538\",\"atas_nama\":\"Toko Pancing Amien Sound\"},{\"kode\":\"mandiri\",\"bank\":\"Bank Mandiri\",\"nomor\":\"1060014829315\",\"atas_nama\":\"Toko Pancing Amien Sound\"}]','uploads/toko/qris.svg','uploads/toko/doc-outlet.svg','uploads/toko/doc-owner.svg','uploads/toko/doc-suasana.svg','{\"recency\":{\"s5\":7,\"s4\":14,\"s3\":30,\"s2\":60},\"frequency\":{\"s5\":8,\"s4\":5,\"s3\":3,\"s2\":2},\"monetary\":{\"s5\":1500000,\"s4\":750000,\"s3\":300000,\"s2\":100000}}','{\"enabled\":true,\"inactive_days\":30,\"birthday_enabled\":true,\"birthday_voucher_code\":\"STRIKE10\",\"winback_enabled\":true,\"winback_voucher_code\":\"WINBACK15K\",\"payment_reminder_enabled\":true,\"smtp_enabled\":false,\"smtp_host\":\"smtp.gmail.com\",\"smtp_port\":587,\"smtp_crypto\":\"tls\",\"smtp_user\":\"\",\"smtp_pass\":\"\",\"from_name\":\"Toko Pancing Amien Sound\",\"from_email\":\"halo@amiensound.id\",\"last_daily_run\":\"\"}','2026-12-15 09:20:06');
/*!40000 ALTER TABLE `profil_toko` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `target_penjualan`
--

DROP TABLE IF EXISTS `target_penjualan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `target_penjualan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `tahun` smallint(4) unsigned NOT NULL,
  `bulan` tinyint(2) unsigned NOT NULL,
  `target_nominal` bigint(20) unsigned NOT NULL DEFAULT 0,
  `updated_by` int(10) unsigned DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tahun_bulan` (`tahun`,`bulan`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `target_penjualan`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `target_penjualan` WRITE;
/*!40000 ALTER TABLE `target_penjualan` DISABLE KEYS */;
INSERT INTO `target_penjualan` VALUES
(1,2026,7,1500000,1,'2026-12-15 09:20:06'),
(2,2026,8,1650000,1,'2026-12-15 09:20:06'),
(3,2026,9,1800000,1,'2026-12-15 09:20:06'),
(4,2026,10,1950000,1,'2026-12-15 09:20:06'),
(5,2026,11,2100000,1,'2026-12-15 09:20:06'),
(6,2026,12,2250000,1,'2026-12-15 09:20:06');
/*!40000 ALTER TABLE `target_penjualan` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `ulasan_pesanan`
--

DROP TABLE IF EXISTS `ulasan_pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ulasan_pesanan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pesanan_id` int(10) unsigned NOT NULL,
  `member_id` int(10) unsigned NOT NULL,
  `rating` tinyint(1) unsigned NOT NULL,
  `ulasan` text DEFAULT NULL,
  `balasan_admin` text DEFAULT NULL,
  `dibalas_oleh` int(10) unsigned DEFAULT NULL,
  `role_pembalas` varchar(20) DEFAULT NULL,
  `replied_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pesanan_id` (`pesanan_id`),
  KEY `member_id` (`member_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ulasan_pesanan`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `ulasan_pesanan` WRITE;
/*!40000 ALTER TABLE `ulasan_pesanan` DISABLE KEYS */;
INSERT INTO `ulasan_pesanan` VALUES
(1,20,5,5,'Essen galatama dan joran mantap, pelayanan ramah dan pengiriman cepat!','Terima kasih banyak atas kepercayaannya, semoga makin sering strike!',2,'admin','2026-12-15 09:20:06','2026-08-22 09:20:07'),
(2,19,4,5,'Reel putaran sangat halus, rekomendasi alat dari toko pas untuk kolam.',NULL,NULL,NULL,NULL,'2026-10-28 09:20:07'),
(3,18,4,4,'Barang sesuai deskripsi dan packing aman. Voucher member juga sangat membantu.',NULL,NULL,NULL,NULL,'2026-09-21 09:20:07');
/*!40000 ALTER TABLE `ulasan_pesanan` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(5) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `no_hp` varchar(25) DEFAULT NULL,
  `role` enum('owner','admin','cs') DEFAULT 'admin',
  `aktif` enum('Y','N') NOT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Pemilik Amien Sound','owner','owner@amiensound.local','081200000001','owner','Y',NULL,'$2y$12$E5Yr4NYL79QGcKjD1/HRVOrGr3b1Z/gmLl.gB0SjPr5eTZ.TAF5Km','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(2,'Admin Kasir','admin','admin@amiensound.local','081200000002','admin','Y',NULL,'$2y$12$l6/O.72Plk9q9nKwNoURS.pm31wLjp2j0J5RdIyWYTyVFNYMWwhty','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(3,'Sari CS & Sales','cs','cs@amiensound.local','081200000003','cs','Y',NULL,'$2y$12$gZ9vAYat9sLaYtUkINvsRekJMRqnp33sjHrmSJbxJnEWnz2Nag8GW','2026-12-15 09:20:06','2026-12-15 09:20:06'),
(4,'Rina Follow-Up','cs_rina','rina.cs@amiensound.local','081200000004','cs','Y',NULL,'$2y$12$yyRlaFx6pfewQQne4ajSluvOjkhedbOS9H40P2PfRGWV9cnodBTtW','2026-12-15 09:20:06','2026-12-15 09:20:06');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-15  2:20:08
