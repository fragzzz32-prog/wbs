# Product Requirements Document (PRD)

**Nama Produk:** Whistle Blowing System (WBS) Pemerintah Kota Bandung\
**Pengelola Sistem:** Inspektorat Daerah Kota Bandung\
**Versi Dokumen:** 1.0\
**Tanggal:** 14 Desember 2026\
**Tech Stack:** Laravel 11 (PHP 8.2+), MySQL 8.0+, Blade / Tailwind CSS (Flat Design Palet Pemkot Bandung: Biru `#005596`, Hijau `#008542`, Kuning `#FDB813`)

---

## 1. Latar Belakang & Tujuan Produk

Membangun portal pengaduan pelanggaran berkadar pengawasan di lingkungan Pemerintah Kota Bandung yang dikelola oleh Inspektorat Daerah Kota Bandung. Sistem ini dirancang untuk:

1. Menyediakan saluran pelaporan dugaan pelanggaran berkadar pengawasan (tindak pidana korupsi, pungutan liar, gratifikasi/suap, penyalahgunaan wewenang, pelanggaran disiplin/kode etik ASN, dan benturan kepentingan) dengan jaminan kerahasiaan identitas pelapor.
2. Melakukan pemilahan (*triage*) sejak halaman awal agar laporan non-pengawasan atau keluhan layanan publik umum diarahkan secara jelas ke kanal **SP4N-LAPOR** (`lapor.go.id`).
3. Meminimalkan risiko **surat kaleng** (laporan fiktif/fitnah tanpa bukti awal) melalui pakta pernyataan persetujuan, panduan unsur `4W+1H`, lampiran bukti pendukung, serta komunikasi dua arah berbasis kode tiket.
4. Menyediakan alur kerja verifikasi dan penelaahan berjenjang antara **Admin Verifikator** dan **Inspektur**.

---

## 2. Pengguna & Matriks Hak Akses (Role-Based Access Control / RBAC)

### 2.1 Definisi Peran (Role)

* **Pelapor (Publik / Tanpa Login):** Masyarakat umum maupun ASN Pemerintah Kota Bandung yang menyampaikan dugaan pelanggaran dan memantau status laporan menggunakan kode tiket.
* **Superadmin:** Pemegang hak akses tertinggi sistem yang dapat mengakses seluruh fitur, mengelola data master, memproses laporan, serta memiliki wewenang eksklusif untuk **mengaktifkan atau menonaktifkan role Admin**.
* **Admin:** Tim verifikator Inspektorat Daerah yang bertugas melakukan pemeriksaan awal laporan, mengelola konten (FAQ & Kontak), mengelola template pesan (Email & Status), mengelola Master OPD, dan mengelola pengguna.
* **Inspektur:** Pimpinan pengawas yang menelaah dan memberikan keputusan akhir (**Diterima** atau **Ditolak**) khusus atas laporan yang telah lolos verifikasi dan diteruskan oleh Admin/Superadmin.

### 2.2 Matriks Hak Akses

| Modul / Fitur | Pelapor (Publik) | Inspektur | Admin | Superadmin |
| :--- | :---: | :---: | :---: | :---: |
| Beranda, Edukasi & Triage SP4N-LAPOR | Ya | \- | \- | \- |
| Form Laporkan Dugaan (6-Step Wizard) | Ya | \- | \- | \- |
| Lihat Laporan (Lacak Kode Tiket) | Ya | \- | \- | \- |
| Form Hubungi Kami | Ya | \- | \- | \- |
| Dashboard Statistik Laporan | \- | \- | Ya | Ya |
| Daftar Laporan (Lihat Detail & Lampiran) | \- | Ya *(Hanya yang Diterima Admin)* | Ya *(Semua Laporan)* | Ya *(Semua Laporan)* |
| Aksi Status: Terkirim / Diperiksa / Diterima / Ditolak | \- | \- | Ya | Ya |
| Aksi Status Akhir: Diterima / Ditolak | \- | Ya | \- | \- |
| Manajemen Konten (FAQ & Kontak OPD) | \- | \- | Ya | Ya |
| Manajemen Pesan (Template Email & Status) | \- | \- | Ya | Ya |
| Master OPD | \- | \- | Ya | Ya |
| Manajemen Pengguna (Kelola User) | \- | \- | Ya | Ya |
| Manajemen Role (Nonaktifkan Role Admin) | \- | \- | \- | Ya |

