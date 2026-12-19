# Praktikum 7 - Pemrograman Server-Side dengan PHP

## Tujuan

- Memahami perbedaan pemrosesan client-side dan server-side.
- Mengenali sintaks PHP dan menjalankan file PHP melalui server lokal.
- Menggunakan variabel, tipe data, operator, percabangan, perulangan, dan function.
- Menerima dan memproses data form HTML dengan metode GET dan POST.
- Melakukan validasi dan sanitasi input di sisi server sebelum data ditampilkan.
- Membangun formulir data mahasiswa yang menerima, memvalidasi, dan menampilkan kembali data pengguna.

## Perangkat

- Windows 11
- PHP 8.3.30 (Laragon)
- Browser: Microsoft Edge
- Editor: Visual Studio Code
- Server lokal: Laragon (Apache + PHP 8.3.30), proyek di `C:\laragon\www\Lab7Web_PHP`

## Cara Menjalankan

1. Buka aplikasi Laragon, lalu klik **Start All** sampai Apache dan PHP berstatus berjalan.
2. Salin folder `Lab7Web_PHP` ke `C:\laragon\www\` sehingga menjadi `C:\laragon\www\Lab7Web_PHP`.
3. Buka `http://localhost/Lab7Web_PHP/` di browser. Laragon juga biasanya menyediakan alamat `http://lab7web_php.test`.
4. Jangan membuka file PHP dengan klik ganda; file PHP harus diproses Apache.
5. Pilih latihan dari daftar di halaman utama.

## Struktur File

```text
Lab7Web_PHP/
├── index.php            # Latihan 1: menjalankan PHP + daftar latihan
├── latihan2.php         # Latihan 2: variabel, operator, percabangan + rata-rata
├── latihan3.php         # Latihan 3: perulangan dan array
├── latihan4.php         # Latihan 4: function (diskon, luas, kelulusan, format Rupiah)
├── latihan5.php         # Latihan 5: form GET + pencarian nama di array
├── latihan6.php         # Latihan 6: form POST nama dan program studi
├── latihan7.php         # Latihan 7: pengolahan data barang, harga, jumlah
├── mini_project.php     # Mini Project: Formulir Data Mahasiswa
├── style.css            # Gaya tampilan bersama
├── screenshots/         # Bukti screenshot tiap latihan dan validasi form
└── README.md
```

## Ringkasan Hasil

### Latihan 1 - Menjalankan PHP (`index.php`)

![Latihan 1](screenshots/01-index.png)

Halaman menampilkan "PHP berhasil dijalankan." dan waktu server dari `date()`. Kode PHP tidak tampil sebagai teks di browser.

### Latihan 2 - Variabel, operator, dan percabangan (`latihan2.php`)

![Latihan 2](screenshots/02-latihan2.png)

Dengan `$tugas = 85`, `$uts = 78`, `$uas = 90`, nilai akhirnya `85*0.30 + 78*0.30 + 90*0.40 = 84.90` dan predikatnya **B**. Rata-rata tiga komponen (eksperimen mandiri 1) ditampilkan di baris terakhir: `(85 + 78 + 90) / 3 = 84.33`.

### Latihan 3 - Perulangan dan array (`latihan3.php`)

![Latihan 3](screenshots/03-latihan3.png)

Array `$mahasiswa` berisi 7 nama: Alya, Bima, Citra, dan Doni dari modul, ditambah Eka, Fajar, dan Gita. Semuanya ditampilkan sebagai daftar bernomor dengan `foreach`.

### Latihan 4 - Function (`latihan4.php`)

![Latihan 4](screenshots/04-latihan4.png)

- `hitungDiskon(150000, 10)` menghasilkan `Rp135.000`.
- Function tambahan: `hitungLuasPersegiPanjang(8, 4)` = 32, `tentukanKelulusan(78)` = Lulus dan `tentukanKelulusan(60)` = Tidak lulus.
- `formatRupiah()` (eksperimen mandiri 3) dipakai untuk menampilkan hasil diskon.

### Latihan 5 - Form GET (`latihan5.php`)

![Latihan 5](screenshots/05-latihan5-get.png)

Form mengirim parameter `kata` lewat URL, misalnya `?kata=al`. PHP menampilkan kata kuncinya lalu mencari nama yang mengandung kata itu di array mahasiswa (eksperimen mandiri 2); `al` menemukan Alya. Semua input di-escape dengan `htmlspecialchars()`, jadi tag HTML yang dikirim tidak dieksekusi.

### Latihan 6 - Form POST (`latihan6.php`)

![Latihan 6 valid](screenshots/06-latihan6-valid.png)

![Latihan 6 tidak valid](screenshots/07-latihan6-invalid.png)

Metode POST mengirim data di body request, bukan di URL. Data kosong ditolak dengan pesan "Semua kolom wajib diisi.", data lengkap ditampilkan kembali setelah di-escape.

### Latihan 7 - Pengolahan data sederhana (`latihan7.php`)

![Latihan 7 valid](screenshots/08-latihan7-valid.png)

![Latihan 7 tidak valid](screenshots/09-latihan7-invalid.png)

Form barang, harga, dan jumlah menghitung subtotal di server. Validasi memeriksa nama barang tidak kosong, harga berupa angka dan tidak negatif, serta jumlah berupa bilangan bulat minimal 1. Contoh: 12.500,50 x 3 menghasilkan `Rp37.502`.

### Mini Project - Formulir Data Mahasiswa (`mini_project.php`)

![Mini project valid](screenshots/10-mini-valid.png)

![Mini project tidak valid](screenshots/11-mini-invalid.png)

Form memuat nama, NIM, program studi, semester, dan email, lalu dikirim lewat POST. Pemrosesan ada di blok PHP di bagian atas file, terpisah dari HTML tampilan. Validasi server-side:

- Nama, NIM, dan program studi wajib diisi.
- NIM harus 8 digit angka (eksperimen mandiri 4).
- Semester harus bilangan bulat 1-14.
- Email diperiksa dengan `filter_var(..., FILTER_VALIDATE_EMAIL)`.

Kalau ada error, semua pesan ditampilkan dan form kembali kosong. Kalau valid, ringkasan data muncul dengan `htmlspecialchars()`.

## Eksperimen Mandiri

1. Rata-rata tiga komponen nilai ada di `latihan2.php` (`$rataRata`).
2. Pencarian nama dari array pada form GET ada di `latihan5.php`.
3. Function format Rupiah ada di `latihan4.php` (`formatRupiah`).
4. Validasi NIM angka dan panjang ada di `mini_project.php` (8 digit angka).
5. Tombol reset ada di `mini_project.php` (`<button type="reset">`). Reset bekerja di sisi browser dan hanya mengembalikan isian form ke nilai awal di HTML; ringkasan hasil yang sudah dirender server tidak ikut terhapus. Server baru memproses ulang saat form dikirim lagi, dan saat itu validasi serta perhitungan dijalankan dari awal.

## Kasus Uji

Kasus valid:

1. Mini Project dengan nama "Siti Aminah", NIM "20231001", prodi "Informatika", semester "3", email "siti@example.com" menampilkan ringkasan lengkap.
2. Latihan 7 dengan barang "Sabun Mandi", harga 12500.50, jumlah 3 menampilkan subtotal Rp37.502.

Kasus tidak valid:

1. Mini Project dengan NIM "12ab5678" (bukan angka), semester "15" (di luar rentang), dan email "budi.example.com" menampilkan tiga pesan error sekaligus.
2. Latihan 7 dengan jumlah 0 ditolak dengan pesan "Periksa kembali nama barang, harga, dan jumlah."