# Sistem Tanda Tangan Direksi

Aplikasi ini dibangun menggunakan **Laravel 8**, **PHP 8**, dan **Bootstrap 4** untuk mengelola alur persetujuan dokumen antara unit pengusul, kepala legal, sekretaris direktur, direktur, dan admin.

## Fitur Utama

- **Unit** dapat mengajukan dokumen melalui unggah file atau tautan, mengisi informasi keperluan, jumlah lembar, serta melihat riwayat dokumen yang telah selesai.
- **Kepala Legal & Sekretaris Direktur** dapat mengklaim dokumen sehingga tidak terjadi tabrakan pekerjaan, meneruskan ke direktur, ataupun mengembalikan ke unit dengan catatan.
- **Direktur** meninjau dokumen, memberikan tanda tangan digital (dengan QR code otomatis untuk dokumen internal di atas 20 lembar), meminta revisi, atau menolak dokumen.
- **Kepala Legal** menentukan kebutuhan stempel dan memberikan tanda tangan digital untuk dokumen eksternal di atas 20 lembar.
- **Sekretaris Direktur** mengatur status akhir (selesai, pending, ditolak) sesuai kondisi pengerjaan.
- **Admin** mengelola akun seluruh pengguna sistem.

## Persiapan Lingkungan

1. **Install dependensi PHP**
   ```bash
   composer install
   ```

2. **Install dependensi front-end**
   ```bash
   npm install
   npm run dev
   ```

3. **Konfigurasi berkas lingkungan**
   - Salin `.env.example` menjadi `.env` dan sesuaikan koneksi basis data (disarankan menggunakan MySQL atau SQLite).
   - Jalankan `php artisan key:generate` jika belum otomatis.

4. **Migrasi basis data**
   ```bash
   php artisan migrate
   ```

5. **Siapkan penyimpanan publik**
   ```bash
   php artisan storage:link
   ```

## Menjalankan Aplikasi

Gunakan perintah berikut untuk menjalankan server pengembangan:

```bash
php artisan serve
```

Aplikasi dapat diakses pada `http://localhost:8000`.

## Peran & Akses Menu

| Peran                | Menu Utama                                                                 |
|----------------------|----------------------------------------------------------------------------|
| Unit                 | Mengajukan dokumen, mengubah saat revisi, melihat riwayat                 |
| Kepala Legal         | Mengklaim antrian, meneruskan ke direktur, menentukan stempel             |
| Sekretaris Direktur  | Mengklaim antrian, meneruskan ke direktur, memperbarui status akhir       |
| Direktur             | Menyetujui, menolak, atau meminta revisi dokumen                          |
| Admin/Superadmin     | Mengelola akun pengguna                                                   |

## Catatan Tambahan

- Tanda tangan digital direkam menggunakan kanvas HTML dan disimpan sebagai gambar pada storage publik.
- Untuk dokumen internal lebih dari 20 lembar, sistem otomatis membuat QR code yang menampilkan informasi tanda tangan ketika dipindai.
- Dokumen eksternal lebih dari 20 lembar akan meminta tanda tangan kepala legal sebelum dikembalikan ke unit.

Selamat menggunakan sistem ini untuk mempercepat proses persetujuan dokumen direksi.
