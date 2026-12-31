# LariKuy — Sistem Informasi Pendaftaran Kegiatan Fun Run

**LariKuy** adalah aplikasi web berbasis **CodeIgniter 4** (arsitektur **MVC**), **MySQL / MariaDB**, dan **Bootstrap 5.3** untuk mengelola pendaftaran kegiatan *Fun Run* secara terpusat—mulai dari publikasi event, pendaftaran peserta, penerbitan nomor BIB otomatis, hingga check-in *race pack* dan pelaporan panitia.

- **Demo Live:** https://larikuy.mrsr.my.id/
- **Batasan Simulasi:** Pendaftaran gratis tanpa transaksi pembayaran.

---

## 1. Latar Belakang Singkat & Tujuan
Pendaftaran *Fun Run* secara manual (Google Form + WhatsApp + spreadsheet terpisah) menyebabkan peserta bisa mendaftar ganda, sisa kuota kategori tidak terkontrol, nomor BIB rawan bentrok, syarat usia serta wali `< 17 tahun` terlewat, dan rekap panitia terlambat.

**Solusi LariKuy:**
- Mencegah pendaftaran ganda per event (`UNIQUE(event_id, user_id)` + validasi kode).
- Mengunci kuota kategori secara atomik (`SELECT ... FOR UPDATE` dalam transaksi DB).
- Menerbitkan nomor BIB otomatis per kategori tanpa tabrakan rentang.
- Memvalidasi usia minimal pada hari event dan mewajibkan nama wali bagi peserta `< 17 tahun`.
- Menyediakan check-in *race pack* cepat via BIB, log audit status, Export CSV, dan Cetak PDF.

---

## 2. Pengguna Aplikasi (Aktor & Hak Akses)

| Aktor | Peran | Hak Akses Utama |
|---|---|---|
| **Publik (Tamu)** | Pengunjung sebelum login | Melihat katalog event dibuka (`/`), detail event & sisa kuota (`/event/{id}`), registrasi akun, dan login. |
| **Peserta** (`role: peserta`) | Calon / peserta lari | Kelola profil & tanggal lahir, daftar event, lihat/cetak tiket BIB, lihat riwayat, dan batalkan pendaftaran sebelum batas daftar. |
| **Admin / Panitia** (`role: admin`) | Penyelenggara kegiatan | Monitoring dashboard, CRUD event & kategori lari, kelola daftar peserta, check-in *race pack* (termasuk verifikasi wali `< 17 tahun`), serta laporan CSV & PDF. |

---

## 3. Use Case Diagram

```mermaid
flowchart LR
    Publik(["Publik / Tamu"])
    Peserta(["Peserta"])
    Admin(["Admin / Panitia"])

    subgraph Sistem["Sistem Informasi Pendaftaran Fun Run (LariKuy)"]
        UC1["Lihat Beranda & Detail Event"]
        UC2["Register Akun Baru"]
        UC3["Login & Logout"]
        UC4["Kelola Profil Peserta"]
        UC5["Daftar Fun Run (Tiga Pintu) & Dapat No. BIB"]
        UC6["Lihat & Cetak Tiket Digital"]
        UC7["Lihat Riwayat & Batalkan Pendaftaran"]
        UC8["Lihat Dashboard Monitoring"]
        UC9["CRUD Event & Kategori Lari"]
        UC10["Lihat Daftar & Detail Peserta"]
        UC11["Check-in / Batal Check-in Race Pack"]
        UC12["Lihat Laporan, Export CSV & Cetak PDF"]
    end

    Publik --> UC1
    Publik --> UC2
    Publik --> UC3

    Peserta --> UC1
    Peserta --> UC3
    Peserta --> UC4
    Peserta --> UC5
    Peserta --> UC6
    Peserta --> UC7

    Admin --> UC3
    Admin --> UC8
    Admin --> UC9
    Admin --> UC10
    Admin --> UC11
    Admin --> UC12
```

---

## 4. Entity Relationship Diagram (ERD)

