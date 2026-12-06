<?php
declare(strict_types=1);

/*
 * Konfigurasi aplikasi.
 * Ubah kredensial database sesuai pengaturan MySQL lokal.
 * Untuk tugas kuliah, kunci demo disimpan di sini. Jangan lakukan ini
 * pada aplikasi produksi; gunakan environment variable / secret manager.
 */
const DB_HOST = '127.0.0.1';
const DB_NAME = 'stream_xor_crud';
const DB_USER = 'root';
const DB_PASS = '';

const XOR_KEY = 'KunciRahasiaDemo-2026';

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
