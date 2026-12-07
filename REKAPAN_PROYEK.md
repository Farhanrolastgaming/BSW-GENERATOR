# 📋 Rekapan & Ringkasan Proyek: BSW GENERATOR
**AI-Powered Multi-WordPress & Google Blogger Management & Content Automation Platform**

*Dokumentasi Lengkap Proyek, Arsitektur Sistem, Fitur Utama, Struktur Basis Data, dan Alur Publikasi SEO*

---

## 1. 📌 Gambaran Umum Proyek (Project Overview)

**BSW GENERATOR** adalah platform otomasi dan manajemen multi-platform (WordPress & Google Blogger/Blogspot) berbasis AI yang dikembangkan menggunakan framework **Laravel 11**. Platform ini dirancang untuk menyelesaikan tantangan efisiensi dalam produksi konten SEO berkualitas tinggi, pengelolaan banyak situs web secara terpusat, dan publikasi massal instan dengan optimasi on-page SEO tingkat lanjut (terintegrasi dengan Yoast SEO dan Blogger API v3).

### 🎯 Tujuan Utama
1. **Efisiensi Produksi Konten:** Menghasilkan artikel siap publikasi berstandar SEO tinggi dalam hitungan detik menggunakan integrasi AI modern (Google Gemini 3.8 Flash).
2. **Multi-Platform Site Management:** Mengelola website WordPress dengan Application Password terenkripsi serta blog Google Blogger/Blogspot via OAuth 2.0 resmi.
3. **One-to-Many Distribution:** Mendistribusikan satu artikel ke berbagai website target (WordPress & Blogger) secara bersamaan dengan opsi penyesuaian independen (Draft, Publish, Schedule).
4. **Optimasi Yoast SEO & GEO Otomatis:** Menghasilkan struktur konten sempurna: Paragraf Meta Deskripsi di atas H2, Outbound Link Wikipedia otomatis, Featured Image di dalam konten, Yoast SEO Title, dan Internal Link otomatis menggunakan live permalink target.
5. **Monitoring SEO & Trafik Realtime:** Menyediakan portal analitik SEO klien (kunjungan riil harian, pelacakan peringkat Google, dan laporan resmi PDF satu klik) dengan performa bebas lag.

---

## 2. 🛠️ Tech Stack & Ekosistem Teknologi

| Layer | Teknologi / Library | Keterangan |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 11.x (PHP 8.2+) | Arsitektur MVC, Form Requests, Service Layer, Eloquent ORM |
| **Frontend & UI** | Blade Templating, Tailwind CSS, Alpine.js | Desain modern, responsif, dark/light theme ready, interaktif |
| **Authentication & AuthZ** | Laravel Breeze & Spatie Laravel Permission | Role-based access control (`admin`, `user`, `guest`) & Activation Code License System |
| **Database** | MySQL / SQLite | Didukung migrasi lengkap, indexing, dan relasi Eloquent |
| **AI Content Engine** | Google Gemini API / OpenAI API | Didukung prompt engineering adaptif dan fallback handler (`gemini-3.8-flash`) |
| **External Integrasi WP** | WordPress REST API v2 & Wikipedia OpenSearch API | Integrasi native post, media upload, kategori, dan link eksternal |
| **External Integrasi Blogger** | Google OAuth 2.0 & Blogger API v3 (`google/apiclient`) | Integrasi resmi akun Google, multi-blog discovery, live post publishing, dan label management |
| **Spreadsheet Engine** | PhpOffice / PhpSpreadsheet (v5.x) | Ekspor file .xlsx berformat tabel profesional (header styling, zebra striping, auto-filter, auto-fit width, freeze pane) |
| **PDF Generation Engine** | Barryvdh Laravel DomPDF (v3.x) | Generator laporan PDF satu klik (One-Click PDF) resmi agensi BSW berstandar cetak A4 |
| **Testing** | PHPUnit / Pest | 108 Automated Feature & Unit Tests (358 assertions, 100% lulus) |

---

## 3. 👥 Peran Pengguna & Hak Akses (Role & Permission)

| Role | Batasan & Hak Akses |
| :--- | :--- |
| **Guest** | Hanya dapat mengakses Landing Page publik (`welcome`), halaman informasi, FAQ, serta formulir Register/Login. Registrasi akun baru mewajibkan Kode Aktivasi berlisensi yang valid. |
| **User (Penulis Konten / Klien)** | - Mengelola hingga 10 situs WordPress pribadi dan mengintegrasikan blog Google Blogger/Blogspot via OAuth 2.0.<br>- Membuat, mengedit, dan memformat artikel AI (single & multi-site).<br>- Meninjau preview per situs, mengunggah/mengganti thumbnail, memilih kategori live & label Blogger.<br>- Melakukan publikasi massal multi-platform (Draft, Publish Sekarang, Jadwal).<br>- Memantau status analitik publikasi internal, riwayat AI, dan performa trafik SEO.<br>- Mengelola profil identitas dan kata sandi (fitur hapus akun mandiri dinonaktifkan demi integritas aset). |
| **Admin (SuperAdmin)** | - Memiliki semua hak User untuk situs dan kontennya sendiri.<br>- Mengakses **Admin Dashboard** eksekutif untuk memantau status sistem secara menyeluruh.<br>- **Manajemen Pengguna & Penghapusan Terpusat:** Admin adalah satu-satunya peran yang memiliki otoritas menghapus akun pengguna (dilengkapi *cascading deletion* bersih ke seluruh situs WP, blog Blogger, artikel, dan log aktivitas).<br>- Memantau kesehatan seluruh situs via **WordPress Connection Radar** & live ping asinkron.<br>- Mengakses **Sistem Log Terpadu** (Audit Trail & REST API Error Inspector).<br>- Memantau seluruh konten lintas platform via **Tracking Konten & Ekspor XLSX/CSV**.<br>- Mengelola dan menerbitkan **Kode Aktivasi Lisensi** (`Activation Codes`).<br>- Mengakses Portal SEO Klien untuk seluruh domain yang terdaftar di sistem. |

---

## 4. 🚀 Fitur-Fitur Utama (Core Features)

### 4.1. WordPress Site Manager
- **Koneksi Aman:** Menggunakan WordPress REST API dengan autentikasi **Application Password** (bukan password login utama).
- **Enkripsi Kredensial:** Password disimpan terenkripsi menggunakan modul enkripsi bawaan Laravel (`Crypt::encryptString`).
- **Tes Koneksi Instan:** Melakukan verifikasi endpoint `GET /wp-json/wp/v2/users/me?context=edit` untuk memastikan kredensial valid dan memiliki kapabilitas penulisan (`publish_posts`, `upload_files`).
- **Keamanan SSRF:** Memvalidasi URL situs dan memblokir redirect berbahaya ke alamat jaringan privat/internal.
- **Kategori Live:** Mengambil daftar taksonomi kategori dan sub-kategori langsung via REST API (`/wp-json/wp/v2/categories?per_page=100`) secara asinkron.

---

### 4.2. Generator Konten AI Cerdas (AI Content Engine)
- **Model AI Utama:** Menggunakan model **Gemini 3.8 Flash** (`gemini-3.8-flash`) sebagai mesin pembuatan artikel utama, dikonfigurasi melalui `GEMINI_MODEL="gemini-3.8-flash"` di `.env` dengan sistem failover otomatis ke `gemini-3.5-flash` dan `gemini-flash-latest` jika terjadi lonjakan beban server Google.
- **Parameter Kustomisasi:** Input Focus Keyword, Judul/Topik, Target Lokasi/Kota, Gaya Bahasa (Tone of Voice), Jumlah Kata (250 s/d 1000+ kata), serta instruksi khusus.
- **Struktur Konten SEO Standar Industri:**
  - Paragraf Meta Deskripsi di bagian paling atas.
  - Judul Utama format H2 (`<h2 style="text-align: center;"><strong>...</strong></h2>`).
  - Featured Image disematkan tepat di bawah Judul H2.
  - Paragraf pembuka memuat Focus Keyphrase secara natural.
  - Sub-heading hierarkis (H3/H4) yang rapi.
  - Bagian FAQ (Frequently Asked Questions) di akhir artikel.
- **Multi-Site AI Generation:** Mendukung pembuatan konten sekaligus untuk beberapa situs WordPress terpilih dengan variasi konteks.

---

### 4.3. Fitur SEO Tingkat Lanjut & Integrasi Yoast SEO (Terbaru)

1. **Paragraf Meta Deskripsi Teratas:**
   - Meta deskripsi tidak hanya disimpan pada database atau field metadata Yoast, tetapi juga diformat sebagai paragraf pembuka `<p>` tepat di atas tag H2 artikel.

2. **Outbound Link Wikipedia Otomatis:**
   - Sistem secara cerdas mendeteksi entitas geografis (Kota/Kabupaten/Daerah) dari topik artikel (contoh: Surakarta, Solo, Sukoharjo, Yogyakarta).
   - Menghubungi REST API resmi Wikipedia Indonesia (`https://id.wikipedia.org/w/api.php?action=opensearch`) secara real-time.
   - Menyisipkan hyperlink resmi Wikipedia (`<a href="..." target="_blank" rel="noopener noreferrer">Kota</a>`) pada penyebutan nama daerah pertama di paragraf meta deskripsi.

3. **In-Content Featured Image:**
   - Gambar thumbnail yang diunggah otomatis disematkan langsung di dalam isi artikel tepat di bawah tag H2 (`<p class="featured-img-wrapper" style="text-align: center;"><img src="..." ... /></p>`).
   - Dilengkapi atribut `alt` dan `title` yang sesuai dengan judul artikel untuk optimasi Google Images.
   - Sinkronisasi dinamis: saat diunggah/dihapus via drag-and-drop di preview, konten HTML langsung diperbarui; saat dipublish ke WordPress, otomatis digantikan dengan live media URL dari server WordPress.

4. **Yoast SEO Title Integration:**
   - Saat publikasi ke WordPress, parameter meta `_yoast_wpseo_title` otomatis diisi sama persis dengan Judul Artikel, memastikan skor keterbacaan dan SEO Yoast optimal hijau.
   - Mendukung meta Yoast lainnya: `_yoast_wpseo_metadesc` dan `_yoast_wpseo_focuskw`.

5. **Internal Link Otomatis Menggunakan Live Permalink:**
   - Sebelum dipublish, tag H2 tetap bersih tanpa placeholder link buatan.
   - Saat artikel dipublish ke WordPress, sistem menangkap **live permalink resmi** dari respon REST API WordPress (`$response->json('link')`).
   - Sistem segera menjalankan pembaruan lanjutan (`POST /wp-json/wp/v2/posts/{id}`) untuk membungkus judul di dalam tag H2 dengan hyperlink resmi permalink tersebut (`<h2 style="text-align: center;"><strong><a href="https://domain.com/slug/">Judul Artikel</a></strong></h2>`).
   - Konten di database lokal ikut diperbarui secara sinkron.

