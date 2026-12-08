# MODUL PRAKTIKUM SISTEM PAKAR

## Diagnosa Hama & Penyakit Daun Cabai Rawit

### Metode Backward Chaining

**Teknologi:** Laravel 12 · Spatie · Tailwind CSS · FlyonUI · Alpine.js
· MySQL

**Pertemuan 9:** Konsep Sistem Pakar, Basis Pengetahuan & Persiapan
Proyek

**Dosen Pengampu:**\
Medi Hermanto Tinambunan, M.Kom\
NIP: 19930827 202203 1 003\
NIDN: 0027089306

**Tahun Ajaran 2026**

------------------------------------------------------------------------

# PENGANTAR

Modul ini membahas *expert system* (sistem pakar) dengan metode
**backward chaining**, dengan studi kasus diagnosa hama dan penyakit
daun cabai rawit. Sistem dibangun dari nol memakai Laravel dan database
MySQL, dengan dua tampilan: halaman Administrator untuk mengelola basis
pengetahuan dan halaman Petani berbentuk kiosk (layar sentuh).

## Kata Pengantar

Modul ini disusun sebagai bahan pembelajaran mahasiswa dalam
mengembangkan sistem menggunakan Laravel dan database MySQL. Data gejala
dan penyakit di dalamnya adalah sampel yang diambil dari referensi di
internet (publikasi Kementerian Pertanian dan jurnal ilmiah), sehingga
cukup untuk berlatih.

Setiap tahapan disertai langkah pengujian agar mudah dipahami: setelah
menulis kode, mahasiswa langsung menjalankan dan memeriksa hasilnya
sebelum lanjut ke tahap berikutnya.

Modul ini juga dapat digunakan sebagai referensi membangun skripsi
berdasarkan data real yang ada di lapangan. Untuk skripsi, data sampel
diganti dengan data hasil wawancara pakar (penyuluh pertanian/PPL,
petugas POPT, dosen agronomi) dan observasi langsung di kebun petani.
Panduannya ada di Pertemuan 14.

## Teknologi yang Digunakan

  -----------------------------------------------------------------------
  Teknologi                           Fungsi di proyek ini
  ----------------------------------- -----------------------------------
  Laravel 12                          Framework PHP: routing, controller,
                                      model (Eloquent), migration,
                                      seeder, view (Blade).

  MySQL                               Menyimpan basis pengetahuan
                                      (penyakit, gejala, aturan) dan
                                      riwayat konsultasi petani.

  Spatie Laravel Permission           Memberi role admin, sehingga hanya
                                      administrator yang bisa membuka
                                      halaman pengelolaan.

  Tailwind CSS 4                      Class utility untuk tampilan
                                      (`p-4`, `text-xl`, `grid`), sudah
                                      terpasang di Laravel 12.

  FlyonUI (gratis, MIT)               Komponen siap pakai di atas
                                      Tailwind: `btn`, `card`, `input`,
                                      `table`, `badge`, `alert`, `modal`.

  Alpine.js                           Interaksi ringan di halaman: tombol
                                      "Mengapa?", jam kiosk, timer
                                      otomatis, pratinjau aturan, cari
                                      gejala.
  -----------------------------------------------------------------------

## Arsitektur Sistem

**Gambar 1. Arsitektur sistem pakar: Administrator dan Petani memakai
aplikasi Laravel yang sama.**

Diagram memperlihatkan Administrator (Pakar/Dosen/PPL) masuk melalui
login ke halaman Admin. Halaman Admin terhubung dengan controller Admin
untuk mengelola Penyakit, Gejala, Aturan, dan Konsultasi. Petani
menggunakan layar sentuh menuju Kiosk Petani dan KioskController.
KioskController terhubung ke Mesin Inferensi Backward Chaining PHP.
Komponen aplikasi menggunakan database MySQL `db_sistem_pakar`.

