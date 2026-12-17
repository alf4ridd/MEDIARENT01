/* public/js/mobile-fix.js - laci sidebar untuk HP. Muat sebelum </body>. */
(function () {
    var sb = document.querySelector('.sb');
    var burger = document.querySelector('.sb-burger');
    if (!sb) return;

    var overlay = document.createElement('div');
    overlay.className = 'sb-overlay';
    document.body.appendChild(overlay);

    var close = document.createElement('button');
    close.type = 'button';
    close.className = 'sb-close';
    close.setAttribute('aria-label', 'Tutup menu');
    close.innerHTML = '&times;';
    sb.appendChild(close);

    function setOpen(v) { document.body.classList.toggle('sb-open', v); }

    if (burger) {
        burger.addEventListener('click', function (e) {
            e.stopImmediatePropagation();
            setOpen(!document.body.classList.contains('sb-open'));
        }, true);
    }
    overlay.addEventListener('click', function () { setOpen(false); });
    close.addEventListener('click', function () { setOpen(false); });
    sb.querySelectorAll('nav a').forEach(function (a) {
        a.addEventListener('click', function () { setOpen(false); });
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
    window.addEventListener('resize', function () { if (window.innerWidth > 900) setOpen(false); });
})();