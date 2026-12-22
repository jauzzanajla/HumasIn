{{--
    Pencarian global menu & fitur HumasIn.
    Daftar fitur disaring sesuai role user, jadi hasil pencarian hanya
    menampilkan halaman yang memang boleh dibuka oleh user tersebut.
--}}
@php
    $searchRole = auth()->user()?->loadMissing('peran')?->peran?->kode_peran;
    $searchIsSuperAdmin = $searchRole === 'SUPER_ADMIN';
    $searchIsAdminOrSuper = in_array($searchRole, ['SUPER_ADMIN', 'ADMIN'], true);

    $searchDashboardRoute = match ($searchRole) {
        'ADMIN' => 'admin.dashboard',
        'KARYAWAN' => 'karyawan.dashboard',
        default => 'dashboard',
    };

    /** @var array<int, array{title: string, group: string, route: string, keywords: string, visible?: bool}> $searchDefinitions */
    $searchDefinitions = [
        ['title' => 'Dashboard', 'group' => 'Utama', 'route' => $searchDashboardRoute, 'keywords' => 'beranda home ringkasan statistik'],
        ['title' => 'Notifikasi', 'group' => 'Utama', 'route' => 'notifikasi.index', 'keywords' => 'pemberitahuan pesan info'],

        ['title' => 'Publikasi Web Profil DJPK', 'group' => 'Publikasi', 'route' => 'publikasi.index', 'keywords' => 'berita artikel website konten'],
        ['title' => 'Ajukan Publikasi', 'group' => 'Publikasi', 'route' => 'publikasi.create', 'keywords' => 'tambah buat publikasi baru berita artikel'],
        ['title' => 'Opini', 'group' => 'Publikasi', 'route' => 'opini.index', 'keywords' => 'opini eselon ii tulisan artikel'],
        ['title' => 'Kirim Opini', 'group' => 'Publikasi', 'route' => 'opini.create', 'keywords' => 'tambah buat opini baru tulisan'],

        ['title' => 'Dokumentasi Kegiatan', 'group' => 'Utama', 'route' => 'dokumentasi.index', 'keywords' => 'foto video galeri liputan acara'],
        ['title' => 'Media DJPK', 'group' => 'Utama', 'route' => 'media.index', 'keywords' => 'media sosial instagram youtube kanal'],

        ['title' => 'Katalog Peminjaman', 'group' => 'Peminjaman', 'route' => 'peminjaman.index', 'keywords' => 'pinjam katalog aset ruangan barang'],
        ['title' => 'Peminjaman Aset', 'group' => 'Peminjaman', 'route' => 'peminjaman.aset', 'keywords' => 'pinjam aset barang alat kamera'],
        ['title' => 'Peminjaman Ruangan', 'group' => 'Peminjaman', 'route' => 'peminjaman.ruangan', 'keywords' => 'pinjam ruangan ruang rapat studio jadwal booking'],
        ['title' => $searchIsAdminOrSuper ? 'Kelola Pinjaman' : 'Peminjaman Saya', 'group' => 'Peminjaman', 'route' => 'peminjaman.kelola', 'keywords' => 'kelola pinjaman riwayat status persetujuan peminjaman saya'],

        ['title' => 'Kalender', 'group' => 'Utama', 'route' => 'event.index', 'keywords' => 'kalender jadwal kegiatan agenda'],
        ['title' => 'Event & Dukungan Kegiatan', 'group' => 'Utama', 'route' => 'dukungan.index', 'keywords' => 'event acara dukungan pengajuan permohonan bentrok delegasi'],
        ['title' => 'Ajukan Dukungan Kegiatan', 'group' => 'Utama', 'route' => 'dukungan.create', 'keywords' => 'dukungan kegiatan permohonan liputan event ajukan'],

        ['title' => 'Template Desain', 'group' => 'Humas', 'route' => 'template.index', 'keywords' => 'template desain canva banner poster'],

        ['title' => 'Kelola Ruangan', 'group' => 'Manajemen', 'route' => 'ruangan.index', 'keywords' => 'data ruangan ruang master', 'visible' => $searchIsAdminOrSuper],
        ['title' => 'Tambah Ruangan', 'group' => 'Manajemen', 'route' => 'ruangan.create', 'keywords' => 'buat ruangan baru', 'visible' => $searchIsAdminOrSuper],
        ['title' => 'Kelola Aset', 'group' => 'Manajemen', 'route' => 'aset.index', 'keywords' => 'data aset barang inventaris alat', 'visible' => $searchIsAdminOrSuper],
        ['title' => 'Tambah Aset', 'group' => 'Manajemen', 'route' => 'aset.create', 'keywords' => 'buat aset baru barang inventaris', 'visible' => $searchIsAdminOrSuper],
        ['title' => 'Status & Penugasan Admin', 'group' => 'Manajemen', 'route' => 'admin.status.index', 'keywords' => 'status ketersediaan penugasan admin tugas', 'visible' => $searchIsAdminOrSuper],
        ['title' => 'Karyawan', 'group' => 'Manajemen', 'route' => 'karyawan.index', 'keywords' => 'data karyawan pegawai nip', 'visible' => $searchIsSuperAdmin],
        ['title' => 'Tambah Karyawan', 'group' => 'Manajemen', 'route' => 'karyawan.create', 'keywords' => 'buat karyawan baru pegawai', 'visible' => $searchIsSuperAdmin],
        ['title' => 'Unit', 'group' => 'Manajemen', 'route' => 'unit.index', 'keywords' => 'unit kerja eselon bagian', 'visible' => $searchIsSuperAdmin],
        ['title' => 'Role & Akun User', 'group' => 'Manajemen', 'route' => 'users.index', 'keywords' => 'role akun user pengguna hak akses', 'visible' => $searchIsSuperAdmin],
        ['title' => 'Tambah Akun User', 'group' => 'Manajemen', 'route' => 'users.create', 'keywords' => 'buat akun user baru pengguna', 'visible' => $searchIsSuperAdmin],
        ['title' => 'Panduan User', 'group' => 'Manajemen', 'route' => 'peran.index', 'keywords' => 'panduan peran role bantuan', 'visible' => $searchIsSuperAdmin],

        ['title' => 'Rekap Monitoring', 'group' => 'Monitoring', 'route' => 'monitoring.rekap', 'keywords' => 'rekap monitoring laporan riwayat export', 'visible' => $searchIsAdminOrSuper],

        ['title' => 'Profil Saya', 'group' => 'Akun', 'route' => 'profile.index', 'keywords' => 'profil akun saya'],
        ['title' => 'Edit Profil', 'group' => 'Akun', 'route' => 'profile.edit', 'keywords' => 'ubah profil foto nama'],
        ['title' => 'Ubah Password', 'group' => 'Akun', 'route' => 'profile.password', 'keywords' => 'ganti password kata sandi keamanan'],
    ];

    $searchItems = collect($searchDefinitions)
        ->filter(fn (array $item): bool => ($item['visible'] ?? true) && \Illuminate\Support\Facades\Route::has($item['route']))
        ->map(fn (array $item): array => [
            'title' => $item['title'],
            'group' => $item['group'],
            'url' => route($item['route']),
            'keywords' => $item['keywords'],
        ])
        ->values();