## Peta Pertemuan

  --------------------------------------------------------------------------
  Pertemuan               Materi                  Hasil yang diuji
  ----------------------- ----------------------- --------------------------
  9                       Konsep sistem pakar &   Halaman uji tampil dengan
                          backward chaining,      komponen FlyonUI dan
                          basis pengetahuan,      counter Alpine; tabel
                          instalasi Laravel +     bawaan masuk ke MySQL.
                          MySQL + Tailwind +      
                          FlyonUI + Alpine        

  10                      Spatie, migration &     Tinker menampilkan 13
                          model basis             aturan; admin bisa login,
                          pengetahuan, seeder     akun tanpa role ditolak.
                          data, login             
                          administrator           

  11                      CRUD Hama & Penyakit,   Data bisa
                          Gejala, dan Aturan      ditambah/diubah/dihapus;
                          (relasi many-to-many)   aturan ganda ditolak.

  12                      Mesin inferensi         14 skenario uji **LULUS**.
                          backward chaining       
                          (Service) + pengujian   
                          lewat Artisan           

  13                      Tampilan Petani model   Diagnosa berjalan dari
                          kiosk: tanya-jawab      layar sentuh; hasil
                          YA/TIDAK, hasil,        tersimpan.
                          penjelasan, timer       
                          otomatis                

  14                      Riwayat konsultasi,     Riwayat terfilter,
                          laporan & cetak,        dashboard berisi grafik,
                          dashboard statistik,    tabel uji black-box.
                          pengujian sistem,       
                          panduan skripsi         
  --------------------------------------------------------------------------

**Gambar 2. Gambaran hasil akhir: layar pertanyaan kiosk untuk petani
(Pertemuan 13).**

Gambar menampilkan contoh layar kiosk dengan pertanyaan: "Apakah ada
bercak bulat berwarna coklat pada daun?", pilihan tombol **YA** dan
**TIDAK**, serta bagian "Mengapa pertanyaan ini diajukan?".

------------------------------------------------------------------------

# PERTEMUAN 9 --- Konsep Sistem Pakar, Basis Pengetahuan, dan Persiapan Proyek

## Tujuan & Hasil Akhir

**Tujuan:** memahami komponen sistem pakar dan cara kerja backward
chaining, menyusun basis pengetahuan penyakit daun cabai rawit, lalu
menyiapkan proyek Laravel yang terhubung ke MySQL dengan Tailwind CSS,
FlyonUI, dan Alpine.js.

**Hasil akhir:** mahasiswa bisa menelusuri backward chaining secara
manual di kertas, dan halaman uji `http://127.0.0.1:8000` tampil dengan
kartu FlyonUI serta tombol counter Alpine.js yang berfungsi.

## A. Apa Itu Sistem Pakar?

Sistem pakar adalah program yang meniru cara seorang pakar mengambil
keputusan. Dalam kasus kita, pakarnya adalah penyuluh pertanian atau
ahli penyakit tanaman yang biasa mendiagnosa tanaman cabai dengan cara
bertanya tentang gejala yang terlihat pada daun.

### Komponen Sistem Pakar

  ---------------------------------------------------------------------------
  Komponen                Isi di proyek ini           Dibuat pada
  ----------------------- --------------------------- -----------------------
  Basis pengetahuan       Data hama & penyakit,       P10--P11
                          gejala, dan aturan IF--THEN 
                          (disimpan di MySQL).        

  Mesin inferensi         Program yang menalar        P12
                          memakai backward chaining   
                          (`BackwardChaining.php`).   

  Memori kerja (fakta)    Jawaban YA/TIDAK petani     P13
                          selama konsultasi (disimpan 
                          di session).                

  Fasilitas penjelasan    Tombol "Mengapa?" (kenapa   P13
                          pertanyaan diajukan) dan    
                          "Bagaimana?" (jejak         
                          penalaran).                 

  Antarmuka pengguna      Halaman Administrator dan   P10--P14
                          Kiosk Petani.               

  Fasilitas akuisisi      Form CRUD agar pakar bisa   P11
  pengetahuan             menambah/mengubah           
                          pengetahuan tanpa mengubah  
                          kode program.               
  ---------------------------------------------------------------------------

