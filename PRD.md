# Gen-AutoPress — Product Requirements Document (PRD)

**Versi:** 1.0  
**Status:** Draft  
**Nama Produk:** Gen-AutoPress  
**Deskripsi:** AI WordPress Management & Automation Platform

---

## 1. Ringkasan Produk

Gen-AutoPress adalah platform manajemen dan otomasi WordPress berbasis AI yang membantu pengguna membuat artikel SEO, mengelola beberapa website WordPress, menerbitkan konten secara massal, memantau aktivitas publikasi, dan merencanakan perubahan tampilan website melalui perintah AI.

Produk ini berangkat dari kebutuhan untuk mengefisienkan pekerjaan SEO ketika artikel perlu dibuat dan diterbitkan ke beberapa website dalam waktu yang terbatas.

### 1.1 Tujuan Produk

- Mempercepat pembuatan artikel SEO menggunakan AI.
- Mengelola hingga 10 website WordPress dalam satu akun.
- Menerbitkan satu konten yang telah ditinjau ke beberapa website melalui satu proses.
- Menyediakan analitik aktivitas publikasi secara terpusat.
- Menyediakan AI UI Tools untuk membantu perubahan tampilan website dengan konfirmasi dan preview.
- Melindungi kredensial WordPress serta menerapkan hak akses minimum.

### 1.2 Prinsip Produk

- **Efisiensi:** kurangi pekerjaan berulang dalam pembuatan dan publikasi konten.
- **Kontrol pengguna:** artikel dan perubahan UI dapat ditinjau sebelum diterapkan.
- **Keamanan:** lindungi kredensial dan pisahkan hak akses antar pengguna.
- **Ketahanan proses:** kegagalan pada satu website tidak menghentikan publikasi ke website lain.
- **Pengembangan bertahap:** dahulukan fitur inti sebelum integrasi lanjutan.

---

## 2. Aktor dan Hak Akses

### 2.1 Guest

Guest dapat:
- Melihat landing page.
- Melihat informasi produk dan FAQ.
- Membuka halaman login dan registrasi.

Guest tidak dapat mengakses dashboard atau fitur internal tanpa login.

### 2.2 User

User dapat:
- Mengakses dashboard.
- Menghubungkan dan mengelola maksimal 10 website WordPress.
- Membuat dan mengedit artikel dengan bantuan AI.
- Membuat atau memilih gambar artikel.
- Memilih beberapa website untuk publikasi massal.
- Memilih mode draft, publikasi langsung, atau penjadwalan.
- Melihat status publikasi dan analitik internal.
- Menggunakan AI UI Tools untuk website yang dimilikinya atau yang memang menjadi hak aksesnya.

### 2.3 Admin

Admin dapat:
- Mengakses fitur User untuk website milik atau yang terhubung ke akun Admin sendiri.
- Mengakses panel administrasi.
- Memantau status akun pengguna.
- Melihat status koneksi website pengguna dan aktivitas platform.
- Melihat log dan metadata penggunaan yang diperlukan untuk operasional.

Admin **tidak boleh mengedit artikel, media, layout, atau pengaturan website WordPress milik pengguna lain**. Panel Admin hanya menyediakan pemantauan dan pengelolaan akun di sisi Gen-AutoPress sesuai izin yang ditetapkan.

---

## 3. Ruang Lingkup Produk

### 3.1 Ruang Lingkup MVP

MVP diprioritaskan untuk mencakup:
1. Autentikasi dan role Guest/User/Admin.
2. Dashboard dasar.
3. WordPress Manager dengan batas 10 website per User.
4. Validasi koneksi WordPress.
5. AI Content Generator dan editor artikel.
6. Integrasi image generation yang dikonfigurasi melalui API.
7. Publikasi satu konten ke beberapa website.
8. Status publikasi per website dan riwayat proses.
9. Analitik internal dasar.
10. Panel Admin untuk status akun, status koneksi, dan aktivitas.

### 3.2 Pengembangan Lanjutan

