# Apex Event Organizer

Website event organizer bertema **outdoor activity** (hiking, camping, rafting, ekspedisi, team building) dengan landing page multi-section, halaman event & jurnal, formulir kontak, integrasi WhatsApp, serta dashboard admin/CMS.

Dibangun dengan **CodeIgniter 4.7.7** dan **Tailwind CSS 4.3**. CSS sudah dikompilasi sehingga hosting tidak membutuhkan Node.js.

---

## Fitur

### Website publik
- Landing page dengan hero **video background** (autoplay, muted, loop, fallback poster), event unggulan, tentang, kategori aktivitas, statistik, testimoni, jurnal, galeri, dan CTA.
- Menu **Portofolio** di navigasi landing page (desktop & mobile) + halaman portofolio dengan filter kategori, pencarian, studi kasus, dan proyek terkait.
- Halaman daftar event dengan pencarian, filter kategori, dan pagination.
- Detail event: deskripsi, itinerary, fasilitas, titik kumpul, harga, kuota, dan tombol pendaftaran via WhatsApp.
- Halaman jurnal/artikel dengan pencarian, kategori, dan pagination.
- Halaman detail artikel dengan share WhatsApp/Facebook/email dan artikel terkait.
- Halaman Tentang Kami dan halaman informasi legal yang datanya dikelola lewat CMS.
- Halaman kontak dengan formulir (tersimpan di database), informasi kontak, FAQ, dan WhatsApp.
- Tombol WhatsApp melayang di seluruh halaman: membuka dialog pilihan topik dan pesan sebelum diarahkan ke WhatsApp.
- Tombol WhatsApp pada header, detail event, dan halaman lain tetap bisa langsung membuka chat.
- SEO: meta title/description, canonical, Open Graph, JSON-LD Event/BlogPosting, sitemap.xml, robots.txt.
- Responsif, ringan, dan dapat digunakan tanpa framework JavaScript berat.

### Dashboard admin
- Login dengan password hash, session regeneration, CSRF, dan pembatasan percobaan login.
- Dashboard statistik, event terbaru, pesan terbaru, dan jadwal terdekat.
- CRUD Event (upload gambar, status draft/published, event unggulan, itinerary, fasilitas, SEO).
- CRUD Artikel (rich text editor, status, tanggal terbit, penulis, SEO).
- CRUD Portofolio (klien, lokasi, tanggal kegiatan, kategori, gambar, studi kasus, SEO).
- CRUD Halaman/CMS (tentang, syarat & ketentuan, kebijakan privasi, dan halaman baru).
- CMS landing page lengkap: identitas/brand, logo, favicon, hero, event unggulan, tentang, kategori, statistik, testimoni, jurnal, galeri, footer, kontak, media sosial, dan SEO.
- Setiap bagian landing page dapat ditampilkan/disembunyikan dari pengaturan.
- Semua teks, gambar, label kategori, dan testimoni di landing page dapat diedit dari 11 tab pengaturan.
- Kotak masuk formulir kontak, status dibaca/belum, balas via email/WhatsApp, dan hapus pesan.
- Profil admin: nama, email, avatar, dan ganti password.

---

## Stack

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.1+, CodeIgniter 4.7.7 |
| Database | MySQL / MariaDB |
| CSS | Tailwind CSS 4.3 (compiled) |
| Rich text | Quill 2 (hanya dimuat di admin) |
| Font | Fraunces + Manrope (self-hosted) |
| JavaScript | Vanilla JS |

Requirement ekstensi PHP: `intl`, `mbstring`, `mysqli`, `json`, `curl`, `openssl`, `fileinfo`.

---

## Menjalankan secara lokal

1. **Persiapan**
   - XAMPP/Laragon dengan PHP 8.1+.
   - Aktifkan ekstensi `intl` di `php.ini`:
     ```ini
     extension=intl
     ```
   - Pastikan Apache (mod_rewrite) dan MySQL berjalan.

2. **Install dependency PHP**
   ```bash
   composer install
   ```

3. **Konfigurasi environment**
   ```bash
   copy .env.example .env
   ```
   Untuk lokal, ubah `.env`:
   ```dotenv
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   database.default.hostname = localhost
   database.default.database = apex_event
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   ```

4. **Buat database**
   ```sql
   CREATE DATABASE apex_event CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. **Isi database — pilih salah satu**

   **A. Migrasi + seeder (disarankan saat development)**
   ```bash
   php spark migrate
   php spark db:seed ApexSeeder
   ```

   **B. Import SQL siap pakai**
   ```bash
   mysql -u root apex_event < database/apex_event.sql
   ```
   Alternatif: import `database/apex_event.sql` lewat phpMyAdmin.

6. **Jalankan**
   ```bash
   php spark serve
   ```
   Buka `http://localhost:8080`.