## B. Forward Chaining vs Backward Chaining

  -----------------------------------------------------------------------
  Aspek                   Forward chaining        Backward chaining
  ----------------------- ----------------------- -----------------------
  Arah penalaran          Dari fakta menuju       Dari dugaan (hipotesis)
                          kesimpulan              menuju fakta

  Disebut juga            Data-driven             Goal-driven

  Cara bertanya           Pengguna memilih semua  Sistem bertanya satu
                          gejala sekaligus        per satu hanya gejala
                          (checkbox)              yang dibutuhkan untuk
                                                  membuktikan dugaan

  Cocok untuk             Pengguna yang sudah     Diagnosa seperti
                          paham semua gejala      dokter/penyuluh:
                                                  "Apakah daunnya ada
                                                  bercak?"
  -----------------------------------------------------------------------

### Kenapa?

Kita memakai backward chaining karena cocok untuk petani di kiosk:
petani cukup menjawab YA atau TIDAK pada pertanyaan yang muncul satu per
satu, tidak perlu membaca daftar 24 gejala sekaligus. Sistem juga lebih
efisien karena gejala yang tidak relevan tidak ditanyakan.

### Algoritma Backward Chaining yang Dipakai

1.  Ambil aturan pertama (R01) sebagai hipotesis, misalnya "tanaman
    terkena Bercak Daun Cercospora".
2.  Periksa gejala-gejala (premis) di bagian IF aturan tersebut:
3.  Jika ada gejala yang sudah dijawab TIDAK → hipotesis gagal, lanjut
    ke aturan berikutnya.
4.  Jika ada gejala yang belum ditanyakan → tanyakan ke petani, simpan
    jawabannya, lalu ulangi pemeriksaan aturan yang sama.
5.  Jika semua gejala dijawab YA → hipotesis terbukti, tampilkan
    penyakit dan saran pengendalian.
6.  Jika semua aturan gagal → penyakit tidak ditemukan, petani
    disarankan menghubungi penyuluh (PPL/POPT).

**Gambar 3. Diagram alir backward chaining yang akan diprogram pada
Pertemuan 12.**

Alur diagram: mulai konsultasi dengan fakta kosong; ambil aturan
berikutnya (R01, R02, ...) sebagai hipotesis; periksa apakah ada premis
yang sudah dijawab TIDAK. Jika ada, hipotesis gagal dan lanjut ke aturan
berikutnya. Jika tidak, periksa apakah masih ada premis yang belum
ditanyakan. Jika ada, tanyakan gejala kepada petani (YA/TIDAK), simpan
jawaban sebagai fakta, lalu ulangi pemeriksaan. Jika semua premis YA,
hipotesis terbukti dan penyakit beserta saran ditampilkan. Jika tidak
ada aturan lain, tampilkan bahwa penyakit tidak ditemukan dan sarankan
menghubungi PPL/POPT. Proses kemudian selesai.

## C. Basis Pengetahuan Penyakit Daun Cabai Rawit

Data berikut disusun dari referensi: Meilin (2014) *Hama dan Penyakit
pada Tanaman Cabai serta Pengendaliannya*, BPTP Jambi -- Kementan;
Sutrawati dkk. (2012) *Jurnal Fitopatologi Indonesia*; Sukmawaty dkk.
(2026) *Teknosains*; dan NMSU Guide H-248. Data ini adalah sampel
pembelajaran dan perlu divalidasi pakar sebelum dipakai di lapangan.