- Integrasi Google Search Console (GSC).
- AI UI Tools dengan preview dan persetujuan penerapan.
- Integrasi editor atau page builder WordPress tambahan.
- Model integrasi MCP untuk workflow AI yang lebih lanjut.
- Peningkatan antrean pekerjaan, monitoring, dan skalabilitas produksi.

---

## 4. Fitur dan Persyaratan Fungsional

### 4.1 Landing Page dan Autentikasi

**Deskripsi:** menyediakan halaman publik serta autentikasi pengguna.

Persyaratan:
- Guest dapat melihat informasi produk, manfaat, dan FAQ.
- Guest dapat membuka halaman login dan registrasi.
- Dashboard dan fitur internal wajib membutuhkan autentikasi.
- Sistem harus membatasi akses berdasarkan role dan status akun.

### 4.2 Dashboard

Dashboard menampilkan ringkasan seperti:
- Jumlah website WordPress terhubung.
- Jumlah artikel yang dibuat.
- Jumlah publikasi berhasil dan gagal.
- Aktivitas terbaru.
- Ringkasan status koneksi website.
- Statistik penggunaan AI yang tersedia.

Angka dan grafik harus bersumber dari data yang benar-benar dikumpulkan oleh sistem. Dashboard tidak boleh menampilkan data trafik atau peringkat pencarian seolah-olah tersedia jika belum ada integrasi sumber data yang sesuai.

### 4.3 WordPress Manager

User dapat menghubungkan website dengan memasukkan:
- Nama website.
- URL website.
- Username WordPress.
- Application Password WordPress.

Persyaratan:
- Maksimal 10 website aktif/terdaftar per User sesuai aturan produk.
- Sistem memvalidasi format URL dan koneksi HTTPS.
- Sistem menguji REST API serta autentikasi sebelum menandai koneksi aktif.
- Sistem menyimpan kredensial dalam bentuk terenkripsi.
- Kredensial tidak ditampilkan kembali secara utuh setelah disimpan.
- User dapat menguji ulang koneksi, memperbarui kredensial, dan memutus koneksi.
- Status koneksi ditampilkan, misalnya aktif, perlu diperiksa, atau tidak tersedia.
- Sistem harus memvalidasi URL tujuan dan melindungi backend dari SSRF, redirect berbahaya, serta akses ke alamat jaringan internal.

#### Pemeriksaan koneksi

Sistem dapat menggunakan endpoint autentikasi WordPress, misalnya:

`GET /wp-json/wp/v2/users/me?context=edit`

Interpretasi respons:
- `200 OK`: lanjutkan pemeriksaan identitas dan kemampuan akun.
- `401 Unauthorized`: autentikasi gagal atau kredensial tidak valid.
- `403 Forbidden`: akses ditolak atau izin tidak mencukupi.
- Timeout/kegagalan jaringan: tampilkan status gangguan dan sediakan opsi coba lagi.
- REST API tidak tersedia: tampilkan petunjuk pemeriksaan konfigurasi WordPress.

Pemeriksaan dilakukan saat website dihubungkan dan sebelum pekerjaan penting. Status koneksi dapat diperbarui secara berkala; sistem tidak perlu melakukan polling tanpa henti.

### 4.4 AI Content Generator

User dapat membuat artikel dengan memasukkan informasi seperti:
- Fokus keyword atau topik.
- Judul atau ide artikel.
- Panjang artikel.
- Gaya bahasa dan instruksi tambahan.
- Kategori dan tag.
- Provider/model AI yang tersedia.
- Informasi SEO tambahan bila diperlukan.

Hasil generasi dapat mencakup:
- Judul artikel.
- Slug.
- Meta description.
- Fokus keyword dan keyword pendukung.
- Isi artikel dengan struktur heading.
- FAQ jika sesuai.
- Rekomendasi kategori/tag.
- Instruksi atau prompt gambar artikel.

