# Panduan Deploy CHM (CodeIgniter 4 + MySQL) ke cPanel

Dokumentasi lengkap upload project ke GitHub lalu deploy ke cPanel **tanpa Node.js/npm di server** (asset frontend sudah di-build lokal dan ikut di-commit).

- Repository GitHub: `https://github.com/Msb-biz-Id/chmhdk.git` (branch `main`)
- Subdomain contoh: `https://chm.msb.biz.id/`
- Database: **MySQL / MariaDB** (cPanel MySQL® Databases)
- PHP minimum: **8.1** (disarankan 8.2+)
- Ekstensi PHP wajib: `mysqli`, `pdo_mysql`, `mbstring`, `intl`, `fileinfo`, `dom`, `xml`, `zip`, `gd`/`imagick` (opsional untuk optimasi gambar)

> Catatan: project mendukung SQLite untuk pengembangan lokal, tetapi **produksi memakai MySQL**. Semua `.env` dan langkah di dokumen ini mengacu ke MySQL.

---

## 1. Persiapan di komputer lokal (sebelum push)

1. Pastikan build asset terbaru sudah dibuat:

   ```bash
   npm install
   npm run build
   ```

   Hasil build ada di `public/assets/` (`css/app.css`, `js/app.js`, `fonts/*`) dan **ikut di-commit**.

2. File yang **tidak boleh** ikut ke GitHub (sudah ditangani `.gitignore`):
   - `.env`, `.env-backup`, `.env-mysql-backup`
   - `vendor/`
   - `node_modules/`
   - `writable/database.sqlite` dan file runtime lain
   - `public/uploads/*` (kecuali `.htaccess`)
   - `error_log`, `*.log`, `public/error_log`, `public/system_errors.log`

   Yang **tetap ikut** (khusus uji coba/demo):
   - `public/assets/`
   - `app/Database/Seeds/AdminUserSeeder.php`
   - `app/Database/Seeds/LembagaUserSeeder.php`
   - `app/Database/Seeds/MahasiswaUserSeeder.php`
   - `app/Database/Seeds/RektoratUserSeeder.php`

3. Push ke GitHub (dari akun Anda sendiri, atau minta agen melakukan commit+push bila kredensial GitHub tersedia):

   ```bash
   git init
   git branch -M main
   git remote add origin https://github.com/Msb-biz-Id/chmhdk.git
   git add .
   git status
   git commit -m "CHM deployable (MySQL, assets included)"
   git push -u origin main
   ```

   Jika repo sudah punya commit lain: `git pull --rebase origin main` lalu push ulang.

   Setelah push, pastikan di GitHub:
   - `.env` tidak ada
   - `public/assets/` ada
   - 4 file seeder ada
   - `vendor/` dan `node_modules/` tidak ada

---

## 2. Siapkan MySQL di cPanel

1. cPanel → **MySQL® Databases**.
2. **Create Database**: misal `chmdb` → nama lengkap `cpuser_chmdb`.
3. **Add New User**: username `chmuser`, password kuat (simpan).
4. **Add User To Database**: pilih user + database tadi → centang **ALL PRIVILEGES** → Add.
5. Catat:
   - DB Host: biasanya `localhost` (cek di halaman MySQL Databases / saran hosting, kadang `127.0.0.1` atau host lain)
   - DB Name: `cpuser_chmdb`
   - DB User: `cpuser_chmuser`
   - DB Password

MariaDB/MySQL versi 5.7+ / 8.x atau MariaDB 10.3+ aman untuk migrasi project.

---

## 3. Deploy kode ke cPanel

Pilih salah satu:

### Opsi A — Git™ Version Control cPanel (disarankan)

1. cPanel → **Git™ Version Control** → **Create**.
2. Isi:
   - Clone URL: `https://github.com/Msb-biz-Id/chmhdk.git`
   - Repository Path: `repositories/chmhdk`
   - Branch: `main`
3. Klik **Create**.

### Opsi B — Upload ZIP / File Manager

1. Di lokal: `git archive --format=zip -o chm.zip main`.
2. cPanel → **File Manager** → upload ke `repositories/chmhdk` → **Extract**.

---

## 4. Arahkan Document Root subdomain ke `public/`

1. cPanel → **Domains / Subdomains** → `chm.msb.biz.id` → **Manage**.
2. Ubah **Document Root** menjadi:
   `/home/USER_CPANEL/repositories/chmhdk/public`
   (ganti `USER_CPANEL` dengan username hosting).
