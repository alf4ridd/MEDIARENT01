@extends('admin.layout')
@section('title', 'Pengembalian')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
@endphp

{{-- Kartu ringkasan (diperbarui otomatis) --}}
<div id="adStats" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px;max-width:64rem" class="mb-4">
    <div class="card p-5">
        <div class="text-sm" style="color:var(--muted)">Sedang dipinjam</div>
        <div class="text-3xl font-bold mt-1">{{ number_format($totalDipinjam) }}</div>
        <div class="text-xs mt-1" style="color:var(--muted)">Menunggu dikembalikan</div>
    </div>
    <div class="card p-5" @if ($totalTerlambat > 0) style="border-color:#F5B5B0;background:#FFF7F6" @endif>
        <div class="text-sm" style="color:var(--muted)">Terlambat</div>
        <div class="text-3xl font-bold mt-1" @if ($totalTerlambat > 0) style="color:#B42318" @endif>{{ number_format($totalTerlambat) }}</div>
        <div class="text-xs mt-1" style="color:var(--muted)">Lewat jatuh tempo, perlu diproses</div>
    </div>
    <div class="card p-5" @if ($totalDendaBelum > 0) style="border-color:#F2D08C;background:#FFFBF0" @endif>
        <div class="text-sm" style="color:var(--muted)">Denda belum lunas</div>
        <div class="text-3xl font-bold mt-1" @if ($totalDendaBelum > 0) style="color:#9A5B00" @endif>{{ number_format($totalDendaBelum) }}</div>
        <div class="text-xs mt-1" style="color:var(--muted)">Total {{ $rp($nilaiDendaBelum) }}</div>
    </div>
    <div class="card p-5">
        <div class="text-sm" style="color:var(--muted)">Sudah dikembalikan</div>
        <div class="text-3xl font-bold mt-1">{{ number_format($totalSelesai) }}</div>
        <div class="text-xs mt-1" style="color:var(--muted)">Total selesai</div>
    </div>
</div>

{{-- Tab status --}}
<div class="flex flex-wrap gap-2 mb-4">
    @foreach (['disetujui' => 'Dipinjam', 'dikembalikan' => 'Dikembalikan', 'denda' => 'Denda belum lunas', 'semua' => 'Semua'] as $v => $l)
        <a href="{{ route('admin.pengembalian.index', array_filter(['status' => $v, 'q' => request('q')])) }}"
           class="btn btn-sm {{ $status === $v ? 'btn-primary' : 'btn-ghost' }}"
           @if ($status === $v) aria-current="true" @endif>{{ $l }}</a>
    @endforeach
</div>

<form method="GET" class="card p-4 mb-4 flex flex-col sm:flex-row gap-3">
    <input type="hidden" name="status" value="{{ $status }}">
    <input type="search" name="q" value="{{ request('q') }}" class="input sm:flex-1" placeholder="Cari nama atau username peminjam" aria-label="Cari peminjam">
    @if ($status === 'disetujui')
        <select name="filter" class="input sm:w-52" aria-label="Filter">
            <option value="">Semua yang dipinjam</option>
            <option value="terlambat" @selected(request('filter') === 'terlambat')>Hanya yang terlambat</option>
        </select>
    @endif
    <button class="btn btn-ghost">Terapkan</button>
</form>

