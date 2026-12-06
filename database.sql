-- Database dump: stream_xor_crud
CREATE DATABASE IF NOT EXISTS stream_xor_crud
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE stream_xor_crud;

DROP TABLE IF EXISTS contacts;
CREATE TABLE contacts (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name_enc TEXT NOT NULL,
    email_enc TEXT NOT NULL,
    note_enc TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB;

-- Tidak ada data contoh agar pengguna dapat mencoba proses Create sendiri.
-- Kolom *_enc menyimpan ciphertext hasil XOR yang sudah di-Base64.