Persyaratan:
- User dapat meninjau dan mengedit hasil sebelum publikasi.
- Sistem menyimpan riwayat generasi dan status proses.
- Kegagalan provider ditangani dengan pesan yang jelas.
- Provider AI diintegrasikan melalui lapisan layanan agar dapat ditambah atau diganti tanpa merombak seluruh aplikasi.
- API key disimpan sebagai rahasia dan tidak dikirim ke frontend.

### 4.5 Image Generation

Tujuan fitur ini adalah menghasilkan gambar yang relevan dengan topik dan konteks artikel, bukan sekadar gambar generik.

Alur:
1. Sistem membaca judul, keyword, dan konteks artikel.
2. AI menyusun prompt visual yang sesuai.
3. Prompt dikirim ke provider image generation yang dikonfigurasi.
4. Sistem memvalidasi respons dan file gambar.
5. Gambar ditampilkan untuk ditinjau dan dapat digunakan sebagai featured image.
6. Saat publikasi, gambar diunggah ke media WordPress tujuan sesuai kebutuhan.

Persyaratan:
- Prioritaskan provider yang memiliki free tier atau kuota gratis dan kualitas yang memadai.
- Status free tier, limit, syarat penggunaan, dan ketersediaan API harus diverifikasi sebelum provider dipilih.
- Gratis tidak boleh dianggap berarti tanpa batas atau selalu tersedia.
- Sistem menyediakan retry dan fallback jika provider lain telah dikonfigurasi.
- Validasi MIME type, ukuran file, dimensi, dan keterbacaan file.
- Kegagalan gambar tidak boleh menyebabkan publikasi ke semua website berhenti tanpa alasan yang jelas.
- Penggunaan gambar harus mengikuti lisensi dan ketentuan provider.
- Token provider dikelola di konfigurasi rahasia backend.

### 4.6 Editor Artikel dan Publikasi Massal

**Konsep utama:** satu artikel menjadi konten sumber yang dapat ditinjau dan diedit, lalu diterbitkan ke beberapa website dengan isi identik.

Alur:
1. User menghasilkan artikel.
2. User meninjau dan mengedit artikel.
3. User memilih website tujuan.
4. User memilih mode publikasi.
5. User mengonfirmasi tindakan publikasi.
6. Sistem menjalankan pekerjaan publikasi untuk setiap website.
7. Sistem menyimpan hasil dan menampilkan status setiap website.

Mode publikasi:
- **Draft:** mengirim artikel sebagai draft ke WordPress.
- **Publikasi langsung:** menerbitkan artikel saat proses dijalankan.
- **Jadwalkan:** mengirim artikel dengan jadwal publikasi yang didukung WordPress.

Persyaratan:
- Satu konten sumber dapat memiliki banyak catatan publikasi.
- Setiap website memiliki ID post WordPress dan status sendiri.
- Kegagalan pada satu website tidak menghentikan pekerjaan untuk website lain.
- Sistem mencatat error yang aman untuk ditampilkan dan mendukung retry.
- Retry tidak boleh membuat duplikasi post tanpa disengaja; gunakan pencatatan idempotensi dan identitas pekerjaan.
- Status minimal: menunggu, diproses, berhasil, gagal, atau perlu dicoba ulang.
- User dapat melihat hasil per website.
- Sistem memeriksa koneksi dan kemampuan akun sebelum publikasi.
- Gambar dapat diunggah ke media library setiap website sebelum post dibuat atau diperbarui.
- Pengguna dapat meninjau konten dan tujuan publikasi sebelum satu klik publikasi massal.

**Catatan SEO:** publikasi artikel identik pada banyak domain dapat memunculkan persoalan konten duplikat atau persaingan ant halaman. Sistem tetap mendukung kebutuhan publikasi identik, tetapi sebaiknya menyediakan opsi edit per tujuan atau peringatan sebelum publikasi.

### 4.7 Analytics & Performance

#### Analitik internal untuk MVP

Data yang dapat dihitung tanpa integrasi eksternal:
- Jumlah artikel yang dihasilkan.
- Jumlah publikasi berhasil dan gagal.
- Aktivitas publikasi per website.
- Riwayat generasi AI.
- Status koneksi website.
- Aktivitas pengguna dan penggunaan fitur yang tercatat.

