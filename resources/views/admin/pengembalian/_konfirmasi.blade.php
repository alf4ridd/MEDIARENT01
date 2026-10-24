{{--
    Modal konfirmasi pengganti confirm() bawaan browser.
    Cara pakai: tambahkan atribut pada <form>:
      data-konfirmasi="Isi pesan"        (wajib, memicu modal)
      data-judul="Judul modal"           (opsional)
      data-tombol="Teks tombol setuju"   (opsional)
      data-bahaya="1"                    (opsional, tombol merah)
--}}
<style>
    .kfm { position: fixed; inset: 0; z-index: 1000; display: none; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, .5); }
    .kfm.open { display: flex; animation: kfmFade .15s ease-out; }
    .kfm-box { width: 100%; max-width: 420px; padding: 24px; border-radius: 20px; background: #fff; color: #14234a; box-shadow: 0 24px 60px -12px rgba(15, 23, 42, .45); animation: kfmPop .18s ease-out; outline: none; }
    .kfm-ikon { width: 46px; height: 46px; display: grid; place-items: center; margin-bottom: 14px; border-radius: 14px; background: #DDF5EA; color: #0E9F6E; }
    .kfm-ikon svg { width: 24px; height: 24px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .kfm-box.bahaya .kfm-ikon { background: #FFE4E1; color: #B42318; }
    .kfm-box h3 { margin: 0 0 6px; font-size: 1.1rem; font-weight: 800; }
    .kfm-box p { margin: 0; color: #5f6e8c; font-size: .92rem; line-height: 1.6; }
    .kfm-acts { display: flex; justify-content: flex-end; gap: 10px; margin-top: 22px; }
    .kfm-box.bahaya #kfmOk { background: #D92D20; border-color: #D92D20; color: #fff; }
    .kfm-box.bahaya #kfmOk:hover { background: #B42318; border-color: #B42318; }
    .kfm-acts button:disabled { opacity: .6; cursor: default; }
    @keyframes kfmFade { from { opacity: 0; } }
    @keyframes kfmPop { from { opacity: 0; transform: translateY(8px) scale(.97); } }
    @media (prefers-reduced-motion: reduce) { .kfm.open, .kfm-box { animation: none; } }
</style>

<div class="kfm" id="kfm" aria-hidden="true">
    <div class="kfm-box" id="kfmBox" role="alertdialog" aria-modal="true" aria-labelledby="kfmJudul" aria-describedby="kfmIsi" tabindex="-1">
        <div class="kfm-ikon" aria-hidden="true">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
        </div>
        <h3 id="kfmJudul">Konfirmasi</h3>
        <p id="kfmIsi"></p>
        <div class="kfm-acts">
            <button type="button" class="btn btn-ghost" id="kfmBatal">Batal</button>
            <button type="button" class="btn btn-primary" id="kfmOk">Ya, lanjutkan</button>
        </div>
    </div>
</div>

<script>
(() => {
    const el = document.getElementById('kfm'), box = document.getElementById('kfmBox');
    const judul = document.getElementById('kfmJudul'), isi = document.getElementById('kfmIsi');
    const ok = document.getElementById('kfmOk'), batal = document.getElementById('kfmBatal');
    let form = null, pemicu = null;

    function buka(f) {
        form = f;
        pemicu = document.activeElement;
        judul.textContent = f.dataset.judul || 'Konfirmasi';
        isi.textContent = f.dataset.konfirmasi || '';
        ok.textContent = f.dataset.tombol || 'Ya, lanjutkan';
        box.classList.toggle('bahaya', f.dataset.bahaya === '1');
        ok.disabled = false;
        el.classList.add('open');
        el.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        ok.focus();
    }

    function tutup() {
        el.classList.remove('open');
        el.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        form = null;
        if (pemicu && pemicu.isConnected) pemicu.focus();
        pemicu = null;
    }

    // Semua form ber-atribut data-konfirmasi (termasuk baris hasil pembaruan otomatis)
    document.addEventListener('submit', e => {
        const f = e.target;
        if (f instanceof HTMLFormElement && f.matches('form[data-konfirmasi]')) {
            e.preventDefault();
            buka(f);
        }
    });

    ok.addEventListener('click', () => {
        const f = form;
        if (!f) return;
        if (!f.isConnected) { tutup(); return; }   // baris sudah berganti karena pembaruan
        ok.disabled = true;                         // cegah klik ganda
        f.submit();                                 // submit() tidak memicu ulang modal
    });
    batal.addEventListener('click', tutup);
    el.addEventListener('mousedown', e => { if (e.target === el) tutup(); });

    document.addEventListener('keydown', e => {
        if (!el.classList.contains('open')) return;
        if (e.key === 'Escape') { e.preventDefault(); tutup(); return; }
        if (e.key === 'Tab') {   // fokus tetap di dalam modal
            const a = [batal, ok].filter(b => !b.disabled);
            const i = a.indexOf(document.activeElement);
            e.preventDefault();
            a[(i + (e.shiftKey ? -1 : 1) + a.length) % a.length].focus();
        }
    });
})();
</script>