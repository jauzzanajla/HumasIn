-- =====================================================================
--  DATA DUMMY HUMASIN (MySQL 8)
-- ---------------------------------------------------------------------
--  Tujuan : mengisi semua modul agar sistem bisa dilihat secara utuh.
--  Sifat  : MENAMBAH data, tidak mengubah data yang sudah ada.
--           Aman dijalankan ulang: data dummy lama dihapus dulu (bagian 0).
--  Tanggal: relatif terhadap hari ini (CURDATE()), jadi dashboard,
--           kalender, "terlambat", dan "jatuh tempo" selalu terisi.
--
--  Prasyarat: tabel peran, unit, subunit_organisasi, dan ruangan bawaan
--             sudah terisi (php artisan db:seed + SubunitOrganisasiSeeder).
--
--  Semua akun dummy memakai domain @djpk.test dengan password: password
--    Admin       : rina.kartika@djpk.test, dimas.pratama@djpk.test, sari.wulandari@djpk.test
--    TU Eselon II: hendra.gunawan@djpk.test, maya.lestari@djpk.test,
--                  agus.setiawan@djpk.test, fitri.handayani@djpk.test
--    Karyawan    : budi.santoso@djpk.test, putri.anggraini@djpk.test, dll.
--
--  Cara pakai: mysql -u root nama_database < database/data_dummy.sql
--              (atau Import di phpMyAdmin / HeidiSQL)
-- =====================================================================

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
START TRANSACTION;

-- =====================================================================
-- 0. BERSIHKAN DATA DUMMY LAMA
-- =====================================================================
DELETE p FROM peminjamans p JOIN users u ON u.id = p.user_id WHERE u.email LIKE '%@djpk.test';
DELETE d FROM dukungan_kegiatans d JOIN users u ON u.id = d.user_id WHERE u.email LIKE '%@djpk.test';
DELETE g FROM pengingat_kalenders g JOIN users u ON u.id = g.dibuat_oleh WHERE u.email LIKE '%@djpk.test';
DELETE FROM notifikasis WHERE url LIKE '%#dummy';
-- publikasis, opinis, admin_statuses, notifikasis ikut terhapus (cascade)
DELETE FROM users WHERE email LIKE '%@djpk.test';
DELETE FROM karyawan WHERE email LIKE '%@djpk.test';
DELETE FROM aset WHERE nama_aset IN (
    'Kamera Canon EOS R6', 'Kamera Sony ZV-E10', 'Drone DJI Mini 4 Pro', 'Gimbal DJI RS3',
    'Tripod Manfrotto', 'Mikrofon Wireless Rode', 'Lampu LED Godox', 'Laptop Editing MacBook Pro',
    'Proyektor Epson', 'SSD Eksternal 1TB', 'Backdrop & Stand', 'Speaker Portable JBL'
);
DELETE FROM ruangan WHERE nama_ruangan = 'Ruang Rapat Garuda';
-- template_items & dokumentasi_items ikut terhapus (cascade)
DELETE FROM template_categories WHERE slug IN ('presentasi', 'banner-poster', 'media-sosial');
DELETE FROM dokumentasi_categories WHERE slug IN ('rapat-koordinasi', 'sosialisasi-bimtek', 'kunjungan-kerja');

