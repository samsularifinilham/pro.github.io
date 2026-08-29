# SAM Developer

**Build. Design. Solve.** Solusi digital modern untuk membantu mengubah ide menjadi karya nyata.

Website profesional untuk portofolio, layanan jasa, dan toko digital — dibangun dengan teknologi
PHP, MySQL, dan desain modern (glassmorphism, gradient biru, tipografi bersih).

---

## Requirements

| Kebutuhan | Versi / Catatan |
|---|---|
| PHP | 8.0 – 8.3 (PDO, mbstring, OpenSSL) |
| MySQL | 5.7+ / 8.0+ |
| Server | XAMPP, Laragon, atau Apache + PHP |
| Browser | Chrome / Firefox / Edge (modern) |
| Editor | VS Code (direkomendasikan) |

---

## Installation

1. Letakkan folder project di dalam direktory **`htdocs`** (misalnya: `C:\xampp\htdocs\SAM-Developer`).
2. Jalankan **Apache** dan **MySQL** lewat XAMPP / Laragon.
3. Buka **phpMyAdmin**, buat database baru bernama **`sam_developer`**, lalu import file
   `database/sam_developer.sql` melalui tab *Import*.
   - Atau jalankan SQL secara manual:
     ```bash
     mysql -u root -p < database/sam_developer.sql
     ```
4. Buka file **`config/database.php`** dan sesuaikan konstanta `DB_HOST`, `DB_NAME`, `DB_USER`,
   dan `DB_PASS` jika environment kamu berbeda dari default XAMPP (`root` tanpa password).
5. Pastikan folder **`uploads/`** dapat ditulis oleh server web (untuk unggahan file produk).
6. Buka browser dan kunjungi: `http://localhost/SAM-Developer/`

> Akun admin default dibuat otomatis (hashing password) saat pertama kali halaman admin dibuka
> dan tabel `users` masih kosong.

---

## Cara Login Admin

1. Buka `http://localhost/SAM-Developer/admin/login.php`
2. Masukkan **username** `admin` (akun otomatis dibuat pada langkah pertama).
3. Untuk password, silakan cek fungsi `ensureDefaultAdmin()` di `config/database.php` —
   password di-hash otomatis dan **tidak pernah disimpan dalam teks biasa**.

Setelah berhasil login, kamu akan diarahkan ke **Dashboard Admin**.

---

## Panduan Admin

### Melihat Pesanan
1. Login ke admin panel.
2. Klik menu **Pesanan** di sidebar.
3. Semua order (jasa maupun produk) tampil dalam tabel.
4. Klik tombol **Detail** untuk melihat informasi lengkap dan mengubah status order.

### Menambah Project
1. Klik menu **Project** di sidebar.
2. Isi form: Judul, Kategori, Teknologi, Thumbnail, Live Demo, Repository.
3. Klik **Simpan**. Project akan langsung muncul di halaman utama.

### Menambah Jasa
1. Klik menu **Jasa** di sidebar.
2. Isi form: Nama Jasa, Deskripsi, Fitur (satu per baris), Harga, Estimasi, Gambar.
3. Klik **Simpan**. Jasa akan langsung muncul di halaman layanan.

### Menambah Produk
1. Klik menu **Produk** di sidebar.
2. Isi form: Nama, Kategori, Deskripsi, Harga, Thumbnail, File Produk (zip/pdf/doc/img,
   maksimal 10 MB), Rating, Lisensi.
3. Klik **Simpan**. Produk akan langsung tersedia di Digital Store.

### Edit / Hapus
- Setiap entri memiliki tombol **Edit** (mengisi form dengan data yang ada) dan **Hapus**
  (konfirmasi sebelum menghapus).

---

## Struktur Folder

```
SAM-Developer/
├── admin/                 # Panel admin (login, dashboard, CRUD)
│   ├── includes/          # Auth, layout, flash
│   ├── css/               # Admin stylesheet
│   ├── js/                # Admin script
│   └── *.php              # Halaman admin
├── assets/                # Aset statis
├── config/                # Konfigurasi database
├── database/              # SQL schema + seed data
├── includes/              # Header, navbar, footer, helper
├── uploads/               # File unggahan produk
├── css/style.css          # Frontend stylesheet
├── js/script.js           # Frontend script
├── *.php                  # Halaman utama (index, about, project, jasa, store, dll.)
├── favicon.svg            # Favicon (SVG)
├── 404.php                # Halaman error 404
├── sitemap.xml            # Sitemap SEO
├── robots.txt             # Sitemap crawler directives
├── .htaccess
└── README.md
```

