# PROGRESS — Patch Note Tracker (versi Laravel)

Versi cadangan berbasis Laravel dari project yang sama dengan versi
React/Vercel/Supabase. Dokumen ini diperbarui setiap tahap.

Terakhir diperbarui: 19 Desember 2026

---

## Ringkasan Status

| Fase | Isi | Status |
| --- | --- | --- |
| **Fase 1** | Scaffold Laravel 13 + Breeze (Blade) tanpa build npm, SQLite, `.env.example`, `config/demo.php` | ✅ Selesai |
| **Fase 2** | Model Game/PatchNote/GameChange, migrasi, seeder data 3 game / 7 patch note / 25 perubahan + akun demo | ✅ Selesai & terverifikasi |
| **Fase 3** | Layout app (sidebar/topbar) & split login, token warna light/dark, font, JS interaksi (tema, drawer, dialog hapus, baris perubahan) | ✅ Selesai |
| **Fase 4** | Auth: login, register, logout, semua halaman wajib login | ✅ Selesai & teruji |
| **Fase 5** | Dashboard: statistik, patch note terbaru, aksi cepat, tabel game, 4 kartu "Fitur akan datang" | ✅ Selesai & teruji |
| **Fase 6** | CRUD Game: list + search + pagination, detail, tambah, edit, hapus (konfirmasi) | ✅ Selesai & teruji |
| **Fase 7** | CRUD Patch Note + perubahan bertingkat, filter game/kategori, search, detail | ✅ Selesai & teruji |
| **Fase 8** | Analytics: 4 grafik Chart.js (CDN), warna dari CSS variables, ikut tema | ✅ Selesai & teruji |
| **Fase 9** | Profile: email, nama tampilan, logout | ✅ Selesai & teruji |
| **Fase 10** | README, pengujian akhir, push ke GitHub | 🔄 Uji selesai; push menunggu kredensial git |

Keterangan: ✅ selesai · 🔄 sedang dikerjakan / sebagian · ⬜ belum mulai.

---

## Sudah Teruji

### Otomatis

- `php artisan test` → **13 tes lulus, 88 assertion**: redirect tamu,
  halaman terproteksi, kotak akun demo on/off, login/logout, dashboard,
  CRUD game + validasi, validasi cover lokal `/images/...` vs URL,
  CRUD patch note dengan diff perubahan, filter & search patch note,
  analytics, update profil.

### Manual (HTTP terhadap `php artisan serve`)

- `GET /` → redirect ke `/login`; semua halaman utama (dashboard, games,
  game detail/edit/create, patch notes, detail/edit/create, analytics,
  profile) → 200 setelah login.
- Login akun demo (dari `.env`) berhasil, logout kembali ke
  `/login`, rute terproteksi kembali redirect.
- Validasi: login salah → pesan "Email atau password salah"; form game
  tanpa nama → "Nama game wajib diisi"; register kosong/format salah →
  pesan per field.
- CRUD game (buat → edit → hapus) dan CRUD patch note (buat dengan 2
  perubahan → edit: 1 diperbarui, 1 dihapus, 1 ditambah → hapus) berjalan.
- Halaman 404 kustom tampil untuk data yang tidak ada.

### Manual (browser)

- Halaman login (split layout), kotak "Akun demo" + tombol "Isi Akun
  Demo" mengisi email & password tanpa login otomatis.
- Dashboard dengan data asli 3/7/25 dan 4 kartu "Fitur akan datang"
  tanpa tombol/tautan.
- Analytics: 4 grafik tampil dengan angka benar (total 25 perubahan;
  9 buff / 6 nerf / 5 fix / 5 fitur baru; 2/3/2 patch note per game;
  7/11/7 perubahan per game; aktivitas Jul–Okt 2026) dan warna grafik
  berubah saat tema diganti (light → dark), tema tersimpan di
  `localStorage`.
- Cover game diganti dari foto acak (picsum) ke logo resmi masing-masing
  game yang disimpan lokal di `public/images/games/` (Mobile Legends PNG,
  VALORANT SVG, Genshin Impact SVG dari Wikimedia Commons). Ketiga halaman
  detail menampilkan logo dengan benar di mode terang & gelap (panel putih
  agar logo hitam tetap terbaca), form edit valid untuk path lokal, tanpa
  error konsol.
- Tanpa error di konsol browser.

---

## Belum Teruji / Keterbatasan

- Layout desktop penuh (>960px) belum di-screenshot karena jendela
  browser sesi ini sempit (570px); struktur CSS grid sidebar 248px sudah
  dipastikan lewat kode dan layout sempit (drawer) teruji visual.
- Klik berbasis koordinat untuk elemen jauh di bawah halaman sempat
  gagal di tool browser; logika baris perubahan diverifikasi lewat
  `element.click()` di DOM (event listener yang sama).
- Push ke `https://github.com/rrifyal/D-Patch-Note-Tracker-laravel` belum
  dilakukan: kredensial git belum tersedia di mesin ini.

---

## Catatan

- `.env` tidak di-commit; `.env.example` disediakan tanpa kredensial.
- Akun demo dibuat oleh seeder dari `DEMO_EMAIL` / `DEMO_PASSWORD` di
  `.env`; kotak akun demo di halaman login hanya tampil bila
  `APP_SHOW_DEMO=true`.
- Database SQLite ada di `database/database.sqlite` (gitignored).

---

## Langkah Berikutnya

1. Push ke GitHub (butuh kredensial).
2. Opsional: set `APP_SHOW_DEMO=false` dan hapus `DEMO_*` setelah UAS.
