-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_siswa_kursus
CREATE DATABASE IF NOT EXISTS `db_siswa_kursus` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_siswa_kursus`;

-- Dumping structure for table db_siswa_kursus.course_mentor
CREATE TABLE IF NOT EXISTS `course_mentor` (
  `id` int NOT NULL AUTO_INCREMENT,
  `course_id` int NOT NULL,
  `mentor_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`),
  KEY `mentor_id` (`mentor_id`),
  CONSTRAINT `course_mentor_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `kelas` (`id_kelas`) ON DELETE CASCADE,
  CONSTRAINT `course_mentor_ibfk_2` FOREIGN KEY (`mentor_id`) REFERENCES `mentors` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_siswa_kursus.course_mentor: ~0 rows (approximately)

-- Dumping structure for table db_siswa_kursus.kelas
CREATE TABLE IF NOT EXISTS `kelas` (
  `id_kelas` int NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(100) NOT NULL,
  `deskripsi` text,
  `bahasa` varchar(20) DEFAULT NULL,
  `status_operasional` enum('Berjalan','Lulus','Nonaktif') DEFAULT 'Berjalan',
  `paket_jadwal` varchar(100) DEFAULT NULL,
  `id_mentor` int DEFAULT NULL,
  PRIMARY KEY (`id_kelas`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_siswa_kursus.kelas: ~2 rows (approximately)
INSERT IGNORE INTO `kelas` (`id_kelas`, `nama_kelas`, `deskripsi`, `bahasa`, `status_operasional`, `paket_jadwal`, `id_mentor`) VALUES
	(8, 'BA 1', 'dytjnv', 'Bahasa Arab', 'Berjalan', 'Paket B (Siang)', 10),
	(9, 'BA 2', 'sdhtj', 'Bahasa Arab', 'Berjalan', 'Paket A (Pagi)', 9),
	(11, 'BI !', 'Program intensif yang berfokus pada penguasaan struktur bahasa, literasi, dan pengembangan kompetensi akademis. Kelas ini membimbing siswa untuk memahami konsep mendalam, meningkatkan kemampuan analisis teks, serta mempersiapkan siswa menghadapi standar kompetensi bahasa yang lebih tinggi.', 'Bahasa Inggris', 'Berjalan', 'Paket B (Siang)', 5);

-- Dumping structure for table db_siswa_kursus.mentors
CREATE TABLE IF NOT EXISTS `mentors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `keahlian` varchar(50) NOT NULL,
  `bio` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_siswa_kursus.mentors: ~10 rows (approximately)
INSERT IGNORE INTO `mentors` (`id`, `nama`, `keahlian`, `bio`) VALUES
	(1, 'John Smith', 'Bahasa Inggris', 'Native speaker dengan pengalaman 5 tahun.'),
	(2, 'Sarah Johnson', 'Bahasa Inggris', 'Spesialis TOEFL dan IELTS.'),
	(3, 'Michael Brown', 'Bahasa Inggris', 'Fokus pada conversational English.'),
	(4, 'Emily Davis', 'Bahasa Inggris', 'Ahli Business English.'),
	(5, 'David Wilson', 'Bahasa Inggris', 'Pengajar Grammar tingkat lanjut.'),
	(6, ' Ahmad', 'Bahasa Arab', 'Pakar Nahwu dan Shorof.'),
	(7, ' Fatimah', 'Bahasa Arab', 'Spesialis percakapan bahasa Arab.'),
	(8, ' Yusuf', 'Bahasa Arab', 'Pengajar kitab kuning dan sastra.'),
	(9, ' Khadijah', 'Bahasa Arab', 'Fokus pada pemahaman Al-Quran.'),
	(10, ' Ibrahim', 'Bahasa Arab', 'Ahli tajwid dan bahasa arab modern.');

-- Dumping structure for table db_siswa_kursus.siswa
CREATE TABLE IF NOT EXISTS `siswa` (
  `id_siswa` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nis` varchar(20) DEFAULT NULL,
  `nama_siswa` varchar(100) DEFAULT NULL,
  `id_kelas` int DEFAULT NULL,
  `tanggal_daftar` date DEFAULT NULL,
  `jenis_kelamin` varchar(20) DEFAULT NULL,
  `alamat` text,
  `email` varchar(100) DEFAULT NULL,
  `whatsapp` varchar(20) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_siswa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_siswa_kursus.siswa: ~1 rows (approximately)
INSERT IGNORE INTO `siswa` (`id_siswa`, `nis`, `nama_siswa`, `id_kelas`, `tanggal_daftar`, `jenis_kelamin`, `alamat`, `email`, `whatsapp`, `foto_profil`) VALUES
	('ID-00006', '0', 'unaaaa', 8, '2026-07-04', 'Perempuan', 'semeru', 'nadivanathania3@gmail.com', '0987654321', '332fa5007c607566049b4887b757c60f3f1e6eb8.png'),
	('ID-00007', '0', 'natha', 9, '2026-07-01', 'Perempuan', 'Jember', 'nadivanathania3@gmail.com', '085123456789', '2ae014a9174592a83e6068395dee93378620b4aa.jpg');

-- Dumping structure for table db_siswa_kursus.users
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama_user` varchar(100) DEFAULT NULL,
  `hak_akses` enum('Administrator') DEFAULT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_siswa_kursus.users: ~0 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
