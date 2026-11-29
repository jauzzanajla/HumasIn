{{--
    Input jam format 24 jam (HH:MM, 00:00 - 23:59) dengan time picker, tanpa AM/PM.
    Input type="time" bawaan browser mengikuti locale perangkat sehingga bisa tampil AM/PM,
    jadi dipakai input teks + panel pilihan jam (00-23) dan menit.
    Jam juga bisa diketik langsung: "1430" otomatis menjadi "14:30".
--}}
<div class="ij-wrap" data-jam-picker>
    <input type="text"
           inputmode="numeric"
           autocomplete="off"
           maxlength="5"
           placeholder="HH:MM"
           pattern="([01][0-9]|2[0-3]):[0-5][0-9]"
           title="Gunakan format 24 jam HH:MM, contoh 09:00 atau 14:30"
           oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4).replace(/^(\d{2})(\d)/, '$1:$2')"
           {{ $attributes }}>
    <button type="button" class="ij-btn" data-jam-toggle tabindex="-1" aria-label="Pilih jam">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
    </button>
    <div class="ij-panel" data-jam-panel hidden>
        <div class="ij-col">
            <div class="ij-head">Jam</div>
            <div class="ij-list" data-jam-list="jam">
                @for ($j = 0; $j < 24; $j++)
                    <button type="button" class="ij-opt" data-nilai="{{ sprintf('%02d', $j) }}">{{ sprintf('%02d', $j) }}</button>
                @endfor
            </div>
        </div>
        <div class="ij-col">
            <div class="ij-head">Menit</div>
            <div class="ij-list" data-jam-list="menit">
                @for ($m = 0; $m < 60; $m += 5)
                    <button type="button" class="ij-opt" data-nilai="{{ sprintf('%02d', $m) }}">{{ sprintf('%02d', $m) }}</button>
                @endfor
            </div>
        </div>
    </div>
</div>

@once
<style>
    .ij-wrap { position: relative; display: block; width: 100%; }
    .ij-wrap > input { width: 100%; padding-right: 40px; box-sizing: border-box; }
    .ij-btn {
        position: absolute; top: 50%; right: 8px; transform: translateY(-50%);
        width: 28px; height: 28px; display: grid; place-items: center;
        border: 0; background: transparent; color: #64748b; cursor: pointer; border-radius: 6px;
    }
    .ij-btn:hover { background: #f1f5f9; color: #1e3a8a; }
    .ij-btn svg { width: 18px; height: 18px; }
    .ij-panel {
        position: fixed; top: 0; left: 0; z-index: 10000;
        display: flex; gap: 6px; padding: 8px;
        background: #fff; border: 1px solid #e2e8f0; border-radius: 10px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, .12);
    }
    .ij-panel[hidden] { display: none; }
    .ij-col { width: 64px; }
    .ij-head { font-size: 11px; font-weight: 600; color: #64748b; text-align: center; padding: 2px 0 6px; text-transform: uppercase; letter-spacing: .04em; }
    .ij-list { max-height: 200px; overflow-y: auto; display: flex; flex-direction: column; gap: 2px; }
    .ij-opt {
        border: 0; background: transparent; padding: 6px 0; border-radius: 6px;
        font: inherit; font-size: 14px; font-variant-numeric: tabular-nums; color: #0f172a; cursor: pointer;
    }
    .ij-opt:hover { background: #f1f5f9; }
    .ij-opt.aktif { background: #1e3a8a; color: #fff; }
</style>
<script>
(function () {
    function bagian(input) {
        const cocok = /^(\d{2}):(\d{2})$/.exec(input.value || '');
        return cocok ? { jam: cocok[1], menit: cocok[2] } : { jam: null, menit: null };
    }

    function tandai(panel, input) {
        const nilai = bagian(input);
        panel.querySelectorAll('[data-jam-list]').forEach(function (list) {
            const pilih = list.dataset.jamList === 'jam' ? nilai.jam : nilai.menit;
            list.querySelectorAll('.ij-opt').forEach(function (opt) {
                const aktif = opt.dataset.nilai === pilih;
                opt.classList.toggle('aktif', aktif);
                if (aktif) { list.scrollTop = opt.offsetTop - list.offsetTop - 60; }
            });
        });
    }

    function tutupSemua(kecuali) {
        document.querySelectorAll('[data-jam-panel]').forEach(function (panel) {
            if (panel !== kecuali) { panel.hidden = true; }
        });
    }

    /* Panel memakai position: fixed agar tidak terpotong card/modal yang overflow: hidden. */
    function posisikan(wrap) {
        const panel = wrap.querySelector('[data-jam-panel]');
        const kotak = wrap.querySelector('input').getBoundingClientRect();
        const tinggi = panel.offsetHeight;
        const muatDiBawah = kotak.bottom + 6 + tinggi <= window.innerHeight;

        panel.style.left = Math.max(8, Math.min(kotak.left, window.innerWidth - panel.offsetWidth - 8)) + 'px';
        panel.style.top = (muatDiBawah ? kotak.bottom + 6 : Math.max(8, kotak.top - tinggi - 6)) + 'px';
    }

    function buka(wrap) {
        const panel = wrap.querySelector('[data-jam-panel]');
        tutupSemua(panel);
        panel.hidden = false;
        posisikan(wrap);
        tandai(panel, wrap.querySelector('input'));
    }

    function posisikanYangTerbuka() {
        document.querySelectorAll('[data-jam-panel]:not([hidden])').forEach(function (panel) {
            posisikan(panel.closest('[data-jam-picker]'));
        });
    }

    window.addEventListener('scroll', posisikanYangTerbuka, true);
    window.addEventListener('resize', posisikanYangTerbuka);

    function setNilai(input, nilai) {
        input.value = nilai;
        input.dispatchEvent(new Event('input', { bubbles: true }));
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }

    document.addEventListener('click', function (e) {
        const wrap = e.target.closest('[data-jam-picker]');
        if (!wrap) { tutupSemua(null); return; }

        const input = wrap.querySelector('input');
        const panel = wrap.querySelector('[data-jam-panel]');

        if (e.target.closest('[data-jam-toggle]')) {
            panel.hidden ? buka(wrap) : (panel.hidden = true);
            input.focus();
            return;
        }

        if (e.target === input) { buka(wrap); return; }

        const opt = e.target.closest('.ij-opt');
        if (!opt) { return; }

        const nilai = bagian(input);
        if (opt.closest('[data-jam-list]').dataset.jamList === 'jam') {
            setNilai(input, opt.dataset.nilai + ':' + (nilai.menit || '00'));
            tandai(panel, input);
        } else {
            setNilai(input, (nilai.jam || '00') + ':' + opt.dataset.nilai);
            panel.hidden = true;
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { tutupSemua(null); }
    });

    document.addEventListener('input', function (e) {
        const wrap = e.target.closest && e.target.closest('[data-jam-picker]');
        if (wrap && e.target.tagName === 'INPUT') {
            tandai(wrap.querySelector('[data-jam-panel]'), e.target);
        }
    });
})();
</script>
@endonce
