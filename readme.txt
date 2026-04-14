APLIKASI PEMESANAN TIKET TRAVEL
===============================
Author  : [IQRA MANAQIBAL ATQIYA]
Versi   : 1.0
Tanggal : 2026

DESKRIPSI
---------
Aplikasi ini adalah sistem informasi pemesanan tiket travel berbasis web 
yang dibangun menggunakan PHP Native dengan konsep Object Oriented Programming (OOP)
dan pola desain MVC (Model-View-Controller) sederhana. Sistem ini menangani
proses dari pencarian jadwal, pemesanan tiket, hingga pelaporan keuangan.

FITUR UTAMA
-----------
1. Multi-user (Admin, Kasir, Pelanggan).
2. CRUD Data Master (Layanan/Rute, Kendaraan).
3. Pencarian Tiket Real-time (Filter Tanggal & Jam).
4. Transaksi Pemesanan Tiket (Booking Online).
5. Transaksi Pembayaran & Validasi oleh Kasir.
6. Cetak Invoice Tiket (PDF) untuk Pelanggan.
7. Laporan Transaksi & Keuangan (PDF) untuk Admin.

STRUKTUR FOLDER & FILE
----------------------
/aplikasi_travel
│
├── /assets             # Menyimpan file statis
│   └── /css
│       └── style.css   # Stylesheet utama aplikasi
│
├── /classes            # LOGIC (Model & Controller)
│   ├── Database.php    # Koneksi ke Database MySQL
│   ├── CrudInterface.php # Interface Class (Kontrak CRUD)
│   ├── User.php        # Class Manajemen User & Login
│   ├── Kendaraan.php   # Class Manajemen Armada
│   └── Layanan.php     # Class Manajemen Rute, Harga & Pencarian
│
├── /config             # Konfigurasi
│   └── Database.php    # File konfigurasi koneksi database
│
├── /library            # Pustaka Pihak Ketiga
│   └── /fpdf           # Library FPDF untuk generate PDF
│
├── /views              # VIEW (Antarmuka Pengguna)
│   ├── /admin          # Halaman Admin (Kelola Data & Laporan)
│   │   ├── laporan.php
│   │   └── cetak_laporan.php
│   ├── /kasir          # Halaman Kasir (Validasi & Invoice)
│   ├── /pelanggan      # Halaman Pelanggan (Cari Tiket & Riwayat)
│   ├── login.php       # Halaman Login Utama
│   ├── register.php    # Halaman Daftar Pelanggan Baru
│   └── layout_header.php # Template Header Navigasi
│
├── index.php           # File Utama (Routing & Controller Sederhana)
└── readme.txt          # Dokumentasi & Diagram Sistem

INSTALASI
---------
1. Copy folder 'aplikasi_travel' ke dalam folder 'htdocs' di XAMPP.
2. Buat database di phpMyAdmin bernama 'db_travel_agent'.
3. Import file database (SQL) yang disertakan.
4. Pastikan library FPDF sudah ada di folder /library/fpdf.
5. Akses melalui browser: http://localhost/aplikasi_travel

AKUN DEMO
---------
1. Admin      : admin / admin123
2. Kasir      : siti / siti123
3. Pelanggan  : budi / budi123


DIAGRAM USE CASE (ASCII)
========================

       AKTOR                               SISTEM APLIKASI TRAVEL
     (Stickman)                           (Kotak Persegi Panjang)
    +-----------+          +-------------------------------------------------+
    |           |          |                                                 |
    |   ADMIN   |--------->(             Login (Autentikasi)                 )
    |           |          |                      ^                          |
    +-----------+          |                      | (include)                |
          |                |                      |                          |
          +--------------->(          Kelola Data Armada (CRUD)              )
          |                |                                                 |
          +--------------->(         Kelola Data Layanan (CRUD)              )
          |                |                                                 |
          +--------------->(          Laporan Keuangan (PDF)                 )
                           |                                                 |
    +-----------+          |                                                 |
    |           |          |                                                 |
    | PELANGGAN |--------->(                Registrasi Akun                  )
    |           |          |                                                 |
    +-----------+          |                                                 |
          |                |                                                 |
          +--------------->(       Cari & Pesan Tiket (Booking)              )----.
          |                |           (include: Login)                           |
          +--------------->(            Lihat Riwayat Pesanan                )    |
          |                |                                                      |
    +-----------+          |                                                      |
    |           |          |                                                      |
    |   KASIR   |--------->(           Validasi Pembayaran (Bayar)           )<---'
    |           |          |                                                 |
    +-----------+          |                                                 |
          |                |                                                 |
          +--------------->(              Cetak Invoice (PDF)                )
                           |                                                 |
                           +-------------------------------------------------+


DIAGRAM AKTIVITAS (ALUR PEMESANAN)
==================================

    [PELANGGAN]             [SISTEM]                  [KASIR]
         |                      |                        |
         O (Mulai)              |                        |
         |                      |                        |
     [Cari Tiket]-------------->|                        |
         |              [Filter Tgl & Jam]               |
         |                      |                        |
     [Pesan & Input]            |                        |
     [Data Penumpang]---------->|                        |
                                |                        |
                           <Cek Stok?>                   |
                           /         \                   |
                       (Habis)      (Ada)                |
                          |           |                  |
                       [Tolak]  [Simpan Booking]         |
                                [Status:Pending]         |
                                      |                  |
     [Dapat Kode] <-------------------+                  |
     [Booking   ]                                        |
         |                                               |
         v                                               |
     [Datang ke] --------------------------------------> |
     [Kasir    ]                                    [Terima Kode]
                                                    [Booking    ]
                                                         |
                            [Update Status] <-------[Input Bayar]
                            [Jadi LUNAS   ]              |
                                  |                      |
                            [Kurangi Stok ]              v
                                  |               [Cetak Invoice]
                            [Generate PDF ] ------------>|
                                  |                      |
                                  v                      v
     [Terima Tiket] <--------------------------- [Berikan Tiket]
         |
         O (Selesai)