{{-- resources/views/partials/lang-switcher.blade.php
     Cukup @include di dalam <div class="nav-right"> sebelum tombol Masuk. --}}

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
        <symbol id="i-chev" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol>
        <symbol id="f-id" viewBox="0 0 60 40"><rect width="60" height="20" fill="#e70011"/><rect y="20" width="60" height="20" fill="#fff"/></symbol>
        <symbol id="f-en" viewBox="0 0 60 40"><rect width="60" height="40" fill="#012169"/><path d="M0 0l60 40M60 0L0 40" stroke="#fff" stroke-width="8"/><path d="M0 0l60 40M60 0L0 40" stroke="#c8102e" stroke-width="3"/><path d="M30 0v40M0 20h60" stroke="#fff" stroke-width="13"/><path d="M30 0v40M0 20h60" stroke="#c8102e" stroke-width="8"/></symbol>
    </defs>
</svg>

<style>
.lang { position: relative; }
.lang-btn { display: inline-flex; align-items: center; gap: 8px; height: 42px; padding: 0 12px 0 11px; font: inherit; font-size: 13.5px; font-weight: 700; color: #fff; cursor: pointer; border-radius: 999px; background: rgba(255,255,255,.07); border: 1px solid rgba(74,155,255,.35); transition: background .25s, border-color .25s, box-shadow .25s; }
.lang-btn:hover, .lang.open .lang-btn { background: rgba(47,123,255,.18); border-color: rgba(109,180,255,.7); box-shadow: 0 0 0 4px rgba(47,123,255,.12); }
.lang-btn .chev { font-size: 15px; color: var(--blue-300); transition: transform .3s var(--ease); }
.lang.open .chev { transform: rotate(180deg); }
.flag { width: 21px; height: 14px; border-radius: 3px; flex: none; box-shadow: 0 0 0 1px rgba(255,255,255,.28); }
.lang-menu { position: absolute; top: calc(100% + 10px); right: 0; z-index: 120; min-width: 200px; padding: 6px; border-radius: 16px; background: rgba(6,16,46,.97); -webkit-backdrop-filter: blur(16px); backdrop-filter: blur(16px); border: 1px solid rgba(74,155,255,.3); box-shadow: 0 24px 50px rgba(0,10,40,.5); opacity: 0; visibility: hidden; transform: translateY(-8px); transition: opacity .25s, transform .3s var(--ease), visibility .25s; }
.lang.open .lang-menu { opacity: 1; visibility: visible; transform: none; }
.lang-opt { display: flex; align-items: center; gap: 10px; width: 100%; padding: 11px 12px; font: inherit; font-size: 14px; font-weight: 600; color: #dfe8ff; text-align: left; background: none; border: 0; border-radius: 11px; cursor: pointer; transition: background .2s, color .2s, transform .2s var(--ease); }
.lang-opt:hover { background: rgba(255,255,255,.08); color: #fff; transform: translateX(3px); }
.lang-opt.is-on { background: rgba(47,123,255,.22); color: #fff; }
.lang-opt .tick { margin-left: auto; font-size: 16px; color: var(--blue-400); stroke-width: 3; opacity: 0; }
.lang-opt.is-on .tick { opacity: 1; }
.lang-m { display: none; }
@media (max-width: 640px) {
    .lang { display: none; }
    .nav-links .lang-m { display: flex; gap: 8px; margin-top: 6px; padding: 12px 6px 4px; border-top: 1px solid rgba(255,255,255,.1); }
    .lang-m .lang-opt { flex: 1; justify-content: center; border: 1px solid rgba(74,155,255,.3); }
    .lang-m .lang-opt:hover { transform: none; }
    .lang-m .tick { display: none; }
}
</style>

<div class="lang" id="lang">
    <button type="button" class="lang-btn" id="langBtn" aria-haspopup="listbox" aria-expanded="false" aria-controls="langMenu" aria-label="Pilih bahasa">
        <svg class="flag"><use href="#f-id"/></svg><span class="lang-code">ID</span><svg class="ico chev"><use href="#i-chev"/></svg>
    </button>
    <div class="lang-menu" id="langMenu" role="listbox">
        <button type="button" class="lang-opt is-on" role="option" data-lang="id" aria-selected="true"><svg class="flag"><use href="#f-id"/></svg>Bahasa Indonesia<svg class="ico tick"><use href="#i-check"/></svg></button>
        <button type="button" class="lang-opt" role="option" data-lang="en" aria-selected="false"><svg class="flag"><use href="#f-en"/></svg>English<svg class="ico tick"><use href="#i-check"/></svg></button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var d = document, KEY = 'mediarent_lang', CORE = /\S(?:[\s\S]*\S)?/, items = [];
    var EN = {
        'MediaRent - Peminjaman Alat Elektronik dan Multimedia': 'MediaRent - Electronics & Multimedia Equipment Borrowing',
        'MediaRent adalah sistem informasi peminjaman alat elektronik dan multimedia: kamera, laptop, tripod, sound system, dan lainnya.': 'MediaRent is an information system for borrowing electronics and multimedia equipment: cameras, laptops, tripods, sound systems, and more.',
        'Navigasi utama': 'Main navigation', 'MediaRent, ke beranda': 'MediaRent, back to home', 'Buka menu': 'Open menu',
        'Kembali ke atas': 'Back to top', 'MediaRent - kamera, laptop, tripod, dan aplikasi di ponsel': 'MediaRent - camera, laptop, tripod, and the app on a phone',
        'Kenali pembuat MediaRent': 'Meet the creator of MediaRent',
        'Beranda': 'Home', 'Tentang': 'About', 'Cara Kerja': 'How It Works', 'Kontak': 'Contact', 'Masuk': 'Login',
        'Peminjaman Alat Lebih Mudah': 'Easier Equipment Borrowing',
        'Alat Elektronik & Multimedia, Siap Dipinjam': 'Electronics & Multimedia Equipment, Ready to Borrow',
        'Peminjaman Alat': 'Equipment Borrowing', 'Jadi': 'Made', 'Lebih Mudah': 'Easier',
        'Pinjam kamera, laptop, tripod, sound system, dan alat multimedia lainnya secara online. Ajukan dalam hitungan menit, pantau persetujuan, dan kembalikan tepat waktu.': 'Borrow cameras, laptops, tripods, sound systems, and other multimedia equipment online. Apply in minutes, track approvals, and return on time.',
        'Aman': 'Safe', '& Terpercaya': '& Trusted', 'Proses Cepat': 'Fast Process', '& Mudah': '& Easy',
        'Untuk Peminjam,': 'For Borrowers,', 'Petugas & Admin': 'Staff & Admins',
        'Banyak Pilihan Alat': 'Many Equipment Choices', 'Tersedia berbagai alat elektronik dan multimedia sesuai kebutuhan Anda.': 'A wide range of electronics and multimedia equipment to fit your needs.',
        'Data Aman': 'Secure Data', 'Sistem keamanan data yang terjamin dan terpercaya.': 'A reliable, trusted data security system.',
        'Mudah Digunakan': 'Easy to Use', 'Tampilan yang sederhana dan user-friendly.': 'A simple, user-friendly interface.',
        'Dukungan Penuh': 'Full Support', 'Tim kami siap membantu kapan saja.': 'Our team is ready to help anytime.',
        'Tentang MediaRent': 'About MediaRent', 'Satu sistem untuk semua peminjaman alat multimedia': 'One system for all multimedia equipment borrowing',
        'Tidak ada lagi catatan manual yang berantakan. MediaRent membantu peminjam, petugas, dan admin mengelola alat elektronik dan multimedia, mulai dari pengajuan hingga pengembalian, dalam satu tempat.': 'No more messy manual records. MediaRent helps borrowers, staff, and admins manage electronics and multimedia equipment, from request to return, in one place.',
        'Pengajuan dan persetujuan peminjaman berjalan online.': 'Borrowing requests and approvals run online.',
        'Stok alat, kondisi pengembalian, dan denda tercatat otomatis.': 'Equipment stock, return condition, and fines are recorded automatically.',
        'Peran terpisah untuk admin, petugas, dan peminjam.': 'Separate roles for admins, staff, and borrowers.',
        'Peran pengguna': 'User roles', 'Akses kapan saja': 'Access anytime', 'Tercatat digital': 'Digitally recorded', 'Status peminjaman': 'Borrowing status',
        'Alat Elektronik & Multimedia': 'Electronics & Multimedia Equipment', 'Contoh alat yang bisa dipinjam': 'Equipment you can borrow',
        'Dari perlengkapan foto dan video sampai audio dan presentasi, semuanya terdata rapi di MediaRent.': 'From photo and video gear to audio and presentation tools, everything is neatly tracked in MediaRent.',
        'Kamera': 'Camera', 'DSLR, mirrorless, dan action cam.': 'DSLR, mirrorless, and action cams.',
        'Untuk editing, desain, dan presentasi.': 'For editing, design, and presentations.', 'Tripod dan penyangga kamera.': 'Tripods and camera supports.',
        'Speaker, mixer, dan perlengkapan audio.': 'Speakers, mixers, and audio equipment.',
        'Mikrofon': 'Microphone', 'Mikrofon kabel maupun nirkabel.': 'Wired and wireless microphones.',
        'Proyektor': 'Projector', 'Proyektor dan layar untuk presentasi.': 'Projectors and screens for presentations.',
        'Lampu studio dan ring light.': 'Studio lights and ring lights.', 'Aksesori': 'Accessories', 'Kabel, baterai, dan memory card.': 'Cables, batteries, and memory cards.',
        'Daftar alat lengkap beserta ketersediaannya dapat dilihat setelah masuk.': 'The full equipment list and availability can be viewed after logging in.',
        'Fitur Unggulan': 'Key Features', 'Semua yang dibutuhkan untuk mengelola alat': 'Everything you need to manage equipment',
        'Fitur lengkap yang dirancang agar proses peminjaman terasa ringan bagi semua pihak.': 'Complete features designed to make borrowing smooth for everyone.',
        'Katalog Alat': 'Equipment Catalog', 'Lihat daftar alat beserta kategori, stok, dan ketersediaannya sebelum mengajukan peminjaman.': 'Browse equipment with categories, stock, and availability before submitting a request.',
        'Persetujuan Cepat': 'Fast Approval', 'Petugas dan admin dapat menyetujui atau menolak pengajuan langsung dari panel masing-masing.': 'Staff and admins can approve or reject requests directly from their own panels.',
        'Pengingat Pengembalian': 'Return Reminders', 'Kalender pengingat dan perhitungan denda keterlambatan membantu peminjam tertib waktu.': 'Reminder calendars and late-fine calculation help borrowers return on time.',
        'Verifikasi Akun': 'Account Verification', 'Verifikasi identitas peminjam oleh admin menjaga alat hanya dipinjam oleh pengguna yang sah.': 'Identity verification by admins ensures equipment is only borrowed by legitimate users.',
        'Laporan & Ekspor': 'Reports & Export', 'Laporan peminjaman dan pengembalian siap dilihat serta diekspor ke Excel kapan pun diperlukan.': 'Borrowing and return reports are ready to view and export to Excel anytime.',
        'Pusat Bantuan': 'Help Center', 'Laporkan kendala langsung ke admin dan dapatkan tindak lanjut dengan cepat.': 'Report issues directly to the admin and get quick follow-up.',
        'Pinjam alat hanya dalam empat langkah': 'Borrow equipment in just four steps', 'Alurnya singkat dan jelas, dari masuk sampai alat dikembalikan.': 'A short, clear flow, from login to returning the equipment.',
        'Masuk Akun': 'Log In', 'Masuk ke akun Anda. Lengkapi verifikasi identitas agar bisa mengajukan.': 'Log in to your account. Complete identity verification so you can submit requests.',
        'Pilih Alat': 'Choose Equipment', 'Telusuri katalog dan pilih alat serta tanggal pinjam yang dibutuhkan.': 'Browse the catalog and choose the equipment and borrowing dates you need.',
        'Tunggu Persetujuan': 'Wait for Approval', 'Petugas memeriksa pengajuan dan memberi persetujuan lewat sistem.': 'Staff review your request and approve it through the system.',
        'Kembalikan Alat': 'Return Equipment', 'Kembalikan tepat waktu. Kondisi alat dicatat dan denda dihitung otomatis.': 'Return on time. Equipment condition is recorded and fines are calculated automatically.',
        'Ada kendala? Kirim pesan ke admin': 'Having issues? Send a message to the admin', 'Pesan Anda langsung masuk ke panel admin dan akan ditindaklanjuti.': 'Your message goes straight to the admin panel and will be followed up.',
        'Respon pada jam kerja': 'Responses during working hours', 'Jam Layanan': 'Service Hours', 'Senin - Jumat, 08.00 - 16.00': 'Monday - Friday, 08:00 - 16:00',
        'Pesan hanya dibaca admin': 'Messages are read by admins only',
        'Nama': 'Name', 'Subjek': 'Subject', 'Pesan': 'Message', 'Kirim Pesan': 'Send Message',
        'Sistem Peminjaman Alat Elektronik dan Multimedia.': 'Electronics & Multimedia Equipment Borrowing System.',
        'Dibuat oleh': 'Created by', 'Tentang Saya': 'About Me'
    };
    var UI = { id: { code: 'ID', flag: '#f-id', aria: 'Pilih bahasa' }, en: { code: 'EN', flag: '#f-en', aria: 'Select language' } };

    // Pilihan bahasa versi ponsel: disisipkan ke menu burger
    var navLinks = d.getElementById('navLinks');
    if (navLinks) {
        var m = d.createElement('div');
        m.className = 'lang-m'; m.setAttribute('role', 'group'); m.setAttribute('aria-label', 'Pilih bahasa');
        m.innerHTML = '<button type="button" class="lang-opt is-on" data-lang="id" aria-pressed="true"><svg class="flag"><use href="#f-id"/></svg>ID</button>' +
                      '<button type="button" class="lang-opt" data-lang="en" aria-pressed="false"><svg class="flag"><use href="#f-en"/></svg>EN</button>';
        navLinks.appendChild(m);
    }

    function reg(orig, set) { var k = (orig || '').replace(/\s+/g, ' ').trim(); if (EN[k]) items.push({ o: orig, k: k, set: set }); }

    // Kumpulkan teks, aria-label, title, dan meta description yang punya terjemahan
    var w = d.createTreeWalker(d.body, NodeFilter.SHOW_TEXT), n;
    while ((n = w.nextNode())) {
        if (n.parentNode.closest('script,style,textarea,svg,.lang,.lang-m')) continue;
        (function (t) { reg(t.nodeValue, function (v) { t.nodeValue = v; }); })(n);
    }
    d.querySelectorAll('[aria-label]').forEach(function (el) {
        if (el.closest('.lang,.lang-m')) return;
        reg(el.getAttribute('aria-label'), function (v) { el.setAttribute('aria-label', v); });
    });
    reg(d.title, function (v) { d.title = v; });
    var meta = d.querySelector('meta[name="description"]');
    if (meta) reg(meta.content, function (v) { meta.content = v; });

    var box = d.getElementById('lang'), btn = d.getElementById('langBtn');
    var flag = btn.querySelector('use'), code = btn.querySelector('.lang-code');

    function setLang(l, save) {
        var en = l === 'en';
        items.forEach(function (it) { it.set(en ? it.o.replace(CORE, function () { return EN[it.k]; }) : it.o); });
        d.documentElement.lang = l;
        flag.setAttribute('href', UI[l].flag); code.textContent = UI[l].code; btn.setAttribute('aria-label', UI[l].aria);
        d.querySelectorAll('[data-lang]').forEach(function (b) {
            var on = b.getAttribute('data-lang') === l;
            b.classList.toggle('is-on', on);
            b.setAttribute(b.hasAttribute('role') ? 'aria-selected' : 'aria-pressed', on ? 'true' : 'false');
        });
        if (save) { try { localStorage.setItem(KEY, l); } catch (e) {} }
    }
    function openLang(o) { box.classList.toggle('open', o); btn.setAttribute('aria-expanded', o ? 'true' : 'false'); }

    btn.addEventListener('click', function (e) { e.stopPropagation(); openLang(!box.classList.contains('open')); });
    d.addEventListener('click', function (e) { if (!box.contains(e.target)) openLang(false); });
    d.addEventListener('keydown', function (e) { if (e.key === 'Escape') openLang(false); });
    d.querySelectorAll('[data-lang]').forEach(function (b) {
        b.addEventListener('click', function () {
            setLang(b.getAttribute('data-lang'), true);
            openLang(false);
            var nav = d.getElementById('nav'), bg = d.getElementById('burger');
            if (nav) nav.classList.remove('open');
            if (bg) bg.setAttribute('aria-expanded', 'false');
        });
    });

    var saved = null; try { saved = localStorage.getItem(KEY); } catch (e) {}
    setLang(saved === 'en' ? 'en' : 'id', false);   // default: Indonesia
});
</script>