> Jika menggunakan Apache/XAMPP dengan document root mengarah ke folder `public/`, website dapat dibuka tanpa `php spark serve`.

---

## Login admin

- URL: `/admin/login`
- Email: `admin@apexeventorganizer.id`
- Password: `ApexAdmin2026!`

**Segera ganti password** melalui menu **Profil saya** setelah login pertama.

> Ganti juga nomor WhatsApp, email, alamat, dan tautan sosial media pada menu **Pengaturan Website**. Data yang ada di repo masih berupa placeholder.

### Mengelola konten landing page

Buka **Dashboard → Pengaturan**. Tersedia 11 tab:

| Tab | Yang diatur |
|---|---|
| Identitas & Brand | Nama website, wordmark, tagline, pengumuman, logo, favicon |
| Hero | Video background (upload MP4/WebM atau URL), poster/gambar cadangan, semua teks hero, label tombol, alt text |
| Event Unggulan | Eyebrow, judul, deskripsi, label tombol, teks saat event kosong |
| Tentang | Cerita, foto, kutipan, nilai, badge pengalaman, tombol |
| Kategori | Judul bagian serta nama dan deskripsi setiap kategori aktivitas |
| Statistik & Testimoni | Angka/label statistik dan tiga testimoni beserta nama pengunjung |
| Jurnal & Galeri | Judul jurnal, label kategori artikel, teks galeri, handle Instagram |
| Footer | Teks CTA penutup, judul kolom, label tautan, hak cipta, kredit |
| Kontak | WhatsApp, email, alamat, jam operasional, peta |
| Media Sosial | Instagram, Facebook, YouTube, TikTok |
| SEO | Meta title, description, keywords default |

Setiap tab dilengkapi pilihan **Tampilkan/Sembunyikan** untuk bagian yang relevan. Setelah selesai, klik **Simpan pengaturan**.

- **Video background hero:** unggah file MP4/WebM (maks. 40 MB) atau isi kolom URL video. Jika URL diisi, URL dipakai menggantikan file upload. Video diputar otomatis tanpa suara dan berhenti otomatis bila pengunjung mengaktifkan *prefers-reduced-motion*.
- **Poster hero:** gambar yang tampil saat video sedang dimuat, gagal diputar, atau dihapus. Jika video dihapus, hero otomatis memakai poster sebagai background gambar.
- Jika hosting membatasi upload, pastikan `upload_max_filesize` dan `post_max_size` PHP minimal 48M untuk video mendekati 40 MB. Video contoh sudah dioptimasi menjadi 720p ±0,9 MB sehingga tetap bisa diunggah pada batas default XAMPP/PHP 2 MB.
- **Logo** hanya mengganti ikon bulat di samping nama brand. Teks brand seperti **Apex. Event Organizer** dan **Apex. Control Room** tetap tampil. Gunakan gambar persegi (PNG/JPG/WEBP) agar hasil potongan bulat maksimal.
- **Favicon** tampil di tab browser. Gunakan gambar persegi (PNG/JPG/WEBP disarankan 64×64 px) atau file ICO.
- Menghapus logo/favicon dari pengaturan akan mengembalikan ikon bawaan.

### Mengelola portofolio

Menu **Portofolio** di landing page mengarah ke `/portofolio`. Daftar proyek dikelola dari **Dashboard → Portofolio**:

- Tambah/edit proyek: judul, kategori, klien/komunitas, lokasi, tanggal kegiatan, ringkasan, studi kasus (rich text), gambar, status, dan SEO.
- Filter kategori tersedia di halaman publik: Pendakian, Camping, Rafting, Ekspedisi, Team Building, Corporate Event, dan Lainnya.
- Portofolio berstatus `published` otomatis masuk ke halaman publik dan `sitemap.xml`.

Jika melakukan pembaruan dari versi awal, jalankan migrasi dan seeder untuk menambahkan tabel portofolio serta field CMS baru tanpa menimpa konten yang sudah ada:

```bash
php spark migrate
php spark db:seed ApexSeeder
```

---

## Build CSS (hanya saat mengubah tampilan)

CSS hasil build sudah tersedia di `public/assets/css/app.css`.

```bash
npm install
npm run build
```

Development:
```bash
npm run dev
```

Opsional, optimasi ulang gambar di `public/uploads` (butuh dependency dev `sharp`):
```bash
npm run optimize-images
```

