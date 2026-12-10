USE db_klinik;

CREATE TABLE IF NOT EXISTS log_koreksi_kunjungan (
    id_log BIGINT AUTO_INCREMENT PRIMARY KEY,
    id_kunjungan INT NOT NULL,
    data_sebelum JSON NOT NULL,
    data_sesudah JSON NOT NULL,
    waktu_koreksi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_log_kunjungan (id_kunjungan),
    CONSTRAINT fk_log_kunjungan
        FOREIGN KEY (id_kunjungan) REFERENCES kunjungan(id_kunjungan)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;
