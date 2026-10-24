{{-- resources/views/petugas/partials/logout-modal.blade.php
     Pasang dengan: @include('petugas.partials.logout-modal')
     tepat sebelum </body> di layout petugas. --}}

<div class="lo-backdrop" id="loBackdrop" aria-hidden="true">
    <div class="lo-card" role="dialog" aria-modal="true" aria-labelledby="loTitle" aria-describedby="loDesc">
        <div class="lo-icon-wrap">
            <svg class="lo-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                <line x1="12" y1="9" x2="12" y2="13"/>
                <line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
        </div>
        <h3 class="lo-title" id="loTitle">Keluar dari akun?</h3>
        <p class="lo-desc" id="loDesc">Anda akan keluar dari panel petugas. Lanjutkan?</p>
        <div class="lo-actions">
            <button type="button" class="lo-btn lo-btn-cancel" id="loCancel">Batal</button>
            <button type="button" class="lo-btn lo-btn-confirm" id="loConfirm">
                <span class="lo-fill" aria-hidden="true"></span>
                <span class="lo-label">Ya, keluar</span>
            </button>
        </div>
    </div>
</div>

<style>
    .lo-backdrop {
        position: fixed; inset: 0; z-index: 9999;
        display: flex; align-items: center; justify-content: center;
        background: rgba(15, 23, 42, .45);
        -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px);
        opacity: 0; visibility: hidden;
        transition: opacity .2s ease, visibility .2s ease;
    }
    .lo-backdrop.lo-open { opacity: 1; visibility: visible; }

    .lo-card {
        width: min(92vw, 320px); padding: 28px 24px 22px;
        background: #fff; border-radius: 16px; text-align: center;
        box-shadow: 0 20px 50px rgba(15, 23, 42, .25);
        transform: translateY(12px) scale(.94); opacity: 0;
        transition: transform .28s cubic-bezier(.2, 1.2, .4, 1), opacity .2s ease;
    }
    .lo-open .lo-card { transform: none; opacity: 1; }

    .lo-icon-wrap {
        width: 44px; height: 44px; margin: 0 auto 14px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        background: #ffedd5; color: #d97706;
    }
    .lo-open .lo-icon-wrap { animation: lo-shake .5s .15s ease both; }
    .lo-icon { width: 24px; height: 24px; flex: none; }

    .lo-title { margin: 0 0 6px; font-size: 15px; font-weight: 700; color: #0f172a; }
    .lo-desc  { margin: 0 0 18px; font-size: 12.5px; line-height: 1.5; color: #64748b; }

    .lo-actions { display: flex; gap: 10px; justify-content: center; }
    .lo-btn {
        position: relative; overflow: hidden; cursor: pointer;
        padding: 9px 20px; border-radius: 8px; font: inherit; font-size: 13px; font-weight: 600;
        transition: transform .15s ease, box-shadow .2s ease, background-color .2s ease, border-color .2s ease;
    }
    .lo-btn:active { transform: scale(.96); }
    .lo-btn:focus-visible { outline: 3px solid rgba(220, 38, 38, .35); outline-offset: 2px; }

    .lo-btn-cancel { background: #fff; color: #1e293b; border: 1px solid #cbd5e1; }
    .lo-btn-cancel:hover { background: #f8fafc; border-color: #94a3b8; }

    /* Tombol merah: hover memancarkan cahaya, klik mengisi merah penuh lalu submit */
    .lo-btn-confirm { background: #ef0000; color: #fff; border: 1px solid #ef0000; min-width: 104px; }
    .lo-btn-confirm:hover { background: #d90000; box-shadow: 0 6px 18px rgba(239, 0, 0, .4); animation: lo-pulse 1.1s ease-in-out infinite; }
    .lo-fill {
        position: absolute; inset: 0; background: #991b1b;
        transform: scaleX(0); transform-origin: left; transition: transform .45s ease;
    }
    .lo-label { position: relative; }
    .lo-btn-confirm.lo-loading { pointer-events: none; animation: none; }
    .lo-btn-confirm.lo-loading .lo-fill { transform: scaleX(1); }

    @keyframes lo-pulse {
        0%, 100% { box-shadow: 0 6px 18px rgba(239, 0, 0, .35); }
        50%      { box-shadow: 0 6px 26px rgba(239, 0, 0, .6), 0 0 0 5px rgba(239, 0, 0, .12); }
    }
    @keyframes lo-shake {
        0%, 100% { transform: rotate(0); }
        20% { transform: rotate(-12deg); } 40% { transform: rotate(10deg); }
        60% { transform: rotate(-6deg); }  80% { transform: rotate(4deg); }
    }
    @media (prefers-reduced-motion: reduce) {
        .lo-card, .lo-backdrop, .lo-fill, .lo-btn { transition: none; }
        .lo-open .lo-icon-wrap, .lo-btn-confirm:hover { animation: none; }
    }
</style>

<script>
    (function () {
        var backdrop = document.getElementById('loBackdrop');
        var btnCancel = document.getElementById('loCancel');
        var btnConfirm = document.getElementById('loConfirm');
        var pending = null;   // form atau href yang menunggu konfirmasi
        var lastFocus = null;

        function open(target) {
            pending = target;
            lastFocus = document.activeElement;
            btnConfirm.classList.remove('lo-loading');
            backdrop.classList.add('lo-open');
            backdrop.setAttribute('aria-hidden', 'false');
            setTimeout(function () { btnCancel.focus(); }, 50);
        }

        function close() {
            backdrop.classList.remove('lo-open');
            backdrop.setAttribute('aria-hidden', 'true');
            pending = null;
            if (lastFocus && lastFocus.focus) lastFocus.focus();
        }

        var RE = /logout|keluar|signout|sign-out/i;

        function labelOf(el) { return (el.textContent || '').replace(/\s+/g, ' ').trim(); }

        // Form logout (POST): tangkap submit sebelum terkirim.
        document.addEventListener('submit', function (e) {
            var f = e.target;
            if (f && f.tagName === 'FORM' && (RE.test(f.getAttribute('action') || '') || f.hasAttribute('data-logout'))) {
                e.preventDefault();
                e.stopPropagation();
                open(f);
            }
        }, true);

        // Klik tombol/tautan Keluar: cocokkan lewat href, form induk, atribut data-logout, atau teks "Keluar".
        document.addEventListener('click', function (e) {
            if (e.target.closest && e.target.closest('#loBackdrop')) return;
            var el = e.target.closest ? e.target.closest('a, button, [data-logout]') : null;
            if (!el) return;

            var form = el.closest('form');
            var formId = el.getAttribute('data-logout-form');
            if (formId) form = document.getElementById(formId);

            var href = el.getAttribute('href') || '';
            var isLogout =
                el.hasAttribute('data-logout') ||
                RE.test(href) ||
                (form && RE.test(form.getAttribute('action') || '')) ||
                /^(keluar|logout|log out)$/i.test(labelOf(el));

            if (!isLogout) return;

            e.preventDefault();
            e.stopPropagation();
            if (form) { open(form); }
            else if (href && href !== '#' && href.indexOf('javascript') !== 0) { open(href); }
            else {
                // Tautan dengan onclick yang mengirim form tersembunyi: cari form logout di halaman.
                var any = document.querySelector('form[action*="logout"], form[action*="keluar"]');
                if (any) open(any);
            }
        }, true);

        btnCancel.addEventListener('click', close);
        backdrop.addEventListener('click', function (e) { if (e.target === backdrop) close(); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && backdrop.classList.contains('lo-open')) close();
        });

        btnConfirm.addEventListener('click', function () {
            if (!pending) return;
            var target = pending;
            btnConfirm.classList.add('lo-loading');
            btnConfirm.querySelector('.lo-label').textContent = 'Keluar...';
            setTimeout(function () {
                if (typeof target === 'string') { window.location.href = target; }
                else { HTMLFormElement.prototype.submit.call(target); } // tidak memicu event submit lagi
            }, 450);
        });
    })();
</script>