### Tabel 1 --- Hama dan Penyakit

  ----------------------------------------------------------------------------
  Kode              Nama              Jenis             Penyebab
  ----------------- ----------------- ----------------- ----------------------
  P01               Bercak Daun       Penyakit          Jamur *Cercospora
                    Cercospora                          capsici*

  P02               Virus Kuning      Penyakit          Begomovirus,
                    (Gemini Virus)                      ditularkan kutu kebul

  P03               Mosaik Virus (CMV Penyakit          Virus, ditularkan kutu
                    / ChiVMV)                           daun

  P04               Embun Tepung      Penyakit          Jamur *Leveillula
                                                        taurica*

  P05               Layu Fusarium     Penyakit          Jamur *Fusarium
                                                        oxysporum*

  P06               Layu Bakteri      Penyakit          Bakteri *Ralstonia
                                                        solanacearum*

  P07               Hama Thrips       Hama              *Thrips parvispinus*

  P08               Hama Tungau       Hama              *Polyphagotarsonemus
                                                        latus*, *Tetranychus*
                                                        sp.

  P09               Hama Kutu Daun    Hama              Aphididae (*Myzus
                                                        persicae*, *Aphis
                                                        gossypii*)

  P10               Hama Kutu Kebul   Hama              *Bemisia tabaci*
  ----------------------------------------------------------------------------

### Tabel 2 --- Gejala

  -----------------------------------------------------------------------
  Kode              Gejala            Kode              Gejala
  ----------------- ----------------- ----------------- -----------------
  G01               Bercak bulat      G13               Daun layu dari
                    coklat pada daun                    bawah menjalar ke
                                                        atas

  G02               Tengah bercak     G14               Daun menguning
                    pucat, tepi                         sebelum layu
                    coklat tua (mata                    
                    kodok)                              

  G03               Bercak tua        G15               Jaringan dalam
                    mengering dan                       batang/akar
                    berlubang                           coklat

  G04               Daun menguning    G16               Layu mendadak,
                    lalu rontok                         daun tetap hijau

  G05               Tulang daun pucuk G17               Potongan batang
                    menguning                           keluar cairan
                                                        keruh seperti
                                                        susu

  G06               Daun cekung       G18               Bercak keperakan
                    menggulung ke                       di bawah daun
                    atas, tulang                        
                    menebal                             

  G07               Daun mengecil dan G19               Daun coklat
                    kuning terang                       tembaga dan
                                                        mengeriting

  G08               Tanaman kerdil,   G20               Daun menebal,
                    pertumbuhan                         kaku, melengkung
                    terhambat                           ke bawah

  G09               Daun belang hijau G21               Daun muda/pucuk
                    muda--hijau tua                     mengkerut dan
                    (mosaik)                            keriting

  G10               Helai daun        G22               Kutu kecil
                    menyempit,                          bergerombol di
                    melepuh,                            bawah daun muda
                    berbentuk mangkuk                   

  G11               Lapisan tepung    G23               Daun tertutup
                    putih di bawah                      lapisan hitam
                    daun                                seperti jelaga

  G12               Bercak kuning     G24               Serangga kecil
                    kecoklatan di                       putih beterbangan
                    atas daun                           saat digoyang
  -----------------------------------------------------------------------

### Tabel 3 --- Aturan (Rule)

  -----------------------------------------------------------------------
  Kode              Aturan            Kode              Aturan
  ----------------- ----------------- ----------------- -----------------
  R01               IF G01 AND G02    R08               IF G13 AND G14
                    AND G04 THEN P01                    AND G15 THEN P05

  R02               IF G01 AND G03    R09               IF G16 AND G17
                    AND G04 THEN P01                    THEN P06

  R03               IF G05 AND G06    R10               IF G18 AND G19
                    AND G07 THEN P02                    THEN P07

  R04               IF G07 AND G08    R11               IF G19 AND G20
                    AND G24 THEN P02                    THEN P08

  R05               IF G09 AND G10    R12               IF G21 AND G22
                    THEN P03                            THEN P09

  R06               IF G08 AND G09    R13               IF G23 AND G24
                    THEN P03                            THEN P10

  R07               IF G11 AND G12                      
                    THEN P04                            
  -----------------------------------------------------------------------

