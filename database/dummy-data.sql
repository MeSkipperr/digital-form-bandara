-- ============================================================
-- Dummy data Digital Form Bandara
-- PERHATIAN: mengimpor file ini menghapus seluruh isi tabel di bawah.
-- template_form mengikuti 5 gambar di storage/app/public/template-form/
--
-- Akun login (kolom `id` = username, semua akun aktif):
--
--   Username  | Password | Peran   | Nama
--   GEDE-001  | password | admin   | Gede Utami
--   NAND-001  | password | admin   | Nanda Lestari
--   RINA-001  | password | admin   | Rina Sudarsana
--   AGUS-001  | password | petugas | Agus Wibowo
--   BAYU-001  | password | petugas | Bayu Sudarsana
--   CITR-001  | password | petugas | Citra Utami
--   DEWI-001  | password | petugas | Dewi Lestari
--   EKO-001   | password | petugas | Eko Sudarsana
--   HEND-001  | password | petugas | Hendra Wibowo
--   INDA-001  | password | petugas | Indah Wirawan
--   KADE-001  | password | petugas | Kadek Nugroho
--   PUTU-001  | password | petugas | Putu Setiawan
--   WAYA-001  | password | petugas | Wayan Wirawan
--
-- Hash dibuat dengan HASH_PASSWORD_KEY kosong. Jika key itu diisi di .env, akun di atas tidak bisa login.
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+08:00';
SET FOREIGN_KEY_CHECKS = 0;

TRUNCATE TABLE `riwayat_pengecekan`;
TRUNCATE TABLE `form_alat`;
TRUNCATE TABLE `tugas`;
TRUNCATE TABLE `alat`;
TRUNCATE TABLE `template_form`;
TRUNCATE TABLE `pengguna`;
TRUNCATE TABLE `kategori_alat`;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Tabel: kategori_alat (4 baris)
-- ------------------------------------------------------------
INSERT INTO `kategori_alat` (`id`, `nama`) VALUES
(1, 'X-Ray'),
(2, 'ETD'),
(3, 'HHMD'),
(4, 'WTMD');

-- ------------------------------------------------------------
-- Tabel: template_form (5 baris)
-- ------------------------------------------------------------
INSERT INTO `template_form` (`id`, `id_kategori_alat`, `path_gambar`, `nama`) VALUES
(1, 1, 'template-form/xray-stp-atas-bawah.jpeg', 'Form Pengecekan X-Ray STP Atas Bawah'),
(2, 1, 'template-form/xray-stp-samping.jpeg', 'Form Pengecekan X-Ray STP Samping'),
(3, 2, 'template-form/ETD.jpeg', 'Form Pengecekan ETD'),
(4, 3, 'template-form/HHMD.jpeg', 'Form Pengecekan HHMD'),
(5, 4, 'template-form/WTMD.jpeg', 'Form Pengecekan WTMD');