Batasan:
- Data internal tentang publikasi bukan data trafik pengunjung.
- Tanpa integrasi analitik eksternal, sistem tidak dapat mengklaim mengetahui page views, klik Google Search, impresi, CTR, atau posisi keyword.

#### Integrasi Google Search Console (pengembangan lanjutan)

Alur yang direncanakan:
1. User membuka pengaturan integrasi Google.
2. User menghubungkan akun melalui OAuth 2.0.
3. User memberikan izin yang diperlukan melalui halaman persetujuan Google.
4. Backend menyimpan token secara aman dan meminta data melalui Search Console API.
5. Sistem memvalidasi akses ke properti website.
6. Data yang diperoleh disimpan atau di-cache untuk dashboard.

Metrik yang dapat disajikan jika tersedia dari API:
- Klik.
- Impresi.
- CTR.
- Posisi rata-rata.
- Kueri pencarian dan halaman terkait.

OAuth 2.0 direkomendasikan agar pengguna tidak perlu menyalin token akses secara manual. Integrasi memerlukan konfigurasi Google Cloud, API yang aktif, izin OAuth yang sesuai, dan akses pengguna terhadap properti Search Console. Alternatif konfigurasi manual hanya untuk kebutuhan teknis khusus.

### 4.8 AI UI Tools

**Tujuan:** memungkinkan pengguna menyampaikan perubahan website melalui percakapan AI.

Contoh prompt:
- “Buat bagian hero lebih modern.”
- “Perbesar judul utama dan tambahkan tombol CTA.”
- “Ubah warna aksen menjadi teal.”
- “Atur ulang navigasi agar lebih mudah digunakan.”

Alur:
1. User memilih website yang akan diubah.
2. User menulis prompt dan mengirimkannya.
3. AI menganalisis permintaan dan menyusun daftar perubahan.
4. Sistem menampilkan rencana perubahan yang spesifik.
5. User mengonfirmasi atau membatalkan rencana.
6. Sistem membuat rancangan perubahan.
7. Preview ditampilkan di panel kanan.
8. User dapat menyetujui penerapan ke website atau membatalkannya.

Persyaratan:
- Panel percakapan berada di sisi kiri dan preview di sisi kanan pada layout desktop.
- Preview harus mencerminkan rancangan yang dibuat sistem, bukan hanya gambar dekoratif.
- Perubahan pada website asli tidak dilakukan sebelum persetujuan yang sesuai.
- Sistem mencatat perubahan, waktu, website target, status, dan hasil.
- Sediakan validasi dan mekanisme pemulihan jika perubahan gagal.
- Hak akses untuk mengubah tampilan harus dipisahkan dari hak akses publikasi artikel.

Batasan teknis:
- WordPress REST API tidak menyediakan mekanisme universal untuk mengubah setiap tema atau page builder.
- Implementasi perlu dimulai dari editor/format yang didukung, misalnya Gutenberg, kemudian menambahkan dukungan Elementor atau integrasi lainnya.
- Perubahan tema, plugin, kode, dan pengaturan sensitif membutuhkan penanganan serta izin yang lebih ketat.
- MCP dapat dipertimbangkan setelah integrasi inti, validasi, dan keamanan stabil.

### 4.9 Admin Panel

Admin panel mencakup:
- Daftar pengguna dan status akun.
- Status koneksi website yang terhubung.
- Aktivitas dan riwayat penggunaan platform yang relevan.
- Metadata penggunaan AI dan error operasional bila diperlukan.
- Pengelolaan status akun, misalnya aktif atau ditangguhkan, sesuai izin Admin.

Batasan:
- Admin tidak boleh melihat atau mengekspor Application Password dalam bentuk asli.
- Admin tidak boleh menggunakan koneksi pengguna untuk mengedit artikel, media, layout, atau pengaturan WordPress pengguna lain.
- Semua operasi harus divalidasi di backend, bukan hanya melalui penyembunyian tombol di frontend.
- Log tidak boleh memuat kredensial atau token rahasia.

