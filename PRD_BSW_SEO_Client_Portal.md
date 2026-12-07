# 📋 PRD CANVAS: BSW SEO Client Portal

| **Nama Proyek** | BSW SEO Client Portal & Monitoring System | **Tech Stack** | Laravel (PHP), MySQL, WP REST API, Chart.js |
| --- | --- | --- | --- |
| **Mitra Studi Kasus** | BERKAH SOLO WEB (BSW) | **Status Dokumen** | *Draft Final* (Siap Eksekusi & Pengajuan TA) |
| **Arsitektur Utama** | Multi-Website (1 Akun Klien = Banyak Web WP) | **Target Pengguna** | Admin/Staf SEO BSW & Klien BSW |

---

## 1. Masalah, Solusi & Nilai Manfaat (Value Proposition)

| 🔴 Masalah Utama (Pain Points) | 🟢 Solusi Sistem (Product Solution) | 🎯 Nilai Manfaat (Untuk BSW & Skripsi) |
| --- | --- | --- |
| **1. Rekapitulasi Manual:** Staf SEO menghabiskan waktu berhari-hari setiap akhir bulan untuk *copy-paste* data ke Excel.<br><br>**2. Data Terpencar:** Klien yang memiliki lebih dari satu *website* WordPress kesulitan memantau progres dalam satu tempat.<br><br>**3. Data Statis (Dummy):** Dasbor biasa tidak terhubung langsung dengan kondisi aktual artikel dan *on-page* di *website* klien. | **1. Portal Terpusat:** Aplikasi web berbasis Laravel untuk memantau semua metrik SEO dalam satu layar.<br><br>**2. Multi-Domain Switcher:** Fitur *dropdown* pintar di mana 1 akun klien dapat beralih antar-laporan *website* WordPress miliknya.<br><br>**3. Sinkronisasi API Otomatis:** Penarikan data artikel, status *indexing*, dan metadata SEO langsung dari WordPress klien via *REST API*. | **Bagi Mitra (BSW):**<br>Memangkas waktu pembuatan laporan bulanan hingga 80% dan meningkatkan kredibilitas agensi di mata klien.<br><br>**Bagi Akademis (Skripsi/TA):**<br>Memiliki bobot teknis tinggi karena menggabungkan *Sistem Informasi Manajemen (SIM)*, relasi database *One-to-Many*, dan integrasi *Web Service (REST API)*. |

---

## 2. Profil Pengguna & Hak Akses (User Personas)

| Peran (Role) | Deskripsi Tugas | Hak Akses Utama di Sistem |
| --- | --- | --- |
| **Admin / Staf SEO BSW** | Pegawai internal yang mengelola optimasi web klien dan menyiapkan laporan bulanan. | • CRUD (*Create, Read, Update, Delete*) data Klien & Website.<br>• Input *Application Password* WordPress klien.<br>• Menekan tombol **"Sync WP Data"** untuk menarik data asli.<br>• Input manual/CSV metrik bulanan (*Traffic* & *Google Rank*). |
| **Client (Pemilik Web)** | Klien yang menyewa jasa pembuatan web dan SEO di BERKAH SOLO WEB. | • *Login* ke dasbor pribadi.<br>• Memilih *website* WordPress miliknya melalui *dropdown*.<br>• Melihat grafik pertumbuhan *traffic*, posisi *keyword*, dan jumlah artikel yang sudah tayang.<br>• Mengunduh laporan bulanan dalam bentuk **PDF**. |

---

## 3. Matriks Fitur & Kebutuhan Fungsional (Feature Matrix)

| Kode | Modul Fitur | Deskripsi Fungsional | Sumber Data | Prioritas |
| --- | --- | --- | --- | --- |
| **F-01** | **Multi-Site Switcher** | Klien dengan >1 website WP dapat mengganti tampilan dasbor sesuai domain yang dipilih tanpa perlu *logout*. | Database MySQL (`websites`) | **P0 (Wajib)** |
| **F-02** | **WP Content & SEO Sync** | Menarik daftar artikel terbaru, jumlah total *published posts*, kategori, dan metadata SEO (Yoast/RankMath) secara otomatis. | **Data Asli** via WordPress REST API | **P0 (Wajib)** |
| **F-03** | **Keyword Rank Tracker** | Menampilkan tabel daftar *keyword* yang sedang dioptimasi beserta grafik perubahan peringkatnya di Google dari bulan ke bulan. | Input Admin / Import CSV ke MySQL | **P0 (Wajib)** |
| **F-04** | **Traffic Performance** | Menampilkan grafik garis (*line chart*) jumlah pengunjung bulanan untuk melihat tren kenaikan *traffic* organik. | Input Admin ke MySQL (`traffic_stats`) | **P0 (Wajib)** |
| **F-05** | **One-Click PDF Report** | Merangkum seluruh grafik, daftar artikel terbaru dari WP, dan posisi *keyword* bulan terpilih menjadi file PDF siap cetak berlogo BSW. | Gabungan Data API & MySQL (Laravel DomPDF) | **P1 (Penting)** |

