/* Sidebar vertikal buka-tutup (desktop >= 1041px).
 * Bekerja dengan markup navbar yang ada: .mr-nav, .mr-link, dst.
 * Status disimpan di localStorage ('mr-sb-min'). */
(function () {
    var KEY = 'mr-sb-min';
    var root = document.documentElement;

    function read() {
        try { return localStorage.getItem(KEY) === '1'; } catch (e) { return false; }
    }
    function write(v) {
        try { localStorage.setItem(KEY, v ? '1' : '0'); } catch (e) {}
    }

    // Terapkan status tersimpan secepat mungkin (mencegah kedipan)
    if (read()) root.classList.add('sb-min');

    function init() {
        var nav = document.querySelector('.mr-nav');
        if (!nav || nav.querySelector('.mr-collapse')) return;

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'mr-collapse';
        btn.innerHTML =
            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" ' +
            'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
            '<polyline points="15 18 9 12 15 6"></polyline></svg>';
        nav.appendChild(btn);

        // Tooltip untuk tautan saat sidebar tertutup (hanya ikon)
        nav.querySelectorAll('.mr-link').forEach(function (a) {
            if (!a.getAttribute('title')) {
                var t = (a.textContent || '').replace(/\s+/g, ' ').trim();
                if (t) a.setAttribute('title', t);
            }
        });

        function sync() {
            var min = root.classList.contains('sb-min');
            btn.setAttribute('aria-expanded', String(!min));
            var label = min ? 'Buka sidebar' : 'Tutup sidebar';
            btn.setAttribute('aria-label', label);
            btn.setAttribute('title', label + ' (Ctrl+B)');
        }

        function toggle() {
            var min = root.classList.toggle('sb-min');
            write(min);
            sync();
        }

        btn.addEventListener('click', toggle);
        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && !e.shiftKey && !e.altKey && e.key.toLowerCase() === 'b') {
                if (window.innerWidth < 1041) return;
                var tag = (e.target && e.target.tagName) || '';
                if (/^(INPUT|TEXTAREA|SELECT)$/.test(tag) || (e.target && e.target.isContentEditable)) return;
                e.preventDefault();
                toggle();
            }
        });

        sync();
        // Aktifkan animasi setelah render pertama agar tidak "meluncur" saat dimuat
        requestAnimationFrame(function () {
            requestAnimationFrame(function () { root.classList.add('sb-ready'); });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();