---

## 3. Spesifikasi Fungsional — Halaman Publik

### 3.1 Navigasi & Hero Section

* **Navbar:** Logo WBS Kota Bandung (Inspektorat Daerah), menu navigasi:
  * *Beranda*
  * *Cara Membuat Laporan*
  * *Kriteria Laporan*
  * *Laporkan Dugaan*
  * *Lihat Laporan*
  * *FAQ*
  * *Hubungi Kami*
* **Hero Section Statis (Tanpa Carousel/Slide):**
  * Headline utama menegaskan identitas sistem sebagai saluran pelaporan dugaan pelanggaran berkadar pengawasan di lingkungan Pemerintah Kota Bandung.
  * Tombol aksi utama (*Primary CTA*): **Laporkan Dugaan** (warna biru solid `#005596`, tanpa gradien).
  * Tombol aksi sekunder (*Secondary CTA*): **Cek Tiket Laporan**.
  * Tautan pengalihan informatif di bawah tombol: *"Bukan laporan pengawasan? Silakan ajukan ke SP4N-LAPOR →"*.
* **Scope Triage Strip (Klarifikasi Ruang Lingkup):**
  * Kolom Kiri (**Berkadar Pengawasan - WBS**): Menjelaskan cakupan pelaporan (korupsi, pungli, gratifikasi, penyalahgunaan wewenang, disiplin & kode etik ASN).
  * Kolom Kanan (**Non-Pengawasan / Layanan Publik - SP4N-LAPOR**): Menjelaskan aduan layanan publik umum dan tombol eksternal berwarna hijau solid (`#008542`) menuju `https://www.lapor.go.id/`.

### 3.2 Cara Membuat Laporan & Kriteria Laporan

* **Cara Membuat Laporan (3 Langkah):**
  1. **Laporan (Pelapor):** Mengisi formulir 4W+1H dan menyertakan bukti pendukung awal.
  2. **Laporan Diterima (Inspektorat):** Pemeriksaan awal oleh Admin dan penelaahan lanjut oleh Inspektur.
  3. **Lihat Laporan (Pelapor):** Pelapor memantau perkembangan status laporan secara berkala menggunakan nomor tiket.
* **Kriteria Laporan (4W+1H):**
  * **WHAT:** Perbuatan berindikasi pelanggaran yang diketahui.
  * **WHO:** Pihak-pihak yang terlibat dan bertanggung jawab.
  * **WHERE:** Tempat/unit kerja/OPD terjadinya perbuatan.
  * **WHEN:** Waktu (hari, tanggal, jam) kejadian berlangsung.
  * **HOW:** Kronologi dan modus bagaimana perbuatan dilakukan.

### 3.3 Formulir "Laporkan Dugaan" (6-Step Wizard)

Menggunakan desain panel kiri biru solid (*Laporkan Dugaan*) dan indikator tahapan (*stepper*) 6 langkah di sisi kanan:

1. **Langkah 1 — Persetujuan:**
   * Menampilkan naskah pernyataan bahwa pelapor memberikan keterangan sebenar-benarnya tanpa tekanan, tanpa niat menipu/fitnah, dan bersedia berkomunikasi dengan tim pengelola jika diperlukan.
   * Wajib mencentang kotak *"Saya mengerti dan setuju dengan penjelasan di atas"* agar tombol **Buat Laporan** aktif.
2. **Langkah 2 — Detail Informasi:**
   * `Topik Laporan *` *(Dropdown wajib dari tabel `report_topics`)*
   * `Tanggal Kejadian *` *(Date picker wajib)*
   * `Tempat Kejadian *` *(Dropdown wajib dari tabel `opds`)*
   * `Uraian Kejadian (4W+1H) *` *(Textarea wajib)*
   * `Jumlah Rupiah` *(Opsional, input numerik berawalan `Rp.`)*
   * `Lainnya` *(Opsional, keterangan barang/bingkisan/fasilitas atau diisi `-`)*
