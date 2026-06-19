-- ============================================================
-- DATABASE: manajemen_tugas
-- SMK Wikrama - Aplikasi Manajemen Tugas
-- Jalankan file ini di phpMyAdmin atau MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS manajemen_tugas 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

USE manajemen_tugas;

-- ------------------------------------------------------------
-- Tabel: users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id_user    INT AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100)  NOT NULL,
    username   VARCHAR(50)   UNIQUE NOT NULL,
    password   VARCHAR(255)  NOT NULL,
    role       VARCHAR(50)   DEFAULT 'Siswa',
    created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabel: tugas_user
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tugas_user (
    id_tugas   INT AUTO_INCREMENT PRIMARY KEY,
    id_user    INT           NOT NULL,
    nama_tugas VARCHAR(255)  NOT NULL,
    deskripsi  TEXT,
    deadline   DATE,
    status     ENUM('belum','selesai') DEFAULT 'belum',
    created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Data contoh (opsional, hapus jika tidak diperlukan)
-- Password untuk semua akun contoh: "password123"
-- ------------------------------------------------------------
INSERT INTO users (nama, username, password, role) VALUES
('Admin Wikrama', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin'),
('Budi Santoso',  'budi',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Siswa');

-- Catatan: Hash di atas adalah bcrypt dari string "password"
-- Ganti dengan password_hash() PHP untuk password kustom