-- ------------------------------------------------------------
-- Tabel: tugas (83 baris)
-- ------------------------------------------------------------
-- Form Pengecekan X-Ray STP Atas Bawah (36 tugas)
INSERT INTO `tugas` (`id`, `id_template_form`, `nama`) VALUES
(1, 1, 'Test 1A: Kawat 24 AWG terlihat'),
(2, 1, 'Test 1B: Kawat 30 AWG terlihat'),
(3, 1, 'Test 1C: Kawat 32 AWG terlihat'),
(4, 1, 'Test 1D: Kawat 36 AWG terlihat'),
(5, 1, 'Test 2A: Kawat 24 AWG di balik aluminium 4,7 mm'),
(6, 1, 'Test 2A: Kawat 24 AWG di balik aluminium 7,9 mm'),
(7, 1, 'Test 2A: Kawat 24 AWG di balik aluminium 11,1 mm'),
(8, 1, 'Test 2B: Kawat 30 AWG di balik aluminium 4,7 mm'),
(9, 1, 'Test 2B: Kawat 30 AWG di balik aluminium 7,9 mm'),
(10, 1, 'Test 2B: Kawat 30 AWG di balik aluminium 11,1 mm'),
(11, 1, 'Test 2C: Kawat 32 AWG di balik aluminium 4,7 mm'),
(12, 1, 'Test 2C: Kawat 32 AWG di balik aluminium 7,9 mm'),
(13, 1, 'Test 2C: Kawat 32 AWG di balik aluminium 11,1 mm'),
(14, 1, 'Test 2D: Kawat 36 AWG di balik aluminium 4,7 mm'),
(15, 1, 'Test 2D: Kawat 36 AWG di balik aluminium 7,9 mm'),
(16, 1, 'Test 2D: Kawat 36 AWG di balik aluminium 11,1 mm'),
(17, 1, 'Test 3: Sampel uji terlihat'),
(18, 1, 'Test 4: Warna garam sesuai (anorganik)'),
(19, 1, 'Test 4: Warna garam dan gula berbeda'),
(20, 1, 'Test 4: Warna gula sesuai (organik)'),
(21, 1, 'Test 5: Celah horizontal 1,5 mm terlihat'),
(22, 1, 'Test 5: Celah horizontal 2,0 mm terlihat'),
(23, 1, 'Test 5: Celah vertikal 1,5 mm terlihat'),
(24, 1, 'Test 5: Celah vertikal 1,0 mm terlihat'),
(25, 1, 'Test 5: Celah vertikal 2,0 mm terlihat'),
(26, 1, 'Test 6A: Baja 0,05 mm terlihat'),
(27, 1, 'Test 6B: Baja 0,10 mm terlihat'),
(28, 1, 'Test 7A: Timbal terlihat di balik baja 14 mm'),
(29, 1, 'Test 7B: Timbal terlihat di balik baja 16 mm'),
(30, 1, 'Test 7C: Timbal terlihat di balik baja 18 mm'),
(31, 1, 'Test 7D: Timbal terlihat di balik baja 20 mm'),
(32, 1, 'Test 7E: Timbal terlihat di balik baja 22 mm'),
(33, 1, 'Test 7F: Timbal terlihat di balik baja 24 mm'),
(34, 1, 'Test 7G: Timbal terlihat di balik baja 26 mm'),
(35, 1, 'Test 7H: Timbal terlihat di balik baja 28 mm'),
(36, 1, 'Test 7I: Timbal terlihat di balik baja 30 mm');
-- Form Pengecekan X-Ray STP Samping (36 tugas)
INSERT INTO `tugas` (`id`, `id_template_form`, `nama`) VALUES
(37, 2, 'Test 1A: Kawat 24 AWG terlihat'),
(38, 2, 'Test 1B: Kawat 30 AWG terlihat'),
(39, 2, 'Test 1C: Kawat 32 AWG terlihat'),
(40, 2, 'Test 1D: Kawat 36 AWG terlihat'),
(41, 2, 'Test 2A: Kawat 24 AWG di balik aluminium 4,7 mm'),
(42, 2, 'Test 2A: Kawat 24 AWG di balik aluminium 7,9 mm'),
(43, 2, 'Test 2A: Kawat 24 AWG di balik aluminium 11,1 mm'),
(44, 2, 'Test 2B: Kawat 30 AWG di balik aluminium 4,7 mm'),
(45, 2, 'Test 2B: Kawat 30 AWG di balik aluminium 7,9 mm'),
(46, 2, 'Test 2B: Kawat 30 AWG di balik aluminium 11,1 mm'),
(47, 2, 'Test 2C: Kawat 32 AWG di balik aluminium 4,7 mm'),
(48, 2, 'Test 2C: Kawat 32 AWG di balik aluminium 7,9 mm'),
(49, 2, 'Test 2C: Kawat 32 AWG di balik aluminium 11,1 mm'),
(50, 2, 'Test 2D: Kawat 36 AWG di balik aluminium 4,7 mm'),
(51, 2, 'Test 2D: Kawat 36 AWG di balik aluminium 7,9 mm'),
(52, 2, 'Test 2D: Kawat 36 AWG di balik aluminium 11,1 mm'),
(53, 2, 'Test 3: Sampel uji terlihat'),
(54, 2, 'Test 4: Warna garam sesuai (anorganik)'),
(55, 2, 'Test 4: Warna garam dan gula berbeda'),
(56, 2, 'Test 4: Warna gula sesuai (organik)'),
(57, 2, 'Test 5: Celah horizontal 1,5 mm terlihat'),
(58, 2, 'Test 5: Celah horizontal 2,0 mm terlihat'),
(59, 2, 'Test 5: Celah vertikal 1,5 mm terlihat'),
(60, 2, 'Test 5: Celah vertikal 1,0 mm terlihat'),
(61, 2, 'Test 5: Celah vertikal 2,0 mm terlihat'),
(62, 2, 'Test 6A: Baja 0,05 mm terlihat'),
(63, 2, 'Test 6B: Baja 0,10 mm terlihat'),
(64, 2, 'Test 7A: Timbal terlihat di balik baja 14 mm'),
(65, 2, 'Test 7B: Timbal terlihat di balik baja 16 mm'),
(66, 2, 'Test 7C: Timbal terlihat di balik baja 18 mm'),
(67, 2, 'Test 7D: Timbal terlihat di balik baja 20 mm'),
(68, 2, 'Test 7E: Timbal terlihat di balik baja 22 mm'),
(69, 2, 'Test 7F: Timbal terlihat di balik baja 24 mm'),
(70, 2, 'Test 7G: Timbal terlihat di balik baja 26 mm'),
(71, 2, 'Test 7H: Timbal terlihat di balik baja 28 mm'),
(72, 2, 'Test 7I: Timbal terlihat di balik baja 30 mm');
-- Form Pengecekan ETD (2 tugas)
INSERT INTO `tugas` (`id`, `id_template_form`, `nama`) VALUES
(73, 3, 'Test 1: Alarm aktif'),
(74, 3, 'Test 2: Alarm aktif');
-- Form Pengecekan HHMD (1 tugas)
INSERT INTO `tugas` (`id`, `id_template_form`, `nama`) VALUES
(75, 4, 'Test 1: Alarm dan LED aktif');
-- Form Pengecekan WTMD (8 tugas)
INSERT INTO `tugas` (`id`, `id_template_form`, `nama`) VALUES
(76, 5, 'Test 1 IN: Alarm dan lampu aktif (ketiak kanan)'),
(77, 5, 'Test 1 OUT: Alarm dan lampu aktif (ketiak kanan)'),
(78, 5, 'Test 2 IN: Alarm dan lampu aktif (pinggul kanan)'),
(79, 5, 'Test 2 OUT: Alarm dan lampu aktif (pinggul kanan)'),
(80, 5, 'Test 3 IN: Alarm dan lampu aktif (pinggang belakang)'),
(81, 5, 'Test 3 OUT: Alarm dan lampu aktif (pinggang belakang)'),
(82, 5, 'Test 4 IN: Alarm dan lampu aktif (pergelangan kaki kanan)'),
(83, 5, 'Test 4 OUT: Alarm dan lampu aktif (pergelangan kaki kanan)');

