-- Data contoh. Aman diimpor ulang: id eksplisit + INSERT IGNORE (tidak membuat duplikat).
USE db_klinik;

INSERT IGNORE INTO dokter (id_dokter, nama_dokter, spesialis) VALUES
(1,'dr. Andi Pratama','Umum'),
(2,'dr. Siti Rahma','Anak'),
(3,'dr. Budi Santoso','Penyakit Dalam'),
(4,'dr. Rina Amelia','Kandungan'),
(5,'dr. Dimas Putra','Kulit dan Kelamin'),
(6,'dr. Maya Lestari','Umum'),
(7,'dr. Rizky Firmansyah','Gigi');

INSERT IGNORE INTO pasien (id_pasien,nama,tgl_lahir,jenis_kelamin,alamat) VALUES
(1,'Ahmad Fauzi','1990-05-12','L','Surabaya'),
(2,'Siti Aminah','1985-08-21','P','Sidoarjo'),
(3,'Budi Hartono','1955-03-10','L','Surabaya'),
(4,'Dewi Anggraini','2000-11-15','P','Gresik'),
(5,'Rudi Setiawan','1960-07-25','L','Mojokerto'),
(6,'Nina Permata','1995-02-18','P','Surabaya'),
(7,'Agus Salim','1948-09-05','L','Lamongan'),
(8,'Putri Maharani','2010-06-30','P','Sidoarjo'),
(9,'Fajar Nugroho','1975-12-01','L','Surabaya'),
(10,'Lina Marlina','1988-04-17','P','Gresik');

INSERT IGNORE INTO kunjungan (id_kunjungan,id_pasien,id_dokter,tgl_kunjungan,diagnosa,biaya) VALUES
(1,1,1,'2026-11-01','Demam',150000),
(2,2,2,'2026-11-02','ISPA',200000),
(3,3,3,'2026-11-03','Hipertensi',250000),
(4,4,1,'2026-11-04','Demam',150000),
(5,5,3,'2026-11-05','Diabetes',300000),
(6,1,1,'2026-11-06','ISPA',150000),
(7,6,4,'2026-11-07','Pemeriksaan rutin',250000),
(8,7,3,'2026-11-08','Nyeri sendi',300000),
(9,8,2,'2026-11-09','Demam',200000),
(10,9,5,'2026-11-10','Alergi kulit',175000),
(11,10,1,'2026-11-11','Sakit kepala',150000),
(12,1,1,'2026-11-12','Pemeriksaan lanjutan',150000),
(13,2,2,'2026-11-13','Kontrol kesehatan',200000),
(14,3,3,'2026-11-13','Hipertensi',250000),
(15,5,3,'2026-11-13','Diabetes',300000),
(16,1,1,'2026-11-13','Kontrol flu',150000);
