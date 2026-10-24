/* Interaksi Panel Petugas */
(function () {
    'use strict';
    var $ = function (s, r) { return (r || document).querySelector(s); };
    var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

    /* Toast */
    function toast(teks) {
        var wadah = $('.pt-toasts');
        if (!wadah) { wadah = document.createElement('div'); wadah.className = 'pt-toasts'; document.body.appendChild(wadah); }
        var t = document.createElement('div');
        t.className = 'pt-toast'; t.textContent = teks; wadah.appendChild(t);
        setTimeout(function () { t.classList.add('is-out'); setTimeout(function () { t.remove(); }, 260); }, 2200);
    }
    window.ptToast = toast;

    /* Sidebar mobile: tutup via backdrop, ESC, atau klik menu */
    var sb = $('#ptSidebar'), bd = $('.pt-backdrop');
    function tutupSidebar() { if (sb) sb.classList.remove('is-open'); }
    if (bd) bd.addEventListener('click', tutupSidebar);
    if (sb) $$('a', sb).forEach(function (a) { a.addEventListener('click', tutupSidebar); });

    /* Modal: tutup via ESC / klik latar, dengan animasi */
    function tutupModal() {
        var m = $('#ptModal'); if (!m) return;
        m.classList.add('is-closing'); setTimeout(function () { m.remove(); }, 200);
    }
    var modal = $('#ptModal');
    if (modal) {
        modal.addEventListener('click', function (e) { if (e.target === modal) tutupModal(); });
        var tb = $('button', modal); if (tb) { tb.removeAttribute('onclick'); tb.addEventListener('click', tutupModal); tb.focus(); }
        setTimeout(tutupModal, 6000);
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { tutupModal(); tutupSidebar(); }
    });

    /* Ripple pada tombol */
    document.addEventListener('click', function (e) {
        var b = e.target.closest('.pt-btn'); if (!b) return;
        var r = b.getBoundingClientRect(), d = Math.max(r.width, r.height);
        var s = document.createElement('span'); s.className = 'pt-ripple';
        s.style.cssText = 'width:' + d + 'px;height:' + d + 'px;left:' + (e.clientX - r.left - d / 2) + 'px;top:' + (e.clientY - r.top - d / 2) + 'px';
        b.appendChild(s); setTimeout(function () { s.remove(); }, 600);
    });

    /* Tombol submit: status memproses agar tidak terkirim dua kali */
    $$('form').forEach(function (f) {
        f.addEventListener('submit', function (e) {
            if (e.defaultPrevented) return;
            var b = $('button[type=submit], button:not([type])', f);
            if (!b || b.classList.contains('is-loading')) return;
            setTimeout(function () { b.classList.add('is-loading'); b.setAttribute('aria-busy', 'true'); }, 0);
        });
    });
    window.addEventListener('pageshow', function () { $$('.is-loading').forEach(function (b) { b.classList.remove('is-loading'); }); });

    /* Penghitung karakter untuk textarea/input ber-maxlength */
    $$('textarea[maxlength], input[maxlength]').forEach(function (el) {
        var max = +el.getAttribute('maxlength'); if (!max) return;
        var c = document.createElement('div'); c.className = 'pt-counter';
        el.insertAdjacentElement('afterend', c);
        var u = function () {
            var n = el.value.length; c.textContent = n + ' / ' + max;
            c.classList.toggle('is-near', n > max * .85 && n < max); c.classList.toggle('is-full', n >= max);
        };
        el.addEventListener('input', u); u();
    });

    /* Salin teks: <button data-copy="teks"> */
    document.addEventListener('click', function (e) {
        var b = e.target.closest('[data-copy]'); if (!b) return;
        e.preventDefault(); e.stopPropagation();
        var t = b.getAttribute('data-copy');
        (navigator.clipboard ? navigator.clipboard.writeText(t) : Promise.reject()).then(
            function () { toast('Tersalin: ' + t); },
            function () { var x = document.createElement('textarea'); x.value = t; document.body.appendChild(x); x.select(); document.execCommand('copy'); x.remove(); toast('Tersalin: ' + t); }
        );
    });

    /* Pencarian langsung: <input data-filter="selector item"> */
    $$('[data-filter]').forEach(function (inp) {
        inp.addEventListener('input', function () {
            var q = inp.value.toLowerCase().trim();
            $$(inp.getAttribute('data-filter')).forEach(function (el) {
                el.style.display = el.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
            });
        });
    });

    /* FAQ: hanya satu terbuka dalam satu kelompok */
    $$('.pt-content details').forEach(function (d) {
        d.addEventListener('toggle', function () {
            if (!d.open || !d.parentElement) return;
            $$(':scope > details', d.parentElement).forEach(function (o) { if (o !== d) o.open = false; });
        });
    });

    /* Hitung naik pada angka statistik */
    $$('.pt-stat-value').forEach(function (el) {
        var teks = el.textContent.trim(); if (!/^\d+$/.test(teks)) return;
        var akhir = +teks, mulai = null;
        if (akhir === 0) return;
        function step(ts) {
            if (!mulai) mulai = ts;
            var p = Math.min((ts - mulai) / 700, 1);
            el.textContent = Math.round(akhir * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(step);
        }
        el.textContent = '0'; requestAnimationFrame(step);
    });
})();