-- ------------------------------------------------------------
-- Tabel: alat (40 baris)
-- ------------------------------------------------------------
INSERT INTO `alat` (`id`, `id_kategori_alat`, `status`, `model`, `deskripsi`, `lokasi`, `dibuat_pada`) VALUES
('XRAY-001', 1, 'bagus', 'Smiths HiScan 6040-2is', 'Mesin X-Ray dual-view pemindai bagasi (tampilan atas-bawah dan samping)', 'Terminal A - SCP 1', '2026-02-11 16:32:00'),
('XRAY-002', 1, 'bagus', 'Rapiscan 620DV', 'Mesin X-Ray dual-view pemindai bagasi (tampilan atas-bawah dan samping)', 'Terminal B - SCP 1', '2026-02-08 16:26:00'),
('XRAY-003', 1, 'bagus', 'Nuctech CX6040D', 'Mesin X-Ray dual-view pemindai bagasi (tampilan atas-bawah dan samping)', 'Terminal C - SCP 1', '2026-09-27 15:48:00'),
('XRAY-004', 1, 'bagus', 'Smiths HiScan 10080 EDX-2is', 'Mesin X-Ray dual-view pemindai bagasi (tampilan atas-bawah dan samping)', 'Terminal A - SCP 2', '2026-08-08 08:39:00'),
('XRAY-005', 1, 'perlu_perbaikan', 'Smiths HiScan 6040-2is', 'Mesin X-Ray dual-view pemindai bagasi (tampilan atas-bawah dan samping)', 'Terminal B - SCP 2', '2026-02-04 12:52:00'),
('XRAY-006', 1, 'bagus', 'Rapiscan 620DV', 'Mesin X-Ray dual-view pemindai bagasi (tampilan atas-bawah dan samping)', 'Terminal C - SCP 2', '2026-02-15 08:52:00'),
('XRAY-007', 1, 'bagus', 'Nuctech CX6040D', 'Mesin X-Ray dual-view pemindai bagasi (tampilan atas-bawah dan samping)', 'Terminal A - Check-in 1', '2026-08-22 13:13:00'),
('XRAY-008', 1, 'bagus', 'Smiths HiScan 10080 EDX-2is', 'Mesin X-Ray dual-view pemindai bagasi (tampilan atas-bawah dan samping)', 'Terminal B - Check-in 1', '2026-07-09 13:59:00'),
('XRAY-009', 1, 'bagus', 'Smiths HiScan 6040-2is', 'Mesin X-Ray dual-view pemindai bagasi (tampilan atas-bawah dan samping)', 'Terminal C - Check-in 1', '2026-06-26 14:47:00'),
('XRAY-010', 1, 'bagus', 'Rapiscan 620DV', 'Mesin X-Ray dual-view pemindai bagasi (tampilan atas-bawah dan samping)', 'Terminal A - Area Kargo', '2026-09-21 09:46:00'),
('XRAY-011', 1, 'bagus', 'Nuctech CX6040D', 'Mesin X-Ray dual-view pemindai bagasi (tampilan atas-bawah dan samping)', 'Terminal B - Area Kargo', '2026-06-03 16:34:00'),
('XRAY-012', 1, 'perlu_perbaikan', 'Smiths HiScan 10080 EDX-2is', 'Mesin X-Ray dual-view pemindai bagasi (tampilan atas-bawah dan samping)', 'Terminal C - Area Kargo', '2026-05-10 15:09:00'),
('ETD-001', 2, 'bagus', 'Smiths IONSCAN 600', 'Pendeteksi jejak bahan peledak dengan metode swab', 'Terminal A - SCP 1', '2026-05-01 13:23:00'),
('ETD-002', 2, 'bagus', 'Rapiscan Itemiser 4DX', 'Pendeteksi jejak bahan peledak dengan metode swab', 'Terminal B - SCP 1', '2026-08-14 09:25:00'),
('ETD-003', 2, 'bagus', 'Bruker DE-tector flex', 'Pendeteksi jejak bahan peledak dengan metode swab', 'Terminal C - SCP 1', '2026-09-16 09:27:00'),
('ETD-004', 2, 'bagus', 'Smiths IONSCAN 600', 'Pendeteksi jejak bahan peledak dengan metode swab', 'Terminal A - SCP 2', '2026-09-26 15:25:00'),
('ETD-005', 2, 'perlu_perbaikan', 'Rapiscan Itemiser 4DX', 'Pendeteksi jejak bahan peledak dengan metode swab', 'Terminal B - SCP 2', '2026-09-09 14:36:00'),
('ETD-006', 2, 'bagus', 'Bruker DE-tector flex', 'Pendeteksi jejak bahan peledak dengan metode swab', 'Terminal C - SCP 2', '2026-08-17 16:51:00'),
('ETD-007', 2, 'bagus', 'Smiths IONSCAN 600', 'Pendeteksi jejak bahan peledak dengan metode swab', 'Terminal A - Area Kargo', '2026-01-19 11:49:00'),
('ETD-008', 2, 'bagus', 'Rapiscan Itemiser 4DX', 'Pendeteksi jejak bahan peledak dengan metode swab', 'Terminal B - Area Kargo', '2026-03-27 08:45:00'),
('HHMD-001', 3, 'bagus', 'Garrett SuperScanner V', 'Metal detector genggam untuk pemeriksaan tubuh penumpang', 'Terminal A - SCP 1', '2026-09-22 09:45:00'),
('HHMD-002', 3, 'bagus', 'CEIA PD140N', 'Metal detector genggam untuk pemeriksaan tubuh penumpang', 'Terminal B - SCP 1', '2026-07-16 10:30:00'),
('HHMD-003', 3, 'perlu_perbaikan', 'Garrett THD', 'Metal detector genggam untuk pemeriksaan tubuh penumpang', 'Terminal C - SCP 1', '2026-04-28 09:40:00'),
('HHMD-004', 3, 'bagus', 'Garrett SuperScanner V', 'Metal detector genggam untuk pemeriksaan tubuh penumpang', 'Terminal A - SCP 2', '2026-08-22 15:45:00'),
('HHMD-005', 3, 'bagus', 'CEIA PD140N', 'Metal detector genggam untuk pemeriksaan tubuh penumpang', 'Terminal B - SCP 2', '2026-09-09 16:25:00'),
('HHMD-006', 3, 'bagus', 'Garrett THD', 'Metal detector genggam untuk pemeriksaan tubuh penumpang', 'Terminal C - SCP 2', '2026-05-18 16:44:00'),
('HHMD-007', 3, 'bagus', 'Garrett SuperScanner V', 'Metal detector genggam untuk pemeriksaan tubuh penumpang', 'Terminal A - Gate 1', '2026-08-26 14:27:00'),
('HHMD-008', 3, 'bagus', 'CEIA PD140N', 'Metal detector genggam untuk pemeriksaan tubuh penumpang', 'Terminal B - Gate 1', '2026-04-10 12:00:00'),
('HHMD-009', 3, 'bagus', 'Garrett THD', 'Metal detector genggam untuk pemeriksaan tubuh penumpang', 'Terminal C - Gate 1', '2026-01-05 15:51:00'),
('HHMD-010', 3, 'bagus', 'Garrett SuperScanner V', 'Metal detector genggam untuk pemeriksaan tubuh penumpang', 'Terminal A - Pintu Staf', '2026-09-16 13:58:00'),
('WTMD-001', 4, 'bagus', 'Garrett PD 6500i', 'Gawang detektor logam untuk pemeriksaan penumpang', 'Terminal A - SCP 1', '2026-04-09 15:29:00'),
('WTMD-002', 4, 'bagus', 'CEIA HI-PE Multi Zone', 'Gawang detektor logam untuk pemeriksaan penumpang', 'Terminal B - SCP 1', '2026-09-25 15:51:00'),
('WTMD-003', 4, 'bagus', 'Rapiscan Metor 6E', 'Gawang detektor logam untuk pemeriksaan penumpang', 'Terminal C - SCP 1', '2026-07-18 08:53:00'),
('WTMD-004', 4, 'perlu_perbaikan', 'Garrett PD 6500i', 'Gawang detektor logam untuk pemeriksaan penumpang', 'Terminal A - SCP 2', '2026-05-11 15:58:00'),
('WTMD-005', 4, 'bagus', 'CEIA HI-PE Multi Zone', 'Gawang detektor logam untuk pemeriksaan penumpang', 'Terminal B - SCP 2', '2026-02-15 16:16:00'),
('WTMD-006', 4, 'bagus', 'Rapiscan Metor 6E', 'Gawang detektor logam untuk pemeriksaan penumpang', 'Terminal C - SCP 2', '2026-08-06 14:53:00'),
('WTMD-007', 4, 'bagus', 'Garrett PD 6500i', 'Gawang detektor logam untuk pemeriksaan penumpang', 'Terminal A - Gate 1', '2026-08-03 12:57:00'),
('WTMD-008', 4, 'bagus', 'CEIA HI-PE Multi Zone', 'Gawang detektor logam untuk pemeriksaan penumpang', 'Terminal B - Gate 1', '2026-08-12 09:12:00'),
('WTMD-009', 4, 'bagus', 'Rapiscan Metor 6E', 'Gawang detektor logam untuk pemeriksaan penumpang', 'Terminal C - Gate 1', '2026-07-05 15:58:00'),
('WTMD-010', 4, 'bagus', 'Garrett PD 6500i', 'Gawang detektor logam untuk pemeriksaan penumpang', 'Terminal A - Pintu Staf', '2026-01-03 08:28:00');