---

## Fitur Utama

| No | Fitur | Status |
|---|---|---|
| 1 | Desain UI/UX (Luxury, Elegant, Modern, Clean) | ✅ |
| 2 | Navbar sticky + glass effect + responsive | ✅ |
| 3 | Footer lengkap (menu, layanan, kontak) | ✅ |
| 4 | Halaman Beranda premium dengan hero & statistik | ✅ |
| 5 | Statistik dengan animasi counter | ✅ |
| 6 | Halaman Project (grid + filter) | ✅ |
| 7 | Detail Project | ✅ |
| 8 | Halaman Jasa | ✅ |
| 9 | Detail Jasa | ✅ |
| 10 | Form Pemesanan Jasa | ✅ |
| 11 | Digital Store (grid + search + filter + sort) | ✅ |
| 12 | Detail Produk | ✅ |
| 13 | Halaman Checkout (sistem order) | ✅ |
| 14 | Halaman Kontak | ✅ |
| 15 | Database MySQL lengkap | ✅ |
| 16 | Koneksi database PHP (PDO) | ✅ |
| 17 | Admin Login | ✅ |
| 18 | Admin Dashboard | ✅ |
| 19 | Admin Pesanan (lihat + ubah status) | ✅ |
| 20 | CRUD Project | ✅ |
| 21 | CRUD Jasa | ✅ |
| 22 | CRUD Produk | ✅ |
| 23 | Admin Pesan (baca + hapus) | ✅ |
| 24 | Responsive (mobile, tablet, desktop) | ✅ |
| 25 | Animasi (fade, hover, scroll, counter) | ✅ |
| 26 | Error handling yang jelas | ✅ |
| 27 | Keamanan (hash, session, prepared stmt, CSRF) | ✅ |
| 28 | Favicon SVG + Theme Color | ✅ |
| 29 | Canonical URL + Open Graph Meta Tags | ✅ |
| 30 | Sitemap.xml + robots.txt | ✅ |
| 31 | Redirect HTML→PHP (anti-duplikat konten) | ✅ |
| 32 | Halaman Error 404 kustom | ✅ |

---

## Keamanan

- Password disimpan dengan **`password_hash()`** (bcrypt/Argon2), tidak pernah plaintext.
- Semua query database menggunakan **prepared statements**.
- Form dilindungi dengan **CSRF token**.
- Halaman admin dilindungi dengan **session authentication**.
- Input divalidasi; output disanitasi dengan `htmlspecialchars`.
- Upload file validasi ekstensi dan ukuran maksimal.
- Error database tidak pernah ditampilkan ke pengguna akhir.

---

## Catatan Pengembangan

- Saat ini checkout berfungsi sebagai **sistem pemesanan** (order record).
  Pembayaran belum terhubung ke payment gateway; status order otomatis
  `Menunggu Pembayaran` setelah order dibuat.
- Demo project yang belum tersedia akan menampilkan teks
  *"Demo segera tersedia"* tanpa link palsu.

## Tahap 2: Peningkatan Lanjutan (SEO & UX)

Berikut penyempurnaan yang ditambahkan setelah Tahap 1:

- **Favicon SVG**: favicon.svg dengan desain brand (light blue gradient + code bracket)
- **Canonical URL**: Mencegah duplikat konten pada setiap halaman
- **Open Graph Meta Tags**: og:title, og:description, og:image, og:url untuk sharing sosial
- **Theme Color**: theme-color + apple-mobile-web-app-capable untuk PWA-like pengalaman
- **Sitemap.xml**: Daftar URL penting untuk pencarian
- **robots.txt**: Direktif crawler
- **Redirect HTML to PHP**: index.html dan tentang.html otomatis redirect ke versi PHP dinamis
- **Halaman Error 404**: 404.php custom dengan desain konsisten
- **Perbaikan teks**: Checkout success message diperbaiki

---

© 2026 SAM Developer. All rights reserved.