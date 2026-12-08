CREATE DATABASE IF NOT EXISTS db_pengaduan_ceria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_pengaduan_ceria;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    username VARCHAR(80) NOT NULL UNIQUE,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','petugas','pelapor') NOT NULL DEFAULT 'pelapor',
    phone VARCHAR(30) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS complaints (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reporter_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(180) NOT NULL,
    image_path VARCHAR(255) NULL,
    status ENUM('menunggu','diproses','selesai','ditolak') NOT NULL DEFAULT 'menunggu',
    response TEXT NULL,
    handled_by INT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_complaints_reporter FOREIGN KEY (reporter_id) REFERENCES users(id) ON DELETE RESTRICT,
    CONSTRAINT fk_complaints_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    CONSTRAINT fk_complaints_handler FOREIGN KEY (handled_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_complaints_status_created (status, created_at),
    INDEX idx_complaints_reporter_created (reporter_id, created_at)
) ENGINE=InnoDB;

INSERT IGNORE INTO categories (name, description) VALUES
('Sarana Prasarana', 'Fasilitas, ruang kelas, meja, kursi, dan perlengkapan sekolah'),
('Kebersihan', 'Kebersihan dan kenyamanan lingkungan sekolah'),
('Keamanan', 'Keamanan dan keselamatan warga sekolah'),
('Pembelajaran', 'Kegiatan belajar mengajar dan kebutuhan pembelajaran'),
('Lainnya', 'Pengaduan lain yang berkaitan dengan lingkungan sekolah');

-- Akun demo: password untuk ketiga akun adalah "password".
INSERT IGNORE INTO users (name, username, email, password, role) VALUES
('Admin SMK PGRI 2', 'admin', 'admin@sekolah.test', '$2y$10$Cvb6iWc.52xRSn4qLJSDUeuGsuE5EdSt.pENobFTTG9svOoerTNre', 'admin'),
('Budi Santoso', 'petugas', 'petugas@sekolah.test', '$2y$10$Cvb6iWc.52xRSn4qLJSDUeuGsuE5EdSt.pENobFTTG9svOoerTNre', 'petugas'),
('Siswa Sterida', 'siswa', 'siswa@sekolah.test', '$2y$10$Cvb6iWc.52xRSn4qLJSDUeuGsuE5EdSt.pENobFTTG9svOoerTNre', 'pelapor');