3. Bila hosting tidak mengizinkan ubah document root, biarkan root subdomain ke folder project dan andalkan `.htaccess` root (sudah ada) yang memetakan ke `public/`.

> **Jangan** arahkan document root ke root project (`.env`, `app/`, `writable/` jangan sampai bisa diakses langsung).

---

## 5. Install dependensi PHP (Composer)

Bila tersedia SSH / Terminal cPanel:

```bash
cd ~/repositories/chmhdk

cd ~/chm.msb.biz.id
composer install --no-dev --optimize-autoloader
```

Bila server tidak punya Composer:
- Jalankan local: `composer install --no-dev --optimize-autoloader --ignore-platform-reqs` (atau sesuaikan platform PHP kira-kira ke versi server).
- Upload folder `vendor/` via File Manager/ZIP ke `repositories/chmhdk/vendor/`.

---

## 6. Buat `.env` di server (manual, jangan dari GitHub)

Copy template `env` menjadi `.env` di root project (`~/repositories/chmhdk/.env`), lalu isi:

```dotenv
#--------------------------------------------------------------------
# ENVIRONMENT
#--------------------------------------------------------------------
CI_ENVIRONMENT = production

#--------------------------------------------------------------------
# APP
#--------------------------------------------------------------------
app.baseURL = 'https://chm.msb.biz.id/'
app.forceGlobalSecureRequests = true
app.CSPEnabled = true
app.appTimezone = 'Asia/Jakarta'

#--------------------------------------------------------------------
# DATABASE (MYSQL)
#--------------------------------------------------------------------
database.default.hostname = localhost
database.default.database = cpuser_chmdb
database.default.username = cpuser_chmuser
database.default.password = PASSWORD_DB_KUAT
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306
database.default.charset = utf8mb4
database.default.DBCollat = utf8mb4_general_ci
database.default.foreignKeys = true
database.default.busyTimeout = 5000
database.default.timezone = Asia/Jakarta

#--------------------------------------------------------------------
# CLOUDFLARE TURNSTILE (isi key asli dari dashboard Cloudflare)
#--------------------------------------------------------------------
# Aktif/nonaktifkan Turnstile (true/false)
turnstile.enabled = true
turnstile.siteKey = 'SITE_KEY_ASLI'
turnstile.secretKey = 'SECRET_KEY_ASLI'

#--------------------------------------------------------------------
# SESSION
#--------------------------------------------------------------------
session.driver = 'CodeIgniter\Session\Handlers\FileHandler'
# Biarkan kosong/tidak diisi: CodeIgniter otomatis memakai WRITEPATH . 'session'
# (mengikuti lokasi folder project, tanpa perlu menulis nama user cPanel).
# session.savePath =
session.cookieName = 'chm_session'
session.matchIP = false
session.timeToUpdate = 300
session.regenerateDestroy = true

#--------------------------------------------------------------------
# COOKIE (Production HTTPS)
#--------------------------------------------------------------------
cookie.domain = ''
cookie.path = '/'
cookie.secure = true
cookie.httponly = true
cookie.samesite = 'Lax'

#--------------------------------------------------------------------
# LOGGER & UPLOADS
#--------------------------------------------------------------------
logger.threshold = 4
uploads.maxFiles = 5
uploads.maxSizeMB = 2
```

Penting:
- `session.savePath` **tidak perlu diisi** di `.env`; hapus atau komentari barisnya. CodeIgniter memakai default `WRITEPATH . 'session'` dari `app/Config/Session.php` yang otomatis menunjuk ke `writable/session` di folder project — tidak perlu menulis `/home/NAMA_USER/...` maupun path lokal `D:/...`.
- Jika memang harus mengisi path absolut (misal folder session dipindah ke luar project), cari path-nya langsung di server tanpa menebak nama user:

  ```bash
  cd ~/repositories/chmhdk
  readlink -f writable/session      # contoh hasil: /home/abcd123/repositories/chmhdk/writable/session
  # atau
  php -r 'echo realpath("writable/session"), PHP_EOL;'
  ```

  Lalu salin hasilnya ke `session.savePath`. Jangan pernah menyalin path lokal Windows (`D:/AI/CHM/...`) ke server.
- `app.baseURL` sesuai domain produksi, diakhiri `/`.
- `CI_ENVIRONMENT = production` agar stack trace tidak tampil ke publik.
- `database.default.DBDriver = MySQLi` dan nama DB/user memakai prefix cPanel (`cpuser_...`).
- Jangan commit `.env` ke GitHub.

---

## 7. Buat folder runtime & permission