### Kenapa?

Satu penyakit boleh punya lebih dari satu aturan. P01 punya R01 dan R02,
artinya: P01 terbukti jika (G01 dan G02 dan G04) atau (G01 dan G03 dan
G04). Ini cara menulis kondisi OR dalam sistem pakar.

Satu gejala boleh dipakai di beberapa aturan (contoh G24 ada di R04 dan
R13). Karena itu nanti hubungan aturan--gejala disimpan di tabel
penghubung (pivot) `aturan_gejala`.

**Gambar 4. Pohon inferensi untuk P01 dan P02: gejala (kiri) → aturan →
penyakit (kanan).**

Diagram memperlihatkan: - **P01 Bercak Daun Cercospora:** G01 bercak
coklat, G02 mata kodok, dan G04 daun rontok mengarah ke R01; G01 bercak
coklat, G03 bercak berlubang, dan G04 daun rontok mengarah ke R02. R01
dan R02 mengarah ke P01. - **P02 Virus Kuning:** G05 tulang daun kuning,
G06 daun cekung, dan G07 kerdil mengarah ke R03; G07 kerdil, G08 daun
keriting, dan G24 serangga putih mengarah ke R04. R03 dan R04 mengarah
ke P02.

## D. Latihan: Menelusuri Backward Chaining Secara Manual

Seorang petani menemukan pucuk daun yang tulangnya menguning, daun
cekung menggulung ke atas, dan daun mengecil berwarna kuning terang.
Gejala lain tidak ada. Telusuri pertanyaan yang diajukan sistem:

  --------------------------------------------------------------------------
  Langkah        Hipotesis yang Pertanyaan     Jawaban        Keputusan
                 diuji                                        
  -------------- -------------- -------------- -------------- --------------
  1              R01 → P01      G01 (bercak    TIDAK          R01 gagal
                                coklat)?                      

  2              R02 → P01      --- (G01 sudah                R02 gagal
                                TIDAK)                        tanpa bertanya

  3              R03 → P02      G05 (tulang    YA             lanjut
                                daun pucuk                    
                                kuning)?                      

  4              R03 → P02      G06 (daun      YA             lanjut
                                cekung                        
                                menggulung)?                  

  5              R03 → P02      G07 (daun      YA             R03 terbukti →
                                kecil kuning                  Virus Kuning
                                terang)?                      
  --------------------------------------------------------------------------

### Hasil yang Diharapkan

Sistem hanya mengajukan **4 pertanyaan** dari 24 gejala yang ada.
Langkah 2 menunjukkan kelebihan backward chaining: aturan yang premisnya
sudah pasti gagal langsung dilewati. Hasil penelusuran manual ini nanti
dicocokkan dengan hasil program pada Pertemuan 12.

## E. Persiapan Perangkat

  -----------------------------------------------------------------------
  Perangkat lunak         Versi minimal           Fungsi
  ----------------------- ----------------------- -----------------------
  XAMPP                   PHP 8.2                 PHP + MySQL (MariaDB) +
                                                  phpMyAdmin.

  Composer                2.x                     Mengunduh Laravel dan
                                                  paket PHP (Spatie).

  Node.js                 20 LTS atau lebih baru  Menjalankan Vite untuk
                                                  Tailwind CSS, FlyonUI,
                                                  dan Alpine.js.

  VS Code                 Terbaru                 Editor kode + ekstensi
                                                  Laravel Blade Snippets
                                                  dan Tailwind CSS
                                                  IntelliSense.

  Google Chrome           Terbaru                 Browser untuk admin dan
                                                  untuk menjalankan mode
                                                  kiosk (P13).
  -----------------------------------------------------------------------

### Pemeriksaan melalui Terminal

``` text
> php -v
PHP 8.2.12 (cli) ...
> composer -V
Composer version 2.x
> node -v
v22.x.x
> npm -v
10.x.x
```

### Penting!

