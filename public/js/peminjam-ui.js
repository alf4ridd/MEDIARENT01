/* ==========================================================================
   Peminjam UI: animasi saat scroll, efek interaksi, dan perapian responsif.
   Dimuat oleh layouts/peminjam-sidebar.blade.php. Tidak butuh library.
   Tanpa JS, semua halaman tetap tampil normal.
   ========================================================================== */
(() => {
    'use strict';

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const $  = (s, r = document) => r.querySelector(s);
    const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
    const raf = window.requestAnimationFrame.bind(window);
    const main = $('.sb-content');

    // Kelas yang dianggap "kartu": pj-card, mr-card, pg-card, xx-stat, xx-tile, xx-kpi
    const CARD = /-(card|tile|stat|kpi)$/;
    const isCard = el => Array.from(el.classList).some(c => CARD.test(c));

    /* ---------- 1. Hitung naik untuk angka statistik ([data-count]) ---------- */
    function countUp(el) {
        const to = parseInt(el.dataset.count, 10);
        if (isNaN(to) || to <= 0 || reduce) return;
        const t0 = performance.now(), dur = 900;
        el.textContent = '0';
        const step = now => {
            const p = Math.min((now - t0) / dur, 1);
            el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
            if (p < 1) raf(step);
        };
        raf(step);
    }

    /* ---------- 2. Muncul perlahan saat di-scroll ---------- */
    function collectReveal() {
        const picked = new Set();
        $$('.pg-hero', main).forEach(e => picked.add(e));
        $$('*', main).forEach(e => { if (isCard(e)) picked.add(e); });

        // Bagian lain yang belum tercakup (mis. blok dashboard dengan nama kelas lain)
        Array.from(main.children).forEach(ch => {
            if (/^(SCRIPT|STYLE)$/.test(ch.tagName)) return;
            if (ch.matches('.sb-flash, .pg-alert')) return;
            const holdsPicked = Array.from(picked).some(p => ch.contains(p));
            if (!holdsPicked) picked.add(ch);
        });

        // Buang elemen yang berada di dalam elemen terpilih lain
        return Array.from(picked).filter(e => {
            for (let p = e.parentElement; p && p !== main; p = p.parentElement) {
                if (picked.has(p)) return false;
            }
            return true;
        });
    }

    function initReveal() {
        if (!main || reduce || !('IntersectionObserver' in window)) return;

        const list = collectReveal();
        const count = new Map();
        list.forEach(el => {
            const n = count.get(el.parentElement) || 0;
            count.set(el.parentElement, n + 1);
            el.style.setProperty('--d', Math.min(n, 6) * 70 + 'ms');
            el.setAttribute('data-reveal', '');
        });

        const io = new IntersectionObserver(entries => {
            entries.forEach(en => {
                if (!en.isIntersecting) return;
                const el = en.target;
                io.unobserve(el);
                el.classList.add('in');
                if (el.hasAttribute('data-count')) countUp(el);
                $$('[data-count]', el).forEach(countUp);

                // Lepas atribut setelah selesai agar efek hover kartu tidak bentrok
                setTimeout(() => {
                    el.removeAttribute('data-reveal');
                    el.classList.remove('in');
                    el.style.removeProperty('--d');
                }, 1400);
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

        list.forEach(el => io.observe(el));
    }

    /* ---------- 3. Kartu terangkat saat di-hover (kecuali yang berisi form) ---------- */
    function initLift() {
        if (!main) return;
        const els = new Set($$('.pg-card, .pf-stat, .pb-contact-item', main));
        $$('*', main).forEach(e => { if (isCard(e)) els.add(e); });
        els.forEach(e => {
            if (!e.querySelector('form, input, textarea, select, table, details')) {
                e.setAttribute('data-lift', '');
            }
        });
    }

    /* ---------- 4. Efek riak pada tombol ---------- */
    document.addEventListener('pointerdown', e => {
        if (reduce || e.button > 0) return;
        const t = e.target.closest('[class*="btn"], .sb-out, button[type="submit"]');
        if (!t || t.disabled) return;

        if (getComputedStyle(t).position === 'static') t.style.position = 'relative';
        t.setAttribute('data-rip', '');

        const r = t.getBoundingClientRect();
        const d = Math.max(r.width, r.height) * 2;
        const s = document.createElement('span');
        s.className = 'rip';
        s.style.cssText = 'width:' + d + 'px;height:' + d + 'px;left:' +
            (e.clientX - r.left - d / 2) + 'px;top:' + (e.clientY - r.top - d / 2) + 'px';
        t.appendChild(s);
        s.addEventListener('animationend', () => s.remove());
    }, { passive: true });

    /* ---------- 5. Bar progres scroll, bayangan header, tombol ke atas ---------- */
    const bar = document.createElement('div');
    bar.className = 'ui-progress';
    bar.setAttribute('aria-hidden', 'true');

    const toTop = document.createElement('button');
    toTop.type = 'button';
    toTop.className = 'ui-top';
    toTop.setAttribute('aria-label', 'Kembali ke atas');
    toTop.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>';
    document.body.append(bar, toTop);

    const header = $('.sb-top');
    let ticking = false;
    const onScroll = () => {
        if (ticking) return;
        ticking = true;
        raf(() => {
            const y = window.scrollY;
            const max = document.documentElement.scrollHeight - window.innerHeight;
            bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(y / max, 1) : 0) + ')';
            toTop.classList.toggle('show', y > 400);
            if (header) header.classList.toggle('scrolled', y > 4);
            ticking = false;
        });
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    onScroll();

    toTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
    });

    /* ---------- 6. Tabel lebar: bisa digeser di layar kecil ---------- */
    if (main) {
        $$('table', main).forEach(t => {
            if (t.closest('.ui-tablewrap')) return;
            const w = document.createElement('div');
            w.className = 'ui-tablewrap';
            t.parentNode.insertBefore(w, t);
            w.appendChild(t);
        });
    }

    /* ---------- 7. Notifikasi sukses hilang otomatis ---------- */
    $$('.sb-flash.ok, .pg-alert.ok').forEach(el => {
        setTimeout(() => {
            el.style.maxHeight = el.offsetHeight + 'px';
            raf(() => {
                el.classList.add('is-leaving');
                setTimeout(() => el.remove(), 500);
            });
        }, 6000);
    });

    /* ---------- 8. Tombol submit menampilkan loading, cegah klik ganda ---------- */
    document.addEventListener('submit', e => {
        const f = e.target;
        if (e.defaultPrevented) return;            // mis. batal pada konfirmasi "Keluar"
        if (f.dataset.sending) { e.preventDefault(); return; }
        f.dataset.sending = '1';
        const b = e.submitter || $('button[type="submit"], button:not([type])', f);
        if (b) b.classList.add('is-loading');
    });

    /* ---------- 9. Transisi halus saat pindah halaman ---------- */
    document.addEventListener('click', e => {
        if (reduce || e.defaultPrevented || e.button !== 0) return;
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

        const a = e.target.closest('a[href]');
        if (!a || (a.target && a.target !== '_self') || a.hasAttribute('download')) return;

        let u;
        try { u = new URL(a.href, location.href); } catch (_) { return; }
        if (!/^https?:$/.test(u.protocol) || u.origin !== location.origin) return;
        if (u.pathname === location.pathname && u.search === location.search) return;

        e.preventDefault();
        const wrap = $('.sb-main');
        if (wrap) wrap.classList.add('leaving');
        setTimeout(() => { location.href = u.href; }, 160);
    });

    // Tombol "kembali" browser: pulihkan keadaan halaman dari cache
    window.addEventListener('pageshow', () => {
        const wrap = $('.sb-main');
        if (wrap) wrap.classList.remove('leaving');
        $$('form[data-sending]').forEach(f => delete f.dataset.sending);
        $$('.is-loading').forEach(b => b.classList.remove('is-loading'));
    });

    /* ---------- 10. Sidebar: gulir ke menu aktif ---------- */
    const sb = $('#sb'), on = $('.sb nav a.on');
    if (sb && on) {
        const off = on.offsetTop - sb.clientHeight / 2;
        if (off > 0) sb.scrollTop = off;
    }

    /* ---------- 11. Modal konfirmasi (pengganti confirm() bawaan browser) ---------- */
    const ICONS = {
        logout:  '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/>',
        trash:   '<path d="M3 6h18"/><path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/><path d="m6 6 1 14a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-14"/><path d="M10 11v6M14 11v6"/>',
        warning: '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17v.1"/>',
        help:    '<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 0 1 5 0c0 2-2.5 2-2.5 4"/><path d="M12 16.5v.1"/>'
    };
    const TONES = {
        danger:  { fg: '#E5372B', bg: '#FDE4E1' },
        warning: { fg: '#D97706', bg: '#FDF0D5' },
        info:    { fg: '#2760E0', bg: '#E8EEFC' }
    };

    let modal = null, lastFocus = null, resolver = null;

    function buildModal() {
        const el = document.createElement('div');
        el.className = 'ui-modal';
        el.hidden = true;
        el.innerHTML =
            '<div class="ui-modal-card" role="alertdialog" aria-modal="true" aria-labelledby="uiMTitle" aria-describedby="uiMMsg">' +
                '<div class="ui-modal-ic" id="uiMIc"></div>' +
                '<h2 class="ui-modal-title" id="uiMTitle"></h2>' +
                '<p class="ui-modal-msg" id="uiMMsg"></p>' +
                '<div class="ui-modal-act">' +
                    '<button type="button" class="ui-btn ui-btn-ghost" data-act="no"></button>' +
                    '<button type="button" class="ui-btn ui-btn-pri" data-act="yes"></button>' +
                '</div>' +
            '</div>';
        document.body.appendChild(el);
        el.addEventListener('mousedown', e => { if (e.target === el) closeModal(false); });
        el.addEventListener('click', e => {
            const b = e.target.closest('[data-act]');
            if (b) closeModal(b.dataset.act === 'yes');
        });
        return el;
    }

    function closeModal(result) {
        if (!modal || modal.hidden || !modal.classList.contains('open')) return;
        modal.classList.remove('open');
        document.body.classList.remove('sb-lock');
        const done = resolver; resolver = null;
        setTimeout(() => { modal.hidden = true; }, 260);
        if (lastFocus && lastFocus.focus) lastFocus.focus({ preventScroll: true });
        if (done) done(result);
    }

    function uiConfirm(o) {
        o = o || {};
        if (!modal) modal = buildModal();
        if (resolver) { resolver(false); resolver = null; }

        const tone = TONES[o.tone] ? o.tone : 'info';
        const card = $('.ui-modal-card', modal);
        card.style.setProperty('--tone', TONES[tone].fg);
        card.style.setProperty('--tone-bg', TONES[tone].bg);
        $('#uiMIc', modal).innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true">' + (ICONS[o.icon] || ICONS.help) + '</svg>';
        $('#uiMTitle', modal).textContent = o.title || 'Konfirmasi';
        $('#uiMMsg', modal).textContent = o.message || '';
        $('[data-act="no"]', modal).textContent = o.cancel || 'Batal';
        $('[data-act="yes"]', modal).textContent = o.ok || 'Lanjutkan';

        lastFocus = document.activeElement;
        document.body.classList.add('sb-lock');
        modal.hidden = false;
        void modal.offsetWidth;                         // paksa reflow agar transisi berjalan
        modal.classList.add('open');
        const first = $(tone === 'danger' ? '[data-act="no"]' : '[data-act="yes"]', modal);
        setTimeout(() => first.focus({ preventScroll: true }), 30);

        return new Promise(res => { resolver = res; });
    }
    window.uiConfirm = uiConfirm;

    document.addEventListener('keydown', e => {
        if (!modal || modal.hidden || !modal.classList.contains('open')) return;
        if (e.key === 'Escape') { e.preventDefault(); closeModal(false); return; }
        if (e.key === 'Tab') {                           // fokus tidak keluar dari modal
            const btns = $$('button', modal);
            const i = btns.indexOf(document.activeElement);
            e.preventDefault();
            btns[(i + (e.shiftKey ? -1 : 1) + btns.length) % btns.length].focus();
        }
    });

    // Ambil teks modal dari atribut data-confirm-*; tebak judul/ikon untuk pesan lama
    function confirmOpts(el) {
        const d = el.dataset, msg = d.confirm || '';
        const low = (msg + ' ' + (d.confirmTitle || '')).toLowerCase();
        let icon = d.confirmIcon, title = d.confirmTitle, ok = d.confirmOk, tone = d.confirmTone, cancel = d.confirmCancel;
        if (/keluar|logout/.test(low)) {
            icon = icon || 'logout'; title = title || 'Keluar dari akun?'; ok = ok || 'Ya, keluar'; tone = tone || 'danger';
        } else if (/hapus/.test(low)) {
            icon = icon || 'trash'; title = title || 'Hapus data?'; ok = ok || 'Ya, hapus'; tone = tone || 'danger';
        } else if (/batal/.test(low)) {
            icon = icon || 'warning'; title = title || 'Batalkan pengajuan?'; ok = ok || 'Ya, batalkan'; tone = tone || 'danger';
            cancel = cancel || 'Kembali';
        }
        return { title: title || 'Konfirmasi', message: msg, ok: ok || 'Lanjutkan', cancel: cancel || 'Batal', tone: tone || 'info', icon: icon || 'help' };
    }

    // Ubah onsubmit/onclick="return confirm('...')" lama (di halaman mana pun) menjadi data-confirm
    const LEGACY = /^\s*return\s+confirm\(\s*(?:'((?:[^'\\]|\\.)*)'|"((?:[^"\\]|\\.)*)")\s*\)\s*;?\s*$/;
    $$('[onsubmit*="confirm("], [onclick*="confirm("]').forEach(el => {
        ['onsubmit', 'onclick'].forEach(attr => {
            const v = el.getAttribute(attr);
            const m = v && v.match(LEGACY);
            if (!m) return;
            if (attr === 'onclick' && !(el.matches('a[href]') || el.matches('button:not([type]), button[type="submit"], input[type="submit"]'))) return;
            el.dataset.confirm = (m[1] !== undefined ? m[1] : m[2]).replace(/\\(['"\\])/g, '$1');
            el.removeAttribute(attr);
        });
    });

    // Form / tombol submit ber-data-confirm
    document.addEventListener('submit', e => {
        const f = e.target;
        if (!(f instanceof HTMLFormElement)) return;
        if (f.dataset.confirmed) { delete f.dataset.confirmed; return; }
        const src = (e.submitter && e.submitter.dataset.confirm) ? e.submitter : (f.dataset.confirm ? f : null);
        if (!src) return;
        e.preventDefault();
        e.stopPropagation();
        const submitter = e.submitter || null;
        uiConfirm(confirmOpts(src)).then(ok => {
            if (!ok) return;
            f.dataset.confirmed = '1';
            if (f.requestSubmit) f.requestSubmit(submitter || undefined); else f.submit();
            setTimeout(() => { delete f.dataset.confirmed; }, 0);
        });
    }, true);

    // Link ber-data-confirm
    document.addEventListener('click', e => {
        const a = e.target.closest('a[data-confirm]');
        if (!a) return;
        e.preventDefault();
        e.stopPropagation();
        uiConfirm(confirmOpts(a)).then(ok => { if (ok) location.href = a.href; });
    }, true);

    initLift();
    initReveal();
})();