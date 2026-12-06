<?php
declare(strict_types=1);

/**
 * Stream XOR sederhana untuk demonstrasi:
 * setiap byte plaintext di-XOR dengan byte kunci secara berulang.
 * Hasil biner di-Base64 agar aman disimpan di kolom teks MySQL.
 *
 * PENTING: ini bukan enkripsi aman untuk penggunaan nyata. Kunci berulang
 * dapat dianalisis, tidak ada autentikasi/integritas, dan kunci harus dirahasiakan.
 */
function xorEncrypt(string $plainText, string $key = XOR_KEY): string
{
    if ($key === '') {
        throw new InvalidArgumentException('Kunci XOR tidak boleh kosong.');
    }

    $input = $plainText;
    $keyLength = strlen($key);
    $output = '';

    for ($i = 0, $length = strlen($input); $i < $length; $i++) {
        $output .= chr(ord($input[$i]) ^ ord($key[$i % $keyLength]));
    }

    return base64_encode($output);
}

function xorDecrypt(string $cipherText, string $key = XOR_KEY): string
{
    if ($key === '') {
        throw new InvalidArgumentException('Kunci XOR tidak boleh kosong.');
    }

    $input = base64_decode($cipherText, true);
    if ($input === false) {
        throw new InvalidArgumentException('Ciphertext Base64 tidak valid.');
    }

    $keyLength = strlen($key);
    $output = '';

    for ($i = 0, $length = strlen($input); $i < $length; $i++) {
        $output .= chr(ord($input[$i]) ^ ord($key[$i % $keyLength]));
    }

    return $output;
}
