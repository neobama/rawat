# Rawat

Prototype fungsional sistem pelaporan dan pelacakan kerusakan fasilitas kampus dengan penandaan QR
pada titik aset. Dibangun dengan PHP native tanpa framework dan SQLite, sehingga dapat dijalankan
tanpa konfigurasi server basis data.

## Kebutuhan

- PHP 8.0 atau lebih baru
- Ekstensi `pdo_sqlite`, `fileinfo`
- Browser modern

## Menjalankan

```
cd rawat
php pasang.php
php -S localhost:8000
```

Buka `http://localhost:8000` pada browser.

Perintah `pasang.php` membuat basis data, tabel, sepuluh data aset, dan empat contoh laporan dengan
riwayat penanganannya. Menjalankan ulang perintah tersebut akan menghapus data lama.

## Akun uji coba

| Peran     | Email                | Kata sandi |
|-----------|----------------------|------------|
| Pelapor   | rifa@kampus.ac.id    | pelapor123 |
| Pelapor   | justin@kampus.ac.id  | pelapor123 |
| Pengelola | budi@kampus.ac.id    | kelola123  |

## Alur utama

1. Pengelola mendata aset pada `pengelola/aset.php`, lalu mencetak penanda QR pada `pengelola/cetak-qr.php`.
2. Pelapor memindai penanda QR yang mengarah ke `lapor.php?token=...`. Identitas dan lokasi aset terisi otomatis.
3. Pelapor mengisi kategori kerusakan, keterangan, dan foto opsional, lalu sistem menerbitkan nomor tiket.
4. Pengelola memverifikasi laporan pada dashboard dan memperbarui statusnya mengikuti alur yang ditetapkan.
5. Pelapor memantau status pada `tiket.php?nomor=...` beserta riwayat penanganan.

Pada browser desktop, halaman beranda menyediakan daftar tautan pemindaian agar alur pelaporan dapat
diuji tanpa memindai penanda fisik.

## Alur status laporan

```
Diterima ─┬─> Diverifikasi ─┬─> Dalam Pengerjaan ──> Selesai
          │                 │
          └─> Ditolak       └─> Ditolak
```

Transisi divalidasi di sisi server pada `Report::transisiSah()` dan dijalankan melalui
`ReportService::ubahStatus()`. Status tidak dapat melompat maupun
mundur, dan penolakan wajib disertai alasan. Setiap perubahan status tercatat pada tabel
`riwayat_laporan` beserta status lama, status baru, waktu, dan pelaksananya.

## Struktur berkas

```
rawat/
├── kelas/                  lapisan domain, sesuai class diagram Gambar 3.5
│   ├── User.php            masuk(), berperan()
│   ├── Asset.php           terbitkanToken(), lokasiLengkap()
│   ├── Report.php          transisiSah(), ubahStatus(), durasiPenyelesaian()
│   ├── ReportProgress.php  catat()
│   ├── Peran.php           nilai peran pengguna
│   └── Status.php          status laporan dan alur transisinya
├── layanan/                lapisan aplikasi, memuat aturan bisnis
│   ├── ReportService.php   validasi masukan, penyimpanan, perubahan status, rekapitulasi
│   ├── AssetService.php    pendataan aset dan pencarian berdasarkan token
│   ├── AuthService.php     autentikasi dan sesi
│   └── PenyimpananBerkas.php  unggahan foto beserta validasi tipe MIME
├── kendali/                lapisan kendali, sesuai sequence diagram Gambar 3.4
│   ├── Controller.php      kelas dasar, otorisasi berbasis peran
│   ├── ReportController.php
│   ├── AssetController.php
│   └── AuthController.php
├── aset/
│   ├── gaya.css            gaya interface
│   └── qrcode.js           pustaka pembangkit QR (qrcode-generator)
├── data/
│   ├── rawat.sqlite        basis data, dibuat oleh pasang.php
│   └── unggahan/           foto kerusakan yang diunggah pelapor
├── inc/
│   ├── koneksi.php         koneksi PDO dan konstanta
│   ├── fungsi.php          pembantu presentasi: tautan, escaping, format waktu
│   ├── kepala.php          kepala halaman dan navigasi
│   └── kaki.php            kaki halaman
├── pengelola/
│   ├── index.php           dashboard rekapitulasi dan daftar laporan
│   ├── detail.php          verifikasi dan pembaruan status
│   ├── aset.php            pendataan aset
│   └── cetak-qr.php        pencetakan penanda QR
├── foto.php                penyajian foto dengan pemeriksaan kepemilikan
├── index.php               beranda pelapor dan pencarian tiket
├── keluar.php              akhiri sesi
├── lapor.php               form pelaporan dari hasil pemindaian
├── laporan-saya.php        riwayat laporan milik pelapor
├── masuk.php               autentikasi
├── pasang.php              pemasangan basis data dan data contoh
├── skema.sql               definisi tabel
└── README.md
```

Berkas halaman hanya berisi presentasi. Seluruh kueri dan aturan bisnis berada pada lapisan layanan,
dan pemeriksaan peran berada pada lapisan kendali, mengikuti arsitektur tiga lapis pada Gambar 3.7
proposal.

## Pemetaan ke diagram UML pada proposal

| Diagram proposal | Penerapan pada kode |
|------------------|---------------------|
| Use case diagram (Gambar 3.2) | Berkas halaman pada akar dan folder `pengelola/` |
| Activity diagram (Gambar 3.3) | `ReportController::kirimLapor()` dan `ReportService::simpanLaporan()` |
| Sequence diagram (Gambar 3.4) | `lapor.php` -> `ReportController` -> `ReportService` -> PDO |
| Class diagram (Gambar 3.5) | Folder `kelas/` |
| State machine diagram (Gambar 3.6) | `Status::ALUR` dan `Report::transisiSah()` |
| Arsitektur tiga lapis (Gambar 3.7) | Halaman, `layanan/`, `inc/koneksi.php` |
| ERD (Gambar 3.8) | `skema.sql` |

## Pemeriksaan keamanan yang sudah diterapkan

- Kata sandi disimpan sebagai hash `password_hash()`, tidak pernah sebagai teks biasa.
- Seluruh kueri menggunakan prepared statement.
- Seluruh keluaran dilewatkan `htmlspecialchars()` melalui fungsi `aman()`.
- Pelapor hanya dapat membuka tiket miliknya sendiri; halaman pengelola menolak peran lain dengan 403.
- Token QR berupa nilai acak 16 karakter heksadesimal, tidak memuat kode aset, sehingga tidak dapat ditebak.
- Unggahan foto dibatasi 2 MB dan divalidasi tipe MIME-nya, bukan ekstensinya.
- Foto disajikan melalui `foto.php` yang memeriksa kepemilikan laporan, bukan diakses langsung dari folder data.
- Status laporan dibatasi pada tingkat basis data melalui klausa `CHECK`, selain divalidasi di lapisan layanan.

## Catatan penerapan

Folder `data/` berisi basis data dan unggahan, sehingga pada server produksi folder tersebut harus
diletakkan di luar document root atau ditutup aksesnya melalui konfigurasi server web.

Untuk beralih ke MySQL, ubah DSN pada `inc/koneksi.php` dan sesuaikan tipe `INTEGER PRIMARY KEY
AUTOINCREMENT` pada `skema.sql` menjadi `INT AUTO_INCREMENT PRIMARY KEY`. Seluruh kueri lain sudah
menggunakan sintaks SQL standar.
