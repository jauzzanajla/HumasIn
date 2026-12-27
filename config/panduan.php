<?php

/*
|--------------------------------------------------------------------------
| Panduan Penggunaan
|--------------------------------------------------------------------------
|
| Daftar alur yang tampil di menu "Panduan Penggunaan" dan dipandu langkah
| demi langkah di layar. Setiap langkah dapat berisi:
|
| - menu  : nama route; menyorot tautan route itu di sidebar lalu menunggu diklik.
| - rute  : nama route halaman tempat langkah ini berlaku (juga dipakai untuk "Buka halaman").
| - pola  : regex path halaman bila route-nya memakai parameter (mis. id ruangan).
| - el    : selector elemen yang disorot. "{url:nama.route}" diganti URL route tersebut.
| - klik  : true (atau selector) bila langkah maju otomatis saat elemen itu diklik.
|
*/

$pengaju = ['KARYAWAN', 'TU_ESELON_II'];
$semua = ['KARYAWAN', 'TU_ESELON_II', 'ADMIN', 'SUPER_ADMIN'];
$pengelola = ['ADMIN', 'SUPER_ADMIN'];

return [
    'kelompok' => [
        'pengajuan' => 'Mengajukan layanan',
        'pengelolaan' => 'Memproses layanan',
        'sistem' => 'Pengelolaan sistem',
    ],

    'alur' => [
        [
            'id' => 'pinjam-ruangan',
            'kelompok' => 'pengajuan',
            'judul' => 'Meminjam ruangan',
            'ringkas' => 'Memilih ruangan, mengecek jadwal bentrok, dan mengirim pengajuan.',
            'peran' => $semua,
            'langkah' => [
                ['menu' => 'peminjaman.index', 'judul' => 'Buka Katalog', 'teks' => 'Klik Peminjaman, lalu Katalog di sidebar.'],
                ['rute' => 'peminjaman.index', 'el' => 'a.pm-choice[href="{url:peminjaman.ruangan}"]', 'klik' => true, 'judul' => 'Pilih Peminjaman Ruangan', 'teks' => 'Klik kartu Peminjaman Ruangan untuk melihat daftar ruangan.'],
                ['rute' => 'peminjaman.ruangan', 'el' => '.rm-card:has(.rm-cta)', 'klik' => '.rm-cta', 'judul' => 'Pilih ruangan', 'teks' => 'Arahkan kursor ke kartu ruangan, lalu klik Ajukan Peminjaman. Ruangan yang tidak tersedia tidak bisa diajukan.'],
                ['pola' => '^/peminjaman/ruangan/\d+/ajukan$', 'el' => '.pr-grid:has([name="tanggal_mulai"])', 'judul' => 'Isi jadwal', 'teks' => 'Isi tanggal dan jam mulai serta selesai. Sistem langsung memeriksa jadwal: merah berarti bentrok dengan jadwal yang sudah disetujui, kuning berarti ada pengajuan lain yang menunggu, hijau berarti tersedia.'],
                ['pola' => '^/peminjaman/ruangan/\d+/ajukan$', 'el' => '[name="keperluan"]', 'judul' => 'Tulis keperluan', 'teks' => 'Jelaskan kegiatan yang akan dilakukan di ruangan ini.'],
                ['pola' => '^/peminjaman/ruangan/\d+/ajukan$', 'el' => '#prKirim', 'klik' => true, 'judul' => 'Kirim pengajuan', 'teks' => 'Klik Kirim Pengajuan. Statusnya Menunggu sampai admin memprosesnya.'],
                ['menu' => 'peminjaman.kelola', 'judul' => 'Pantau status', 'teks' => 'Status pengajuan ada di Kelola Pinjaman, dan Anda mendapat notifikasi saat diproses. Jika pengajuan lain di jam yang sama disetujui lebih dulu, pengajuan Anda ditolak otomatis.'],
            ],
        ],
        [
            'id' => 'pinjam-aset',
            'kelompok' => 'pengajuan',
            'judul' => 'Meminjam aset',
            'ringkas' => 'Memilih barang seperti kamera atau drone, lalu mengajukan peminjaman.',
            'peran' => $semua,
            'langkah' => [
                ['menu' => 'peminjaman.index', 'judul' => 'Buka Katalog', 'teks' => 'Klik Peminjaman, lalu Katalog di sidebar.'],
                ['rute' => 'peminjaman.index', 'el' => 'a.pm-choice[href="{url:peminjaman.aset}"]', 'klik' => true, 'judul' => 'Pilih Peminjaman Aset', 'teks' => 'Klik kartu Peminjaman Aset untuk melihat daftar barang.'],
                ['rute' => 'peminjaman.aset', 'el' => '.cat-card:has(.cat-cta)', 'klik' => '.cat-cta', 'judul' => 'Pilih barang', 'teks' => 'Arahkan kursor ke kartu barang, lalu klik Ajukan Peminjaman. Barang yang stoknya habis tidak bisa diajukan.'],
                ['pola' => '^/peminjaman/aset/\d+/ajukan$', 'el' => '.pa-grid:has([name="tanggal_mulai"])', 'judul' => 'Isi jadwal', 'teks' => 'Isi tanggal dan jam pemakaian. Pengajuan diterima selama stok di jam tersebut masih cukup.'],
                ['pola' => '^/peminjaman/aset/\d+/ajukan$', 'el' => '[name="keperluan"]', 'judul' => 'Tulis keperluan', 'teks' => 'Jelaskan untuk apa barang ini dipakai.'],
                ['pola' => '^/peminjaman/aset/\d+/ajukan$', 'el' => '.pa-btn[type="submit"]', 'klik' => true, 'judul' => 'Kirim pengajuan', 'teks' => 'Klik Kirim Pengajuan. Kembalikan barang tepat waktu agar tidak tercatat terlambat.'],
                ['menu' => 'peminjaman.kelola', 'judul' => 'Pantau status', 'teks' => 'Status peminjaman ada di Kelola Pinjaman. Anda mendapat notifikasi saat pengajuan disetujui atau ditolak.'],
            ],
        ],
        [
            'id' => 'ajukan-publikasi',
            'kelompok' => 'pengajuan',
            'judul' => 'Mengajukan publikasi web',
            'ringkas' => 'Meminta kegiatan unit dipublikasikan di Web Profil DJPK.',
            'peran' => $pengaju,
            'langkah' => [
                ['menu' => 'publikasi.index', 'judul' => 'Buka Publikasi', 'teks' => 'Klik Publikasi, lalu Publikasi Web Profil DJPK di sidebar.'],
                ['rute' => 'publikasi.index', 'el' => 'a.pb-add', 'klik' => true, 'judul' => 'Ajukan publikasi baru', 'teks' => 'Klik Ajukan Publikasi Baru.'],
                ['rute' => 'publikasi.create', 'el' => '[name="nama_kegiatan"]', 'judul' => 'Nama dan deskripsi kegiatan', 'teks' => 'Isi nama kegiatan dan deskripsinya.'],
                ['rute' => 'publikasi.create', 'el' => '[name="what"]', 'judul' => 'Lengkapi 5W1H', 'teks' => 'Isi apa, siapa, kapan, di mana, mengapa, dan bagaimana kegiatan berlangsung. Bahan ini dipakai Humas untuk menulis berita.'],
                ['rute' => 'publikasi.create', 'el' => '[name="foto_kegiatan"]', 'judul' => 'Unggah foto', 'teks' => 'Foto kegiatan wajib diunggah (JPG atau PNG). File pendukung boleh dilampirkan bila ada.'],
                ['rute' => 'publikasi.create', 'el' => '.pc-btn[type="submit"]', 'klik' => true, 'judul' => 'Kirim permintaan', 'teks' => 'Klik Kirim Permintaan Publikasi. Admin akan menerbitkan atau menolaknya, dan Anda mendapat notifikasi.'],
            ],
        ],
        [
            'id' => 'kirim-opini',
            'kelompok' => 'pengajuan',
            'judul' => 'Mengirim naskah opini',
            'ringkas' => 'Mengirim naskah opini pejabat untuk dipublikasikan.',
            'peran' => $pengaju,
            'langkah' => [
                ['menu' => 'opini.index', 'judul' => 'Buka Opini', 'teks' => 'Klik Publikasi, lalu Opini di sidebar.'],
                ['rute' => 'opini.index', 'el' => 'a.op-add', 'klik' => true, 'judul' => 'Kirim opini baru', 'teks' => 'Klik Kirim Opini Baru.'],
                ['rute' => 'opini.create', 'el' => '[name="judul_opini"]', 'judul' => 'Judul dan ringkasan', 'teks' => 'Isi judul opini dan ringkasan isinya.'],
                ['rute' => 'opini.create', 'el' => '[name="penulis"]', 'judul' => 'Penulis', 'teks' => 'Tulis nama lengkap penulis beserta gelarnya. Foto penulis boleh ditambahkan.'],
                ['rute' => 'opini.create', 'el' => '[name="file_naskah"]', 'judul' => 'Unggah naskah', 'teks' => 'Unggah naskah final dalam format PDF atau Word.'],
                ['rute' => 'opini.create', 'el' => '.oc-btn[type="submit"]', 'klik' => true, 'judul' => 'Kirim naskah', 'teks' => 'Klik Kirim Materi Opini. Anda mendapat notifikasi saat naskah diterbitkan atau ditolak.'],
            ],
        ],
        [
            'id' => 'ajukan-event',
            'kelompok' => 'pengajuan',
            'judul' => 'Mengajukan dukungan kegiatan',
            'ringkas' => 'Meminta dukungan Humas, seperti dokumentasi atau desain, untuk acara unit.',
            'peran' => $pengaju,
            'langkah' => [
                ['menu' => 'dukungan.index', 'judul' => 'Buka Event', 'teks' => 'Klik Event & Kalender, lalu Event di sidebar.'],
                ['rute' => 'dukungan.index', 'el' => 'a.ev-btn[href="{url:dukungan.create}"]', 'klik' => true, 'judul' => 'Ajukan dukungan', 'teks' => 'Klik Ajukan Dukungan.'],
                ['rute' => 'dukungan.create', 'el' => '.dk-grid:has([name="nama_event"])', 'judul' => 'Informasi event', 'teks' => 'Isi nama event, tanggal, jam, dan lokasi acara.'],
                ['rute' => 'dukungan.create', 'el' => '.dk-grid:has([name="jumlah_peserta"])', 'judul' => 'Detail acara', 'teks' => 'Isi pejabat yang hadir dan perkiraan jumlah peserta.'],
                ['rute' => 'dukungan.create', 'el' => '.dk-support', 'judul' => 'Pilih dukungan', 'teks' => 'Centang dukungan yang dibutuhkan: operator, desain grafis, editing, konten web, merchandise, dokumentasi, atau tim acara.'],
                ['rute' => 'dukungan.create', 'el' => '.dk-btn[type="submit"]', 'klik' => true, 'judul' => 'Kirim pengajuan', 'teks' => 'Klik Kirim Pengajuan Dukungan. Statusnya bisa dipantau di halaman Event, dari Menunggu sampai Selesai.'],
            ],
        ],
        [
            'id' => 'notifikasi',
            'kelompok' => 'pengajuan',
            'judul' => 'Membaca notifikasi',
            'ringkas' => 'Melihat kabar terbaru tentang pengajuan dan tugas Anda.',
            'peran' => $semua,
            'langkah' => [
                ['menu' => 'notifikasi.index', 'judul' => 'Buka Notifikasi', 'teks' => 'Klik Notifikasi di sidebar. Angka merah menunjukkan jumlah yang belum dibaca.'],
                ['rute' => 'notifikasi.index', 'el' => '.nf-item', 'judul' => 'Buka notifikasi', 'teks' => 'Setiap notifikasi berisi hasil pengajuan atau tugas baru. Klik untuk membuka halaman terkait.'],
                ['rute' => 'notifikasi.index', 'el' => 'form[action="{url:notifikasi.bacaSemua}"]', 'judul' => 'Tandai semua dibaca', 'teks' => 'Gunakan Tandai Semua Dibaca untuk membersihkan penanda belum dibaca sekaligus.'],
            ],
        ],

        [
            'id' => 'setujui-peminjaman',
            'kelompok' => 'pengelolaan',
            'judul' => 'Menyetujui peminjaman',
            'ringkas' => 'Menyetujui atau menolak pengajuan, lalu mencatat pengembalian barang.',
            'peran' => $pengelola,
            'langkah' => [
                ['menu' => 'peminjaman.kelola', 'judul' => 'Buka Kelola Pinjaman', 'teks' => 'Klik Peminjaman, lalu Kelola Pinjaman di sidebar.'],
                ['rute' => 'peminjaman.kelola', 'el' => '.pj-tabs', 'judul' => 'Kenali tab', 'teks' => 'Pengajuan berisi yang menunggu, Dipinjam berisi yang sedang dipakai, Dikembalikan berisi yang sudah selesai, Ditolak berisi yang ditolak.'],
                ['rute' => 'peminjaman.kelola', 'el' => '[data-mode="setuju"]', 'judul' => 'Setujui pengajuan', 'teks' => 'Klik Setujui, lalu Lanjutkan. Pengajuan lain yang jadwalnya bentrok otomatis ditolak, dan pengajunya diberi notifikasi.'],
                ['rute' => 'peminjaman.kelola', 'el' => '[data-mode="tolak"]', 'judul' => 'Tolak pengajuan', 'teks' => 'Klik Tolak bila pengajuan tidak bisa dipenuhi, lalu tulis alasannya.'],
                ['rute' => 'peminjaman.kelola', 'el' => '.pj-tab[href*="tab=dipinjam"]', 'judul' => 'Catat pengembalian', 'teks' => 'Saat barang atau ruangan selesai dipakai, buka tab Dipinjam dan klik Tandai Dikembalikan.'],
            ],
        ],
        [
            'id' => 'proses-publikasi',
            'kelompok' => 'pengelolaan',
            'judul' => 'Menerbitkan publikasi dan opini',
            'ringkas' => 'Meninjau permintaan publikasi dan naskah opini yang masuk.',
            'peran' => $pengelola,
            'langkah' => [
                ['menu' => 'publikasi.index', 'judul' => 'Buka Publikasi', 'teks' => 'Klik Publikasi, lalu Publikasi Web Profil DJPK di sidebar.'],
                ['rute' => 'publikasi.index', 'el' => '.pb-btn-ok', 'judul' => 'Terbitkan atau tolak', 'teks' => 'Buka detail permintaan, lalu klik Terbitkan atau Tolak. Pengaju mendapat notifikasi.'],
                ['menu' => 'opini.index', 'judul' => 'Buka Opini', 'teks' => 'Klik Opini di sidebar.'],
                ['rute' => 'opini.index', 'el' => '.op-btn-ok', 'judul' => 'Tinjau naskah', 'teks' => 'Unduh naskah untuk dibaca, lalu klik Terbitkan atau Tolak.'],
            ],
        ],
        [
            'id' => 'proses-event',
            'kelompok' => 'pengelolaan',
            'judul' => 'Memproses dukungan kegiatan',
            'ringkas' => 'Memperbarui status event dari diproses sampai selesai.',
            'peran' => ['ADMIN'],
            'langkah' => [
                ['menu' => 'dukungan.index', 'judul' => 'Buka Event', 'teks' => 'Klik Event & Kalender, lalu Event di sidebar. Event yang didelegasikan kepada Anda tampil di sini.'],
                ['rute' => 'dukungan.index', 'el' => '.btn-kelola', 'klik' => true, 'judul' => 'Kelola event', 'teks' => 'Klik Kelola pada event yang ingin diperbarui.'],
                ['rute' => 'dukungan.index', 'el' => '#manageStatus', 'judul' => 'Ubah status', 'teks' => 'Pilih Diproses saat mulai dikerjakan, lalu Selesai setelah acara rampung.'],
                ['rute' => 'dukungan.index', 'el' => '#manageForm button[type="submit"]', 'judul' => 'Simpan', 'teks' => 'Klik Simpan. Pemohon mendapat notifikasi setiap kali status berubah.'],
            ],
        ],
        [
            'id' => 'pengingat-kalender',
            'kelompok' => 'pengelolaan',
            'judul' => 'Menambah pengingat kalender',
            'ringkas' => 'Mencatat agenda di kalender dan melihat detail kegiatan.',
            'peran' => $pengelola,
            'langkah' => [
                ['menu' => 'event.index', 'judul' => 'Buka Kalender', 'teks' => 'Klik Event & Kalender, lalu Kalender di sidebar.'],
                ['rute' => 'event.index', 'el' => '[data-panduan="tambah-pengingat"]', 'judul' => 'Tambah pengingat', 'teks' => 'Klik Tambah Pengingat, lalu isi tanggal, jam, label warna, dan keterangan.'],
                ['rute' => 'event.index', 'el' => '.kl-grid', 'judul' => 'Lihat detail', 'teks' => 'Klik tanggal berwarna untuk melihat detail agenda. Hijau internal, biru eksternal, oranye penting, coklat khusus.'],
            ],
        ],
        [
            'id' => 'status-admin',
            'kelompok' => 'pengelolaan',
            'judul' => 'Memperbarui status ketersediaan',
            'ringkas' => 'Memberi tahu tim apakah Anda siap ditugaskan.',
            'peran' => $pengelola,
            'langkah' => [
                ['menu' => 'admin.status.index', 'judul' => 'Buka Status & Penugasan Admin', 'teks' => 'Klik Data & Manajemen, lalu Status & Penugasan Admin di sidebar.'],
                ['rute' => 'admin.status.index', 'el' => 'form[action="{url:admin.status.update}"]', 'judul' => 'Pilih status', 'teks' => 'Pilih Tersedia, Sibuk, atau Tugas luar, tambahkan keterangan bila perlu, lalu klik Simpan Perubahan Status. Status ini terlihat saat Super Admin memilih PIC.'],
            ],
        ],
        [
            'id' => 'kelola-aset',
            'kelompok' => 'pengelolaan',
            'judul' => 'Menambah data aset',
            'ringkas' => 'Mendaftarkan barang baru beserta jumlah, kondisi, dan fotonya.',
            'peran' => $pengelola,
            'langkah' => [
                ['menu' => 'aset.index', 'judul' => 'Buka Kelola Aset', 'teks' => 'Klik Data & Manajemen, lalu Kelola Aset di sidebar.'],
                ['rute' => 'aset.index', 'el' => 'a[href="{url:aset.create}"].mac-btn-primary', 'klik' => true, 'judul' => 'Tambah aset', 'teks' => 'Klik Tambah Aset.'],
                ['rute' => 'aset.create', 'el' => '[name="nama_aset"]', 'judul' => 'Data aset', 'teks' => 'Isi nama, status, jumlah unit, kondisi, dan deskripsi barang.'],
                ['rute' => 'aset.create', 'el' => '[name="foto"]', 'judul' => 'Foto aset', 'teks' => 'Unggah foto barang agar mudah dikenali di katalog.'],
                ['rute' => 'aset.create', 'el' => '.mac-btn[type="submit"]', 'klik' => true, 'judul' => 'Simpan', 'teks' => 'Klik Simpan Aset. Barang langsung muncul di katalog peminjaman.'],
            ],
        ],
        [
            'id' => 'rekap',
            'kelompok' => 'pengelolaan',
            'judul' => 'Melihat rekap dan mengunduh laporan',
            'ringkas' => 'Memantau tren layanan dan mengunduh data dalam format CSV.',
            'peran' => $pengelola,
            'langkah' => [
                ['menu' => 'monitoring.rekap', 'judul' => 'Buka Rekap', 'teks' => 'Klik Rekap di bagian Monitoring pada sidebar.'],
                ['rute' => 'monitoring.rekap', 'el' => '.rk-chart', 'judul' => 'Baca grafik', 'teks' => 'Grafik menunjukkan tren peminjaman enam bulan terakhir serta aset dan ruangan yang paling sering dipinjam.'],
                ['rute' => 'monitoring.rekap', 'el' => '.rk-filter', 'judul' => 'Saring data', 'teks' => 'Atur rentang tanggal atau kata kunci, lalu klik Terapkan.'],
                ['rute' => 'monitoring.rekap', 'el' => '.rk-export', 'judul' => 'Unduh laporan', 'teks' => 'Klik tombol Unduh untuk menyimpan data dalam format CSV yang bisa dibuka di Excel.'],
            ],
        ],

        [
            'id' => 'delegasi-event',
            'kelompok' => 'sistem',
            'judul' => 'Mendelegasikan dukungan kegiatan',
            'ringkas' => 'Menugaskan admin Humas sebagai PIC sebuah event.',
            'peran' => ['SUPER_ADMIN'],
            'langkah' => [
                ['menu' => 'dukungan.index', 'judul' => 'Buka Event', 'teks' => 'Klik Event & Kalender, lalu Event di sidebar.'],
                ['rute' => 'dukungan.index', 'el' => '.btn-kelola', 'klik' => true, 'judul' => 'Kelola event', 'teks' => 'Klik Kelola pada pengajuan yang menunggu. Keterangan bentrok muncul bila jadwalnya beririsan dengan event lain.'],
                ['rute' => 'dukungan.index', 'el' => '#manageKategori', 'judul' => 'Kategori warna', 'teks' => 'Pilih kategori: hijau internal, oranye penting, biru eksternal, atau coklat khusus. Warna ini dipakai di kalender.'],
                ['rute' => 'dukungan.index', 'el' => '.ev-piclist', 'judul' => 'Pilih PIC', 'teks' => 'Centang admin yang ditugaskan. Status ketersediaan tiap admin terlihat di samping namanya.'],
                ['rute' => 'dukungan.index', 'el' => '#manageStatus', 'judul' => 'Status', 'teks' => 'Pilih Didelegasikan.'],
                ['rute' => 'dukungan.index', 'el' => '#manageForm button[type="submit"]', 'judul' => 'Simpan', 'teks' => 'Klik Simpan. PIC dan pemohon langsung mendapat notifikasi.'],
            ],
        ],
        [
            'id' => 'tambah-akun',
            'kelompok' => 'sistem',
            'judul' => 'Membuat akun pengguna',
            'ringkas' => 'Membuatkan akun untuk karyawan dan menentukan perannya.',
            'peran' => ['SUPER_ADMIN'],
            'langkah' => [
                ['menu' => 'users.index', 'judul' => 'Buka Role', 'teks' => 'Klik Data & Manajemen, lalu Role di sidebar.'],
                ['rute' => 'users.index', 'el' => 'a.us-btn-primary[href="{url:users.create}"]', 'klik' => true, 'judul' => 'Tambah akun', 'teks' => 'Klik Tambah Akun.'],
                ['rute' => 'users.create', 'el' => '#search_karyawan', 'judul' => 'Pilih karyawan', 'teks' => 'Ketik nama atau NIP, lalu pilih karyawan dari daftar.'],
                ['rute' => 'users.create', 'el' => '#id_peran', 'judul' => 'Tentukan peran', 'teks' => 'Pilih peran: Karyawan, TU Eselon II, Admin, atau Super Admin. Menu yang terlihat mengikuti peran ini.'],
                ['rute' => 'users.create', 'el' => '.us-btn[type="submit"]', 'klik' => true, 'judul' => 'Simpan', 'teks' => 'Isi email dan password awal, lalu klik Simpan Akun.'],
            ],
        ],
        [
            'id' => 'kelola-karyawan',
            'kelompok' => 'sistem',
            'judul' => 'Mendaftarkan karyawan',
            'ringkas' => 'Menambah data pegawai agar bisa mengaktifkan akunnya sendiri.',
            'peran' => ['SUPER_ADMIN'],
            'langkah' => [
                ['menu' => 'karyawan.index', 'judul' => 'Buka Karyawan', 'teks' => 'Klik Data & Manajemen, lalu Karyawan di sidebar.'],
                ['rute' => 'karyawan.index', 'el' => 'a.kw-btn-primary[href="{url:karyawan.create}"]', 'judul' => 'Tambah karyawan', 'teks' => 'Klik Tambah Karyawan, lalu isi NIP, nama, email, unit, dan jabatan. Karyawan yang terdaftar bisa mengaktifkan akunnya sendiri lewat menu Aktivasi Akun di halaman login.'],
            ],
        ],
    ],
];