```bash
cd ~/repositories/chmhdk
mkdir -p writable/session writable/cache writable/logs
chmod -R 775 writable
chmod 644 writable/.htaccess
chmod 644 public/.htaccess
chmod 644 public/uploads/.htaccess
chmod -R 755 public/assets
```

Pastikan `public/uploads/` dan `public/img/` writable (775) oleh user PHP untuk upload bukti & logo/favicon.

---

## 8. Jalankan migrasi database

Via SSH / Terminal cPanel (disarankan):

```bash
cd ~/repositories/chmhdk
php spark migrate --all
```

Atau bila tidak ada Terminal:
- Buka `https://chm.msb.biz.id/`? Tidak — migrasi tidak diekspos ke web.
- Minta hosting/admin menjalankan `php spark migrate --all`, atau
- Jalankan migrasi MySQL dari lokal yang terhubung ke DB hosting (ubah `.env` lokal ke kredensial MySQL hosting, lalu `php spark migrate --all`), atau
- Import dump SQL hasil `mysqldump` struktur+tabel.

Cek status migrasi:

```bash
php spark migrate:status
```

Semua migrasi harus berstatus `Migrated` (total 13 batch termasuk `AddUpdatedAtToPengaduanMahasiswa` dan `AddTargetLembagaToUmumPengaduan`).

---

## 9. Jalankan seeder akun awal

```bash
cd ~/repositories/chmhdk
php spark db:seed AdminUserSeeder
php spark db:seed LembagaUserSeeder
php spark db:seed MahasiswaUserSeeder
php spark db:seed RektoratUserSeeder
```

Seeder bersifat idempotent (tidak menduplikasi akun yang sudah ada).

Akun hasil seed (uji coba — segera ganti password setelah login):

| Peran | Username / NIM | Password | Email |
|---|---|---|---|
| Superadmin | `superadmin` | `Superadmin2024!` | `superadmin@itbtuban.ac.id` |
| Rektorat | `rektorat` | `Rektorat2024!` | `rektorat@itbtuban.ac.id` |
| Lembaga | `baak` | `Lembaga2024!` | `baak@itbtuban.ac.id` |
| Lembaga | `kemahasiswaan` | `Lembaga2024!` | `kemahasiswaan@itbtuban.ac.id` |
| Lembaga | `keuangan` | `Lembaga2024!` | `keuangan@itbtuban.ac.id` |
| Lembaga | `perpustakaan` | `Lembaga2024!` | `perpustakaan@itbtuban.ac.id` |
| Lembaga | `it` | `Lembaga2024!` | `it@itbtuban.ac.id` |
| Mahasiswa | `20240001` | `Mahasiswa2024!` | `mahasiswa@itbtuban.ac.id` |

Catatan:
- Login semua role lewat `/auth/login` (satu pintu). Tombol **Bantuan Login** di pojok kanan bawah berisi kredensial demo + auto-login.
- Untuk produksi nyata: hapus akun demo, gunakan password kuat, dan nonaktifkan/ubah seeder sebelum repo dipublikasikan.
- Pengaturan **Penerima Pengaduan Umum** ada di admin: `Pengaturan → Penerima Pengaduan Umum` (`/admin/settings?tab=umum`). Bila tidak ada lembaga yang dicentang, pengaduan umum hanya dilihat superadmin & rektorat.

---

## 10. Checklist keamanan

- Document root subdomain = `public/` (bukan root project).
- `.env`, `vendor/`, `app/`, `writable/` tidak bisa diakses langsung dari web.
- `public/uploads/.htaccess` ada (melarang eksekusi PHP di upload, membatasi tipe file, `nosniff`).
- `writable/.htaccess` ada (`Deny from all`).
- `public/.htaccess` ada (rewrite CI4 + blokir webshell/QUERY_STRING berbahaya).
- HTTPS aktif (AutoSSL / Cloudflare), `cookie.secure = true`, `app.forceGlobalSecureRequests = true`.
- `turnstile.enabled = true` untuk mengaktifkan Turnstile (widget tampil & verifikasi berjalan), `false` untuk menonaktifkan. Untuk produksi gunakan `turnstile.enabled = true` dengan `turnstile.siteKey` & `turnstile.secretKey` asli (bukan `1x000...` test key).
- Ganti semua password akun seed; hapus akun yang tidak dipakai.
- Pastikan `public/error_log` dan `public/system_errors.log` tidak ada/terlindungi; log CI4 ada di `writable/logs/`.
- Aktifkan backup berkala (cPanel Backup / database).

Opsional di **MultiPHP INI Editor**:

