====================================================
 CHRONOSTORE - TOKO JAM TANGAN ONLINE
 Project: HTML + CSS + JavaScript + PHP
 Penyimpanan Data: File .txt (tanpa database)
====================================================

DAFTAR ISI PROJECT
-------------------
- index.php            -> Halaman utama (katalog produk, pencarian, filter kategori)
- product.php           -> Halaman detail produk
- register.php          -> Halaman daftar akun
- login.php              -> Halaman login
- logout.php             -> Proses logout
- dashboard.php          -> Dashboard user (setelah login): profil & riwayat pesanan
- cart.php                -> Halaman keranjang belanja
- add_to_cart.php        -> Proses tambah produk ke keranjang
- remove_from_cart.php   -> Proses hapus produk dari keranjang
- checkout.php            -> Halaman checkout & buat pesanan
- includes/functions.php -> Semua fungsi baca/tulis data .txt (pengganti database)
- includes/header.php    -> Template navbar
- includes/footer.php    -> Template footer
- css/style.css           -> Semua styling website
- js/script.js             -> Interaksi JS (menu mobile, validasi, konfirmasi hapus)
- data/users.txt          -> Data akun user (username, password terenkripsi, dll)
- data/products.txt       -> Data produk jam tangan
- data/orders.txt         -> Data transaksi/pesanan
- images/                  -> Folder untuk menyimpan gambar produk

CARA MENJALANKAN (LOCAL - XAMPP/LARAGON)
------------------------------------------
1. Install XAMPP / Laragon (sudah termasuk PHP & Apache).
2. Copy folder "toko-jam" ke dalam folder htdocs (XAMPP) atau www (Laragon).
   Contoh: C:\xampp\htdocs\toko-jam
3. Jalankan Apache dari Control Panel XAMPP/Laragon.
4. Buka browser, akses: http://localhost/toko-jam/
5. Pastikan folder "data" memiliki izin tulis (writable) agar
   pendaftaran user & transaksi bisa tersimpan.

CATATAN PENTING
-----------------
1. FORMAT DATA TXT
   Data disimpan dengan pemisah karakter "|" (pipe), contoh isi users.txt:
   1|budi123|$2y$10$hash...|budi@email.com|Budi Santoso|08123456789|Jl. Mawar No.1|2025-01-01 10:00:00

   Data pesanan (orders.txt) menyimpan daftar produk dalam format
   base64(json_encode(...)) agar aman disimpan dalam satu baris teks.

2. GAMBAR PRODUK
   Nama file gambar produk mengacu ke folder "images/".
   Silakan tambahkan file gambar sesuai nama yang tertulis di data/products.txt
   (misal: rolex-submariner.jpg, casio-gshock.jpg, dst).
   Jika gambar tidak ditemukan, sistem otomatis menampilkan gambar placeholder.

3. KEAMANAN PASSWORD
   Password user dienkripsi menggunakan password_hash() bawaan PHP,
   BUKAN disimpan dalam bentuk teks biasa.

4. FITUR YANG TERSEDIA
   - Registrasi & Login user
   - Dashboard user: lihat & edit profil, riwayat pesanan, statistik belanja
   - Katalog produk dengan pencarian & filter kategori
   - Keranjang belanja (session-based)
   - Checkout dengan pilihan metode pembayaran
   - Stok produk otomatis berkurang saat checkout berhasil

5. PENGEMBANGAN LANJUTAN (opsional, jika ingin ditambahkan)
   - Halaman admin untuk kelola produk (CRUD)
   - Upload gambar produk melalui form
   - Fitur lupa password
   - Rating & ulasan produk

SELAMAT MENGEMBANGKAN PROJECT INI!
====================================================
