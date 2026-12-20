# PROGRESS — Patch Note Tracker (versi Laravel)

Versi cadangan berbasis Laravel dari project yang sama dengan versi
React/Vercel/Supabase. Dokumen ini diperbarui setiap tahap.

Terakhir diperbarui: 20 Desember 2026

---

## Ringkasan Status

| Fase | Isi | Status |
| --- | --- | --- |
| **Fase 1** | Scaffold Laravel 13 + Breeze (Blade) tanpa build npm, SQLite, `.env.example`, `config/demo.php` | ✅ Selesai |
| **Fase 2** | Model Game/PatchNote/GameChange, migrasi, seeder data 4 game / 9 patch note / 32 perubahan (termasuk Counter-Strike 2, data contoh) + akun demo | ✅ Selesai & terverifikasi |
| **Fase 3** | Layout app (sidebar/topbar) & split login, token warna light/dark, font, JS interaksi (tema, drawer, dialog hapus, baris perubahan) | ✅ Selesai |
| **Fase 4** | Auth: login, register, logout (Breeze) | ✅ Selesai & teruji |
| **Fase 5** | Dashboard: statistik, patch note terbaru, aksi cepat, tabel game, 4 kartu "Fitur akan datang" | ✅ Selesai & teruji |
| **Fase 6** | CRUD Game: list + search + pagination, detail, tambah, edit, hapus (konfirmasi) | ✅ Selesai & teruji |
| **Fase 7** | CRUD Patch Note + perubahan bertingkat, filter game/kategori, search, detail | ✅ Selesai & teruji |
| **Fase 8** | Analytics: 4 grafik Chart.js 4.4.7 lokal (`public/js/vendor/`), font lokal (`public/fonts/`), tanpa CDN; warna dari CSS variables, ikut tema | ✅ Selesai & teruji |
| **Fase 9** | Profile: email, nama tampilan, logout | ✅ Selesai & teruji |
| **Fase 10** | README, pengujian akhir (clone baru, visual desktop/mobile, audit aset & rahasia), push ke GitHub | ✅ Selesai (push `main` ke repo Laravel) |
| **Fase 11** | Mode baca publik: tamu boleh membaca games, patch notes, analytics; hanya akun login (editor) yang boleh menulis. Tag pengaman `demo-v1`, dikerjakan di branch `public-read-mode` | ✅ Selesai & teruji |

Keterangan: ✅ selesai · 🔄 sedang dikerjakan / sebagian · ⬜ belum mulai.

---

## Sudah Teruji

### Otomatis

- `php artisan test` → **20 tes lulus, 256 assertion**: mode baca publik
  (tamu 200 di daftar/detail games & patch notes dan analytics dengan subjudul
  netral, tanpa teks
  tombol Tambah/Edit/Hapus, tanpa form `data-confirm`/dialog konfirmasi,
  tanpa data akun; editor tetap melihat tombol tulis; tamu dialihkan ke login
  untuk halaman tulis, dashboard, profile, dan semua POST/PUT/PATCH/DELETE
  tanpa mengubah database; root tamu → daftar patch note, root user login →
  dashboard; login kembali ke halaman yang diminta), dataset seeder 4 game /
  9 patch note / 32 perubahan beserta keberadaan file cover, kotak akun demo
  on/off, login/logout, dashboard, CRUD game + validasi, validasi cover lokal
  `/images/...` vs URL, CRUD patch note dengan diff perubahan, filter & search
  patch note, analytics memakai Chart.js lokal (tanpa CDN), aset lokal (chart,
  font, `fonts.css`) ada dan halaman tidak memuat URL CDN/Google Fonts,
  update profil.

### Manual (HTTP terhadap `php artisan serve`)

- `GET /` → tamu diarahkan ke `/patch-notes` (daftar patch note), user login
  ke `/dashboard`; halaman baca publik (games, detail game, patch notes,
  detail patch note, analytics) → 200 tanpa login, sedangkan halaman tulis,
  dashboard, dan profile tetap redirect ke login.
- Login akun demo dari `.env` berhasil, logout kembali ke `/login`, rute
  terproteksi kembali redirect.