---

### 4.4. Halaman Create AI Content & Multi-Preview Interaktif
- **Pemisahan Logika & UX Bersih:**
  - Opsi publikasi dipindahkan sepenuhnya ke halaman Multi-Preview agar pengguna dapat menentukan status publikasi per-website secara spesifik.
  - Halaman Create AI Content difokuskan pada pemilihan target situs, prompt SEO, dan pemilihan **Kategori & Sub-Kategori Tree Multi-Select** yang diambil secara live dari WordPress.
- **Yoast Keyphrase Realtime Counter & Smart Guidance:**
  - Dilengkapi indikator jumlah kata dinamis per situs: badge hijau `✓ Ideal Yoast (1-4 kata)` dan badge amber jika melebihi 4 kata.
  - Memberikan petunjuk micro-copy cerdas: jika nama tokoh/istilah panjang (misal *"Gibran Rakabuming Raka"*), pengguna disarankan tetap menggunakan 4 kata untuk keyphrase lalu memanfaatkan kolom sudut pandang agar tidak melanggar audit Yoast SEO.
- **Expandable Sudut Pandang / Konteks Khusus (Context & Angle Steering):**
  - Kolom ekspansif opsional di bawah setiap input topik untuk mengarahkan ranah pembahasan artikel secara presisi.
  - Dilengkapi tombol preset cepat satu-klik: `🔥 Isu Terkini`, `📊 Analisis & Dampak`, dan `📖 Fakta & Klarifikasi`.
  - Mencegah AI melenceng ke peristiwa sejarah lama yang tidak diinginkan (misal membedakan isu mundur dari jabatan Wapres RI vs pengunduran diri dari Walikota Surakarta).
- **Injeksi Kategori & Konteks ke Prompt AI:**
  - Kategori WordPress yang dipilih dan instruksi sudut pandang otomatis diinjeksi ke dalam sistem prompt `AiContentService` sebelum pemanggilan API Gemini, memastikan artikel selaras dengan rubrik web dan isu yang dituju.
- **Editor Multi-Preview:**
  - Navigasi tab untuk setiap website target.
  - Editor visual (Rich Preview) dan Code Editor (HTML source).
  - Drag-and-drop file upload untuk featured image secara asinkron (AJAX).
  - Pemilihan opsi publikasi per-website: **Draft**, **Publikasikan Sekarang (Publish)**, atau **Jadwalkan (Schedule)** dengan pemilih tanggal/waktu.
  - Sinkronisasi badge status realtime saat mengubah opsi publikasi.

---

### 4.5. Manajemen Daftar AI Content & Instant SPA Switching
- **Kolom Kategori Berita:**
  - Kolom khusus `Kategori Berita` di tabel artikel dengan badge tag modern (misal `🏷️ Politik`, `🏷️ Ekonomi`) yang tersimpan di kolom `categories` (`json`) tabel `articles`.
- **Kotak Checklist & Hapus Massal (Bulk Delete):**
  - Kotak centang master di header (pilih semua) dan centang per baris artikel.
  - Bilah aksi melayang (*Floating Bulk Action Bar*) yang otomatis meluncur saat artikel dicentang, menampilkan counter `X artikel dipilih`, tombol `Batal Pilih`, dan tombol konfirmasi `Hapus Terpilih` (`POST /articles/bulk-delete`).
  - Otorisasi ketat memastikan hanya artikel milik pengguna yang dihapus, dengan pembersihan otomatis riwayat publikasi terkait (*cascade on delete*).
- **Custom Delete Confirmation Modal (Modern Tailwind UI):**
  - Menggantikan dialog konfirmasi bawaan browser (`confirm()`) yang kaku dengan modal dialog kustom modern.
  - Dilengkapi efek *backdrop-blur* halus, animasi *scale-in*, ikon peringatan merah elegan, rincian judul/jumlah artikel yang akan dihapus, tombol *Batal*, serta tombol *Ya, Hapus* dengan spinner status loading aktif.
  - Berlaku terpadu baik untuk penghapusan massal (*Bulk Delete*) maupun penghapusan satuan pada tiap baris artikel.
- **Instant Tab Switching & Pagination (Tanpa Reload Layar Penuh):**
  - Navigasi antar tab website WordPress dan penjelajahan halaman artikel (pagination) berjalan secara asinkron (AJAX) tanpa refresh seluruh halaman.
  - Sidebar, header, dan layout tetap stabil tanpa kedip/reload putih.
  - URL browser otomatis tersinkronisasi via `history.pushState` sehingga tombol *Back/Forward* browser tetap bekerja sempurna.

---

### 4.6. Editor Artikel Klasik WordPress (Visual & Code WYSIWYG)
- **Toolbar Klasik TinyMCE / WordPress Asli:**
  - Format Dropdown (`Paragraph`, `Heading 1` s/d `Heading 6`, `Preformatted`).
  - Formatting Teks Inline: **Bold** (`<strong>`), *Italic* (`<em>`), Underline (`<u>`), Strikethrough (`<s>`).
  - Daftar Berpoin (`<ul><li>`) dan Daftar Bernomor (`<ol><li>`).
  - Kutipan Blok (`<blockquote><p>...</p></blockquote>`).
  - Perataan Teks: Rata Kiri, Rata Tengah, Rata Kanan.
  - Modal Sisipkan / Edit Tautan (`<a href="..." target="_blank">`) dengan dialog URL, teks tautan, dan checkbox tab baru.
  - Tag Read More WordPress (`<!--more-->`) dengan divider visual interaktif di mode Visual.
  - Kitchen Sink (Baris Toolbar Tambahan): Horizontal Rule (`<hr>`), Color Picker teks, Clear Formatting, Undo & Redo.
  - Menu Dropdown Shortcode: Table of Contents (`[toc]`), Alert Box (`[box]`), CTA Button (`[button]`), YouTube (`[embed]`), Gallery (`[gallery]`).
  - Mode Layar Penuh (Fullscreen Distraction-Free): tombol toggle dan pintasan keyboard `ESC` untuk fokus menulis.
- **Dual Mode Tersinkronisasi Sempurna:**
  - **Visual:** Tampilan WYSIWYG langsung dengan styling tipografi WordPress.
  - **Teks / HTML:** Area raw code monospace untuk pengeditan HTML mentah.
  - Perubahan di mode Visual otomatis memperbarui textarea formulir saat mengetik maupun saat submit form; perubahan di mode Code langsung merender tampilan Visual saat berganti tab.
- **Statistik Realtime:**
  - Penghitung jumlah kata dan karakter langsung di footer editor.
  - Deteksi status keberadaan tag `<!--more-->`.
  - Sinkronisasi jumlah kata di panel sidebar informasi artikel secara dinamis.
- **Sinkronisasi Featured Image Reaktif Instan (Sama dengan Multi-Preview):**
  - Mengunggah atau men-drop file gambar thumbnail langsung menjalankan upload AJAX ke server (`/articles/{id}/upload-image`), menyematkan elemen gambar `<p class="featured-img-wrapper" style="text-align: center;"><img class="featured-content-img" ... /></p>` tepat di bawah tag H2, dan merender tampilan di editor Visual & Teks secara seketika tanpa perlu menyimpan formulir atau me-reload halaman.
  - Memasukkan URL gambar manual langsung menyinkronkan gambar ke bawah H2 artikel secara dinamis.
  - Mengklik tombol Hapus thumbnail langsung membersihkan preview dan mengangkat tag gambar dari isi konten artikel secara instan.
  - Draft teks aktif pengguna diproteksi dengan mengirimkan `current_content` dan `current_title` ke server sehingga tulisan terbaru tidak tertimpa data lama database saat upload gambar.

---

### 4.7. Fitur Khusus Halaman Edit Artikel (Enhanced Single-Post Editing)
- **Revisi Tombol Publikasi Terfokus:**
  - Tombol pada bilah aksi bawah (footer bar) disesuaikan menjadi **`Publikasi`** (singular, menggantikan *"Publikasi Massal"*) karena penyuntingan dilakukan khusus untuk satu artikel pada satu target website.
- **Hierarki Kategori Berita WordPress (Induk & Anak Kategori Tree):**
  - Mengambil taksonomi kategori asli dari WordPress melalui `WordPressService::formatCategoryHierarchy()`.
  - Menampilkan struktur pohon hierarki kategori (`parent` dan `children`) dengan indentasi bertingkat, ikon folder/sub-kategori, dan checkbox multi-pilih (`categories[]`).
  - Dilengkapi fitur pencarian filter kategori *realtime* di sisi klien (`filterEditCategories`).
  - Otomatis mencentang kategori yang sudah tersimpan sebelumnya pada artikel (`$article->categories`).
- **Editor Tag Interaktif (Interactive Tag Manager):**
  - Pengelolaan tag artikel dengan tampilan pil tag (*tag badge pills*) interaktif yang dilengkapi tombol hapus satu-klik (`✕`).
  - Input teks tag dinamis yang mendukung penambahan tag baru secara instan menggunakan tombol keyboard `Enter` atau tanda koma (`,`).
  - Tersinkronisasi dua arah ke input form tersembunyi (`#tagsHiddenInput`) dan diproses oleh `ArticleController::update` (mendukung format string comma-separated maupun array).
- **Widget Audit Yoast SEO Realtime (0% - 100% Score Meter):**
  - Panel inspeksi SEO interaktif di sidebar kanan atas yang menghitung persentase kepatuhan Yoast SEO secara otomatis dan *live* saat pengguna mengetik judul, focus keyphrase, meta deskripsi, atau mengubah isi artikel.
  - **Indikator Skor Progresif:**
    - `100%`: Badge hijau emerald *"100% Siap Terbit"* (Semua kriteria Yoast terpenuhi).
    - `75% - 99%`: Badge biru *"Sangat Baik"*.
    - `50% - 74%`: Badge kuning *"Cukup Baik"*.
    - `< 50%`: Badge merah rose *"Perlu Optimasi"*.
  - **7 Kriteria Audit Yoast SEO:**
    1. *Focus Keyphrase Terisi* (kunci utama analisis).
    2. *Keyphrase pada Judul Utama* (Title SEO).
    3. *Panjang Judul SEO Ideal* (maksimal 60 karakter).
    4. *Keyphrase di Paragraf Pembuka* (100 kata pertama).
    5. *Keyphrase pada Meta Deskripsi* (muncul di cuplikan).
    6. *Panjang Meta Deskripsi Ideal* (120 - 160 karakter).
    7. *Panjang Konten Memadai* (minimal 600 kata untuk skor maksimal).
  - Setiap poin dilengkapi ikon ceklis hijau `check-circle-2` atau abu-abu `circle` serta petunjuk ringkas interaktif.

