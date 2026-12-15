# NelayanKu

Marketplace web yang menghubungkan **nelayan Jawa Timur langsung dengan pembeli**, supaya nelayan bisa menjual hasil tangkapan dengan harga lebih baik daripada lewat tengkulak. Dashboard nelayan menampilkan **tambahan pendapatan dibanding harga tengkulak**.

Proyek Akhir Pemrograman Web, **Kelompok 4**.

## Tautan

- Laporan: [Google Drive](https://drive.google.com/drive/folders/14L9IrCLLia1-AT4uN02zYDRotx17fjB7?usp=sharing)
- Repository: [armeliadwi25-code/tubes-kelompok-4-2a](https://github.com/armeliadwi25-code/tubes-kelompok-4-2a)

## Latar belakang

Jawa Timur memiliki garis pantai panjang dan banyak Tempat Pelelangan Ikan (TPI), tetapi banyak nelayan kecil masih menjual hasil tangkapan lewat tengkulak. Ada beberapa masalah yang sering muncul dalam rantai penjualan seperti ini:

- **Harga ditentukan sepihak.** Nelayan sering menerima harga lebih rendah dari harga pasar, karena tidak punya pembanding dan posisi tawarnya lemah.
- **Informasi harga terbatas.** Nelayan sulit mengetahui selisih harga antara yang diterima dari tengkulak dan yang bisa didapat jika menjual langsung.
- **Akses pembeli terbatas.** Pembeli (rumah tangga, warung, restoran) sulit menemukan ikan segar langsung dari nelayan, lengkap dengan informasi asal dan tanggal tangkap.
- **Pencatatan manual.** Stok, pesanan, dan pembayaran umumnya dicatat tanpa sistem, sehingga rawan salah hitung.

**NelayanKu** dibuat sebagai solusi sederhana: nelayan mengunggah hasil tangkapan beserta harga dan stok, pembeli memesan langsung tanpa membuat akun, dan dashboard menunjukkan berapa **tambahan pendapatan** yang didapat nelayan dibanding menjual ke tengkulak.

## Keselarasan dengan SDGs

| SDG | Kaitan dengan NelayanKu |
|---|---|
| **SDG 1: Tanpa Kemiskinan** | Menjual langsung membuat nelayan kecil memperoleh harga lebih tinggi, sehingga pendapatannya meningkat. Dashboard menampilkan selisihnya secara nyata. |
| **SDG 2: Tanpa Kelaparan** | Pembeli mendapat akses ikan segar sebagai sumber pangan bergizi, dengan informasi wilayah dan tanggal tangkap. |
| **SDG 8: Pekerjaan Layak dan Pertumbuhan Ekonomi** | Memberi nelayan saluran penjualan digital dan alat bantu usaha (kelola produk, stok, dan pesanan), sehingga usaha perikanan skala kecil lebih berdaya. |
| **SDG 9: Industri, Inovasi, dan Infrastruktur** | Menghadirkan inovasi digital sederhana untuk sektor perikanan tradisional. |
| **SDG 12: Konsumsi dan Produksi yang Bertanggung Jawab** | Rantai pasok yang lebih pendek dan lebih transparan, dari nelayan langsung ke pembeli, dengan pencatatan stok dan pesanan yang jelas. |

## Business value

**Untuk nelayan**
- **Pendapatan lebih tinggi.** Harga jual langsung dibanding harga tengkulak. Contoh dari data uji: 10 kg Ikan Tongkol dijual Rp 32.000/kg dengan harga tengkulak Rp 24.000/kg, sehingga tambahan pendapatannya **Rp 80.000**.
- **Kontrol harga dan stok.** Nelayan menentukan harga dan jumlah stok sendiri.
- **Usaha lebih tertib.** Pesanan diproses dengan alur status yang jelas (`pending`, `dikonfirmasi`, `dikirim`, `selesai`), dan stok berkurang otomatis saat konfirmasi.
- **Jangkauan pembeli lebih luas.** Produk tampil di katalog dengan foto dan bisa dicari berdasarkan wilayah dan kategori.

**Untuk pembeli**
- **Ikan segar langsung dari sumber**, lengkap dengan wilayah nelayan dan tanggal tangkap.
- **Tanpa registrasi.** Cukup nomor HP untuk memesan dan mengecek pesanan.
- **Pilihan pembayaran fleksibel:** Transfer bank, e-wallet, atau bayar di tempat (COD).
- **Mudah dilacak.** Status pesanan bisa dicek kapan saja dengan kode pesanan dan nomor HP.

**Potensi pengembangan bisnis**

Berikut gagasan yang belum diimplementasikan di versi ini:
- Biaya layanan atau komisi kecil per transaksi.
- Integrasi pembayaran dan pengiriman yang sebenarnya, menggantikan simulasi.
- Fitur tangkapan terdekat untuk menekan biaya dan waktu pengiriman.
- Perluasan wilayah dari Jawa Timur ke provinsi lain.

## Tim dan pembagian tugas

| Anggota | Peran | Bagian |
|---|---|---|
| Armelia | Ketua | Fondasi project, wilayah, pembeli, seeder, layout, dashboard |
| Maya | Anggota | Katalog, login, kelola produk |
| Amara | Anggota | Checkout, pembayaran, pesanan masuk |

### Armelia (ketua)

| Jenis | File |
|---|---|
| Migration | `create_regions_table`, `create_buyers_table` |
| Model | `Region`, `Buyer`, fungsi `fisher()` di `User` |
| Seeder | `DatabaseSeeder` |
| Controller | `DashboardController` |
| View | `layout.blade.php`, `dashboard.blade.php` |
| Rute | `routes/web.php` |

Tanggung jawab:
- Setup project Laravel, database MySQL, `.env`, repo GitHub, undangan tim, dan aturan branch.
- Tabel `regions` (wilayah Jawa Timur dengan koordinat) dan `buyers` (pembeli, nomor HP unik).
- Seeder: 6 wilayah, 2 nelayan, 5 produk, dan harga tengkulak.
- Layout bersama: header, pencarian, menu, footer, dan seluruh CSS.
- Dashboard: total penjualan dan tambahan pendapatan dibanding tengkulak.
- Tugas ketua: review dan merge PR sesuai urutan, menyelesaikan konflik, dan pengujian akhir.

### Maya

| Jenis | File |
|---|---|
| Migration | `create_fishers_table`, `create_products_table` |
| Model | `Fisher`, `Product` |
| Controller | `CatalogController`, `AuthController`, `ProductController` |
| View | `catalog`, `login`, `edit-product`, `partials/products`, `partials/product-form` |
| Rute | `routes/maya.php` |

Tanggung jawab:
- Beranda katalog: hero, kategori, filter wilayah, pencarian, dan kartu produk dengan foto.
- Login dan logout nelayan.
- Kelola produk (tambah, ubah, hapus) dengan foto.

### Amara

| Jenis | File |
|---|---|
| Migration | `create_price_references_table`, `create_transactions_table` |
| Model | `PriceReference`, `Transaction` |
| Controller | `OrderController`, `FisherOrderController` |
| View | `checkout`, `check`, `partials/orders` |
| Rute | `routes/amara.php` |

Tanggung jawab:
- Checkout pembeli dan pembuatan transaksi.
- Cek pesanan dan simulasi pembayaran.
- Pesanan masuk untuk nelayan dengan alur status.

## Fitur

### Pembeli (tanpa akun)
- Beranda katalog dengan pencarian (`?q=`), filter wilayah (`?region=`), dan kategori (`?cat=` laut, cumi-udang, hari-ini). Produk dengan stok 0 tidak tampil.
- Checkout dengan metode Transfer bank (Virtual Account), e-wallet, atau COD.
- Cek pesanan memakai kode pesanan dan nomor HP.
- Simulasi pembayaran.

### Nelayan (dengan akun)
- Login dan logout.
- Dashboard: total penjualan dan tambahan pendapatan dibanding tengkulak.
- Kelola produk dengan foto.
- Pesanan masuk dengan tombol Konfirmasi, Tandai dikirim, dan Tandai selesai.

### Aturan bisnis dan keamanan

**Pesanan dan pembayaran**
- Kode pesanan berbentuk `NK-0001`.
- Transfer bank menghasilkan Virtual Account `8808` + id 8 digit. E-wallet menghasilkan `EW-` + 8 karakter acak. COD tidak punya kode.
- Total dihitung di server dari harga produk, bukan dari input pembeli.
- Jumlah pesanan tidak boleh melebihi stok.
- Data pembeli dibuat atau diperbarui berdasarkan nomor HP.
- Cek pesanan hanya berhasil jika kode dan nomor HP cocok.
- Simulasi bayar mengubah status bayar menjadi lunas, kecuali COD.

**Alur status pesanan**
- Status berjalan satu arah: `pending` → `dikonfirmasi` → `dikirim` → `selesai`.
- Stok berkurang **saat konfirmasi**, bukan saat pesanan dibuat. Konfirmasi ditolak dengan pesan "Stok tidak cukup untuk konfirmasi." jika stok kurang.
- Pesanan COD otomatis lunas saat ditandai selesai.

**Produk**
- Harga minimal Rp 1.000/kg. Stok minimal 1 kg saat menambah, dan boleh 0 saat mengubah.
- Foto opsional, harus berupa gambar, maksimal 2 MB, disimpan di `storage/app/public/products`. Foto lama dihapus saat diganti atau saat produk dihapus.

**Akses**
- Nelayan hanya bisa mengubah atau menghapus produknya sendiri, dan hanya memproses pesanan untuk produknya sendiri. Jika tidak, hasilnya 403.
- Halaman dashboard dan pengelolaan hanya untuk nelayan yang sudah login.

**Perhitungan tambahan pendapatan**
- Hanya pesanan berstatus `dikonfirmasi`, `dikirim`, atau `selesai` yang dihitung.
- Rumus per pesanan: `(harga jual langsung − harga tengkulak) × kg`.
- Jika harga tengkulak untuk ikan itu tidak ada, selisihnya dianggap 0. Hasil negatif dipotong menjadi 0.
- Contoh: Ikan Tongkol Rp 32.000/kg, tengkulak Rp 24.000/kg, 10 kg → tambahan pendapatan Rp 80.000.

### Fitur tambahan

| Fitur | Pemilik |
|---|---|
| Tangkapan terdekat (urut jarak, rumus Haversine, radius bumi 6371 km) | Armelia |
| Data pembeli untuk nelayan | Armelia |
| Kelola wilayah (tambah, ubah, hapus, validasi latitude -90 sampai 90 dan longitude -180 sampai 180) | Armelia |
| Pendaftaran nelayan baru | Maya |
| Profil dan TPI nelayan | Maya |
| Policy produk | Maya |
| Halaman harga tengkulak | Amara |

## Teknologi

- PHP 8.2 atau lebih baru
- Laravel
- MySQL (XAMPP, phpMyAdmin)
- Blade dan CSS
- Git dan GitHub

## ERD

```mermaid
erDiagram
    users ||--o| fishers : "memiliki akun"
    regions ||--o{ fishers : "berlokasi di"
    regions ||--o{ price_references : "punya harga tengkulak"
    regions |o--o{ buyers : "berasal dari"
    fishers ||--o{ products : "menjual"
    products ||--o{ transactions : "dipesan dalam"
    buyers ||--o{ transactions : "melakukan"

    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    regions {
        bigint id PK
        string name
        string province "default Jawa Timur"
        decimal latitude "10,7"
        decimal longitude "10,7"
        timestamp created_at
        timestamp updated_at
    }

    fishers {
        bigint id PK
        bigint user_id FK "cascade delete"
        bigint region_id FK
        string boat_name
        string tpi_name
        string phone
        timestamp created_at
        timestamp updated_at
    }

    price_references {
        bigint id PK
        bigint region_id FK
        string fish_name
        uint middleman_price
        timestamp created_at
        timestamp updated_at
    }

    products {
        bigint id PK
        bigint fisher_id FK "cascade delete"
        string name
        string category "default ikan laut"
        uint price_per_kg
        uint stock_kg
        date catch_date
        text description "nullable"
        string photo "nullable"
        timestamp created_at
        timestamp updated_at
    }

    buyers {
        bigint id PK
        bigint region_id FK "nullable"
        string name
        string type
        string phone UK
        text address
        timestamp created_at
        timestamp updated_at
    }

    transactions {
        bigint id PK
        string code UK "nullable"
        bigint buyer_id FK
        bigint product_id FK
        uint quantity_kg
        uint price_per_kg
        bigint total
        string payment_method
        string payment_status "default menunggu"
        string payment_code "nullable"
        string status "default pending"
        timestamp created_at
        timestamp updated_at
    }
```

### Urutan migration

Tabel saling bergantung lewat foreign key, jadi urutannya harus tetap:

| Urutan | Tabel | Pemilik |
|---|---|---|
| 1 | regions | Armelia |
| 2 | fishers | Maya |
| 3 | buyers | Armelia |
| 4 | products | Maya |
| 5 | price_references | Amara |
| 6 | transactions | Amara |

## Rute

| Metode | URL | Nama | Akses | Pemilik |
|---|---|---|---|---|
| GET | `/` | home | Umum | Maya |
| GET, POST | `/login` | login | Umum | Maya |
| POST | `/logout` | logout | Umum | Maya |
| GET | `/checkout/{product}` | checkout | Umum | Amara |
| POST | `/checkout/{product}` | checkout.store | Umum | Amara |
| GET | `/cek-pesanan` | check | Umum | Amara |
| POST | `/bayar/{transaction}` | pay | Umum | Amara |
| GET | `/nelayan/dashboard` | dashboard | Login | Armelia |
| POST | `/nelayan/produk` | products.store | Login | Maya |
| GET | `/nelayan/produk/{product}/ubah` | products.edit | Login | Maya |
| PUT | `/nelayan/produk/{product}` | products.update | Login | Maya |
| DELETE | `/nelayan/produk/{product}` | products.destroy | Login | Maya |
| PATCH | `/nelayan/pesanan/{transaction}` | orders.advance | Login | Amara |

Rute tiap anggota dipisah di file sendiri (`web.php`, `maya.php`, `amara.php`) agar tidak bentrok saat merge.

## Cara menjalankan

### 1. Persiapan
Pasang XAMPP (Apache dan MySQL), PHP 8.2 atau lebih baru, Composer, VS Code, dan Git. Cek dengan:
```bash
php -v
composer -V
git --version
```

### 2. Ambil project
```bash
git clone https://github.com/armeliadwi25-code/tubes-kelompok-4-2a.git
cd tubes-kelompok-4-2a
composer install
cp .env.example .env
php artisan key:generate
```
Jika project Laravel ada di subfolder (misalnya `web-app`), jalankan semua perintah `php artisan` dari folder yang berisi file `artisan`.

### 3. Database
1. Buka XAMPP Control Panel, lalu Start pada **Apache** dan **MySQL**.
2. Buka `http://localhost/phpmyadmin`, klik **New**, buat database `nelayan_db` dengan collation `utf8mb4_unicode_ci`. Biarkan kosong, tabel dibuat oleh migration.
3. Ubah bagian database di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nelayan_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Pastikan tidak ada sisa `DB_CONNECTION=sqlite` dan tidak ada tanda `#` di depan baris `DB_HOST` sampai `DB_PASSWORD`.
4. Cek koneksi: `php artisan migrate:status`.

### 4. Migrasi, data contoh, dan server
```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```
Buka `http://127.0.0.1:8000` di address bar browser. Jangan tutup terminal selama web dipakai. Hentikan dengan `Ctrl+C`.

> `migrate:fresh --seed` menghapus semua tabel lalu membuat ulang. Gunakan hanya saat pengembangan.

## Akun uji

| Nama | Email | Password | Wilayah | Kapal | TPI |
|---|---|---|---|---|---|
| Pak Slamet | slamet@test.com | password | Lamongan | KM Rezeki Laut | TPI Brondong |
| Pak Rohim | rohim@test.com | password | Tuban | KM Samudra | TPI Palang |

Wilayah dari seeder: Lamongan, Tuban, Probolinggo, Banyuwangi, Surabaya, Situbondo.

## Skenario uji

1. Buka `/login`, masuk sebagai `slamet@test.com`. Total penjualan dan tambahan pendapatan masih Rp 0.
2. Di tab baru, klik **Beli** pada Ikan Tongkol (Rp 32.000/kg), pesan 10 kg dengan Transfer bank, lalu **Buat pesanan**.
3. Kembali ke dashboard Pak Slamet. Pesanan muncul di Pesanan masuk berstatus `pending`, tapi totalnya belum dihitung.
4. Klik **Konfirmasi**. Total penjualan menjadi **Rp 320.000** dan tambahan pendapatan menjadi **Rp 80.000**.
5. Login sebagai `rohim@test.com`. Dashboard tidak menampilkan pesanan Pak Slamet.
6. Tanpa login, buka `/nelayan/dashboard`. Pengguna diarahkan ke halaman login.

## Alur kerja Git

1. Tiap anggota bekerja di branch sendiri (`fitur/armelia`, `fitur/maya`, `fitur/amara`).
2. Push branch, lalu buat Pull Request di GitHub.
3. Ketua me-review PR. Checklist review: PR hanya mengubah file milik pengirimnya, dan nama rute serta nama kolom sesuai modul.
4. Urutan merge: Armelia, Maya, lalu Amara.
5. Setelah merge, anggota lain menjalankan `git pull` dan `git merge` ke branch masing-masing.

Jika muncul konflik, buka file yang bertanda `<<<<<<<`, `=======`, dan `>>>>>>>` di VS Code, pilih bagian yang benar, hapus tanda-tandanya, lalu `git add .` dan `git commit`.

## Masalah umum

| Gejala | Penyebab dan solusi |
|---|---|
| `Could not open input file: artisan` | Terminal tidak di folder project. Jalankan `cd` ke folder yang berisi `artisan`. |
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL di XAMPP belum menyala. |
| `Unknown database 'nelayan_db'` | Database belum dibuat, atau namanya beda dengan `DB_DATABASE` di `.env`. |
| `Access denied for user 'root'` | `DB_USERNAME` atau `DB_PASSWORD` di `.env` tidak sesuai. |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan config:clear`, lalu restart `php artisan serve`. |
| `Foreign key constraint is incorrectly formed` | Urutan file migration salah. Lihat tabel urutan migration. |
| `View [xxx] not found` | Nama file view salah atau tidak berada di `resources/views/`. |
| `Route [xxx] not defined` | Rute belum ada. Pastikan `web.php`, `maya.php`, dan `amara.php` lengkap. |
| `Call to a member function load() on null` | Akun yang login tidak punya profil di tabel `fishers`. Login dengan akun seeder. |
| Foto tampil rusak | Jalankan `php artisan storage:link`, lalu restart server. |

## Struktur singkat

```
app/Http/Controllers   DashboardController, CatalogController, AuthController,
                       ProductController, OrderController, FisherOrderController
app/Models             User, Region, Fisher, Buyer, Product, PriceReference, Transaction
database/migrations    tabel-tabel pada ERD
database/seeders       DatabaseSeeder
resources/views        layout, catalog, login, dashboard, checkout, check,
                       edit-product, partials/{orders,products,product-form}
routes                 web.php, maya.php, amara.php
```





<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
