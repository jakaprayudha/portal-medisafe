# Portal Medisafe

Landing page resmi **Medisafe**, Sistem Informasi Manajemen Klinik (SIM Klinik) berbasis cloud yang terintegrasi dengan BPJS Kesehatan, SATUSEHAT Kemenkes, dan Dinas Kesehatan wilayah.

Dibangun dengan [Astro](https://astro.build): output statis, tanpa framework UI tambahan, dan CSS murni.

Aplikasi: [app.medisafe.id](https://app.medisafe.id/)

## Menjalankan secara lokal

Butuh **Node.js 18.20+** (disarankan Node 20).

```bash
npm install
npm run dev        # http://localhost:4321
```

| Perintah          | Fungsi                                        |
| ----------------- | --------------------------------------------- |
| `npm run dev`     | Server pengembangan dengan hot reload         |
| `npm run build`   | Build produksi ke folder `dist/`              |
| `npm run preview` | Menjalankan hasil build secara lokal          |

> Jika tampilan di `npm run dev` tidak berubah setelah mengedit komponen, hentikan server, hapus `node_modules/.vite` dan `.astro`, jalankan ulang, lalu lakukan hard refresh di browser (Cmd/Ctrl + Shift + R).

## Struktur proyek

```
public/
  logo.png, icon.png        Logo & favicon Medisafe
  clients/                  Logo klinik pengguna (PNG, maks. 240px)
src/
  pages/index.astro         Halaman utama (urutan section)
  layouts/Layout.astro      <head>, font, meta SEO, animasi reveal
  styles/global.css         Warna brand, tipografi, tombol, util
  components/
    Navbar.astro            Navigasi + menu mobile
    Hero.astro              Judul utama & mockup dashboard
    Features.astro          Strip angka + 9 fitur unggulan
    Clients.astro           Marquee klinik pengguna
    Workflow.astro          Alur layanan pendaftaran → kasir
    Modules.astro           Tab modul per peran
    Integrations.astro      BPJS, SATUSEHAT, Dinkes, dll.
    SatuSehat.astro         19 resource SATUSEHAT
    Pricing.astro           Paket harga + tabel perbandingan
    Faq.astro               Pertanyaan umum
    CtaFooter.astro         Ajakan WhatsApp & footer
    Icon.astro              Ikon SVG inline
  data/
    site.ts                 Kontak (WhatsApp, email), URL aplikasi
    content.ts              Teks fitur, modul, integrasi, harga, FAQ
    clients.ts              Daftar klinik pengguna
```

## Mengubah konten

Hampir semua teks ada di `src/data/`, jadi tidak perlu menyentuh komponen.

- **Nomor WhatsApp / email**: `src/data/site.ts`
- **Harga & isi paket**: `plans` di `src/data/content.ts`
- **Tabel perbandingan fitur**: `comparison` di `src/data/content.ts`. Setiap baris berisi `v: [Mandiri, Pratama, Utama]` dengan nilai `true` (termasuk), `false` (tidak), atau teks seperti `'Unlimited'`. Tambahkan `soon: true` untuk memberi label *Segera hadir*.
- **Resource SATUSEHAT**: `satusehatResources` di `src/data/content.ts`
- **Integrasi**: `integrationGroups` dan `integrations` di `src/data/content.ts`
- **FAQ**: `faqs` di `src/data/content.ts`

### Menambah klinik pengguna

1. Simpan logo klinik ke `public/clients/nama-klinik.png` (persegi, maks. 240px).
2. Tambahkan entri di `src/data/clients.ts`:
   ```ts
   { name: 'Klinik Contoh', logo: '/clients/klinik-contoh.png' },
   ```
   Tanpa `logo`, klinik tampil dengan inisial namanya.

Angka "klinik aktif" di halaman dihitung otomatis dari jumlah entri.

## CMS berita & artikel

Admin mengelola tulisan di **`/admin/`**: menulis, mengunggah gambar, menyimpan draf, menjadwalkan, dan menerbitkan. Tulisan langsung tampil di `/berita/` tanpa build ulang, dan tiga yang terbaru muncul di beranda.

Dibuat dengan PHP 8.1+ dan SQLite (ekstensi `pdo_sqlite`, `gd` dengan WebP, `dom`, `mbstring`).

### Menjalankan secara lokal

`npm run dev` hanya menampilkan halaman Astro. Untuk CMS:

```bash
npm run cms:user -- admin "Nama Admin"   # sekali saja, membuat akun
npm run cms                              # http://localhost:8080/admin/
```

Perintah `cms:user` yang sama dipakai untuk menambah admin atau mengganti kata sandi yang lupa. Di Hostinger, jalankan dari komputer lokal:

```sh
ssh -t -i ~/.ssh/imzack_hostinger -p 65002 u197092344@145.79.14.156 "cd domains/sehatdigital.id/public_html/medisafe && php -d disable_functions= cms/user.php admin 'Nama Admin'"
```

### Letak data

Database, gambar, dan sesi disimpan **di luar folder website**, jadi tidak terhapus oleh `npm run deploy`:

| Lingkungan | Folder |
| --- | --- |
| Lokal | `cms-data/` (tidak masuk git) |
| Hostinger | `domains/sehatdigital.id/medisafe-cms-data/` |
| Lainnya | `cms-data/` di sebelah folder website, atau isi env `MEDISAFE_CMS_DATA` |

Backup cukup dengan menyalin folder tersebut.

### Susunan file

- `public/cms/`: inti CMS (database, login, pembersihan HTML, gambar). Ditutup dari web lewat `.htaccess`.
- `public/admin/`: panel admin. Editor: [Quill](https://quilljs.com) 2.0.3 di `vendor/`.
- `public/berita/`: halaman publik. Kerangkanya dari `src/pages/cms/template.astro`, gayanya di `src/styles/news.css`.
- `cms-router.php`: aturan alamat untuk server lokal. Samakan dengan `public/.htaccess` bila diubah.

Server Nginx tidak membaca `.htaccess`, jadi aturan yang sama harus ditulis di konfigurasi Nginx, dan `client_max_body_size` minimal `12m`.

## Warna brand

| Token          | Nilai     |
| -------------- | --------- |
| `--pink`       | `#ec1380` |
| `--blue`       | `#52b0e6` |
| `--ink` (teks) | `#0f1b2d` |

Font: [Plus Jakarta Sans](https://fonts.google.com/specimen/Plus+Jakarta+Sans).

## Deploy

Hasil `npm run build` adalah file statis di `dist/`, yang bisa di-hosting di mana saja: Netlify, Vercel, Cloudflare Pages, GitHub Pages, atau server Nginx/Apache biasa.

Sesuaikan `site` di `astro.config.mjs` dengan domain produksi.

## Deploy ke medisafe.sehatdigital.id

Website ini dilayani di **https://medisafe.sehatdigital.id** (hosting Hostinger, folder `domains/sehatdigital.id/public_html/medisafe`).

```sh
npm run deploy       # build lalu rsync ke server
```

- Butuh kunci SSH `~/.ssh/imzack_hostinger` yang terdaftar di hPanel → SSH Access.
- `rsync --delete`: isi folder subdomain disamakan persis dengan `dist/`.
- `public/.htaccess` ikut ter-upload (HTTPS, 404, cache aset).