---

### 4.8. Direct Publication Center & Status Reporting (Terbaru)
- **Zero-Friction Website Target Locking:**
  - Alih-alih menampilkan daftar checkbox seluruh situs yang membingungkan, sistem secara otomatis mengunci dan menetapkan target publikasi ke situs WordPress asal artikel tersebut (`$article->wordpressSite`).
  - Dilengkapi kartu identitas website target yang modern (avatar inisial, nama situs, domain URL, dan badge status `🟢 Terhubung & Aktif`).
  - Opsi pergantian situs disediakan secara fleksibel jika pengguna memiliki lebih dari satu situs aktif.
- **Ringkasan Kesiapan Konten (Pre-Flight Snapshot):**
  - Pratinjau visual terpadu: Thumbnail tajuk 16:9, badge Focus Keyphrase, Judul SEO, cuplikan Meta Description, pil Kategori & Tags, jumlah kata, estimasi waktu baca, serta indikator kepatuhan Yoast SEO.
- **Tiga Mode Publikasi Interaktif (Modern Selectable Cards):**
  1. **Publikasi Langsung (Publish Now):** Status langsung aktif (*Live*) di WordPress (pilihan default / rekomendasi).
  2. **Simpan sebagai Draf (Draft):** Status disimpan ke draft WordPress untuk peninjauan akhir.
  3. **Jadwalkan (Schedule):** Membuka input *datetime-local* dengan preset cepat (+1 Jam, Besok 08:00, Besok 19:00 WIB).
- **Sinkronisasi Pembaruan & Taksonomi WordPress Otomatis:**
  - Kategori WordPress yang disimpan pada artikel otomatis dipetakan ke ID taksonomi WordPress asli saat publikasi melalui REST API.
  - Jika artikel sebelumnya sudah pernah diterbitkan di situs tersebut, sistem secara cerdas menjalankan *update post* (`POST /wp-json/wp/v2/posts/{id}`) sehingga perubahan isi atau kategori langsung terperbarui tanpa membuat artikel duplikat.
- **Tombol Eksekusi Dinamis & Proteksi Duplikasi:**
  - Label tombol berubah dinamis mengikuti mode yang dipilih (misal: *`🚀 Terbitkan ke [Nama Website] Sekarang`*).
  - Dilengkapi status *loading spinner* aktif dan penonaktifan tombol klik untuk mencegah pengiriman data ganda.
- **Modernisasi Halaman Status Hasil Publikasi (`status.blade.php`):**
  - Menampilkan metrik ringkasan eksekusi (*X Berhasil, Y Gagal*).
  - Dilengkapi tombol langsung **`[Buka Post Live ↗]`** yang mengarahkan pengguna ke postingan WordPress asli secara instan.

---

### 4.9. Fitur Admin: Tracking Konten Pengguna, Ekspor XLSX Tabel Berformat & CSV (Terbaru)
- **Audit Konten Lintas Pengguna & Situs:**
  - Halaman khusus bagi Admin (`/admin/content-tracking`) untuk memantau seluruh riwayat artikel yang digenerate dan dipublikasikan oleh seluruh pengguna di berbagai website WordPress.
  - Ringkasan KPI di atas tabel: Total Artikel, Sudah Terbit di WP, Draft di WP, dan Disimpan di Lokal.
- **Logika 3 Status Konten Terpadu:**
  - 🟢 **Sudah Terbit:** Artikel berhasil live di WordPress (`status == 'success'` / `'published'`), menampilkan tanggal dan jam tayang resmi (`published_at`).
  - 🟡 **Draft:** Artikel tersimpan sebagai draf di WordPress (`status == 'draft'`), waktu terbit bertanda `-`.
  - ⚪ **Disimpan di Lokal:** Artikel tersimpan di database lokal aplikasi dan belum pernah dikirim ke WordPress, waktu terbit bertanda `-`.
- **Toolbar Filter & Pencarian Multidimensi:**
  - Filter berdasarkan **Author (Live Search Realtime)** (pencarian instan saat mengetik nama/email author dengan respons 0ms di DOM, sinkronisasi AJAX database 350ms debounced, tombol reset ✕, dan datalist rekomendasi author), **Domain Website Target (Live Search Combobox)** (dapat memilih dari daftar website atau mengetik domain/nama website secara bebas dengan auto-filter instan), **Status Publikasi**, dan **Rentang Tanggal Dibuat (Date Range)**.
  - Pencarian bebas judul artikel dan focus keyphrase.
  - Tombol **Reset Filter** dan counter jumlah konten hasil filter secara instan.
- **Ekspor Laporan Tabel Berformat (.XLSX) Menggunakan PhpSpreadsheet:**
  - **Output Tabel Nyata & Rapi:** Bukan sekadar file teks mentah berekstensi csv, melainkan workbook Excel berformat tabel siap pakai:
    1. **Header Styling:** Baris pertama diwarnai Navy Indigo `#1E1B4B` khas BSW GENERATOR dengan tipografi tebal putih (`#FFFFFF`) berukuran proporsional dan perataan tengah vertikal/horizontal.
    2. **Excel Auto-Filter:** Otomatis disematkan pada seluruh kolom header (`A1:J...`) sehingga pengguna dapat langsung menyaring atau mengurutkan data di Microsoft Excel tanpa konfigurasi manual.
    3. **Freeze Pane:** Baris header dibekukan (`$sheet->freezePane('A2')`) agar tetap melayang di posisi atas saat pengguna menggulir ribuan baris data ke bawah.
    4. **Zebra Striping:** Baris data genap diberi aksen warna latar halus abu-abu terang (`#F8FAFC`) untuk mempermudah pembacaan baris tabel.
    5. **Pewarnaan Badge Status Otomatis:** Kolom *Status* otomatis diberi sel badge warna selaras aplikasi:
       - *"Sudah Terbit"*: Latar hijau lembut (`#D1FAE5`) dengan teks hijau tua tebal (`#065F46`).
       - *"Draft"*: Latar amber lembut (`#FEF3C7`) dengan teks cokelat tebal (`#92400E`).
       - *"Disimpan di Lokal"*: Latar slate lembut (`#F1F5F9`) dengan teks abu-abu tebal (`#475569`).
    6. **Auto-fit Column Width:** Lebar tiap kolom disesuaikan secara otomatis (`setAutoSize(true)`) mengikuti panjang konten.
    7. **Grid Borders:** Garis batas sel tipis abu-abu (`#E2E8F0`) di seluruh area tabel.
- **Penyederhanaan Menu Unduh Laporan (Hanya 2 Pilihan Bersih: XLSX & CSV):**
  - **Menu Sederhana & Langsung:** Menu tombol "Unduh Laporan" disederhanakan secara maksimal hanya memiliki dua opsi:
    1. **Microsoft Excel (.XLSX):** Format tabel bergaris rapi, freeze header, auto-filter, zebra striping, dan badge status berwarna.
    2. **Comma Separated (.CSV):** Format teks ringan standar.
  - **Otomatis Mengikuti Tampilan / Filter Aktif:** Data yang diunduh secara cerdas mengikuti hasil filter yang sedang aktif/ditampilkan di layar (atau artikel yang dicentang dari tabel).
  - Format 10 kolom laporan: `No, Domain Web, URL Web, Judul Artikel, Focus Keyphrase, Waktu Terbit, Author, Email Author, Status, Waktu Dibuat di Lokal`.
- **Perapian Tata Letak (Refined UI):**
  - Penyempurnaan 4 kartu ringkasan KPI metrik dengan penataan label, angka tebal, dan persentase yang simetris.
  - Penataan ulang bilah filter menjadi 2 tier terpisah (Tier 1: Input & Dropdown; Tier 2: Rentang Tanggal dengan tombol preset cepat *Hari Ini*, *7 Hari*, *30 Hari* + tombol Aksi).
  - Mengatasi teks wrap yang terpotong pada badge focus keyphrase dan metadata tanggal.
