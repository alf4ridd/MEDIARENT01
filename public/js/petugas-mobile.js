/* public/js/petugas-mobile.js - penutup laci sidebar petugas (HP). Aman dipasang bersama petugas.js. */
(function () {
    var sb = document.getElementById('ptSidebar');
    if (!sb) return;
    var mobile = function () { return window.innerWidth <= 900; };
    var tutup = function () { sb.classList.remove('is-open'); };

    // Kunci scroll halaman saat laci terbuka
    new MutationObserver(function () {
        document.body.classList.toggle('pt-lock', mobile() && sb.classList.contains('is-open'));
    }).observe(sb, { attributes: true, attributeFilter: ['class'] });

    document.querySelectorAll('.pt-backdrop').forEach(function (b) { b.addEventListener('click', tutup); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(); });
    sb.addEventListener('click', function (e) {
        var a = e.target.closest('a[href]');
        if (a && mobile()) tutup();
    });
    window.addEventListener('resize', function () { if (!mobile()) tutup(); });
})();