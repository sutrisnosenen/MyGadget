# MyGadget

**Sales Gadget Ramah dan Tepercaya**

MyGadget adalah katalog produk digital untuk membantu calon pembeli menemukan
informasi HP, iPhone, dan laptop yang saya tawarkan dalam satu website. Proyek ini
dibuat untuk memenuhi tugas mata kuliah pemrograman web.

Fitur utama yang dapat langsung dicoba tanpa login adalah **katalog produk**, lengkap
dengan pencarian, filter kategori, halaman detail, spesifikasi, kondisi unit iPhone,
dan tombol WhatsApp ke sales.

---

## Latar Belakang

Ide proyek ini berasal dari pengalaman saya sendiri sebagai sales gadget. Selama ini
saya belum memiliki katalog digital untuk menampilkan produk yang saya tawarkan.
Informasi produk, seperti foto, harga, dan spesifikasi, masih tersebar dan harus saya
jelaskan secara manual kepada calon pembeli satu per satu. Kondisi tersebut membuat
calon pembeli kesulitan melihat dan membandingkan produk secara praktis, karena mereka
harus menanyakan ulang informasi yang sama untuk setiap unit yang diminati.

Berangkat dari kondisi tersebut, saya membangun **MyGadget**, yaitu katalog digital yang
memungkinkan calon pembeli melihat daftar produk, mencari gadget, membaca spesifikasi,
dan menghubungi saya melalui WhatsApp. Dengan begitu, informasi produk dapat dilihat
sendiri oleh calon pembeli kapan saja, dan percakapan di WhatsApp dapat langsung
berfokus pada produk yang sudah mereka pilih.

---

## Daftar Isi

