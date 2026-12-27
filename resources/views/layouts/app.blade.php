<!DOCTYPE html>
<html lang="id">

<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        /* Pulihkan pilihan sembunyikan sidebar (desktop) sebelum halaman digambar */
        try { if (localStorage.getItem('humasin.sidebar') === 'hidden') document.documentElement.classList.add('sidebar-hidden'); } catch (e) {}
    </script>
    <title>@yield('title', 'HumasIn')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --c-purple: linear-gradient(135deg, #b794f6 0%, #8b5cf6 100%);
            --c-blue: linear-gradient(135deg, #8fa8ff 0%, #5b7cfa 100%);
            --c-orange: linear-gradient(135deg, #ffd36e 0%, #f7a23b 100%);
            --c-pink: linear-gradient(135deg, #ff9ad5 0%, #f2559b 100%);
            --c-primary: linear-gradient(135deg, #7c6cf6 0%, #4f8bff 100%);
        }

        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(1200px 600px at 100% 0%, rgba(124, 108, 246, .26), transparent 60%),
                radial-gradient(900px 500px at 0% 100%, rgba(79, 139, 255, .22), transparent 60%),
                linear-gradient(160deg, #e6e8ff 0%, #ede6ff 50%, #e1edff 100%);
            background-attachment: fixed;
            color: #20242b;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input, select, textarea {
            font-family: inherit;
        }

        /* =========================
            APP LAYOUT
        ========================= */
        .app {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar mengambang di left:12px dengan lebar 250px, jadi tepi kanannya di 262px. */
        .main {
            margin-left: 262px;
            width: calc(100% - 262px);
            min-height: 100vh;
            background: transparent;
        }

        /* =========================
            TOPBAR
        ========================= */
        .topbar {
            height: 68px;
            margin: 12px 16px 0;
            padding: 0 14px 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 12px;
            z-index: 200;
            background: rgba(255, 255, 255, .78);
            -webkit-backdrop-filter: blur(16px);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, .9);
            border-radius: 22px;
            box-shadow: 0 10px 30px rgba(91, 76, 196, .10), 0 1px 3px rgba(0, 0, 0, .04);
        }

        .page-heading {
            min-width: 0;
            padding-left: 14px;
            border-left: 4px solid transparent;
            border-image: linear-gradient(180deg, #8b7bf7, #4f8bff) 1;
        }

        .page-heading h1 {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.3px;
            color: #2a2660;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .page-heading p {
            font-size: 12px;
            line-height: 1.3;
            color: #8a8fb0;
            margin-top: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .topbar-divider {
            width: 1px;
            height: 28px;
            background: rgba(124, 108, 246, .15);
        }

        /* =========================
            NOTIFICATION DROPDOWN (Mac Style)
        ========================= */
        .notification-dropdown {
            position: relative;
        }

        .notification-btn {
            width: 40px;
            height: 40px;
            border: 1px solid rgba(124, 108, 246, .18);
            background: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6d5bd0;
            cursor: pointer;
            position: relative;
            transition: 0.2s ease;
            box-shadow: 0 2px 8px rgba(196, 225, 252, 0.3);
        }

        .notification-btn:hover {
            background: #f3f0ff;
            border-color: #b7a9fb;
        }

        .notification-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 7px;
            height: 7px;
            background: #f2559b;
            border: 2px solid #ffffff;
            border-radius: 50%;
        }

        .notification-menu {
            position: absolute;
            top: calc(100% + 16px);
            right: 0;
            width: 320px;
            background: #ffffff;
            border: 1px solid #d5ebfc;
            border-radius: 16px;
            box-shadow: 0 12px 35px rgba(78, 139, 188, 0.15);
            display: none;
            z-index: 9999;
            overflow: hidden;
        }

        .notification-menu.show {
            display: block;
        }

        .notif-header {
            padding: 14px 18px;
            background: var(--c-primary);
            border-bottom: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notif-title {
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
        }

        .notif-body {
            max-height: 280px;
            overflow-y: auto;
        }

        .notif-item {
            display: block;
            padding: 12px 18px;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            transition: background 0.1s;
        }

        .notif-item:hover {
            background: #f8fafc;
        }

        .notif-item-title {
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 2px;
        }

        .notif-item-desc {
            font-size: 11px;
            color: #64748b;
            line-height: 1.4;
        }

        .notif-item-time {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 4px;
        }

        /* =========================
            PROFILE NAVBAR DROPDOWN
        ========================= */
        .profile-dropdown {
            position: relative;
        }

        .profile-trigger {
            border: none;
            background: transparent;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 4px 12px 4px 4px;
            border-radius: 999px;
            transition: .2s;
        }

        .profile-trigger:hover {
            background: rgba(124, 108, 246, .08);
        }

        .top-profile-avatar,
        .top-profile-photo {
            width: 36px;
            height: 36px;
            border-radius: 50%;
        }

        .top-profile-avatar {
            background: var(--c-primary);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }

        .top-profile-photo {
            object-fit: cover;
            border: 2px solid #b7a9fb;
        }

        .top-profile-info {
            text-align: left;
            max-width: 160px;
        }

        .top-profile-name {
            font-size: 12px;
            font-weight: 600;
            color: #20242b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .top-profile-role {
            font-size: 10px;
            color: #8a99ad;
            margin-top: 2px;
            white-space: nowrap;
        }

        .profile-arrow {
            display: grid;
            place-items: center;
            color: #8a8fb0;
            transition: transform .2s ease;
        }

        .profile-arrow svg {
            width: 14px;
            height: 14px;
        }

        .profile-dropdown.open .profile-arrow {
            transform: rotate(180deg);
        }

        .profile-menu {
            position: absolute;
            top: calc(100% + 16px);
            right: 0;
            width: 250px;
            background: #ffffff;
            border: 1px solid #d5ebfc;
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(78, 139, 188, 0.12);
            padding: 8px;
            display: none;
            z-index: 9999;
        }

        .profile-menu.show {
            display: block;
        }

        .profile-menu-header {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px;
        }

        .profile-menu-avatar,
        .profile-menu-photo {
            width: 42px;
            height: 42px;
            border-radius: 50%;
        }

        .profile-menu-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--c-primary);
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
        }

        .profile-menu-photo {
            object-fit: cover;
        }

        .profile-menu-name {
            font-size: 12px;
            font-weight: 600;
            color: #20242b;
        }

        .profile-menu-role {
            font-size: 10px;
            color: #8a99ad;
            margin-top: 3px;
        }

        .profile-menu-divider {
            height: 1px;
            background: #eaf0f8;
            margin: 6px 0;
        }

        .profile-menu-item {
            display: block;
            padding: 10px;
            border-radius: 8px;
            font-size: 12px;
            color: #555b64;
            transition: .2s;
        }

        .profile-menu-item:hover {
            background: #f3f0ff;
            color: #6d5bd0;
        }

        .profile-menu form {
            margin: 0;
        }

        .profile-menu-logout {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            padding: 10px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            color: #FF99BE;
            cursor: pointer;
            transition: .2s;
            font-weight: 600;
        }

        .profile-menu-logout:hover {
            background: #fff0f5;
            color: #e06c97;
        }

        /* =========================
            CONTENT WRAPPER
        ========================= */
        .content {
            padding: 24px 16px 32px;
        }

        /* =========================
            GLOBAL COMPONENTS
        ========================= */
        .card {
            background: #ffffff;
            border: 1px solid rgba(124, 108, 246, .10);
            border-radius: 16px;
            box-shadow: 0 6px 24px rgba(91, 76, 196, 0.08);
        }

        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 12px;
            margin-bottom: 20px;
            border: 1px solid transparent;
        }

        .alert-success {
            background: #f0f7ff;
            border-color: #C2E1FC;
            color: #2b5c8f;
        }

        .alert-danger {
            background: #fff0f5;
            border-color: #FFC2D9;
            color: #a84266;
        }

        /* =========================
            TEMA GLOBAL
            Setiap halaman punya CSS sendiri dengan prefiks (pb-, pj-, rg-, ...),
            tapi pola kelasnya sama: {prefiks}-stats > {prefiks}-stat, {prefiks}-tabs > .active,
            {prefiks}-card, dst. Aturan di bawah menyeragamkan tampilannya di seluruh sistem.
            Diawali ".app .content" agar lebih kuat dari CSS halaman (.xx-page .xx-...).
        ========================= */

        /* Kartu statistik bergradasi: ungu, biru, oranye, pink */
        .app .content [class*="-stats"] > [class*="-stat"] {
            position: relative;
            overflow: hidden;
            border: 0;
            color: #ffffff;
            padding-bottom: 26px;
            box-shadow: 0 14px 28px -14px var(--glow, rgba(124, 108, 246, .55));
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .app .content [class*="-stats"] > [class*="-stat"]::before {
            content: "";
            position: absolute;
            right: -30px;
            top: -30px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .14);
            pointer-events: none;
        }
        .app .content [class*="-stats"] > [class*="-stat"]::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 8px;
            background: linear-gradient(90deg, var(--bar) 0 62%, rgba(255, 255, 255, .35) 62% 100%);
            pointer-events: none;
        }
        .app .content [class*="-stats"] > [class*="-stat"]:nth-child(4n+1) { background: var(--c-purple); --bar: #7c3aed; --glow: rgba(139, 92, 246, .6); }
        .app .content [class*="-stats"] > [class*="-stat"]:nth-child(4n+2) { background: var(--c-blue);   --bar: #3b5bdb; --glow: rgba(91, 124, 250, .6); }
        .app .content [class*="-stats"] > [class*="-stat"]:nth-child(4n+3) { background: var(--c-orange); --bar: #f08c00; --glow: rgba(247, 162, 59, .6); }
        .app .content [class*="-stats"] > [class*="-stat"]:nth-child(4n+4) { background: var(--c-pink);   --bar: #e64980; --glow: rgba(242, 85, 155, .6); }
        .app .content a[class*="-stat"]:hover { transform: translateY(-3px); }
        .app .content [class*="-stats"] > [class*="-stat"].active {
            box-shadow: 0 0 0 3px #ffffff, 0 0 0 6px rgba(108, 99, 246, .45), 0 14px 28px -14px var(--glow);
        }
        .app .content [class*="-stats"] > [class*="-stat"] [class*="-ico"] {
            position: relative;
            background: rgba(255, 255, 255, .25);
            color: #ffffff;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .35);
        }
        .app .content [class*="-stats"] > [class*="-stat"] [class*="-label"],
        .app .content [class*="-stats"] > [class*="-stat"] small {
            color: rgba(255, 255, 255, .9);
        }
        .app .content [class*="-stats"] > [class*="-stat"] [class*="-value"] {
            color: #ffffff;
        }

        /* Tab / segmented control: pill, tab aktif bergradasi */
        .app .content [class*="-tabs"],
        .app .content [class*="-switch"],
        .app .content .rk-chips {
            border-radius: 999px;
            background: #efeaff;
        }
        .app .content .rk-chips { background: transparent; }
        .app .content [class*="-tabs"] > *,
        .app .content [class*="-switch"] > * {
            border-radius: 999px;
        }
        .app .content [class*="-tabs"] > .active,
        .app .content [class*="-switch"] > .active,
        .app .content .rk-chips > .active {
            background: var(--c-primary);
            color: #ffffff;
            box-shadow: 0 6px 14px -6px rgba(108, 99, 246, .7);
        }
        .app .content [class*="-tabs"] > .active b,
        .app .content [class*="-switch"] > .active b,
        .app .content .rk-chips > .active b {
            background: rgba(255, 255, 255, .28);
            color: #ffffff;
        }

        /* Kartu & panel */
        .app .content [class$="-card"],
        .app .content [class*="-card "],
        .app .content [class$="-panel"],
        .app .content [class*="-panel "] {
            border-color: rgba(108, 99, 246, .16);
            box-shadow: 0 10px 30px rgba(76, 60, 190, .12);
        }
        .app .content [class$="-card-head"] {
            background: linear-gradient(90deg, #f1ecff, rgba(255, 255, 255, 0) 75%);
        }

        /* Tabel: header bergradasi, teks putih */
        .app .content table thead th {
            background: linear-gradient(90deg, #7c6cf6, #5b8cff);
            color: #ffffff;
            font-weight: 700;
            border-bottom: 0;
        }
        .app .content table tbody tr:nth-child(even) {
            background: #faf8ff;
        }
        .app .content table tbody tr:hover {
            background: #f0ebff;
        }

        /* Badge status: warna solid, teks putih */
        .app .content .b-green, .app .content .b-approved { background: #22a55a; color: #ffffff; }
        .app .content .b-amber, .app .content .b-yellow, .app .content .b-pending { background: #f08c00; color: #ffffff; }
        .app .content .b-red, .app .content .b-rejected { background: #e5484d; color: #ffffff; }
        .app .content .b-blue, .app .content .b-returned { background: #5b7cfa; color: #ffffff; }
        .app .content .b-orange { background: #f97316; color: #ffffff; }
        .app .content .b-indigo, .app .content .b-purple { background: #7c5cf0; color: #ffffff; }
        .app .content .b-gray, .app .content .b-grey, .app .content .b-slate { background: #6b7280; color: #ffffff; }

        /* Input: latar lavender & garis tepi yang terlihat */
        .app .content input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):not([type="color"]),
        .app .content select,
        .app .content textarea {
            border-color: #d6cdfc;
        }
        .app .content input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):not([type="color"]):focus,
        .app .content select:focus,
        .app .content textarea:focus {
            border-color: #6c63f6;
        }

        /* =========================
            POPOUT KEGIATAN KALENDER (dipakai semua kalender)
        ========================= */
        /* ===== KALENDER KOTAK (dipakai semua kalender, sama dengan landing page) ===== */
        .app .content .kal-wd { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 6px; padding: 0 16px; background: none; border: 0; }
        .app .content .kal-wd > div:nth-child(n) { padding: 4px 0 6px; text-align: center; font-size: 10.5px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: #6d5bd0; }
        .app .content .kal-tiles { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 6px; padding: 0 16px; }
        .app .content .kal-tiles > div {
            position: relative; min-width: 0; min-height: 0; aspect-ratio: 1 / .82; padding: 4px; margin: 0;
            display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px;
            border: 0; border-radius: 13px; background: #f6f3ff; color: #2a2660; box-shadow: none; overflow: hidden;
            cursor: pointer; transition: background .15s, filter .15s, transform .15s;
        }
        .app .content .kal-tiles > div:hover { background: #ebe5ff; }
        .app .content .kal-tiles > div [class$="-dn"] { display: block; min-width: 0; height: auto; margin: 0; padding: 0; background: none; border-radius: 0; color: inherit; font-size: 13.5px; font-weight: 700; line-height: 1.1; }
        .app .content .kal-tiles > div.out { opacity: .38; }
        .app .content .kal-tiles > div.today { box-shadow: inset 0 0 0 2px #6c63f6; }
        .app .content .kal-tiles > div.today [class$="-dn"]:nth-child(n) { background: none; color: inherit; }
        .app .content .kal-tiles > div.isi { background: var(--fill); color: #ffffff; box-shadow: 0 8px 16px -10px rgba(30, 20, 80, .6); }
        .app .content .kal-tiles > div.isi:hover { background: var(--fill); filter: brightness(1.08); }
        .app .content .kal-tiles > div.isi [class$="-dn"]:nth-child(n) { color: #ffffff; font-weight: 800; }
        .app .content .kal-tiles > div.isi.today { box-shadow: inset 0 0 0 2px #ffffff, 0 8px 16px -10px rgba(30, 20, 80, .6); }
        .app .content .kal-tiles > div.isi.out { opacity: .5; }
        .app .content .kal-tiles > div.sel { outline: 3px solid #2a2660; outline-offset: 1px; }
        .app .content .kal-tiles > div small { font-size: 9.5px; font-weight: 800; line-height: 1.1; opacity: .92; }
        /* Kalender besar (halaman Kalender): kotak lebih tinggi dan menampilkan judul kegiatan */
        .app .content .kal-tiles.besar > div { aspect-ratio: auto; min-height: 92px; padding: 8px 6px; }
        .app .content .kal-tiles.besar [class$="-dn"] { font-size: 16px; }
        .app .content .kal-tiles.besar [class$="-chip"] { display: block; max-width: 100%; padding: 0 2px; text-align: center; color: #ffffff; font-size: 11px; font-weight: 700; line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-shadow: none; }
        .app .content .kal-tiles.besar [class$="-more"] { font-size: 10px; font-weight: 800; color: #ffffff; opacity: .9; }
        .app .content .kal-tiles [class$="-add"] { display: none; }
        /* Kotak berlabel: nama kegiatan tampil di dalam kotak tanggal */
        .app .content .kal-tiles.berlabel > div { aspect-ratio: auto; min-height: 80px; padding: 6px 5px; align-items: stretch; justify-content: flex-start; gap: 3px; }
        .app .content .kal-tiles.berlabel > div [class$="-dn"] { text-align: center; margin-bottom: 1px; }
        .app .content .kal-tiles > div .kal-label {
            display: block; width: 100%; max-width: 100%; margin: 0; padding: 2px 6px; border-radius: 7px;
            background: rgba(255, 255, 255, .26); color: #ffffff; font-size: 10.5px; font-weight: 700; line-height: 1.4;
            text-align: left; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-shadow: none;
        }
        .app .content .kal-tiles > div .kal-label-more { display: block; text-align: center; font-size: 10px; font-weight: 800; color: #ffffff; opacity: .92; }

        /* Keterangan tanggal terpilih di bawah kalender */
        .kal-day { padding: 14px 16px 4px; }
        .kal-day-title { margin-bottom: 8px; font-size: 13.5px; font-weight: 800; color: #2a2660; }
        .kal-day-list { display: flex; flex-direction: column; gap: 10px; }
        .kal-day-item { display: flex; align-items: center; gap: 14px; width: 100%; padding: 12px 14px; border: 0; border-radius: 16px; background: var(--c); color: #ffffff; font: inherit; text-align: left; box-shadow: 0 12px 22px -14px var(--c); }
        .kal-day-item.klik { cursor: pointer; transition: transform .15s, filter .15s; }
        .kal-day-item.klik:hover { transform: translateX(3px); filter: brightness(1.05); }
        .kal-day-date { width: 50px; height: 54px; flex-shrink: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; border-radius: 13px; background: rgba(255, 255, 255, .24); box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .3); line-height: 1.1; }
        .kal-day-date b { font-size: 20px; font-weight: 800; }
        .kal-day-date small { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; opacity: .92; }
        .kal-day-info { flex: 1; min-width: 0; }
        .kal-day-name { font-size: 14.5px; font-weight: 800; line-height: 1.35; word-break: break-word; }
        .kal-day-meta { margin-top: 2px; font-size: 12px; opacity: .92; line-height: 1.5; }
        .kal-day-tag { flex-shrink: 0; padding: 4px 10px; border-radius: 999px; background: rgba(255, 255, 255, .26); font-size: 11px; font-weight: 800; }
        .kal-day-empty { padding: 14px; text-align: center; font-size: 13px; color: #55556a; border: 1.5px dashed rgba(108, 99, 246, .25); border-radius: 16px; }
        .kal-day-aksi { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 8px; margin-top: 10px; }
        .kal-day-aksi a, .kal-day-aksi button { display: inline-flex; align-items: center; height: 36px; padding: 0 16px; border: 0; border-radius: 999px; font: inherit; font-size: 12.5px; font-weight: 700; cursor: pointer; text-decoration: none; }
        .kal-day-aksi .primary { background: linear-gradient(135deg, #8b7bf7, #4f8bff); color: #ffffff; }
        .kal-day-aksi .ghost { background: #ece7ff; color: #4b3bb0; }

        .kal-pop { position: fixed; inset: 0; z-index: 99999; display: none; align-items: center; justify-content: center; padding: 20px; background: rgba(30, 20, 80, .38); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
        .kal-pop.show { display: flex; }
        .kal-pop-box { width: 460px; max-width: 100%; max-height: 88vh; display: flex; flex-direction: column; background: #ffffff; border-radius: 22px; overflow: hidden; box-shadow: 0 30px 70px rgba(30, 20, 80, .35); animation: kalPop .18s ease-out; }
        @keyframes kalPop { from { opacity: 0; transform: translateY(8px) scale(.97); } to { opacity: 1; transform: none; } }
        .kal-pop-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 18px 20px; background: linear-gradient(135deg, #7c6cf6, #4f8bff); color: #ffffff; }
        .kal-pop-date { font-size: 16px; font-weight: 800; letter-spacing: -.01em; }
        .kal-pop-sub { font-size: 12px; opacity: .9; margin-top: 2px; }
        .kal-pop-x { width: 34px; height: 34px; flex-shrink: 0; border: 0; border-radius: 50%; background: rgba(255, 255, 255, .22); color: #ffffff; font-size: 15px; cursor: pointer; }
        .kal-pop-x:hover { background: rgba(255, 255, 255, .34); }
        .kal-pop-body { padding: 16px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; }
        .kal-pop-item { padding: 14px 16px; border-radius: 16px; background: var(--c); color: #ffffff; box-shadow: 0 10px 22px -12px var(--c); }
        .kal-pop-item.klik { cursor: pointer; }
        .kal-pop-item.klik:hover { filter: brightness(1.06); }
        .kal-pop-title { font-size: 15px; font-weight: 800; line-height: 1.35; word-break: break-word; }
        .kal-pop-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
        .kal-pop-tags span { padding: 3px 9px; border-radius: 999px; background: rgba(255, 255, 255, .24); font-size: 11px; font-weight: 700; }
        .kal-pop-rows { margin-top: 10px; display: grid; gap: 6px; }
        .kal-pop-row { display: grid; grid-template-columns: 82px 1fr; gap: 8px; font-size: 12.5px; line-height: 1.45; }
        .kal-pop-row span:first-child { opacity: .85; font-weight: 600; }
        .kal-pop-row span:last-child { font-weight: 600; word-break: break-word; }
        .kal-pop-foot { display: flex; justify-content: flex-end; gap: 8px; padding: 12px 16px 16px; }
        .kal-pop-foot a, .kal-pop-foot button { display: inline-flex; align-items: center; height: 36px; padding: 0 16px; border: 0; border-radius: 999px; font: inherit; font-size: 12.5px; font-weight: 700; cursor: pointer; }
        .kal-pop-foot .primary { background: linear-gradient(135deg, #8b7bf7, #4f8bff); color: #ffffff; }
        .kal-pop-foot .ghost { background: #ece7ff; color: #4b3bb0; }

        /* =========================
            RESPONSIVE MEDIA QUERIES
        ========================= */
        /* ===== PAGINATION LARAVEL (markup Tailwind, tanpa Tailwind CSS) ===== */
        .app nav[role="navigation"] { display: block; width: 100%; }
        .app nav[role="navigation"] svg { width: 16px; height: 16px; display: block; }
        .app nav[role="navigation"] > div:first-child { display: none; }
        .app nav[role="navigation"] > div:last-child { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; }
        .app nav[role="navigation"] p { margin: 0; font-size: 12.5px; color: #55556a; }
        .app nav[role="navigation"] p .font-medium { font-weight: 700; color: #2a2660; }
        .app nav[role="navigation"] > div:last-child > div:last-child > span { display: inline-flex; flex-wrap: wrap; gap: 4px; box-shadow: none; }
        .app nav[role="navigation"] a,
        .app nav[role="navigation"] span[aria-current] > span,
        .app nav[role="navigation"] span[aria-disabled] > span {
            min-width: 34px; height: 34px; padding: 0 10px; margin: 0; display: inline-flex; align-items: center; justify-content: center;
            border: 0; border-radius: 10px; background: #efeaff; color: #4b3bb0; font-size: 13px; font-weight: 700; text-decoration: none;
        }
        .app nav[role="navigation"] a:hover { background: #e4dcff; }
        .app nav[role="navigation"] span[aria-current] > span { background: linear-gradient(135deg, #8b7bf7, #4f8bff); color: #ffffff; }
        .app nav[role="navigation"] span[aria-disabled] > span { opacity: .45; cursor: not-allowed; }

        /* ===== TAMPILKAN / SEMBUNYIKAN SIDEBAR ===== */
        .sidebar-toggle {
            width: 40px; height: 40px; flex-shrink: 0; display: grid; place-items: center;
            border: 0; border-radius: 12px; background: #efeaff; color: #4b3bb0; cursor: pointer;
            transition: background .15s, transform .15s;
        }
        .sidebar-toggle:hover { background: #e4dcff; }
        .topbar .page-heading { flex: 1; }
        .topbar { justify-content: flex-start; }
        .sidebar { transition: transform .28s ease, opacity .28s ease; }
        .main { transition: margin-left .28s ease, width .28s ease; }
        .sidebar-close { display: none; }
        .sidebar-backdrop { display: none; }

        /* Desktop: sidebar disembunyikan, konten melebar penuh */
        @media (min-width: 1025px) {
            html.sidebar-hidden .sidebar { transform: translateX(calc(-100% - 24px)); opacity: 0; pointer-events: none; }
            html.sidebar-hidden .main { margin-left: 0; width: 100%; }
        }

        /* Tablet & HP: sidebar jadi laci yang digeser masuk */
        @media (max-width: 1024px) {
            .main { margin-left: 0; width: 100%; }
            .sidebar { width: 280px; max-width: calc(100vw - 48px); transform: translateX(calc(-100% - 24px)); box-shadow: 0 24px 60px rgba(30, 20, 80, .3); }
            html.sidebar-open .sidebar { transform: none; }
            .sidebar-close { display: grid; }
            .sidebar-backdrop { position: fixed; inset: 0; z-index: 999; background: rgba(30, 20, 80, .35); -webkit-backdrop-filter: blur(3px); backdrop-filter: blur(3px); }
            html.sidebar-open .sidebar-backdrop { display: block; }
            html.sidebar-open, html.sidebar-open body { overflow: hidden; }
            .content { padding: 20px 14px 28px; }
            .topbar { margin: 12px 12px 0; padding: 0 10px 0 10px; gap: 10px; }
            .top-profile-info { display: none; }
        }

        @media (max-width: 700px) {
            .content { padding: 16px 10px 24px; }
            .topbar { height: 60px; margin: 10px 10px 0; top: 10px; border-radius: 18px; }
            .page-heading { padding-left: 10px; border-left-width: 3px; }
            .page-heading h1 { font-size: 15.5px; }
            .page-heading p { display: none; }
            .topbar-divider { display: none; }
            .topbar-right { gap: 6px; }
            .sidebar-toggle { width: 38px; height: 38px; }

            /* Dropdown notifikasi & profil memenuhi lebar layar */
            /* topbar memakai backdrop-filter, jadi posisi fixed di sini relatif terhadap topbar */
            .notification-menu, .profile-menu { position: fixed; top: 68px; left: 0; right: 0; width: auto; max-height: calc(100vh - 100px); overflow-y: auto; }

            /* Kartu statistik jadi 2 kolom, modal tidak melebihi layar */
            .app .content [class$="-stats"], .app .content [class*="-stats "] { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 10px !important; }
            .app .content [class$="-stats"] > [class*="-stat"] { padding: 14px 14px 18px; }
            .app [class$="-modal-box"], .app [class$="-box"][role="dialog"], .kal-pop-box { max-width: calc(100vw - 20px) !important; }

            /* Kalender: label disembunyikan di HP, warna kotak tetap; detail tampil di bawah kalender */
            .app .content .kal-wd, .app .content .kal-tiles { gap: 4px; padding-left: 10px; padding-right: 10px; }
            .app .content .kal-tiles.berlabel > div, .app .content .kal-tiles.besar > div { min-height: 48px; padding: 4px 2px; justify-content: center; align-items: center; border-radius: 10px; }
            .app .content .kal-tiles > div .kal-label, .app .content .kal-tiles > div .kal-label-more,
            .app .content .kal-tiles > div [class$="-more"], .app .content .kal-tiles.besar [class$="-chip"],
            .app .content .pm-page .pm-chip { display: none !important; }
            .app .content .kal-tiles > div [class$="-dn"] { font-size: 13px !important; }
            .kal-day { padding: 12px 10px 4px; }
            .kal-day-item { gap: 10px; padding: 10px 12px; }
            .kal-day-date { width: 42px; height: 46px; }
            .kal-day-tag { display: none; }
        }

        /* Tabel menjadi kartu per baris di HP (label kolom diisi otomatis lewat JS: data-label) */
        @media (max-width: 700px) {
            .app .content table.tabel-kartu { width: 100% !important; min-width: 0 !important; border-collapse: separate; border-spacing: 0; background: none; }
            .app .content table.tabel-kartu thead { display: none; }
            .app .content table.tabel-kartu tbody { display: block; padding: 10px; }
            .app .content table.tabel-kartu tr { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: 12px; row-gap: 8px; align-items: start; margin: 0 0 10px; padding: 12px 14px; background: #ffffff !important; border: 1px solid rgba(108, 99, 246, .16); border-radius: 16px; box-shadow: 0 8px 20px -14px rgba(76, 60, 190, .35); }
            .app .content table.tabel-kartu tr:last-child { margin-bottom: 0; }
            .app .content table.tabel-kartu td { display: block; min-width: 0; padding: 0 !important; border: 0 !important; text-align: left !important; white-space: normal !important; overflow-wrap: anywhere; background: none !important; width: auto !important; font-size: 13px; line-height: 1.4; }
            .app .content table.tabel-kartu td::before { content: attr(data-label); display: block; margin-bottom: 2px; font-size: 10px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; color: #8a80d0; }
            .app .content table.tabel-kartu td:not([data-label])::before { content: none; }
            .app .content table.tabel-kartu td.tk-no { display: none; }
            .app .content table.tabel-kartu td.tk-judul, .app .content table.tabel-kartu td.tk-lebar, .app .content table.tabel-kartu td.tk-aksi { grid-column: 1 / -1; }
            .app .content table.tabel-kartu td.tk-judul { order: -2; padding-bottom: 8px !important; border-bottom: 1px dashed rgba(108, 99, 246, .16) !important; font-size: 14px; font-weight: 700; color: #2a2660; }
            .app .content table.tabel-kartu td.tk-judul::before { content: none; }
            .app .content table.tabel-kartu td.tk-media { order: -3; grid-column: 1 / -1; }
            .app .content table.tabel-kartu td.tk-media::before { content: none; }
            .app .content table.tabel-kartu td.tk-media img { width: 100% !important; height: 120px !important; object-fit: cover; border-radius: 12px; }
            .app .content table.tabel-kartu td.tk-cek { order: -4; grid-column: 1 / -1; }
            .app .content table.tabel-kartu td.tk-aksi { order: 10; padding-top: 10px !important; border-top: 1px dashed rgba(108, 99, 246, .16) !important; }
            .app .content table.tabel-kartu td.tk-aksi::before { content: none; }
            .app .content table.tabel-kartu td.tk-aksi > *, .app .content table.tabel-kartu td.tk-aksi [class*="actions"] { display: flex; flex-wrap: wrap; gap: 6px; justify-content: flex-end; }
            .app .content table.tabel-kartu td.tk-aksi a, .app .content table.tabel-kartu td.tk-aksi button { min-height: 34px; padding: 6px 14px; border-radius: 10px; background: #f1edff; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; }
            .app .content table.tabel-kartu td.tk-full { display: block; grid-column: 1 / -1; text-align: center !important; }
            .app .content table.tabel-kartu td [class*="actions"] { justify-content: flex-end; flex-wrap: wrap; }
            .app nav[role="navigation"] > div:last-child { justify-content: center; text-align: center; }
        }

        /* Kenyamanan umum di HP: tab bisa digeser, tombol form selebar layar, input tidak memicu zoom */
        @media (max-width: 700px) {
            .app .content [class$="-tabs"] { display: flex !important; flex-wrap: nowrap !important; max-width: 100%; overflow-x: auto; scrollbar-width: none; -webkit-overflow-scrolling: touch; scroll-snap-type: x proximity; }
            .app .content [class$="-tabs"]::-webkit-scrollbar { display: none; }
            .app .content [class$="-tabs"] > * { flex-shrink: 0; white-space: nowrap; scroll-snap-align: start; }
            .app .content input:not([type="checkbox"]):not([type="radio"]):not([type="file"]), .app .content select, .app .content textarea { font-size: 16px !important; }
            .app .content [class$="-card-foot"], .app .content form [class$="-foot"] { display: flex; gap: 8px; padding-left: 16px !important; padding-right: 16px !important; }
            .app .content [class$="-card-foot"] > a, .app .content [class$="-card-foot"] > button,
            .app .content form [class$="-foot"] > a, .app .content form [class$="-foot"] > button { flex: 1 1 0; min-height: 44px; justify-content: center; text-align: center; }
            .app .content [class$="-card-head"] { padding-left: 16px !important; padding-right: 16px !important; }
            .app .content [class$="-card-body"] { padding-left: 16px !important; padding-right: 16px !important; }
            .app .content [class$="-header"] { gap: 12px; }
            .app .content h1[class$="-title"] { font-size: 22px !important; line-height: 1.25; }
        }

        @media (max-width: 420px) {
            .page-heading { border-left: 0; padding-left: 2px; }
            .app .content [class$="-stats"] > [class*="-stat"] [class$="-value"] { font-size: 22px !important; }
        }
    </style>

    @stack('styles')
</head>

<body>
{{-- POPOUT KEGIATAN KALENDER (dipakai kalender beranda admin, dashboard karyawan, dan halaman Event) --}}
<div class="kal-pop" id="kalPop" role="dialog" aria-modal="true" aria-labelledby="kalPopDate">
    <div class="kal-pop-box">
        <div class="kal-pop-head">
            <div>
                <div class="kal-pop-date" id="kalPopDate">—</div>
                <div class="kal-pop-sub" id="kalPopSub"></div>
            </div>
            <button type="button" class="kal-pop-x" data-kal-tutup aria-label="Tutup">&#10005;</button>
        </div>
        <div class="kal-pop-body" id="kalPopBody"></div>
        <div class="kal-pop-foot" id="kalPopFoot"></div>
    </div>
</div>

<script>
    /**
     * KalenderPopout
     *  - isiSel(events): gaya inline untuk sel tanggal berisi kegiatan, satu kotak warna penuh
     *    (beberapa kategori warna dalam satu hari dibagi menjadi pita warna).
     *  - buka(tanggal 'YYYY-MM-DD', events, opsi): tampilkan keterangan kegiatan.
     *    opsi.onPilih(ev)  : dipanggil saat kartu kegiatan diklik (opsional)
     *    opsi.aksi         : [{ label, kelas: 'primary'|'ghost', href | onKlik }]
     */
    window.KalenderPopout = (function () {
        const pop = document.getElementById('kalPop');
        const BULAN = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        const HARI = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const esc = function (t) {
            return String(t == null ? '' : t).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        };
        const warnaDari = function (ev) { return String((ev && ev.color) || '#6EAE78').toUpperCase(); };
        const jamDari = function (s) {
            s = String(s || '');
            if (s.indexOf('T') === -1) return '';
            const j = s.slice(11, 16);
            return j === '00:00' ? '' : j;
        };

        function isiSel(events) {
            const warna = [];
            events.forEach(function (e) { const w = warnaDari(e); if (warna.indexOf(w) === -1) warna.push(w); });
            if (!warna.length) return '';
            if (warna.length === 1) return '--fill:' + warna[0] + ';';
            const step = 100 / warna.length;
            const stops = warna.map(function (w, i) { return w + ' ' + (i * step) + '% ' + ((i + 1) * step) + '%'; });
            return '--fill:linear-gradient(180deg,' + stops.join(',') + ');';
        }

        function baris(label, nilai) {
            return nilai ? '<div class="kal-pop-row"><span>' + esc(label) + '</span><span>' + esc(nilai) + '</span></div>' : '';
        }

        function kartu(ev, i, bisaDiklik) {
            const p = ev.extendedProps || {};
            const jenis = p.type === 'pengingat' ? 'Pengingat' : 'Dukungan kegiatan';
            const jam = jamDari(ev.start);

            // Keterangan dukungan berformat "Lokasi: … | Pemohon: …" dipecah menjadi baris
            let rows = baris('Waktu', jam ? jam + ' WIB' : 'Sepanjang hari');
            String(p.keterangan || '').split('|').map(function (s) { return s.trim(); }).filter(Boolean).forEach(function (bagian) {
                const m = bagian.match(/^([^:]{2,20}):\s*(.*)$/);
                rows += m ? baris(m[1], m[2] || '-') : baris('Keterangan', bagian);
            });

            return '<div class="kal-pop-item' + (bisaDiklik ? ' klik' : '') + '" data-i="' + i + '" style="--c:' + warnaDari(ev) + '">' +
                '<div class="kal-pop-title">' + esc(ev.title) + '</div>' +
                '<div class="kal-pop-tags"><span>' + jenis + '</span></div>' +
                '<div class="kal-pop-rows">' + rows + '</div>' +
                '</div>';
        }

        let daftar = [], opsiAktif = {};

        function buka(tanggal, events, opsi) {
            opsiAktif = opsi || {};
            daftar = (events || []).slice().sort(function (a, b) { return String(a.start).localeCompare(String(b.start)); });

            const p = String(tanggal).split('-');
            const d = new Date(+p[0], +p[1] - 1, +p[2]);
            document.getElementById('kalPopDate').textContent = HARI[d.getDay()] + ', ' + d.getDate() + ' ' + BULAN[d.getMonth()] + ' ' + d.getFullYear();
            document.getElementById('kalPopSub').textContent = daftar.length
                ? daftar.length + ' kegiatan' + (typeof opsiAktif.onPilih === 'function' ? ' · klik kartu untuk mengubah' : '')
                : 'Tidak ada kegiatan';
            document.getElementById('kalPopBody').innerHTML = daftar.length
                ? daftar.map(function (ev, i) { return kartu(ev, i, typeof opsiAktif.onPilih === 'function'); }).join('')
                : '<div style="padding:18px;text-align:center;color:#5b5b70;font-size:13px">Tidak ada kegiatan pada tanggal ini.</div>';

            const foot = document.getElementById('kalPopFoot');
            foot.innerHTML = '';
            (opsiAktif.aksi || []).forEach(function (a) {
                const el = document.createElement(a.href ? 'a' : 'button');
                el.className = a.kelas || 'ghost';
                el.textContent = a.label;
                if (a.href) { el.href = a.href; } else { el.type = 'button'; el.addEventListener('click', function () { tutup(); a.onKlik && a.onKlik(); }); }
                foot.appendChild(el);
            });
            const tutupBtn = document.createElement('button');
            tutupBtn.type = 'button'; tutupBtn.className = 'ghost'; tutupBtn.textContent = 'Tutup';
            tutupBtn.addEventListener('click', tutup);
            foot.appendChild(tutupBtn);

            pop.classList.add('show');
        }

        function tutup() { pop.classList.remove('show'); }

        /**
         * tampilkan(elemen, tanggal|null, events, opsi): keterangan tanggal terpilih
         * ditampilkan langsung di bawah kalender (gaya sama dengan landing page).
         */
        const BLN = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        function tampilkan(el, tanggal, events, opsi) {
            if (!el) return;
            opsi = opsi || {};
            const bisaKlik = typeof opsi.onPilih === 'function';
            const list = (events || []).slice().sort(function (a, b) { return String(a.start).localeCompare(String(b.start)); });
            let html = '';

            if (!tanggal) {
                html = '<div class="kal-day-empty">' + esc(opsi.kosong || 'Klik tanggal berwarna untuk melihat agenda.') + '</div>';
            } else {
                const p = String(tanggal).split('-');
                const d = new Date(+p[0], +p[1] - 1, +p[2]);
                html = '<div class="kal-day-title">' + HARI[d.getDay()] + ', ' + d.getDate() + ' ' + BULAN[d.getMonth()] + ' ' + d.getFullYear() + '</div>';
                html += list.length ? '<div class="kal-day-list">' + list.map(function (ev, i) {
                    const pr = ev.extendedProps || {};
                    const jam = jamDari(ev.start);
                    const ket = String(pr.keterangan || '').split('|').map(function (x) { return x.trim(); }).filter(Boolean).join(' · ');
                    return '<' + (bisaKlik ? 'button type="button"' : 'div') + ' class="kal-day-item' + (bisaKlik ? ' klik' : '') + '" data-i="' + i + '" style="--c:' + warnaDari(ev) + '">' +
                        '<span class="kal-day-date"><b>' + d.getDate() + '</b><small>' + BLN[d.getMonth()] + '</small></span>' +
                        '<span class="kal-day-info"><span class="kal-day-name">' + esc(ev.title) + '</span>' +
                        '<span class="kal-day-meta" style="display:block">' + (jam ? jam + ' WIB' : 'Sepanjang hari') + (ket ? ' · ' + esc(ket) : '') + '</span></span>' +
                        '<span class="kal-day-tag">' + (pr.type === 'pengingat' ? 'Pengingat' : 'Kegiatan') + '</span>' +
                        '</' + (bisaKlik ? 'button' : 'div') + '>';
                }).join('') + '</div>' : '<div class="kal-day-empty">Tidak ada kegiatan pada tanggal ini.</div>';
            }
            el.innerHTML = html;

            if (bisaKlik) {
                el.querySelectorAll('.kal-day-item.klik').forEach(function (b) {
                    b.addEventListener('click', function () { opsi.onPilih(list[+b.dataset.i]); });
                });
            }
            if (tanggal && (opsi.aksi || []).length) {
                const box = document.createElement('div');
                box.className = 'kal-day-aksi';
                opsi.aksi.forEach(function (a) {
                    const t = document.createElement(a.href ? 'a' : 'button');
                    t.className = a.kelas || 'ghost';
                    t.textContent = a.label;
                    if (a.href) { t.href = a.href; } else { t.type = 'button'; t.addEventListener('click', function () { a.onKlik && a.onKlik(); }); }
                    box.appendChild(t);
                });
                el.appendChild(box);
            }
        }

        pop.addEventListener('click', function (e) {
            if (e.target === pop || e.target.closest('[data-kal-tutup]')) { tutup(); return; }
            const item = e.target.closest('.kal-pop-item.klik');
            if (item && typeof opsiAktif.onPilih === 'function') { const ev = daftar[+item.dataset.i]; tutup(); opsiAktif.onPilih(ev); }
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(); });

        return { isiSel: isiSel, buka: buka, tutup: tutup, tampilkan: tampilkan };
    })();
</script>

<div class="app">
    {{-- SIDEBAR --}}
    @include('layouts.sidebar')
    <div class="sidebar-backdrop" onclick="toggleSidebar(false)"></div>

    {{-- MAIN --}}
    <main class="main">
        {{-- TOPBAR --}}
        <header class="topbar">
            <button type="button" class="sidebar-toggle" onclick="toggleSidebar()" aria-label="Tampilkan/sembunyikan menu" title="Tampilkan/sembunyikan menu" aria-controls="appSidebar">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
            </button>
            <div class="page-heading">
                <h1>@yield('page-title', 'Dashboard')</h1>
                <p>@yield('page-description', 'Kelola aktivitas Humas DJPK')</p>
            </div>

            <div class="topbar-right">
                {{-- NOTIFICATION DROPDOWN --}}
                <div class="notification-dropdown">
                    <button class="notification-btn" type="button" title="Notifikasi" onclick="toggleNotificationDropdown()">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 8C18 5.79086 16.2091 4 14 4H10C7.79086 4 6 5.79086 6 8V12.5C6 14.1569 5.34315 15.6569 4.17157 16.8284L3 18H21L19.8284 16.8284C18.6569 15.6569 18 14.1569 18 12.5V8Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9 21H15" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                        
                        @auth
                            @if(auth()->user()->notifikasiBelumDibaca()->count() > 0)
                                <span class="notification-dot"></span>
                            @endif
                        @endauth
                    </button>

                    <div id="notificationDropdown" class="notification-menu">
                        <div class="notif-header">
                            <span class="notif-title">Notifikasi</span>
                            @auth
                                @if(auth()->user()->notifikasiBelumDibaca()->count() > 0)
                                    <form action="{{ route('notifikasi.bacaSemua') }}" method="POST" style="margin:0;">
                                        @csrf
                                        <button type="submit" style="background: rgba(255,255,255,.22); border: none; border-radius: 999px; padding: 4px 10px; font-size: 11px; color: #ffffff; cursor: pointer; font-weight: 600;">Tandai dibaca</button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                        <div class="notif-body">
                            @auth
                                @forelse(auth()->user()->notifikasi as $notif)
                                    <a href="{{ route('notifikasi.baca', $notif->id) }}" class="notif-item" style="background: {{ $notif->dibaca_pada ? '#ffffff' : '#f8fafc' }};">
                                        <div class="notif-item-title">{{ $notif->judul }}</div>
                                        <div class="notif-item-desc">{{ $notif->pesan }}</div>
                                        <div class="notif-item-time">{{ $notif->created_at->diffForHumans() }}</div>
                                    </a>
                                @empty
                                    <div style="padding: 24px; text-align: center; color: #8a99ad; font-size: 12px;">
                                        Belum ada notifikasi.
                                    </div>
                                @endforelse
                            @else
                                <div style="padding: 24px; text-align: center; color: #8a99ad; font-size: 12px;">
                                    Silakan masuk terlebih dahulu.
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>

                {{-- PROFILE --}}
                @auth
                    <span class="topbar-divider"></span>

                    @php
                        $topUser = auth()->user()->loadMissing(['karyawan', 'peran']);
                        $initial = strtoupper(substr($topUser->name ?? 'U', 0, 1));
                    @endphp

                    <div class="profile-dropdown">
                        <button type="button" class="profile-trigger" onclick="toggleProfileDropdown()">
                            @if($topUser->foto_profil)
                                <img src="{{ asset('storage/' . $topUser->foto_profil) }}" class="top-profile-photo" alt="Foto profil">
                            @else
                                <div class="top-profile-avatar">{{ $initial }}</div>
                            @endif

                            <div class="top-profile-info">
                                <div class="top-profile-name">{{ $topUser->name }}</div>
                                <div class="top-profile-role">{{ $topUser->peran->nama_peran ?? 'User' }}</div>
                            </div>

                            <span class="profile-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></span>
                        </button>

                        <div id="profileDropdown" class="profile-menu">
                            <div class="profile-menu-header">
                                @if($topUser->foto_profil)
                                    <img src="{{ asset('storage/' . $topUser->foto_profil) }}" class="profile-menu-photo" alt="Foto profil">
                                @else
                                    <div class="profile-menu-avatar">{{ $initial }}</div>
                                @endif
                                <div>
                                    <div class="profile-menu-name">{{ $topUser->name }}</div>
                                    <div class="profile-menu-role">{{ $topUser->peran->nama_peran ?? 'User' }}</div>
                                </div>
                            </div>

                            <div class="profile-menu-divider"></div>

                            <a href="{{ route('profile.index') }}" class="profile-menu-item">Profil Saya</a>

                            <div class="profile-menu-divider"></div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="profile-menu-logout">Keluar</button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </header>

        {{-- CONTENT --}}
        <section class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @yield('content')
        </section>
    </main>
</div>

<script>
    function toggleNotificationDropdown() {
        const notifDropdown = document.getElementById('notificationDropdown');
        const profileDropdown = document.getElementById('profileDropdown');
        
        // Tutup dropdown profil jika sedang terbuka
        if (profileDropdown) profileDropdown.classList.remove('show');
        document.querySelector('.profile-dropdown')?.classList.remove('open');

        if (notifDropdown) {
            notifDropdown.classList.toggle('show');
        }
    }

    function toggleProfileDropdown() {
        const profileDropdown = document.getElementById('profileDropdown');
        const notifDropdown = document.getElementById('notificationDropdown');
        
        // Tutup dropdown notifikasi jika sedang terbuka
        if (notifDropdown) notifDropdown.classList.remove('show');
        
        if (profileDropdown) {
            const isOpen = profileDropdown.classList.toggle('show');
            profileDropdown.closest('.profile-dropdown')?.classList.toggle('open', isOpen);
        }
    }

    // Tutup dropdown saat klik di luar area
    document.addEventListener('click', function(event) {
        const notifContainer = document.querySelector('.notification-dropdown');
        const notifDropdown = document.getElementById('notificationDropdown');
        if (notifContainer && notifDropdown && !notifContainer.contains(event.target)) {
            notifDropdown.classList.remove('show');
        }

        const profileContainer = document.querySelector('.profile-dropdown');
        const profileDropdown = document.getElementById('profileDropdown');
        if (profileContainer && profileDropdown && !profileContainer.contains(event.target)) {
            profileDropdown.classList.remove('show');
            profileContainer.classList.remove('open');
        }
    });

    /*
     * Tampilkan / sembunyikan sidebar.
     * Desktop: menyembunyikan sidebar dan melebarkan konten (diingat di localStorage).
     * Tablet & HP: membuka / menutup laci menu.
     */
    function toggleSidebar(paksa) {
        const html = document.documentElement;
        if (window.matchMedia('(max-width: 1024px)').matches) {
            const buka = typeof paksa === 'boolean' ? paksa : !html.classList.contains('sidebar-open');
            html.classList.toggle('sidebar-open', buka);
            return;
        }
        const sembunyi = typeof paksa === 'boolean' ? !paksa : !html.classList.contains('sidebar-hidden');
        html.classList.toggle('sidebar-hidden', sembunyi);
        try { localStorage.setItem('humasin.sidebar', sembunyi ? 'hidden' : 'shown'); } catch (e) {}
    }

    /*
     * Tabel ramah HP: label kolom (dari <th>) disalin ke setiap <td> sebagai data-label,
     * sehingga di layar kecil tiap baris tampil sebagai kartu.
     */
    (function () {
        /* Peran sel di kartu HP: nomor disembunyikan, aksi di bawah, judul & teks panjang selebar kartu */
        function tandai(td, label) {
            const l = label.toLowerCase().replace(/[.:]/g, '').trim();
            const teks = td.textContent.replace(/\s+/g, ' ').trim();
            if (l === 'no' || l === '#' || l === 'nomor') { td.classList.add('tk-no'); return; }
            if (l === '' && td.querySelector('input[type="checkbox"]')) { td.classList.add('tk-cek'); return; }
            if (/aksi|action|opsi/.test(l)) { td.classList.add('tk-aksi'); return; }
            if (/preview|foto|gambar/.test(l) && td.querySelector('img')) { td.classList.add('tk-media'); return; }
            if (/^(nama|pengguna|judul|kegiatan|event|peminjam|nama barang|nama ruangan|nama unit|fasilitas)/.test(l)) { td.classList.add('tk-judul'); return; }
            if (teks.length > 26 || /deskripsi|keterangan|keperluan|email|alamat|unit|subunit|bagian|nip/.test(l)) td.classList.add('tk-lebar');
        }
        function siapkan(tabel) {
            const judul = Array.from(tabel.querySelectorAll('thead th')).map(function (th) { return th.textContent.replace(/\s+/g, ' ').trim(); });
            if (!judul.length) return;
            tabel.classList.add('tabel-kartu');
            tabel.querySelectorAll('tbody tr').forEach(function (tr) {
                let i = 0;
                Array.from(tr.children).forEach(function (td) {
                    const span = td.colSpan || 1;
                    if (span > 1) { td.classList.add('tk-full'); i += span; return; }
                    if (judul[i] && !td.hasAttribute('data-label')) td.setAttribute('data-label', judul[i]);
                    tandai(td, judul[i] || '');
                    i++;
                });
                const judulSel = tr.querySelector('td.tk-judul');
                if (!judulSel) {
                    const pertama = Array.from(tr.children).find(function (td) { return !td.classList.contains('tk-no') && !td.classList.contains('tk-aksi') && !td.classList.contains('tk-media') && !td.classList.contains('tk-cek'); });
                    if (pertama) pertama.classList.add('tk-judul');
                }
            });
        }
        function jalankan() { document.querySelectorAll('.app .content table').forEach(siapkan); }
        document.addEventListener('DOMContentLoaded', function () {
            jalankan();
            const konten = document.querySelector('.app .content');
            if (konten && 'MutationObserver' in window) {
                let tunda;
                new MutationObserver(function () { clearTimeout(tunda); tunda = setTimeout(jalankan, 60); })
                    .observe(konten, { childList: true, subtree: true });
            }
        });
    })();

    // Di HP, laci menu tertutup otomatis setelah memilih menu
    document.querySelectorAll('.sidebar a[href]').forEach(function (a) {
        a.addEventListener('click', function () { document.documentElement.classList.remove('sidebar-open'); });
    });
    window.addEventListener('resize', function () {
        if (!window.matchMedia('(max-width: 1024px)').matches) document.documentElement.classList.remove('sidebar-open');
    });

    // Tutup dropdown dengan tombol Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.documentElement.classList.remove('sidebar-open');
            const notifDropdown = document.getElementById('notificationDropdown');
            const profileDropdown = document.getElementById('profileDropdown');
            if (notifDropdown) notifDropdown.classList.remove('show');
            if (profileDropdown) profileDropdown.classList.remove('show');
            document.querySelector('.profile-dropdown')?.classList.remove('open');
        }
    });
</script>

@auth
    @include('layouts._panduan-tur')
@endauth

@stack('scripts')
</body>
</html>