File JS ada di `public/assets/js/app.js`. Quill disimpan lokal di `public/assets/vendor/quill/`.

---

## Struktur penting

```
app/
  Config/              konfigurasi aplikasi, route, filter, kategori, pager
  Controllers/         controller publik + Admin/
  Database/Migrations/ skema database
  Database/Seeds/      data contoh
  Filters/AdminAuth.php
  Helpers/             helper setting, format, icon
  Models/              Event, Article, Page, ContactMessage, User, SiteSetting
  Views/               layouts, partials, halaman publik, admin
public/
  assets/css/app.css   Tailwind hasil build
  assets/js/app.js
  uploads/             gambar event, artikel, halaman, setting, avatar admin
database/apex_event.sql
resources/css/app.css  sumber Tailwind
scripts/               utilitas dev optimasi gambar
```

---

## Deploy ke hosting

### Opsi 1 — VPS / hosting dengan document root yang bisa diatur (disarankan)

1. Upload/clone project ke server, misalnya `/home/username/apexeventorganizer`.
2. Arahkan document root domain/subdomain ke `.../apexeventorganizer/public`.
3. Jalankan `composer install --no-dev --optimize-autoloader` (jika composer tersedia). Jika tidak, upload folder `vendor/` dari lokal.
4. Buat database dan import `database/apex_event.sql`, atau jalankan migrasi:
   ```bash
   php spark migrate
   php spark db:seed ApexSeeder
   ```
5. Salin `.env.example` menjadi `.env`, kemudian isi:
   ```dotenv
   CI_ENVIRONMENT = production
   app.baseURL = 'https://domainkamu.com/'
   app.forceGlobalSecureRequests = true
   database.default.hostname = localhost
   database.default.database = username_db
   database.default.username = username_db
   database.default.password = password_db
   database.default.DBDriver = MySQLi
   ```
6. Pastikan folder berikut writable:
   ```
   writable/
   public/uploads/
   ```
7. Pastikan HTTPS aktif.
8. Hapus/perketat akses `.env` (biasanya sudah di luar document root).

### Opsi 2 — cPanel/shared hosting tanpa custom document root

Jika hosting tidak mengizinkan document root diubah:

- Gunakan subdomain yang document root-nya dapat diatur, atau
- Tempatkan seluruh aplikasi di luar `public_html` lalu buat symlink, atau
- Hubungi penyedia hosting untuk mengarahkan domain ke folder `public/`.

Jangan meng-upload folder `.env`, `vendor` versi dev, `node_modules`, `downloads`, serta file log ke repository publik. `vendor/` diperlukan di server jika composer tidak tersedia, tetapi tidak disimpan di Git.

### Checklist sebelum live

- [ ] `CI_ENVIRONMENT=production`
- [ ] `app.baseURL` sudah domain HTTPS
- [ ] Password admin sudah diganti
- [ ] Nomor WhatsApp, email, alamat, dan maps sudah diganti
- [ ] Media sosial sudah diganti
- [ ] Konten event/artikel/legal sudah disesuaikan
- [ ] Folder `writable` dan `public/uploads` writable
- [ ] Backup database rutin
- [ ] SSL/HTTPS aktif

---

## Upload ke GitHub

```bash
git init
git branch -M main
git add .
git commit -m "feat: Apex Event Organizer website"
git remote add origin https://github.com/USERNAME/apex-event-organizer.git
git push -u origin main
```

File `.env`, `vendor/`, `node_modules/`, `downloads/`, log, dan session sudah dikecualikan lewat `.gitignore`.

---

## Catatan keamanan

- CSRF protection aktif secara global.
- Password disimpan dengan `password_hash()`.
- Upload gambar/logo/favicon dibatasi tipe, ukuran, dan ekstensi hasil konversi; PHP dinonaktifkan di folder uploads melalui `.htaccess`. Favicon menerima PNG atau ICO.
- Form kontak dibatasi throttling 3 pesan per menit per IP.
- Login dibatasi 10 percobaan per 10 menit.
- Jangan menaruh kredensial database di repository. Gunakan `.env` di server.

---

## Lisensi & kredit

Kode aplikasi: MIT (lihat `LICENSE`).

- Foto contoh berasal dari [Unsplash](https://unsplash.com) dan [Pexels](https://www.pexels.com). Lihat `CREDITS.md`.
- Ikon: Lucide (ISC).
- Font: Fraunces & Manrope via Google Fonts (SIL Open Font License).
- Editor: Quill (BSD-3-Clause).

Untuk penggunaan produksi, disarankan mengganti foto contoh dengan dokumentasi dan aset milik Apex sendiri.
