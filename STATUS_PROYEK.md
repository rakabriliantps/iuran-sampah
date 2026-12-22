# STATUS PROYEK IURAN SAMPAH

Update terakhir: 9 Desember 2026

## 1. KONDISI PROYEK
Framework: Laravel
Lokasi: C:\projek\iuran-sampah

## 2. FITUR YANG SUDAH DIKERJAKAN DAN PERNAH DIUJI

- Login dan logout.
- Pembagian akses Admin dan Warga.
- Dashboard Admin.
- Dashboard Warga.
- Pengelolaan data Warga.
- Pengelolaan Iuran.
- Pembuatan Tagihan.
- Pembayaran oleh Warga.
- Upload bukti pembayaran.
- Verifikasi pembayaran oleh Admin.
- Penolakan pembayaran oleh Admin.
- Laporan dan ekspor pembayaran.
- Profil dan keamanan akun.
- Fitur Sahabat Sampah (AI).
- Pembatasan akses data berdasarkan pengguna.

## 3. PEMERIKSAAN KEAMANAN YANG SUDAH DILAKUKAN

- Controller Admin memiliki pemeriksaan role Admin.
- Controller pembayaran Warga memeriksa role Warga.
- Warga hanya dapat membayar tagihannya sendiri.
- Nominal pembayaran harus sesuai nominal tagihan.
- Jenis dan ukuran file bukti pembayaran divalidasi.
- Bukti pembayaran baru disimpan pada disk local.
- Akses bukti pembayaran Admin dibatasi menggunakan disk local.
- Proses pembayaran menggunakan transaksi database dan lockForUpdate.

Catatan:
Pemeriksaan file bukti pembayaran lama pada disk public masih perlu dipastikan.

## 4. HASIL TEST TERAKHIR

Perintah:
php artisan test

Hasil:
49 passed
230 assertions
0 failed

Status: LULUS

## 5. HAL YANG BELUM SELESAI DIAUDIT

- Memastikan tidak ada bukti pembayaran lama yang masih tersimpan di disk public.
- Memeriksa penanganan file jika transaksi database gagal.
- Memeriksa konsistensi perubahan status tagihan pada seluruh alur.
- Pengujian manual seluruh fitur melalui browser.
- Pemeriksaan akhir keamanan dan kesiapan aplikasi.

## 6. CATATAN GIT

Pada pemeriksaan sebelumnya, folder .git belum ditemukan.
Jangan menganggap proyek sudah memiliki riwayat Git.
Folder backup-before-security-update tersedia dan perlu dipertahankan.

## 7. ATURAN MELANJUTKAN PEKERJAAN

- Jangan mengubah kode sebelum file terkait diperiksa.
- Berikan nama file dan lokasi kode secara jelas.
- Berikan kode pengganti secara langsung.
- Setelah perubahan, berikan perintah terminal yang harus dijalankan.
- Jalankan test setelah perubahan yang relevan.
- Catat hasil test dan pekerjaan yang sudah selesai.
- Jangan mengulang pemeriksaan yang hasilnya sudah diketahui.

## 8. PEKERJAAN BERIKUTNYA

Melanjutkan audit keamanan penyimpanan bukti pembayaran,
kemudian pemeriksaan akhir fitur dan kesiapan aplikasi.
