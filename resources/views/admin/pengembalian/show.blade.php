@extends('admin.layout')
@section('title', $selesai ? 'Ubah pengembalian' : ($hariTelat > 0 ? 'Proses keterlambatan' : 'Proses pengembalian'))

@section('actions')
    <a href="{{ route('admin.pengembalian.index', ['status' => $selesai ? 'dikembalikan' : 'disetujui']) }}" class="btn btn-ghost btn-sm">Kembali</a>
@endsection

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');

    $pinjam  = $peminjaman->tanggal_pinjam ?? $peminjaman->created_at;
    $pinjam  = $pinjam ? \Illuminate\Support\Carbon::parse($pinjam) : null;
    $due     = $peminjaman->jatuh_tempo ? \Illuminate\Support\Carbon::parse($peminjaman->jatuh_tempo) : null;
    $kembali = $peminjaman->dikembalikan_pada ? \Illuminate\Support\Carbon::parse($peminjaman->dikembalikan_pada) : null;

    $statusAwal  = old('status', 'dikembalikan');
    $kondisiAwal = old('kondisi_kembali', $pengembalian->kondisi_kembali ?? array_key_first($kondisi));
    $dendaRusak  = old('denda_kerusakan', $pengembalian->denda_kerusakan ?? 0);
    $catatan     = old('catatan_pengembalian', $pengembalian->catatan ?? '');

    // Pembayaran denda (hanya untuk pengembalian yang tercatat dan ada dendanya)
    $dendaTotal = (int) ($pengembalian->total_denda ?? 0);
    $stDenda    = $pengembalian->status_denda ?? null;
    $adaDenda   = $selesai && $dendaTotal > 0;
    $lunasPada  = ($pengembalian && $pengembalian->dilunasi_pada)
        ? \Illuminate\Support\Carbon::parse($pengembalian->dilunasi_pada) : null;
@endphp