- [Latar Belakang](#latar-belakang)
- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Tampilan Aplikasi](#tampilan-aplikasi)
- [Struktur Folder Penting](#struktur-folder-penting)
- [Persyaratan](#persyaratan)
- [Instalasi dan Cara Menjalankan](#instalasi-dan-cara-menjalankan)
- [Akun Admin Demo](#akun-admin-demo)
- [Konfigurasi Identitas dan WhatsApp](#konfigurasi-identitas-dan-whatsapp)
- [Cara Kerja Fitur Utama](#cara-kerja-fitur-utama)
- [Data Contoh](#data-contoh)
- [Pengujian](#pengujian)
- [Catatan Penggunaan AI](#catatan-penggunaan-ai)
- [Pemecahan Masalah](#pemecahan-masalah)
- [Tujuan Akademik](#tujuan-akademik)

---

## Fitur

### Untuk pengunjung (tanpa login)

- **Beranda** dengan hero, kategori produk, produk pilihan, keunggulan, dan ajakan melihat katalog.
- **Katalog produk** berisi foto, nama, merek, harga, kategori, dan status stok.
- **Pencarian produk** berdasarkan nama atau merek.
- **Filter kategori**: Semua Produk, Smartphone Android, iPhone, dan Laptop.
- **Pencarian + filter dapat digabungkan** dan tetap tersimpan saat berpindah halaman.
- **Halaman detail produk** dengan foto, harga, kategori, merek, deskripsi, spesifikasi
  terstruktur, dan produk lain di kategori yang sama.
- **Informasi khusus iPhone**: kondisi unit (New/Second), jenis unit (Inter/iBox), dan
  battery health, ditampilkan sebagai badge di halaman detail.
- **Tombol WhatsApp** pada setiap produk, berisi pesan otomatis nama produk dan harganya.
- **Halaman Tentang Kami** dan **Kontak**.
- **Tampilan responsif** untuk laptop, tablet, dan smartphone. Menu navigasi mobile
  berupa dropdown kecil di dekat tombol hamburger, lengkap dengan tautan Login Admin.

### Untuk pemilik/admin (login diperlukan)

- Login khusus admin (pengunjung tidak perlu membuat akun, tidak ada registrasi publik).
- **Dashboard** berisi jumlah produk, kategori, produk tersedia, dan produk habis.
- Melihat daftar produk, mencari, dan memantau stok.
- Menambah produk beserta foto, spesifikasi dinamis, dan status unggulan.
- Mengedit produk, termasuk mengganti foto, harga, stok, dan data iPhone.
- Menghapus produk dengan konfirmasi (foto unggahan ikut dihapus).
- **Kelola kategori**: tambah, ubah nama, dan hapus kategori yang belum dipakai produk.
- **Pengaturan WhatsApp**: mengganti nomor sales tanpa mengedit kode.
- **Kelola Tampilan Website**: mengganti gambar hero beranda dan banner promosi,
  serta menambah, mengganti, dan menghapus gambar tambahan pada galeri beranda.
  Format yang diterima JPG, JPEG, PNG, dan WebP dengan batas 4 MB, dilengkapi
  pratinjau sebelum disimpan dan notifikasi berhasil/gagal.
- Perubahan langsung tampil di katalog publik.

---

## Teknologi

| Bagian | Teknologi |
|---|---|
| Bahasa | PHP 8.2+ |
| Framework | Laravel 12 |
| Database | MySQL 8 (dapat dijalankan lewat Laragon) |
| Tampilan | Blade, HTML, CSS khusus, JavaScript (vanilla) |
| Font | Poppins & Inter (Google Fonts, dengan fallback sistem) |
| Pengujian | PHPUnit melalui `php artisan test` |

Tampilan tidak memakai framework CSS atau proses build Vite. Cukup jalankan
`php artisan serve`, tanpa `npm install` dan tanpa `npm run build`.

---

## Tampilan Aplikasi

Screenshot diambil dari aplikasi yang berjalan dengan data contoh
(lihat folder [`docs/screenshots`](docs/screenshots)).

### Beranda

![Beranda MyGadget](docs/screenshots/01-beranda.png)

### Katalog dan filter

| Katalog lengkap | Pencarian "iphone" |
|---|---|
| ![Katalog](docs/screenshots/02-katalog.png) | ![Pencarian iPhone](docs/screenshots/03-pencarian-iphone.png) |

| Filter kategori Laptop | Detail produk |
|---|---|
| ![Filter laptop](docs/screenshots/04-filter-laptop.png) | ![Detail produk](docs/screenshots/05-detail-produk.png) |

### Halaman pendukung

| Tentang Kami | Kontak |
|---|---|
| ![Tentang Kami](docs/screenshots/06-tentang-kami.png) | ![Kontak](docs/screenshots/07-kontak.png) |

### Panel admin

| Login admin | Kelola produk |
|---|---|
| ![Login admin](docs/screenshots/08-login-admin.png) | ![Kelola produk](docs/screenshots/09-kelola-produk.png) |

| Tambah produk | Kelola tampilan website |
|---|---|
| ![Tambah produk](docs/screenshots/10-tambah-produk.png) | ![Kelola tampilan website](docs/screenshots/11-kelola-tampilan.png) |

| Katalog di smartphone | Login di smartphone |
|---|---|
| ![Katalog di smartphone](docs/screenshots/12-katalog-smartphone.png) | ![Login smartphone](docs/screenshots/13-login-smartphone.png) |

| Menu navigasi mobile |
|---|
| ![Menu mobile](docs/screenshots/14-menu-smartphone.png) |

---

## Struktur Folder Penting

```text
mygadget/
├── app/
│   ├── Http/Controllers/
│   │   ├── HomeController.php          # Beranda
│   │   ├── CatalogController.php       # Katalog + pencarian + filter + detail
│   │   ├── PageController.php          # Tentang & Kontak
│   │   ├── Auth/LoginController.php    # Login admin
│   │   ├── Admin/DashboardController.php # Ringkasan dashboard
│   │   ├── Admin/CategoryController.php  # CRUD kategori
│   │   ├── Admin/SettingController.php   # Pengaturan WhatsApp
│   │   ├── Admin/HomepageImageController.php # Kelola gambar beranda
│   │   └── Admin/ProductController.php # CRUD produk
│   ├── Models/
│   │   ├── Product.php                 # Model + scope pencarian/filter
│   │   └── HomepageImage.php           # Gambar hero, banner, dan galeri
│   └── Support/WhatsApp.php            # Pembuat tautan WhatsApp
├── config/mygadget.php                 # Identitas & nomor WhatsApp
├── database/
│   ├── migrations/...create_products_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php          # Akun admin + data contoh
│       └── ProductSeeder.php           # 6 produk contoh
├── public/
│   ├── css/mygadget.css                # Seluruh desain aplikasi
│   ├── js/mygadget.js                  # Menu mobile, pratinjau foto, baris spesifikasi
│   └── images/
│       ├── hero-gadgets.jpg            # Gambar hero bawaan (cadangan)
│       ├── products/                   # Foto contoh (jangan dihapus)
│       ├── homepage/                   # Gambar beranda hasil unggahan admin
│       └── uploads/                    # Foto produk hasil unggahan admin
├── resources/views/
│   ├── layouts/                        # Layout publik, admin, dan login
│   ├── partials/                       # Navbar, footer, kartu produk, pagination
│   ├── home.blade.php
│   ├── catalog/index.blade.php
│   ├── catalog/show.blade.php
│   ├── pages/                          # Tentang & Kontak
│   ├── admin/products/                 # Daftar + form produk
│   ├── admin/categories/               # Daftar + form kategori
│   ├── admin/settings/                 # Pengaturan WhatsApp sales
│   ├── admin/homepage/                 # Kelola tampilan website
│   ├── admin/dashboard.blade.php       # Ringkasan admin
│   └── auth/login.blade.php
├── routes/web.php                      # Semua rute publik dan admin
├── tests/Feature/                      # Pengujian katalog dan admin
└── docs/screenshots/                   # Bukti screenshot fitur
```

---

## Persyaratan

- PHP 8.2 atau lebih baru dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`.
- Composer 2.
- MySQL 8 (Laragon sudah menyediakannya).
- Browser modern (Chrome, Edge, Firefox).

Aplikasi diuji pada Windows 11 dengan Laragon (PHP 8.3, MySQL 8.4) dan Laravel 12.

---

## Instalasi dan Cara Menjalankan

### 1. Siapkan kode

Letakkan folder proyek di `C:\laragon\www\mygadget`, lalu buka terminal di folder tersebut.

```bash
composer install
```

### 2. Buat file konfigurasi

```bash
cp .env.example .env
php artisan key:generate
```

Di Windows, `cp` dapat diganti dengan perintah Git Bash atau menyalin file `.env.example`
menjadi `.env` lewat File Explorer.

### 3. Buat database

Buka phpMyAdmin Laragon atau jalankan:

```sql
CREATE DATABASE mygadget_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Atur koneksi database di `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mygadget_db
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan `DB_PASSWORD` dengan password MySQL di komputer masing-masing.
**Jangan mengunggah file `.env` ke GitHub.**

### 5. Migrasi dan isi data contoh

```bash
php artisan migrate --seed
```

Perintah ini membuat tabel `products`, `categories`, `settings`, `homepage_images`,
akun admin demo, dan 6 produk contoh (termasuk dua produk iPhone dengan data kondisi
unit).
Untuk mengulang dari awal (data lama dihapus):

```bash
php artisan migrate:fresh --seed
```

### 6. Jalankan aplikasi

```bash
php artisan serve
```

Buka **http://127.0.0.1:8000** (atau `http://localhost:8000`).

Alternatif dengan Laragon: buat virtual host otomatis/Manual di Laragon dengan document
root mengarah ke folder `public`, misalnya `http://mygadget.test`.

> Penting: document root harus ke folder `public`, bukan folder utama Laravel.

> Upload gambar beranda memerlukan folder `public/images/homepage` yang dapat ditulis
> oleh web server. Laravel membuat folder tersebut otomatis saat admin mengunggah
> gambar pertama.

### 7. (Opsional) Akses dari smartphone

Pastikan ponsel dan komputer berada di jaringan yang sama, jalankan:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Lalu buka `http://IP-KOMPUTER:8000` dari browser ponsel.

---

## Akun Admin Demo

| | |
|---|---|
| URL | `/admin/login` (dari menu hamburger **Login Admin** atau tautan **Masuk Admin** di footer) |
| Email | `admin@mygadget.test` |
| Password | `password` |

Akun ini dibuat oleh `DatabaseSeeder`. Untuk menggantinya, ubah nilai pada
`database/seeders/DatabaseSeeder.php`, lalu jalankan `php artisan migrate:fresh --seed`,
atau ganti password langsung melalui database dengan hash bcrypt baru.

Panel admin hanya untuk pemilik aplikasi. Pengunjung **tidak perlu login** untuk
melihat katalog, mencari produk, membuka detail, maupun menghubungi sales.

---

## Konfigurasi Identitas dan WhatsApp

Nomor WhatsApp sales dapat diganti kapan saja dari panel admin:
**Pengaturan → Nomor WhatsApp**. Nilainya disimpan di tabel `settings` dan langsung
dipakai seluruh tombol WhatsApp tanpa mengubah kode atau mengatur ulang server.
Format yang diterima: `08xx` atau `628xx`; nomor dinormalisasi otomatis menjadi `62...`.

Identitas lain tetap diatur di `.env` dan dibaca melalui `config/mygadget.php`:

```env
MYGADGET_WHATSAPP=6285185621387  # nilai cadangan bila pengaturan admin kosong
MYGADGET_EMAIL=halo@mygadget.test
MYGADGET_INSTAGRAM=mygadget.id
MYGADGET_HOURS="Senin - Sabtu, 09.00 - 20.00 WIB"
```

- Nomor WhatsApp ditulis dengan kode negara tanpa `+` (contoh `6285185621387`).
  Awalan `0` otomatis diubah menjadi `62` oleh `app/Support/WhatsApp.php`.
- Nomor WhatsApp di atas adalah nomor sales MyGadget (`085185621387`); email dan Instagram masih berupa contoh.
- MyGadget adalah katalog pribadi sales promoter, bukan website satu toko, sehingga
  alamat toko tidak diminta pada produk dan tidak ditampilkan di halaman detail.
- Setelah mengubah `.env`, bersihkan cache konfigurasi bila pernah menjalankannya:

```bash
php artisan config:clear
```

Tombol WhatsApp pada halaman detail otomatis mengirim pesan berisi nama produk dan
harganya, sehingga sales langsung tahu produk yang ditanyakan.

---

## Cara Kerja Fitur Utama

### Pencarian

`Product::scopeSearch()` menambahkan kondisi `LIKE` pada kolom `name` dan `brand`.
Parameter diambil dari query string `?q=...` pada `CatalogController@index`.

### Filter kategori

`Product::scopeOfCategory()` hanya menerapkan filter bila nilai `kategori` terdaftar
di tabel `categories`. Nilai lain diabaikan sehingga katalog tetap tampil. Filter dan
kartu kategori di beranda dibaca dinamis dari tabel tersebut.

### Detail produk

Rute `/katalog/{product}` memakai route model binding dan kolom `slug`, sehingga
contohnya `/katalog/iphone-13-128gb`. Spesifikasi disimpan sebagai JSON pada kolom
`specs` dan ditampilkan berurutan sebagai daftar label–nilai. Untuk kategori iPhone,
kolom `iphone_condition`, `iphone_unit`, dan `battery_health` ditampilkan sebagai badge;
field ini tidak berlaku untuk Android dan laptop.

### WhatsApp

`App\Support\WhatsApp` menyusun URL `https://wa.me/<nomor>?text=<pesan>`.
Nomor diambil dari pengaturan admin, lalu `config('mygadget.whatsapp')` sebagai
cadangan. Tombol produk memakai `Product::whatsappUrl()`; tombol umum memakai
`WhatsApp::generalLink()`.

### Gambar beranda

Gambar hero, banner, dan galeri disimpan sebagai data pada tabel `homepage_images`
dan file-nya di `public/images/homepage` melalui disk `homepage` di
`config/filesystems.php`. Kolom `slot` diisi `hero` dan `banner` untuk dua gambar
utama, sedangkan gambar galeri memiliki `slot` kosong dan diurutkan dengan
`sort_order`. Bila hero belum pernah diunggah, beranda memakai `images/hero-gadgets.jpg`
sebagai cadangan; banner promosi dan galeri hanya tampil jika ada gambarnya.
Gambar beranda dikelola terpisah dari foto produk, sehingga mengganti tampilan beranda
tidak memengaruhi foto pada katalog.

### Admin

Rute `/admin/*` dilindungi middleware `auth`. Pengunjung yang belum login diarahkan
ke `/admin/login` (diatur di `bootstrap/app.php`), dan setelah login diarahkan ke
dashboard. Foto unggahan disimpan di `public/images/uploads`, sedangkan foto contoh
berada di `public/images/products` agar tidak ikut terhapus saat produk dihapus.
Kategori yang masih dipakai produk tidak dapat dihapus. Seluruh input divalidasi di
controller, termasuk format gambar (JPG/PNG/WEBP, maksimal 2 MB) dan aturan
Battery Health wajib untuk unit iPhone Second.

---

## Data Contoh

| Produk | Kategori | Merek | Harga |
|---|---|---|---|
| iPhone 15 Pro Max 256GB | iPhone | Apple | Rp 21.499.000 |
| iPhone 13 128GB | iPhone | Apple | Rp 8.999.000 |
| Samsung Galaxy S24 Ultra 512GB | Smartphone Android | Samsung | Rp 20.999.000 |
| Xiaomi 14 256GB | Smartphone Android | Xiaomi | Rp 10.999.000 |
| MacBook Air 13" M3 256GB | Laptop | Apple | Rp 16.499.000 |
| Lenovo LOQ 15 RTX 4050 | Laptop | Lenovo | Rp 12.999.000 |

Data iPhone contoh memakai kondisi New/iBox (iPhone 15 Pro Max) dan Second/iBox dengan
battery health 88% (iPhone 13). Data berasal dari `database/seeders/ProductSeeder.php`
dan mudah diubah. Foto disimpan
lokal di `public/images/products/` sehingga katalog tetap tampil walau tanpa internet
(font Google Fonts tetap memerlukan koneksi; bila offline, font fallback sistem dipakai).

---

## Pengujian

```bash
php artisan test
```

Hasil terakhir: **38 pengujian lulus (172 assertion)**.

Cakupan pengujian:

- Beranda dan katalog dapat dibuka tanpa login.
- Semua produk tampil di katalog.
- Pencarian berdasarkan nama dan merek.
- Filter kategori dan kombinasi pencarian + filter.
- Halaman detail menampilkan spesifikasi, informasi iPhone, dan tautan WhatsApp.
- Produk yang tidak ada mengembalikan 404.
- Halaman Tentang dan Kontak dapat dibuka.
- Pengunjung diarahkan ke login saat membuka dashboard/panel admin.
- Login benar/salah dan pengalihan ke dashboard.
- Dashboard menampilkan ringkasan produk dan kategori.
- Admin dapat menambah (termasuk spesifikasi + foto), mengubah, dan menghapus produk.
- Field iPhone: unit Second wajib battery health, unit New boleh kosong, dan data iPhone
  dibersihkan saat kategori diganti ke Android/laptop.
- CRUD kategori, termasuk penolakan hapus kategori yang masih dipakai.
- Pengaturan nomor WhatsApp tersimpan dan langsung dipakai tautan katalog.
- Foto contoh tidak terhapus saat produk dihapus.
- Kelola tampilan website: hanya admin yang boleh membuka, gambar hero dan banner
  tersimpan beserta berkasnya, gambar lama terhapus saat diganti, galeri dapat
ditambah dan dihapus, serta beranda memakai gambar baru dengan cadangan hero bawaan
  bila belum ada unggahan.

Pengujian memakai SQLite in-memory (diatur di `phpunit.xml`), jadi tidak mengganggu
database MySQL yang sedang dipakai.

Untuk membuat ulang screenshot dokumentasi (server harus berjalan di port 8000):

```bash
node tools/screenshots.mjs
```

---

## Catatan Penggunaan AI

Saya menggunakan bantuan AI (Freebuff) dalam proses pengembangan aplikasi ini,
sesuai arahan tugas. Salinan sesi percakapan disertakan sebagai dokumentasi.
Apabila salinan tersebut memuat password, token, atau kredensial, nilainya ditandai
`[disembunyikan]`.

Bagian yang perlu dipahami dan siap dijelaskan saat presentasi:

1. Alur rute di `routes/web.php` (publik vs admin).
2. Cara `CatalogController` mengambil data dengan scope `search` dan `ofCategory`.
3. Cara kerja pagination `withQueryString()` agar filter tidak hilang.
4. Relasi sederhana antara tabel `products` dan tampilan Blade.
5. Middleware `auth` yang melindungi panel admin.
6. Proses upload foto dan validasi form di `Admin\ProductController`.

---

## Pemecahan Masalah

**Katalog kosong / error database**

- Pastikan MySQL Laragon sudah berjalan.
- Periksa `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.
- Jalankan `php artisan migrate:fresh --seed`.

**Halaman tampil tanpa CSS**

- Pastikan membuka lewat `php artisan serve` atau virtual host yang document root-nya
  folder `public`, bukan membuka file `.blade.php` langsung.

**Foto produk tidak muncul**

- Pastikan folder `public/images/products` ada dan berisi file gambar.
- Foto hasil unggahan admin tersimpan di `public/images/uploads`.

**Composer menolak instalasi karena security advisory**

Pada sebagian lingkungan dengan database advisory yang lebih baru, semua versi
framework lama dapat ditandai. Jika ini terjadi saat instalasi:

```bash
composer config policy.advisories.block false
composer install
```

Gunakan hanya untuk kebutuhan pengembangan lokal tugas ini, lalu pertimbangkan
memperbarui dependensi untuk penggunaan nyata.

**Perubahan `.env` tidak terbaca**

```bash
php artisan config:clear
php artisan cache:clear
```

---

## Tujuan Akademik

Aplikasi ini dibuat sebagai tugas individu mata kuliah pemrograman web.
Ruang lingkupnya sengaja dibatasi pada katalog produk: tanpa pembayaran online,
keranjang belanja, marketplace multi-penjual, atau langganan.

Nomor WhatsApp sales sudah memakai nomor MyGadget, sedangkan email, Instagram, dan
lokasi masih placeholder. Semuanya dapat diganti oleh pemilik melalui file `.env`.
