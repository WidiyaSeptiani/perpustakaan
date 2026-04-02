-- ============================================================
-- Migration: Tambah fitur Kategori Buku
-- Jalankan query ini di database 'perpustakaan'
-- ============================================================

-- 1. Buat tabel kategori
CREATE TABLE IF NOT EXISTS `kategori` (
  `ID_KATEGORI`   VARCHAR(10) NOT NULL PRIMARY KEY,
  `NAMA_KATEGORI` VARCHAR(100) NOT NULL,
  `KETERANGAN`    TEXT,
  `D_CREATED`     VARCHAR(10)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 2. Tambah kolom KATEGORI di tabel buku (opsional, jika belum ada)
ALTER TABLE `buku` ADD COLUMN IF NOT EXISTS `KATEGORI` VARCHAR(100) DEFAULT NULL;

-- Data kategori awal (opsional)
INSERT IGNORE INTO `kategori` VALUES ('KAT001','Fiksi','Buku fiksi dan novel',CURDATE());
INSERT IGNORE INTO `kategori` VALUES ('KAT002','Non-Fiksi','Buku non-fiksi dan referensi',CURDATE());
INSERT IGNORE INTO `kategori` VALUES ('KAT003','Sains','Buku ilmu pengetahuan alam',CURDATE());
INSERT IGNORE INTO `kategori` VALUES ('KAT004','Teknologi','Buku teknologi dan komputer',CURDATE());
INSERT IGNORE INTO `kategori` VALUES ('KAT005','Sejarah','Buku sejarah dan budaya',CURDATE());