3. **Langkah 3 — Pihak Terlapor:**
   * Input dinamis (*repeater* dengan tombol tambah `+` dan hapus `x`) berisi:
     * `Nama *` *(Wajib)*
     * `NIP` *(Opsional, diisi `-` jika tidak diketahui)*
     * `Jabatan` *(Opsional, diisi `-` jika tidak diketahui)*
     * `Unit Kerja *` *(Wajib)*
4. **Langkah 4 — Lampiran:**
   * Input dinamis (*repeater* tombol `+`) berisi `Nama Dokumen` dan `Berkas Dokumen`.
   * Validasi file: `.zip`, `.rar`, `.doc`, `.docx`, `.pdf`, `.xls`, `.xlsx`, `.jpg`, `.png` dengan ukuran maksimal **10 MB** per berkas.
5. **Langkah 5 — Pelapor:**
   * `Nama *` *(Wajib, dirahasiakan oleh sistem)*
   * `Alamat *` *(Wajib)*
   * `No. Handphone *` *(Wajib)*
   * `Email` *(Opsional, digunakan untuk menerima notifikasi otomatis perubahan status)*
   * Verifikasi keamanan **Google reCAPTCHA** (*I'm not a robot*).
6. **Langkah 6 — Selesai:**
   * Menampilkan ringkasan konfirmasi pengiriman, **Kode Laporan / Tiket Unik** (contoh: `WBS-2026-82DCCE4D`), status awal `TERKIRIM`, dan tautan menuju halaman **Lihat Laporan**.

### 3.4 Lihat Laporan (Tracking Tiket), FAQ, dan Hubungi Kami

* **Lihat Laporan:**
  * Form pencarian berdasarkan **Nomor Tiket**.
  * Menampilkan status terkini, deskripsi status (diambil dari `message_templates.status_display_message`), catatan verifikator/inspektur (jika ada), dan linimasa (*timeline*) riwayat proses (`report_histories`).
  * Identitas pelapor maupun nama petugas internal tidak ditampilkan pada halaman publik.
* **FAQ:** Daftar pertanyaan dan jawaban dalam format *accordion* yang dikelola dari panel Admin.
* **Hubungi Kami:** Menampilkan detail identitas pengelola (Nama OPD, Alamat, Email, Nomor Telepon dari tabel `site_contacts`) serta formulir pengiriman pesan pertanyaan publik (`Nama`, `Email`, `Pesan`) yang tersimpan ke tabel `contact_messages`.

---

## 4. Spesifikasi Fungsional — Panel Internal (Backoffice)

### 4.1 Dashboard

* Kartu ringkasan statistik jumlah laporan berdasarkan status:
  * **Total Laporan Masuk**
  * **Terkirim**
  * **Diperiksa**
  * **Diterima**
  * **Ditolak**
* Visualisasi grafik laporan berdasarkan bulan dan distribusi per OPD/Topik.

### 4.2 Daftar Laporan & Alur Status (Workflow Engine)

* **Daftar Laporan:** Tabel berisi Nomor Tiket, Tanggal Lapor, Topik, OPD Terlapor, Status Terkini, Tahap Proses (`admin`, `inspektur`, `selesai`), dan tombol **Detail / Aksi**.
* **Detail Laporan:** Menampilkan seluruh data 4W+1H, daftar pihak terlapor, pratinjau/unduh lampiran bukti, data pelapor (hanya dapat diakses pengguna terautentikasi sesuai hak akses), serta log riwayat status.
* **Aturan Aksi Status pada Role Superadmin & Admin:**
  * `Terkirim`: Status bawaan saat laporan masuk.
  * `Diperiksa`: Admin menandai laporan sedang diverifikasi kelengkapan informasi dan buktinya.
  * `Diterima`: Laporan dinyatakan memenuhi syarat pengawasan; sistem mengubah `current_stage` menjadi `inspektur` sehingga laporan otomatis muncul di daftar kerja **Inspektur**.
  * `Ditolak`: Laporan ditolak di tahap verifikasi awal; sistem mengubah `current_stage` menjadi `selesai` dan laporan **tidak diteruskan** ke role Inspektur.
* **Aturan Aksi Status pada Role Inspektur:**
  * Daftar laporan yang tampil pada akun Inspektur terfilter otomatis hanya untuk laporan dengan `current_stage = 'inspektur'` (telah berstatus `Diterima` oleh Admin).
  * Pilihan aksi pada menu **Aksi**:
    * `Diterima`: Laporan disetujui untuk tindak lanjut audit/investigasi (`current_stage` menjadi `selesai`).
    * `Ditolak`: Laporan ditutup berdasarkan hasil penelaahan Inspektur (`current_stage` menjadi `selesai`).
* **Otomatisasi Log & Notifikasi:** Setiap perubahan status wajib menyimpan catatan tindak lanjut ke `report_histories` dan mengirim email pemberitahuan otomatis ke `pelapor_email` (jika diisi) menggunakan template yang sesuai.

### 4.3 Manajemen Konten

* **FAQ:** Tambah, ubah, atur urutan tampil, aktif/nonaktifkan, dan hapus item FAQ (`faqs`).
* **Kontak:** Mengatur informasi profil kontak resmi (`Nama OPD`, `Alamat`, `Email`, `Nomor Telepon`, `Jam Operasional`) yang ditampilkan pada bagian bawah halaman publik (`site_contacts`).

### 4.4 Manajemen Pesan

* **Email:** Mengatur `Subjek Email` dan `Isi Email` otomatis untuk masing-masing titik status (`terkirim`, `diperiksa`, `diterima_admin`, `ditolak_admin`, `diterima_inspektur`, `ditolak_inspektur`) dengan dukungan variabel dinamis: `{nama_pelapor}`, `{ticket_code}`, `{topik}`, dan `{catatan}`.
* **Status:** Mengatur teks penjelasan publik (`status_display_message`) yang tampil kepada pelapor saat memeriksa tiket pada fitur **Lihat Laporan**.

### 4.5 Master OPD

* Mengelola daftar Perangkat Daerah di lingkungan Pemerintah Kota Bandung (`kode_opd`, `nama_opd`, `singkatan`, `alamat`, `is_active`) yang menjadi sumber pilihan pada dropdown *Tempat Kejadian* di form pengaduan.

### 4.6 Manajemen Pengguna

* **User:** Mengelola akun pengguna internal (`NIP`, `Nama`, `Email`, `No. HP`, `OPD`, `Role`, `Password`, `Status Aktif`).
* **Role:** Menampilkan daftar role (`Superadmin`, `Admin`, `Inspektur`). Khusus pengguna dengan role **Superadmin** memiliki kontrol untuk **menonaktifkan/mengaktifkan role Admin** (baik pada level role secara global melalui `roles.is_active` maupun per akun admin melalui `users.is_active`). Jika role Admin dinonaktifkan, pengguna ber-role Admin tidak dapat login atau mengakses panel internal hingga diaktifkan kembali oleh Superadmin.

---

## 5. Spesifikasi Teknis & Keamanan

### 5.1 Arsitektur Database

Mengacu pada skema `wbs_kota_bandung.sql` yang terdiri dari 12 tabel:

1. `roles` & `users` (Autentikasi dan kontrol RBAC)
2. `opds` & `report_topics` (Data master referensi formulir)
3. `reports`, `report_parties`, `report_attachments`, & `report_histories` (Transaksi laporan dan jejak audit)
4. `faqs`, `site_contacts`, `contact_messages`, & `message_templates` (Konten publik dan konfigurasi pesan)

### 5.2 Keamanan Aplikasi

* **Anti-Spam & Anti-Surat Kaleng:** Proteksi Google reCAPTCHA v2/v3, *rate limiting* pengiriman form (`throttle:5,1`), serta validasi MIME-type dan ukuran unggahan berkas di sisi server (`storage/app/private/wbs`).
* **Perlindungan Berkas Lampiran:** Berkas bukti pelapor disimpan di direktori privat (tidak langsung di `public/`) dan hanya dapat diunduh melalui *controller* terproteksi *middleware* autentikasi internal.
* **Proteksi CSRF & XSS:** Menggunakan token `@csrf` bawaan Laravel serta *auto-escaping* Blade (`{{ }}`) pada seluruh tampilan input pengguna.