Database `fun_run` terdiri atas **5 tabel utama berelasi**: `users`, `event`, `kategori_lari`, `pendaftaran`, dan `riwayat_status`.

```mermaid
erDiagram
    users {
        int id PK
        varchar nama
        varchar email UK
        varchar password
        enum role "admin | peserta"
        varchar no_hp
        date tanggal_lahir
        enum jenis_kelamin "Laki-laki | Perempuan"
        tinyint aktif
        datetime created_at
        datetime updated_at
    }

    event {
        int id PK
        varchar nama
        varchar penyelenggara
        text deskripsi
        varchar lokasi
        datetime tanggal_event
        datetime batas_daftar
        varchar poster
        enum status "draft | dibuka | ditutup | selesai"
        int created_by FK
        datetime created_at
        datetime updated_at
        datetime deleted_at
    }

    kategori_lari {
        int id PK
        int event_id FK
        varchar nama
        decimal jarak_km
        int kuota
        tinyint usia_min
        int bib_awal
    }

    pendaftaran {
        int id PK
        int event_id FK
        int kategori_id FK
        int user_id FK
        int no_urut
        int no_bib
        enum ukuran_jersey "S | M | L | XL | XXL"
        varchar kontak_darurat_nama
        varchar kontak_darurat_telp
        tinyint setuju_waiver
        varchar nama_wali
        enum status "terdaftar | hadir | dibatalkan"
        datetime waktu_daftar
        datetime waktu_checkin
        datetime updated_at
    }

    riwayat_status {
        int id PK
        int pendaftaran_id FK
        enum status_lama "terdaftar | hadir | dibatalkan"
        enum status_baru "terdaftar | hadir | dibatalkan"
        int diubah_oleh FK
        datetime waktu
    }

    users ||--o{ event : "membuat (created_by)"
    event ||--o{ kategori_lari : "memiliki"
    event ||--o{ pendaftaran : "tujuan"
    kategori_lari ||--o{ pendaftaran : "dipilih"
    users ||--o{ pendaftaran : "mendaftar"
    pendaftaran ||--o{ riwayat_status : "mencatat"
    users |o--o{ riwayat_status : "mengubah (diubah_oleh)"
```

---

## 5. Class Diagram (Arsitektur MVC CodeIgniter 4)