---

## 5. Persyaratan Nonfungsional

### 5.1 Keamanan

- HTTPS wajib untuk komunikasi aplikasi dan koneksi WordPress.
- Gunakan Application Password, bukan password utama WordPress.
- Enkripsi kredensial WordPress sebelum disimpan ke database.
- Simpan `APP_KEY`, API key, dan rahasia lain di konfigurasi server yang aman.
- Jangan menyimpan kredensial per-website milik pengguna di `.env`; `.env` digunakan untuk rahasia tingkat aplikasi.
- Samarkan rahasia di log, error, dan respons API.
- Terapkan otorisasi berbasis role dan kepemilikan resource.
- Terapkan validasi URL, perlindungan SSRF, dan penanganan redirect yang aman.
- Sediakan penghapusan koneksi dan kredensial.
- Gunakan hak akses minimum di WordPress.

### 5.2 Keandalan

- Pekerjaan AI dan publikasi sebaiknya dijalankan melalui queue.
- Kegagalan satu target tidak boleh menggagalkan seluruh target lain.
- Retry harus dibatasi dan dicatat.
- Sistem harus menyimpan status proses agar pengguna dapat mengetahui hasilnya.
- Tangani timeout, limit provider, dan gangguan WordPress secara terkontrol.

### 5.3 Kinerja dan Skalabilitas

- Gunakan pagination untuk daftar artikel, website, dan log.
- Gunakan queue untuk proses yang memerlukan waktu.
- Gunakan cache untuk data dashboard yang sesuai.
- Database queue dapat digunakan pada MVP; Redis dapat dipertimbangkan untuk kebutuhan produksi yang lebih tinggi.
- Proses publikasi massal harus berjalan secara terpisah per website agar mudah dilacak.

### 5.4 Kemudahan Penggunaan

- Antarmuka responsif untuk desktop dan perangkat mobile.
- Status proses harus mudah dipahami.
- Tampilkan konfirmasi sebelum tindakan publikasi atau perubahan website yang berdampak.
- Berikan pesan error yang menjelaskan tindakan berikutnya tanpa membocorkan informasi sensitif.

---

## 6. Teknologi dan Arsitektur

### 6.1 Stack yang direncanakan

| Lapisan | Teknologi |
|---|---|
| Backend | Laravel 12, PHP |
| Frontend | Laravel Blade, Tailwind CSS, Alpine.js |
| UI | Flowbite, Lucide Icons |
| Grafik | ApexCharts |
| Database | MySQL |
| Database administration | phpMyAdmin |
| Autentikasi | Laravel Breeze atau starter kit yang kompatibel |
| Role dan permission | Spatie Laravel Permission |
| Activity log | Spatie Laravel Activitylog |
| Queue | Laravel Queue; database untuk MVP |
| Integrasi HTTP | Laravel HTTP Client |
| WordPress | WordPress REST API |
| AI teks | OpenAI GPT, Google Gemini, Groq/Llama, atau provider lain yang dikonfigurasi |
| AI gambar | Provider image generation yang memenuhi kebutuhan kualitas, API, dan kuota |
| Analytics eksternal | Google Search Console API, opsional |

Versi PHP dan seluruh dependensi harus diverifikasi kompatibilitasnya dengan versi Laravel yang dipilih pada saat implementasi.

### 6.2 Arsitektur tingkat tinggi

1. Browser berkomunikasi dengan aplikasi Laravel melalui HTTPS.
2. Laravel mengautentikasi pengguna dan memvalidasi izin.
3. Laravel mengakses MySQL untuk menyimpan data aplikasi.
4. Lapisan layanan AI berkomunikasi dengan provider teks dan gambar.
5. WordPress connector berkomunikasi dengan REST API setiap website.
6. Queue menjalankan generasi dan publikasi yang memerlukan waktu.
7. Hasil, status, dan log disimpan agar dashboard dapat menampilkan perkembangan proses.
8. Integrasi GSC menggunakan OAuth dan API Google jika fitur tersebut diaktifkan.

