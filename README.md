# E-TPP ASN

Aplikasi web untuk simulasi perhitungan Tambahan Penghasilan Pegawai (TPP) ASN. Ini prototipe untuk simulasi, bukan sistem penetapan pembayaran TPP resmi.

Cara memakai aplikasi langkah demi langkah, lengkap dengan gambar, ada di [PANDUAN.md](PANDUAN.md).

Fitur:

- **Pegawai**: lihat, tambah, ubah, dan hapus data pegawai.
- **Parameter**: atur nilai dasar TPP, bobot kehadiran, dan bobot kinerja.
- **Hitung TPP**: hitung simulasi per pegawai dan periode, lalu simpan hasilnya.
- **Riwayat**: lihat hasil yang tersimpan dan saring per periode.

## Yang perlu disiapkan

Pastikan program berikut sudah ada di komputer:

| Program | Kegunaan | Cara mengecek |
|---|---|---|
| PHP 8.4 ke atas | Menjalankan aplikasi | `php -v` |
| Composer 2 | Mengunduh Laravel dan library lain | `composer -V` |
| MySQL 8 ke atas, atau MariaDB | Menyimpan data | `mysql --version` |

Ketik perintah di kolom terakhir di terminal. Kalau muncul nomor versi, berarti programnya sudah terpasang.

Komputer juga perlu tersambung ke internet, baik saat instalasi maupun saat membuka aplikasi, karena tampilannya memakai Bootstrap dari internet. Node.js tidak diperlukan.

## Cara instalasi

Instalasi cukup dilakukan sekali. Jalankan semua perintah di terminal.

### 1. Masuk ke folder project

Clone project ini, lalu masuk ke foldernya:

```bash
git clone https://github.com/alexandr-xx-1334/seleksi-laravel-etpp-alessandro-sinambela.git
cd seleksi-laravel-etpp-alessandro-sinambela
```

### 2. Unduh library yang dibutuhkan

```bash
composer install
```

Tunggu sampai selesai. Hasilnya adalah folder baru bernama `vendor`.

### 3. Buat file pengaturan

Mac atau Linux:

```bash
cp .env.example .env
```

Windows (Command Prompt):

```bat
copy .env.example .env
```

Lalu buat kunci keamanan aplikasi:

```bash
php artisan key:generate
```

### 4. Buat database

Pastikan MySQL sudah menyala, lalu jalankan:

```bash
mysql -u root -p -e "CREATE DATABASE e_tpp_asn"
```

Masukkan password MySQL saat diminta. Kalau tidak memakai password, langsung tekan Enter.

Bisa juga lewat phpMyAdmin: buat database baru dengan nama `e_tpp_asn`.

### 5. Sesuaikan pengaturan database

Buka file `.env` dengan text editor, lalu cari bagian ini:

```env
DB_DATABASE=e_tpp_asn
DB_USERNAME=root
DB_PASSWORD=
```

Isi `DB_USERNAME` dan `DB_PASSWORD` sesuai MySQL di komputer. Kalau MySQL tidak memakai password, biarkan `DB_PASSWORD` kosong.

### 6. Buat tabel dan isi data contoh

```bash
php artisan migrate --seed
```

Perintah ini membuat semua tabel, lalu mengisi 6 pegawai dan 6 simulasi contoh.

## Cara menjalankan aplikasi

1. Pastikan MySQL sudah menyala.
2. Di folder project, jalankan:

   ```bash
   php artisan serve
   ```

3. Buka <http://localhost:8000> di browser.

Tidak perlu login. Aplikasi langsung terbuka sebagai administrator.

Jangan tutup terminal selama aplikasi dipakai. Untuk menghentikan aplikasi, tekan `Ctrl + C` di terminal.

## Kalau ada masalah

| Pesan atau gejala | Penyebab | Solusi |
|---|---|---|
| `Connection refused` | MySQL belum menyala | Nyalakan MySQL, lalu coba lagi. |
| `Access denied for user` | Username atau password MySQL salah | Perbaiki `DB_USERNAME` dan `DB_PASSWORD` di file `.env`. |
| `Unknown database 'e_tpp_asn'` | Database belum dibuat | Ulangi langkah 4. |
| `Table ... doesn't exist` | Tabel belum dibuat | Ulangi langkah 6. |
| `No application encryption key has been specified` | Kunci aplikasi belum dibuat | Jalankan `php artisan key:generate`. |
| `could not find driver` | Ekstensi MySQL untuk PHP belum aktif | Aktifkan `pdo_mysql` di file `php.ini`. |
| Tampilan berantakan | Bootstrap gagal dimuat | Periksa koneksi internet, lalu muat ulang halaman. |

Ingin mengulang dari data contoh? Jalankan perintah di bawah ini. **Semua data di aplikasi akan terhapus** dan diganti data contoh.