<style>
    .pg-wrap { display:grid; grid-template-columns:minmax(300px,380px) 1fr; gap:16px; align-items:start; }
    @media (max-width:1000px) { .pg-wrap { grid-template-columns:1fr; } }
    .pg-stack { display:grid; gap:16px; }
    .pg-row { display:flex; justify-content:space-between; gap:16px; padding:6px 0; font-size:.875rem; }
    .pg-row span:first-child { color:var(--muted); }
    .pg-row span:last-child { font-weight:600; text-align:right; }
    .pg-two { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    @media (max-width:640px) { .pg-two { grid-template-columns:1fr; } }
</style>

<div class="pg-wrap">
    {{-- Ringkasan --}}
    <div class="card p-5">
        <h2 class="font-semibold mb-3">Ringkasan peminjaman</h2>
        <div class="pg-row"><span>Peminjam</span><span>{{ $peminjaman->user->name ?? 'Pengguna dihapus' }}</span></div>
        <div class="pg-row"><span>Alat</span><span>{{ $peminjaman->alat->nama ?? 'Alat dihapus' }}</span></div>
        <div class="pg-row"><span>Jumlah</span><span>{{ $peminjaman->jumlah ?? 1 }} unit</span></div>
        <div class="pg-row"><span>Tanggal pinjam</span><span>{{ $pinjam?->translatedFormat('d M Y') ?? '-' }}</span></div>
        <div class="pg-row"><span>Jatuh tempo</span><span>{{ $due?->translatedFormat('d M Y') ?? '-' }}</span></div>
        @if ($selesai)
            <div class="pg-row"><span>Dikembalikan</span><span>{{ $kembali?->translatedFormat('d M Y') ?? '-' }}</span></div>
        @endif
        <div class="pg-row">
            <span>Status</span>
            <span>
                @if ($selesai)
                    <span class="badge b-green">Dikembalikan</span>
                @elseif ($hariTelat > 0)
                    <span class="badge b-red">Terlambat {{ $hariTelat }} hari</span>
                @else
                    <span class="badge b-green">Dipinjam</span>
                @endif
            </span>
        </div>
        @if ($adaDenda)
            <div class="pg-row">
                <span>Denda</span>
                <span>
                    {{ $rp($dendaTotal) }}
                    @if ($stDenda === 'lunas')
                        <span class="badge b-green">Lunas</span>
                    @else
                        <span class="badge b-amber">Belum lunas</span>
                    @endif
                </span>
            </div>
        @endif

        @if ($hariTelat > 0)
            <div class="mt-3 p-3 rounded-xl text-sm" style="background:#FFE4E1;color:#B42318">
                Denda keterlambatan: <b>{{ $rp($dendaTelat) }}</b>
                ({{ $hariTelat }} hari × {{ $rp($tarif) }})
                @if (! $selesai)
                    <div class="text-xs mt-1">Denda terus bertambah setiap hari sampai pengembalian dicatat.</div>
                @endif
            </div>
        @endif
    </div>

    <div class="pg-stack">
        {{-- Form --}}
        <div class="card p-5">
            <h2 class="font-semibold mb-4">
                {{ $selesai ? 'Ubah status pengembalian' : ($hariTelat > 0 ? 'Proses keterlambatan' : 'Catat pengembalian') }}
            </h2>

            <form method="POST" action="{{ route('admin.pengembalian.proses', $peminjaman) }}" id="pgForm">
                @csrf

                <div class="mb-4">
                    <label class="label" for="status">Status peminjaman</label>
                    <select class="input @error('status') is-invalid @enderror" id="status" name="status">
                        <option value="dikembalikan" @selected($statusAwal === 'dikembalikan')>Dikembalikan</option>
                        <option value="disetujui" @selected($statusAwal === 'disetujui')>Dipinjam (belum dikembalikan)</option>
                    </select>
                    @error('status')<div class="err">{{ $message }}</div>@enderror
                    <div class="hint" id="statusHint">
                        {{ $selesai ? 'Pilih Dipinjam untuk membatalkan pengembalian ini.' : 'Pilih Dikembalikan setelah peminjam menyerahkan alatnya.' }}
                    </div>
                </div>

                <div id="fieldKembali">
                    <div class="mb-4">
                        <label class="label" for="kondisi_kembali">Kondisi alat saat dikembalikan</label>
                        <select class="input @error('kondisi_kembali') is-invalid @enderror" id="kondisi_kembali" name="kondisi_kembali">
                            @foreach ($kondisi as $v => $l)
                                <option value="{{ $v }}" @selected($kondisiAwal === $v)>{{ $l }}</option>
                            @endforeach
                        </select>
                        @error('kondisi_kembali')<div class="err">{{ $message }}</div>@enderror
                        <div class="hint">Jika rusak berat, jumlah unit yang dipinjam dikurangi dari total stok alat.</div>
                    </div>

                    <div class="pg-two mb-4">
                        <div>
                            <label class="label" for="denda_kerusakan">Denda kerusakan (Rp)</label>
                            <input class="input @error('denda_kerusakan') is-invalid @enderror" type="number" min="0" step="1" id="denda_kerusakan" name="denda_kerusakan" value="{{ $dendaRusak }}">
                            @error('denda_kerusakan')<div class="err">{{ $message }}</div>@enderror
                            <div class="hint">Isi 0 jika tidak ada kerusakan.</div>
                        </div>
                        <div>
                            <div class="label">Total denda</div>
                            <div class="text-2xl font-bold" id="totalDenda">Rp 0</div>
                            <div class="hint">Keterlambatan ditambah kerusakan.</div>
                        </div>
                    </div>

                    @unless ($selesai)
                        {{-- Hanya muncul jika ada denda; kalau tidak dicentang, denda berstatus belum lunas --}}
                        <div class="mb-4" id="barisBayar" hidden>
                            <label class="flex items-center gap-2 text-sm" style="display:flex;gap:8px;align-items:center">
                                <input type="checkbox" name="bayar_langsung" value="1" @checked(old('bayar_langsung'))>
                                <span>Denda sudah dibayar langsung (langsung ditandai lunas)</span>
                            </label>
                            <div class="hint">Kosongkan jika peminjam belum membayar. Peminjam tidak bisa mengajukan peminjaman baru sampai denda lunas.</div>
                        </div>
                    @endunless

                    <div class="mb-4">
                        <label class="label" for="catatan_pengembalian">Catatan</label>
                        <textarea class="input @error('catatan_pengembalian') is-invalid @enderror" id="catatan_pengembalian" name="catatan_pengembalian" rows="3" maxlength="1000" placeholder="Opsional, misalnya kelengkapan aksesori atau kondisi fisik">{{ $catatan }}</textarea>
                        @error('catatan_pengembalian')<div class="err">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="flex gap-3">
                    <button class="btn btn-primary" type="submit" id="btnSimpan">{{ $selesai ? 'Simpan perubahan' : 'Catat pengembalian' }}</button>
                    <a class="btn btn-ghost" href="{{ route('admin.pengembalian.index', ['status' => $selesai ? 'dikembalikan' : 'disetujui']) }}">Batal</a>
                </div>
            </form>
        </div>

        {{-- Pembayaran denda (form terpisah dari form di atas) --}}
        @if ($adaDenda)
            <div class="card p-5">
                <h2 class="font-semibold mb-1">Pembayaran denda</h2>

                @if ($stDenda === 'lunas')
                    <p class="text-sm mb-3" style="color:var(--muted)">
                        Denda <b>{{ $rp($dendaTotal) }}</b> sudah lunas{{ $lunasPada ? ' pada ' . $lunasPada->translatedFormat('d M Y, H:i') . ' WIB' : '' }}.
                        Peminjam bisa mengajukan peminjaman baru.
                    </p>
                    <form method="POST" action="{{ route('admin.pengembalian.belum-lunas', $peminjaman) }}"
                          data-konfirmasi="Batalkan status lunas? Denda kembali belum lunas dan peminjam diblokir dari pengajuan baru."
                          data-judul="Batalkan status lunas" data-tombol="Ya, batalkan" data-bahaya="1">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-ghost btn-sm" type="submit">Batalkan status lunas</button>
                    </form>
                @else
                    <p class="text-sm mb-3" style="color:var(--muted)">
                        Denda <b>{{ $rp($dendaTotal) }}</b> belum dibayar. Peminjam belum bisa mengajukan peminjaman baru sampai status ini diubah menjadi lunas.
                    </p>
                    <form method="POST" action="{{ route('admin.pengembalian.lunas', $peminjaman) }}"
                          data-konfirmasi="Tandai denda {{ $rp($dendaTotal) }} atas nama {{ $peminjaman->user->name ?? 'peminjam' }} sebagai lunas? Peminjam akan bisa mengajukan peminjaman lagi."
                          data-judul="Tandai denda lunas" data-tombol="Ya, tandai lunas">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-primary" type="submit">Tandai lunas</button>
                    </form>
                @endif
            </div>
        @endif
    </div>
</div>
@include('admin.pengembalian._konfirmasi')
@endsection

@push('scripts')
<script>
(() => {
    const status = document.getElementById('status'), area = document.getElementById('fieldKembali');
    const denda = document.getElementById('denda_kerusakan'), total = document.getElementById('totalDenda');
    const btn = document.getElementById('btnSimpan'), hint = document.getElementById('statusHint');
    const bayar = document.getElementById('barisBayar');
    const dendaTelat = {{ (int) $dendaTelat }}, selesai = @json($selesai);

    const rupiah = n => 'Rp ' + Math.max(0, n).toLocaleString('id-ID');
    const jumlah = () => dendaTelat + (parseInt(denda.value, 10) || 0);
    const hitung = () => {
        total.textContent = rupiah(jumlah());
        if (bayar) bayar.hidden = jumlah() <= 0 || status.value !== 'dikembalikan';
    };

    const atur = () => {
        const kembali = status.value === 'dikembalikan';
        area.hidden = !kembali;
        area.querySelectorAll('select, input, textarea').forEach(el => el.disabled = !kembali);
        if (kembali) {
            btn.textContent = selesai ? 'Simpan perubahan' : 'Catat pengembalian';
            hint.textContent = selesai ? 'Pilih Dipinjam untuk membatalkan pengembalian ini.' : 'Pilih Dikembalikan setelah peminjam menyerahkan alatnya.';
        } else {
            btn.textContent = selesai ? 'Ubah ke Dipinjam' : 'Simpan';
            hint.textContent = selesai
                ? 'Catatan pengembalian dan dendanya akan dihapus, lalu alat kembali tercatat dipinjam.'
                : 'Peminjaman tetap berstatus Dipinjam.';
        }
        hitung();
    };

    status.addEventListener('change', atur);
    denda.addEventListener('input', hitung);
    atur();
})();
</script>
@endpush