---

## 7. Rancangan Database Awal

Tabel utama yang direncanakan:

| Tabel | Fungsi |
|---|---|
| `users` | Akun pengguna |
| `roles` / `permissions` | Role dan izin melalui paket permission |
| `wordpress_sites` | Website terhubung dan kredensial terenkripsi |
| `articles` | Konten sumber yang dibuat di Gen-AutoPress |
| `article_publishes` | Hasil publikasi setiap artikel pada setiap website |
| `ai_generations` | Riwayat pembuatan konten dan gambar |
| `analytics` | Statistik internal atau data eksternal yang telah diambil |
| `activity_logs` | Catatan aktivitas |
| `ui_change_logs` | Riwayat rencana dan penerapan perubahan UI |
| `notifications` | Notifikasi proses |

Tabel pendukung Laravel seperti `jobs`, `failed_jobs`, `cache`, `sessions`, dan tabel autentikasi ditambahkan sesuai konfigurasi aplikasi.

### Relasi utama

- Satu User memiliki banyak `wordpress_sites`.
- Satu artikel sumber memiliki banyak `article_publishes`.
- Setiap `article_publishes` mengacu pada satu website tujuan.
- Setiap website memiliki status koneksi dan metadata integrasi sendiri.
- Log aktivitas terkait dengan aktor dan resource yang relevan.

Detail kolom, indeks, foreign key, strategi penghapusan, dan enkripsi ditetapkan pada rancangan database sebelum implementasi.

---

## 8. Alur Pengguna Utama

### 8.1 Membuat dan menerbitkan artikel

1. User login.
2. User memastikan website WordPress sudah terhubung.
3. User membuka AI Content Generator.
4. User memasukkan keyword dan instruksi artikel.
5. Sistem menghasilkan artikel dan prompt gambar.
6. Sistem menghasilkan atau mengambil gambar menggunakan provider yang tersedia.
7. User mengedit dan meninjau hasil.
8. User memilih satu atau beberapa website tujuan.
9. User memilih draft, publikasi langsung, atau jadwal.
10. User mengonfirmasi publikasi.
11. Sistem membuat pekerjaan terpisah untuk setiap website.
12. Dashboard menampilkan status akhir setiap publikasi.

### 8.2 Mengubah tampilan dengan AI UI Tools

1. User memilih website target.
2. User menulis prompt.
3. AI menyusun rencana perubahan.
4. User mengonfirmasi rencana.
5. Sistem menyiapkan rancangan dan preview.
6. User memeriksa preview di panel kanan.
7. User menerapkan atau membatalkan perubahan.
8. Sistem mencatat hasilnya.

---

## 9. Kriteria Penerimaan MVP

MVP dinyatakan memenuhi persyaratan dasar apabila:

- [ ] Guest hanya dapat mengakses halaman publik.
- [ ] User dapat login dan mengelola website WordPress.
- [ ] Batas maksimal 10 website diterapkan di backend.
- [ ] Kredensial WordPress disimpan secara terenkripsi.
- [ ] Status koneksi dan error autentikasi ditampilkan dengan jelas.
- [ ] User dapat menghasilkan dan mengedit artikel AI.
- [ ] Sistem dapat menghasilkan gambar melalui provider yang telah dikonfigurasi dan memvalidasi file hasilnya.
- [ ] User dapat memilih beberapa website dan menerbitkan konten yang sama melalui satu proses.
- [ ] Kegagalan satu website tidak menghentikan publikasi ke website lain.
- [ ] Status publikasi dapat dilihat per website.
- [ ] Analitik internal dihitung dari data yang benar-benar dicatat sistem.
- [ ] Admin dapat memantau akun, koneksi, dan aktivitas pengguna.
- [ ] Admin tidak dapat mengedit konten website milik pengguna lain.
- [ ] Semua pemeriksaan hak akses penting dilakukan di backend.

AI UI Tools dan Google Search Console dapat diperlakukan sebagai fase lanjutan jika belum termasuk dalam batas waktu MVP.

---