```bash
php artisan migrate:fresh --seed
```

## Cara mencoba

1. Buka **Hitung TPP**.
2. Pilih pegawai dan periode, lalu isi kehadiran 90 dan kinerja 80.
3. Pilih **Hitung dan simpan**. Dengan parameter awal, totalnya Rp4.200.000.
4. Buka **Parameter**, ganti nilai dasar, lalu cek **Riwayat**. Hasil yang lama tidak berubah.

## Logika perhitungan

```
Nilai kehadiran = nilai dasar × bobot kehadiran × persentase kehadiran
Nilai kinerja   = nilai dasar × bobot kinerja × persentase kinerja
Total TPP       = nilai kehadiran + nilai kinerja
```

| Komponen | Perhitungan | Hasil |
|---|---|---|
| Kehadiran | Rp5.000.000 × 40% × 90% | Rp1.800.000 |
| Kinerja | Rp5.000.000 × 60% × 80% | Rp2.400.000 |
| Total | | Rp4.200.000 |

Setiap komponen dibulatkan ke rupiah terdekat, lalu dijumlahkan. Dengan begitu total selalu sama dengan jumlah rinciannya. Perhitungan memakai bilangan bulat supaya tidak terkena galat pembulatan float.

## Alur kode

Saat pengguna memilih **Hitung dan simpan**:

1. `SimulasiTppRequest` memeriksa masukan.
2. `SimulasiTppController@store` mengambil pegawai dan memanggil service.
3. `SimulasiTppService` membaca parameter yang berlaku, menghitung, dan menyimpan riwayat.
4. `KalkulatorTpp` berisi rumusnya saja, tanpa akses database.
5. Pengguna diarahkan ke halaman hasil, yang membaca data tersimpan tanpa menghitung ulang.

| Kalau ingin mengubah | Buka |
|---|---|
| Rumus | `app/Services/KalkulatorTpp.php` |
| Aturan validasi | `app/Http/Requests/` |
| Nilai parameter awal | `app/Models/ParameterTpp.php` |
| Data contoh | `database/seeders/DatabaseSeeder.php` |
| Tampilan | `resources/views/` dan `public/css/app.css` |

## Struktur database

- **`pegawai`**: NIP (unik), nama, unit kerja, jabatan.
- **`parameter_tpp`**: satu baris berisi nilai dasar dan bobot yang sedang berlaku.
- **`simulasi_tpp`**: riwayat. Isinya periode, persentase, hasil, serta salinan data pegawai dan parameter saat dihitung.

## Keputusan teknis

| Keputusan | Alasan |
|---|---|
| Riwayat menyimpan salinan data | Hasil lama tetap sama walaupun parameter diganti, atau pegawai diubah atau dihapus. |
| Simulasi di periode yang sama tidak menimpa yang lama | Ini simulasi, jadi beberapa skenario bisa dibandingkan. |
| Tanpa login | Penggunanya hanya administrator, dan soal tidak mewajibkan autentikasi. Tambahkan login sebelum aplikasi dipakai di jaringan terbuka. |
| Rumus dipisah dari controller | Rumus bisa diuji sendiri dan mudah diubah. |
| Blade dan Bootstrap lewat CDN | Aplikasi bisa dijalankan tanpa proses build frontend. |

## Validasi

| Kondisi | Perilaku |
|---|---|
| Kehadiran 0% atau 100% | Diterima. Komponen kehadiran menjadi Rp0 atau nilai penuhnya. |
| Persentase di luar 0–100, atau lebih dari 2 desimal | Ditolak. |
| Total bobot bukan 100% | Ditolak, dengan pesan berisi total saat ini. |
| Nilai dasar negatif, kosong, bukan bilangan bulat, atau di atas Rp1 miliar | Ditolak. |
| Data pegawai belum lengkap | Ditolak. Keempat data wajib diisi. |
| NIP bukan 18 digit atau sudah terdaftar | Ditolak. |
| Belum ada pegawai | Halaman Hitung TPP mengarahkan untuk menambah pegawai. |

## Test

```bash
php artisan test
```

Test memakai SQLite di memori, jadi data di MySQL tidak tersentuh. Ekstensi PHP `pdo_sqlite` harus aktif.

## Screenshot

| | |
|---|---|
| ![Dashboard](docs/screenshots/dashboard.png) | ![Hasil simulasi](docs/screenshots/hasil-simulasi.png) |
| ![Hitung TPP](docs/screenshots/hitung-tpp.png) | ![Riwayat](docs/screenshots/riwayat.png) |
| ![Pegawai](docs/screenshots/pegawai.png) | ![Validasi bobot](docs/screenshots/parameter-tidak-valid.png) |
