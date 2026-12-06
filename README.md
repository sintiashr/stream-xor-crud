# Aplikasi CRUD MySQL dengan Kriptografi Simetris Stream XOR

Aplikasi sederhana berbasis **PHP 8+ dan MySQL/MariaDB** untuk simulasi Create, Read, Update, dan Delete. Setiap data teks dienkripsi menggunakan Stream XOR sebelum masuk ke database, lalu didekripsi ketika dibaca oleh aplikasi.

## Fitur
- **Create:** menerima nama, email, dan catatan; mengenkripsi ketiganya; menyimpan ciphertext ke MySQL.
- **Read:** mengambil ciphertext dari MySQL, mendekripsinya, lalu menampilkan plaintext.
- **Update:** mengenkripsi nilai baru sebelum memperbarui record.
- **Delete:** menghapus record berdasarkan ID.
- Menggunakan PDO prepared statements dan escaping HTML untuk mengurangi risiko SQL injection dan XSS dasar.

## Struktur folder

```text
stream-xor-crud/
├── assets/
│   └── style.css
├── config.php
├── crypto.php
├── index.php
├── database.sql
└── README.md
```

## Cara kerja Stream XOR

Untuk setiap byte plaintext `P[i]`, aplikasi melakukan operasi XOR dengan byte kunci `K[i mod panjang_kunci]`:

```text
C[i] = P[i] XOR K[i mod panjang_kunci]
P[i] = C[i] XOR K[i mod panjang_kunci]
```

Sifat XOR menyebabkan operasi yang sama dapat digunakan untuk enkripsi dan dekripsi karena `(A XOR B) XOR B = A`.

Ciphertext berupa byte biner kemudian diubah menjadi Base64 agar dapat disimpan di kolom `TEXT` MySQL. Base64 hanya encoding, bukan enkripsi.

## Persiapan
1. Install XAMPP (Apache dan MySQL) atau PHP + MySQL/MariaDB.
2. Pastikan PHP memiliki ekstensi `pdo_mysql`.
3. Letakkan folder `stream-xor-crud` di dalam `C:\\xampp\\htdocs\\` (Windows).
4. Jalankan Apache dan MySQL dari XAMPP Control Panel.

## Membuat database
### Melalui phpMyAdmin
1. Buka `http://localhost/phpmyadmin`.
2. Klik tab **Databases**.
3. Buat database baru dengan nama `stream_xor_crud`.
4. Klik database `stream_xor_crud` yang sudah dibuat.
5. Pilih tab **Import**.
6. Pilih file `database.sql` dari folder proyek.
7. Klik **Import/Go** dan tunggu hingga proses selesai.

### Melalui terminal (opsional)
Pastikan database `stream_xor_crud` sudah dibuat terlebih dahulu, kemudian jalankan:

```bash
mysql -u root stream_xor_crud < database.sql
```

Jika MySQL lokal tidak menggunakan password, hilangkan `-p` dari perintah tersebut.

2. Pilih tab **Import**.
3. Pilih file `database.sql` dari folder proyek.
4. Klik **Import/Go**.

### Melalui terminal (opsional)
```bash
mysql -u root < database.sql
```
Jika MySQL lokal tidak menggunakan password, hilangkan `-p` atau tekan Enter saat diminta.


## Konfigurasi koneksi
Buka `config.php`, sesuaikan bagian berikut dengan konfigurasi MySQL lokal:

```php
const DB_HOST = '127.0.0.1';
const DB_NAME = 'stream_xor_crud';
const DB_USER = 'root';
const DB_PASS = '';
const XOR_KEY = 'KunciRahasiaDemo-2026';
```

Pastikan `XOR_KEY` tidak kosong. Untuk percobaan, gunakan kunci yang sama selama data dibuat dan dibaca. Jika kunci diganti, data lama tidak akan dapat didekripsi dengan benar.

## Menjalankan aplikasi
1. Pastikan Apache dan MySQL aktif.
2. Buka browser.
3. Akses `http://localhost/stream-xor-crud/`.
4. Isi Nama, Email, dan Catatan, lalu klik **Tambah Data**.
5. Data akan muncul pada tabel setelah ciphertext dibaca dan didekripsi.
6. Klik **Edit** untuk mengubah data.
7. Klik **Hapus** untuk menghapus data.

## Cara membuktikan data di database terenkripsi
1. Buka phpMyAdmin.
2. Pilih database `stream_xor_crud`, lalu tabel `contacts`.
3. Perhatikan kolom `name_enc`, `email_enc`, dan `note_enc`.
4. Nilainya berupa teks Base64 dari ciphertext, bukan nama/email/catatan asli.
5. Bandingkan dengan tabel aplikasi yang menampilkan plaintext setelah proses dekripsi.

## Penjelasan alur CRUD

```text
CREATE:
Input pengguna -> XOR Encrypt -> Base64 -> INSERT ke MySQL

READ:
SELECT dari MySQL -> Base64 Decode -> XOR Decrypt -> Tampilkan

UPDATE:
Input baru -> XOR Encrypt -> Base64 -> UPDATE MySQL

DELETE:
ID record -> DELETE dari MySQL
```

## Contoh sederhana algoritma
Misalkan byte plaintext adalah `A` dan byte kunci adalah `K`:
- Enkripsi: `A XOR K` menghasilkan ciphertext.
- Dekripsi: `ciphertext XOR K` menghasilkan kembali `A`.

Implementasi PHP berada di `crypto.php`, yaitu fungsi `xorEncrypt()` dan `xorDecrypt()`.

## Catatan keamanan dan batasan
Implementasi ini dibuat untuk **simulasi pembelajaran**, bukan perlindungan data nyata:
- Kunci diulang untuk setiap byte; pola ini dapat dianalisis dan tidak aman untuk data panjang.
- Tidak ada nonce/keystream unik dan tidak ada autentikasi/integritas ciphertext.
- Jika satu kunci dipakai berulang, pola plaintext dapat bocor.
- Jangan gunakan untuk password, data pribadi, atau sistem produksi. Untuk aplikasi nyata, gunakan algoritma teruji seperti libsodium (misalnya XChaCha20-Poly1305) atau AES-GCM, dengan pengelolaan kunci yang benar.

## Mengunggah ke GitHub

Repository proyek:  
https://github.com/sintiashr/stream-xor-crud

Untuk memperbarui repository GitHub setelah melakukan perubahan pada file proyek, jalankan perintah berikut melalui terminal di direktori proyek:

```bash
git add .
git commit -m "Memperbarui dokumentasi dan database"
git push origin main
```

Pastikan seluruh file program, file `database.sql`, dan `README.md` sudah tersedia di repository GitHub.

Jalankan dari direktori proyek:

```bash
git init
git add .
git commit -m "Membuat aplikasi CRUD MySQL dengan Stream XOR"
git branch -M main
git remote add origin https://github.com/USERNAME/stream-xor-crud.git
git push -u origin main
```

Ganti `USERNAME` dengan username GitHub dan buat repository kosong bernama `stream-xor-crud` terlebih dahulu. Jangan mengunggah kredensial database atau kunci rahasia untuk penggunaan nyata.