Pastikan ekstensi `zip`, `fileinfo`, `pdo_mysql`, `mbstring`, dan `intl`
aktif di `C:\xampp\php\php.ini` (hapus tanda `;` di depannya), lalu
restart Apache. Ekstensi `intl` dibutuhkan agar nama hari/bulan tampil
dalam Bahasa Indonesia.

## F. Instal Proyek Laravel

### Langkah 1 --- Buat Proyek

Jalankan perintah berikut di terminal:

``` bash
composer create-project laravel/laravel:^12.0 sistem-pakar
INFO Application ready in [sistem-pakar]. Build something amazing.
cd sistem-pakar
code .
```

### Kenapa?

Kita memakai Laravel 12 karena berjalan di PHP 8.2 (versi PHP pada
XAMPP). Seluruh kode di modul ini ditulis di dalam folder
`sistem-pakar`.

### Langkah 2 --- Buat Database MySQL

Jalankan Apache dan MySQL dari XAMPP Control Panel, buka
`http://localhost/phpmyadmin`, klik **New**, isi nama database
`db_sistem_pakar`, collation `utf8mb4_unicode_ci`, lalu **Create**.

Atau lewat SQL:

**File: Tab SQL di phpMyAdmin**

``` sql
CREATE DATABASE db_sistem_pakar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Langkah 3 --- Atur File `.env`

Buka file `.env` di folder proyek, lalu ubah bagian berikut:

**File: `.env` (bagian yang diubah)**

``` dotenv
APP_NAME="Sistem Pakar Cabai Rawit"
APP_URL=http://127.0.0.1:8000
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sistem_pakar
DB_USERNAME=root
DB_PASSWORD=
```

Penjelasan konfigurasi:

  -----------------------------------------------------------------------
  Baris                               Penjelasan
  ----------------------------------- -----------------------------------
  `DB_CONNECTION=mysql`               Laravel 12 bawaannya memakai
                                      SQLite. Kita ganti ke MySQL. Hapus
                                      tanda `#` di depan baris DB_HOST
                                      s.d. DB_PASSWORD.

  `DB_DATABASE=db_sistem_pakar`       Nama database yang dibuat di
                                      Langkah 2.

  `DB_USERNAME=root, DB_PASSWORD=`    Akun bawaan MySQL XAMPP (password
                                      kosong).

  `APP_LOCALE=id`                     Bahasa aplikasi Indonesia (untuk
                                      pesan validasi dan nama
                                      hari/bulan).
  -----------------------------------------------------------------------

Buka juga `config/app.php` dan ubah zona waktu agar jam kiosk dan
riwayat konsultasi sesuai WIB:

**File: `config/app.php`**

``` php
'timezone' => 'Asia/Jakarta',
```

### Langkah 4 --- Uji Koneksi Database

Jalankan perintah berikut:

``` text
> php artisan migrate
INFO Preparing database.
Creating migration table ......................... DONE
INFO Running migrations.
0001_01_01_000000_create_users_table ............. DONE
0001_01_01_000001_create_cache_table ............. DONE
0001_01_01_000002_create_jobs_table .............. DONE
```

### Hasil yang Diharapkan

Refresh phpMyAdmin: database `db_sistem_pakar` sekarang berisi tabel
`users`, `cache`, `jobs`, `sessions`, `migrations`, dan lainnya. Artinya
Laravel sudah terhubung ke MySQL.

### Penting!

Jika muncul `SQLSTATE[HY000] [1049] Unknown database`, nama database di
`.env` berbeda dengan di phpMyAdmin. Jika muncul
`[2002] No connection could be made`, MySQL di XAMPP belum dijalankan.

Setelah mengubah `.env`, jalankan:

``` bash
php artisan config:clear
```

## G. Tailwind CSS + FlyonUI + Alpine.js

### Langkah 5 --- Instal Paket Node.js

Jalankan perintah berikut:

``` bash
npm install
npm install flyonui alpinejs
added 2 packages, and audited ... packages
```