---

## 4. Arsitektur Integrasi Data Asli (WordPress ke Laravel)

Bagian ini menjelaskan bagaimana dasbor menggantikan *data dummy* menjadi *data real-time* dari satu atau banyak akun WordPress:

1. **Konfigurasi Kredensial (WordPress):** Admin BSW membuat *Application Password* di menu *Users -> Profile* pada masing-masing WordPress klien, lalu menyimpannya secara terenkripsi di tabel `websites` pada sistem Laravel.
2. **Pemanggilan Data (Laravel HTTP Client):** Sistem Laravel melakukan *request* `GET` menggunakan *Basic Auth* ke *endpoint* bawaan WordPress:
   * `https://domainklien.com/wp-json/wp/v2/posts` *(Mengambil daftar artikel, tanggal tayang, link, dan status).*
   * Mengambil objek `yoast_head_json` atau metadata dari *response* JSON untuk melihat kelengkapan *Title Tag* dan *Meta Description*.
3. **Penyimpanan & Caching (MySQL):** Agar dasbor klien tidak lambat saat dibuka, data dari API WordPress disimpan/diperbarui ke tabel lokal MySQL menggunakan fitur `updateOrCreate()` di Laravel setiap kali Admin menekan tombol **"Sinkronisasi Data"**.

---

## 5. Peta Skema Database (Database Blueprint)

```mermaid
erDiagram
    USERS ||--o{ WEBSITES : "owns/manages"
    WEBSITES ||--o{ WP_POSTS : "contains"
    WEBSITES ||--o{ KEYWORDS : "targets"
    WEBSITES ||--o{ TRAFFIC_STATS : "records"
    KEYWORDS ||--o{ KEYWORD_RANKINGS : "tracks"

    USERS {
        bigint id PK
        string name
        string email
        string password
        string role "admin / client"
        timestamps created_at
    }

    WEBSITES {
        bigint id PK
        bigint user_id FK
        string domain_url
        string wp_username
        text wp_app_password
        timestamp last_synced_at
        timestamps created_at
    }

    WP_POSTS {
        bigint id PK
        bigint website_id FK
        bigint wp_post_id
        string title
        string url
        string seo_title
        text meta_desc
        timestamp published_at
        timestamps created_at
    }

    KEYWORDS {
        bigint id PK
        bigint website_id FK
        string keyword_phrase
        string target_url
        timestamps created_at
    }

    KEYWORD_RANKINGS {
        bigint id PK
        bigint keyword_id FK
        int google_rank
        int month
        int year
        timestamps created_at
    }

    TRAFFIC_STATS {
        bigint id PK
        bigint website_id FK
        int visitors_count
        int month
        int year
        timestamps created_at
    }
```

| Nama Tabel | Relasi | Kolom Utama (Fields) | Fungsi dalam Sistem |
| --- | --- | --- | --- |
| `users` | `1 : N` ke `websites` | `id`, `name`, `email`, `password`, `role` | Menyimpan akun login Admin BSW dan Klien. |
| `websites` | `N : 1` ke `users`<br><br>`1 : N` ke `wp_posts`<br><br>`1 : N` ke `keywords` | `id`, `user_id`, `domain_url`, `wp_username`, `wp_app_password`, `last_synced_at` | Menyimpan daftar domain WP milik klien beserta kunci akses REST API-nya. |
| `wp_posts` | `N : 1` ke `websites` | `id`, `website_id`, `wp_post_id`, `title`, `url`, `seo_title`, `meta_desc`, `published_at` | Menyimpan **data asli** artikel dan skor *on-page* yang ditarik langsung dari WordPress REST API. |
| `keywords` | `N : 1` ke `websites`<br><br>`1 : N` ke `keyword_rankings` | `id`, `website_id`, `keyword_phrase`, `target_url` | Menyimpan daftar target kata kunci per *website*. |
| `keyword_rankings` | `N : 1` ke `keywords` | `id`, `keyword_id`, `google_rank`, `month`, `year` | Menyimpan riwayat peringkat bulanan untuk digambar menjadi grafik. |
| `traffic_stats` | `N : 1` ke `websites` | `id`, `website_id`, `visitors_count`, `month`, `year` | Menyimpan riwayat jumlah pengunjung bulanan per *website*. |

---

## 6. Indikator Keberhasilan Proyek (Success Metrics)

* **Keberhasilan Teknis (Untuk Uji Skripsi):** Sistem mampu melakukan koneksi API ke minimal 2-3 *website* WordPress yang berbeda dalam 1 akun klien tanpa *error*, dan menyimpannya ke MySQL dalam waktu kurang dari 5 detik per sinkronisasi.
* **Keberhasilan Operasional (Untuk Mitra BSW):** Laporan bulanan PDF yang dihasilkan sistem memiliki informasi yang valid dan siap dikirimkan langsung ke klien tanpa perlu diedit ulang di Microsoft Excel atau Canva.