- Validasi: login salah → pesan "Email atau password salah"; form game
  tanpa nama → "Nama game wajib diisi"; register kosong/format salah →
  pesan per field.
- CRUD game (buat → edit → hapus) dan CRUD patch note (buat dengan 2
  perubahan → edit: 1 diperbarui, 1 dihapus, 1 ditambah → hapus) berjalan.
- Halaman 404 kustom tampil untuk data yang tidak ada.

### Manual (browser)

- Halaman login (split layout), kotak "Akun demo" + tombol "Isi Akun
  Demo" mengisi email & password tanpa login otomatis.
- Dashboard dengan data asli 4/9/32 (4 game, 9 patch note, 32 perubahan)
  dan 4 kartu "Fitur akan datang" tanpa tombol/tautan.
- Analytics: 4 grafik tampil dengan angka benar (total 32 perubahan;
  11 buff / 8 nerf / 6 fix / 7 fitur baru; 2/2/3/2 patch note per game,
  termasuk Counter-Strike 2; aktivitas Jul 2, Agu 1, Sep 3, Okt 3) dan
  warna grafik berubah saat tema diganti (light → dark), tema tersimpan
  di `localStorage`.
- Chart.js 4.4.7 dimuat dari `/js/vendor/chart.umd.min.js` dan font dari
  `/fonts/*.woff2`; tidak ada satu pun request ke domain luar (tanpa CDN /
  Google Fonts) dan keempat grafik tetap tampil.
- Cover game memakai logo/gambar asli berwarna yang disimpan lokal di
  `public/images/games/` (Mobile Legends PNG, ikon V merah VALORANT PNG,
  ikon Paimon Genshin PNG, key art Counter-Strike 2 JPG). Keempat halaman
  detail menampilkan cover pada panel gelap (logo transparan terbaca di
  mode terang & gelap); daftar game, pencarian, dan navigasi ke
  Counter-Strike 2 berjalan; form edit valid untuk path lokal; tanpa
  error konsol.
- Tanpa error di konsol browser (kecuali 404 yang disengaja pada halaman
  uji `/halaman-tidak-ada`).

### Manual (mode baca publik, 20 Desember 2026)

- Tamu (browser, tanpa login): `/` → daftar patch note; sidebar berisi
  Patch Notes, Games, Analytics, Masuk, Daftar (tanpa Dashboard/Profile/
  Logout); filter kategori dan pencarian game berfungsi; detail game &
  patch note, analytics, dan toggle tema berfungsi (tersimpan `dark` di
  `localStorage`); tidak ada tombol Tambah/Edit/Hapus maupun dialog hapus
  di halaman publik; tanpa error konsol.
- Editor (login lewat "Isi Akun Demo"): tombol tulis muncul kembali;
  tambah patch note dengan 2 perubahan → Analytics 9→10 patch note,
  32→34 perubahan (rata-rata 3,6→3,4); hapus patch note uji lewat dialog
  konfirmasi → data kembali 9 patch note / 32 perubahan; logout → mode
  tamu kembali.
- Visual desktop 1440×900 & mobile 390×844 (Chrome headless): halaman
  publik tidak mengalami overflow horizontal (diukur `scrollWidth` =
  `clientWidth` pada viewport 390px untuk games, patch notes, analytics,
  dan kedua halaman detail).

### Manual (final, 19 Desember 2026 — sebelum mode baca publik)

> Catatan: bagian ini merekam verifikasi saat aplikasi masih mewajibkan login.
> Setelah Fase 11 (mode baca publik), jumlah tes menjadi 20 dan halaman publik
> bisa dibuka tanpa login.

