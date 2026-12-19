# Patch Note Tracker

**Game Update Log** — aplikasi web untuk mencatat, menelusuri, dan menganalisis
**patch note game**. Dibangun dengan **Laravel 13 + Blade**, database
**SQLite**, dan grafik **Chart.js** tanpa proses build npm. Chart.js dan font
disimpan lokal di dalam project, jadi aplikasi tetap tampil normal meski
laptop demo tidak terhubung ke internet.

Ini adalah versi cadangan (Laravel) dari project yang sama dengan versi
React/Vercel/Supabase. Teks UI dan token desainnya sama; perbedaannya: cara
menjalankannya, logo game berwarna disimpan lokal, Chart.js & font dibundel
lokal, serta ada tambahan game Counter-Strike 2 (lihat bagian Dataset).

---

## Fitur

- **Auth & mode baca publik** — tamu (tanpa login) bisa membaca halaman
  Patch Notes, Games, dan Analytics beserta detailnya; register, login, logout
  (Laravel Breeze) untuk menjadi editor yang boleh menambah/mengubah/menghapus
  data. Catatan jujur: pendaftaran masih terbuka, jadi siapa pun yang mendaftar
  otomatis menjadi editor — cukup untuk demo, bukan untuk produksi.
- **Dashboard** — statistik total game / patch note / perubahan beserta rincian
  per kategori, 5 patch note terbaru, aksi cepat (tambah game / patch note),
  tabel game dengan jumlah patch note dan aksi CRUD, serta 4 kartu informasi
  **"Fitur akan datang"** (tanpa tombol atau tautan).
- **CRUD Game** — daftar dengan pencarian dan pagination, halaman detail,
  tambah, edit, hapus dengan dialog konfirmasi (cascade ke patch note).
- **CRUD Patch Note** — game, versi, judul, tanggal rilis, ringkasan, isi,
  beserta **perubahan bertingkat** (`buff`, `nerf`, `fix`, `fitur_baru` dengan
  target dan deskripsi). Filter per game & kategori, pencarian, halaman detail
  per kelompok kategori. Saat edit, perubahan disinkronkan (id lama diperbarui,
  baris baru ditambah, baris yang dihapus dari form ikut terhapus).
- **Analytics** — 4 grafik Chart.js dari data database: donat komposisi
  kategori, batang patch note per game, batang bertumpuk kategori per game,
  dan garis aktivitas per bulan. Semua murni agregasi data, **bukan** machine
  learning. Chart.js dimuat dari file lokal (`public/js/vendor/chart.umd.min.js`),
  bukan CDN.
- **Mode terang & gelap** — toggle manual, default mengikuti sistem,
  tersimpan di `localStorage` (`pnt-theme`). Warna grafik ikut berganti karena
  dibaca dari CSS variables.
- **Akun demo** (khusus UAS) — kotak "Akun demo" + tombol "Isi Akun Demo" di
  halaman login, hanya tampil bila `APP_SHOW_DEMO=true`.
- **Profile** — lihat email & tanggal bergabung, ubah nama tampilan, logout.

---

## Tech Stack

| Lapisan | Teknologi |
| --- | --- |
| Framework | Laravel 13 |
| Tampilan | Blade, CSS murni (`public/css/app.css`), JS murni (`public/js/app.js`), font lokal (`public/fonts/`) |
| Auth | Laravel Breeze (Blade) |
| Database | SQLite |
| Grafik | Chart.js 4.4.7 lokal (`public/js/vendor/chart.umd.min.js`) |

Tanpa Vite/Tailwind/npm build, tanpa Supabase/Vercel/Gemini, tanpa fitur AI/ML,
dan tanpa CDN — seluruh aset (CSS, JS, grafik, font, logo) dilayani dari
`public/`.

---

## Cara Menjalankan

Prasyarat: PHP 8.3+ (dengan ekstensi `pdo_sqlite`), Composer.

```bash
composer install

copy .env.example .env        # Windows
# cp .env.example .env        # Linux/macOS

php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Atau gunakan skrip bawaan setelah `.env` ada:

```bash
composer run setup   # install, key, migrate --seed
composer run dev     # php artisan serve
```

### Akun demo (opsional, khusus UAS)

Repo ini **tidak** berisi kredensial asli. `.env.example` sengaja dikosongkan
(`APP_SHOW_DEMO=false`, `DEMO_EMAIL=`, `DEMO_PASSWORD=`), sehingga setelah
langkah di atas aplikasi berjalan tanpa akun demo — silakan **Daftar** lewat
halaman `/register` untuk membuat akun biasa.

Untuk mengaktifkan akun demo di komputer Anda sendiri:

1. Buka `.env`, isi `DEMO_EMAIL` dan `DEMO_PASSWORD` dengan pilihan Anda.
   Bila nilai mengandung `#`, spasi, atau karakter khusus lain, bungkus
   dengan tanda kutip ganda — misalnya `DEMO_PASSWORD="Rahasia#2026"` —
   karena tanpa tanda kutip karakter setelah `#` dianggap komentar oleh
   pembaca `.env`.
2. Set `APP_SHOW_DEMO=true` agar kotak "Akun demo" + tombol "Isi Akun Demo"
   tampil di halaman login.
3. Jalankan:

   ```bash
   php artisan config:clear
   php artisan db:seed --class=DemoUserSeeder
   ```

   Seeder membaca `DEMO_EMAIL` / `DEMO_PASSWORD` dari `.env` dan membuat
   (atau memperbarui) akun tersebut. Bila salah satu kosong, seeder melewati
   akun demo dengan peringatan.