-- =====================================================================
-- 1. KARYAWAN
-- =====================================================================
CREATE TEMPORARY TABLE tmp_karyawan (
    nip VARCHAR(30), nama VARCHAR(100), email VARCHAR(100), jabatan VARCHAR(100),
    kode_unit VARCHAR(20), kode_subunit VARCHAR(30), aktif TINYINT, hari_lalu INT
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO tmp_karyawan VALUES
-- Humas (Admin)
('198804122010122001', 'Rina Kartika',      'rina.kartika@djpk.test',      'Pranata Humas Ahli Muda',        'SETDJPK', 'BAG-UKLI', 1, 120),
('199102032014021003', 'Dimas Pratama',     'dimas.pratama@djpk.test',     'Pranata Humas Ahli Pertama',     'SETDJPK', 'BAG-UKLI', 1, 118),
('199307152016022002', 'Sari Wulandari',    'sari.wulandari@djpk.test',    'Pengelola Media Sosial',         'SETDJPK', 'BAG-UKLI', 1, 110),
-- TU Eselon II
('198512202008011004', 'Hendra Gunawan',    'hendra.gunawan@djpk.test',    'Kepala Subbagian Tata Usaha',    'DTU',     'DTU-SPMP',    1, 100),
('198909092011012005', 'Maya Lestari',      'maya.lestari@djpk.test',      'Kepala Subbagian Tata Usaha',    'DTK',     'DTK-KJF',     1, 98),
('198703182009011006', 'Agus Setiawan',     'agus.setiawan@djpk.test',     'Kepala Subbagian Tata Usaha',    'DPDRD',   'DPDRD-SPMP',  1, 95),
('199005252012122007', 'Fitri Handayani',   'fitri.handayani@djpk.test',   'Kepala Subbagian Tata Usaha',    'DSPK',    'DSPK-SPMP',   1, 90),
-- Karyawan
('199411112018011008', 'Budi Santoso',      'budi.santoso@djpk.test',      'Analis Keuangan Pusat dan Daerah', 'DTU',    'DTU-KJF',     1, 80),
('199608082019022009', 'Putri Anggraini',   'putri.anggraini@djpk.test',   'Analis Kebijakan',               'DDIOKK',  'DDIOKK-KJF',  1, 78),
('199512012019011010', 'Rizky Ramadhan',    'rizky.ramadhan@djpk.test',    'Analis Pembiayaan Daerah',       'DP2D',    'DP2D-SPMP',   1, 75),
('199702142020122011', 'Nadia Safitri',     'nadia.safitri@djpk.test',     'Pranata Komputer',               'DSPK',    'DSPK-KJF',    1, 70),
('199310102017011012', 'Fajar Nugroho',     'fajar.nugroho@djpk.test',     'Analis Pajak Daerah',            'DPDRD',   'DPDRD-KJF',   1, 66),
('199806302021022013', 'Lia Amelia',        'lia.amelia@djpk.test',        'Analis SDM Aparatur',            'SETDJPK', 'BAG-SDM',     1, 60),
('199204042015011014', 'Yoga Permana',      'yoga.permana@djpk.test',      'Analis Dana Transfer Khusus',    'DTK',     'DTK-SPMP',    1, 55),
('199909192022022015', 'Dewi Ratnasari',    'dewi.ratnasari@djpk.test',    'Pengelola Organisasi',           'SETDJPK', 'BAG-OKI',     1, 50),
-- Karyawan belum punya akun (muncul di "Belum Punya Akun")
('200001012023011016', 'Ahmad Fauzi',       'ahmad.fauzi@djpk.test',       'Pelaksana',                      'DDIOKK',  'DDIOKK-SPMP', 1, 12),
('200003032023012017', 'Siti Rahmawati',    'siti.rahmawati@djpk.test',    'Pelaksana',                      'DP2D',    'DP2D-KJF',    1, 9),
('199912122023011018', 'Eko Saputra',       'eko.saputra@djpk.test',       'Pelaksana',                      'SETDJPK', 'BAG-PRK',     1, 5),
-- Karyawan nonaktif
('198101012005011019', 'Bambang Wijaya',    'bambang.wijaya@djpk.test',    'Analis Keuangan (Pensiun)',      'DTU',     'DTU-SPMP',    0, 200);

INSERT INTO karyawan (unit_id, subunit_organisasi_id, nip, nama, email, jabatan, aktif, created_at, updated_at)
SELECT un.id, su.id, t.nip, t.nama, t.email, t.jabatan, t.aktif,
       NOW() - INTERVAL t.hari_lalu DAY, NOW() - INTERVAL t.hari_lalu DAY
FROM tmp_karyawan t
JOIN unit un ON un.kode_unit = t.kode_unit
LEFT JOIN subunit_organisasi su ON su.kode_subunit = t.kode_subunit;

-- =====================================================================
-- 2. USERS (password: password)
-- =====================================================================
CREATE TEMPORARY TABLE tmp_user (email VARCHAR(100), username VARCHAR(100), kode_peran VARCHAR(30)) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO tmp_user VALUES
('rina.kartika@djpk.test',    'Rina Kartika',    'ADMIN'),
('dimas.pratama@djpk.test',   'Dimas Pratama',   'ADMIN'),
('sari.wulandari@djpk.test',  'Sari Wulandari',  'ADMIN'),
('hendra.gunawan@djpk.test',  'Hendra Gunawan',  'TU_ESELON_II'),
('maya.lestari@djpk.test',    'Maya Lestari',    'TU_ESELON_II'),
('agus.setiawan@djpk.test',   'Agus Setiawan',   'TU_ESELON_II'),
('fitri.handayani@djpk.test', 'Fitri Handayani', 'TU_ESELON_II'),
('budi.santoso@djpk.test',    'Budi Santoso',    'KARYAWAN'),
('putri.anggraini@djpk.test', 'Putri Anggraini', 'KARYAWAN'),
('rizky.ramadhan@djpk.test',  'Rizky Ramadhan',  'KARYAWAN'),
('nadia.safitri@djpk.test',   'Nadia Safitri',   'KARYAWAN'),
('fajar.nugroho@djpk.test',   'Fajar Nugroho',   'KARYAWAN'),
('lia.amelia@djpk.test',      'Lia Amelia',      'KARYAWAN'),
('yoga.permana@djpk.test',    'Yoga Permana',    'KARYAWAN'),
('dewi.ratnasari@djpk.test',  'Dewi Ratnasari',  'KARYAWAN');

INSERT INTO users (karyawan_id, id_peran, name, email, email_verified_at, password, created_at, updated_at)
SELECT k.id, p.id, t.username, t.email, k.created_at,
       '$2y$12$IE5E0hRpTuZJ/YOx1lZxEeLP.i8jXDrW6RCfgkaMY7.FxNK2zrS3y',
       k.created_at, k.created_at
FROM tmp_user t
JOIN karyawan k ON k.email = t.email
JOIN peran p ON p.kode_peran = t.kode_peran;

-- =====================================================================
-- 3. STATUS & PENUGASAN ADMIN
-- =====================================================================
INSERT INTO admin_statuses (user_id, status_ketersediaan, deskripsi_pekerjaan, created_at, updated_at)
SELECT u.id, s.status_ketersediaan, s.deskripsi, NOW(), NOW()
FROM (
    SELECT 'rina.kartika@djpk.test' email, 'TERSEDIA' status_ketersediaan, 'Standby di ruang Humas, siap menerima permintaan' deskripsi
    UNION ALL SELECT 'dimas.pratama@djpk.test', 'SIBUK', 'Editing video kaleidoskop DJPK 2026'
    UNION ALL SELECT 'sari.wulandari@djpk.test', 'TUGAS_LUAR', 'Liputan Rakornas DAK Fisik di Surabaya'
) s
JOIN users u ON u.email = s.email;

-- =====================================================================
-- 4. ASET & RUANGAN
-- =====================================================================
INSERT INTO aset (nama_aset, foto, deskripsi, jumlah, status, kondisi, created_at, updated_at) VALUES
('Kamera Canon EOS R6',         NULL, 'Kamera mirrorless full-frame untuk foto & video liputan. Termasuk lensa 24-105mm.', 2, 'TERSEDIA',       'BAIK',        NOW() - INTERVAL 150 DAY, NOW()),
('Kamera Sony ZV-E10',          NULL, 'Kamera vlog ringan untuk konten media sosial.',                                    2, 'TERSEDIA',       'BAIK',        NOW() - INTERVAL 140 DAY, NOW()),
('Drone DJI Mini 4 Pro',        NULL, 'Drone untuk pengambilan gambar udara. Wajib izin terbang area kantor.',            1, 'TERSEDIA',       'BAIK',        NOW() - INTERVAL 130 DAY, NOW()),
('Gimbal DJI RS3',              NULL, 'Stabilizer kamera untuk video bergerak.',                                          1, 'TERSEDIA',       'BAIK',        NOW() - INTERVAL 125 DAY, NOW()),
('Tripod Manfrotto',            NULL, 'Tripod kamera tinggi maksimal 1,7 m.',                                             4, 'TERSEDIA',       'BAIK',        NOW() - INTERVAL 160 DAY, NOW()),
('Mikrofon Wireless Rode',      NULL, 'Rode Wireless GO II, 2 transmitter + 1 receiver.',                                 3, 'TERSEDIA',       'BAIK',        NOW() - INTERVAL 110 DAY, NOW()),
('Lampu LED Godox',             NULL, 'Lampu studio LED 60W dengan softbox. Satu unit kipas pendingin bermasalah.',      2, 'PERBAIKAN',      'RUSAK_RINGAN', NOW() - INTERVAL 100 DAY, NOW()),
('Laptop Editing MacBook Pro',  NULL, 'MacBook Pro M3 untuk editing video, sudah terpasang Premiere & DaVinci.',         2, 'TERSEDIA',       'BAIK',        NOW() - INTERVAL 95 DAY,  NOW()),
('Proyektor Epson',             NULL, 'Proyektor 3600 lumen. Lampu mati total, menunggu penggantian.',                   1, 'TIDAK_TERSEDIA', 'RUSAK_BERAT', NOW() - INTERVAL 200 DAY, NOW()),
('SSD Eksternal 1TB',           NULL, 'Penyimpanan cadangan hasil liputan.',                                              5, 'TERSEDIA',       'BAIK',        NOW() - INTERVAL 90 DAY,  NOW()),
('Backdrop & Stand',            NULL, 'Backdrop 3x2 m bergambar logo DJPK beserta stand portabel.',                      2, 'TERSEDIA',       'BAIK',        NOW() - INTERVAL 85 DAY,  NOW()),
('Speaker Portable JBL',        NULL, 'Speaker portabel untuk acara kecil. Suara sedikit pecah di volume maksimal.',     2, 'TERSEDIA',       'RUSAK_RINGAN', NOW() - INTERVAL 80 DAY,  NOW());

INSERT INTO ruangan (nama_ruangan, foto, lokasi, kapasitas, kuota, durasi_maksimal, satuan_durasi, status, deskripsi, created_at, updated_at) VALUES
('Ruang Rapat Garuda', NULL, 'Lantai 5', 30, 1, 4, 'JAM', 'TIDAK_TERSEDIA', 'Sedang renovasi plafon hingga akhir bulan.', NOW() - INTERVAL 60 DAY, NOW());

-- =====================================================================
-- 5. PEMINJAMAN ASET & RUANGAN
--    m/s = selisih hari dari hari ini untuk tanggal mulai/selesai
--    c   = berapa hari lalu pengajuan dibuat
-- =====================================================================
CREATE TEMPORARY TABLE tmp_pinjam (
    email VARCHAR(100), no_hp VARCHAR(20), aset VARCHAR(100), ruang VARCHAR(100),
    m INT, jam_mulai TIME, s INT, jam_selesai TIME, jumlah INT, keperluan TEXT,
    status VARCHAR(20), alasan TEXT, kembali VARCHAR(30), c INT
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO tmp_pinjam VALUES
-- Menunggu persetujuan (antrean admin)
('budi.santoso@djpk.test',    '081234567801', 'Kamera Canon EOS R6',    NULL, 2, '08:00', 2, '16:00', 1, 'Liputan Sosialisasi Kebijakan TKD 2027 di Aula Mezzanine.', 'PENDING', NULL, 'BELUM_DIKEMBALIKAN', 1),
('putri.anggraini@djpk.test', '081234567802', NULL, 'Podcast',                3, '10:00', 3, '12:00', 1, 'Rekaman podcast "Ngobrol TKD" episode 12 bersama Direktur DDIOKK.', 'PENDING', NULL, 'BELUM_DIKEMBALIKAN', 1),
('rizky.ramadhan@djpk.test',  '081234567803', 'Drone DJI Mini 4 Pro',   NULL, 5, '07:00', 5, '11:00', 1, 'Pengambilan footage udara gedung untuk video profil DJPK.', 'PENDING', NULL, 'BELUM_DIKEMBALIKAN', 5),
('nadia.safitri@djpk.test',   '081234567804', NULL, 'Studio Foto',            1, '13:00', 1, '15:00', 1, 'Sesi foto profil pejabat eselon III untuk website.', 'PENDING', NULL, 'BELUM_DIKEMBALIKAN', 4),
('lia.amelia@djpk.test',      '081234567805', 'Mikrofon Wireless Rode', NULL, 4, '08:00', 4, '17:00', 2, 'Town hall pegawai akhir tahun DJPK.', 'PENDING', NULL, 'BELUM_DIKEMBALIKAN', 0),
('fajar.nugroho@djpk.test',   '081234567806', NULL, 'Ruang VCon',             6, '09:00', 6, '11:00', 1, 'Rapat daring dengan Bapenda provinsi terkait PDRD.', 'PENDING', NULL, 'BELUM_DIKEMBALIKAN', 0),
-- Sedang dipinjam
('yoga.permana@djpk.test',    '081234567807', 'Laptop Editing MacBook Pro', NULL, -2, '08:00', 3, '17:00', 1, 'Editing video kaleidoskop DJPK 2026.', 'DISETUJUI', NULL, 'BELUM_DIKEMBALIKAN', 4),
('dewi.ratnasari@djpk.test',  '081234567808', 'Tripod Manfrotto',       NULL, -1, '08:00', 1, '17:00', 2, 'Dokumentasi rapat koordinasi organisasi dan tata laksana.', 'DISETUJUI', NULL, 'BELUM_DIKEMBALIKAN', 3),
-- Jatuh tempo < 24 jam
('budi.santoso@djpk.test',    '081234567801', 'Gimbal DJI RS3',         NULL, -1, '08:00', 0, '23:00', 1, 'Video liputan kunjungan kerja Pemda ke DJPK.', 'DISETUJUI', NULL, 'BELUM_DIKEMBALIKAN', 3),
('putri.anggraini@djpk.test', '081234567802', 'Kamera Sony ZV-E10',     NULL, -2, '09:00', 1, '09:00', 1, 'Konten Reels "Sehari Bersama Analis".', 'DISETUJUI', NULL, 'BELUM_DIKEMBALIKAN', 4),
-- Terlambat dikembalikan
('rizky.ramadhan@djpk.test',  '081234567803', 'Mikrofon Wireless Rode', NULL, -6, '08:00', -2, '17:00', 1, 'Wawancara narasumber untuk buletin internal.', 'DISETUJUI', NULL, 'BELUM_DIKEMBALIKAN', 8),
('nadia.safitri@djpk.test',   '081234567804', 'SSD Eksternal 1TB',      NULL, -10, '08:00', -5, '17:00', 2, 'Backup arsip foto kegiatan 2026.', 'DISETUJUI', NULL, 'BELUM_DIKEMBALIKAN', 12),
-- Ruangan terpakai minggu ini
('hendra.gunawan@djpk.test',  '081234567809', NULL, 'Ruang Kolaborasi',       0, '13:00', 0, '15:00', 1, 'Rapat persiapan Rakornas DAU.', 'DISETUJUI', NULL, 'BELUM_DIKEMBALIKAN', 3),
('maya.lestari@djpk.test',    '081234567810', NULL, 'Bioskop',                2, '09:00', 2, '12:00', 1, 'Nonton bareng film edukasi keuangan daerah.', 'DISETUJUI', NULL, 'BELUM_DIKEMBALIKAN', 2),
('agus.setiawan@djpk.test',   '081234567811', NULL, 'Area Kolaborasi Lantai 3', 1, '10:00', 1, '12:00', 1, 'Diskusi kelompok penyusunan juknis PDRD.', 'DISETUJUI', NULL, 'BELUM_DIKEMBALIKAN', 2),
('fitri.handayani@djpk.test', '081234567812', NULL, 'Ruang VCon',             3, '14:00', 3, '16:00', 1, 'Video conference dengan Kanwil DJPb.', 'DISETUJUI', NULL, 'BELUM_DIKEMBALIKAN', 1),
-- Riwayat selesai (mengisi grafik tren 6 bulan)
('budi.santoso@djpk.test',    '081234567801', 'Kamera Canon EOS R6',    NULL, -150, '08:00', -149, '17:00', 1, 'Liputan Rakernas DJPK.', 'DISETUJUI', NULL, 'DIKEMBALIKAN', 155),
('lia.amelia@djpk.test',      '081234567805', NULL, 'Ruang Kolaborasi',       -128, '09:00', -128, '12:00', 1, 'Pelatihan internal SDM.', 'DISETUJUI', NULL, 'DIKEMBALIKAN', 133),
('yoga.permana@djpk.test',    '081234567807', 'Tripod Manfrotto',       NULL, -110, '08:00', -109, '17:00', 2, 'Dokumentasi sosialisasi DAK.', 'DISETUJUI', NULL, 'DIKEMBALIKAN', 114),
('rizky.ramadhan@djpk.test',  '081234567803', NULL, 'Podcast',                -95, '10:00', -95, '12:00', 1, 'Podcast edisi pembiayaan daerah.', 'DISETUJUI', NULL, 'DIKEMBALIKAN', 99),
('dewi.ratnasari@djpk.test',  '081234567808', 'Kamera Sony ZV-E10',     NULL, -80, '08:00', -79, '17:00', 1, 'Konten HUT DJPK.', 'DISETUJUI', NULL, 'DIKEMBALIKAN', 84),
('putri.anggraini@djpk.test', '081234567802', NULL, 'Studio Foto',            -66, '13:00', -66, '16:00', 1, 'Foto produk merchandise.', 'DISETUJUI', NULL, 'DIKEMBALIKAN', 70),
('nadia.safitri@djpk.test',   '081234567804', 'Laptop Editing MacBook Pro', NULL, -52, '08:00', -48, '17:00', 1, 'Editing video tutorial aplikasi SIKD.', 'DISETUJUI', NULL, 'DIKEMBALIKAN', 55),
('hendra.gunawan@djpk.test',  '081234567809', NULL, 'Bioskop',                -40, '09:00', -40, '12:00', 1, 'Pemutaran video kinerja semester.', 'DISETUJUI', NULL, 'DIKEMBALIKAN', 44),
('fajar.nugroho@djpk.test',   '081234567806', 'Kamera Canon EOS R6',    NULL, -30, '08:00', -29, '17:00', 1, 'Liputan Bimtek PDRD.', 'DISETUJUI', NULL, 'DIKEMBALIKAN', 33),
('maya.lestari@djpk.test',    '081234567810', NULL, 'Ruang VCon',             -21, '09:00', -21, '11:00', 1, 'Rapat daring evaluasi DAK.', 'DISETUJUI', NULL, 'DIKEMBALIKAN', 24),
('budi.santoso@djpk.test',    '081234567801', 'Drone DJI Mini 4 Pro',   NULL, -14, '07:00', -14, '11:00', 1, 'Footage udara upacara HUT.', 'DISETUJUI', NULL, 'DIKEMBALIKAN', 17),
('lia.amelia@djpk.test',      '081234567805', 'Backdrop & Stand',       NULL, -8, '07:00', -7, '17:00', 1, 'Acara penganugerahan pegawai teladan.', 'DISETUJUI', NULL, 'DIKEMBALIKAN', 11),
('agus.setiawan@djpk.test',   '081234567811', 'Mikrofon Wireless Rode', NULL, -35, '08:00', -35, '16:00', 2, 'Talkshow pajak daerah.', 'DISETUJUI', NULL, 'DIKEMBALIKAN', 38),
('yoga.permana@djpk.test',    '081234567807', NULL, 'Podcast',                -12, '13:00', -12, '15:00', 1, 'Podcast edisi DAK Fisik.', 'DISETUJUI', NULL, 'DIKEMBALIKAN', 15),
-- Ditolak
('fajar.nugroho@djpk.test',   '081234567806', 'Drone DJI Mini 4 Pro',   NULL, -20, '07:00', -20, '10:00', 1, 'Dokumentasi acara keluarga besar unit.', 'DITOLAK', 'Drone hanya dapat dipinjam untuk kegiatan kedinasan resmi.', 'BELUM_DIKEMBALIKAN', 22),
('lia.amelia@djpk.test',      '081234567805', NULL, 'Studio Foto',            2, '13:00', 2, '15:00', 1, 'Foto dokumentasi tim SDM.', 'DITOLAK', 'Jadwal bentrok dengan sesi foto pimpinan. Silakan pilih tanggal lain.', 'BELUM_DIKEMBALIKAN', 2),
('yoga.permana@djpk.test',    '081234567807', 'Proyektor Epson',        NULL, -3, '08:00', -3, '12:00', 1, 'Presentasi rapat internal subdit.', 'DITOLAK', 'Proyektor sedang rusak berat dan menunggu penggantian lampu.', 'BELUM_DIKEMBALIKAN', 5),
('dewi.ratnasari@djpk.test',  '081234567808', 'Kamera Canon EOS R6',    NULL, -60, '08:00', -60, '17:00', 1, 'Liputan acara arisan kantor.', 'DITOLAK', 'Kamera sudah dijadwalkan untuk liputan pimpinan pada tanggal yang sama.', 'BELUM_DIKEMBALIKAN', 62);

INSERT INTO peminjamans (user_id, no_hp, aset_id, ruangan_id, tanggal_mulai, jam_mulai, tanggal_selesai, jam_selesai,
                         jumlah, keperluan, status, alasan_penolakan, status_pengembalian, created_at, updated_at)
SELECT u.id, t.no_hp,
       (SELECT MIN(a.id) FROM aset a WHERE a.nama_aset = t.aset),
       (SELECT MIN(r.id) FROM ruangan r WHERE r.nama_ruangan = t.ruang),
       CURDATE() + INTERVAL t.m DAY, t.jam_mulai, CURDATE() + INTERVAL t.s DAY, t.jam_selesai,
       t.jumlah, t.keperluan, t.status, t.alasan, t.kembali,
       NOW() - INTERVAL t.c DAY,
       CASE WHEN t.status = 'PENDING' THEN NOW() - INTERVAL t.c DAY ELSE NOW() - INTERVAL GREATEST(t.c - 1, 0) DAY END
FROM tmp_pinjam t
JOIN users u ON u.email = t.email
WHERE EXISTS (SELECT 1 FROM aset a WHERE a.nama_aset = t.aset)
   OR EXISTS (SELECT 1 FROM ruangan r WHERE r.nama_ruangan = t.ruang);

-- =====================================================================
-- 6. DUKUNGAN KEGIATAN (event di kalender)
-- =====================================================================
CREATE TEMPORARY TABLE tmp_dukungan (
    email VARCHAR(100), nama_event VARCHAR(200), m INT, jam TIME, lokasi VARCHAR(200),
    pejabat VARCHAR(200), peserta INT,
    op TINYINT, dg TINYINT, dg_det TEXT, ed TINYINT, ed_det TEXT, web TINYINT,
    mer TINYINT, mer_det TEXT, dok TINYINT, tim TINYINT,
    status VARCHAR(20), warna VARCHAR(10), admins VARCHAR(255), c INT
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO tmp_dukungan VALUES
('hendra.gunawan@djpk.test',  'Sosialisasi Kebijakan TKD 2027', 5, '09:00', 'Aula Mezzanine Gedung Radius Prawiro', 'Direktur Jenderal Perimbangan Keuangan', 250,
    1, 1, 'Backdrop 6x3 m, banner digital, dan bumper video pembuka.', 0, NULL, 1, 1, 'Tumbler berlogo DJPK 100 pcs.', 1, 1, 'PENDING', 'hijau', '', 1),
('maya.lestari@djpk.test',    'Rapat Koordinasi Nasional DAK Fisik', 12, '08:30', 'Hotel Bidakara, Jakarta', 'Direktur Dana Transfer Khusus', 400,
    1, 1, 'Desain ID card peserta dan materi tayang.', 1, 'Video highlight untuk Instagram & YouTube.', 1, 0, NULL, 1, 1, 'DIIDELEGASIKAN', 'biru', 'rina.kartika@djpk.test,dimas.pratama@djpk.test', 4),
('agus.setiawan@djpk.test',   'Bimbingan Teknis Pengelolaan Pajak Daerah', 8, '13:00', 'Ruang Kolaborasi', 'Direktur Pajak Daerah dan Retribusi Daerah', 80,
    1, 0, NULL, 0, NULL, 0, 0, NULL, 1, 0, 'PENDING', 'oranye', '', 0),
('fitri.handayani@djpk.test', 'Workshop Penyusunan Laporan Dana Desa', 3, '09:00', 'Area Kolaborasi Lantai 3', 'Direktur DDIOKK', 60,
    0, 1, 'Poster digital untuk publikasi internal.', 0, NULL, 1, 0, NULL, 1, 0, 'DIPROSES', 'hijau', 'dimas.pratama@djpk.test', 6),
('hendra.gunawan@djpk.test',  'Media Briefing APBN KiTa Edisi Daerah', 1, '10:00', 'Media Center Kemenkeu', 'Sekretaris Direktorat Jenderal', 50,
    1, 1, 'Slide paparan dan infografis data TKD.', 1, 'Potongan video untuk TikTok & Reels.', 1, 0, NULL, 1, 1, 'DIPROSES', 'oranye', 'rina.kartika@djpk.test,sari.wulandari@djpk.test', 5),
('maya.lestari@djpk.test',    'Town Hall Akhir Tahun DJPK', 7, '14:00', 'Auditorium Gedung Radius Prawiro', 'Direktur Jenderal Perimbangan Keuangan', 600,
    1, 1, 'Key visual acara dan template presentasi.', 1, 'Video kaleidoskop 2026.', 1, 1, 'Goodie bag untuk pegawai berprestasi.', 1, 1, 'DIIDELEGASIKAN', 'biru', 'rina.kartika@djpk.test,dimas.pratama@djpk.test,sari.wulandari@djpk.test', 3),
('agus.setiawan@djpk.test',   'FGD Evaluasi Insentif Fiskal', -10, '09:00', 'Ruang VCon', 'Direktur DDIOKK', 40,
    1, 0, NULL, 0, NULL, 1, 0, NULL, 1, 0, 'SELESAI', 'biru', 'sari.wulandari@djpk.test', 18),
('fitri.handayani@djpk.test', 'Penandatanganan Nota Kesepahaman dengan Pemprov', -25, '10:00', 'Ruang Rapat Dirjen Lantai 6', 'Direktur Jenderal Perimbangan Keuangan', 30,
    1, 1, 'Backdrop penandatanganan.', 1, 'Siaran pers dan foto untuk website.', 1, 0, NULL, 1, 1, 'SELESAI', 'coklat', 'rina.kartika@djpk.test', 32),
('hendra.gunawan@djpk.test',  'Seminar Nasional Otonomi Khusus', -40, '08:00', 'Hotel Grand Sahid, Jakarta', 'Direktur DDIOKK', 300,
    1, 1, 'Spanduk dan e-flyer.', 1, 'Video dokumentasi seminar.', 1, 1, 'Seminar kit 300 pcs.', 1, 1, 'SELESAI', 'hijau', 'dimas.pratama@djpk.test,sari.wulandari@djpk.test', 50),
('maya.lestari@djpk.test',    'Rapat Internal Subdit (Tanpa Liputan)', 15, '13:00', 'Ruang Rapat Lantai 4', NULL, 12,
    0, 0, NULL, 0, NULL, 0, 0, NULL, 1, 0, 'DITOLAK', 'coklat', '', 2),
('fitri.handayani@djpk.test', 'Sosialisasi Aplikasi SIKD Versi Baru', 20, '09:00', 'Aula Mezzanine Gedung Radius Prawiro', 'Direktur Sistem Perimbangan Keuangan', 150,
    1, 1, 'Video tutorial singkat dan poster.', 1, 'Video tutorial untuk YouTube.', 1, 0, NULL, 1, 1, 'PENDING', 'oranye', '', 1),
-- Pengajuan yang BENTROK dengan event yang sudah disetujui (muncul di tab "Bentrok Jadwal")
('agus.setiawan@djpk.test',   'Peluncuran Buku Statistik TKD 2026', 7, '14:00', 'Auditorium Gedung Radius Prawiro', 'Direktur Jenderal Perimbangan Keuangan', 200,
    1, 1, 'Backdrop peluncuran dan e-flyer.', 1, 'Video teaser buku.', 1, 1, 'Buku cetak edisi khusus 50 eks.', 1, 1, 'PENDING', 'oranye', '', 0),
('fitri.handayani@djpk.test', 'Konferensi Pers Realisasi TKD Triwulan IV', 1, '10:30', 'Media Center Kemenkeu', 'Direktur Dana Transfer Umum', 40,
    1, 1, 'Infografis realisasi TKD.', 0, NULL, 1, 0, NULL, 1, 0, 'PENDING', 'biru', '', 0),
('hendra.gunawan@djpk.test',  'Bimtek Penyusunan APBD Berbasis Kinerja', 12, '09:00', 'Ruang Kolaborasi', 'Direktur Pembiayaan dan Kapasitas Daerah', 70,
    1, 0, NULL, 0, NULL, 0, 0, NULL, 1, 0, 'PENDING', 'hijau', '', 1),
('maya.lestari@djpk.test',    'Rapat Evaluasi Kanal Media Sosial', 3, '15:00', 'Ruang VCon', NULL, 15,
    1, 0, NULL, 0, NULL, 0, 0, NULL, 1, 0, 'PENDING', 'hijau', '', 0);

INSERT INTO dukungan_kegiatans (user_id, admin_ids, admin_id, nama_event, tanggal_pelaksanaan, hari, bulan, tahun, jam_pelaksanaan,
    lokasi, pejabat_hadir, jumlah_peserta, support_operator, support_desain_grafis, detail_desain_grafis, support_editing,
    detail_editing_platform, support_konten_web, support_merchandise, detail_merchandise, support_dokumentasi, support_tim_acara,
    status, kategori_warna, created_at, updated_at)
SELECT u.id,
       (SELECT JSON_ARRAYAGG(CAST(a.id AS CHAR)) FROM users a WHERE t.admins <> '' AND FIND_IN_SET(a.email, t.admins)),
       NULL, t.nama_event, CURDATE() + INTERVAL t.m DAY,
       ELT(DAYOFWEEK(CURDATE() + INTERVAL t.m DAY), 'Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'),
       ELT(MONTH(CURDATE() + INTERVAL t.m DAY), 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'),
       YEAR(CURDATE() + INTERVAL t.m DAY), t.jam, t.lokasi, t.pejabat, t.peserta,
       t.op, t.dg, t.dg_det, t.ed, t.ed_det, t.web, t.mer, t.mer_det, t.dok, t.tim,
       t.status, t.warna, NOW() - INTERVAL t.c DAY, NOW() - INTERVAL GREATEST(t.c - 1, 0) DAY
FROM tmp_dukungan t
JOIN users u ON u.email = t.email;

-- =====================================================================
-- 7. PENGINGAT KALENDER (warna resmi: hijau/oranye/biru/coklat)
-- =====================================================================
INSERT INTO pengingat_kalenders (judul, tanggal, jam, warna, keterangan, dibuat_oleh, created_at, updated_at)
SELECT g.judul, CURDATE() + INTERVAL g.m DAY, g.jam, g.warna, g.ket, u.id, NOW(), NOW()
FROM (
              SELECT 'Rapat mingguan tim Humas' judul, 0 m, '09:00:00' jam, '#5C88D9' warna, 'Ruang Humas, bahas konten minggu depan' ket
    UNION ALL SELECT 'Deadline konten Instagram akhir tahun', 2, '17:00:00', '#E5A044', 'Kirim draf ke Kabag untuk persetujuan'
    UNION ALL SELECT 'Batas unggah laporan bulanan Humas', 9, NULL, '#E5A044', NULL
    UNION ALL SELECT 'Senam pagi bersama', -3, '07:00:00', '#6EAE78', 'Halaman gedung'
    UNION ALL SELECT 'Maintenance kamera & drone', 14, '10:00:00', '#8B654B', 'Servis berkala di vendor resmi'
    UNION ALL SELECT 'Libur Tahun Baru', DATEDIFF(MAKEDATE(YEAR(CURDATE()) + 1, 1), CURDATE()), NULL, '#6EAE78', NULL
) g
JOIN users u ON u.email = 'rina.kartika@djpk.test';

-- =====================================================================
-- 8. PUBLIKASI WEB PROFIL
-- =====================================================================
INSERT INTO publikasis (user_id, nama_kegiatan, deskripsi, what, who, when_tanggal, where_lokasi, why, how,
                        foto_kegiatan, file_pendukung, status, alasan_penolakan, created_at, updated_at)
SELECT u.id, p.nama, p.deskripsi, p.what, p.who, CURDATE() + INTERVAL p.m DAY, p.lokasi, p.why, p.how,
       NULL, NULL, p.status, p.alasan, NOW() - INTERVAL p.c DAY, NOW() - INTERVAL GREATEST(p.c - 1, 0) DAY
FROM (
              SELECT 'hendra.gunawan@djpk.test' email, 'Sosialisasi DAU 2027 di Regional Sumatera' nama,
                     'Sosialisasi alokasi DAU 2027 kepada pemerintah daerah se-Sumatera.' deskripsi,
                     'Sosialisasi kebijakan Dana Alokasi Umum 2027' what, 'Direktorat Dana Transfer Umum dan 150 perwakilan Pemda' who,
                     -6 m, 'Medan, Sumatera Utara' lokasi, 'Agar Pemda memahami formula dan penggunaan DAU 2027' why,
                     'Paparan, diskusi panel, dan klinik konsultasi' how, 'PENDING' status, NULL alasan, 2 c
    UNION ALL SELECT 'maya.lestari@djpk.test', 'Monitoring DAK Fisik Bidang Pendidikan',
                     'Kunjungan lapangan memantau pembangunan sekolah dari DAK Fisik.',
                     'Monitoring dan evaluasi DAK Fisik', 'Tim DTK bersama Dinas Pendidikan', -12, 'Kabupaten Gowa, Sulawesi Selatan',
                     'Memastikan output DAK tepat sasaran', 'Peninjauan lokasi dan wawancara pihak sekolah', 'DISETUJUI', NULL, 10
    UNION ALL SELECT 'agus.setiawan@djpk.test', 'Bimtek Optimalisasi PAD',
                     'Bimbingan teknis optimalisasi pendapatan asli daerah melalui PDRD.',
                     'Bimtek optimalisasi PAD', 'DPDRD dan 80 pegawai Bapenda', -20, 'Bandung, Jawa Barat',
                     'Meningkatkan kapasitas pengelola pajak daerah', 'Kelas teori dan praktik aplikasi', 'DISETUJUI', NULL, 18
    UNION ALL SELECT 'fitri.handayani@djpk.test', 'Rilis SIKD Versi 5',
                     'Peluncuran versi terbaru Sistem Informasi Keuangan Daerah.',
                     'Peluncuran aplikasi SIKD v5', 'DSPK dan perwakilan Pemda', -4, 'Jakarta',
                     'Meningkatkan kualitas data keuangan daerah', 'Demo aplikasi dan pelatihan singkat', 'PENDING', NULL, 1
    UNION ALL SELECT 'budi.santoso@djpk.test', 'Rapat Internal Subdit',
                     'Rapat rutin internal subdit.',
                     'Rapat rutin', 'Pegawai Subdit', -8, 'Ruang Rapat Lantai 4',
                     'Koordinasi pekerjaan', 'Rapat tatap muka', 'DITOLAK', 'Kegiatan internal rutin tidak dipublikasikan di web profil.', 7
    UNION ALL SELECT 'putri.anggraini@djpk.test', 'Penyaluran Dana Desa Tahap III',
                     'Penyaluran dana desa tahap III tepat waktu di seluruh kabupaten.',
                     'Penyaluran Dana Desa tahap III', 'DDIOKK dan KPPN', -30, 'Seluruh Indonesia',
                     'Mendukung pembangunan desa', 'Penyaluran melalui RKUD ke RKDes', 'DISETUJUI', NULL, 28
) p
JOIN users u ON u.email = p.email;

-- =====================================================================
-- 9. OPINI
--    file_naskah memakai path contoh; unggah ulang lewat form jika perlu diunduh.
-- =====================================================================
INSERT INTO opinis (user_id, judul_opini, penulis, ringkasan, file_naskah, foto_penulis, status, alasan_penolakan, created_at, updated_at)
SELECT u.id, o.judul, o.penulis, o.ringkasan, o.file, NULL, o.status, o.alasan,
       NOW() - INTERVAL o.c DAY, NOW() - INTERVAL GREATEST(o.c - 1, 0) DAY
FROM (
              SELECT 'hendra.gunawan@djpk.test' email, 'Menakar Efektivitas DAU dalam Mengurangi Ketimpangan' judul,
                     'Direktur Dana Transfer Umum' penulis,
                     'Ulasan peran DAU sebagai instrumen pemerataan kemampuan keuangan antardaerah.' ringkasan,
                     'opini/naskah/contoh-opini-dau.pdf' file, 'DISETUJUI' status, NULL alasan, 25 c
    UNION ALL SELECT 'maya.lestari@djpk.test', 'DAK Fisik dan Kualitas Layanan Dasar', 'Direktur Dana Transfer Khusus',
                     'Bagaimana DAK Fisik mendorong peningkatan layanan pendidikan dan kesehatan.',
                     'opini/naskah/contoh-opini-dak.pdf', 'PENDING', NULL, 2
    UNION ALL SELECT 'agus.setiawan@djpk.test', 'Opsen Pajak: Babak Baru Hubungan Keuangan Pusat-Daerah', 'Direktur PDRD',
                     'Dampak penerapan opsen pajak terhadap kemandirian fiskal daerah.',
                     'opini/naskah/contoh-opini-opsen.pdf', 'PENDING', NULL, 1
    UNION ALL SELECT 'fitri.handayani@djpk.test', 'Data Keuangan Daerah sebagai Kompas Kebijakan', 'Direktur SPK',
                     'Pentingnya data keuangan daerah yang andal untuk perumusan kebijakan.',
                     'opini/naskah/contoh-opini-data.pdf', 'DITOLAK', 'Naskah melebihi batas 1.200 kata. Mohon diringkas lalu ajukan ulang.', 9
) o
JOIN users u ON u.email = o.email;

-- =====================================================================
-- 10. TEMPLATE DESAIN
--     file_path memakai path contoh; unggah ulang lewat form agar bisa dipratinjau.
-- =====================================================================
INSERT INTO template_categories (nama_kategori, slug, deskripsi, created_at, updated_at) VALUES
('Presentasi',      'presentasi',    'Template slide resmi DJPK.',                  NOW(), NOW()),
('Banner & Poster', 'banner-poster', 'Banner acara, poster, dan backdrop.',        NOW(), NOW()),
('Media Sosial',    'media-sosial',  'Template feed, story, dan thumbnail video.', NOW(), NOW());

INSERT INTO template_items (category_id, judul, file_path, tipe_file, created_at, updated_at)
SELECT c.id, i.judul, i.file_path, i.tipe, NOW(), NOW()
FROM (
              SELECT 'presentasi' slug, 'Template Presentasi DJPK 2026' judul, 'templates/contoh-presentasi-djpk-2026.pptx' file_path, 'pptx' tipe
    UNION ALL SELECT 'presentasi',    'Template Paparan Pimpinan',     'templates/contoh-paparan-pimpinan.pptx', 'pptx'
    UNION ALL SELECT 'banner-poster', 'Backdrop Acara 6x3 m',          'templates/contoh-backdrop-6x3.png',      'png'
    UNION ALL SELECT 'banner-poster', 'Poster Sosialisasi A3',         'templates/contoh-poster-a3.png',         'png'
    UNION ALL SELECT 'media-sosial',  'Feed Instagram Infografis',     'templates/contoh-feed-instagram.png',    'png'
    UNION ALL SELECT 'media-sosial',  'Thumbnail YouTube',             'templates/contoh-thumbnail-youtube.png', 'png'
) i
JOIN template_categories c ON c.slug = i.slug;

-- =====================================================================
-- 11. DOKUMENTASI KEGIATAN
-- =====================================================================
INSERT INTO dokumentasi_categories (nama_kategori, slug, deskripsi, created_at, updated_at) VALUES
('Rapat Koordinasi',     'rapat-koordinasi',   'Dokumentasi rapat koordinasi internal dan nasional.', NOW(), NOW()),
('Sosialisasi & Bimtek', 'sosialisasi-bimtek', 'Dokumentasi sosialisasi kebijakan dan bimtek.',       NOW(), NOW()),
('Kunjungan Kerja',      'kunjungan-kerja',    'Dokumentasi kunjungan kerja ke daerah.',              NOW(), NOW());

INSERT INTO dokumentasi_items (category_id, judul, link_url, keterangan, created_at, updated_at)
SELECT c.id, i.judul, i.link, i.ket, NOW() - INTERVAL i.c DAY, NOW() - INTERVAL i.c DAY
FROM (
              SELECT 'rapat-koordinasi' slug, 'Rakornas DAK Fisik 2026' judul, 'https://drive.google.com/drive/folders/contoh-rakornas-dak' link, 'Foto & video, 2 hari kegiatan' ket, 40 c
    UNION ALL SELECT 'rapat-koordinasi',   'Rapat Pimpinan Triwulan IV',        'https://drive.google.com/drive/folders/contoh-rapim-tw4',       'Foto rapat dan bahan paparan', 15
    UNION ALL SELECT 'sosialisasi-bimtek', 'Seminar Nasional Otonomi Khusus',   'https://drive.google.com/drive/folders/contoh-seminar-otsus',   '312 foto, 1 video highlight', 38
    UNION ALL SELECT 'sosialisasi-bimtek', 'FGD Evaluasi Insentif Fiskal',      'https://drive.google.com/drive/folders/contoh-fgd-insentif',    NULL, 9
    UNION ALL SELECT 'sosialisasi-bimtek', 'Bimtek Optimalisasi PAD Bandung',   'https://drive.google.com/drive/folders/contoh-bimtek-pad',      'Termasuk materi narasumber', 19
    UNION ALL SELECT 'kunjungan-kerja',    'Monitoring DAK Pendidikan di Gowa', 'https://drive.google.com/drive/folders/contoh-monev-gowa',      'Foto lokasi pembangunan sekolah', 11
    UNION ALL SELECT 'kunjungan-kerja',    'Penandatanganan MoU dengan Pemprov', 'https://drive.google.com/drive/folders/contoh-mou-pemprov',    NULL, 24
) i
JOIN dokumentasi_categories c ON c.slug = i.slug;

-- =====================================================================
-- 12. NOTIFIKASI
--     url diberi akhiran #dummy agar bisa dibersihkan di bagian 0.
-- =====================================================================
-- Untuk semua Admin & Super Admin (termasuk akun lama)
INSERT INTO notifikasis (user_id, judul, pesan, url, jenis, dibaca_pada, created_at, updated_at)
SELECT u.id, n.judul, n.pesan, n.url, n.jenis,
       CASE WHEN n.dibaca THEN NOW() - INTERVAL n.menit_lalu MINUTE ELSE NULL END,
       NOW() - INTERVAL n.menit_lalu MINUTE, NOW() - INTERVAL n.menit_lalu MINUTE
FROM users u
JOIN peran p ON p.id = u.id_peran AND p.kode_peran IN ('ADMIN', 'SUPER_ADMIN')
CROSS JOIN (
              SELECT 'Pengajuan peminjaman ruangan baru' judul, 'Fajar Nugroho mengajukan peminjaman Ruang VCon.' pesan, '/admin/dashboard#dummy' url, 'info' jenis, FALSE dibaca, 20 menit_lalu
    UNION ALL SELECT 'Pengajuan peminjaman aset baru', 'Lia Amelia mengajukan peminjaman 2 unit Mikrofon Wireless Rode.', '/admin/dashboard#dummy', 'info', FALSE, 45
    UNION ALL SELECT 'Permohonan dukungan kegiatan baru', 'Agus Setiawan mengajukan dukungan untuk "Bimbingan Teknis Pengelolaan Pajak Daerah".', '/dukungan-kegiatan#dummy', 'info', FALSE, 90
    UNION ALL SELECT 'Pengembalian terlambat', 'SSD Eksternal 1TB yang dipinjam Nadia Safitri sudah lewat 5 hari dari jadwal.', '/kelola-pinjaman?tab=dipinjam#dummy', 'tolak', FALSE, 180
    UNION ALL SELECT 'Publikasi baru menunggu review', 'Fitri Handayani mengajukan publikasi "Rilis SIKD Versi 5".', '/publikasi#dummy', 'info', TRUE, 1500
    UNION ALL SELECT 'Opini baru menunggu review', 'Agus Setiawan mengajukan opini "Opsen Pajak: Babak Baru Hubungan Keuangan Pusat-Daerah".', '/opini#dummy', 'info', TRUE, 1600
) n;

-- Untuk pegawai pengaju
INSERT INTO notifikasis (user_id, judul, pesan, url, jenis, dibaca_pada, created_at, updated_at)
SELECT u.id, n.judul, n.pesan, n.url, n.jenis,
       CASE WHEN n.dibaca THEN NOW() - INTERVAL n.menit_lalu MINUTE ELSE NULL END,
       NOW() - INTERVAL n.menit_lalu MINUTE, NOW() - INTERVAL n.menit_lalu MINUTE
FROM (
              SELECT 'budi.santoso@djpk.test' email, 'Peminjaman disetujui' judul, 'Peminjaman Gimbal DJI RS3 Anda telah disetujui. Harap kembalikan hari ini pukul 23.00.' pesan, '/kelola-pinjaman?tab=dipinjam#dummy' url, 'sukses' jenis, FALSE dibaca, 30 menit_lalu
    UNION ALL SELECT 'budi.santoso@djpk.test', 'Publikasi ditolak', 'Publikasi "Rapat Internal Subdit" ditolak: kegiatan internal rutin tidak dipublikasikan.', '/publikasi#dummy', 'tolak', TRUE, 2000
    UNION ALL SELECT 'rizky.ramadhan@djpk.test', 'Pengembalian terlambat', 'Mikrofon Wireless Rode sudah melewati batas waktu pengembalian. Segera kembalikan ke Humas.', '/kelola-pinjaman?tab=dipinjam#dummy', 'tolak', FALSE, 60
    UNION ALL SELECT 'lia.amelia@djpk.test', 'Peminjaman ditolak', 'Peminjaman Studio Foto ditolak: jadwal bentrok dengan sesi foto pimpinan.', '/kelola-pinjaman?tab=ditolak#dummy', 'tolak', FALSE, 120
    UNION ALL SELECT 'yoga.permana@djpk.test', 'Peminjaman disetujui', 'Peminjaman Laptop Editing MacBook Pro Anda telah disetujui.', '/kelola-pinjaman?tab=dipinjam#dummy', 'sukses', TRUE, 5000
    UNION ALL SELECT 'maya.lestari@djpk.test', 'Status dukungan kegiatan diperbarui', 'Permohonan "Town Hall Akhir Tahun DJPK" telah didelegasikan ke tim Humas.', '/dukungan-kegiatan#dummy', 'sukses', FALSE, 240
    UNION ALL SELECT 'hendra.gunawan@djpk.test', 'Opini disetujui', 'Opini "Menakar Efektivitas DAU dalam Mengurangi Ketimpangan" telah disetujui untuk dipublikasikan.', '/opini#dummy', 'sukses', TRUE, 30000
    UNION ALL SELECT 'fitri.handayani@djpk.test', 'Opini ditolak', 'Opini "Data Keuangan Daerah sebagai Kompas Kebijakan" perlu diringkas sebelum diajukan ulang.', '/opini#dummy', 'tolak', FALSE, 600
    UNION ALL SELECT 'rina.kartika@djpk.test', 'Anda ditugaskan', 'Anda ditugaskan menangani "Rapat Koordinasi Nasional DAK Fisik".', '/dukungan-kegiatan#dummy', 'info', FALSE, 300
    UNION ALL SELECT 'dimas.pratama@djpk.test', 'Anda ditugaskan', 'Anda ditugaskan menangani "Workshop Penyusunan Laporan Dana Desa".', '/dukungan-kegiatan#dummy', 'info', TRUE, 4000
) n
JOIN users u ON u.email = n.email;

DROP TEMPORARY TABLE IF EXISTS tmp_karyawan, tmp_user, tmp_pinjam, tmp_dukungan;

COMMIT;
