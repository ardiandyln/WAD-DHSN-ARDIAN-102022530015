CREATE DATABASE IF NOT EXISTS rental_mobil
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE rental_mobil;

CREATE TABLE IF NOT EXISTS paket_rental (
    id_paket     INT AUTO_INCREMENT PRIMARY KEY,
    nama_paket   VARCHAR(100) NOT NULL UNIQUE,
    jenis_paket  ENUM('Lepas Kunci', 'All-in', 'Luar Kota') NOT NULL,
    durasi       TINYINT UNSIGNED NOT NULL,
    harga        INT UNSIGNED NOT NULL,
    fasilitas    SET('Sopir', 'BBM', 'Tol & Parkir', 'Asuransi') DEFAULT NULL,
    ketentuan    TEXT NOT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT cek_durasi CHECK (durasi BETWEEN 1 AND 30),
    CONSTRAINT cek_harga  CHECK (harga >= 100000)
) ENGINE = InnoDB;

INSERT IGNORE INTO paket_rental (nama_paket, jenis_paket, durasi, harga, fasilitas, ketentuan) VALUES
('Paket Hemat Weekend', 'Lepas Kunci', 2, 350000, 'Asuransi',
 'Wajib menyerahkan KTP dan SIM A asli. Denda keterlambatan Rp 50.000 per jam.'),
('Paket Keluarga', 'All-in', 3, 1500000, 'Sopir,BBM,Asuransi',
 'Maksimal 7 penumpang. Pemakaian 12 jam per hari, lebih dari itu dikenakan biaya overtime.'),
('Paket Mudik Jawa-Bali', 'Luar Kota', 7, 4200000, 'Sopir,BBM,Tol & Parkir',
 'Biaya penginapan sopir ditanggung penyewa. Wajib konfirmasi rute 2 hari sebelum berangkat.');