{{-- Tabel (diperbarui otomatis) --}}
<div id="adTable">
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Alat</th>
                    <th>Jumlah</th>
                    <th>Dipinjam</th>
                    <th>Jatuh tempo</th>
                    <th>Status</th>
                    <th class="text-right">Ubah status</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($peminjaman as $p)
                @php
                    $due    = $p->jatuh_tempo ? \Illuminate\Support\Carbon::parse($p->jatuh_tempo) : null;
                    $pinjam = $p->tanggal_pinjam ?? $p->created_at;
                    $pinjam = $pinjam ? \Illuminate\Support\Carbon::parse($pinjam) : null;
                    $kembali = $p->dikembalikan_pada ? \Illuminate\Support\Carbon::parse($p->dikembalikan_pada) : null;
                    $selesai = $p->status === 'dikembalikan';
                    $pg      = $p->pengembalian;
                    $dendaTotal = (int) ($pg->total_denda ?? 0);
                    $stDenda    = $pg->status_denda ?? null;
                    $belumLunas = $selesai && $dendaTotal > 0 && $stDenda === 'belum_lunas';
                    $sudahLunas = $selesai && $dendaTotal > 0 && $stDenda === 'lunas';
                @endphp
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="grid place-items-center w-9 h-9 rounded-full font-bold shrink-0" style="background:var(--tint);color:var(--blue)">
                                {{ strtoupper(substr($p->user->name ?? '?', 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="font-semibold truncate">{{ $p->user->name ?? 'Pengguna dihapus' }}</div>
                                <div class="text-xs truncate" style="color:var(--muted)">{{ $p->user->username ?? '' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl overflow-hidden grid place-items-center shrink-0" style="background:var(--tint)">
                                @if (! empty($p->alat?->foto))
                                    <img src="{{ Storage::url($p->alat->foto) }}" alt="" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2F6FED" stroke-width="1.8"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <div class="font-semibold">{{ $p->alat->nama ?? 'Alat dihapus' }}</div>
                                <div class="text-xs" style="color:var(--muted)">{{ $p->alat->kode ?? '' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="font-semibold">{{ $p->jumlah ?? 1 }}</td>
                    <td class="whitespace-nowrap" style="color:var(--muted)">{{ $pinjam?->translatedFormat('d M Y') ?? '-' }}</td>
                    <td class="whitespace-nowrap">{{ $due?->translatedFormat('d M Y') ?? '-' }}</td>
                    <td>
                        @if ($selesai)
                            <span class="badge b-green">Dikembalikan</span>
                            <div class="text-xs mt-1" style="color:var(--muted)">{{ $kembali?->translatedFormat('d M Y') }}</div>
                            @if ($belumLunas)
                                <div class="mt-1"><span class="badge b-amber">Denda {{ $rp($dendaTotal) }} belum lunas</span></div>
                            @elseif ($sudahLunas)
                                <div class="mt-1"><span class="badge b-green">Denda {{ $rp($dendaTotal) }} lunas</span></div>
                            @endif
                        @elseif ($p->telat_hari > 0)
                            <span class="badge b-red">Terlambat {{ $p->telat_hari }} hari</span>
                            <div class="text-xs mt-1" style="color:#B42318">Denda berjalan {{ $rp($p->telat_denda) }}</div>
                        @elseif ($due && $due->isToday())
                            <span class="badge b-amber">Jatuh tempo hari ini</span>
                        @else
                            <span class="badge b-green">Dipinjam</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex justify-end gap-2 flex-wrap">
                            @if ($selesai)
                                @if ($belumLunas)
                                    <form method="POST" action="{{ route('admin.pengembalian.lunas', $p) }}"
                                          data-konfirmasi="Tandai denda {{ $rp($dendaTotal) }} atas nama {{ $p->user->name ?? 'peminjam' }} sebagai lunas? Peminjam akan bisa mengajukan peminjaman lagi."
                                          data-judul="Tandai denda lunas" data-tombol="Ya, tandai lunas">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-primary btn-sm" type="submit">Tandai lunas</button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.pengembalian.show', $p) }}" class="btn btn-ghost btn-sm">Ubah status</a>
                            @elseif ($p->telat_hari > 0)
                                <a href="{{ route('admin.pengembalian.show', $p) }}" class="btn btn-primary btn-sm">Proses keterlambatan</a>
                            @else
                                <a href="{{ route('admin.pengembalian.show', $p) }}" class="btn btn-primary btn-sm">Tandai dikembalikan</a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-10" style="color:var(--muted)">
                        @if ($status === 'dikembalikan')
                            Belum ada peminjaman yang dikembalikan.
                        @elseif ($status === 'denda')
                            Tidak ada denda yang belum lunas.
                        @elseif ($status === 'semua')
                            Belum ada data pengembalian.
                        @else
                            Tidak ada peminjaman yang menunggu dikembalikan.
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $peminjaman->links() }}</div>
</div>

<p class="text-xs mt-3" style="color:var(--muted)">
    Denda keterlambatan Rp {{ number_format($tarif, 0, ',', '.') }} per hari. Peminjam yang terlambat atau punya denda belum lunas tidak bisa mengajukan peminjaman baru.
    <span id="adLive" role="status" style="margin-left:6px"></span>
</p>
@include('admin.pengembalian._konfirmasi')
@endsection

@push('scripts')
<script>
(() => {
    const JEDA = 10000;   // periksa pembaruan tiap 10 detik
    const wilayah = ['adStats', 'adTable'];
    const info = document.getElementById('adLive');
    let sibuk = false, berhenti = false, pewaktu = null;

    const jam = () => new Date().toLocaleTimeString('id-ID', { timeZone: 'Asia/Jakarta', hour12: false }).replace(/\./g, ':');
    const tampil = pesan => { info.textContent = pesan; };

    async function segarkan() {
        // Jangan mengganti isi tabel saat modal konfirmasi sedang terbuka
        if (sibuk || berhenti || document.hidden || document.getElementById('kfm')?.classList.contains('open')) return;
        sibuk = true;
        try {
            const res = await fetch(location.pathname + location.search, {
                credentials: 'same-origin',
                cache: 'no-store',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
            });

            // Dialihkan ke halaman lain (mis. sesi login habis): hentikan pembaruan.
            if (res.redirected) {
                berhenti = true;
                tampil('Sesi berakhir, muat ulang halaman.');
                return;
            }
            if (!res.ok) throw new Error('HTTP ' + res.status);

            const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
            wilayah.forEach(id => {
                const lama = document.getElementById(id), baru = doc.getElementById(id);
                if (lama && baru && lama.innerHTML !== baru.innerHTML) lama.innerHTML = baru.innerHTML;
            });
            tampil('Diperbarui otomatis, ' + jam() + ' WIB');
        } catch (e) {
            tampil('Gagal memperbarui, mencoba lagi...');
        } finally {
            sibuk = false;
        }
    }

    function jadwal() {
        clearTimeout(pewaktu);
        pewaktu = setTimeout(async () => { await segarkan(); jadwal(); }, JEDA);
    }

    document.addEventListener('visibilitychange', () => { if (!document.hidden) segarkan(); });
    window.addEventListener('online', segarkan);

    tampil('Diperbarui otomatis, ' + jam() + ' WIB');
    jadwal();
})();
</script>
@endpush