```mermaid
classDiagram
    class BaseController {
        +initController() void
    }

    class AdminBaseController {
        #currentAdminId() int
        #normalisasiDatetime(nilai, akhirHari) string
        #queryInt(key) int
    }

    class Home {
        +index() string
        +detail(id) Response
    }

    class Auth {
        #userModel UserModel
        +login() Response
        +prosesLogin() Response
        +register() Response
        +prosesRegister() Response
        +logout() Response
    }

    class Profil {
        #userModel UserModel
        +index() Response
        +simpan() Response
    }

    class Pendaftaran {
        +riwayat() Response
        +tiket(pendaftaranId) Response
        +daftar() Response
        +batal(pendaftaranId) Response
    }

    class Admin_Dashboard {
        +index() Response
    }

    class Admin_Event {
        #eventModel EventModel
        +index() Response
        +tambah() Response
        +simpan() Response
        +detail(id) Response
        +edit(id) Response
        +update(id) Response
        +hapus(id) Response
    }

    class Admin_Kategori {
        #eventModel EventModel
        #kategoriModel KategoriLariModel
        #pendaftaranModel PendaftaranModel
        +index(eventId) Response
        +tambah(eventId) Response
        +simpan(eventId) Response
        +edit(id) Response
        +update(id) Response
        +hapus(id) Response
    }

    class Admin_Peserta {
        +index() Response
        +detail(id) Response
        +batal(id) Response
    }

    class Admin_Checkin {
        +index() Response
        +proses(pendaftaranId) Response
        +batal(pendaftaranId) Response
    }

    class Admin_Laporan {
        +index() Response
        +exportCsv() ResponseInterface
    }

    class UserModel {
        +findByEmail(email) array
        #hashPassword(data) array
    }

    class EventModel {
        +dibuka() array
        +semuaTerbaru() array
        +daftarDenganRingkasan() array
        +duplikatNamaTanggal() bool
    }

    class KategoriLariModel {
        +withSisaKuota(eventId) array
        +byEvent(eventId) array
        +duplikatNama() bool
        +cekBentrokBib() string
        +rekapLaporan() array
    }

    class PendaftaranModel {
        +daftar(userId, kategoriId, input) array
        +batal(pendaftaranId, userId) array
        +terisi(kategoriId) int
        +byUser(userId) array
        +tiket(pendaftaranId, userId) array
        +filterAdmin() array
        +detailAdmin(id) array
        +rekapJersey() array
        +checkin() array
        +batalCheckin() array
        +batalOlehAdmin() array
    }

    class RiwayatStatusModel {
        +byPendaftaran(pendaftaranId) array
    }

    BaseController <|-- Home
    BaseController <|-- Auth
    BaseController <|-- Profil
    BaseController <|-- Pendaftaran
    BaseController <|-- AdminBaseController

    AdminBaseController <|-- Admin_Dashboard
    AdminBaseController <|-- Admin_Event
    AdminBaseController <|-- Admin_Kategori
    AdminBaseController <|-- Admin_Peserta
    AdminBaseController <|-- Admin_Checkin
    AdminBaseController <|-- Admin_Laporan

    Auth --> UserModel
    Profil --> UserModel
    Home --> EventModel
    Home --> KategoriLariModel
    Home --> PendaftaranModel
    Home --> UserModel
    Pendaftaran --> PendaftaranModel

    Admin_Dashboard --> EventModel
    Admin_Dashboard --> UserModel
    Admin_Dashboard --> PendaftaranModel
    Admin_Event --> EventModel
    Admin_Event --> KategoriLariModel
    Admin_Kategori --> EventModel
    Admin_Kategori --> KategoriLariModel
    Admin_Kategori --> PendaftaranModel
    Admin_Peserta --> PendaftaranModel
    Admin_Peserta --> RiwayatStatusModel
    Admin_Checkin --> PendaftaranModel
    Admin_Laporan --> EventModel
    Admin_Laporan --> KategoriLariModel
    Admin_Laporan --> PendaftaranModel

    PendaftaranModel ..> RiwayatStatusModel : "catat log"
```

---

## 6. Teknologi & Keamanan

- **Backend:** PHP 8.3 & CodeIgniter 4 (`codeigniter4/framework ^4.7`)
- **Database:** MySQL / MariaDB (`fun_run`)
- **Frontend:** Bootstrap 5.3 (*Responsive Web Design*) + CSS/JS kustom
- **Deployment:** Docker (`php:8.3-apache`, `mariadb:10.11`, `phpmyadmin`), Portainer, & Nginx Proxy Manager
- **Aspek Keamanan:**
  - **SQL Injection:** Query Builder CI4 & *parameterized query* (`?` binding).
  - **CSRF:** Filter global `csrf` di `app/Config/Filters.php` + `csrf_field()` pada seluruh form `POST`.
  - **XSS:** Output escaping menggunakan `esc()`.
  - **Password & RBAC:** `password_hash()` / `password_verify()`, `LoginFilter`, dan `RoleFilter`.
  - **CSV Formula Injection:** Sanitasi awalan sel `=`, `+`, `-`, `@` pada export CSV.

---


## 7. Tim Pengembang & Lisensi
Dikembangkan untuk tugas **Ujian Akhir Semester (UAS) — Pemrograman Berbasis Web B**, Teknik Informatika Universitas Pancasila:
- Az-Zahra Putri
- Alifian Revan Arnanta
- Rakha Hafidz Fauzan
- Alfin Romi Setiawan
- Putri Wahyu Dwi Nurfatimah

**Lisensi Pihak Ketiga:** CodeIgniter 4 (MIT License), Bootstrap 5.3 (MIT License), Google Fonts *Nunito Sans* & *JetBrains Mono* (SIL OFL).