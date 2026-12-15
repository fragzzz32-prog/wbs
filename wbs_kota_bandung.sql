-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for wbs_kota_bandung
CREATE DATABASE IF NOT EXISTS `wbs_kota_bandung` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `wbs_kota_bandung`;

-- Dumping structure for table wbs_kota_bandung.contact_messages
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subjek` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wbs_kota_bandung.contact_messages: ~0 rows (approximately)
INSERT INTO `contact_messages` (`id`, `nama`, `email`, `subjek`, `pesan`, `is_read`, `created_at`) VALUES
	(1, 'Rendra Wijaya', 'rendra.w@example.com', 'Konsultasi Bukti Laporan', 'Selamat pagi Admin WBS, apakah rekaman suara format mp3 bisa dimasukkan ke dalam file zip saat melampirkan bukti?', 0, '2026-12-14 06:42:30');

-- Dumping structure for table wbs_kota_bandung.faqs
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pertanyaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wbs_kota_bandung.faqs: ~4 rows (approximately)
INSERT INTO `faqs` (`id`, `pertanyaan`, `jawaban`, `urutan`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Apa itu Whistle Blowing System (WBS) Pemerintah Kota Bandung?', 'Whistle Blowing System (WBS) adalah saluran resmi yang dikelola oleh Inspektorat Daerah Kota Bandung bagi masyarakat maupun ASN untuk melaporkan dugaan tindak pidana korupsi, pungutan liar, gratifikasi, penyalahgunaan wewenang, serta pelanggaran disiplin ASN di lingkungan Pemerintah Kota Bandung.', 1, 1, '2026-12-14 06:42:29', '2026-12-14 06:42:29'),
	(2, 'Apa perbedaan pelaporan melalui WBS dengan SP4N-LAPOR?', 'WBS dikhususkan untuk pengaduan yang berkadar pengawasan (korupsi, pungli, suap/gratifikasi, penyalahgunaan wewenang, pelanggaran etik/disiplin ASN). Sedangkan keluhan layanan publik umum, infrastruktur jalan rusak, administrasi kependudukan, atau aspirasi non-pengawasan disampaikan melalui SP4N-LAPOR.', 2, 1, '2026-12-14 06:42:29', '2026-12-14 06:42:29'),
	(3, 'Apakah identitas pelapor dijamin kerahasiaannya?', 'Ya. Pemerintah Kota Bandung menjamin kerahasiaan identitas pelapor sesuai peraturan perundang-undangan. Identitas pelapor tidak akan dipublikasikan maupun diberitahukan kepada pihak terlapor.', 3, 1, '2026-12-14 06:42:29', '2026-12-14 06:42:29'),
	(4, 'Bagaimana cara memantau perkembangan laporan yang sudah dikirim?', 'Setelah mengirimkan laporan, Anda akan mendapatkan Kode Tiket unik. Gunakan kode tiket tersebut pada menu Lihat Laporan di halaman beranda untuk memantau status terkini dan catatan tindak lanjut.', 4, 1, '2026-12-14 06:42:29', '2026-12-14 06:42:29');

-- Dumping structure for table wbs_kota_bandung.message_templates
CREATE TABLE IF NOT EXISTS `message_templates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `status_key` enum('terkirim','diperiksa','diterima_admin','ditolak_admin','diterima_inspektur','ditolak_inspektur') COLLATE utf8mb4_unicode_ci NOT NULL,
  `label_status` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_subject` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_body` text COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Mendukung placeholder: {nama_pelapor}, {ticket_code}, {topik}, {catatan}',
  `status_display_message` text COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Pesan yang tampil di halaman publik Lihat Laporan',
  `updated_by` bigint unsigned DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `message_templates_status_key_unique` (`status_key`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wbs_kota_bandung.message_templates: ~6 rows (approximately)
INSERT INTO `message_templates` (`id`, `status_key`, `label_status`, `email_subject`, `email_body`, `status_display_message`, `updated_by`, `updated_at`) VALUES
	(1, 'terkirim', 'Terkirim', '[WBS Kota Bandung] Konfirmasi Penerimaan Laporan #{ticket_code}', 'Yth. {nama_pelapor},\n\nTerima kasih telah berpartisipasi menjaga integritas Pemerintah Kota Bandung. Laporan Anda dengan nomor tiket {ticket_code} telah berhasil kami terima dan masuk ke antrean verifikasi awal.\n\nSimpan nomor tiket Anda untuk memantau perkembangan laporan melalui portal WBS Kota Bandung.', 'Laporan Anda telah berhasil dikirim dan tercatat dalam sistem. Menunggu proses pemeriksaan awal oleh Tim Verifikator.', 1, '2026-12-14 06:42:30'),
	(2, 'diperiksa', 'Diperiksa', '[WBS Kota Bandung] Laporan #{ticket_code} Sedang Diperiksa', 'Yth. {nama_pelapor},\n\nLaporan Anda dengan nomor tiket {ticket_code} saat ini sedang dalam tahap pemeriksaan kelengkapan informasi (4W+1H) dan bukti pendukung oleh Tim Admin Verifikator Inspektorat Daerah Kota Bandung.', 'Laporan Anda sedang diperiksa kelengkapan data dan bukti pendukungnya oleh Tim Verifikator.', 1, '2026-12-14 06:42:30'),
	(3, 'diterima_admin', 'Diterima (Diteruskan ke Inspektur)', '[WBS Kota Bandung] Laporan #{ticket_code} Diteruskan ke Inspektur', 'Yth. {nama_pelapor},\n\nLaporan Anda dengan nomor tiket {ticket_code} telah memenuhi kriteria pengawasan dan resmi diteruskan kepada Inspektur Daerah Kota Bandung untuk proses penelaahan lebih lanjut.', 'Laporan telah lolos verifikasi awal dan diteruskan kepada Inspektur Daerah Kota Bandung untuk ditelaah.', 1, '2026-12-14 06:42:30'),
	(4, 'ditolak_admin', 'Ditolak (Verifikasi Awal)', '[WBS Kota Bandung] Pemberitahuan Status Laporan #{ticket_code}', 'Yth. {nama_pelapor},\n\nBerdasarkan hasil pemeriksaan awal terhadap laporan nomor tiket {ticket_code}, laporan belum dapat diteruskan karena tidak memenuhi kriteria pelaporan berkadar pengawasan atau kurangnya bukti awal.\n\nCatatan: {catatan}\n\nApabila laporan berkaitan dengan keluhan layanan publik umum, silakan sampaikan melalui kanal SP4N-LAPOR.', 'Laporan tidak dapat diteruskan ke tahap penelaahan Inspektur. Silakan periksa catatan verifikator atau gunakan SP4N-LAPOR untuk aduan layanan publik.', 1, '2026-12-14 06:42:30'),
	(5, 'diterima_inspektur', 'Diterima Inspektur (Tindak Lanjut)', '[WBS Kota Bandung] Laporan #{ticket_code} Disetujui untuk Tindak Lanjut Pengawasan', 'Yth. {nama_pelapor},\n\nInspektur Daerah Kota Bandung telah menyetujui laporan dengan nomor tiket {ticket_code} untuk ditindaklanjuti sesuai prosedur pengawasan internal yang berlaku. Kerahasiaan identitas Anda tetap kami jaga sepenuhnya.', 'Laporan telah diterima oleh Inspektur Daerah Kota Bandung dan sedang dalam proses tindak lanjut pengawasan/audit.', 1, '2026-12-14 06:42:30'),
	(6, 'ditolak_inspektur', 'Ditolak Inspektur', '[WBS Kota Bandung] Hasil Penelaahan Laporan #{ticket_code}', 'Yth. {nama_pelapor},\n\nSetelah dilakukan penelaahan mendalam oleh Inspektur Daerah Kota Bandung terhadap laporan nomor tiket {ticket_code}, laporan dinyatakan belum dapat ditindaklanjuti ke tahap pemeriksaan khusus.\n\nCatatan: {catatan}', 'Berdasarkan hasil penelaahan Inspektur Daerah Kota Bandung, laporan dinyatakan selesai dan tidak dapat ditindaklanjuti lebih lanjut.', 1, '2026-12-14 06:42:30');

-- Dumping structure for table wbs_kota_bandung.opds
CREATE TABLE IF NOT EXISTS `opds` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_opd` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_opd` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `singkatan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `opds_kode_opd_unique` (`kode_opd`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wbs_kota_bandung.opds: ~10 rows (approximately)
INSERT INTO `opds` (`id`, `kode_opd`, `nama_opd`, `singkatan`, `alamat`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'OPD-001', 'Inspektorat Daerah Kota Bandung', 'Inspektorat', 'Jl. Tera No. 20, Braga, Kec. Sumur Bandung, Kota Bandung', 1, '2026-12-14 06:42:25', '2026-12-14 06:42:25'),
	(2, 'OPD-002', 'Dinas Komunikasi dan Informatika Kota Bandung', 'Diskominfo', 'Jl. Wastukencana No. 2, Babakan Ciamis, Kec. Sumur Bandung, Kota Bandung', 1, '2026-12-14 06:42:25', '2026-12-14 06:42:25'),
	(3, 'OPD-003', 'Dinas Perhubungan Kota Bandung', 'Dishub', 'Jl. Pendamping Stadion Gelora Bandung Lautan Api, Gedebage, Kota Bandung', 1, '2026-12-14 06:42:25', '2026-12-14 06:42:25'),
	(4, 'OPD-004', 'Dinas Kependudukan dan Pencatatan Sipil Kota Bandung', 'Disdukcapil', 'Jl. Ambon No. 1B, Citarum, Kec. Bandung Wetan, Kota Bandung', 1, '2026-12-14 06:42:25', '2026-12-14 06:42:25'),
	(5, 'OPD-005', 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu Kota Bandung', 'DPMPTSP', 'Jl. Cianjur No. 34, Kacapiring, Kec. Batununggal, Kota Bandung', 1, '2026-12-14 06:42:25', '2026-12-14 06:42:25'),
	(6, 'OPD-006', 'Dinas Kesehatan Kota Bandung', 'Dinkes', 'Jl. Supratman No. 73, Cihapit, Kec. Bandung Wetan, Kota Bandung', 1, '2026-12-14 06:42:25', '2026-12-14 06:42:25'),
	(7, 'OPD-007', 'Dinas Pendidikan Kota Bandung', 'Disdik', 'Jl. Jenderal Ahmad Yani No. 239, Merdeka, Kec. Sumur Bandung, Kota Bandung', 1, '2026-12-14 06:42:25', '2026-12-14 06:42:25'),
	(8, 'OPD-008', 'Dinas Sumber Daya Air dan Bina Marga Kota Bandung', 'DSDABM', 'Jl. Cianjur No. 34, Kacapiring, Kec. Batununggal, Kota Bandung', 1, '2026-12-14 06:42:25', '2026-12-14 06:42:25'),
	(9, 'LOC-20F100', 'Loket Layanan Publik - Loket A', NULL, NULL, 1, '2026-12-14 19:01:36', '2026-12-14 19:01:36'),
	(10, 'LOC-182832', 'Loket Layanan Publik - adfasdfasdf', NULL, NULL, 1, '2026-12-14 19:10:52', '2026-12-14 19:10:52');

-- Dumping structure for table wbs_kota_bandung.reports
CREATE TABLE IF NOT EXISTS `reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ticket_code` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Kode tiket unik untuk pelacakan di halaman Lihat Laporan',
  `topic_id` bigint unsigned NOT NULL,
  `opd_id` bigint unsigned NOT NULL COMMENT 'Tempat Kejadian (OPD)',
  `tanggal_kejadian` date NOT NULL,
  `uraian_kejadian` text COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Uraian kronologi 4W+1H',
  `jumlah_rupiah` decimal(18,2) DEFAULT '0.00',
  `lainnya_barang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Contoh: Bingkisan, hadiah, fasilitas, atau tanda -',
  `pelapor_nama` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pelapor_alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `pelapor_phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pelapor_email` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_agreed` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Persetujuan pernyataan kebenaran laporan',
  `status` enum('terkirim','diperiksa','diterima','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'terkirim',
  `current_stage` enum('admin','inspektur','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin' COMMENT 'Menentukan apakah laporan sudah diteruskan ke Inspektur',
  `admin_decision_by` bigint unsigned DEFAULT NULL,
  `admin_decision_at` timestamp NULL DEFAULT NULL,
  `admin_note` text COLLATE utf8mb4_unicode_ci,
  `inspektur_decision_by` bigint unsigned DEFAULT NULL,
  `inspektur_decision_at` timestamp NULL DEFAULT NULL,
  `inspektur_note` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reports_ticket_code_unique` (`ticket_code`),
  KEY `reports_topic_id_foreign` (`topic_id`),
  KEY `reports_opd_id_foreign` (`opd_id`),
  KEY `reports_status_index` (`status`),
  KEY `reports_admin_decision_by_foreign` (`admin_decision_by`),
  KEY `reports_inspektur_decision_by_foreign` (`inspektur_decision_by`),
  CONSTRAINT `reports_admin_decision_by_foreign` FOREIGN KEY (`admin_decision_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reports_inspektur_decision_by_foreign` FOREIGN KEY (`inspektur_decision_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reports_opd_id_foreign` FOREIGN KEY (`opd_id`) REFERENCES `opds` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `reports_topic_id_foreign` FOREIGN KEY (`topic_id`) REFERENCES `report_topics` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wbs_kota_bandung.reports: ~7 rows (approximately)
INSERT INTO `reports` (`id`, `ticket_code`, `topic_id`, `opd_id`, `tanggal_kejadian`, `uraian_kejadian`, `jumlah_rupiah`, `lainnya_barang`, `pelapor_nama`, `pelapor_alamat`, `pelapor_phone`, `pelapor_email`, `is_agreed`, `status`, `current_stage`, `admin_decision_by`, `admin_decision_at`, `admin_note`, `inspektur_decision_by`, `inspektur_decision_at`, `inspektur_note`, `ip_address`, `created_at`, `updated_at`) VALUES
	(1, 'WBS-2026-82DCCE4D', 2, 5, '2026-11-28', 'Oknum petugas loket verifikasi berkas perizinan meminta biaya percepatan penerbitan rekomendasi teknis sebesar Rp 1.500.000 di luar tarif resmi retribusi yang berlaku pada pukul 14.30 WIB di ruang pelayanan lantai 2.', 1500000.00, '-', 'Andi Pratama', 'Jl. Antapani Lama No. 45, Kota Bandung', '081321445566', 'andi.pratama@example.com', 1, 'diterima', 'inspektur', 2, '2026-12-01 02:15:00', 'Kelengkapan 4W+1H dan bukti tangkapan layar percakapan valid. Diteruskan ke Inspektur.', 4, '2026-12-03 07:20:00', 'Disetujui untuk dibentuk tim audit investigasi khusus.', '103.147.10.22', '2026-11-30 09:10:00', '2026-12-14 06:42:27'),
	(2, 'WBS-2026-94FA110B', 3, 8, '2026-12-02', 'Dugaan penerimaan parsel mewah dan voucher menginap hotel bintang 5 dari salah satu penyedia jasa konstruksi pemenang tender paket pemeliharaan drainase sebelum proses serah terima pekerjaan (PHO).', 0.00, '2 Paket Parsel Premium & Voucher Hotel 2 Malam', 'Rina Kartika', 'Jl. Buah Batu No. 112, Kota Bandung', '085722908811', 'rina.kartika@example.com', 1, 'diterima', 'inspektur', 2, '2026-12-04 03:30:00', 'Data terlapor dan foto dokumentasi penyerahan bingkisan lengkap. Diteruskan ke Inspektur.', NULL, NULL, NULL, '182.1.44.90', '2026-12-03 04:05:00', '2026-12-14 06:42:27'),
	(3, 'WBS-2026-31BC78E2', 4, 3, '2026-12-05', 'Penggunaan kendaraan dinas operasional berpelat merah di luar jam kerja dan hari libur untuk keperluan wisata keluarga ke luar kota.', 0.00, 'Kendaraan Dinas Roda 4', 'Budi Santoso', 'Jl. Kopo Permai Blok C No. 8, Bandung', '081214889900', 'budi.santoso@example.com', 1, 'diperiksa', 'admin', 3, '2026-12-08 01:45:00', 'Sedang dilakukan verifikasi nomor polisi kendaraan dinas dan jadwal tugas.', NULL, NULL, NULL, '114.124.210.5', '2026-12-07 12:22:00', '2026-12-14 06:42:27'),
	(5, 'WBS-2026-55AC19F3', 1, 7, '2026-12-12', 'Dugaan penggelembungan harga (mark-up) pengadaan perangkat TIK penunjang laboratorium komputer sekolah yang tidak sesuai spesifikasi kontrak.', 45000000.00, '-', 'Fajar Nugraha', 'Jl. Cibiru Hilir No. 19, Kota Bandung', '082115678923', 'fajar.nugraha@example.com', 1, 'diperiksa', 'admin', 1, '2026-12-14 17:36:30', 'sedang dalam pemeriksaan', NULL, NULL, NULL, '103.28.114.88', '2026-12-13 13:15:00', '2026-12-14 17:36:30'),
	(8, 'WBS-2026-3A0BC4A1', 9, 4, '2026-12-15', 'adfasfasdfasdfasdf', 123213.00, 'dsfsdfsdfsdfsdfs', 'adsfasdfasdfadfaf', 'adsfadfadfadf', '123123123123', 'okiwijaya2@gmail.com', 1, 'terkirim', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, '127.0.0.1', '2026-12-14 18:01:15', '2026-12-14 18:01:15'),
	(9, 'WBS-2026-F75E885F', 10, 9, '2026-12-10', 'Kronologi Kejadian 4W+1H', 12312123.00, 'adfafadsf', 'adsfasdfasdfadfaf', 'Jalan Babakan Ciamis', '123123123132', 'okiwijaya2@gmail.com', 1, 'terkirim', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, '127.0.0.1', '2026-12-14 19:01:36', '2026-12-14 19:01:36'),
	(10, 'WBS-2026-CE51F73C', 11, 10, '2026-12-18', 'adfadfasdfasdfasdfasdfa', 12312312.00, '123123123', 'asdfafdasdfa', 'adfasdfasdf', '1231231231', 'okiwijaya2@gmail.com', 1, 'diterima', 'selesai', 1, '2026-12-14 19:34:57', NULL, 4, '2026-12-14 19:36:45', NULL, '127.0.0.1', '2026-12-14 19:10:52', '2026-12-14 19:36:45');

-- Dumping structure for table wbs_kota_bandung.report_attachments
CREATE TABLE IF NOT EXISTS `report_attachments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `report_id` bigint unsigned NOT NULL,
  `nama_dokumen` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_extension` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size_kb` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `report_attachments_report_id_foreign` (`report_id`),
  CONSTRAINT `report_attachments_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wbs_kota_bandung.report_attachments: ~7 rows (approximately)
INSERT INTO `report_attachments` (`id`, `report_id`, `nama_dokumen`, `file_path`, `file_extension`, `file_size_kb`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Screenshot Percakapan WhatsApp Permintaan Biaya', 'uploads/wbs/2026/11/bukti_chat_82DCCE4D.jpg', 'jpg', 845, '2026-12-14 06:42:28', '2026-12-14 06:42:28'),
	(2, 1, 'Bukti Transfer Rekening', 'uploads/wbs/2026/11/bukti_transfer_82DCCE4D.pdf', 'pdf', 1240, '2026-12-14 06:42:28', '2026-12-14 06:42:28'),
	(3, 2, 'Foto Penyerahan Parsel & Voucher', 'uploads/wbs/2026/12/foto_gratifikasi_94FA110B.zip', 'zip', 4520, '2026-12-14 06:42:28', '2026-12-14 06:42:28'),
	(4, 3, 'Foto Mobil Dinas di Area Wisata', 'uploads/wbs/2026/12/foto_randis_31BC78E2.png', 'png', 1650, '2026-12-14 06:42:28', '2026-12-14 06:42:28'),
	(5, 5, 'Dokumen Perbandingan Harga & Spesifikasi', 'uploads/wbs/2026/12/rab_perbandingan_55AC19F3.xlsx', 'xlsx', 620, '2026-12-14 06:42:28', '2026-12-14 06:42:28'),
	(6, 9, 'aadfasdfasdf', 'wbs/WBS-2026-F75E885F/3l02bl3U8BbRZ0zcPCQlQd9I3EjzflvckxERDSRk.png', 'png', 156, '2026-12-14 19:01:37', '2026-12-14 19:01:37'),
	(7, 10, 'adfasdfa', 'wbs/WBS-2026-CE51F73C/Cy2840drHlu98ApyFOBkTHd1fTBLHcLDgcB1WvQX.png', 'png', 156, '2026-12-14 19:10:52', '2026-12-14 19:10:52');

-- Dumping structure for table wbs_kota_bandung.report_histories
CREATE TABLE IF NOT EXISTS `report_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `report_id` bigint unsigned NOT NULL,
  `actor_id` bigint unsigned DEFAULT NULL COMMENT 'NULL jika aksi oleh pelapor publik',
  `actor_role` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Pelapor, Admin, Superadmin, Inspektur',
  `status` enum('terkirim','diperiksa','diterima','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL,
  `stage` enum('admin','inspektur','selesai') COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `report_histories_report_id_foreign` (`report_id`),
  CONSTRAINT `report_histories_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wbs_kota_bandung.report_histories: ~14 rows (approximately)
INSERT INTO `report_histories` (`id`, `report_id`, `actor_id`, `actor_role`, `status`, `stage`, `catatan`, `created_at`) VALUES
	(1, 1, NULL, 'Pelapor', 'terkirim', 'admin', 'Laporan berhasil dikirim oleh pelapor melalui portal WBS Kota Bandung.', '2026-11-30 09:10:00'),
	(2, 1, 2, 'Admin', 'diperiksa', 'admin', 'Laporan sedang diperiksa kelengkapan dan kriteria pengawasannya oleh tim verifikator.', '2026-12-01 01:00:00'),
	(3, 1, 2, 'Admin', 'diterima', 'inspektur', 'Laporan memenuhi syarat dan diteruskan ke Inspektur Daerah untuk penelaahan lanjut.', '2026-12-01 02:15:00'),
	(4, 1, 4, 'Inspektur', 'diterima', 'selesai', 'Laporan diterima oleh Inspektur dan dijadwalkan untuk audit investigasi.', '2026-12-03 07:20:00'),
	(5, 2, NULL, 'Pelapor', 'terkirim', 'admin', 'Laporan berhasil dikirim oleh pelapor.', '2026-12-03 04:05:00'),
	(6, 2, 2, 'Admin', 'diterima', 'inspektur', 'Laporan diterima Admin dan diteruskan ke meja Inspektur.', '2026-12-04 03:30:00'),
	(7, 3, NULL, 'Pelapor', 'terkirim', 'admin', 'Laporan berhasil dikirim oleh pelapor.', '2026-12-07 12:22:00'),
	(8, 3, 3, 'Admin', 'diperiksa', 'admin', 'Sedang dilakukan pengecekan administratif dan bukti awal.', '2026-12-08 01:45:00'),
	(11, 5, NULL, 'Pelapor', 'terkirim', 'admin', 'Laporan berhasil dikirim oleh pelapor.', '2026-12-13 13:15:00'),
	(12, 5, 1, 'Superadmin', 'diperiksa', 'admin', 'sedang dalam pemeriksaan', '2026-12-14 17:36:31'),
	(13, 8, NULL, 'Pelapor', 'terkirim', 'admin', 'Laporan berhasil dikirim oleh pelapor.', '2026-12-14 18:01:15'),
	(14, 9, NULL, 'Pelapor', 'terkirim', 'admin', 'Laporan berhasil dikirim oleh pelapor.', '2026-12-14 19:01:37'),
	(15, 10, NULL, 'Pelapor', 'terkirim', 'admin', 'Laporan berhasil dikirim oleh pelapor.', '2026-12-14 19:10:52'),
	(16, 10, 1, 'Superadmin', 'diperiksa', 'admin', 'Status diperbarui menjadi diperiksa', '2026-12-14 19:15:37'),
	(17, 10, 1, 'Superadmin', 'diterima', 'inspektur', 'Status diperbarui menjadi diterima', '2026-12-14 19:34:59'),
	(18, 10, 4, 'Inspektur', 'diterima', 'selesai', 'Status diperbarui menjadi diterima', '2026-12-14 19:36:45');

-- Dumping structure for table wbs_kota_bandung.report_parties
CREATE TABLE IF NOT EXISTS `report_parties` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `report_id` bigint unsigned NOT NULL,
  `nama_terlapor` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT '-',
  `jabatan` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT '-',
  `unit_kerja` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `report_parties_report_id_foreign` (`report_id`),
  CONSTRAINT `report_parties_report_id_foreign` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wbs_kota_bandung.report_parties: ~8 rows (approximately)
INSERT INTO `report_parties` (`id`, `report_id`, `nama_terlapor`, `nip`, `jabatan`, `unit_kerja`, `created_at`, `updated_at`) VALUES
	(1, 1, 'H. Suryana', '198203152009011005', 'Analis Kebijakan Muda', 'Bidang Pelayanan Perizinan Teknis - DPMPTSP', '2026-12-14 06:42:27', '2026-12-14 06:42:27'),
	(2, 2, 'Ir. Bambang Hermanto', '197906112006041009', 'Pejabat Pembuat Komitmen (PPK)', 'Bidang Drainase - DSDABM', '2026-12-14 06:42:27', '2026-12-14 06:42:27'),
	(3, 2, 'Rizki Maulana, S.T.', '-', 'Staf Teknis Pengawas Lapangan', 'Bidang Drainase - DSDABM', '2026-12-14 06:42:27', '2026-12-14 06:42:27'),
	(4, 3, 'Agus Setiawan', '-', 'Kepala Subbagian Umum', 'Sekretariat Dishub Kota Bandung', '2026-12-14 06:42:27', '2026-12-14 06:42:27'),
	(6, 5, 'Drs. Wahyu Hidayat', '197610102003121004', 'Pejabat Pengadaan Barang/Jasa', 'Bidang Pembinaan SMP - Disdik', '2026-12-14 06:42:27', '2026-12-14 06:42:27'),
	(7, 8, 'asdfasdf', 'dasfasdfasd', 'aadsfasdfasdfa', 'adfadfafasdf', '2026-12-14 18:01:15', '2026-12-14 18:01:15'),
	(8, 9, 'tes', '1989123123asdfasdf', 'adfadfadf', 'adfadfasdfadsf', '2026-12-14 19:01:36', '2026-12-14 19:01:36'),
	(9, 10, 'adfasdf', '123123123', 'adfadfa', 'asdfasdfa', '2026-12-14 19:10:52', '2026-12-14 19:10:52');

-- Dumping structure for table wbs_kota_bandung.report_topics
CREATE TABLE IF NOT EXISTS `report_topics` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_topik` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wbs_kota_bandung.report_topics: ~9 rows (approximately)
INSERT INTO `report_topics` (`id`, `nama_topik`, `deskripsi`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Tindak Pidana Korupsi', 'Perbuatan melawan hukum yang merugikan keuangan daerah atau perekonomian negara.', 1, '2026-12-14 06:42:26', '2026-12-14 06:42:26'),
	(2, 'Pungutan Liar (Pungli)', 'Pengenaan biaya tidak resmi di luar ketentuan peraturan perundang-undangan.', 1, '2026-12-14 06:42:26', '2026-12-14 06:42:26'),
	(3, 'Gratifikasi & Suap', 'Pemberian dalam bentuk uang, barang, rabat, komisi, atau fasilitas terkait jabatan.', 1, '2026-12-14 06:42:26', '2026-12-14 06:42:26'),
	(4, 'Penyalahgunaan Wewenang', 'Tindakan pejabat/pegawai melampaui batas kewenangan untuk kepentingan pribadi atau golongan.', 1, '2026-12-14 06:42:26', '2026-12-14 06:42:26'),
	(5, 'Pelanggaran Disiplin & Kode Etik ASN', 'Pelanggaran kewajiban dan larangan pegawai ASN sesuai peraturan disiplin PNS/PPPK.', 1, '2026-12-14 06:42:26', '2026-12-14 06:42:26'),
	(6, 'Benturan Kepentingan (Conflict of Interest)', 'Situasi di mana penyelenggara negara memiliki kepentingan pribadi yang memengaruhi objektivitas.', 1, '2026-12-14 06:42:26', '2026-12-14 06:42:26'),
	(9, 'adfadsfasdfadf', NULL, 1, '2026-12-14 18:01:15', '2026-12-14 18:01:15'),
	(10, 'adfadfadfasdfasdfa', NULL, 1, '2026-12-14 19:01:36', '2026-12-14 19:01:36'),
	(11, 'dsafasdfasdfa', NULL, 1, '2026-12-14 19:10:52', '2026-12-14 19:10:52');

-- Dumping structure for table wbs_kota_bandung.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Superadmin, Admin, Inspektur',
  `slug` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Superadmin dapat menonaktifkan role Admin',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wbs_kota_bandung.roles: ~3 rows (approximately)
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Superadmin', 'superadmin', 'Hak akses tertinggi untuk mengakses seluruh fitur termasuk menonaktifkan role Admin.', 1, '2026-12-14 06:42:25', '2026-12-14 06:42:25'),
	(2, 'Admin', 'admin', 'Mengelola verifikasi awal laporan, konten, master OPD, pengguna, dan template pesan.', 1, '2026-12-14 06:42:25', '2026-12-14 06:42:25'),
	(3, 'Inspektur', 'inspektur', 'Menelaah dan mengambil keputusan akhir (Diterima/Ditolak) atas laporan yang telah diteruskan Admin.', 1, '2026-12-14 06:42:25', '2026-12-14 06:42:25');

-- Dumping structure for table wbs_kota_bandung.site_contacts
CREATE TABLE IF NOT EXISTS `site_contacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_opd` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_telepon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_operasional` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wbs_kota_bandung.site_contacts: ~0 rows (approximately)
INSERT INTO `site_contacts` (`id`, `nama_opd`, `alamat`, `email`, `nomor_telepon`, `jam_operasional`, `updated_at`) VALUES
	(1, 'Inspektorat Daerah Kota Bandung', 'Jl. Tera No. 20, Kel. Braga, Kec. Sumur Bandung, Kota Bandung, Jawa Barat 40111', 'inspektorat@bandung.go.id', '(022) 4203121', 'Senin - Jumat, 08.00 - 16.00 WIB', '2026-12-14 06:42:29');

-- Dumping structure for table wbs_kota_bandung.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint unsigned NOT NULL,
  `opd_id` bigint unsigned DEFAULT NULL,
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Default bcrypt hash for: password123',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  KEY `users_opd_id_foreign` (`opd_id`),
  CONSTRAINT `users_opd_id_foreign` FOREIGN KEY (`opd_id`) REFERENCES `opds` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wbs_kota_bandung.users: ~4 rows (approximately)
INSERT INTO `users` (`id`, `role_id`, `opd_id`, `nip`, `name`, `email`, `phone`, `password`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, '198504122010011001', 'Raden Hendra Kusuma, S.Kom., M.T.', 'superadmin.wbs@bandung.go.id', '081220001001', '$2y$12$Bbf9wieaaTDE39e9Evv.PuOdP3jJmH3sLZqlLlsgbLimm8W4ts.Qq', 1, NULL, '2026-12-14 06:42:26', '2026-12-14 00:04:07'),
	(2, 2, 1, '199008172015032004', 'Siti Rahmawati, S.E.', 'admin.wbs@bandung.go.id', '081220001002', '$2y$12$Bbf9wieaaTDE39e9Evv.PuOdP3jJmH3sLZqlLlsgbLimm8W4ts.Qq', 1, NULL, '2026-12-14 06:42:26', '2026-12-14 00:04:07'),
	(3, 2, 1, '199211052019021008', 'Dedi Suryadi, S.H.', 'verifikator2.wbs@bandung.go.id', '081220001003', '$2y$12$Bbf9wieaaTDE39e9Evv.PuOdP3jJmH3sLZqlLlsgbLimm8W4ts.Qq', 1, NULL, '2026-12-14 06:42:26', '2026-12-14 00:04:07'),
	(4, 3, 1, '197802202005011002', 'Drs. H. Ahmad Fauzi, M.Si.', 'inspektur@bandung.go.id', '081220001004', '$2y$12$Bbf9wieaaTDE39e9Evv.PuOdP3jJmH3sLZqlLlsgbLimm8W4ts.Qq', 1, NULL, '2026-12-14 06:42:26', '2026-12-14 00:04:07');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
