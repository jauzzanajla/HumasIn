<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HumasIn</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: linear-gradient(135deg, #8b7bf7 0%, #4f8bff 100%);
            --accent: #6c63f6;
            --accent-soft: rgba(108, 99, 246, .14);
            --text: #2a2660;
            --muted: #55556a;
            --line: #d6cdfc;
            --shadow: 0 24px 60px rgba(76, 60, 190, .16);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh; color: var(--text);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased; line-height: 1.5;
            background:
                radial-gradient(900px 520px at 100% 0%, rgba(124, 108, 246, .26), transparent 60%),
                radial-gradient(800px 480px at 0% 100%, rgba(79, 139, 255, .2), transparent 60%),
                linear-gradient(135deg, #e6e8ff 0%, #ede6ff 50%, #e1edff 100%);
        }

        a { color: inherit; text-decoration: none; }
        a:focus-visible, button:focus-visible, input:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }

        .auth { display: grid; grid-template-columns: minmax(420px, 1.05fr) 1fr; gap: 20px; min-height: 100vh; padding: 20px; }

        /* Panel kiri */
        .auth-side {
            position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; gap: 32px;
            padding: clamp(28px, 3.6vw, 56px); color: #fff; border-radius: 28px;
            background: linear-gradient(145deg, #7c5cf0 0%, #5b7cfa 55%, #4f8bff 100%);
            box-shadow: 0 30px 60px -24px rgba(76, 60, 190, .7);
        }
        .auth-side::before, .auth-side::after { content: ""; position: absolute; border-radius: 50%; pointer-events: none; }
        .auth-side::before { width: 520px; height: 520px; right: -200px; top: -180px; background: rgba(255, 255, 255, .12); }
        .auth-side::after { width: 360px; height: 360px; left: -140px; bottom: -150px; background: radial-gradient(circle, rgba(242, 85, 155, .55), transparent 70%); }
        .auth-side > * { position: relative; z-index: 1; }

        .side-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .auth-brand { font-size: 26px; font-weight: 800; letter-spacing: -.02em; }
        .auth-brand span { color: #ffd1ea; }
        .back-link { padding: 8px 14px; border-radius: 999px; background: rgba(255, 255, 255, .18); font-size: 13px; font-weight: 600; transition: background .15s; }
        .back-link:hover { background: rgba(255, 255, 255, .3); }

        .auth-hero h2 { font-size: clamp(30px, 2.9vw, 46px); line-height: 1.12; font-weight: 800; letter-spacing: -.03em; margin-bottom: 14px; }
        .auth-hero p { max-width: 500px; font-size: 15.5px; line-height: 1.7; color: rgba(255, 255, 255, .88); }

        .clock { display: inline-flex; align-items: baseline; gap: 10px; margin-top: 24px; padding: 10px 16px; border-radius: 16px; background: rgba(255, 255, 255, .16); box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .22); }
        .clock b { font-size: 26px; font-weight: 800; letter-spacing: -.02em; font-variant-numeric: tabular-nums; }
        .clock span { font-size: 13px; font-weight: 600; opacity: .9; }

        /* Kartu fitur bergradasi */
        .features { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .feat { position: relative; overflow: hidden; padding: 16px 14px 18px; border-radius: 18px; color: #fff; cursor: default; transition: transform .2s; }
        .feat:hover { transform: translateY(-4px); }
        .feat::before { content: ""; position: absolute; right: -22px; top: -22px; width: 80px; height: 80px; border-radius: 50%; background: rgba(255, 255, 255, .18); }
        .feat:nth-child(1) { background: linear-gradient(135deg, #b794f6, #8b5cf6); }
        .feat:nth-child(2) { background: linear-gradient(135deg, #ffd36e, #f7a23b); }
        .feat:nth-child(3) { background: linear-gradient(135deg, #ff9ad5, #f2559b); }
        .feat-icon { position: relative; width: 36px; height: 36px; display: grid; place-items: center; margin-bottom: 10px; border-radius: 12px; background: rgba(255, 255, 255, .26); }
        .feat-icon svg { width: 18px; height: 18px; }
        .feat b { position: relative; display: block; font-size: 14px; font-weight: 800; }
        .feat small { position: relative; display: block; margin-top: 2px; font-size: 12px; line-height: 1.45; opacity: .92; }

        /* Tips berganti */
        .tip { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border-radius: 16px; background: rgba(255, 255, 255, .14); font-size: 13px; }
        .tip-badge { flex-shrink: 0; padding: 3px 10px; border-radius: 999px; background: #fff; color: #5b4bc9; font-size: 11px; font-weight: 800; }
        .tip-text { transition: opacity .3s; }

        /* Panel kanan */
        .auth-main { display: flex; align-items: center; justify-content: center; padding: 24px; }
        .auth-card { width: 100%; max-width: 440px; padding: 38px; background: rgba(255, 255, 255, .92); -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); border: 1px solid #fff; border-radius: 26px; box-shadow: var(--shadow); }

        .card-brand { display: none; margin-bottom: 22px; text-align: center; font-size: 28px; font-weight: 800; letter-spacing: -.02em; }
        .card-brand span { background: linear-gradient(135deg, #f2559b, #8b5cf6); -webkit-background-clip: text; background-clip: text; color: transparent; }

        .greet { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 12px; padding: 5px 12px; border-radius: 999px; background: #efeaff; color: #5b4bc9; font-size: 12px; font-weight: 700; }
        .auth-title { font-size: 24px; font-weight: 800; letter-spacing: -.02em; margin-bottom: 6px; }
        .auth-desc { font-size: 13.5px; color: var(--muted); line-height: 1.6; margin-bottom: 24px; }

        /* Alert */
        .alert { display: flex; gap: 10px; align-items: flex-start; margin-bottom: 18px; padding: 12px 14px; border-radius: 14px; font-size: 13px; line-height: 1.5; font-weight: 500; }
        .alert svg { width: 16px; height: 16px; flex-shrink: 0; margin-top: 2px; }
        .alert-error { background: #fdecef; border: 1px solid #f7b9c6; color: #c2304f; }
        .alert-success { background: #e7f7ec; border: 1px solid #a9e2bb; color: #1f7a38; }

        /* Form */
        .form-group { margin-bottom: 16px; }
        .form-label { display: flex; justify-content: space-between; margin-bottom: 7px; font-size: 12.5px; font-weight: 700; color: var(--text); }
        .form-label small { font-weight: 600; color: #7a70c8; }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: #7a70c8; pointer-events: none; transition: color .15s; }
        .form-input {
            width: 100%; height: 48px; padding: 0 14px 0 42px; border-radius: 14px;
            border: 1.5px solid var(--line); background: #f6f3ff; color: var(--text);
            font: inherit; font-size: 14px; outline: none; transition: background .15s, box-shadow .15s, border-color .15s;
        }
        .form-input::placeholder { color: #9a8fd6; }
        .form-input:focus { background: #fff; border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-soft); }
        .input-wrap:focus-within .input-icon { color: var(--accent); }
        .form-input.is-invalid { border-color: #f08aa0; background: #fff5f7; }
        .form-input.is-invalid:focus { border-color: #c2304f; box-shadow: 0 0 0 4px rgba(194, 48, 79, .12); }
        .has-toggle .form-input { padding-right: 46px; }
        .toggle-pw { position: absolute; top: 50%; right: 8px; transform: translateY(-50%); width: 34px; height: 34px; display: grid; place-items: center; border: 0; border-radius: 10px; background: transparent; color: #7a70c8; cursor: pointer; }
        .toggle-pw:hover { background: #efeaff; color: #5b4bc9; }
        .toggle-pw svg { width: 18px; height: 18px; }
        .toggle-pw [hidden] { display: none; }
        .hint { display: none; margin-top: 6px; font-size: 12px; font-weight: 600; color: #b26a00; }
        .hint.show { display: block; }

        .btn { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; height: 48px; border: 0; border-radius: 14px; font: inherit; font-size: 14.5px; font-weight: 700; cursor: pointer; transition: filter .15s, transform .15s, box-shadow .15s; }
        .btn-primary { margin-top: 6px; background: var(--primary); color: #fff; box-shadow: 0 14px 26px -12px rgba(108, 99, 246, .8); }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 18px 30px -12px rgba(108, 99, 246, .9); }
        .btn-primary:disabled { opacity: .75; cursor: wait; transform: none; }
        .btn-ghost { background: #efeaff; color: #4b3bb0; }
        .btn-ghost:hover { background: #e4dcff; }
        .spin { width: 16px; height: 16px; border: 2px solid rgba(255, 255, 255, .45); border-top-color: #fff; border-radius: 50%; animation: spin .7s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .divider { display: flex; align-items: center; gap: 12px; margin: 22px 0; font-size: 12px; font-weight: 600; color: #7a70c8; }
        .divider::before, .divider::after { content: ""; flex: 1; height: 1px; background: var(--line); }

        .card-foot { margin-top: 18px; text-align: center; font-size: 12.5px; color: var(--muted); }
        .card-foot a { color: #5b4bc9; font-weight: 700; }
        .card-foot a:hover { text-decoration: underline; }

        @media (max-width: 1100px) {
            .features { grid-template-columns: 1fr; }
            .feat { display: flex; align-items: center; gap: 12px; padding: 12px 14px; }
            .feat-icon { margin: 0; flex-shrink: 0; }
        }
        @media (max-width: 900px) {
            .auth { grid-template-columns: 1fr; padding: 0; }
            .auth-side { display: none; }
            .card-brand { display: block; }
            .auth-main { padding: 24px 16px; }
        }
        @media (max-width: 480px) {
            .auth-card { padding: 28px 22px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .form-input, .btn, .feat, .tip-text { transition: none; }
            .spin { animation: none; }
        }
    </style>
</head>

<body>

<div class="auth">

    {{-- PANEL KIRI (desktop) --}}
    <aside class="auth-side">
        <div class="side-top">
            <div class="auth-brand">Humas<span>In</span></div>
            <a href="{{ route('landing') }}" class="back-link">Kembali ke beranda</a>
        </div>

        <div class="auth-hero">
            <h2>Kelola aktivitas Humas lebih terintegrasi</h2>
            <p>Sistem informasi untuk mendukung kegiatan, dokumentasi, peminjaman aset dan ruangan, serta layanan Humas di lingkungan DJPK.</p>
            <div class="clock" aria-live="off">
                <b id="jam">{{ now()->format('H:i') }}</b>
                <span id="tanggal">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>

        <div>
            <div class="features">
                <div class="feat">
                    <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></div>
                    <div><b>Event &amp; Kalender</b><small>Ajukan dan pantau dukungan kegiatan</small></div>
                </div>
                <div class="feat">
                    <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8 12 3 3 8l9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8M12 13v8"/></svg></div>
                    <div><b>Peminjaman</b><small>Pinjam aset dan ruangan Humas</small></div>
                </div>
                <div class="feat">
                    <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></div>
                    <div><b>Dokumentasi</b><small>Arsip kegiatan dan template desain</small></div>
                </div>
            </div>

            <div class="tip" style="margin-top: 14px;">
                <span class="tip-badge">Tips</span>
                <span class="tip-text" id="tipText">Masukkan NIP berupa angka saja, tanpa spasi atau titik.</span>
            </div>
        </div>
    </aside>


    {{-- PANEL KANAN: FORM --}}
    <main class="auth-main">
        <div class="auth-card">

            <div class="card-brand">Humas<span>In</span></div>

            <div class="greet" id="sapaan">Selamat datang</div>
            <h1 class="auth-title">Masuk ke HumasIn</h1>
            <p class="auth-desc">Masukkan email, NIP, dan password untuk mengakses sistem.</p>

            {{-- NOTIFIKASI --}}
            @if (session('success') || session('status'))
                <div class="alert alert-success" role="status">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>
                    <span>{{ session('success') ?? session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- FORM --}}
            <form id="loginForm" action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        <input type="email" id="email" name="email"
                               class="form-input @error('email') is-invalid @enderror"
                               placeholder="Masukkan email" value="{{ old('email') }}"
                               autocomplete="username" autofocus required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="nip" class="form-label">NIP <small id="nipCount"></small></label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="11" r="2.5"/><path d="M5.5 16.5a4 4 0 0 1 7 0M15 9h3M15 13h3"/></svg>
                        <input type="text" id="nip" name="nip"
                               class="form-input @error('nip') is-invalid @enderror"
                               placeholder="Masukkan NIP" value="{{ old('nip') }}"
                               inputmode="numeric" autocomplete="off" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-wrap has-toggle">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                        <input type="password" id="password" name="password"
                               class="form-input @error('password') is-invalid @enderror"
                               placeholder="Masukkan password" autocomplete="current-password" required>
                        <button type="button" class="toggle-pw" id="togglePassword" aria-label="Tampilkan password">
                            <span class="eye-on">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            </span>
                            <span class="eye-off" hidden>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"/><path d="M10.6 6.1A10 10 0 0 1 12 6c6.5 0 10 6 10 6a17 17 0 0 1-3.2 3.9M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a9.7 9.7 0 0 0 4.4-1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                            </span>
                        </button>
                    </div>
                    <div class="hint" id="capsHint">Caps Lock sedang aktif.</div>
                </div>

                <button type="submit" class="btn btn-primary" id="btnMasuk">Masuk</button>
            </form>

            <div class="divider">Karyawan baru?</div>

            <a href="{{ route('activation.show') }}" class="btn btn-ghost">Aktivasi Akun Karyawan</a>

            <div class="card-foot"><a href="{{ route('landing') }}">Lihat agenda dan status ruangan hari ini</a></div>

           
        </div>
    </main>

</div>

<script>
(function () {
    const pw = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');
    const form = document.getElementById('loginForm');
    const btn = document.getElementById('btnMasuk');

    // Tampilkan / sembunyikan password
    toggle.addEventListener('click', function () {
        const tampil = pw.type === 'password';
        pw.type = tampil ? 'text' : 'password';
        toggle.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
        toggle.querySelector('.eye-on').hidden = tampil;
        toggle.querySelector('.eye-off').hidden = !tampil;
    });

    // Peringatan Caps Lock
    const caps = document.getElementById('capsHint');
    ['keydown', 'keyup'].forEach(function (ev) {
        pw.addEventListener(ev, function (e) {
            if (e.getModifierState) caps.classList.toggle('show', e.getModifierState('CapsLock'));
        });
    });
    pw.addEventListener('blur', function () { caps.classList.remove('show'); });

    // NIP hanya angka + penghitung digit
    const nip = document.getElementById('nip');
    const nipCount = document.getElementById('nipCount');
    function hitungNip() {
        nip.value = nip.value.replace(/\D/g, '');
        nipCount.textContent = nip.value.length ? nip.value.length + ' digit' : '';
    }
    nip.addEventListener('input', hitungNip);
    hitungNip();

    // Sapaan sesuai waktu
    const jamSekarang = new Date().getHours();
    document.getElementById('sapaan').textContent =
        jamSekarang < 11 ? 'Selamat pagi' : jamSekarang < 15 ? 'Selamat siang' : jamSekarang < 18 ? 'Selamat sore' : 'Selamat malam';

    // Jam langsung (panel kiri)
    const HARI = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const BULAN = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const elJam = document.getElementById('jam');
    const elTgl = document.getElementById('tanggal');
    function tik() {
        const n = new Date();
        elJam.textContent = String(n.getHours()).padStart(2, '0') + ':' + String(n.getMinutes()).padStart(2, '0');
        elTgl.textContent = HARI[n.getDay()] + ', ' + n.getDate() + ' ' + BULAN[n.getMonth()] + ' ' + n.getFullYear();
    }
    if (elJam) { tik(); setInterval(tik, 10000); }

    // Tips bergantian
    const tips = [
        'Masukkan NIP berupa angka saja, tanpa spasi atau titik.',
        'Karyawan baru? Aktifkan akun lebih dulu melalui tombol Aktivasi.',
        'Cek ketersediaan ruangan di beranda sebelum mengajukan peminjaman.',
        'Status pengajuan dukungan kegiatan dapat dipantau di menu Event & Kalender.'
    ];
    const tipEl = document.getElementById('tipText');
    let tipKe = 0;
    if (tipEl && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        setInterval(function () {
            tipEl.style.opacity = 0;
            setTimeout(function () { tipKe = (tipKe + 1) % tips.length; tipEl.textContent = tips[tipKe]; tipEl.style.opacity = 1; }, 300);
        }, 5000);
    }

    // Cegah klik ganda saat proses login
    form.addEventListener('submit', function () {
        btn.disabled = true;
        btn.innerHTML = '<span class="spin"></span> Memproses...';
    });

    // Pulihkan tombol jika halaman dimuat ulang dari cache (tombol Back)
    window.addEventListener('pageshow', function () {
        btn.disabled = false;
        btn.textContent = 'Masuk';
    });
})();
</script>

</body>

</html>