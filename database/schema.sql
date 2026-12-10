CREATE DATABASE IF NOT EXISTS db_klinik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_klinik;

CREATE TABLE IF NOT EXISTS pasien (
 id_pasien INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(100) NOT NULL,
 tgl_lahir DATE NOT NULL,
 jenis_kelamin ENUM('L','P') NOT NULL,
 alamat TEXT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS dokter (
 id_dokter INT AUTO_INCREMENT PRIMARY KEY,
 nama_dokter VARCHAR(100) NOT NULL,
 spesialis VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kunjungan (
 id_kunjungan INT AUTO_INCREMENT PRIMARY KEY,
 id_pasien INT NOT NULL,
 id_dokter INT NOT NULL,
 tgl_kunjungan DATE NOT NULL,
 diagnosa TEXT NOT NULL,
 biaya DECIMAL(12,2) NOT NULL,
 CONSTRAINT fk_kunjungan_pasien FOREIGN KEY (id_pasien) REFERENCES pasien(id_pasien),
 CONSTRAINT fk_kunjungan_dokter FOREIGN KEY (id_dokter) REFERENCES dokter(id_dokter),
 CONSTRAINT chk_biaya CHECK (biaya > 0)
) ENGINE=InnoDB;
