# Aplikasi Web CRUD ALTO Gunung Batu

Proyek Basis Data Fase 4 Bagian B, Kelompok 1. Aplikasi PHP native untuk proses bisnis
**pendaftaran siswa dan pembayaran angsuran** di atas basis data `alto_bimbel` dari Fase 3.

## Kebutuhan

- XAMPP (atau Apache + PHP 8.1 ke atas dengan ekstensi `mysqli`)
- MariaDB 10.4 ke atas atau MySQL 8 (CHECK constraint, trigger, dan view dipakai)

## Cara menjalankan

1. Jalankan Apache dan MySQL dari XAMPP Control Panel.
2. Salin folder ini ke `C:\xampp\htdocs\alto` (nama folder bebas).
3. Impor basis data, pilih salah satu:
   - phpMyAdmin: buka `http://localhost/phpmyadmin`, menu **Import**, pilih
     `database/alto_bimbel.sql`, lalu **Go**. File ini membuat ulang database `alto_bimbel`.
   - Baris perintah: `C:\xampp\mysql\bin\mysql -u root < database\alto_bimbel.sql`
4. Bila user atau password MySQL bukan `root` tanpa password, ubah konstanta di
   `config/db.php` (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`).
5. Buka `http://localhost/alto/` di browser.

## Struktur folder

```
config/db.php       koneksi mysqli + fungsi bantu (escape, flash, CSRF, pesan error DB)
config/aturan.php   aturan bisnis pendaftaran dan angsuran yang dipakai bersama
layout/             header.php, footer.php, style.css
index.php           menu utama dan ringkasan (keterisian kelas, tunggakan)
siswa/              index (daftar + cari), create, edit, delete
pendaftaran/        index, create, edit, delete
angsuran/           index (per pendaftaran / daftar belum lunas), create, edit (catat bayar), delete
database/           alto_bimbel.sql (export mysqldump: tabel, data, trigger, view)
```

## Catatan aturan bisnis

Tagihan satu pendaftaran dihitung dari view `v_tagihan`:
$\text{tagihan} = \text{harga} \times \frac{100 - \text{diskon}}{100} + \text{biaya pendaftaran}$.

Trigger Fase 3 berjalan `BEFORE INSERT` dan menolak pendaftaran ke kelas penuh, pendaftaran
aktif kedua pada periode yang sama, pencatat yang bukan staf marketing, serta angsuran yang
melebihi tagihan atau jatuh tempo sebelum tanggal daftar. Pesan dari trigger ditampilkan di
atas form. Karena trigger tidak berjalan saat `UPDATE`, halaman edit pendaftaran dan edit
angsuran memeriksa aturan yang sama di PHP sebelum menyimpan.

Semua query memakai prepared statement. Penghapusan dikirim lewat POST dengan token CSRF dan
dikonfirmasi dengan `confirm()`.