-- ------------------------------------------------------------
-- Tabel: form_alat (39 baris)
-- ------------------------------------------------------------
-- 2 form: XRAY-001, XRAY-002, XRAY-003, XRAY-004, XRAY-005, XRAY-006, XRAY-007
-- Tanpa form: XRAY-011, XRAY-012, ETD-007, ETD-008, HHMD-009, HHMD-010, WTMD-009, WTMD-010
-- Alat lainnya: 1 form
INSERT INTO `form_alat` (`id`, `id_alat`, `id_template_form`) VALUES
(1, 'XRAY-001', 1),
(2, 'XRAY-001', 2),
(3, 'XRAY-002', 1),
(4, 'XRAY-002', 2),
(5, 'XRAY-003', 1),
(6, 'XRAY-003', 2),
(7, 'XRAY-004', 1),
(8, 'XRAY-004', 2),
(9, 'XRAY-005', 1),
(10, 'XRAY-005', 2),
(11, 'XRAY-006', 1),
(12, 'XRAY-006', 2),
(13, 'XRAY-007', 1),
(14, 'XRAY-007', 2),
(15, 'XRAY-008', 1),
(16, 'XRAY-009', 1),
(17, 'XRAY-010', 2),
(18, 'ETD-001', 3),
(19, 'ETD-002', 3),
(20, 'ETD-003', 3),
(21, 'ETD-004', 3),
(22, 'ETD-005', 3),
(23, 'ETD-006', 3),
(24, 'HHMD-001', 4),
(25, 'HHMD-002', 4),
(26, 'HHMD-003', 4),
(27, 'HHMD-004', 4),
(28, 'HHMD-005', 4),
(29, 'HHMD-006', 4),
(30, 'HHMD-007', 4),
(31, 'HHMD-008', 4),
(32, 'WTMD-001', 5),
(33, 'WTMD-002', 5),
(34, 'WTMD-003', 5),
(35, 'WTMD-004', 5),
(36, 'WTMD-005', 5),
(37, 'WTMD-006', 5),
(38, 'WTMD-007', 5),
(39, 'WTMD-008', 5);

-- ------------------------------------------------------------
-- Tabel: pengguna (13 baris: 3 admin, 10 petugas)
-- ------------------------------------------------------------
-- Password semua akun: password (daftar username ada di awal file)
INSERT INTO `pengguna` (`id`, `nama`, `peran`, `kata_sandi_hash`, `aktif`, `dibuat_pada`) VALUES
('GEDE-001', 'Gede Utami', 'admin', '$2y$12$5U1qvCMxffXX3bYUZGLQiepsmpHwECWKKwnshzZHF8Rwt3pWGFqFW', 1, '2026-01-05 08:00:00'),
('NAND-001', 'Nanda Lestari', 'admin', '$2y$12$5U1qvCMxffXX3bYUZGLQiepsmpHwECWKKwnshzZHF8Rwt3pWGFqFW', 1, '2026-01-06 08:00:00'),
('RINA-001', 'Rina Sudarsana', 'admin', '$2y$12$5U1qvCMxffXX3bYUZGLQiepsmpHwECWKKwnshzZHF8Rwt3pWGFqFW', 1, '2026-01-07 08:00:00'),
('AGUS-001', 'Agus Wibowo', 'petugas', '$2y$12$5U1qvCMxffXX3bYUZGLQiepsmpHwECWKKwnshzZHF8Rwt3pWGFqFW', 1, '2026-01-08 08:00:00'),
('BAYU-001', 'Bayu Sudarsana', 'petugas', '$2y$12$5U1qvCMxffXX3bYUZGLQiepsmpHwECWKKwnshzZHF8Rwt3pWGFqFW', 1, '2026-01-09 08:00:00'),
('CITR-001', 'Citra Utami', 'petugas', '$2y$12$5U1qvCMxffXX3bYUZGLQiepsmpHwECWKKwnshzZHF8Rwt3pWGFqFW', 1, '2026-01-10 08:00:00'),
('DEWI-001', 'Dewi Lestari', 'petugas', '$2y$12$5U1qvCMxffXX3bYUZGLQiepsmpHwECWKKwnshzZHF8Rwt3pWGFqFW', 1, '2026-01-11 08:00:00'),
('EKO-001', 'Eko Sudarsana', 'petugas', '$2y$12$5U1qvCMxffXX3bYUZGLQiepsmpHwECWKKwnshzZHF8Rwt3pWGFqFW', 1, '2026-01-12 08:00:00'),
('HEND-001', 'Hendra Wibowo', 'petugas', '$2y$12$5U1qvCMxffXX3bYUZGLQiepsmpHwECWKKwnshzZHF8Rwt3pWGFqFW', 1, '2026-01-13 08:00:00'),
('INDA-001', 'Indah Wirawan', 'petugas', '$2y$12$5U1qvCMxffXX3bYUZGLQiepsmpHwECWKKwnshzZHF8Rwt3pWGFqFW', 1, '2026-01-14 08:00:00'),
('KADE-001', 'Kadek Nugroho', 'petugas', '$2y$12$5U1qvCMxffXX3bYUZGLQiepsmpHwECWKKwnshzZHF8Rwt3pWGFqFW', 1, '2026-01-15 08:00:00'),
('PUTU-001', 'Putu Setiawan', 'petugas', '$2y$12$5U1qvCMxffXX3bYUZGLQiepsmpHwECWKKwnshzZHF8Rwt3pWGFqFW', 1, '2026-01-16 08:00:00'),
('WAYA-001', 'Wayan Wirawan', 'petugas', '$2y$12$5U1qvCMxffXX3bYUZGLQiepsmpHwECWKKwnshzZHF8Rwt3pWGFqFW', 1, '2026-01-17 08:00:00');

-- ------------------------------------------------------------
-- Tabel: riwayat_pengecekan (273 baris)
-- ------------------------------------------------------------
-- Tanggal dihitung dari hari impor: 6 hari terakhir ditambah hari ini, satu baris per form_alat per hari.
-- LEAST(..., NOW()) mencegah waktu pengecekan hari ini berada di masa depan.

