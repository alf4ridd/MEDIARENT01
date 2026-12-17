/* =====================================================================
   petugas-mobile.js - Laci sidebar panel PETUGAS di HP/tablet
   Simpan di: public/js/petugas-mobile.js
   Dimuat dengan defer di resources/views/layouts/petugas.blade.php
   Tombol burger tetap bekerja lewat onclick bawaan layout; skrip ini
   menambah: tutup lewat backdrop, Esc, klik menu, geser ke kiri,
   kunci gulir halaman, dan atribut aria-expanded.
   ===================================================================== */
(function () {
    'use strict';

    var side = document.getElementById('ptSidebar');
    if (!side) return;

    var backdrop = document.querySelector('.pt-backdrop');
    var burger = document.querySelector('.pt-burger');
    var mq = window.matchMedia('(max-width: 820px)');

    function isOpen() { return side.classList.contains('is-open'); }
    function close() { side.classList.remove('is-open'); }

    // Samakan status laci dengan halaman: kunci gulir latar & aria-expanded
    function sync() {
        var open = isOpen() && mq.matches;
        document.body.classList.toggle('pt-lock', open);
        if (burger) burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    // Class is-open bisa diubah oleh onclick burger, jadi pantau perubahannya
    if ('MutationObserver' in window) {
        new MutationObserver(sync).observe(side, { attributes: true, attributeFilter: ['class'] });
    }

    // Ketuk area gelap di luar laci
    if (backdrop) backdrop.addEventListener('click', close);

    // Esc menutup laci dan mengembalikan fokus ke tombol burger
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && isOpen()) {
            close();
            if (burger && mq.matches) burger.focus();
        }
    });

    // Pindah halaman lewat menu: tutup laci dulu (berguna bila halaman dimuat dari cache bfcache)
    side.addEventListener('click', function (e) {
        var link = e.target.closest ? e.target.closest('a[href]') : null;
        if (link && mq.matches) close();
    });

    // Geser ke kiri di dalam laci untuk menutup
    var x0 = null, y0 = null;
    side.addEventListener('touchstart', function (e) {
        var t = e.touches[0];
        x0 = t.clientX; y0 = t.clientY;
    }, { passive: true });
    side.addEventListener('touchend', function (e) {
        if (x0 === null) return;
        var t = e.changedTouches[0];
        var dx = t.clientX - x0, dy = t.clientY - y0;
        x0 = y0 = null;
        if (dx < -60 && Math.abs(dy) < 50) close();
    }, { passive: true });

    // Layar melebar ke desktop: pastikan laci dan kunci gulir dilepas
    function onChange() {
        if (!mq.matches) close();
        sync();
    }
    if (mq.addEventListener) mq.addEventListener('change', onChange);
    else if (mq.addListener) mq.addListener(onChange);

    // Kembali lewat tombol Back (bfcache): pastikan laci tertutup
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) { close(); sync(); }
    });

    sync();
})();