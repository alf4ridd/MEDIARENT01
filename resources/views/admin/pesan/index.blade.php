@extends('admin.layout')
@section('title', 'Pesan masuk')
@section('content')

<div class="head">
    <div>
        <h1>
            Pesan masuk
            <span class="badge b-blue" id="pesanBaru" style="margin-left:6px" @if(! $belumDibaca) hidden @endif>{{ $belumDibaca }} baru</span>
        </h1>
        <p>Pesan yang dikirim pengunjung lewat form Kontak di landing page.</p>
    </div>
    <div class="tools">
        <a class="btn {{ $filter === 'semua' ? 'btn-primary' : 'btn-ghost' }}" href="{{ route('admin.pesan.index') }}">Semua</a>
        <a class="btn {{ $filter === 'baru' ? 'btn-primary' : 'btn-ghost' }}" href="{{ route('admin.pesan.index', ['filter' => 'baru']) }}">Belum dibaca</a>
    </div>
</div>

<div class="msg-list">
    @forelse ($pesan as $p)
        <details class="msg {{ $p->dibaca ? 'read' : 'unread' }}" @unless ($p->dibaca) data-read-url="{{ route('admin.pesan.baca', $p) }}" @endunless>
            <summary>
                <span class="avatar">{{ \App\Support\Ui::initials($p->nama) }}</span>
                <div class="s-main">
                    <b>{{ $p->subjek }}</b>
                    <small>{{ $p->nama }} · {{ $p->created_at->translatedFormat('j M Y, H:i') }}</small>
                </div>
                @unless ($p->dibaca)<span class="badge b-blue js-new">BARU</span>@endunless
            </summary>

            <div class="msg-body">
                <a class="mail" href="mailto:{{ $p->email }}?subject={{ rawurlencode('Re: ' . $p->subjek) }}">{{ $p->email }}</a>
                <p>{{ $p->pesan }}</p>

                <div class="acts">
                    <a class="btn btn-primary" href="mailto:{{ $p->email }}?subject={{ rawurlencode('Re: ' . $p->subjek) }}">Balas via Email</a>

                    @unless ($p->dibaca)
                        <form class="js-mark" method="POST" action="{{ route('admin.pesan.baca', $p) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-ghost">Tandai dibaca</button>
                        </form>
                    @endunless

                    <form method="POST" action="{{ route('admin.pesan.destroy', $p) }}"
                          onsubmit="return confirm('Hapus pesan dari {{ e($p->nama) }}? Tindakan ini tidak dapat dibatalkan.')"
                          data-cf-title="Hapus pesan?" data-cf-yes="Ya, hapus">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </details>
    @empty
        <div class="empty">
            <b>{{ $filter === 'baru' ? 'Tidak ada pesan baru' : 'Belum ada pesan masuk' }}</b>
            Pesan dari form Kontak di landing page akan muncul di sini.
        </div>
    @endforelse
</div>

@if ($pesan->hasPages())
    <div class="msg-pager">{{ $pesan->links() }}</div>
@endif

<style>
    .msg-list { display:grid; gap:12px; }
    .msg { background:#fff; border:1px solid var(--line); border-radius:14px; padding:14px 18px; transition:border-color .2s, box-shadow .2s; }
    .msg[open] { border-color:var(--accent); box-shadow:0 10px 26px rgba(15,25,50,.07); }
    .msg summary { cursor:pointer; list-style:none; display:flex; align-items:center; gap:12px; }
    .msg summary::-webkit-details-marker { display:none; }
    .msg .s-main { min-width:0; flex:1; }
    .msg .s-main b { display:block; font-size:.92rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .msg .s-main small { color:var(--muted); font-size:.8rem; }
    .msg.read .s-main b { font-weight:500; }
    .msg.unread .s-main b { font-weight:700; }
    .msg-body { margin-top:14px; padding-top:14px; border-top:1px solid var(--line); }
    .msg-body .mail { color:var(--blue); font-weight:600; font-size:.88rem; text-decoration:none; word-break:break-all; }
    .msg-body .mail:hover { text-decoration:underline; }
    .msg-body p { margin-top:12px; line-height:1.75; font-size:.9rem; white-space:pre-line; overflow-wrap:anywhere; color:#33415F; }
    .msg .acts { display:flex; flex-wrap:wrap; gap:8px; margin-top:16px; }
    .msg .acts form { margin:0; }
    .msg-pager { margin-top:20px; }
    .msg-pager nav > div:first-child { display:none; }
    .msg-pager nav > div:last-child { display:flex; justify-content:center; }
</style>
@endsection

@push('scripts')
<script>
(() => {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;

    // Perbarui badge jumlah pesan belum dibaca (sidebar + judul halaman)
    const hitung = n => {
        document.querySelectorAll('[data-badge="pesan"]').forEach(el => { el.textContent = n; el.hidden = !n; });
        const pil = document.getElementById('pesanBaru');
        if (pil) { pil.textContent = n + ' baru'; pil.hidden = !n; }
    };

    // Saat pesan baru dibuka, otomatis ditandai sudah dibaca
    document.querySelectorAll('details.msg[data-read-url]').forEach(d => {
        d.addEventListener('toggle', async () => {
            if (!d.open || !d.dataset.readUrl) return;
            const url = d.dataset.readUrl;
            delete d.dataset.readUrl; // cegah permintaan ganda

            try {
                const body = new FormData();
                body.append('_method', 'PATCH');
                const r = await fetch(url, {
                    method: 'POST', body, credentials: 'same-origin',
                    headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                if (!r.ok) throw new Error('gagal');
                const j = await r.json();

                d.classList.remove('unread');
                d.classList.add('read');
                d.querySelectorAll('.js-new, .js-mark').forEach(e => e.remove());
                hitung(j.belumDibaca);
            } catch (e) {
                d.dataset.readUrl = url; // gagal: tombol "Tandai dibaca" tetap bisa dipakai
            }
        });
    });
})();
</script>
@endpush