-- 6 hari lalu
SET @tanggal = CURDATE() - INTERVAL 6 DAY;
INSERT INTO `riwayat_pengecekan` (`id`, `id_form_alat`, `id_pengguna`, `catatan`, `url_drive`, `status`, `dicek_pada`, `dibuat_pada`) VALUES
(1, 1, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '11:15:07'), TIMESTAMP(@tanggal)),
(2, 2, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '16:09:00'), TIMESTAMP(@tanggal)),
(3, 3, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '09:34:14'), TIMESTAMP(@tanggal)),
(4, 4, 'PUTU-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '14:05:26'), TIMESTAMP(@tanggal)),
(5, 5, 'WAYA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '14:32:26'), TIMESTAMP(@tanggal)),
(6, 6, 'INDA-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '05:06:24'), TIMESTAMP(@tanggal)),
(7, 7, 'HEND-001', 'Temuan:\n- Test 2D: Kawat 36 AWG di balik aluminium 7,9 mm (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '05:01:32'), TIMESTAMP(@tanggal)),
(8, 8, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '15:58:07'), TIMESTAMP(@tanggal)),
(9, 9, 'WAYA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '10:09:37'), TIMESTAMP(@tanggal)),
(10, 10, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '19:38:14'), TIMESTAMP(@tanggal)),
(11, 11, 'AGUS-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '11:41:58'), TIMESTAMP(@tanggal)),
(12, 12, 'AGUS-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '19:55:48'), TIMESTAMP(@tanggal)),
(13, 13, 'AGUS-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '09:41:33'), TIMESTAMP(@tanggal)),
(14, 14, 'CITR-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '10:42:54'), TIMESTAMP(@tanggal)),
(15, 15, 'PUTU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '18:55:05'), TIMESTAMP(@tanggal)),
(16, 16, 'EKO-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '19:31:49'), TIMESTAMP(@tanggal)),
(17, 17, 'CITR-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '15:33:30'), TIMESTAMP(@tanggal)),
(18, 18, 'PUTU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '13:52:06'), TIMESTAMP(@tanggal)),
(19, 19, 'KADE-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '15:26:34'), TIMESTAMP(@tanggal)),
(20, 20, 'CITR-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '05:22:54'), TIMESTAMP(@tanggal)),
(21, 21, 'WAYA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '11:07:39'), TIMESTAMP(@tanggal)),
(22, 22, 'WAYA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '11:36:18'), TIMESTAMP(@tanggal)),
(23, 23, 'CITR-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '08:50:16'), TIMESTAMP(@tanggal)),
(24, 24, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(25, 25, 'HEND-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '10:41:40'), TIMESTAMP(@tanggal)),
(26, 26, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(27, 27, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '14:59:20'), TIMESTAMP(@tanggal)),
(28, 28, 'AGUS-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '18:55:57'), TIMESTAMP(@tanggal)),
(29, 29, 'AGUS-001', 'Temuan:\n- Test 1: Alarm dan LED aktif (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '06:06:15'), TIMESTAMP(@tanggal)),
(30, 30, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(31, 31, 'WAYA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '16:20:49'), TIMESTAMP(@tanggal)),
(32, 32, 'WAYA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '06:59:25'), TIMESTAMP(@tanggal)),
(33, 33, 'INDA-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '08:43:23'), TIMESTAMP(@tanggal)),
(34, 34, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '17:18:52'), TIMESTAMP(@tanggal)),
(35, 35, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '05:18:44'), TIMESTAMP(@tanggal)),
(36, 36, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '14:49:26'), TIMESTAMP(@tanggal)),
(37, 37, 'PUTU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '15:12:35'), TIMESTAMP(@tanggal)),
(38, 38, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(39, 39, 'BAYU-001', 'Temuan:\n- Test 1 OUT: Alarm dan lampu aktif (ketiak kanan) (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '06:08:33'), TIMESTAMP(@tanggal));

-- 5 hari lalu
SET @tanggal = CURDATE() - INTERVAL 5 DAY;
INSERT INTO `riwayat_pengecekan` (`id`, `id_form_alat`, `id_pengguna`, `catatan`, `url_drive`, `status`, `dicek_pada`, `dibuat_pada`) VALUES
(40, 1, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '05:27:37'), TIMESTAMP(@tanggal)),
(41, 2, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '12:49:26'), TIMESTAMP(@tanggal)),
(42, 3, 'CITR-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '05:42:45'), TIMESTAMP(@tanggal)),
(43, 4, 'EKO-001', 'Temuan:\n- Test 2D: Kawat 36 AWG di balik aluminium 11,1 mm (Tidak Terpenuhi)\n- Test 7H: Timbal terlihat di balik baja 28 mm (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '09:14:01'), TIMESTAMP(@tanggal)),
(44, 5, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(45, 6, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '09:40:37'), TIMESTAMP(@tanggal)),
(46, 7, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(47, 8, 'EKO-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '15:40:33'), TIMESTAMP(@tanggal)),
(48, 9, 'AGUS-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '12:30:03'), TIMESTAMP(@tanggal)),
(49, 10, 'INDA-001', 'Temuan:\n- Test 2C: Kawat 32 AWG di balik aluminium 7,9 mm (Tidak Terpenuhi)\n- Test 7H: Timbal terlihat di balik baja 28 mm (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '16:50:14'), TIMESTAMP(@tanggal)),
(50, 11, 'DEWI-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '16:22:29'), TIMESTAMP(@tanggal)),
(51, 12, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '14:12:10'), TIMESTAMP(@tanggal)),
(52, 13, 'HEND-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '18:50:02'), TIMESTAMP(@tanggal)),
(53, 14, 'PUTU-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '13:08:45'), TIMESTAMP(@tanggal)),
(54, 15, 'AGUS-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '11:54:54'), TIMESTAMP(@tanggal)),
(55, 16, 'AGUS-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '17:24:34'), TIMESTAMP(@tanggal)),
(56, 17, 'BAYU-001', 'Temuan:\n- Test 2C: Kawat 32 AWG di balik aluminium 7,9 mm (Tidak Terpenuhi)\n- Test 7H: Timbal terlihat di balik baja 28 mm (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '07:09:46'), TIMESTAMP(@tanggal)),
(57, 18, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '06:47:37'), TIMESTAMP(@tanggal)),
(58, 19, 'EKO-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '14:22:08'), TIMESTAMP(@tanggal)),
(59, 20, 'WAYA-001', 'Temuan:\n- Test 1: Alarm aktif (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '20:27:22'), TIMESTAMP(@tanggal)),
(60, 21, 'PUTU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '10:46:33'), TIMESTAMP(@tanggal)),
(61, 22, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(62, 23, 'BAYU-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '05:53:23'), TIMESTAMP(@tanggal)),
(63, 24, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(64, 25, 'WAYA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '12:08:06'), TIMESTAMP(@tanggal)),
(65, 26, 'BAYU-001', 'Temuan:\n- Test 1: Alarm dan LED aktif (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '17:16:39'), TIMESTAMP(@tanggal)),
(66, 27, 'KADE-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '08:35:33'), TIMESTAMP(@tanggal)),
(67, 28, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '16:05:04'), TIMESTAMP(@tanggal)),
(68, 29, 'EKO-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '13:48:42'), TIMESTAMP(@tanggal)),
(69, 30, 'PUTU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '15:20:58'), TIMESTAMP(@tanggal)),
(70, 31, 'INDA-001', 'Temuan:\n- Test 1: Alarm dan LED aktif (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '15:11:12'), TIMESTAMP(@tanggal)),
(71, 32, 'HEND-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '16:26:53'), TIMESTAMP(@tanggal)),
(72, 33, 'CITR-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '19:47:36'), TIMESTAMP(@tanggal)),
(73, 34, 'HEND-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '08:20:17'), TIMESTAMP(@tanggal)),
(74, 35, 'CITR-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '13:14:21'), TIMESTAMP(@tanggal)),
(75, 36, 'EKO-001', 'Temuan:\n- Test 1 OUT: Alarm dan lampu aktif (ketiak kanan) (Tidak Terpenuhi)\n- Test 2 IN: Alarm dan lampu aktif (pinggul kanan) (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '19:40:25'), TIMESTAMP(@tanggal)),
(76, 37, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '18:21:06'), TIMESTAMP(@tanggal)),
(77, 38, 'PUTU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '11:27:22'), TIMESTAMP(@tanggal)),
(78, 39, 'CITR-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '05:17:35'), TIMESTAMP(@tanggal));

-- 4 hari lalu
SET @tanggal = CURDATE() - INTERVAL 4 DAY;
INSERT INTO `riwayat_pengecekan` (`id`, `id_form_alat`, `id_pengguna`, `catatan`, `url_drive`, `status`, `dicek_pada`, `dibuat_pada`) VALUES
(79, 1, 'WAYA-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '18:53:49'), TIMESTAMP(@tanggal)),
(80, 2, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '15:00:02'), TIMESTAMP(@tanggal)),
(81, 3, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '15:01:49'), TIMESTAMP(@tanggal)),
(82, 4, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '16:05:35'), TIMESTAMP(@tanggal)),
(83, 5, 'AGUS-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '08:09:21'), TIMESTAMP(@tanggal)),
(84, 6, 'WAYA-001', 'Temuan:\n- Test 2C: Kawat 32 AWG di balik aluminium 11,1 mm (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '10:45:19'), TIMESTAMP(@tanggal)),
(85, 7, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(86, 8, 'WAYA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '09:06:01'), TIMESTAMP(@tanggal)),
(87, 9, 'CITR-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '12:58:30'), TIMESTAMP(@tanggal)),
(88, 10, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '15:38:30'), TIMESTAMP(@tanggal)),
(89, 11, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '06:41:31'), TIMESTAMP(@tanggal)),
(90, 12, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '13:53:48'), TIMESTAMP(@tanggal)),
(91, 13, 'PUTU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '17:19:13'), TIMESTAMP(@tanggal)),
(92, 14, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '14:30:39'), TIMESTAMP(@tanggal)),
(93, 15, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(94, 16, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '20:20:42'), TIMESTAMP(@tanggal)),
(95, 17, 'CITR-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '13:55:33'), TIMESTAMP(@tanggal)),
(96, 18, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '11:01:29'), TIMESTAMP(@tanggal)),
(97, 19, 'PUTU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '09:32:13'), TIMESTAMP(@tanggal)),
(98, 20, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '09:35:43'), TIMESTAMP(@tanggal)),
(99, 21, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '11:09:38'), TIMESTAMP(@tanggal)),
(100, 22, 'CITR-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '09:51:52'), TIMESTAMP(@tanggal)),
(101, 23, 'AGUS-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '13:50:19'), TIMESTAMP(@tanggal)),
(102, 24, 'EKO-001', 'Temuan:\n- Test 1: Alarm dan LED aktif (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '16:08:29'), TIMESTAMP(@tanggal)),
(103, 25, 'CITR-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '09:26:41'), TIMESTAMP(@tanggal)),
(104, 26, 'AGUS-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '14:14:32'), TIMESTAMP(@tanggal)),
(105, 27, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '18:09:57'), TIMESTAMP(@tanggal)),
(106, 28, 'AGUS-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '20:00:03'), TIMESTAMP(@tanggal)),
(107, 29, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(108, 30, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '15:48:01'), TIMESTAMP(@tanggal)),
(109, 31, 'INDA-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '18:12:53'), TIMESTAMP(@tanggal)),
(110, 32, 'KADE-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '11:23:10'), TIMESTAMP(@tanggal)),
(111, 33, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '19:54:23'), TIMESTAMP(@tanggal)),
(112, 34, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '20:05:56'), TIMESTAMP(@tanggal)),
(113, 35, 'BAYU-001', 'Temuan:\n- Test 1 IN: Alarm dan lampu aktif (ketiak kanan) (Tidak Terpenuhi)\n- Test 2 OUT: Alarm dan lampu aktif (pinggul kanan) (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '16:45:43'), TIMESTAMP(@tanggal)),
(114, 36, 'DEWI-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '18:12:57'), TIMESTAMP(@tanggal)),
(115, 37, 'PUTU-001', 'Temuan:\n- Test 1 IN: Alarm dan lampu aktif (ketiak kanan) (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '09:41:57'), TIMESTAMP(@tanggal)),
(116, 38, 'HEND-001', 'Temuan:\n- Test 3 IN: Alarm dan lampu aktif (pinggang belakang) (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '17:00:30'), TIMESTAMP(@tanggal)),
(117, 39, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '20:08:06'), TIMESTAMP(@tanggal));

-- 3 hari lalu
SET @tanggal = CURDATE() - INTERVAL 3 DAY;
INSERT INTO `riwayat_pengecekan` (`id`, `id_form_alat`, `id_pengguna`, `catatan`, `url_drive`, `status`, `dicek_pada`, `dibuat_pada`) VALUES
(118, 1, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '19:24:38'), TIMESTAMP(@tanggal)),
(119, 2, 'PUTU-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '15:48:16'), TIMESTAMP(@tanggal)),
(120, 3, 'KADE-001', 'Temuan:\n- Test 7G: Timbal terlihat di balik baja 26 mm (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '16:34:52'), TIMESTAMP(@tanggal)),
(121, 4, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '13:18:02'), TIMESTAMP(@tanggal)),
(122, 5, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(123, 6, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(124, 7, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '17:51:41'), TIMESTAMP(@tanggal)),
(125, 8, 'WAYA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '20:34:01'), TIMESTAMP(@tanggal)),
(126, 9, 'AGUS-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '08:25:05'), TIMESTAMP(@tanggal)),
(127, 10, 'AGUS-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '06:47:04'), TIMESTAMP(@tanggal)),
(128, 11, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '09:19:30'), TIMESTAMP(@tanggal)),
(129, 12, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '12:25:15'), TIMESTAMP(@tanggal)),
(130, 13, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '06:31:15'), TIMESTAMP(@tanggal)),
(131, 14, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '20:37:24'), TIMESTAMP(@tanggal)),
(132, 15, 'INDA-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '06:33:29'), TIMESTAMP(@tanggal)),
(133, 16, 'PUTU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '15:17:49'), TIMESTAMP(@tanggal)),
(134, 17, 'AGUS-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '16:38:55'), TIMESTAMP(@tanggal)),
(135, 18, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '16:51:13'), TIMESTAMP(@tanggal)),
(136, 19, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '17:51:07'), TIMESTAMP(@tanggal)),
(137, 20, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '17:00:15'), TIMESTAMP(@tanggal)),
(138, 21, 'CITR-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '13:58:23'), TIMESTAMP(@tanggal)),
(139, 22, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(140, 23, 'DEWI-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '08:57:28'), TIMESTAMP(@tanggal)),
(141, 24, 'KADE-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '06:59:57'), TIMESTAMP(@tanggal)),
(142, 25, 'KADE-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '06:18:05'), TIMESTAMP(@tanggal)),
(143, 26, 'AGUS-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '14:39:41'), TIMESTAMP(@tanggal)),
(144, 27, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(145, 28, 'PUTU-001', 'Temuan:\n- Test 1: Alarm dan LED aktif (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '12:31:52'), TIMESTAMP(@tanggal)),
(146, 29, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(147, 30, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '07:15:02'), TIMESTAMP(@tanggal)),
(148, 31, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(149, 32, 'WAYA-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '10:10:15'), TIMESTAMP(@tanggal)),
(150, 33, 'INDA-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '13:41:41'), TIMESTAMP(@tanggal)),
(151, 34, 'BAYU-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '09:36:55'), TIMESTAMP(@tanggal)),
(152, 35, 'CITR-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '15:11:31'), TIMESTAMP(@tanggal)),
(153, 36, 'BAYU-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '20:40:26'), TIMESTAMP(@tanggal)),
(154, 37, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '07:47:43'), TIMESTAMP(@tanggal)),
(155, 38, 'DEWI-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '08:24:56'), TIMESTAMP(@tanggal)),
(156, 39, 'WAYA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '10:19:47'), TIMESTAMP(@tanggal));

-- 2 hari lalu
SET @tanggal = CURDATE() - INTERVAL 2 DAY;
INSERT INTO `riwayat_pengecekan` (`id`, `id_form_alat`, `id_pengguna`, `catatan`, `url_drive`, `status`, `dicek_pada`, `dibuat_pada`) VALUES
(157, 1, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '10:45:29'), TIMESTAMP(@tanggal)),
(158, 2, 'CITR-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '20:07:04'), TIMESTAMP(@tanggal)),
(159, 3, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '09:26:16'), TIMESTAMP(@tanggal)),
(160, 4, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(161, 5, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '05:28:37'), TIMESTAMP(@tanggal)),
(162, 6, 'KADE-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '07:54:24'), TIMESTAMP(@tanggal)),
(163, 7, 'EKO-001', 'Temuan:\n- Test 7G: Timbal terlihat di balik baja 26 mm (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '13:28:47'), TIMESTAMP(@tanggal)),
(164, 8, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '10:06:39'), TIMESTAMP(@tanggal)),
(165, 9, 'EKO-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '17:14:55'), TIMESTAMP(@tanggal)),
(166, 10, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '12:24:08'), TIMESTAMP(@tanggal)),
(167, 11, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '11:39:35'), TIMESTAMP(@tanggal)),
(168, 12, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '13:22:55'), TIMESTAMP(@tanggal)),
(169, 13, 'PUTU-001', 'Temuan:\n- Test 2C: Kawat 32 AWG di balik aluminium 7,9 mm (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '14:02:47'), TIMESTAMP(@tanggal)),
(170, 14, 'INDA-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '09:28:24'), TIMESTAMP(@tanggal)),
(171, 15, 'WAYA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '14:47:02'), TIMESTAMP(@tanggal)),
(172, 16, 'PUTU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '14:53:26'), TIMESTAMP(@tanggal)),
(173, 17, 'PUTU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '14:51:42'), TIMESTAMP(@tanggal)),
(174, 18, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '16:48:24'), TIMESTAMP(@tanggal)),
(175, 19, 'INDA-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '17:39:57'), TIMESTAMP(@tanggal)),
(176, 20, 'HEND-001', 'Temuan:\n- Test 2: Alarm aktif (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '05:06:15'), TIMESTAMP(@tanggal)),
(177, 21, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '20:52:10'), TIMESTAMP(@tanggal)),
(178, 22, 'PUTU-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '07:06:07'), TIMESTAMP(@tanggal)),
(179, 23, 'HEND-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '08:26:15'), TIMESTAMP(@tanggal)),
(180, 24, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '07:48:21'), TIMESTAMP(@tanggal)),
(181, 25, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '08:41:06'), TIMESTAMP(@tanggal)),
(182, 26, 'KADE-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '15:38:11'), TIMESTAMP(@tanggal)),
(183, 27, 'CITR-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '19:29:54'), TIMESTAMP(@tanggal)),
(184, 28, 'CITR-001', 'Temuan:\n- Test 1: Alarm dan LED aktif (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '07:01:43'), TIMESTAMP(@tanggal)),
(185, 29, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '19:31:03'), TIMESTAMP(@tanggal)),
(186, 30, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '06:26:11'), TIMESTAMP(@tanggal)),
(187, 31, 'PUTU-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '12:27:06'), TIMESTAMP(@tanggal)),
(188, 32, 'WAYA-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '14:16:49'), TIMESTAMP(@tanggal)),
(189, 33, 'DEWI-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '16:59:48'), TIMESTAMP(@tanggal)),
(190, 34, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(191, 35, 'EKO-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '15:27:54'), TIMESTAMP(@tanggal)),
(192, 36, 'DEWI-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '10:33:26'), TIMESTAMP(@tanggal)),
(193, 37, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '19:18:26'), TIMESTAMP(@tanggal)),
(194, 38, 'DEWI-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '19:10:22'), TIMESTAMP(@tanggal)),
(195, 39, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '14:07:55'), TIMESTAMP(@tanggal));

-- 1 hari lalu
SET @tanggal = CURDATE() - INTERVAL 1 DAY;
INSERT INTO `riwayat_pengecekan` (`id`, `id_form_alat`, `id_pengguna`, `catatan`, `url_drive`, `status`, `dicek_pada`, `dibuat_pada`) VALUES
(196, 1, 'WAYA-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '15:44:20'), TIMESTAMP(@tanggal)),
(197, 2, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '15:25:41'), TIMESTAMP(@tanggal)),
(198, 3, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '08:23:55'), TIMESTAMP(@tanggal)),
(199, 4, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '15:36:24'), TIMESTAMP(@tanggal)),
(200, 5, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '16:50:16'), TIMESTAMP(@tanggal)),
(201, 6, 'KADE-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '06:38:01'), TIMESTAMP(@tanggal)),
(202, 7, 'PUTU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '06:07:49'), TIMESTAMP(@tanggal)),
(203, 8, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '13:00:13'), TIMESTAMP(@tanggal)),
(204, 9, 'AGUS-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '16:59:55'), TIMESTAMP(@tanggal)),
(205, 10, 'WAYA-001', 'Temuan:\n- Test 2C: Kawat 32 AWG di balik aluminium 4,7 mm (Tidak Terpenuhi)\n- Test 7G: Timbal terlihat di balik baja 26 mm (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '06:18:08'), TIMESTAMP(@tanggal)),
(206, 11, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(207, 12, 'BAYU-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '07:37:55'), TIMESTAMP(@tanggal)),
(208, 13, 'CITR-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '19:53:35'), TIMESTAMP(@tanggal)),
(209, 14, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '18:59:23'), TIMESTAMP(@tanggal)),
(210, 15, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '11:59:03'), TIMESTAMP(@tanggal)),
(211, 16, 'PUTU-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '10:38:25'), TIMESTAMP(@tanggal)),
(212, 17, 'INDA-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '20:28:40'), TIMESTAMP(@tanggal)),
(213, 18, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '08:50:08'), TIMESTAMP(@tanggal)),
(214, 19, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '09:13:20'), TIMESTAMP(@tanggal)),
(215, 20, 'EKO-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '05:56:06'), TIMESTAMP(@tanggal)),
(216, 21, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '17:04:54'), TIMESTAMP(@tanggal)),
(217, 22, 'EKO-001', 'Temuan:\n- Test 1: Alarm aktif (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '12:12:21'), TIMESTAMP(@tanggal)),
(218, 23, 'PUTU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '08:52:34'), TIMESTAMP(@tanggal)),
(219, 24, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(220, 25, 'CITR-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '10:09:12'), TIMESTAMP(@tanggal)),
(221, 26, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '13:37:41'), TIMESTAMP(@tanggal)),
(222, 27, 'HEND-001', 'Alat dalam kondisi baik, tidak ada kendala.', NULL, 'bagus', TIMESTAMP(@tanggal, '20:04:58'), TIMESTAMP(@tanggal)),
(223, 28, 'PUTU-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '06:35:22'), TIMESTAMP(@tanggal)),
(224, 29, 'KADE-001', 'Hasil uji sesuai standar.', NULL, 'bagus', TIMESTAMP(@tanggal, '06:58:19'), TIMESTAMP(@tanggal)),
(225, 30, 'BAYU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '11:19:07'), TIMESTAMP(@tanggal)),
(226, 31, 'INDA-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '07:30:20'), TIMESTAMP(@tanggal)),
(227, 32, 'AGUS-001', 'Pengecekan rutin selesai tanpa temuan.', NULL, 'bagus', TIMESTAMP(@tanggal, '07:18:48'), TIMESTAMP(@tanggal)),
(228, 33, 'DEWI-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '05:01:20'), TIMESTAMP(@tanggal)),
(229, 34, 'HEND-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '08:16:31'), TIMESTAMP(@tanggal)),
(230, 35, 'PUTU-001', 'Temuan:\n- Test 3 OUT: Alarm dan lampu aktif (pinggang belakang) (Tidak Terpenuhi)', NULL, 'kurang_bagus', TIMESTAMP(@tanggal, '12:02:22'), TIMESTAMP(@tanggal)),
(231, 36, 'KADE-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '20:44:27'), TIMESTAMP(@tanggal)),
(232, 37, NULL, NULL, NULL, 'terlewati', NULL, TIMESTAMP(@tanggal)),
(233, 38, 'DEWI-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '13:35:40'), TIMESTAMP(@tanggal)),
(234, 39, 'PUTU-001', NULL, NULL, 'bagus', TIMESTAMP(@tanggal, '07:40:41'), TIMESTAMP(@tanggal));

-- Hari ini
SET @tanggal = CURDATE() - INTERVAL 0 DAY;
INSERT INTO `riwayat_pengecekan` (`id`, `id_form_alat`, `id_pengguna`, `catatan`, `url_drive`, `status`, `dicek_pada`, `dibuat_pada`) VALUES
(235, 1, 'INDA-001', NULL, NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '19:59:43'), NOW()), TIMESTAMP(@tanggal)),
(236, 2, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(237, 3, 'KADE-001', NULL, NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '17:07:45'), NOW()), TIMESTAMP(@tanggal)),
(238, 4, 'BAYU-001', NULL, NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '13:07:15'), NOW()), TIMESTAMP(@tanggal)),
(239, 5, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(240, 6, 'DEWI-001', NULL, NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '19:43:00'), NOW()), TIMESTAMP(@tanggal)),
(241, 7, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(242, 8, 'HEND-001', NULL, NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '10:25:57'), NOW()), TIMESTAMP(@tanggal)),
(243, 9, 'DEWI-001', NULL, NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '14:11:19'), NOW()), TIMESTAMP(@tanggal)),
(244, 10, 'INDA-001', 'Temuan:\n- Test 2D: Kawat 36 AWG di balik aluminium 11,1 mm (Tidak Terpenuhi)', NULL, 'kurang_bagus', LEAST(TIMESTAMP(@tanggal, '18:12:05'), NOW()), TIMESTAMP(@tanggal)),
(245, 11, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(246, 12, 'WAYA-001', NULL, NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '20:16:49'), NOW()), TIMESTAMP(@tanggal)),
(247, 13, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(248, 14, 'HEND-001', NULL, NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '07:54:12'), NOW()), TIMESTAMP(@tanggal)),
(249, 15, 'CITR-001', 'Hasil uji sesuai standar.', NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '12:46:49'), NOW()), TIMESTAMP(@tanggal)),
(250, 16, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(251, 17, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(252, 18, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(253, 19, 'EKO-001', 'Hasil uji sesuai standar.', NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '07:40:02'), NOW()), TIMESTAMP(@tanggal)),
(254, 20, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(255, 21, 'BAYU-001', NULL, NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '17:56:33'), NOW()), TIMESTAMP(@tanggal)),
(256, 22, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(257, 23, 'BAYU-001', NULL, NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '13:07:45'), NOW()), TIMESTAMP(@tanggal)),
(258, 24, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(259, 25, 'WAYA-001', 'Hasil uji sesuai standar.', NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '15:14:16'), NOW()), TIMESTAMP(@tanggal)),
(260, 26, 'EKO-001', 'Temuan:\n- Test 1: Alarm dan LED aktif (Tidak Terpenuhi)', NULL, 'kurang_bagus', LEAST(TIMESTAMP(@tanggal, '10:36:59'), NOW()), TIMESTAMP(@tanggal)),
(261, 27, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(262, 28, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(263, 29, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(264, 30, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(265, 31, 'PUTU-001', NULL, NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '09:17:51'), NOW()), TIMESTAMP(@tanggal)),
(266, 32, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(267, 33, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(268, 34, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(269, 35, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(270, 36, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal)),
(271, 37, 'PUTU-001', NULL, NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '05:04:03'), NOW()), TIMESTAMP(@tanggal)),
(272, 38, 'AGUS-001', NULL, NULL, 'bagus', LEAST(TIMESTAMP(@tanggal, '15:40:08'), NOW()), TIMESTAMP(@tanggal)),
(273, 39, NULL, NULL, NULL, 'tertunda', NULL, TIMESTAMP(@tanggal));