@endphp

<style>
    .global-search {
        position: relative;
        margin-top: 16px;
    }

    .global-search-box {
        display: flex;
        align-items: center;
        gap: 8px;
        height: 40px;
        padding: 0 12px;
        border: 1px solid #e1ebff;
        border-radius: 999px;
        background: #f7faff;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .global-search-box:focus-within {
        background: #ffffff;
        border-color: #2f6df0;
        box-shadow: 0 0 0 3px rgba(47, 109, 240, .12);
    }

    .global-search-icon {
        flex-shrink: 0;
        width: 15px;
        height: 15px;
        color: #6b7a90;
    }

    .global-search-input {
        flex: 1;
        min-width: 0;
        border: none;
        outline: none;
        background: transparent;
        font-size: 12px;
        color: #1f2937;
    }

    .global-search-input::placeholder { color: #94a3b8; }

    .global-search-kbd {
        flex-shrink: 0;
        padding: 2px 6px;
        border: 1px solid #d5e3ff;
        border-radius: 6px;
        background: #ffffff;
        font-size: 10px;
        font-weight: 600;
        color: #6b7a90;
    }

    .global-search-results {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        max-height: min(420px, calc(100vh - 190px));
        overflow-y: auto;
        padding: 6px;
        background: #ffffff;
        border: 1px solid #e1ebff;
        border-radius: 16px;
        box-shadow: 0 12px 32px rgba(47, 109, 240, .16);
        display: none;
        z-index: 50;
    }

    .global-search-results.show { display: block; }

    .global-search-item {
        display: block;
        padding: 9px 12px;
        border-radius: 12px;
        text-decoration: none;
        cursor: pointer;
    }

    .global-search-item:hover,
    .global-search-item.is-active { background: #f0f5ff; }

    .global-search-item-title {
        font-size: 12px;
        font-weight: 600;
        color: #1f2937;
    }

    .global-search-item-title mark {
        background: transparent;
        color: #2f6df0;
        font-weight: 700;
    }

    .global-search-item-group {
        margin-top: 2px;
        font-size: 10px;
        color: #6b7a90;
    }

    .global-search-empty {
        padding: 16px 12px;
        text-align: center;
        font-size: 12px;
        color: #6b7a90;
    }

    .global-search-results::-webkit-scrollbar { width: 4px; }
    .global-search-results::-webkit-scrollbar-thumb { background: #d5e3ff; border-radius: 10px; }
</style>

<div class="global-search" id="globalSearch">
    <div class="global-search-box">
        <svg class="global-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="7"/>
            <path d="m20 20-3.5-3.5"/>
        </svg>
        <input
            type="search"
            id="globalSearchInput"
            class="global-search-input"
            placeholder="Cari menu atau fitur..."
            autocomplete="off"
            role="combobox"
            aria-label="Cari menu atau fitur"
            aria-expanded="false"
            aria-controls="globalSearchResults"
        >
        <span class="global-search-kbd" aria-hidden="true">Ctrl K</span>
    </div>

    <div class="global-search-results" id="globalSearchResults" role="listbox"></div>
</div>

<script>
    (function () {
        const items = @json($searchItems);
        const root = document.getElementById('globalSearch');
        const input = document.getElementById('globalSearchInput');
        const results = document.getElementById('globalSearchResults');

        if (!root || !input || !results) {
            return;
        }

        let matches = [];
        let activeIndex = -1;

        const normalize = (text) => String(text || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[̀-ͯ]/g, '');

        function scoreItem(item, tokens, query) {
            const title = normalize(item.title);
            const haystack = title + ' ' + normalize(item.group) + ' ' + normalize(item.keywords);

            if (!tokens.every((token) => haystack.includes(token))) {
                return -1;
            }

            if (title.startsWith(query)) {
                return 3;
            }

            if (title.includes(query)) {
                return 2;
            }

            return tokens.every((token) => title.includes(token)) ? 1 : 0;
        }

        function buildTitle(title, query) {
            const fragment = document.createDocumentFragment();
            const index = query ? title.toLowerCase().indexOf(query) : -1;

            if (index === -1) {
                fragment.appendChild(document.createTextNode(title));

                return fragment;
            }

            const mark = document.createElement('mark');
            mark.textContent = title.slice(index, index + query.length);

            fragment.appendChild(document.createTextNode(title.slice(0, index)));
            fragment.appendChild(mark);
            fragment.appendChild(document.createTextNode(title.slice(index + query.length)));

            return fragment;
        }

        function setActive(index) {
            const nodes = results.querySelectorAll('.global-search-item');

            nodes.forEach((node, nodeIndex) => {
                const isActive = nodeIndex === index;
                node.classList.toggle('is-active', isActive);
                node.setAttribute('aria-selected', isActive ? 'true' : 'false');

                if (isActive) {
                    node.scrollIntoView({ block: 'nearest' });
                }
            });

            activeIndex = index;
        }

        function open() {
            results.classList.add('show');
            input.setAttribute('aria-expanded', 'true');
        }

        function close() {
            results.classList.remove('show');
            input.setAttribute('aria-expanded', 'false');
            activeIndex = -1;
        }

        function render() {
            const rawQuery = input.value.trim();
            const query = normalize(rawQuery);
            const tokens = query.split(/\s+/).filter(Boolean);

            matches = tokens.length === 0
                ? items.slice()
                : items
                    .map((item, order) => ({ item, order, score: scoreItem(item, tokens, query) }))
                    .filter((entry) => entry.score >= 0)
                    .sort((a, b) => b.score - a.score || a.order - b.order)
                    .map((entry) => entry.item);

            results.replaceChildren();

            if (matches.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'global-search-empty';
                empty.textContent = 'Menu atau fitur "' + rawQuery + '" tidak ditemukan.';
                results.appendChild(empty);
                activeIndex = -1;
                open();

                return;
            }

            matches.forEach((item) => {
                const link = document.createElement('a');
                link.href = item.url;
                link.className = 'global-search-item';
                link.setAttribute('role', 'option');

                const title = document.createElement('div');
                title.className = 'global-search-item-title';
                title.appendChild(buildTitle(item.title, rawQuery.toLowerCase()));

                const group = document.createElement('div');
                group.className = 'global-search-item-group';
                group.textContent = item.group;

                link.appendChild(title);
                link.appendChild(group);
                results.appendChild(link);
            });

            open();
            setActive(tokens.length === 0 ? -1 : 0);
        }

        input.addEventListener('focus', render);
        input.addEventListener('input', render);

        input.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowDown' && matches.length > 0) {
                event.preventDefault();
                if (!results.classList.contains('show')) {
                    render();
                }
                setActive((activeIndex + 1) % matches.length);
            } else if (event.key === 'ArrowUp' && matches.length > 0) {
                event.preventDefault();
                setActive(activeIndex <= 0 ? matches.length - 1 : activeIndex - 1);
            } else if (event.key === 'Enter') {
                const target = matches[activeIndex] || (input.value.trim() !== '' ? matches[0] : null);
                if (target) {
                    event.preventDefault();
                    window.location.href = target.url;
                }
            } else if (event.key === 'Escape') {
                close();
                input.blur();
            }
        });

        document.addEventListener('click', function (event) {
            if (!root.contains(event.target)) {
                close();
            }
        });

        document.addEventListener('keydown', function (event) {
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                input.focus();
                input.select();
            }
        });
    })();
</script>