### Kenapa?

Laravel 12 sudah membawa Tailwind CSS 4 dan Vite. `npm install`
mengunduh paket bawaan tersebut.

FlyonUI adalah plugin Tailwind berisi komponen jadi: tombol cukup
ditulis `btn btn-primary`, kartu cukup `card + card-body`. Alpine.js
dipakai untuk interaksi kecil di halaman.

### Langkah 6 --- Hubungkan FlyonUI ke Tailwind

Ganti seluruh isi `resources/css/app.css`:

**File: `resources/css/app.css`**

``` css
@import 'tailwindcss';

/* ===== FlyonUI: komponen siap pakai di atas Tailwind ===== */
@plugin "flyonui";

/* Warna tema: hijau (daun), merah (cabai), kuning (peringatan) */
@plugin "flyonui/theme" {
    name: "light";
    default: true;
    --color-primary: oklch(59.6% 0.145 163.225);        /* hijau (emerald-600) */
    --color-primary-content: oklch(100% 0 0);
    --color-secondary: oklch(57.7% 0.245 27.325);       /* merah cabai (red-600) */
    --color-secondary-content: oklch(100% 0 0);
    --color-accent: oklch(82.8% 0.189 84.429);          /* kuning (amber-400) */
    --color-accent-content: oklch(27.9% 0.077 45.635);
}

@source '../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';
@source '../../storage/framework/views/*.php';
@source '../**/*.blade.php';
@source '../**/*.js';

@theme {
    --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
}

/* Sembunyikan elemen ber-atribut x-cloak sebelum Alpine siap */
[x-cloak] {
    display: none !important;
}
```

Penjelasan bagian kode:

  -----------------------------------------------------------------------
  Baris                               Penjelasan
  ----------------------------------- -----------------------------------
  `@plugin "flyonui";`                Mengaktifkan class komponen FlyonUI
                                      (`btn`, `card`, `input`, `table`,
                                      `badge`, `alert`, `modal`, dll.).

  `@plugin "flyonui/theme" {...}`     Mengubah warna tema: `primary`
                                      hijau (daun sehat), `secondary`
                                      merah (cabai), `accent` kuning.
                                      Cukup ubah di satu tempat ini jika
                                      ingin mengganti warna seluruh
                                      aplikasi.

  `@source ...`                       Memberi tahu Tailwind file mana
                                      yang berisi class agar CSS-nya ikut
                                      dibuat.

  `@theme { --font-sans ... }`        Mengganti huruf utama.

  `[x-cloak]`                         Menyembunyikan elemen Alpine
                                      sebelum Alpine siap, agar tidak
                                      berkedip.
  -----------------------------------------------------------------------

### Langkah 7 --- Aktifkan Alpine.js

**File: `resources/js/app.js`**

``` javascript
import './bootstrap';

// Alpine.js: membuat elemen HTML menjadi interaktif
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();
```

### Kenapa?

`window.Alpine = Alpine` membuat Alpine bisa diakses dari mana saja,
lalu `Alpine.start()` mengaktifkan semua atribut Alpine (`x-data`,
`x-show`, `@click`, `x-text`) di halaman.

## H. Menguji Tampilan

### Langkah 8 --- Halaman Uji

Buat file baru `resources/views/uji.blade.php`:

**File: `resources/views/uji.blade.php`**