```ini
upload_max_filesize = 10M
post_max_size = 12M
max_file_uploads = 20
memory_limit = 256M
max_execution_time = 60
```

Batas aplikasi tetap mengikuti `.env` (`uploads.maxFiles`, `uploads.maxSizeMB`).

---

## 11. Tanpa Node.js di server

Server **tidak membutuhkan Node.js/npm/Vite**:

- `public/assets/css/app.css` (Tailwind + komponen shadcn + CSS variable)
- `public/assets/js/app.js` (SweetAlert2, ApexCharts, helper dialog, dsb.)
- `public/assets/fonts/*` (Inter & Font Awesome, direferensikan absolut `/assets/fonts/...`)

Hanya saat mengubah tampilan/JS:
1. Edit di `resources/css`, `resources/js`, dan/atau `app/Views`.
2. Lokal: `npm run build`.
3. Commit `public/assets/` lalu push.
4. Di cPanel: **Git Version Control → Pull** (atau upload ulang `public/assets/`).

Jangan hapus folder `public/assets/` dari repo.

---

## 12. Update aplikasi di kemudian hari

### Langkah singkat (Git Version Control)

1. Push perubahan dari lokal (build asset dulu bila ada perubahan frontend: `npm run build`).
2. cPanel → **Git Version Control → Pull** (Opsi A) atau timpa file manual via File Manager (jangan timpa `.env` dan `writable/`).
3. Bila ada migrasi baru: `php spark migrate --all`.
4. Bila `composer.lock` berubah: `composer install --no-dev --optimize-autoloader`.
5. Bersihkan cache bila perlu: hapus isi `writable/cache/*`.

### Update lewat Terminal / SSH cPanel (lengkap)

Login ke Terminal/SSH cPanel (cPanel → **Terminal**), lalu jalankan langkah berikut.

1. Masuk ke folder aplikasi (sesuaikan path — cek di File Manager):

   ```bash
   cd ~/repositories/chmhdk
   # atau jika deploy langsung ke subdomain, misal:
   # cd ~/chm.msb.biz.id
   ```

2. Cek status repo sebelum update, pastikan tidak ada perubahan lokal yang tertimpa:

   ```bash
   git status
   git log --oneline -3
   ```

   Bila ada modifikasi lokal yang tidak diinginkan (misal `.env` tidak ikut ter-track, jadi aman):

   ```bash
   git stash -u        # simpan sementara (opsional)
   ```

3. Ambil update terbaru dari GitHub:

   ```bash
   git fetch origin
   git checkout main          # pastikan di branch main
   git pull origin main       # gunakan --rebase bila ada commit lokal
   ```

   Jika ada konflik:

   ```bash
   git rebase --abort         # batalkan bila perlu
   # atau selesaikan konflik lalu: git add . && git rebase --continue
   ```

4. Update dependency PHP bila `composer.json`/`composer.lock` berubah:

   ```bash
   composer install --no-dev --optimize-autoloader
   ```

   Bila server tidak punya Composer: upload folder `vendor/` baru dari lokal lewat File Manager (timpa yang lama).

5. Jalankan migrasi database baru (aman dijalankan berulang; hanya batch baru yang dieksekusi):

   ```bash
   php spark migrate --all
   php spark migrate:status
   ```

   Cek semua baris berstatus `Migrated`.

6. Pastikan permission folder runtime & upload tetap benar:

   ```bash
   chmod -R 775 writable
   chmod 644 writable/.htaccess public/.htaccess public/uploads/.htaccess
   chmod -R 755 public/assets
   mkdir -p writable/session writable/cache writable/logs public/uploads
   ```

7. Bersihkan cache/kompilasi lama bila ada perubahan konfigurasi atau tampilan:

   ```bash
   rm -rf writable/cache/*
   rm -f writable/session/chm_session*   # opsional: paksa semua user login ulang
   ```

8. Smoke test singkat setelah update (lewat terminal):

   ```bash
   curl -I https://chm.msb.biz.id/
   curl -I https://chm.msb.biz.id/auth/login
   curl -I https://chm.msb.biz.id/assets/css/app.css
   ```

   Hasil yang diharapkan: `HTTP/1.1 200 OK` (atau `302` untuk redirect halaman yang butuh login).

9. Cek log bila ada error:

   ```bash
   tail -n 50 writable/logs/log-$(date +%F).log
   ```

### Update hanya asset frontend (tanpa ubah PHP)

```bash
cd ~/repositories/chmhdk
git pull origin main          # pastikan commit lokal sudah memuat public/assets hasil npm run build
chmod -R 755 public/assets
rm -rf writable/cache/*
curl -I https://chm.msb.biz.id/assets/css/app.css
```

