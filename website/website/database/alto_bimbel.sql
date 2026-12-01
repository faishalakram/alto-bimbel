/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: alto_bimbel
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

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
-- Current Database: `alto_bimbel`
--

/*!40000 DROP DATABASE IF EXISTS `alto_bimbel`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `alto_bimbel` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `alto_bimbel`;

--
-- Table structure for table `angsuran`
--

DROP TABLE IF EXISTS `angsuran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `angsuran` (
  `pendaftaran_id` int(11) NOT NULL,
  `angsuran_ke` tinyint(3) unsigned NOT NULL,
  `nominal` decimal(12,2) NOT NULL,
  `tgl_jatuh_tempo` date NOT NULL,
  `tgl_bayar` date DEFAULT NULL,
  `metode_bayar` varchar(8) DEFAULT NULL,
  `status_bayar` varchar(11) NOT NULL DEFAULT 'BELUM_BAYAR',
  PRIMARY KEY (`pendaftaran_id`,`angsuran_ke`),
  KEY `idx_angsuran_tunggakan` (`status_bayar`,`tgl_jatuh_tempo`),
  KEY `idx_angsuran_tgl_bayar` (`tgl_bayar`),
  CONSTRAINT `fk_angsuran_pendaftaran` FOREIGN KEY (`pendaftaran_id`) REFERENCES `pendaftaran` (`pendaftaran_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ck_angsuran_ke` CHECK (`angsuran_ke` between 1 and 5),
  CONSTRAINT `ck_angsuran_nominal` CHECK (`nominal` > 0),
  CONSTRAINT `ck_angsuran_metode` CHECK (`metode_bayar` in ('TUNAI','TRANSFER','QRIS')),
  CONSTRAINT `ck_angsuran_status` CHECK (`status_bayar` in ('BELUM_BAYAR','TERLAMBAT','LUNAS')),
  CONSTRAINT `ck_angsuran_lunas` CHECK (`status_bayar` = 'LUNAS' = (`tgl_bayar` is not null))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `angsuran`
--

LOCK TABLES `angsuran` WRITE;
/*!40000 ALTER TABLE `angsuran` DISABLE KEYS */;
INSERT INTO `angsuran` VALUES
(1,1,4850000.00,'2025-07-10','2025-07-08','TRANSFER','LUNAS'),
(1,2,4850000.00,'2026-01-10','2026-01-09','TRANSFER','LUNAS'),
(2,1,1300000.00,'2026-07-10','2026-07-08','QRIS','LUNAS'),
(2,2,1300000.00,'2026-08-10','2026-08-07','QRIS','LUNAS'),
(2,3,1300000.00,'2026-09-10','2026-09-10','QRIS','LUNAS'),
(2,4,1300000.00,'2026-10-10','2026-10-06','QRIS','LUNAS'),
(3,1,2040000.00,'2026-07-15','2026-07-14','TRANSFER','LUNAS'),
(3,2,2040000.00,'2026-08-15','2026-08-15','TRANSFER','LUNAS'),
(3,3,2040000.00,'2026-09-15','2026-09-20','TRANSFER','LUNAS'),
(3,4,2040000.00,'2026-10-15',NULL,NULL,'TERLAMBAT'),
(3,5,2040000.00,'2026-11-15',NULL,NULL,'TERLAMBAT'),
(4,1,1350000.00,'2026-07-15','2026-07-13','TUNAI','LUNAS'),
(4,2,1350000.00,'2026-08-15','2026-08-14','TUNAI','LUNAS'),
(4,3,1350000.00,'2026-09-15','2026-09-12','TUNAI','LUNAS'),
(5,1,1540000.00,'2026-07-20','2026-07-18','TRANSFER','LUNAS'),
(5,2,1540000.00,'2026-08-20','2026-08-19','TRANSFER','LUNAS'),
(5,3,1540000.00,'2026-09-20','2026-09-18','TRANSFER','LUNAS'),
(5,4,1540000.00,'2026-10-20','2026-10-25','TRANSFER','LUNAS'),
(5,5,1540000.00,'2026-11-20',NULL,NULL,'BELUM_BAYAR'),
(6,1,2850000.00,'2026-07-15','2026-07-15','TUNAI','LUNAS'),
(6,2,2850000.00,'2027-01-15',NULL,NULL,'BELUM_BAYAR'),
(7,1,2300000.00,'2026-07-15','2026-07-10','QRIS','LUNAS'),
(8,1,1900000.00,'2026-07-20','2026-07-20','TUNAI','LUNAS'),
(8,2,1900000.00,'2026-09-20',NULL,NULL,'TERLAMBAT'),
(8,3,1900000.00,'2026-11-20',NULL,NULL,'BELUM_BAYAR'),
(9,1,3100000.00,'2026-07-20','2026-07-19','TRANSFER','LUNAS'),
(9,2,3100000.00,'2026-12-20',NULL,NULL,'BELUM_BAYAR'),
(10,1,2510000.00,'2026-07-20','2026-07-16','TRANSFER','LUNAS'),
(11,1,1550000.00,'2026-07-25','2026-07-24','QRIS','LUNAS'),
(11,2,1550000.00,'2026-08-25','2026-08-25','QRIS','LUNAS'),
(11,3,1550000.00,'2026-09-25','2026-09-23','QRIS','LUNAS'),
(11,4,1550000.00,'2026-10-25',NULL,NULL,'TERLAMBAT'),
(12,1,3040000.00,'2026-07-25','2026-07-22','TRANSFER','LUNAS'),
(12,2,3040000.00,'2026-08-25','2026-08-24','TRANSFER','LUNAS'),
(12,3,3040000.00,'2026-09-25','2026-09-25','TRANSFER','LUNAS'),
(12,4,3040000.00,'2026-10-25','2026-10-21','TRANSFER','LUNAS'),
(12,5,3040000.00,'2026-11-25',NULL,NULL,'BELUM_BAYAR'),
(13,1,15200000.00,'2026-07-25','2026-07-12','TRANSFER','LUNAS');
/*!40000 ALTER TABLE `angsuran` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_angsuran_cek BEFORE INSERT ON angsuran FOR EACH ROW
BEGIN
  DECLARE v_tgl_daftar DATE;
  DECLARE v_tagihan DECIMAL(12,2);
  DECLARE v_total DECIMAL(12,2);

  SELECT p.tgl_daftar,
         p.harga_saat_daftar * (100 - p.persen_diskon) / 100 + p.biaya_pendaftaran
    INTO v_tgl_daftar, v_tagihan
    FROM pendaftaran p
   WHERE p.pendaftaran_id = NEW.pendaftaran_id;

  IF NEW.tgl_jatuh_tempo < v_tgl_daftar THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Jatuh tempo tidak boleh sebelum tanggal daftar';
  END IF;

  SELECT COALESCE(SUM(nominal), 0) INTO v_total
    FROM angsuran WHERE pendaftaran_id = NEW.pendaftaran_id;
  IF v_total + NEW.nominal > v_tagihan THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Total angsuran melebihi tagihan pendaftaran';
  END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `calon_siswa`
--

DROP TABLE IF EXISTS `calon_siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `calon_siswa` (
  `calon_id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `asal_sekolah` varchar(100) DEFAULT NULL,
  `no_telp` varchar(15) NOT NULL,
  `sumber_info` varchar(15) NOT NULL,
  `tgl_kontak` date NOT NULL DEFAULT curdate(),
  `status_tindak_lanjut` varchar(10) NOT NULL DEFAULT 'BARU',
  `staf_id` int(11) NOT NULL,
  `siswa_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`calon_id`),
  UNIQUE KEY `uq_calon_siswa_siswa` (`siswa_id`),
  KEY `fk_calon_staf` (`staf_id`),
  KEY `idx_calon_status` (`status_tindak_lanjut`),
  CONSTRAINT `fk_calon_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`siswa_id`),
  CONSTRAINT `fk_calon_staf` FOREIGN KEY (`staf_id`) REFERENCES `pegawai` (`pegawai_id`) ON UPDATE CASCADE,
  CONSTRAINT `ck_calon_sumber` CHECK (`sumber_info` in ('BROSUR','FORM_ONLINE','MEDSOS','REFERENSI','DATANG')),
  CONSTRAINT `ck_calon_status` CHECK (`status_tindak_lanjut` in ('BARU','DIHUBUNGI','TERTARIK','MENDAFTAR','BATAL')),
  CONSTRAINT `ck_calon_konversi` CHECK (`siswa_id` is null or `status_tindak_lanjut` = 'MENDAFTAR')
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `calon_siswa`
--

LOCK TABLES `calon_siswa` WRITE;
/*!40000 ALTER TABLE `calon_siswa` DISABLE KEYS */;
INSERT INTO `calon_siswa` VALUES
(1,'Andi Saputra','SMAN 1 Bogor','085700000001','FORM_ONLINE','2026-06-10','MENDAFTAR',16,1),
(2,'Rina Lestari','SMAN 5 Bogor','085700000002','BROSUR','2026-06-12','MENDAFTAR',16,2),
(3,'Bima Pratama','SMAN 3 Bogor','085700000003','MEDSOS','2026-06-15','MENDAFTAR',17,3),
(4,'Dimas Saputra','SMPN 1 Bogor','081311110001','REFERENSI','2026-06-20','MENDAFTAR',17,5),
(5,'Kevin Wijaya','SMA Regina Pacis','085700000011','DATANG','2026-06-25','MENDAFTAR',19,11),
(6,'Rani Putri','SMPN 1 Bogor','085711112222','BROSUR','2026-11-02','BARU',18,NULL),
(7,'Tegar Ramadhan','SMAN 3 Bogor','085711113333','FORM_ONLINE','2026-11-05','BARU',16,NULL),
(8,'Nadia Kirana','SMPN 4 Bogor','085711114444','MEDSOS','2026-10-20','DIHUBUNGI',20,NULL),
(9,'Yoga Pradana','SMAN 5 Bogor','085711115555','BROSUR','2026-09-15','BATAL',19,NULL),
(10,'Salsa Nabila','SMAN 2 Bogor','085711116666','FORM_ONLINE','2026-11-10','TERTARIK',18,NULL),
(11,'Reza Mahendra','SMPN 2 Bogor','085711117777','MEDSOS','2026-11-12','BARU',18,NULL);
/*!40000 ALTER TABLE `calon_siswa` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_calon_staf BEFORE INSERT ON calon_siswa FOR EACH ROW
BEGIN
  IF (SELECT jenis_pegawai FROM pegawai WHERE pegawai_id = NEW.staf_id) <> 'MARKETING' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Prospek hanya dapat ditangani pegawai berjenis MARKETING';
  END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `hasil_tryout`
--

DROP TABLE IF EXISTS `hasil_tryout`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `hasil_tryout` (
  `tryout_id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `skor` decimal(5,2) NOT NULL,
  PRIMARY KEY (`tryout_id`,`siswa_id`),
  KEY `fk_hasil_siswa` (`siswa_id`),
  CONSTRAINT `fk_hasil_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`siswa_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_hasil_tryout` FOREIGN KEY (`tryout_id`) REFERENCES `tryout` (`tryout_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ck_hasil_skor` CHECK (`skor` between 0 and 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hasil_tryout`
--

LOCK TABLES `hasil_tryout` WRITE;
/*!40000 ALTER TABLE `hasil_tryout` DISABLE KEYS */;
INSERT INTO `hasil_tryout` VALUES
(1,1,68.50),
(1,2,61.25),
(1,3,72.00),
(1,4,58.75),
(2,1,71.25),
(2,2,63.50),
(2,3,75.50),
(2,4,62.00),
(3,1,74.00),
(3,2,66.75),
(3,3,78.25),
(3,4,65.50),
(4,5,80.00),
(4,6,86.50),
(4,7,77.25),
(5,11,82.75),
(5,12,88.00);
/*!40000 ALTER TABLE `hasil_tryout` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_hasil_tryout_batas BEFORE INSERT ON hasil_tryout FOR EACH ROW
BEGIN
  DECLARE v_jumlah INT;
  SELECT COUNT(*) INTO v_jumlah
    FROM hasil_tryout h
    JOIN tryout t  ON t.tryout_id = h.tryout_id
    JOIN tryout tn ON tn.tryout_id = NEW.tryout_id
    JOIN periode pr ON tn.tgl_pelaksanaan BETWEEN pr.tgl_mulai AND pr.tgl_selesai
   WHERE h.siswa_id = NEW.siswa_id
     AND t.tgl_pelaksanaan BETWEEN pr.tgl_mulai AND pr.tgl_selesai;
  IF v_jumlah >= 20 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Siswa sudah mengikuti 20 tryout pada tahun ajaran ini';
  END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `honor_pegawai`
--

DROP TABLE IF EXISTS `honor_pegawai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `honor_pegawai` (
  `pegawai_id` int(11) NOT NULL,
  `periode_bulan` date NOT NULL,
  `nominal` decimal(12,2) NOT NULL,
  `tgl_dibayar` date DEFAULT NULL,
  PRIMARY KEY (`pegawai_id`,`periode_bulan`),
  KEY `idx_honor_periode` (`periode_bulan`),
  CONSTRAINT `fk_honor_pegawai` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawai` (`pegawai_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ck_honor_periode` CHECK (dayofmonth(`periode_bulan`) = 1),
  CONSTRAINT `ck_honor_nominal` CHECK (`nominal` > 0),
  CONSTRAINT `ck_honor_bayar` CHECK (`tgl_dibayar` is null or `tgl_dibayar` >= `periode_bulan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `honor_pegawai`
--

LOCK TABLES `honor_pegawai` WRITE;
/*!40000 ALTER TABLE `honor_pegawai` DISABLE KEYS */;
INSERT INTO `honor_pegawai` VALUES
(1,'2026-09-01',15000000.00,'2026-09-28'),
(1,'2026-10-01',15000000.00,'2026-10-28'),
(2,'2026-09-01',10000000.00,'2026-09-28'),
(2,'2026-10-01',10000000.00,'2026-10-28'),
(3,'2026-09-01',8000000.00,'2026-09-28'),
(3,'2026-10-01',8000000.00,'2026-10-28'),
(4,'2026-09-01',5500000.00,'2026-09-28'),
(4,'2026-10-01',5500000.00,'2026-10-28'),
(5,'2026-09-01',5500000.00,'2026-09-28'),
(5,'2026-10-01',5500000.00,'2026-10-28'),
(6,'2026-09-01',6000000.00,'2026-09-28'),
(6,'2026-10-01',6250000.00,'2026-10-28'),
(7,'2026-09-01',5500000.00,'2026-09-28'),
(7,'2026-10-01',5750000.00,'2026-10-28'),
(8,'2026-09-01',5000000.00,'2026-09-28'),
(8,'2026-10-01',5250000.00,'2026-10-28'),
(9,'2026-09-01',5000000.00,'2026-09-28'),
(9,'2026-10-01',5250000.00,'2026-10-28'),
(10,'2026-09-01',4500000.00,'2026-09-28'),
(10,'2026-10-01',4750000.00,'2026-10-28'),
(11,'2026-09-01',5000000.00,'2026-09-28'),
(11,'2026-10-01',5000000.00,'2026-10-28'),
(12,'2026-09-01',4500000.00,'2026-09-28'),
(12,'2026-10-01',4500000.00,'2026-10-28'),
(13,'2026-09-01',4500000.00,'2026-09-28'),
(13,'2026-10-01',4500000.00,'2026-10-28'),
(14,'2026-09-01',4500000.00,'2026-09-28'),
(14,'2026-10-01',4500000.00,'2026-10-28'),
(15,'2026-09-01',4500000.00,'2026-09-28'),
(15,'2026-10-01',4500000.00,'2026-10-28'),
(16,'2026-09-01',4000000.00,'2026-09-28'),
(16,'2026-10-01',4000000.00,'2026-10-28'),
(17,'2026-09-01',3800000.00,'2026-09-28'),
(17,'2026-10-01',3800000.00,'2026-10-28'),
(18,'2026-09-01',3800000.00,'2026-09-28'),
(18,'2026-10-01',3800000.00,'2026-10-28'),
(19,'2026-09-01',3800000.00,'2026-09-28'),
(19,'2026-10-01',3800000.00,'2026-10-28'),
(20,'2026-09-01',3800000.00,'2026-09-28'),
(20,'2026-10-01',3800000.00,'2026-10-28');
/*!40000 ALTER TABLE `honor_pegawai` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kelas`
--

DROP TABLE IF EXISTS `kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelas` (
  `kelas_id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(30) NOT NULL,
  `kapasitas` tinyint(3) unsigned NOT NULL DEFAULT 15,
  `ruang` varchar(10) NOT NULL,
  `program_id` int(11) NOT NULL,
  `periode_id` int(11) NOT NULL,
  PRIMARY KEY (`kelas_id`),
  UNIQUE KEY `uq_kelas_nama_periode` (`nama_kelas`,`periode_id`),
  KEY `fk_kelas_program` (`program_id`),
  KEY `fk_kelas_periode` (`periode_id`),
  CONSTRAINT `fk_kelas_periode` FOREIGN KEY (`periode_id`) REFERENCES `periode` (`periode_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_kelas_program` FOREIGN KEY (`program_id`) REFERENCES `program` (`program_id`) ON UPDATE CASCADE,
  CONSTRAINT `ck_kelas_kapasitas` CHECK (`kapasitas` > 0)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kelas`
--

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` VALUES
(1,'9REG-A',15,'R101',3,5),
(2,'12SNBT-A',15,'R201',7,5),
(3,'12SNBT-B',15,'R202',7,5),
(4,'10REG-A',15,'R102',5,5),
(5,'12EKS-A',2,'R203',9,5),
(6,'12SNBT-A',15,'R201',7,4);
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pegawai`
--

DROP TABLE IF EXISTS `pegawai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pegawai` (
  `pegawai_id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` char(1) NOT NULL,
  `no_telp` varchar(15) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `tgl_masuk` date NOT NULL,
  `gaji_pokok` decimal(12,2) NOT NULL,
  `jenis_pegawai` varchar(15) NOT NULL,
  `atasan_id` int(11) DEFAULT NULL,
  `bidang_keahlian` varchar(50) DEFAULT NULL,
  `pendidikan_terakhir` varchar(5) DEFAULT NULL,
  `no_sertifikasi` varchar(30) DEFAULT NULL,
  `target_bulanan` smallint(5) unsigned DEFAULT NULL,
  `jabatan` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`pegawai_id`),
  UNIQUE KEY `uq_pegawai_sertifikasi` (`no_sertifikasi`),
  UNIQUE KEY `uq_pegawai_jabatan` (`jabatan`),
  KEY `fk_pegawai_atasan` (`atasan_id`),
  CONSTRAINT `fk_pegawai_atasan` FOREIGN KEY (`atasan_id`) REFERENCES `pegawai` (`pegawai_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `ck_pegawai_jk` CHECK (`jenis_kelamin` in ('L','P')),
  CONSTRAINT `ck_pegawai_gaji` CHECK (`gaji_pokok` > 0),
  CONSTRAINT `ck_pegawai_jenis` CHECK (`jenis_pegawai` in ('TUTOR','GURU_BK','MARKETING','MANAJEMEN')),
  CONSTRAINT `ck_pegawai_pendidikan` CHECK (`pendidikan_terakhir` in ('D3','S1','S2','S3')),
  CONSTRAINT `ck_pegawai_target` CHECK (`target_bulanan` > 0),
  CONSTRAINT `ck_pegawai_tutor` CHECK (`jenis_pegawai` = 'TUTOR' = (`bidang_keahlian` is not null and `pendidikan_terakhir` is not null)),
  CONSTRAINT `ck_pegawai_bk` CHECK (`jenis_pegawai` = 'GURU_BK' = (`no_sertifikasi` is not null)),
  CONSTRAINT `ck_pegawai_marketing` CHECK (`jenis_pegawai` = 'MARKETING' = (`target_bulanan` is not null)),
  CONSTRAINT `ck_pegawai_manajemen` CHECK (`jenis_pegawai` = 'MANAJEMEN' = (`jabatan` is not null))
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pegawai`
--

LOCK TABLES `pegawai` WRITE;
/*!40000 ALTER TABLE `pegawai` DISABLE KEYS */;
INSERT INTO `pegawai` VALUES
(1,'Hendra Wijaya','L','081210000001','Jl. Pajajaran 10, Bogor','2015-01-05',15000000.00,'MANAJEMEN',NULL,NULL,NULL,NULL,NULL,'Direktur'),
(2,'Ratna Kusumawati','P','081210000002','Jl. Sindang Barang 3, Bogor','2017-06-01',10000000.00,'MANAJEMEN',1,NULL,NULL,NULL,NULL,'Kepala Bimbel'),
(3,'Agus Setiawan','L','081210000003','Jl. Loji 21, Bogor','2019-07-01',8000000.00,'MANAJEMEN',2,NULL,NULL,NULL,NULL,'Wakil Kepala Bimbel'),
(4,'Sri Wahyuni','P','081210000004','Jl. Gunung Batu 5, Bogor','2020-02-03',5500000.00,'MANAJEMEN',2,NULL,NULL,NULL,NULL,'Admin Keuangan'),
(5,'Yusuf Maulana','L','081210000005','Jl. Semplak 12, Bogor','2021-01-11',5500000.00,'MANAJEMEN',2,NULL,NULL,NULL,NULL,'Admin Akademik'),
(6,'Fikri Ramadhan','L','081210000006','Jl. Cilendek 8, Bogor','2019-07-15',6000000.00,'TUTOR',3,'Matematika','S2',NULL,NULL,NULL),
(7,'Dewi Anggraini','P','081210000007','Jl. Ciomas 2, Bogor','2020-07-13',5500000.00,'TUTOR',3,'Fisika','S1',NULL,NULL,NULL),
(8,'Lukman Hakim','L','081210000008','Jl. Dramaga 40, Bogor','2021-07-12',5000000.00,'TUTOR',3,'Bahasa Indonesia','S1',NULL,NULL,NULL),
(9,'Putri Rahmawati','P','081210000009','Jl. Merdeka 9, Bogor','2022-07-11',5000000.00,'TUTOR',3,'Bahasa Inggris','S1',NULL,NULL,NULL),
(10,'Bayu Saputra','L','081210000010','Jl. Perumnas 7, Bogor','2023-07-10',4500000.00,'TUTOR',3,'Kimia dan Biologi','S1',NULL,NULL,NULL),
(11,'Indah Permatasari','P','081210000011','Jl. Pancasan 4, Bogor','2018-08-01',5000000.00,'GURU_BK',2,NULL,NULL,'BK-2018-0451',NULL,NULL),
(12,'Rizky Firmansyah','L','081210000012','Jl. Bubulak 6, Bogor','2021-08-02',4500000.00,'GURU_BK',11,NULL,NULL,'BK-2021-0932',NULL,NULL),
(13,'Nurul Aini','P','081210000013','Jl. Situ Gede 1, Bogor','2022-08-01',4500000.00,'GURU_BK',11,NULL,NULL,'BK-2022-1107',NULL,NULL),
(14,'Teguh Prasetyo','L','081210000014','Jl. Kebon Pedes 3, Bogor','2023-08-01',4500000.00,'GURU_BK',11,NULL,NULL,'BK-2023-1288',NULL,NULL),
(15,'Maya Lestari','P','081210000015','Jl. Ciapus 11, Bogor','2024-08-01',4500000.00,'GURU_BK',11,NULL,NULL,'BK-2024-1460',NULL,NULL),
(16,'Andre Gunawan','L','081210000016','Jl. Tentara Pelajar 2, Bogor','2019-03-01',4000000.00,'MARKETING',2,NULL,NULL,NULL,15,NULL),
(17,'Siska Amelia','P','081210000017','Jl. Kayu Manis 14, Bogor','2020-03-02',3800000.00,'MARKETING',16,NULL,NULL,NULL,10,NULL),
(18,'Doni Kurniawan','L','081210000018','Jl. Cimanggu 5, Bogor','2022-03-01',3800000.00,'MARKETING',16,NULL,NULL,NULL,10,NULL),
(19,'Wulan Sari','P','081210000019','Jl. Ardio 7, Bogor','2023-03-01',3800000.00,'MARKETING',16,NULL,NULL,NULL,8,NULL),
(20,'Galih Pratama','L','081210000020','Jl. Sukasari 3, Bogor','2024-03-04',3800000.00,'MARKETING',16,NULL,NULL,NULL,8,NULL);
/*!40000 ALTER TABLE `pegawai` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_pegawai_atasan_ins BEFORE INSERT ON pegawai FOR EACH ROW
BEGIN
  IF NEW.atasan_id IS NOT NULL AND NEW.atasan_id = NEW.pegawai_id THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Pegawai tidak boleh menjadi atasan dirinya sendiri';
  END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_pegawai_atasan_upd BEFORE UPDATE ON pegawai FOR EACH ROW
BEGIN
  IF NEW.atasan_id IS NOT NULL AND NEW.atasan_id = NEW.pegawai_id THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Pegawai tidak boleh menjadi atasan dirinya sendiri';
  END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `pendaftaran`
--

DROP TABLE IF EXISTS `pendaftaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pendaftaran` (
  `pendaftaran_id` int(11) NOT NULL AUTO_INCREMENT,
  `siswa_id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `persen_diskon` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `staf_id` int(11) DEFAULT NULL,
  `tgl_daftar` date NOT NULL DEFAULT curdate(),
  `jenis_paket` varchar(8) NOT NULL,
  `harga_saat_daftar` decimal(12,2) NOT NULL,
  `biaya_pendaftaran` decimal(12,2) NOT NULL DEFAULT 200000.00,
  `status` varchar(9) NOT NULL DEFAULT 'TERDAFTAR',
  PRIMARY KEY (`pendaftaran_id`),
  UNIQUE KEY `uq_pendaftaran_siswa_kelas` (`siswa_id`,`kelas_id`),
  KEY `fk_pendaftaran_staf` (`staf_id`),
  KEY `idx_pendaftaran_status` (`kelas_id`,`status`),
  CONSTRAINT `fk_pendaftaran_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`kelas_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pendaftaran_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`siswa_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pendaftaran_staf` FOREIGN KEY (`staf_id`) REFERENCES `pegawai` (`pegawai_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `ck_pendaftaran_paket` CHECK (`jenis_paket` in ('TAHUNAN','SEMESTER')),
  CONSTRAINT `ck_pendaftaran_harga` CHECK (`harga_saat_daftar` > 0),
  CONSTRAINT `ck_pendaftaran_diskon` CHECK (`persen_diskon` in (0,25,30,50)),
  CONSTRAINT `ck_pendaftaran_biaya` CHECK (`biaya_pendaftaran` >= 0),
  CONSTRAINT `ck_pendaftaran_status` CHECK (`status` in ('TERDAFTAR','AKTIF','SELESAI','BERHENTI'))
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pendaftaran`
--

LOCK TABLES `pendaftaran` WRITE;
/*!40000 ALTER TABLE `pendaftaran` DISABLE KEYS */;
INSERT INTO `pendaftaran` VALUES
(1,13,6,0,16,'2025-07-01','TAHUNAN',9500000.00,200000.00,'SELESAI'),
(2,1,2,50,16,'2026-07-01','TAHUNAN',10000000.00,200000.00,'AKTIF'),
(3,2,2,0,16,'2026-07-02','TAHUNAN',10000000.00,200000.00,'AKTIF'),
(4,3,2,30,17,'2026-07-03','SEMESTER',5500000.00,200000.00,'AKTIF'),
(5,4,3,25,18,'2026-07-05','TAHUNAN',10000000.00,200000.00,'AKTIF'),
(6,5,1,0,17,'2026-07-06','TAHUNAN',5500000.00,200000.00,'AKTIF'),
(7,6,1,30,19,'2026-07-07','SEMESTER',3000000.00,200000.00,'AKTIF'),
(8,7,1,0,16,'2026-07-08','TAHUNAN',5500000.00,200000.00,'AKTIF'),
(9,8,4,0,20,'2026-07-09','TAHUNAN',6000000.00,200000.00,'AKTIF'),
(10,9,4,30,18,'2026-07-10','SEMESTER',3300000.00,200000.00,'AKTIF'),
(11,10,4,0,17,'2026-07-10','TAHUNAN',6000000.00,200000.00,'AKTIF'),
(12,11,5,0,19,'2026-07-11','TAHUNAN',15000000.00,200000.00,'AKTIF'),
(13,12,5,0,20,'2026-07-12','TAHUNAN',15000000.00,200000.00,'AKTIF');
/*!40000 ALTER TABLE `pendaftaran` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_pendaftaran_cek BEFORE INSERT ON pendaftaran FOR EACH ROW
BEGIN
  DECLARE v_terisi INT;
  DECLARE v_kapasitas INT;
  DECLARE v_periode INT;
  DECLARE v_ganda INT;

  IF NEW.staf_id IS NOT NULL AND
     (SELECT jenis_pegawai FROM pegawai WHERE pegawai_id = NEW.staf_id) <> 'MARKETING' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Pendaftaran hanya dapat dicatat pegawai berjenis MARKETING';
  END IF;

  IF NEW.status IN ('TERDAFTAR','AKTIF') THEN
    SELECT kapasitas, periode_id INTO v_kapasitas, v_periode
      FROM kelas WHERE kelas_id = NEW.kelas_id;

    SELECT COUNT(*) INTO v_terisi
      FROM pendaftaran
     WHERE kelas_id = NEW.kelas_id AND status IN ('TERDAFTAR','AKTIF');
    IF v_terisi >= v_kapasitas THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Kapasitas kelas sudah penuh';
    END IF;

    SELECT COUNT(*) INTO v_ganda
      FROM pendaftaran p JOIN kelas k ON k.kelas_id = p.kelas_id
     WHERE p.siswa_id = NEW.siswa_id AND k.periode_id = v_periode
       AND p.status IN ('TERDAFTAR','AKTIF');
    IF v_ganda > 0 THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Siswa sudah memiliki pendaftaran aktif pada periode ini';
    END IF;
  END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `periode`
--

DROP TABLE IF EXISTS `periode`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `periode` (
  `periode_id` int(11) NOT NULL AUTO_INCREMENT,
  `tahun_ajaran` char(9) NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date NOT NULL,
  PRIMARY KEY (`periode_id`),
  UNIQUE KEY `uq_periode_ta` (`tahun_ajaran`),
  CONSTRAINT `ck_periode_format` CHECK (`tahun_ajaran` regexp '^[0-9]{4}/[0-9]{4}$'),
  CONSTRAINT `ck_periode_tgl` CHECK (`tgl_selesai` > `tgl_mulai`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `periode`
--

LOCK TABLES `periode` WRITE;
/*!40000 ALTER TABLE `periode` DISABLE KEYS */;
INSERT INTO `periode` VALUES
(1,'2022/2023','2022-07-11','2023-06-30'),
(2,'2023/2024','2023-07-10','2024-06-28'),
(3,'2024/2025','2024-07-15','2025-06-27'),
(4,'2025/2026','2025-07-14','2026-06-26'),
(5,'2026/2027','2026-07-13','2027-06-25');
/*!40000 ALTER TABLE `periode` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `presensi`
--

DROP TABLE IF EXISTS `presensi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `presensi` (
  `kelas_id` int(11) NOT NULL,
  `sesi_ke` smallint(5) unsigned NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `status_hadir` varchar(5) NOT NULL DEFAULT 'HADIR',
  PRIMARY KEY (`kelas_id`,`sesi_ke`,`siswa_id`),
  KEY `fk_presensi_siswa` (`siswa_id`),
  CONSTRAINT `fk_presensi_sesi` FOREIGN KEY (`kelas_id`, `sesi_ke`) REFERENCES `sesi_belajar` (`kelas_id`, `sesi_ke`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_presensi_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`siswa_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ck_presensi_status` CHECK (`status_hadir` in ('HADIR','IZIN','SAKIT','ALPA'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `presensi`
--

LOCK TABLES `presensi` WRITE;
/*!40000 ALTER TABLE `presensi` DISABLE KEYS */;
INSERT INTO `presensi` VALUES
(1,1,5,'HADIR'),
(1,1,6,'HADIR'),
(1,1,7,'HADIR'),
(1,2,5,'HADIR'),
(1,2,6,'SAKIT'),
(1,2,7,'HADIR'),
(1,3,5,'IZIN'),
(1,3,6,'HADIR'),
(1,3,7,'HADIR'),
(2,1,1,'HADIR'),
(2,1,2,'HADIR'),
(2,1,3,'HADIR'),
(2,2,1,'HADIR'),
(2,2,2,'IZIN'),
(2,2,3,'HADIR'),
(2,3,1,'HADIR'),
(2,3,2,'HADIR'),
(2,3,3,'SAKIT'),
(2,4,1,'HADIR'),
(2,4,2,'ALPA'),
(2,4,3,'HADIR'),
(2,5,1,'HADIR'),
(2,5,2,'HADIR'),
(2,5,3,'HADIR'),
(2,6,1,'HADIR'),
(2,6,2,'ALPA'),
(2,6,3,'HADIR'),
(4,1,8,'HADIR'),
(4,1,9,'HADIR'),
(4,1,10,'ALPA'),
(4,2,8,'HADIR'),
(4,2,9,'HADIR'),
(4,2,10,'HADIR');
/*!40000 ALTER TABLE `presensi` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_presensi_cek BEFORE INSERT ON presensi FOR EACH ROW
BEGIN
  IF NOT EXISTS (
    SELECT 1 FROM pendaftaran
     WHERE siswa_id = NEW.siswa_id AND kelas_id = NEW.kelas_id
       AND status IN ('TERDAFTAR','AKTIF')
  ) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Siswa tidak terdaftar pada kelas sesi ini';
  END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `program`
--

DROP TABLE IF EXISTS `program`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `program` (
  `program_id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_program` varchar(50) NOT NULL,
  `tingkat_kelas` tinyint(3) unsigned NOT NULL,
  `harga_tahunan` decimal(12,2) NOT NULL,
  `harga_semester` decimal(12,2) NOT NULL,
  PRIMARY KEY (`program_id`),
  UNIQUE KEY `uq_program_nama` (`nama_program`),
  CONSTRAINT `ck_program_tingkat` CHECK (`tingkat_kelas` between 7 and 12),
  CONSTRAINT `ck_program_harga` CHECK (`harga_semester` > 0 and `harga_tahunan` > `harga_semester`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program`
--

LOCK TABLES `program` WRITE;
/*!40000 ALTER TABLE `program` DISABLE KEYS */;
INSERT INTO `program` VALUES
(1,'7 SMP Reguler',7,4500000.00,2500000.00),
(2,'8 SMP Reguler',8,4500000.00,2500000.00),
(3,'9 SMP Reguler',9,5500000.00,3000000.00),
(4,'9 SMP Eksklusif',9,8000000.00,4500000.00),
(5,'10 SMA Reguler',10,6000000.00,3300000.00),
(6,'11 SMA Reguler',11,6000000.00,3300000.00),
(7,'12 SMA SNBT',12,10000000.00,5500000.00),
(8,'12 SMA TKA+SNBT',12,12000000.00,6500000.00),
(9,'12 SMA Eksklusif',12,15000000.00,8000000.00);
/*!40000 ALTER TABLE `program` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sesi_belajar`
--

DROP TABLE IF EXISTS `sesi_belajar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sesi_belajar` (
  `kelas_id` int(11) NOT NULL,
  `sesi_ke` smallint(5) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `mata_pelajaran` varchar(50) NOT NULL,
  `tutor_id` int(11) NOT NULL,
  PRIMARY KEY (`kelas_id`,`sesi_ke`),
  KEY `idx_sesi_tutor_tanggal` (`tutor_id`,`tanggal`),
  KEY `idx_sesi_tanggal` (`tanggal`),
  CONSTRAINT `fk_sesi_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`kelas_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sesi_tutor` FOREIGN KEY (`tutor_id`) REFERENCES `pegawai` (`pegawai_id`) ON UPDATE CASCADE,
  CONSTRAINT `ck_sesi_ke` CHECK (`sesi_ke` > 0),
  CONSTRAINT `ck_sesi_jam` CHECK (`jam_selesai` > `jam_mulai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sesi_belajar`
--

LOCK TABLES `sesi_belajar` WRITE;
/*!40000 ALTER TABLE `sesi_belajar` DISABLE KEYS */;
INSERT INTO `sesi_belajar` VALUES
(1,1,'2026-11-03','15:30:00','17:00:00','Matematika',6),
(1,2,'2026-11-05','15:30:00','17:00:00','IPA',10),
(1,3,'2026-11-10','15:30:00','17:00:00','Bahasa Inggris',9),
(2,1,'2026-10-26','15:30:00','17:00:00','Matematika',6),
(2,2,'2026-10-28','15:30:00','17:00:00','Bahasa Inggris',9),
(2,3,'2026-11-02','15:30:00','17:00:00','Matematika',6),
(2,4,'2026-11-04','15:30:00','17:00:00','Fisika',7),
(2,5,'2026-11-09','15:30:00','17:00:00','Bahasa Indonesia',8),
(2,6,'2026-11-11','15:30:00','17:00:00','Matematika',6),
(4,1,'2026-11-06','16:00:00','17:30:00','Matematika',6),
(4,2,'2026-11-12','16:00:00','17:30:00','Kimia',10);
/*!40000 ALTER TABLE `sesi_belajar` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_sesi_cek BEFORE INSERT ON sesi_belajar FOR EACH ROW
BEGIN
  IF (SELECT jenis_pegawai FROM pegawai WHERE pegawai_id = NEW.tutor_id) <> 'TUTOR' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Sesi belajar hanya dapat diajar pegawai berjenis TUTOR';
  END IF;

  IF EXISTS (
    SELECT 1
      FROM sesi_belajar s
      JOIN kelas k  ON k.kelas_id = s.kelas_id
      JOIN kelas kn ON kn.kelas_id = NEW.kelas_id
     WHERE s.tanggal = NEW.tanggal
       AND s.jam_mulai < NEW.jam_selesai AND NEW.jam_mulai < s.jam_selesai
       AND (s.tutor_id = NEW.tutor_id OR k.ruang = kn.ruang)
  ) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Jadwal bentrok: tutor atau ruang sudah dipakai';
  END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `sesi_konseling`
--

DROP TABLE IF EXISTS `sesi_konseling`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sesi_konseling` (
  `siswa_id` int(11) NOT NULL,
  `konseling_ke` smallint(5) unsigned NOT NULL,
  `guru_bk_id` int(11) NOT NULL,
  `tgl_konseling` date NOT NULL,
  `topik` varchar(100) NOT NULL,
  `catatan` text DEFAULT NULL,
  PRIMARY KEY (`siswa_id`,`konseling_ke`),
  KEY `fk_konseling_guru` (`guru_bk_id`),
  CONSTRAINT `fk_konseling_guru` FOREIGN KEY (`guru_bk_id`) REFERENCES `pegawai` (`pegawai_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_konseling_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`siswa_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ck_konseling_ke` CHECK (`konseling_ke` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sesi_konseling`
--

LOCK TABLES `sesi_konseling` WRITE;
/*!40000 ALTER TABLE `sesi_konseling` DISABLE KEYS */;
INSERT INTO `sesi_konseling` VALUES
(1,1,11,'2026-08-28','Pemilihan jurusan kuliah','Minat Teknik Informatika dan Statistika'),
(1,2,11,'2026-10-30','Strategi belajar SNBT','Fokus penalaran kuantitatif'),
(2,1,15,'2026-11-06','Motivasi belajar','Kehadiran menurun, perlu pemantauan'),
(3,1,12,'2026-09-30','Pemilihan PTN','Target IPB dan ITB'),
(6,1,13,'2026-10-02','Persiapan masuk SMA','Target SMAN 1 Bogor'),
(11,1,14,'2026-10-15','Manajemen waktu','Jadwal les padat');
/*!40000 ALTER TABLE `sesi_konseling` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_konseling_guru BEFORE INSERT ON sesi_konseling FOR EACH ROW
BEGIN
  IF (SELECT jenis_pegawai FROM pegawai WHERE pegawai_id = NEW.guru_bk_id) <> 'GURU_BK' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Konseling hanya dapat diberikan pegawai berjenis GURU_BK';
  END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `siswa`
--

DROP TABLE IF EXISTS `siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `siswa` (
  `siswa_id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `asal_sekolah` varchar(100) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `no_telp` varchar(15) DEFAULT NULL,
  `status` varchar(8) NOT NULL DEFAULT 'AKTIF',
  `wali_id` int(11) NOT NULL,
  PRIMARY KEY (`siswa_id`),
  KEY `fk_siswa_wali` (`wali_id`),
  KEY `idx_siswa_nama` (`nama`),
  CONSTRAINT `fk_siswa_wali` FOREIGN KEY (`wali_id`) REFERENCES `wali` (`wali_id`) ON UPDATE CASCADE,
  CONSTRAINT `ck_siswa_status` CHECK (`status` in ('AKTIF','NONAKTIF','ALUMNI'))
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `siswa`
--

LOCK TABLES `siswa` WRITE;
/*!40000 ALTER TABLE `siswa` DISABLE KEYS */;
INSERT INTO `siswa` VALUES
(1,'Andi Saputra','2009-03-14','SMAN 1 Bogor','Jl. Gunung Batu 18, Bogor','085700000001','AKTIF',1),
(2,'Rina Lestari','2009-05-21','SMAN 5 Bogor','Jl. Bubulak 22, Bogor','085700000002','AKTIF',2),
(3,'Bima Pratama','2009-01-30','SMAN 3 Bogor','Jl. Loji 7, Bogor','085700000003','AKTIF',3),
(4,'Citra Ananda','2009-08-02','SMAN 1 Bogor','Jl. Sindang Barang 9, Bogor','085700000004','AKTIF',4),
(5,'Dimas Saputra','2012-02-11','SMPN 1 Bogor','Jl. Gunung Batu 18, Bogor',NULL,'AKTIF',1),
(6,'Eka Putri','2012-06-19','SMPN 4 Bogor','Jl. Ciomas 31, Bogor',NULL,'AKTIF',5),
(7,'Fajar Nugraha','2012-10-05','SMPN 2 Bogor','Jl. Semplak 2, Bogor','085700000007','AKTIF',6),
(8,'Gita Maharani','2011-04-23','SMAN 2 Bogor','Jl. Cilendek 15, Bogor','085700000008','AKTIF',7),
(9,'Hana Safitri','2011-07-17','SMAN 6 Bogor','Jl. Merdeka 40, Bogor','085700000009','AKTIF',8),
(10,'Irfan Pratama','2011-11-09','SMAN 3 Bogor','Jl. Loji 7, Bogor','085700000010','AKTIF',3),
(11,'Kevin Wijaya','2009-09-12','SMA Regina Pacis','Jl. Pajajaran 88, Bogor','085700000011','AKTIF',9),
(12,'Laras Ayu','2009-12-01','SMAN 1 Bogor','Jl. Dramaga 5, Bogor','085700000012','AKTIF',10),
(13,'Maya Sari','2008-04-04','SMAN 2 Bogor','Jl. Ciomas 31, Bogor','085700000013','ALUMNI',5);
/*!40000 ALTER TABLE `siswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tryout`
--

DROP TABLE IF EXISTS `tryout`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tryout` (
  `tryout_id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_tryout` varchar(50) NOT NULL,
  `tgl_pelaksanaan` date NOT NULL,
  `program_id` int(11) NOT NULL,
  PRIMARY KEY (`tryout_id`),
  UNIQUE KEY `uq_tryout_nama_tgl` (`nama_tryout`,`tgl_pelaksanaan`),
  KEY `fk_tryout_program` (`program_id`),
  KEY `idx_tryout_tgl` (`tgl_pelaksanaan`),
  CONSTRAINT `fk_tryout_program` FOREIGN KEY (`program_id`) REFERENCES `program` (`program_id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tryout`
--

LOCK TABLES `tryout` WRITE;
/*!40000 ALTER TABLE `tryout` DISABLE KEYS */;
INSERT INTO `tryout` VALUES
(1,'TO SNBT 1','2026-08-22',7),
(2,'TO SNBT 2','2026-09-26',7),
(3,'TO SNBT 3','2026-10-24',7),
(4,'TO TKA SMP 1','2026-09-19',3),
(5,'TO Eksklusif 1','2026-10-10',9);
/*!40000 ALTER TABLE `tryout` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary table structure for view `v_tagihan`
--

DROP TABLE IF EXISTS `v_tagihan`;
/*!50001 DROP VIEW IF EXISTS `v_tagihan`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `v_tagihan` AS SELECT
 1 AS `pendaftaran_id`,
  1 AS `siswa_id`,
  1 AS `kelas_id`,
  1 AS `total_tagihan`,
  1 AS `total_dibayar` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `wali`
--

DROP TABLE IF EXISTS `wali`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `wali` (
  `wali_id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `hubungan` varchar(5) NOT NULL,
  `no_telp` varchar(15) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `pekerjaan` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`wali_id`),
  CONSTRAINT `ck_wali_hubungan` CHECK (`hubungan` in ('AYAH','IBU','WALI'))
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wali`
--

LOCK TABLES `wali` WRITE;
/*!40000 ALTER TABLE `wali` DISABLE KEYS */;
INSERT INTO `wali` VALUES
(1,'Sari Handayani','IBU','081311110001','Jl. Gunung Batu 18, Bogor','Wiraswasta'),
(2,'Joko Susilo','AYAH','081311110002','Jl. Bubulak 22, Bogor','PNS'),
(3,'Bambang Pratama','AYAH','081311110003','Jl. Loji 7, Bogor','Karyawan Swasta'),
(4,'Lina Marlina','IBU','081311110004','Jl. Sindang Barang 9, Bogor','Guru'),
(5,'Eko Prasetyo','AYAH','081311110005','Jl. Ciomas 31, Bogor','Dokter'),
(6,'Nina Kartika','IBU','081311110006','Jl. Semplak 2, Bogor','Ibu Rumah Tangga'),
(7,'Hadi Santoso','AYAH','081311110007','Jl. Cilendek 15, Bogor','TNI'),
(8,'Yanti Susanti','IBU','081311110008','Jl. Merdeka 40, Bogor','Perawat'),
(9,'Robert Wijaya','AYAH','081311110009','Jl. Pajajaran 88, Bogor','Pengusaha'),
(10,'Ahmad Fauzi','WALI','081311110010','Jl. Dramaga 5, Bogor','Dosen');
/*!40000 ALTER TABLE `wali` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'alto_bimbel'
--

--
-- Dumping routines for database 'alto_bimbel'
--

--
-- Current Database: `alto_bimbel`
--

USE `alto_bimbel`;

--
-- Final view structure for view `v_tagihan`
--

/*!50001 DROP VIEW IF EXISTS `v_tagihan`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_tagihan` AS select `p`.`pendaftaran_id` AS `pendaftaran_id`,`p`.`siswa_id` AS `siswa_id`,`p`.`kelas_id` AS `kelas_id`,cast(`p`.`harga_saat_daftar` * (100 - `p`.`persen_diskon`) / 100 + `p`.`biaya_pendaftaran` as decimal(12,2)) AS `total_tagihan`,coalesce(sum(case when `a`.`status_bayar` = 'LUNAS' then `a`.`nominal` end),0) AS `total_dibayar` from (`pendaftaran` `p` left join `angsuran` `a` on(`a`.`pendaftaran_id` = `p`.`pendaftaran_id`)) group by `p`.`pendaftaran_id`,`p`.`siswa_id`,`p`.`kelas_id`,`p`.`harga_saat_daftar`,`p`.`persen_diskon`,`p`.`biaya_pendaftaran` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