``` html
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Uji Tampilan - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-base-200 p-6 font-sans">

     {{-- Komponen "card" dari FlyonUI --}}
     <div class="card w-full max-w-lg shadow-xl">
         <div class="card-body gap-4">
             <span class="badge badge-soft badge-primary">Pertemuan 9</span>
             <h1 class="card-title text-2xl">Uji Tailwind + FlyonUI + Alpine.js</h1>
             <p class="text-base-content/70">
                 Jika kartu ini tampil rapi dan tombol di bawah dapat menambah angka,
                 berarti Tailwind CSS, FlyonUI, dan Alpine.js sudah terpasang dengan benar.
             </p>

            {{-- Alpine.js: data "jumlah" disimpan di x-data --}}
            <div x-data="{ jumlah: 0 }" class="flex items-center gap-4">
                <button type="button" class="btn btn-primary" @click="jumlah++">Tambah</button>
                <button type="button" class="btn btn-secondary btn-soft" @click="jumlah = 0">Reset</button>
                <span class="text-lg">Jumlah klik: <strong x-text="jumlah"></strong></span>
            </div>

            <div class="alert alert-soft alert-success">Database: {{
            config('database.connections.' . config('database.default') . '.database') }}</div>
        </div>
    </div>

</body>
</html>
```

Ubah `routes/web.php` agar halaman awal menampilkan view `uji`:

**File: `routes/web.php` (Pertemuan 9)**

``` php
<?php

use Illuminate\Support\Facades\Route;

// Halaman uji tampilan (Pertemuan 9)
Route::get('/', function () {
    return view('uji');
});
```

### Langkah 9 --- Jalankan Aplikasi (Dua Terminal)

**Terminal**

``` bash
# Terminal 1: Vite memproses Tailwind, FlyonUI, dan Alpine (biarkan tetap berjalan)
npm run dev
VITE v6.x ready in 600 ms
➜ Local:     http://localhost:5173/
LARAVEL v12.x plugin v1.x

# Terminal 2: server Laravel
php artisan serve
INFO Server running on [http://127.0.0.1:8000].
```

## Pengujian Halaman

**Gambar 5. Halaman uji: kartu FlyonUI tampil dan tombol counter
Alpine.js berfungsi.**

### Skenario Uji

  -------------------------------------------------------------------------
  No.                     Skenario uji              Hasil yang diharapkan
                                                    (sudah diuji)
  ----------------------- ------------------------- -----------------------
  1                       Buka                      Kartu FlyonUI tampil
                          `http://127.0.0.1:8000`   dengan tombol hijau
                                                    (primary), tombol merah
                                                    (secondary), dan kotak
                                                    hijau bertuliskan
                                                    **Database:
                                                    db_sistem_pakar** (nama
                                                    diambil dari `.env`).

  2                       Klik tombol Tambah 3 kali Angka berubah 0 → 1 → 2
                                                    → 3 tanpa reload
                                                    halaman (Alpine aktif).

  3                       Klik tombol Reset         Angka kembali 0.

  4                       Matikan `npm run dev`     Muncul error Vite
                          lalu refresh              manifest not found →
                                                    membuktikan CSS/JS
                                                    diproses Vite. Jalankan
                                                    lagi `npm run dev`.
  -------------------------------------------------------------------------

## Masalah yang Sering Terjadi

-   **Tampilan polos tanpa warna** → `npm run dev` tidak berjalan atau
    `@vite(...)` belum ada di `<head>`.
-   **Class btn/card tidak berpengaruh** → baris `@plugin "flyonui";`
    belum ditambahkan atau salah ketik.
-   **Tombol counter tidak bekerja** → `resources/js/app.js` belum
    berisi `Alpine.start()`.

## I. Tugas Pertemuan 9

-   [ ] Screenshot phpMyAdmin yang menampilkan tabel-tabel di
    `db_sistem_pakar`.
-   [ ] Screenshot halaman uji setelah tombol Tambah diklik 5 kali.
-   [ ] Telusuri backward chaining secara manual (seperti Bagian D)
    untuk kasus: daun belang hijau muda--hijau tua dan helai daun
    melepuh. Berapa pertanyaan yang diajukan dan aturan mana yang
    terbukti?
-   [ ] Cari satu referensi (jurnal/buku Kementan) tentang penyakit
    cabai lain yang belum ada di Tabel 1, lalu tuliskan gejala dan
    usulan aturannya.

------------------------------------------------------------------------

**Akhir Modul Praktikum --- Pertemuan 9**
