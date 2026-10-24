@extends('admin.layout')
@section('title', 'Bantuan petugas')

@section('content')
@php
    $warnaPrioritas = ['tinggi' => '#EF4444', 'sedang' => '#F59E0B', 'rendah' => '#10B981'];
    $tab = [
        ['', 'Semua', $total, '#6366F1'],
        ['baru', 'Baru', $hitung['baru'] ?? 0, '#2F6FED'],
        ['diproses', 'Diproses', $hitung['diproses'] ?? 0, '#F59E0B'],
        ['selesai', 'Selesai', $hitung['selesai'] ?? 0, '#10B981'],
    ];
@endphp

<style>
    .kp-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin: 18px 0; }
    .kp-stat {
        display: block; text-decoration: none; color: inherit; padding: 16px 18px; border-radius: 14px;
        background: #fff; border: 1px solid var(--line, #e3e8f3); border-top: 3px solid var(--c);
        transition: transform .2s, box-shadow .2s;
    }
    .kp-stat:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(27,42,75,.1); }
    .kp-stat.is-on { box-shadow: 0 0 0 2px var(--c); }
    .kp-stat small { display: block; font-weight: 600; color: var(--muted, #6b7897); }
    .kp-stat b { display: block; font-size: 1.8rem; line-height: 1.2; color: var(--c); }

    .kp-filter { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 16px; }
    .kp-filter .input { width: auto; min-width: 150px; }
    .kp-filter .kp-q { flex: 1 1 240px; }

    .kp-list { display: grid; gap: 12px; }
    .kp-item {
        background: #fff; border: 1px solid var(--line, #e3e8f3); border-left: 4px solid var(--p, #94a3b8);
        border-radius: 14px; padding: 16px 18px; animation: kp-rise .4s ease both; transition: box-shadow .2s;
    }
    .kp-item:hover { box-shadow: 0 8px 22px rgba(27,42,75,.08); }
    .kp-item:nth-child(2) { animation-delay: .04s; }
    .kp-item:nth-child(3) { animation-delay: .08s; }
    .kp-item:nth-child(4) { animation-delay: .12s; }
    .kp-item:nth-child(n+5) { animation-delay: .16s; }
    @keyframes kp-rise { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }

    .kp-top { display: flex; gap: 12px; align-items: flex-start; }
    .kp-avatar {
        width: 38px; height: 38px; flex: none; border-radius: 50%; display: grid; place-items: center;
        background: var(--accent); color: #fff; font-weight: 700; font-size: .85rem;
    }
    .kp-main { flex: 1; min-width: 0; }
    .kp-title { font-weight: 700; overflow-wrap: anywhere; }
    .kp-meta { font-size: .8rem; color: var(--muted, #6b7897); }
    .kp-badges { display: flex; gap: 6px; flex-wrap: wrap; flex: none; justify-content: flex-end; }
    .kp-badge { padding: 3px 10px; border-radius: 99px; font-size: .74rem; font-weight: 700; white-space: nowrap; }
    .kp-b-baru { background: #DBEAFE; color: #1D4ED8; }
    .kp-b-diproses { background: #FEF3C7; color: #92400E; }
    .kp-b-selesai { background: #DCFCE7; color: #166534; }
    .kp-b-kat { background: var(--grey-soft, #eef1f7); color: #5a6a8c; }
    .kp-b-prio { background: color-mix(in srgb, var(--p) 14%, #fff); color: color-mix(in srgb, var(--p) 80%, #000); }

    .kp-desc { margin: 12px 0 0; white-space: pre-line; overflow-wrap: anywhere; color: #33415F; }
    .kp-saved {
        margin-top: 12px; padding: 10px 12px; border-radius: 10px; font-size: .88rem;
        background: color-mix(in srgb, var(--accent) 8%, #fff); border-left: 3px solid var(--accent);
    }
    .kp-saved b { display: block; font-size: .75rem; color: var(--muted, #6b7897); }

    .kp-actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin-top: 14px; }
    .kp-actions form { margin: 0; }
    .kp-reply { margin-top: 12px; }
    .kp-reply > summary { list-style: none; cursor: pointer; display: inline-flex; }
    .kp-reply > summary::-webkit-details-marker { display: none; }
    .kp-reply[open] > summary { margin-bottom: 12px; }
    .kp-reply-body { animation: kp-rise .3s ease both; }
    .kp-reply textarea { width: 100%; min-height: 90px; resize: vertical; }
    .kp-reply-row { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-top: 10px; }
    .kp-reply-row .input { width: auto; min-width: 150px; }

    .kp-empty { text-align: center; padding: 48px 16px; color: var(--muted, #6b7897); background: #fff; border: 1px dashed var(--line, #e3e8f3); border-radius: 14px; }
    .kp-pager { margin-top: 18px; }

    @media (max-width: 900px) { .kp-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 640px) {
        .kp-top { flex-wrap: wrap; }
        .kp-badges { justify-content: flex-start; width: 100%; }
        .kp-filter .input, .kp-filter .btn { width: 100%; }
        .kp-reply-row .btn, .kp-reply-row .input { width: 100%; justify-content: center; }
    }
    @media (prefers-reduced-motion: reduce) { .kp-item, .kp-reply-body { animation: none; } .kp-stat, .kp-item { transition: none; } }
</style>

<div class="head">
    <div>
        <h1>Bantuan petugas</h1>
        <p class="hint">Laporan kendala yang dikirim petugas lewat Pusat Bantuan. Balas dan ubah statusnya di sini.</p>
    </div>
</div>

{{-- Ringkasan sekaligus filter status --}}
<div class="kp-stats">
    @foreach ($tab as [$nilai, $label, $jumlah, $warna])
        <a class="kp-stat {{ (string) $status === $nilai ? 'is-on' : '' }}" style="--c: {{ $warna }}"
           href="{{ route('admin.kendala.index', array_filter(['status' => $nilai, 'prioritas' => $prioritas, 'q' => $q])) }}">
            <small>{{ $label }}</small>
            <b>{{ $jumlah }}</b>
        </a>
    @endforeach
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('admin.kendala.index') }}" class="kp-filter">
    @if ($status) <input type="hidden" name="status" value="{{ $status }}"> @endif
    <input type="search" name="q" value="{{ $q }}" class="input kp-q" placeholder="Cari judul, isi, atau nama petugas..." aria-label="Cari kendala">
    <select name="prioritas" class="input" aria-label="Prioritas">
        <option value="">Semua prioritas</option>
        @foreach (['tinggi' => 'Tinggi', 'sedang' => 'Sedang', 'rendah' => 'Rendah'] as $k => $v)
            <option value="{{ $k }}" @selected($prioritas === $k)>{{ $v }}</option>
        @endforeach
    </select>
    <button class="btn btn-primary" type="submit">Terapkan</button>
    @if ($status || $prioritas || $q)
        <a class="btn btn-ghost" href="{{ route('admin.kendala.index') }}">Reset</a>
    @endif
</form>

{{-- Daftar --}}
<div class="kp-list">
    @forelse ($kendala as $k)
        @php
            $warna = $warnaPrioritas[$k->prioritas] ?? '#94a3b8';
            $nama = $k->petugas_nama ?? 'Petugas';
            $isi = $kolomIsi ? ($k->{$kolomIsi} ?? '') : '';
            $adaError = (int) old('_id') === (int) $k->id && $errors->any();
        @endphp
        <article class="kp-item" style="--p: {{ $warna }}" id="kendala-{{ $k->id }}">
            <div class="kp-top">
                <span class="kp-avatar" aria-hidden="true">{{ \App\Support\Ui::initials($nama) }}</span>
                <div class="kp-main">
                    <div class="kp-title">{{ $k->judul }}</div>
                    <div class="kp-meta">
                        {{ $nama }} · {{ \Carbon\Carbon::parse($k->created_at)->translatedFormat('d M Y, H:i') }}
                        ({{ \Carbon\Carbon::parse($k->created_at)->diffForHumans() }})
                    </div>
                </div>
                <div class="kp-badges">
                    <span class="kp-badge kp-b-kat">{{ $kategori[$k->kategori] ?? ucfirst(str_replace('_', ' ', $k->kategori)) }}</span>
                    <span class="kp-badge kp-b-prio">Prioritas {{ $k->prioritas }}</span>
                    <span class="kp-badge kp-b-{{ $k->status }}">{{ ucfirst($k->status) }}</span>
                </div>
            </div>

            @if ($isi)
                <p class="kp-desc">{{ $isi }}</p>
            @endif

            @if ($k->tanggapan)
                <div class="kp-saved"><b>Tanggapan terkirim</b>{{ $k->tanggapan }}</div>
            @endif

            <div class="kp-actions">
                @if ($k->status === 'baru')
                    <form method="POST" action="{{ route('admin.kendala.update', $k->id) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="diproses">
                        <button class="btn btn-ghost" type="submit">Tandai diproses</button>
                    </form>
                @endif
                @if ($k->status !== 'selesai')
                    <form method="POST" action="{{ route('admin.kendala.update', $k->id) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="selesai">
                        <button class="btn btn-ghost" type="submit">Tandai selesai</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.kendala.update', $k->id) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="diproses">
                        <button class="btn btn-ghost" type="submit">Buka lagi</button>
                    </form>
                @endif
            </div>

            <details class="kp-reply" {{ $adaError ? 'open' : '' }}>
                <summary><span class="btn btn-primary">{{ $k->tanggapan ? 'Ubah tanggapan' : 'Balas petugas' }}</span></summary>
                <form method="POST" action="{{ route('admin.kendala.update', $k->id) }}" class="kp-reply-body">
                    @csrf @method('PATCH')
                    <input type="hidden" name="_id" value="{{ $k->id }}">
                    <label class="label" for="tg-{{ $k->id }}">Tanggapan untuk {{ $nama }}</label>
                    <textarea id="tg-{{ $k->id }}" name="tanggapan" maxlength="2000"
                              class="input {{ $adaError && $errors->has('tanggapan') ? 'is-invalid' : '' }}"
                              placeholder="Tulis solusi atau tindak lanjut...">{{ $adaError ? old('tanggapan') : $k->tanggapan }}</textarea>
                    @if ($adaError) @error('tanggapan') <div class="err">{{ $message }}</div> @enderror @endif
                    <div class="kp-reply-row">
                        <select name="status" class="input" aria-label="Status">
                            @foreach (['baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $v => $l)
                                <option value="{{ $v }}" @selected($k->status === $v || ($k->status === 'baru' && $v === 'diproses'))>{{ $l }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-primary" type="submit">Simpan tanggapan</button>
                    </div>
                </form>
            </details>
        </article>
    @empty
        <div class="kp-empty">
            @if ($status || $prioritas || $q)
                Tidak ada kendala yang cocok dengan filter. <a href="{{ route('admin.kendala.index') }}">Reset filter</a>
            @else
                Belum ada kendala dari petugas.
            @endif
        </div>
    @endforelse
</div>

<div class="kp-pager">{{ $kendala->links() }}</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.kp-reply textarea').forEach(t => {
    const fit = () => { t.style.height = 'auto'; t.style.height = Math.min(t.scrollHeight, 320) + 'px'; };
    t.addEventListener('input', fit);
    t.closest('details').addEventListener('toggle', fit);
});
document.querySelectorAll('.kp-item form').forEach(f => f.addEventListener('submit', () => {
    const b = f.querySelector('button[type=submit]');
    if (b) setTimeout(() => { b.disabled = true; b.textContent = 'Menyimpan...'; }, 0);
}));
</script>
@endpush