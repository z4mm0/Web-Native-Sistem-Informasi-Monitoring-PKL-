-- table jurusan
CREATE TABLE IF NOT EXISTS `jurusan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- sample jurusan
INSERT INTO `jurusan` (`nama`) VALUES
('Teknik Komputer Jaringan'),
('Rekayasa Perangkat Lunak'),
('Multimedia'),
('Akuntansi');
-- PKL Monitor schema
CREATE DATABASE IF NOT EXISTS `pkl_monitor` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pkl_monitor`;

-- table tempat pkl
CREATE TABLE IF NOT EXISTS `tbl_tempat_pkl` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(200) NOT NULL,
  `alamat` TEXT,
  `kontak` VARCHAR(100),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- table siswa
CREATE TABLE IF NOT EXISTS `tbl_siswa` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nis` VARCHAR(50) NOT NULL,
  `nama` VARCHAR(200) NOT NULL,
  `kelas` VARCHAR(50) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `jurusan_id` INT DEFAULT NULL,
  `tempat_pkl_id` INT DEFAULT NULL,
  `jenis_kelamin` ENUM('L','P') DEFAULT 'L',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`jurusan_id`) REFERENCES `jurusan`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`tempat_pkl_id`) REFERENCES `tbl_tempat_pkl`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- table penilaian (assessment)
CREATE TABLE IF NOT EXISTS `tbl_penilaian` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `siswa_id` INT NOT NULL,
  `tempat_id` INT DEFAULT NULL,
  `nilai_kehadiran` INT DEFAULT 0,
  `nilai_sikap` INT DEFAULT 0,
  `nilai_keterampilan` INT DEFAULT 0,
  `catatan` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`siswa_id`) REFERENCES `tbl_siswa`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`tempat_id`) REFERENCES `tbl_tempat_pkl`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- sample data
-- contoh data siswa, sesuaikan id jurusan dengan data jurusan di atas
INSERT INTO `tbl_siswa` (`nis`,`nama`,`kelas`,`password`,`jurusan_id`,`jenis_kelamin`) VALUES
('1001','Andi Santoso','XI-A','password123',1,'L'),
('1002','Siti Aminah','XI-B','password123',2,'P');

INSERT INTO `tbl_tempat_pkl` (`nama`,`alamat`,`kontak`) VALUES
('CV. Maju Jaya','Jl. Merdeka No.1','(031) 123456'),
('PT. Solusi Teknologi','Jl. Kemerdekaan No.5','(031) 654321');

INSERT INTO `tbl_penilaian` (`siswa_id`,`tempat_id`,`nilai_kehadiran`,`nilai_sikap`,`nilai_keterampilan`,`catatan`) VALUES
(1,1,90,85,88,'Perkembangan baik'),
(2,2,95,90,92,'Sangat konsisten');

-- table aktivitas harian siswa
CREATE TABLE IF NOT EXISTS `tbl_aktivitas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `siswa_id` INT NOT NULL,
  `tanggal` DATE NOT NULL,
  `jurusan` VARCHAR(100) DEFAULT NULL,
  `uraian` TEXT,
  `foto` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`siswa_id`) REFERENCES `tbl_siswa`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- sample aktivitas
INSERT INTO `tbl_aktivitas` (`siswa_id`,`tanggal`,`jurusan`,`uraian`,`foto`) VALUES
(1,'2025-11-01','Teknik Komputer Jaringan','Mengamati instalasi jaringan pada kantor.',''),
(2,'2025-11-02','Rekayasa Perangkat Lunak','Mencatat hasil debugging dan perbaikan modul login.','');

-- add thumbnail column if not present
ALTER TABLE `tbl_aktivitas` ADD COLUMN IF NOT EXISTS `foto_thumb` VARCHAR(255) DEFAULT NULL;