4. Login memakai email/password yang Anda isi sendiri, atau tekan
   "Isi Akun Demo" lalu "Masuk".

Setelah masa UAS, set `APP_SHOW_DEMO=false` dan kosongkan `DEMO_*`.

---

## Struktur Project

```
app/
├─ Http/Controllers/          Auth, Dashboard, Game, PatchNote, Analytics, Profile
├─ Http/Requests/             Validasi form (login, game, patch note, profil)
└─ Models/                    User, Game, PatchNote, GameChange
config/demo.php               Pengaturan akun demo dari .env
database/
├─ migrations/                users bawaan + games, patch_notes, game_changes
├─ seeders/                   GameSeeder (4/9/32), DemoUserSeeder
└─ database.sqlite            (gitignored)
public/
├─ css/app.css                Token warna light/dark + seluruh gaya
├─ css/fonts.css              @font-face lokal (Plus Jakarta Sans, JetBrains Mono)
├─ fonts/                     File font .woff2 (tanpa Google Fonts/CDN)
├─ js/app.js                  Tema, drawer, dialog hapus, baris perubahan, toast
├─ js/analytics.js            Grafik Chart.js
├─ js/vendor/chart.umd.min.js Chart.js 4.4.7 lokal (tanpa CDN)
└─ images/games/              Logo resmi berwarna: Mobile Legends, VALORANT, Genshin Impact, Counter-Strike 2
resources/views/
├─ layouts/                   app, auth (split), error
├─ partials/                  flash, confirm-dialog, pagination
├─ auth/                      login, register
├─ games/                     index, show, create, edit, _form
├─ patch-notes/               index, show, create, edit, _form, _change-row
├─ profile/edit.blade.php
├─ dashboard.blade.php
├─ analytics.blade.php
└─ errors/                    404, 403, 419, 500
routes/web.php                Semua rute (publik: baca games/patch-notes/analytics; auth: tulis data, dashboard, profile)
tests/Feature/AppFlowTest.php  Tes alur utama
```

---

## Pengujian

```bash
php artisan test
```

Hasil terakhir: **20 tes lulus, 256 assertion** (tamu boleh membaca halaman
publik dengan subjudul netral tanpa tombol tulis, form hapus, maupun dialog konfirmasi; editor tetap
melihat tombol tulis; tamu dialihkan ke login saat membuka halaman tulis
dan saat mencoba POST/PUT/PATCH/DELETE tanpa mengubah database; root `/` tamu
→ daftar patch note dan root user login → dashboard, login kembali ke halaman
yang diminta, dataset seeder 4 game / 9 patch note / 32 perubahan beserta
file cover, kotak akun demo on/off, login/logout, dashboard, CRUD game +
validasi, validasi cover lokal/URL, CRUD patch note dengan sinkronisasi
perubahan, filter & search, analytics dengan Chart.js lokal tanpa CDN,
aset lokal, update profil).

---

## Dataset

Seeder berisi **4 game, 9 patch note, 32 perubahan**:

| Game | Patch Note | Perubahan |
| --- | --- | --- |
| Mobile Legends: Bang Bang | 3 | 11 |
| VALORANT | 2 | 7 |
| Genshin Impact | 2 | 7 |
| Counter-Strike 2 | 2 | 7 |

Tiga game pertama (7 patch note, 25 perubahan) disalin dari
`supabase/seed.sql` versi React. Counter-Strike 2 (2 patch note, 7 perubahan)
ditambahkan pada versi Laravel atas permintaan pemilik project; teks patch
note CS2 adalah **data contoh ilustratif**, bukan kutipan resmi dari Valve.
Seluruh dataset (termasuk versi React) berisi tanggal dan angka contoh untuk
keperluan demo, bukan arsip patch note resmi.

---

## Kredit Logo

Logo/gambar game bawaan di `public/images/games/` adalah logo resmi
berwarna milik masing-masing pemiliknya dan dipakai di sini hanya untuk
keperluan demo edukasi:

- Mobile Legends: Bang Bang — logo resmi (PNG transparan, Wikimedia Indonesia)
- VALORANT — ikon V resmi berwarna merah (Wikimedia Commons)
- Genshin Impact — ikon aplikasi Paimon (Google Play resmi)
- Counter-Strike 2 — key art resmi (Steam)

Kolom cover game menerima URL `http/https` atau path lokal `/images/...`.

Aset pihak ketiga lain yang ikut dibundel:

- Chart.js 4.4.7 — lisensi MIT (`public/js/vendor/chart.umd.min.js`)
- Font Plus Jakarta Sans & JetBrains Mono — SIL Open Font License 1.1
  (`public/fonts/`, subset latin dari Google Fonts)

---

## Roadmap

Fitur yang ditunda (ditampilkan sebagai kartu informasi "Fitur akan datang"
di Dashboard, tanpa tombol atau halaman palsu):

1. **Klasifikasi kategori otomatis** — menentukan kategori perubahan dari teks
   deskripsi secara otomatis.
2. **Prediksi tren update** — memperkirakan jadwal patch berikutnya dari
   riwayat update.
3. **Ringkasan patch note otomatis** — merangkum patch note panjang menjadi
   poin-poin singkat.
4. **Rekomendasi patch terkait** — menampilkan patch note relevan lain.
5. Reset password & verifikasi email (controller Breeze sudah disederhanakan
   pada versi ini).
6. Upload file gambar cover (saat ini cover memakai path lokal `/images/...`
   atau URL `http/https`).

> Aplikasi ini **tidak** memakai machine learning atau model prediksi. Semua
> angka di Dashboard dan Analytics dihitung langsung dari database.