- **Clone baru dari GitHub** (`git clone` ke folder kosong) dua jalur:
  1. Mengikuti README langkah demi langkah (`composer install`,
     `copy .env.example .env`, `key:generate`, buat file SQLite,
     `migrate --seed`) → 4 game / 9 patch note / 32 perubahan, kotak akun
     demo tersembunyi, register akun baru berhasil, semua halaman 200,
     aset lokal (Chart.js, font, 4 cover) 200, `php artisan test` lulus.
  2. `composer run setup` → `.env`, `APP_KEY`, database, seed, dan
     15 tes lulus tanpa langkah tambahan (jumlah tes saat itu, sebelum Fase 11;
     setelah mode baca publik jumlahnya menjadi 20 tes / 256 assertion).
  Setelah `DEMO_EMAIL` / `DEMO_PASSWORD` / `APP_SHOW_DEMO=true` diisi di
  `.env` clone dan `php artisan db:seed --class=DemoUserSeeder`, kotak demo
  tampil dan login demo mengarah ke `/dashboard`.
- **Visual desktop 1440×900 & mobile 390×844** (Chrome headless via CDP):
  login, register, dashboard, games, detail CS2 & ML, tambah/edit game,
  patch notes, detail/tambah/edit patch note, analytics, profile, dan
  halaman 404 — tanpa overflow horizontal, tanpa gambar rusak, drawer
  mobile buka/tutup benar (sidebar `fixed` 264px → 0), mode gelap tetap
  setelah reload, grafik berganti warna palet (`#2f7d4f…` → `#4fb37a…`),
  tanpa request ke domain luar. Screenshot disimpan di folder backup.
- **Kepatuhan desain**: tidak ada `gradient`, `backdrop-filter`,
  `box-shadow`, `text-shadow`, atau `filter` di CSS; radius maksimal 6px;
  satu warna aksen; 4 kartu "Fitur akan datang" tanpa `<a>`, `<button>`,
  `<form>`, atau `onclick`; tidak ada emoji di tampilan UI.
- **Audit rahasia**: tidak ada `APP_KEY`, password demo, atau `.env` di
  seluruh riwayat git maupun repo GitHub; email demo pernah tercatat di
  commit dokumentasi lalu riwayat ditulis ulang (force-push) dan sudah
  diverifikasi bersih.

---

## Belum Teruji / Keterbatasan

- Data Counter-Strike 2 (2 patch note, 7 perubahan) adalah **data contoh
  ilustratif** buatan penyusun atas permintaan pemilik project, bukan
  kutipan patch note resmi Valve. Tiga game lain disalin dari
  `supabase/seed.sql` versi React (juga data demo).
- Versi React (`supabase/seed.sql`) masih memakai URL picsum dan belum
  memiliki data Counter-Strike 2; perubahan ini baru diterapkan di versi
  Laravel.
- Cadangan offline di flashdisk belum bisa dibuat karena tidak ada drive
  removable yang terpasang saat pemeriksaan; folder cadangan sementara
  (termasuk `vendor`, `.env`, database, dan screenshot) sudah disiapkan di
  `D:\Patch Note Tracker laravel - backup` untuk disalin ke flashdisk.

---

## Catatan

- `.env` tidak di-commit; `.env.example` disediakan tanpa kredensial
  (`APP_KEY=`, `APP_SHOW_DEMO=false`, `DEMO_EMAIL=`, `DEMO_PASSWORD=`).
- Seluruh aset pihak ketiga (Chart.js, font, logo) dibundel di `public/`
  sehingga aplikasi berjalan penuh tanpa internet.
- Akun demo dibuat oleh seeder dari `DEMO_EMAIL` / `DEMO_PASSWORD` di
  `.env`; kotak akun demo di halaman login hanya tampil bila
  `APP_SHOW_DEMO=true`.
- Database SQLite ada di `database/database.sqlite` (gitignored).
- Mode baca publik: pengunjung tanpa login hanya bisa membaca; menulis data
  (tambah/edit/hapus game & patch note) wajib akun login. Tidak ada role/admin
  terpisah. Pendaftaran masih terbuka, jadi siapa pun yang mendaftar menjadi
  editor — cukup untuk demo, bukan untuk produksi. Halaman publik tidak
  menampilkan email atau data akun siapa pun.

---

## Langkah Berikutnya

1. Opsional: samakan logo asli + data Counter-Strike 2 di versi React.
2. Opsional: set `APP_SHOW_DEMO=false` dan hapus `DEMO_*` setelah UAS.
