{{--
    Pemandu langkah demi langkah untuk menu Panduan Penggunaan.
    Alur aktif disimpan di sessionStorage sehingga tetap berjalan saat berpindah halaman.
--}}
<style>
    .tur-sorot {
        position: fixed; z-index: 99990; pointer-events: none; border-radius: 14px;
        box-shadow: 0 0 0 4px #8b7cff, 0 0 0 9999px rgba(24, 20, 66, .55);
        transition: top .25s ease, left .25s ease, width .25s ease, height .25s ease;
    }
    .tur-sorot.tanpa-target { box-shadow: 0 0 0 9999px rgba(24, 20, 66, .55); width: 0 !important; height: 0 !important; }
    .tur-kartu {
        position: fixed; z-index: 99995; width: 360px; max-width: calc(100vw - 24px); box-sizing: border-box;
        background: #fff; color: #1e1b4b; border-radius: 18px; padding: 18px 18px 16px;
        box-shadow: 0 18px 48px rgba(30, 27, 75, .28); border: 1px solid rgba(108, 99, 246, .18);
        font-family: inherit; animation: turMasuk .22s ease-out;
    }
    @keyframes turMasuk { from { opacity: 0; transform: translateY(8px); } }
    .tur-atas { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px; }
    .tur-alur { font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #6c63f6; }
    .tur-tutup { width: 28px; height: 28px; border: 0; border-radius: 50%; background: #f1eeff; color: #5b4bc9; cursor: pointer; display: grid; place-items: center; flex: none; }
    .tur-tutup:hover { background: #e4dcff; }
    .tur-judul { margin: 0 0 6px; font-size: 17px; font-weight: 700; line-height: 1.3; }
    .tur-teks { margin: 0; font-size: 14px; line-height: 1.55; color: #46446b; }
    .tur-catatan { margin: 10px 0 0; padding: 9px 11px; border-radius: 10px; background: #fff6dd; color: #6b4a00; font-size: 12.5px; line-height: 1.45; }
    .tur-bawah { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: 14px; }
    .tur-progres { display: flex; gap: 4px; flex-wrap: wrap; }
    .tur-progres span { width: 7px; height: 7px; border-radius: 50%; background: #dcd6ff; }
    .tur-progres span.aktif { background: #6c63f6; width: 18px; border-radius: 99px; }
    .tur-progres span.lewat { background: #a99ff8; }
    .tur-tombol { display: flex; gap: 8px; flex: none; }
    .tur-btn { border: 0; border-radius: 10px; padding: 8px 14px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: inherit; }
    .tur-btn.utama { background: linear-gradient(135deg, #7c6cf6, #5b8def); color: #fff; }
    .tur-btn.utama:hover { filter: brightness(1.05); }
    .tur-btn.lunak { background: #f1eeff; color: #5b4bc9; }
    .tur-btn.lunak:hover { background: #e4dcff; }
    @media (max-width: 640px) {
        .tur-kartu { left: 12px !important; right: 12px !important; top: auto !important; bottom: 12px !important; width: auto; }
    }
</style>

<script>
(function () {
    const ALUR = @json($alurPanduan ?? []);
    const KUNCI = 'humasin.panduan';

    function bacaState() {
        try { return JSON.parse(sessionStorage.getItem(KUNCI) || 'null'); } catch (e) { return null; }
    }
    function simpanState(state) {
        try { state ? sessionStorage.setItem(KUNCI, JSON.stringify(state)) : sessionStorage.removeItem(KUNCI); } catch (e) {}
    }
    function cariAlur(id) { return ALUR.find(function (a) { return a.id === id; }) || null; }

    function cocokHalaman(langkah) {
        if (!langkah.pola) { return true; }
        const path = location.pathname.replace(/\/+$/, '') || '/';
        try { return new RegExp(langkah.pola).test(path); } catch (e) { return false; }
    }
    function terlihat(el) {
        if (!el) { return false; }
        const r = el.getBoundingClientRect();
        return r.width > 0 && r.height > 0 && getComputedStyle(el).visibility !== 'hidden';
    }
    function cariElemen(selector) {
        if (!selector) { return null; }
        let daftar = [];
        try { daftar = Array.from(document.querySelectorAll(selector)); } catch (e) { return null; }
        if (!daftar.length) { return null; }
        siapkanSidebar(daftar[0]);
        return daftar.find(terlihat) || null;
    }
    /* Tautan menu di dalam dropdown yang tertutup, atau sidebar yang tersembunyi, dibuka dulu. */
    function siapkanSidebar(el) {
        const sidebar = document.getElementById('appSidebar');
        if (!sidebar || !sidebar.contains(el)) { return; }
        const dropdown = el.closest('.sidebar-dropdown');
        if (dropdown && !dropdown.classList.contains('open')) {
            dropdown.classList.add('open');
            const tombol = dropdown.querySelector('.sidebar-dropdown-toggle');
            if (tombol) { tombol.setAttribute('aria-expanded', 'true'); }
        }
        const html = document.documentElement;
        if (typeof window.toggleSidebar === 'function') {
            const hp = window.matchMedia('(max-width: 1024px)').matches;
            if (hp ? !html.classList.contains('sidebar-open') : html.classList.contains('sidebar-hidden')) {
                window.toggleSidebar(true);
            }
        }
    }

    let sorot = null, kartu = null, target = null, lepasKlik = null;

    function bersihkan() {
        if (lepasKlik) { lepasKlik(); lepasKlik = null; }
        if (sorot) { sorot.remove(); sorot = null; }
        if (kartu) { kartu.remove(); kartu = null; }
        target = null;
    }
    function selesai() { simpanState(null); bersihkan(); }

    function esc(t) {
        return String(t).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; });
    }

    function tempatkan() {
        if (!kartu) { return; }
        if (!target || !terlihat(target)) {
            if (sorot) { sorot.classList.add('tanpa-target'); sorot.style.top = '50%'; sorot.style.left = '50%'; }
            kartu.style.top = Math.max(16, (innerHeight - kartu.offsetHeight) / 2) + 'px';
            kartu.style.left = Math.max(12, (innerWidth - kartu.offsetWidth) / 2) + 'px';
            return;
        }
        const r = target.getBoundingClientRect();
        const pad = 6;
        sorot.classList.remove('tanpa-target');
        Object.assign(sorot.style, { top: (r.top - pad) + 'px', left: (r.left - pad) + 'px', width: (r.width + pad * 2) + 'px', height: (r.height + pad * 2) + 'px' });

        const kw = kartu.offsetWidth, kh = kartu.offsetHeight, jarak = 14;
        let top, left;
        if (r.right + jarak + kw < innerWidth - 12 && r.width < innerWidth * 0.5) {
            left = r.right + jarak; top = r.top;
        } else if (r.bottom + jarak + kh < innerHeight - 12) {
            top = r.bottom + jarak; left = r.left;
        } else if (r.top - jarak - kh > 12) {
            top = r.top - jarak - kh; left = r.left;
        } else {
            top = innerHeight - kh - 16; left = r.left;
        }
        kartu.style.top = Math.min(Math.max(12, top), innerHeight - kh - 12) + 'px';
        kartu.style.left = Math.min(Math.max(12, left), innerWidth - kw - 12) + 'px';
    }

    function tampilkan(state) {
        bersihkan();
        const alur = cariAlur(state.alur);
        if (!alur) { simpanState(null); return; }

        let i = Math.min(state.langkah || 0, alur.langkah.length - 1);
        /* Pengguna sudah berpindah halaman: lompat ke langkah berikutnya yang berlaku di halaman ini. */
        if (!cocokHalaman(alur.langkah[i])) {
            for (let j = i + 1; j < alur.langkah.length; j++) {
                if (alur.langkah[j].pola && cocokHalaman(alur.langkah[j])) { i = j; break; }
            }
        }
        state.langkah = i;
        simpanState(state);

        const langkah = alur.langkah[i];
        const diHalaman = cocokHalaman(langkah);
        const terakhir = i === alur.langkah.length - 1;
        target = diHalaman ? cariElemen(langkah.el) : null;

        sorot = document.createElement('div');
        sorot.className = 'tur-sorot';
        document.body.appendChild(sorot);

        let catatan = '';
        if (!diHalaman) {
            catatan = langkah.url
                ? 'Langkah ini ada di halaman lain. Klik Buka halaman untuk ke sana.'
                : 'Langkah ini ada di halaman lain. Kembali ke langkah sebelumnya untuk membukanya.';
        } else if (langkah.el && !target) {
            catatan = 'Bagian ini belum terlihat, misalnya karena belum ada data atau jendelanya belum dibuka. Baca penjelasannya, lalu lanjutkan.';
        } else if (langkah.klik && target) {
            catatan = 'Klik bagian yang disorot untuk melanjutkan.';
        }

        const titik = alur.langkah.map(function (_, k) {
            return '<span class="' + (k === i ? 'aktif' : (k < i ? 'lewat' : '')) + '"></span>';
        }).join('');

        const bukaHalaman = !diHalaman && langkah.url;
        kartu = document.createElement('div');
        kartu.className = 'tur-kartu';
        kartu.setAttribute('role', 'dialog');
        kartu.setAttribute('aria-live', 'polite');
        kartu.innerHTML =
            '<div class="tur-atas"><span class="tur-alur">Panduan: ' + esc(alur.judul) + '</span>' +
            '<button type="button" class="tur-tutup" data-aksi="tutup" aria-label="Keluar dari panduan" title="Keluar dari panduan">' +
            '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></button></div>' +
            '<p class="tur-judul">' + (i + 1) + '. ' + esc(langkah.judul) + '</p>' +
            '<p class="tur-teks">' + esc(langkah.teks) + '</p>' +
            (catatan ? '<p class="tur-catatan">' + esc(catatan) + '</p>' : '') +
            '<div class="tur-bawah"><div class="tur-progres" aria-label="Langkah ' + (i + 1) + ' dari ' + alur.langkah.length + '">' + titik + '</div>' +
            '<div class="tur-tombol">' +
            (i > 0 ? '<button type="button" class="tur-btn lunak" data-aksi="kembali">Kembali</button>' : '') +
            (bukaHalaman
                ? '<button type="button" class="tur-btn utama" data-aksi="buka">Buka halaman</button>'
                : '<button type="button" class="tur-btn utama" data-aksi="lanjut">' + (terakhir ? 'Selesai' : 'Lanjut') + '</button>') +
            '</div></div>';
        document.body.appendChild(kartu);

        kartu.addEventListener('click', function (e) {
            const tombol = e.target.closest('[data-aksi]');
            if (!tombol) { return; }
            const aksi = tombol.dataset.aksi;
            if (aksi === 'tutup') { selesai(); return; }
            if (aksi === 'buka') { location.href = langkah.url; return; }
            if (aksi === 'kembali') { pindah(alur, i - 1); return; }
            if (aksi === 'lanjut') {
                if (terakhir) { selesai(); return; }
                const berikut = alur.langkah[i + 1];
                if (!cocokHalaman(berikut)) {
                    const pemicuEl = target && typeof langkah.klik === 'string' ? target.querySelector(langkah.klik) : target;
                    const tautan = pemicuEl && pemicuEl.closest ? pemicuEl.closest('a[href]') : null;
                    const tujuan = berikut.url || (tautan ? tautan.href : null);
                    if (tujuan) {
                        simpanState({ alur: alur.id, langkah: i + 1 });
                        location.href = tujuan;
                        return;
                    }
                }
                pindah(alur, i + 1);
            }
        });

        if (target && langkah.klik) {
            const pemicu = typeof langkah.klik === 'string' ? langkah.klik : null;
            const saatKlik = function (e) {
                if (pemicu && !e.target.closest(pemicu)) { return; }
                const form = e.target.closest('button[type="submit"], input[type="submit"]') ? e.target.closest('form') : null;
                if (form && !form.checkValidity()) { return; }
                const lanjut = terakhir ? null : { alur: alur.id, langkah: i + 1 };
                simpanState(lanjut);
                /* Bila klik membuka jendela di halaman yang sama, tampilkan langkah berikutnya. */
                setTimeout(function () { if (lanjut && bacaState()) { tampilkan(bacaState()); } else if (!lanjut) { bersihkan(); } }, 450);
            };
            target.addEventListener('click', saatKlik, true);
            lepasKlik = function () { target && target.removeEventListener('click', saatKlik, true); };
        }

        if (target) {
            target.scrollIntoView({ block: 'center', behavior: 'smooth' });
            setTimeout(tempatkan, 320);
        }
        tempatkan();
    }

    function pindah(alur, i) {
        const state = { alur: alur.id, langkah: Math.max(0, i) };
        simpanState(state);
        const langkah = alur.langkah[state.langkah];
        if (langkah.url && !cocokHalaman(langkah)) { location.href = langkah.url; return; }
        tampilkan(state);
    }

    window.mulaiPanduan = function (id) {
        const alur = cariAlur(id);
        if (!alur) { return; }
        pindah(alur, 0);
    };

    addEventListener('resize', tempatkan);
    addEventListener('scroll', tempatkan, true);
    addEventListener('keydown', function (e) { if (e.key === 'Escape' && kartu) { selesai(); } });

    document.addEventListener('DOMContentLoaded', function () {
        const state = bacaState();
        if (state) { setTimeout(function () { tampilkan(state); }, 250); }
    });
})();
</script>