## 10. Roadmap Pengembangan

### Fase 1 — Fondasi
- Setup Laravel dan MySQL.
- Autentikasi.
- Role dan permission.
- Layout dashboard.
- Struktur database dasar.

### Fase 2 — WordPress Manager
- Tambah, uji, dan hapus koneksi website.
- Enkripsi kredensial.
- Batas 10 website per User.
- Validasi URL dan perlindungan SSRF.

### Fase 3 — AI Content Generator
- Integrasi provider AI teks.
- Form prompt dan editor artikel.
- Penyimpanan artikel dan riwayat generasi.

### Fase 4 — Image Generation dan Mass Publishing
- Evaluasi provider gambar.
- Validasi dan penyimpanan gambar.
- Publikasi multi-website.
- Status per website, retry, dan pencatatan error.

### Fase 5 — Analytics dan Admin
- Analitik internal.
- Log aktivitas.
- Pemantauan status koneksi.
- Pengelolaan status akun.

### Fase 6 — AI UI Tools
- Prompt dan analisis perubahan.
- Konfirmasi.
- Preview di panel kanan.
- Integrasi editor yang didukung.
- Persetujuan penerapan dan pencatatan perubahan.

### Fase 7 — Integrasi Lanjutan
- Google Search Console melalui OAuth.
- Dukungan page builder tambahan.
- MCP dan workflow AI tingkat lanjut.
- Optimasi queue, monitoring, dan hosting produksi.

---

## 11. Risiko dan Mitigasi

| Risiko | Mitigasi |
|---|---|
| Kuota API gambar gratis habis atau berubah | Evaluasi provider, tampilkan status kuota jika tersedia, dan siapkan fallback |
| Artikel gagal diterbitkan ke sebagian website | Proses terpisah per target, status rinci, dan retry |
| Duplikasi artikel akibat retry | Idempotensi dan pencatatan ID post WordPress |
| Kredensial WordPress bocor | Enkripsi, HTTPS, penyamaran log, dan pencabutan akses |
| Website target berbahaya atau mengarah ke jaringan internal | Validasi URL, pemeriksaan IP, dan perlindungan SSRF |
| Admin mengakses website pengguna lain | Otorisasi resource di backend dan larangan penggunaan kredensial lintas pengguna |
| Perubahan AI merusak layout | Preview, persetujuan eksplisit, pencatatan perubahan, dan mekanisme pemulihan |
| Data analitik internal disalahartikan sebagai trafik | Label dan definisi metrik yang jelas |
| Konten identik di banyak domain berdampak pada SEO | Peringatan dan opsi penyesuaian konten sebelum publikasi |

---

## 12. Keputusan yang Masih Perlu Ditetapkan

Sebelum implementasi penuh, beberapa hal perlu diputuskan berdasarkan pengujian dan kebutuhan operasional:

1. Provider image generation gratis yang akan digunakan, berdasarkan kuota, kualitas, lisensi, dan ketersediaan API.
2. Provider AI teks yang menjadi default serta aturan fallback.
3. Apakah kategori, tag, dan metadata SEO perlu dipetakan berbeda untuk setiap website tujuan.
4. Format dan editor WordPress yang didukung pada versi awal AI UI Tools.
5. Strategi backup dan pemulihan perubahan layout.
6. Kebijakan retensi data artikel, log, dan kredensial yang sudah dicabut.
7. Spesifikasi hosting dan kebutuhan queue untuk produksi.

---

## 13. Definisi Keberhasilan Produk

Gen-AutoPress berhasil mencapai tujuan MVP apabila pengguna dapat menghubungkan beberapa website WordPress secara aman, menghasilkan satu artikel dengan bantuan AI, meninjau dan menyesuaikannya, lalu menerbitkan artikel tersebut ke beberapa website dalam satu proses serta memantau hasil setiap publikasi dari dashboard.

Fitur analitik eksternal dan AI UI Tools dikembangkan setelah alur inti stabil, dengan keamanan, transparansi status, dan kontrol pengguna sebagai persyaratan utama.