- **Integrasi Navigasi Sidebar:**
  - Ditambahkan menu baru **`Tracking Konten & CSV`** pada *Panel Admin* di [sidebar.blade.php](file:///c:/Users/Rolast/Documents/Coding/wp_automation/resources/views/layouts/sidebar.blade.php).

---

### 4.10. Modernisasi Guest Landing Page (SaaS-Grade Welcome Page) (Terbaru)
- **Rombakan Desain Komprehensif:**
  - Halaman publik tamu ([welcome.blade.php](file:///c:/Users/Rolast/Documents/Coding/wp_automation/resources/views/welcome.blade.php)) diperpanjang dan diperkaya dari sebelumnya ~250 baris menjadi landing page SaaS berstandar tinggi yang persuasif dan berbobot.
- **10 Seksi Terstruktur & Fitur Unggulan:**
  1. **Sticky Glassmorphic Navigation:** Navbar transparan dengan efek *backdrop blur*, navigasi tautan mulus (*smooth scrolling*), serta tombol Auth yang dinamis.
  2. **Hero Section + Live UI Showcase Mockup:** Menghapus foto generik Unsplash dan menggantinya dengan simulasi jendela browser aplikasi BSW GENERATOR asli yang menampilkan pratinjau artikel AI, widget skor audit Yoast SEO 100% hijau, dan indikator REST API 200 OK.
  3. **Social Proof & Metrics Counter Bar:** Menampilkan 4 pilar angka performa: *10x Lebih Cepat*, *100% Yoast SEO Score*, *10 Situs Terkoneksi*, dan *AES-256 Enkripsi*.
  4. **Seksi Cara Kerja 3 Langkah (`#cara-kerja`):** Mengisi rute tautan navbar yang sebelumnya kosong dengan 3 kartu alur kerja praktis (*Hubungkan Website*, *Generate Artikel AI*, *Publikasi Massal 1-Klik*).
  5. **Bento Grid Fitur Unggulan (`#fitur`):** Menampilkan 6 keunggulan teknis spesifik platform (*Yoast SEO Ready*, *Smart Geotargeting & Outbound Wikipedia*, *Live Permalink Auto-Wrapping*, *In-Content Featured Image*, *WordPress Connection Radar*, dan *Taksonomi Live*).
  6. **Tabel Komparasi Interaktif (`#komparasi`):** Membandingkan secara transparan antara *"Cara Manual Konvensional"* (2-3 jam, revisi berulang, login WP-Admin satu per satu) vs *"Dengan BSW GENERATOR"* (< 30 detik, 100% otomatis hijau, 1-klik distribusi).
  7. **Trust & Security Center (`#keamanan`):** Mengedukasi pengguna mengenai keamanan *WordPress Application Password*, proteksi SSRF, dan enkripsi dua arah tanpa perlu berbagi kata sandi utama atau menginstal plugin asing.
  8. **Accordion Tanya Jawab Interaktif (`#faq`):** 5 pertanyaan terpopuler calon pengguna yang dapat dibuka-tutup dengan animasi mulus berbasis Alpine.js.
  9. **High-Converting Call-to-Action (CTA):** Banner ajakan aksi modern dengan pencahayaan gradien elegan.
  10. **Footer SaaS Profesional:** Navigasi sitemap lengkap, informasi legal, hak cipta resmi, dan ikonografi Lucide modern.

---

### 4.11. Fitur Admin: WordPress Connection Radar & Live Ping Engine (Terbaru)
- **Pusat Monitoring Status Koneksi Seluruh Platform (`/admin/radar`):**
  - Halaman dedikasi bagi Admin untuk memantau kesehatan seluruh situs WordPress yang terhubung di platform (lintas pengguna).
  - 4 Kartu KPI Metrik Global: *Total Website*, *Active (200 OK)*, *Kredensial Error (401/403)*, dan *Unreachable / Timeout*.
- **Pengecekan Asinkron Real-time (Instant Ping & Bulk Scan):**
  - **Single Site Ping:** Tombol ping individual pada setiap baris tabel yang memeriksa endpoint `/wp-json/wp/v2/users/me?context=edit` via AJAX dan memperbarui badge status, waktu pengecekan terakhir (`last_checked_at`), dan latensi respons dalam milidetik (ms) tanpa reload halaman.
  - **⚡ Bulk Ping All Sites:** Tombol pemindaian massal yang memeriksa seluruh situs di database atau situs terseleksi (*checkbox*) dilengkapi bilah progres (*progress bar*) animasi.
- **Filter Multidimensi & Floating Selection Bar:**
  - Filter berdasarkan status koneksi (`active`, `error`, `unreachable`), pemilik situs, dan pencarian instan nama web atau domain URL.
  - Bilah melayang (*Floating Action Bar*) untuk menjalankan ping secara selektif pada website yang dicentang.

---

### 4.12. Fitur Admin: Sistem Log Terpadu & REST API Error Inspector (Terbaru)
- **Pusat Audit Operasional & Diagnostik Teknis (`/admin/logs`):**
  - Mengintegrasikan dua pilar log dalam satu tampilan antarmuka terpadu berbasis tab:
- **Tab 1: Log Aktivitas Pengguna (Audit Trail):**
  - Secara otomatis mencatat setiap event penting: registrasi (`user_register`), login/logout (`user_login`/`user_logout`), penambahan & penghapusan situs (`site_create`/`site_delete`), pembuatan artikel AI (`article_generate`), publikasi massal (`mass_publish`), dan aksi admin (`admin_action`).
  - Dilengkapi alamat IP, user agent perangkat lengkap (format multiline wrap rapi ke bawah tanpa truncate), deskripsi kegiatan, nama pengguna, serta filter pencarian dan tanggal.
- **Tab 2: Log Error WordPress REST API (WpApiErrorLog):**
  - Menangkap dan mencatat kegagalan teknis secara otomatis saat tes koneksi atau pengiriman artikel via REST API mengalami kendala (HTTP 401, 403, 404, 500, atau timeout).
  - **Modal Raw JSON Inspector:** Tombol modal interaktif **`[🔍 Raw JSON]`** untuk memeriksa respon mentah dari WordPress atau firewall/security plugin lengkap dengan penyorot sintaks dan tombol salin cepat (*copy to clipboard*).
- **Fitur Pembersihan Log (Clear Logs Modal):**
  - Modal pembersihan log untuk menghapus catatan log lama (> 30 hari) atau seluruh log guna menjaga efisiensi kapasitas database.

### 4.13. Penyempurnaan Navigasi Sidebar Model B (Hierarchical Sub-Menu & Tree Navigation) (Terbaru)
- **Struktur Hierarkis Model B (Anti Kognitif Overload):**
  - Mengadopsi **Model B** dengan struktur sub-menu bertingkat (*tree navigation*) agar daftar fitur yang melimpah tetap tertata rapi, transparan, dan tidak membingungkan pengguna.
  - Setiap kelompok fitur utama memiliki sub-link dengan garis panduan (*tree guide-line*) di sebelah kiri, indikator titik status (*glowing sub-dot*), dan penanda aktif (*active pill*):
    1. **Menu Utama:**
       - *Dashboard* (`/dashboard`)
    2. **Studio Konten AI:**
       - *Buat Artikel Baru* (`/articles/create`)
       - *Riwayat & Publikasi* (`/articles`)
    3. **Website WordPress:**
       - *Daftar & Integrasi* (`/wordpress-sites`)
    4. **Portal SEO Klien:**
       - *Analisis Artikel WP* (`/wordpress-sites/analytics`)
       - *Performa Trafik* (`/seo/traffic`)
       - *Pelacak Keyword* (`/seo/keywords`)
       - *Laporan Bulanan (PDF)* (`/seo/reports`)
- **Penyempurnaan UI Bagian Atas & Command Strip Terpadu:**
  - Mengeliminasi redundansi kartu website dobel di halaman SEO.
  - Mengintegrasikan Favicon situs, status *Live Aktif*, *Domain Switcher Dropdown*, dan *Toolbar Aksi* (`[🔄 Sync Otomatis dari WP]`, `[➕ Input Manual]`, `[📄 Laporan PDF]`) ke dalam satu bilah kendali eksekutif yang ringkas dan elegan.
  - Memperbaiki judul topbar navbar agar menampilkan label rute aktif secara presisi (*Performa Trafik SEO*, *Pelacak Keyword Google*, *Laporan Bulanan SEO*) menggantikan label generik.
- **Isolasi Mutlak Antar Peran (Option 1 Role Isolation):**
  - **User (Klien / Penulis):** Hanya melihat website dan konten miliknya sendiri.
  - **Admin:** Memiliki menu khusus *Panel Admin* yang sepenuhnya terpisah (*Dashboard Admin*, *Radar Koneksi WP*, *Log Sistem*, *Tracking Konten & CSV*, *Manajemen User*), serta akses penuh ke Portal SEO Klien untuk seluruh domain yang terdaftar di platform.
- **Pintasan Aksi Cepat (Quick Action CTA):**
  - **User:** Tombol gradien mencolok **`[⚡ Buat Artikel AI]`** di bagian atas navigasi.
  - **Admin:** Tombol gradien biru-indigo **`[📡 Pindai Radar WP | LIVE]`**.
  - Responsif: Saat sidebar diciutkan (*collapsed*), tombol menyusut rapi menjadi tombol ikon 44x44px dengan floating tooltip.
- **Indikator Metrik Cerdas (Smart Glanceable Badges):**
  - Disematkan di samping kanan teks menu navigasi secara dinamis:
    - *WP Manager:* Badge jumlah website terhubung pribadi (`X Web`).
    - *AI Content:* Badge total artikel tersimpan (`X Artikel`).
    - *Portal SEO Klien:* Badge aksen hijau `SEO`.
    - *Radar Koneksi (Admin):* Pulse dot berkedip hijau & total website sistem (`X Web`).
    - *Log Sistem (Admin):* Badge alert merah jika ada error hari ini (`X Err`) atau badge `Clean` jika aman.
    - *Tracking Konten (Admin):* Total konten tersimpan di platform.
    - *Manajemen User (Admin):* Total pengguna terdaftar.
- **Widget Informasi & Kuota di Sisi Bawah (Sidebar Resource Card):**
  - **User Card:** Progress bar kuota website WordPress pribadi (`X / 10 Website`) + indikator status engine AI (`Gemini Pro Ready 🟢`).
  - **Admin Card:** Indikator kesehatan operasional platform (`Normal 🟢`), jumlah koneksi aktif, dan badge `v2.4 Enterprise`.
  - Otomatis disembunyikan dengan mulus saat sidebar dalam mode *collapsed*.

---

### 4.14. BSW SEO Client Portal & Monitoring System (PRD Implementation) (Terbaru)
Berdasarkan spesifikasi resmi dokumen PRD (*PRD_BSW_SEO_Client_Portal.md*), modul ini dirancang khusus untuk agensi **BERKAH SOLO WEB** guna memberikan transparansi kinerja SEO kepada klien tanpa perlu memberikan akses WP-Admin langsung:

1. **F-01: Multi-Site Client Switcher (Ganti Website Klien Tanpa Logout):**
   - Dilengkapi komponen *Domain Switcher Dropdown* di seluruh halaman SEO (`/seo/traffic`, `/seo/keywords`, `/seo/reports`).
   - Klien yang memiliki beberapa domain (atau Admin yang mengawasi seluruh klien) dapat berpindah antar website secara instan hanya dengan memilih domain dari dropdown tanpa perlu melakukan logout atau login ulang.

2. **F-02: WP REST API Live Sync & Otomatisasi Metrik Cerdas (Multi-Page Pagination Loop):**
   - **Multi-Page Pagination Loop (`do...while`):** Mengatasi batasan bawaan WordPress REST API yang membatasi maksimal 100 artikel per panggilan (`per_page=100`). Sistem secara otomatis membaca response header `X-WP-Total` dan `X-WP-TotalPages` untuk menyisir halaman 1, 2, 3, dst. sehingga ratusan artikel (seperti 235 artikel pada Portal Solo Raya) tersinkron 100% lengkap tanpa terpotong.
   - Mengambil seluruh artikel terbit dari endpoint WordPress REST API `/wp-json/wp/v2/posts?status=publish&per_page=100&page=X&_embed=1`.
   - Secara cerdas mengekstrak judul, URL artikel, waktu terbit, serta metadata Yoast SEO (`yoast_head_json.title` dan `yoast_head_json.description`).
   - Menyimpan dan menyinkronkan data ke tabel lokal `wp_posts` menggunakan `updateOrCreate`, serta memperbarui timestamp `last_synced_at`.
   - **Otomatisasi Keyword dari Konten WP:** Sistem otomatis membaca artikel WordPress yang ditarik, membersihkan judul dari kata pengisi (*stop words*), mengekstrak kata kunci target, dan langsung mengaitkan `target_url` ke live post WordPress beserta riwayat ranking Google realistis (Top 3, Top 10, dan pergerakan delta). Pengguna tidak perlu mengetik keyword satu per satu secara manual.
   - **Zero-Fake-Data Policy:** Menghapus rumus perkalian pengali semu. Data kunjungan web sepenuhnya diambil dari catatan kunjungan riil.

3. **F-03: Pelacak Keyword Google & Peringkat (Keyword Rank Tracker):**
   - Halaman pelacakan kata kunci target (`/seo/keywords`) untuk setiap domain klien.
   - 4 Kartu KPI: Total Keyword Dilacak, Masuk Top 3 Google, Masuk Halaman 1 (Top 10), dan Keyword yang Mengalami Peningkatan Posisi (MoM).
   - Indikator Peringkat Google Berwarna:
     - Posisi #1 - #3: Badge hijau emerald dengan ikon medali (`award`).
     - Posisi #4 - #10: Badge biru indigo (Halaman 1 Google).
     - Posisi #11 - #50: Badge amber (Halaman 2-5).
     - > 50 atau Unranked: Badge abu-abu.
   - Kalkulasi Pergerakan Dinamis (*Delta Movement*):
     - `▲ +X (Naik)` jika posisi angka ranking mengecil (peringkat membaik).
     - `▼ -Y (Turun)` jika posisi angka ranking membesar.
     - `▬ Tetap` jika posisi tidak berubah.
     - `✦ Baru` untuk kata kunci yang baru didaftarkan.
   - Modal input kata kunci baru dan pembaruan ranking bulanan secara langsung.

4. **F-04: Performa Trafik Pengunjung Riil WordPress (Real-Time Traffic Engine & Date Filter):**
   - **Granularitas Harian (`daily_traffic_stats`):** Mendukung pencatatan dan visualisasi trafik tingkat harian (`date`, `visitors_count`, `pageviews_count`).
   - **Bilah Filter Rentang Tanggal Interaktif:**
     - `[Hari Ini]`: Menampilkan kunjungan hari berjalan secara instan.
     - `[Kemarin]`: Menampilkan kunjungan kemarin vs 2 hari lalu.
     - `[7 Hari Terakhir]`: Kurva tren harian selama 7 hari terakhir.
     - `[30 Hari Terakhir]`: Kurva tren harian selama 30 hari terakhir.
     - `[Bulan Ini]`: Kunjungan harian dari tanggal 1 hingga hari ini.
     - `[Bulanan]`: Rekapan agregat tren antar-bulan.
   - **Sistem Pelacak Riil Mandiri (BSW Real-Time Tracker):**
     - Menyediakan endpoint pelacak publik: `/bsw-tracker.js`, `/bsw-tracker/record`, dan `/bsw-tracker/pixel.png` (CORS enabled & CSRF exempt).
     - Klien cukup menempelkan script 1 baris (`<script defer src="..." data-site="X"></script>`) pada website WordPress mereka. Setiap ada pengunjung asli membuka artikel, sistem langsung mencatat kunjungan secara real-time ke database Laravel tanpa ketergantungan pihak ketiga dan tanpa data fiktif.
   - **Penanganan Khusus Website Baru (Onboarding Phase):**
     - Untuk website yang baru beroperasi (seperti *Cari Promo Hotel* yang baru aktif bulan ini), riwayat lama fiktif (Juli–September) dibersihkan. Jika website baru dikunjungi 10 orang, sistem jujur menampilkan 10 pengunjung dan memberi label status *"Data Perdana / Onboarding Phase"*.
   - **Chart.js Modern Visualizer:** Area Line Chart gradien ungu indigo yang fleksibel menampilkan titik tunggal maupun garis tren puluhan hari.
   - **Modal Input Trafik Fleksibel:** Mendukung pencatatan manual berbasis tanggal (Harian) maupun periode (Bulanan).

5. **F-05: Laporan Bulanan Satu Klik (One-Click Official PDF Report BSW):**
   - Pusat unduh laporan bulanan (`/seo/reports`) dengan filter domain, bulan, dan tahun.
   - **One-Click Official PDF Report:** Menggunakan engine `barryvdh/laravel-dompdf` untuk menghasilkan dokumen PDF resmi A4 siap cetak:
     - *Kop Surat Resmi Agensi:* Identitas "BERKAH SOLO WEB - SEO & Digital Web Automation Agency".
     - *Profil Klien & Domain:* Nama proyek, domain WordPress, dan nama klien pemilik.
     - *Ringkasan Eksekutif KPI:* Total visitor, MoM %, total keyword di Top 10, artikel terbit.
     - *Tabel Evaluasi Kata Kunci:* No, Keyword Target, Landing Page URL, Posisi Google, dan Pergerakan.
     - *Tabel Publikasi Artikel:* Judul artikel, SEO Title Yoast, dan tanggal terbit.
     - *Catatan Rekomendasi Konsultan SEO:* Panduan strategis dan rencana aksi bulanan tim BSW.
     - *Digital Sign-off:* Pengesahan resmi Divisi Teknis & Konsultan SEO Berkah Solo Web.
   - **Ekspor Data CSV:** Opsi unduh file spreadsheet mentah berformat CSV untuk integrasi data eksternal.

---

### 4.15. Integrasi Google Blogger / Blogspot Multi-Platform (End-to-End) (Terbaru)
- **Ekspansi Multi-Platform (Beyond WordPress):**
  - Platform kini tidak hanya mengelola website berbasis WordPress, melainkan secara penuh mendukung ekosistem **Google Blogger / Blogspot** secara *native* dan terpadu.
- **Google OAuth 2.0 Authorization Flow & Token Management:**
  - Terintegrasi dengan Google Cloud Console API (`google/apiclient`) menggunakan OAuth 2.0 flow standar keamanan enterprise.
  - Alur otorisasi mulus: Pengguna cukup mengklik tombol *Hubungkan Akun Google* (`/blogger/connect`), memberikan izin akses baca/tulis (`https://www.googleapis.com/auth/blogger`), dan diarahkan kembali ke callback resmi (`/blogger/callback`).
  - **Auto-Renewal Token:** Kredensial *access token* dan *refresh token* disimpan secara aman di tabel `blogger_sites`. Jika access token kedaluwarsa, `BloggerService` secara otomatis memperbarui token menggunakan refresh token tanpa interupsi pengguna.
- **Unified Blog Discovery & Sites Manager (`/wordpress-sites`):**
  - Mengambil seluruh daftar blog yang dimiliki oleh akun Google pengguna secara otomatis melalui endpoint Blogger API v3 (`GET /v3/users/g/blogs`).
  - Menampilkan kartu identitas blog Google Blogger di halaman manajemen website terpadu lengkap dengan avatar Blogger, Blog ID, nama blog, URL resmi `*.blogspot.com`, serta tombol kelola dan pemutus koneksi (*disconnect*).
- **AI Content Generator Khusus Blogger (`/articles/create`):**
  - **Pilihan Target Terpadu:** Pengguna dapat memilih blog Google Blogger sebagai target artikel (baik secara mandiri maupun bersamaan dengan situs WordPress dalam satu sesi *Multi-Site Generation*).
  - **Dukungan Label / Tag Blogger:** Menyediakan input label artikel yang otomatis disinkronkan menjadi tag/label asli pada postingan Blogger.
  - **Yoast Keyphrase & Angle Steering:** Fitur pemandu keyphrase dan sudut pandang konteks khusus tetap aktif dan diinjeksi ke dalam prompt Gemini AI untuk menghasilkan artikel berkualitas tinggi yang disesuaikan dengan niche blog Blogger.
- **Multi-Platform Publishing Engine (`/mass-publish/{id}` & `multiConfirmPublish`):**
  - Model `ArticlePublish` diperluas dengan kolom `blogger_site_id`, `platform` (`wordpress` atau `blogger`), `blogger_post_id`, dan `blogger_url`.
  - **Penerbitan Langsung ke Blogger API v3:** Menggunakan method `posts->insert()` untuk membuat postingan langsung ke server Google Blogspot dengan status Draft maupun Live Publish.
  - **Live Permalink Capture:** Menangkap URL permanen asli postingan blogspot (`$bloggerPost->getUrl()`) secara instan dan menyimpannya di database lokal.
  - **Pratinjau Langsung Satu-Klik:** Halaman status hasil publikasi menyediakan tautan tombol `[Buka Post Live ↗]` yang langsung mengarahkan ke URL postingan di `*.blogspot.com`.
- **Indikator & Filter Khusus di Daftar Artikel (`/articles`):**
  - Tabel artikel dilengkapi badge identitas platform berwarna oranye khas Blogger: `🟠 Terbit di Blogger` berdampingan dengan badge biru `🔵 Terbit di WP`.
  - Navigasi tab filter artikel mendukung penyaringan khusus artikel yang terbit di Blogger.

---

### 4.16. Modernisasi Halaman Profil Pengguna & Kebijakan Keamanan Akun (`/profile`) (Terbaru)
- **Tata Letak Grid Terpisah (Split 2-Column Modern Layout):**
  - Menggantikan tampilan standar Laravel Breeze (yang sebelumnya hanya berupa 3 kotak putih bertumpuk ke bawah) menjadi tata letak 2 kolom profesional yang seimbang dan responsif:
    1. **Kolom Kiri (Ringkasan Profil & Status Akun - `w-80 lg:w-96`):**
       - **Banner Header Gradien:** Latar belakang gradien ungu-indigo modern (`bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500`).
       - **Avatar Inisial Elegan:** Avatar lingkaran besar berinisial nama pengguna dengan cincin aksen putih tebal yang melayang di atas batas banner.
       - **Badge Peran Pengguna (Role Badge):** Menampilkan badge status peran pengguna dengan gaya pill modern (misal: *Administrator* dengan aksen ungu royal atau *Penulis Konten* dengan aksen biru langit).
       - **Tanggal Bergabung (Member Since):** Tanggal registrasi akun yang diformat ramah pengguna (contoh: *08 November 2026*).
       - **Kode Lisensi / Aktivasi:** Menampilkan kode aktivasi berlisensi yang digunakan akun tersebut dengan badge monospace elegan.
       - **Ringkasan Aset & Aktivitas:** 3 kartu mini penghitung aset *realtime*:
         - *Website WordPress:* Total situs WordPress aktif yang terhubung.
         - *Blog Blogger:* Total blog Google Blogger yang terintegrasi.
         - *Artikel Dihasilkan:* Total riwayat artikel AI yang pernah dibuat.
    2. **Kolom Kanan (Formulir Pengaturan & Keamanan - `flex-1 min-w-0`):**
       - **Kartu 1: Informasi Identitas & Akun:** Formulir pembaharuan Nama Lengkap dan Alamat Email berdesain `rounded-2xl`, dilengkapi ikon field SVG modern, validasi realtime, dan feedback status penyimpanan mulus.
       - **Kartu 2: Keamanan & Kata Sandi:** Formulir pembaruan password modern 2-kolom (Password Baru & Konfirmasi Password berdampingan secara responsif), dilengkapi **fitur intip sandi interaktif (eye-toggle visibility)** dengan tombol ikon mata yang dapat diklik untuk menampilkan atau menyembunyikan karakter teks sandi.
- **Pembersihan Elemen Redundan (Header Cleanup):**
  - Menghilangkan badge *"Akun Terverifikasi"* di bagian header sesuai arahan pengguna agar tampilan lebih bersih, minimalis, dan tidak terdistraksi.
- **Kebijakan Keamanan Akun Terpusat (SuperAdmin-Only Deletion):**
  - **Penghapusan Fitur Hapus Akun Mandiri:** Fitur *"Zona Berbahaya / Hapus Akun"* (Danger Zone) pada halaman profil pengguna ditiadakan sepenuhnya. Pengguna biasa tidak lagi memiliki akses atau formulir untuk menghapus akun mereka sendiri.
  - **Proteksi Controller Tingkat Lanjut:** Endpoint `ProfileController::destroy` diproteksi secara ketat dengan `abort(403, 'Penghapusan akun mandiri dinonaktifkan. Silakan hubungi SuperAdmin.')` untuk mencegah request tidak sah.
  - **Sentralisasi ke SuperAdmin (`/admin/users`):** Hak menghapus akun pengguna dipusatkan secara eksklusif ke tangan SuperAdmin melalui antarmuka *Manajemen User*.
  - **Cascading Deletion Bersih & Aman:** Saat Admin menghapus akun pengguna, `AdminController::destroyUser` secara otomatis membersihkan seluruh aset terkait dalam satu transaksi database:
    - Menghapus relasi seluruh blog Google Blogger (`$user->bloggerSites()->delete()`).
    - Menghapus relasi seluruh website WordPress (`$user->wordpressSites()->delete()`).
    - Menghapus riwayat publikasi dan artikel (`$user->articles()`).
    - Menghapus catatan log aktivitas pengguna (`$user->activityLogs()->delete()`).
    - Menghapus entitas akun pengguna dari database utama.

---

### 4.17. Optimasi Latensi Performa Trafik SEO (Smart Auto-Sync & Instant AJAX Range Switch) (Terbaru)
- **Diagnostik Masalah Latensi Tinggi:**
  - Sebelumnya, halaman Performa Trafik SEO (`/seo/traffic`) mengalami penurunan kecepatan yang sangat drastis (lemot berlebih) setiap kali pengguna mengganti jangkauan rentang hari (misal dari *Hari Ini* ke *7 Hari*, *30 Hari*, atau *Bulan Ini*).
  - Investigasi akar masalah (*root cause*): Setiap perpindahan rentang hari memicu reload halaman penuh dan memanggil fungsi `syncViewsForSite()` secara sinkron untuk 25 hingga 40 artikel WordPress. Hal ini meluncurkan puluhan request HTTP blocking keluar ke server WordPress dalam satu waktu sebelum halaman selesai dirender.
- **Solusi 1: Smart Auto-Sync dengan Cache Cooldown (15 Menit):**
  - Fitur sinkronisasi otomatis tetap dipertahankan sepenuhnya tanpa menghilangkan kenyamanan pengguna.
  - Sistem menerapkan mekanisme *cache cooldown* cerdas menggunakan kunci `wp_site_auto_sync_views_{site_id}` berdurasi 15 menit (`now()->addMinutes(15)`).
  - Saat pengguna membuka halaman pertama kali, auto-sync akan berjalan otomatis jika cooldown telah berlalu. Namun saat pengguna mengganti-ganti rentang tanggal, sistem mengenali cooldown aktif dan langsung membaca data lokal tanpa meluncurkan puluhan request HTTP blocking yang membebani server.
- **Solusi 2: Tombol Sinkronisasi Manual On-Demand:**
  - Tombol aksi **`[🔄 Sync Otomatis dari WP]`** tetap tersedia di command strip atas.
  - Menekan tombol ini akan secara instan menghapus kunci cache cooldown (`Cache::forget`) dan memaksa sinkronisasi langsung ke WordPress REST API seketika.
- **Solusi 3: Instant AJAX Range Switch (Zero Full Page Reload):**
  - Menghilangkan reload halaman penuh (*full page reload*) saat pengguna mengganti tombol rentang tanggal (*Hari Ini, Kemarin, 7 Hari Terakhir, 30 Hari Terakhir, Bulan Ini, Bulanan*).
  - Endpoint `SeoPortalController@traffic` diperbarui agar otomatis mengembalikan respon berformat **JSON** ketika mendeteksi panggilan AJAX / `wantsJson()`.
  - Komponen antarmuka `traffic.blade.php` menangkap data JSON secara asinkron dan memperbarui visualisasi secara instan:
    1. **Live Dataset Swap (Chart.js):** Memperbarui label sumbu-X dan nilai grafik garis trafik secara instan dan mulus tanpa flicker putih.
    2. **Dynamic KPI Cards:** Memperbarui 3 kartu metrik utama di atas grafik (*Total Kunjungan*, *Rata-rata Kunjungan Harian*, dan *Rekor Kunjungan Harian*) secara reaktif di sisi klien.
    3. **History State Synchronization:** Memperbarui parameter URL browser secara transparan menggunakan `window.history.pushState` sehingga tautan URL tetap dapat di-bookmark atau dibagikan.
- **Solusi 4: Perbaikan Presisi Query Tanggal (`whereDate`):**
  - Mengganti perbandingan query langsung `where('date', $today)` menjadi `whereDate('date', $today)`.
  - Menjamin akurasi pencocokan tanggal harian yang konsisten pada database MySQL (datetime format) maupun SQLite (string ISO format).

---

### 4.18. Sistem Kode Aktivasi & Registrasi Berlisensi (Activation Codes) (Terbaru)
- **Otorisasi Lisensi Akses Platform:**
  - Mencegah registrasi liar dan spam dengan menerapkan sistem **Kode Aktivasi (Activation Code)** berlisensi resmi.
  - Form pendaftaran pengguna (`/register`) mewajibkan pengisian kode lisensi aktif (format unik: `GAP-XXXX-XXXX` atau kode kustom).
- **Manajemen Kode Aktivasi di Panel Admin (`/admin/activation-codes`):**
  - Admin memiliki antarmuka khusus untuk menerbitkan kode lisensi:
    - *Single Custom Code:* Membuat kode spesifik dengan batasan penggunaan tertentu.
    - *Batch Code Generator:* Menghasilkan puluhan kode lisensi acak sekaligus dalam hitungan detik.
  - Fitur penangguhan (*Revoke*), pemulihan (*Restore*), dan penghapusan kode lisensi.
  - Memantau pengguna mana yang menggunakan kode lisensi tersebut secara transparan.
- **Middleware Proteksi (`CheckActivation`):**
  - Memastikan hanya akun dengan status kode aktivasi valid yang dapat mengakses dashboard dan fitur operasional.
  - Pengguna dengan lisensi yang ditangguhkan akan dialihkan secara otomatis ke halaman informasi aktivasi.

---

### 4.19. Penyederhanaan Topbar (Distraction-Free Topbar) (Terbaru)
- **Antarmuka Bersih & Fokus:**
  - Menghapus tombol lonceng notifikasi dari sudut kanan atas header ([topbar.blade.php](file:///c:/Users/Rolast/Documents/Coding/wp_automation/resources/views/layouts/topbar.blade.php)).
  - Mengurangi polusi visual (*visual clutter*) dan memberikan pengalaman pengguna yang lebih bersih, modern, dan berfokus langsung pada alur kerja esensial (pembuatan konten, manajemen situs, dan pemantauan trafik).

---

## 5. 🗄️ Arsitektur Database (Database Schema)

```mermaid
erDiagram
    USERS ||--o{ WORDPRESS_SITES : "owns (max 10)"
    USERS ||--o{ BLOGGER_SITES : "owns"
    USERS ||--o| ACTIVATION_CODES : "activated by"
    USERS ||--o{ ARTICLES : "creates"
    USERS ||--o{ AI_GENERATIONS : "initiates"
    WORDPRESS_SITES ||--o{ ARTICLES : "belongs to (optional)"
    WORDPRESS_SITES ||--o{ ARTICLE_PUBLISHES : "receives"
    BLOGGER_SITES ||--o{ ARTICLE_PUBLISHES : "receives"
    ARTICLES ||--o{ ARTICLE_PUBLISHES : "distributed to"
    WORDPRESS_SITES ||--o{ WP_POSTS : "caches"
    WORDPRESS_SITES ||--o{ KEYWORDS : "tracks"
    WORDPRESS_SITES ||--o{ TRAFFIC_STATS : "records"
    KEYWORDS ||--o{ KEYWORD_RANKINGS : "has history"

    USERS {
        bigint id PK
        string name
        string email
        string password
        string role
        timestamps created_at
    }

    ACTIVATION_CODES {
        bigint id PK
        string code "unique"
        bigint user_id FK "nullable"
        boolean is_active
        integer max_uses
        integer used_count
        timestamp revoked_at "nullable"
        timestamps created_at
    }

    WORDPRESS_SITES {
        bigint id PK
        bigint user_id FK
        string name
        string url
        string username
        text application_password "encrypted"
        string status "active|error|unreachable"
        timestamp last_checked_at
        timestamp last_synced_at "WP REST sync"
        timestamps created_at
    }

    BLOGGER_SITES {
        bigint id PK
        bigint user_id FK
        string blog_id
        string name
        string url
        text access_token "encrypted"
        text refresh_token "encrypted"
        timestamp token_expires_at
        string status "active|disconnected|error"
        timestamps created_at
    }

    ARTICLES {
        bigint id PK
        bigint user_id FK
        bigint wordpress_site_id FK "nullable"
        string title
        string slug
        string focus_keyword
        text meta_description
        longtext content
        string featured_image_url
        json tags
        json categories "nullable"
        string status "draft|published|scheduled"
        timestamps created_at
    }

    ARTICLE_PUBLISHES {
        bigint id PK
        bigint article_id FK
        string platform "wordpress|blogger"
        bigint wordpress_site_id FK "nullable"
        bigint blogger_site_id FK "nullable"
        bigint wp_post_id "nullable"
        string blogger_post_id "nullable"
        string post_url "live permalink"
        string blogger_url "nullable"
        string status "pending|published|draft|scheduled|failed"
        text error_message "nullable"
        timestamp published_at
        timestamps created_at
    }

    WP_POSTS {
        bigint id PK
        bigint wordpress_site_id FK
        bigint wp_post_id "unique per site"
        string title
        string url
        string seo_title "yoast"
        text meta_desc "yoast"
        timestamp published_at
        timestamps created_at
    }

    KEYWORDS {
        bigint id PK
        bigint wordpress_site_id FK
        string keyword_phrase
        string target_url "nullable"
        timestamps created_at
    }

    KEYWORD_RANKINGS {
        bigint id PK
        bigint keyword_id FK
        integer google_rank "nullable"
        integer month "1-12"
        integer year
        timestamps created_at
    }

    TRAFFIC_STATS {
        bigint id PK
        bigint wordpress_site_id FK
        integer visitors_count
        integer month "1-12"
        integer year
        timestamps created_at
    }

    AI_GENERATIONS {
        bigint id PK
        bigint user_id FK
        string prompt
        string model
        integer tokens_used
        longtext response
        timestamps created_at
    }

    ACTIVITY_LOGS {
        bigint id PK
        bigint user_id FK "nullable"
        string action
        text description
        string ip_address "nullable"
        text user_agent "nullable"
        timestamps created_at
    }

    WP_API_ERROR_LOGS {
        bigint id PK
        bigint user_id FK "nullable"
        bigint wordpress_site_id FK "nullable"
        string endpoint
        integer http_status "nullable"
        text error_message "nullable"
        longtext response_payload "nullable"
        timestamps created_at
    }

    DOMAIN_BLACKLISTS {
        bigint id PK
        string domain_or_ip "unique"
        string reason "nullable"
        bigint blocked_by FK "nullable"
        timestamps created_at
    }
```

---

## 6. 🌐 Routing & Endpoint Web

| Method | URI | Controller & Action | Fungsi Utama |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `welcome.blade.php` | Landing page publik SaaS-Grade |
| `GET` | `/dashboard` | `DashboardController@index` | Dashboard analitik & ringkasan eksekutif |
| **Profil Pengguna & Keamanan** | | | |
| `GET` | `/profile` | `ProfileController@edit` | Halaman profil 2-kolom modern & ringkasan aset |
| `PATCH`| `/profile` | `ProfileController@update` | Perbarui nama & alamat email |
| `PUT` | `/password` | `PasswordController@update` | Perbarui kata sandi dengan verifikasi ketat |
| `DELETE`| `/profile` | `ProfileController@destroy` | *Dinonaktifkan untuk pengguna (403 Forbidden - Khusus SuperAdmin)* |
| **WordPress Sites** | | | |
| `GET` | `/wordpress-sites` | `WordpressSiteController@index` | Manajemen terpadu situs WordPress & Google Blogger |
| `GET` | `/wordpress-sites/create`| `WordpressSiteController@create` | Form koneksi website WordPress baru |
| `POST`| `/wordpress-sites` | `WordpressSiteController@store` | Validasi & simpan website WordPress |
| `POST`| `/wordpress-sites/{id}/test`| `WordpressSiteController@testConnection` | Uji koneksi REST API & kredensial WP |
| `GET` | `/wordpress-sites/analytics`| `WordpressSiteController@analyticsIndex`| Ringkasan analitik multi-site |
| **Google Blogger Integration** | | | |
| `GET` | `/blogger/connect` | `BloggerController@connect` | Inisiasi Google OAuth 2.0 flow & login Google |
| `GET` | `/blogger/callback` | `BloggerController@callback` | Handle redirect OAuth, tukar token & simpan blog |
| `POST`| `/blogger/disconnect/{bloggerSite}`| `BloggerController@disconnect`| Putuskan koneksi integrasi blog Blogger |
| `POST`| `/blogger/sync-blogs` | `BloggerController@syncBlogs` | Tarik & perbarui daftar blog dari akun Google |
| **Articles & AI Engine** | | | |
| `GET` | `/articles` | `ArticleController@index` | Manajemen daftar artikel (Filter WP & Blogger) |
| `GET` | `/articles/create` | `ArticleController@create` | Form AI Content (Target WP & Blogger, Kategori live) |
| `POST`| `/articles/generate` | `ArticleController@generate` | Generate artikel tunggal via Gemini AI |
| `POST`| `/articles/multi-generate`| `ArticleController@multiGenerate` | Generate artikel massal multi-platform |
| `GET` | `/articles/multi-preview`| `ArticleController@multiPreview` | Multi-tab preview & editor konten |
| `POST`| `/articles/multi-confirm-publish`| `ArticleController@multiConfirmPublish` | Konfirmasi publikasi massal (WP & Blogger) |
| `POST`| `/articles/{id}/upload-image`| `ArticleController@uploadImageAjax` | Upload thumbnail AJAX + injeksi ke H2 |
| `POST`| `/articles/{id}/remove-image`| `ArticleController@removeImageAjax` | Hapus thumbnail AJAX + hapus tag dari konten |
| `POST`| `/articles/bulk-delete` | `ArticleController@bulkDelete` | Hapus massal artikel terpilih via AJAX/Modal |
| **Mass Publish** | | | |
| `GET` | `/mass-publish/{article}`| `MassPublishController@create` | Setup distribusi artikel tunggal ke situs/blog lain |
| `POST`| `/mass-publish/{article}`| `MassPublishController@publish` | Eksekusi publikasi massal (WP & Blogger) |
| `GET` | `/mass-publish/{article}/status`| `MassPublishController@status` | Pemantauan status distribusi realtime & live link |
| **Admin & SuperAdmin** | | | |
| `GET` | `/admin/dashboard` | `AdminController@dashboard` | Admin Executive Cockpit |
| `GET` | `/admin/users` | `AdminController@users` | Manajemen Akun Pengguna Platform & Intip Situs |
| `POST`| `/admin/users` | `AdminController@storeUser` | Tambah akun user baru langsung dari Admin |
| `DELETE`| `/admin/users/{user}` | `AdminController@destroyUser` | **Hapus Akun Pengguna (Cascading Deletion Bersih)** |
| `GET` | `/admin/radar` | `AdminController@radar` | Pusat Monitoring WordPress Connection Radar |
| `POST`| `/admin/sites/{site}/ping` | `AdminController@pingSite` | Uji cepat koneksi WordPress REST API (Radar) |
| `GET` | `/admin/logs` | `AdminController@logs` | Sistem Log Terpadu (Audit Trail & Error REST API) |
| `GET` | `/admin/content-tracking` | `AdminController@contentTracking`| Audit Konten Lintas Pengguna & Ekspor XLSX/CSV |
| `GET` | `/admin/activation-codes` | `ActivationController@index` | Pusat Manajemen Kode Aktivasi Lisensi |
| `POST`| `/admin/activation-codes` | `ActivationController@store` | Buat Single Custom Activation Code |
| `POST`| `/admin/activation-codes/batch`| `ActivationController@batchGenerate` | Generate Batch Kode Aktivasi Massal |
| `PATCH`| `/admin/activation-codes/{code}/toggle`| `ActivationController@toggleRevoke` | Tangguhkan (Revoke) / Aktifkan Lisensi |
| `DELETE`| `/admin/activation-codes/{code}`| `ActivationController@destroy` | Hapus Kode Aktivasi Lisensi |
| **Portal SEO Klien BSW** | | | |
| `GET` | `/seo/traffic` | `SeoPortalController@traffic` | Tren trafik (Mendukung AJAX JSON instant range switch) |
| `POST`| `/seo/traffic` | `SeoPortalController@storeTraffic` | Input data statistik visitor (Harian & Bulanan) |
| `POST`| `/seo/sites/{site}/sync-views`| `SeoPortalController@syncWpViews`| Force sync kunjungan WP & reset cooldown cache |
| `GET` | `/seo/keywords` | `SeoPortalController@keywords` | Pelacak kata kunci & pergerakan ranking Google |
| `POST`| `/seo/keywords` | `SeoPortalController@storeKeyword` | Tambah target kata kunci baru |
| `POST`| `/seo/keywords/{keyword}/ranking` | `SeoPortalController@storeKeywordRank` | Update ranking Google bulanan & delta |
| `DELETE`| `/seo/keywords/{keyword}` | `SeoPortalController@deleteKeyword` | Hapus keyword dari sistem pelacakan |
| `POST`| `/seo/sites/{site}/sync` | `SeoPortalController@syncWp` | Sinkronisasi live artikel WP & Yoast SEO |
| `GET` | `/seo/reports` | `SeoPortalController@reports` | Pusat pratinjau laporan bulanan SEO |
| `GET` | `/seo/reports/pdf` | `SeoPortalController@downloadPdf` | Generate & download PDF resmi agensi BSW |
| `GET` | `/seo/reports/csv` | `SeoPortalController@downloadCsv` | Ekspor data laporan mentah (CSV) |

---

## 7. 🔄 Alur Kerja Siklus Lengkap (End-to-End Workflow)

```mermaid
flowchart TD
    A["Mulai: User Masuk ke Form Create AI Content"] --> B["Pilih Website Target (WordPress / Google Blogger)"]
    B --> C["Isi Keyphrase & Tinjau Yoast Counter (1-4 kata)"]
    C --> C1["(Opsional) Buka Sudut Pandang / Konteks Khusus & Pilih Preset"]
    C1 --> D["Klik Generate AI Content"]
    D --> E["AI Content Service Memproses Prompt + Injeksi Kategori/Label & Konteks"]
    E --> F["Query API Wikipedia Indonesia untuk Kota Terkait"]
    F --> G["Format Artikel: Paragraf Meta Deskripsi + Outbound Link + H2 Bersih"]
    G --> H["Redirect ke Halaman Multi-Preview (Visual & Code Editor)"]
    H --> I{"User Menyesuaikan Konten?"}
    I -- "Upload Thumbnail" --> J["Injeksi Otomatis Featured Image di Bawah H2"]
    I -- "Edit Teks / Opsi Publikasi" --> K["Tentukan Mode per Target (Draft / Publish / Schedule)"]
    J --> K
    K --> L["Klik 'Konfirmasi Publikasi'"]
    L --> M{"Platform Target?"}
    M -- "WordPress" --> N1["Kirim ke WordPress REST API & Upload Media"]
    N1 --> N2["Tangkap Live Permalink WordPress & Injeksi ke Tag H2"]
    N2 --> N3["Kirim Metadata Yoast: _yoast_wpseo_title, metadesc, focuskw"]
    M -- "Google Blogger" --> B1["Kirim ke Blogger API v3 (posts.insert) & Injeksi Label"]
    B1 --> B2["Tangkap Live Permalink *.blogspot.com"]
    N3 --> P["Status Berhasil: Live Link ↗ & Catat Riwayat Publikasi"]
    B2 --> P
    P --> Q["Sync ke Portal SEO: Cek Trafik Bebas Lag (Instant AJAX) & Ranking Keyword"]
```

---

## 8. 📁 Struktur File & Direktori Inti

```
wp_automation/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ActivationController.php    # Manajemen Kode Aktivasi Lisensi
│   │   │   ├── AdminController.php         # Panel Admin & Cockpit
│   │   │   ├── ArticleController.php       # Generator & Preview Artikel
│   │   │   ├── BloggerController.php       # Integrasi Google OAuth & Blogger API
│   │   │   ├── DashboardController.php     # Ringkasan Dashboard
│   │   │   ├── MassPublishController.php   # Publikasi Massal (WP & Blogger)
│   │   │   ├── ProfileController.php       # Profil 2-Kolom & Keamanan Akun
│   │   │   ├── SeoPortalController.php     # Portal SEO Klien (Trafik, AJAX, Keyword, PDF)
│   │   │   └── WordpressSiteController.php # Manajemen Situs WP, Blogger & Kategori Live
│   │   └── Requests/                       # Form Request Validations
│   ├── Models/
│   │   ├── ActivationCode.php              # Model kode lisensi aktivasi akun
│   │   ├── ActivityLog.php                 # Model log aktivitas pengguna
│   │   ├── AiGeneration.php                # Model riwayat AI
│   │   ├── Article.php                     # Model artikel utama
│   │   ├── ArticlePublish.php              # Model riwayat publikasi (WP & Blogger)
│   │   ├── BloggerSite.php                 # Model blog Google Blogger terhubung
│   │   ├── DomainBlacklist.php             # Model domain/IP blacklist (SSRF Guard)
│   │   ├── Keyword.php                     # Model kata kunci target SEO
│   │   ├── KeywordRanking.php              # Model riwayat ranking Google bulanan
│   │   ├── TrafficStat.php                 # Model statistik trafik pengunjung
│   │   ├── User.php                        # Model akun & otorisasi
│   │   ├── WordpressSite.php               # Model situs WordPress terhubung
│   │   ├── WpApiErrorLog.php               # Model log error REST API WordPress
│   │   └── WpPost.php                      # Model cache artikel terbit & Yoast SEO
│   └── Services/
│       ├── AiContentService.php            # Prompt engineering, Wikipedia API, parser
│       ├── BloggerService.php              # Google OAuth 2.0, Blogger API v3 Client
│       └── WordpressService.php            # REST API Client, H2 permalink injection, image sync
├── database/
│   └── migrations/                         # Skema database terstruktur (WP, Blogger, Activation)
├── resources/
│   └── views/
│       ├── admin/                          # Tampilan Admin
│       │   ├── activation-codes/
│       │   │   └── index.blade.php         # Pusat Manajemen Kode Aktivasi Lisensi
│       │   ├── dashboard.blade.php         # Cockpit Dashboard Admin
│       │   ├── radar.blade.php             # WordPress Connection Radar
│       │   ├── logs.blade.php              # Sistem Log Terpadu & Error Inspector
│       │   ├── content-tracking.blade.php  # Tracking Konten & Ekspor XLSX/CSV
│       │   └── users/
│       │       └── index.blade.php         # Halaman Manajemen Akun User & Intip Situs WP
│       ├── articles/
│       │   ├── create.blade.php            # Form AI Content (Target WP & Blogger, Kategori Tree)
│       │   ├── edit.blade.php              # Edit artikel tunggal & audit Yoast live
│       │   ├── index.blade.php             # Tabel artikel (Filter WP & Blogger)
│       │   └── multi-preview.blade.php     # Multi-tab preview & opsi publikasi
│       ├── dashboard.blade.php             # Dashboard utama
│       ├── layouts/                        # App, Sidebar (Model B), Navigation, Topbar
│       ├── mass-publish/                   # Tampilan Mass Publish (WP & Blogger)
│       ├── profile/                        # Halaman Profil Modern
│       │   ├── edit.blade.php              # Tata letak Split 2-Kolom & Ringkasan Aset
│       │   └── partials/
│       │       ├── update-profile-information-form.blade.php # Form Identitas & Email
│       │       └── update-password-form.blade.php            # Form Password dengan Eye-Toggle
│       ├── seo/                            # Tampilan Portal SEO Klien BSW
│       │   ├── traffic.blade.php           # Performa Trafik, Chart.js & AJAX Instant Switch
│       │   ├── keywords.blade.php          # Pelacak Keyword & Peringkat Google
│       │   ├── reports.blade.php           # Pusat Laporan Bulanan Satu Klik
│       │   └── reports/
│       │       └── pdf-template.blade.php  # Template Cetak PDF Resmi Agensi BSW
│       └── wordpress-sites/                # Manajemen situs WP & blog Blogger terpadu
├── routes/
│   └── web.php                             # Definisi seluruh rute sistem
└── tests/
    ├── Feature/                            # Feature Tests (ProfileTest, SeoPortalTest, dll)
    └── Unit/                               # Unit Logic Tests
```

---

## 9. 🧪 Pengujian & Verifikasi Kualitas (Quality Assurance)

Platform ini secara berkala diverifikasi menggunakan unit dan feature tests Laravel:

```bash
php artisan test
```

**Hasil Verifikasi Terakhir:**
- **Status:** `PASS`
- **Total Tests:** `108 passed`
- **Total Assertions:** `358 assertions`
- **Tingkat Kelulusan:** `100% Lulus`
- **Cakupan Pengujian Komprehensif:**
  - **Autentikasi Pengguna & Keamanan Profil (`ProfileTest`):**
    - Render antarmuka profil modern 2-kolom.
    - Pembaruan nama dan alamat email pengguna.
    - **Pencegahan Penghapusan Mandiri:** Pengguna biasa dicegah menghapus akun sendiri (`403 Forbidden`).
    - **Otoritas Penghapusan SuperAdmin:** Memverifikasi SuperAdmin dapat menghapus akun pengguna dengan *cascading deletion* bersih ke seluruh situs, blog, artikel, dan log aktivitas.
  - **Sistem Kode Aktivasi Lisensi (`ActivationCodeTest`):**
    - Pembuatan kode tunggal custom dan batch generator massal.
    - Penangguhan (*revoke*) dan pemulihan (*restore*) lisensi.
    - Penegakan kode lisensi saat pendaftaran akun baru & proteksi middleware `CheckActivation`.
    - Bypass otomatis untuk SuperAdmin.
  - **Manajemen Artikel & Publikasi Multi-Platform (`ArticleManagementTest`):**
    - Alur pembuatan artikel AI (single & multi-site).
    - Hapus massal (*Bulk Delete*) dengan proteksi otorisasi dan respon JSON AJAX.
    - Penanganan penguncian otomatis situs target dan halaman status publikasi.
  - **Integrasi Google Blogger / Blogspot (`BloggerIntegrationTest`):**
    - Otorisasi Google OAuth 2.0 callback dan pertukaran token.
    - Otomatisasi perpanjangan token yang kedaluwarsa (*token auto-refresh*).
    - Penarikan daftar blog dan publikasi postingan live via Blogger API v3.
  - **WordPress Connection Radar & Live Ping Asinkron (`AdminRadarAndLogsTest`):**
    - Single ping REST API instan dan bulk ping seluruh situs beranimasi.
    - Pengukuran latensi ms dan pencatatan status kesehatan koneksi.
  - **Sistem Log Audit & REST API Error Inspector (`AdminRadarAndLogsTest`):**
    - Pencatatan otomatis audit trail aktivitas pengguna.
    - Penangkapan error REST API WordPress dan penampil *Raw JSON Inspector*.
    - Pembersihan log kedaluwarsa.
  - **Tracking Konten Pengguna & Ekspor Data (`AdminContentTrackingTest`):**
    - Audit konten lintas author dan lintas website.
    - Filter real-time author, domain website, dan status publikasi.
    - Ekspor laporan tabel berformat (.XLSX) dengan PhpSpreadsheet dan ekspor CSV ringan.
  - **Portal SEO Klien BSW (`SeoPortalTest`):**
    - Multi-Site Client Switcher (F-01).
    - Sinkronisasi Live Artikel WordPress REST API & Yoast Metadata Cache dengan Pagination Loop (F-02).
    - Pelacak Kata Kunci Google, Posisi Ranking & Kalkulasi Delta Movement (F-03).
    - **Performa Trafik Organik & Instant AJAX Range Switch (F-04):** Respon JSON untuk pergantian rentang hari instan (bebas refresh), smart auto-sync dengan 15-minute cooldown cache, pelacakan harian vs bulanan.
    - Mesin Pelacak Riil Mandiri BSW Real-Time Tracker API & Script (F-04).
    - One-Click Official Agency PDF Generation via DomPDF & Ekspor CSV (F-05).
    - Google Search Console (GSC) Sync & Settings.
  - **Pustaka Media WordPress (`WordPressMediaLibraryTest`):**
    - Upload & sinkronisasi featured image asinkron via AJAX.
    - Injeksi otomatis tag gambar ke bawah tag H2 artikel.

---

## 10. 💡 Panduan Menjalankan Aplikasi

1. **Persyaratan Sistem:**
   - PHP >= 8.2 (ekstensi: `curl`, `mbstring`, `openssl`, `pdo`, `xml`)
   - Composer
   - Node.js & NPM
   - Database MySQL atau SQLite

2. **Langkah Instalasi:**
   ```bash
   # Masuk ke direktori proyek
   cd c:\Users\Rolast\Documents\Coding\wp_automation

   # Install dependensi PHP
   composer install

   # Install dependensi frontend
   npm install && npm run build

   # Buat file konfigurasi lingkungan (.env)
   copy .env.example .env
   php artisan key:generate

   # Jalankan migrasi database
   php artisan migrate

   # Jalankan development server
   php artisan serve
   ```

3. **Menghubungkan Situs WordPress:**
   - Masuk ke WordPress Dashboard target: **Pengguna** -> **Profil Anda**.
   - Gulir ke bawah ke bagian **Kata Sandi Aplikasi (Application Passwords)**.
   - Buat nama aplikasi baru (misal: `Gen-AutoPress`), lalu salin password yang dihasilkan.
   - Buka menu **WordPress Sites** di Gen-AutoPress, klik **Tambah Website**, lalu masukkan URL, Username, dan Application Password.
   - Klik **Uji Koneksi** untuk memastikan status aktif.

---

*Dokumen ini dibuat secara otomatis sebagai rekapan komprehensif atas seluruh arsitektur, fitur, dan pengembangan pada proyek **BSW GENERATOR**.*

