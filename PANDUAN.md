# Panduan Penggunaan E-TPP ASN

Panduan ini menunjukkan cara memakai aplikasi, dari mengatur parameter sampai melihat riwayat. Nomor di setiap gambar sesuai dengan nomor langkah di bawahnya.

Aplikasi belum terpasang? Ikuti dulu [cara instalasi di README](README.md#cara-instalasi).

## Alur aplikasi

```mermaid
flowchart TD
    A([Buka aplikasi]) --> B[Cek parameter TPP]
    B --> C{Pegawai sudah ada?}
    C -- Belum --> D[Tambah pegawai]
    C -- Sudah --> E[Hitung TPP]
    D --> E
    E --> F[Hasil tampil dan otomatis tersimpan]
    F --> G([Lihat riwayat])
```

## 1. Buka aplikasi

Buka <http://localhost:8000> di browser. Halaman pertama adalah **Dashboard**, berisi parameter yang berlaku, jumlah data, dan simulasi terbaru.

![Halaman dashboard dengan menu di bagian atas](docs/panduan/01-dashboard.png)

1. Gunakan menu ini untuk berpindah halaman.

## 2. Cek parameter TPP

Parameter adalah angka dasar untuk semua perhitungan. Parameter awalnya sudah terisi, jadi langkah ini boleh dilewati kalau tidak ada yang perlu diubah.

![Form parameter TPP](docs/panduan/02-parameter.png)

1. Pilih menu **Parameter**.
2. Isi **Nilai dasar TPP**, angka saja tanpa titik.
3. Isi **Bobot kehadiran**.
4. Isi **Bobot kinerja**. Jumlah kedua bobot harus 100%.
5. Pilih **Simpan**.

Parameter baru dipakai untuk simulasi berikutnya. Riwayat lama tidak berubah.

## 3. Tambah pegawai

Kalau pegawainya sudah ada di daftar, lanjut ke [langkah 4](#4-hitung-tpp).

![Daftar pegawai](docs/panduan/03-pegawai.png)

1. Pilih menu **Pegawai**.
2. Pilih **Tambah pegawai**.

Lalu isi data pegawai. Semua kolom wajib diisi.

![Form tambah pegawai](docs/panduan/04-tambah-pegawai.png)

1. Isi **NIP**, harus 18 digit angka.
2. Isi **Nama**.
3. Isi **Unit kerja**.
4. Isi **Jabatan**.
5. Pilih **Simpan**.

Kalau berhasil, muncul pesan hijau dan pegawai baru masuk ke daftar.

![Pesan berhasil setelah pegawai ditambahkan](docs/panduan/05-pegawai-tersimpan.png)

## 4. Hitung TPP

![Form hitung TPP](docs/panduan/06-hitung-tpp.png)

1. Pilih menu **Hitung TPP**.
2. Pilih pegawai.
3. Pilih bulan.
4. Isi tahun.
5. Isi **Persentase kehadiran**, dari 0 sampai 100.
6. Isi **Persentase kinerja**, dari 0 sampai 100.
7. Pilih **Hitung dan simpan**.

## 5. Lihat hasilnya

Hasil langsung tampil dan otomatis tersimpan ke riwayat.

![Halaman hasil simulasi](docs/panduan/07-hasil.png)

1. Total TPP pegawai.
2. Rincian nilai kehadiran dan kinerja.

Perhitungan pada contoh ini:

| Komponen | Perhitungan | Hasil |
|---|---|---|
| Kehadiran | Rp5.000.000 × 40% × 95% | Rp1.900.000 |
| Kinerja | Rp5.000.000 × 60% × 85% | Rp2.550.000 |
| **Total** | | **Rp4.450.000** |

## 6. Buka riwayat

![Halaman riwayat simulasi](docs/panduan/08-riwayat.png)

1. Pilih menu **Riwayat**.
2. Pilih periode yang ingin dilihat, atau **Semua periode**.
3. Pilih **Tampilkan**.
4. Pilih **Rincian** untuk membuka hasil lengkapnya.

## Ubah atau hapus pegawai

![Tombol ubah dan hapus di daftar pegawai](docs/panduan/09-ubah-hapus.png)

1. Pilih **Ubah** untuk memperbaiki data pegawai.
2. Pilih **Hapus** untuk menghapus pegawai, lalu konfirmasi.

Riwayat simulasi pegawai yang dihapus tetap tersimpan.

## Kalau muncul pesan merah

Artinya ada isian yang belum benar dan data belum disimpan. Perbaiki isian yang ditandai, lalu simpan lagi.

![Contoh pesan kesalahan pada form](docs/panduan/10-pesan-salah.png)

1. Pegawai belum dipilih.
2. Persentase lebih dari 100.