### Rollback cepat ke commit sebelumnya

```bash
cd ~/repositories/chmhdk
git log --oneline -5          # catat hash commit terakhir yang stabil
git checkout <hash-commit-stabil>
# atau kembali ke branch main terakhir:
git checkout main
```

Jika rollback melibatkan migrasi database, restore backup MySQL (lihat bagian 13) sebelum/sesudah rollback.

### Satu perintah gabungan (opsional, untuk update rutin)

```bash
cd ~/repositories/chmhdk && \
git fetch origin && git pull origin main && \
composer install --no-dev --optimize-autoloader && \
php spark migrate --all && \
chmod -R 775 writable && chmod 644 writable/.htaccess public/.htaccess public/uploads/.htaccess && \
rm -rf writable/cache/* && \
echo "Update selesai: $(git log --oneline -1)"
```

---

## 13. Backup & restore MySQL

Backup (via cPanel → Backup / phpMyAdmin Export) atau SSH:

```bash
mysqldump -u cpuser_chmuser -p cpuser_chmdb > ~/backup_chm_$(date +%F).sql
```

Restore:

```bash
mysql -u cpuser_chmuser -p cpuser_chmdb < ~/backup_chm_YYYY-MM-DD.sql
```

---

## 14. Troubleshooting

| Gejala | Penyebab umum | Solusi |
|---|---|---|
| 500 / blank | `vendor/` belum ada, `.env` belum dibuat, atau ekstensi PHP kurang | Upload/`composer install`, buat `.env`, cek `writable/logs/` |
| `Unable to connect to the database` | kredensial MySQL salah / user belum di-add ke DB | Cek `database.default.*` di `.env`, pastikan user punya ALL PRIVILEGES |
| `Table 'cpuser_chmdb.pengaduan_mahasiswa' doesn't exist` | migrasi belum jalan | `php spark migrate --all` |
| 404 semua route | `mod_rewrite`/document root salah | Arahkan doc root ke `public/`, pastikan `public/.htaccess` ada |
| Ikon/stylesheet hilang | `public/assets/` tidak terupload | Pastikan `public/assets/` ikut commit/deploy |
| Login gagal terus | cookie secure/domain atau Turnstile | Sesuaikan `app.baseURL`, `cookie.secure`, isi key Turnstile asli |
| Session error / tidak bisa login | `session.savePath` diisi path salah (mis. path lokal Windows) | Kosongkan `session.savePath` di `.env` (otomatis `writable/session`) dan `chmod 775 writable/session` |
| Upload gagal | folder `public/uploads` tidak writable / `upload_max_filesize` kecil | chmod 775, naikkan `upload_max_filesize` & `post_max_size` |
| Error `Array to string conversion` | kode lama | Pastikan update terbaru (sudah diperbaiki) |
| `FrameworkException: Your zlib.output_compression ini directive is turned on` (500 di hosting) | Hosting LiteSpeed/cPanel menyalakan `zlib.output_compression` | Sudah diakali di `app/Config/Events.php` (coba `ini_set` lalu lanjut). Bila tetap, matikan di MultiPHP INI Editor: `zlib.output_compression = Off` |

### Catatan `zlib.output_compression`

Bila muncul halaman "Sedang Dalam Perbaikan" di production dan log menunjukkan `Your zlib.output_compression ini directive is turned on`, itu berasal dari directive PHP server (bukan kode aplikasi). `app/Config/Events.php` sekarang mencoba mematikannya via `ini_set`, dan bila host memaksa tetap aktif aplikasi lanjut berjalan. Matikan juga lewat **MultiPHP INI Editor**:

```ini
zlib.output_compression = Off
```

---

## 15. Struktur folder penting

```
chmhdk/
├── app/                    # kode aplikasi (Controller, Model, Views, Libraries)
│   └── Database/Seeds/     # 4 seeder akun (ikut GitHub, uji coba)
├── public/                 # DOCUMENT ROOT (index.php, assets, uploads, img)
│   ├── assets/             # hasil build Vite (ikut GitHub)
│   ├── uploads/            # bukti pengaduan (runtime, .htaccess wajib)
│   └── .htaccess
├── resources/              # sumber CSS/JS untuk Vite
├── writable/               # session, cache, logs (runtime; database SQLite lokal)
├── vendor/                 # composer (dibuat di server)
├── .env                    # konfigurasi server (dibuat manual, tidak di-commit)
├── composer.json / lock
├── package.json / vite.config.js
└── DOC.md                  # panduan ini
```
