@extends('admin.layout')
@section('title', 'Peminjaman')

@section('content')
@php
    $tabs = [
        'menunggu'     => 'Menunggu',
        'disetujui'    => 'Dipinjam',
        'dikembalikan' => 'Dikembalikan',
        'ditolak'      => 'Ditolak',
        'semua'        => 'Semua',
    ];
@endphp

<div class="head">
    <div>
        <h1>Peminjaman</h1>
        <p>Setujui pengajuan, pantau alat yang dipinjam, dan tandai alat yang sudah dikembalikan.</p>
    </div>
    <div class="tools">
        <a class="btn btn-primary" href="{{ route('admin.peminjaman.create') }}">@include('admin.partials.icon', ['name' => 'plus', 'class' => 'sm']) Tambah peminjaman</a>
    </div>
</div>

{{-- Tab status --}}
<div class="flex flex-wrap gap-2 mb-4" role="tablist" aria-label="Filter status">
    @foreach ($tabs as $key => $label)
        @php $jumlah = $key === 'semua' ? $hitung->sum() : ($hitung[$key] ?? 0); @endphp
        <a href="{{ route('admin.peminjaman.index', array_filter(['status' => $key, 'q' => request('q')])) }}"
           class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-ghost' }}"
           @if ($status === $key) aria-current="page" @endif>
            {{ $label }}
            <span class="badge {{ $status === $key ? '' : 'b-blue' }}" @if ($status === $key) style="background:rgba(255,255,255,.25);color:#fff" @endif>{{ $jumlah }}</span>
        </a>
    @endforeach
</div>

<form method="GET" class="card p-4 mb-4 flex flex-col sm:flex-row gap-3">
    <input type="hidden" name="status" value="{{ $status }}">
    <input type="search" name="q" value="{{ request('q') }}" class="input sm:flex-1" placeholder="Cari nama peminjam atau nama alat" aria-label="Cari peminjaman">
    <button class="btn btn-ghost">Cari</button>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Peminjam</th>
                    <th>Alat</th>
                    <th>Jumlah</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($peminjaman as $p)
                @php [$labelBadge, $kelasBadge] = $p->badge; @endphp
                <tr>
                    <td class="font-semibold whitespace-nowrap">{{ $p->kode }}</td>
                    <td>
                        <div class="flex items-center gap-3">
                            <span class="avatar">{{ \App\Support\Ui::initials($p->user->name ?? '?') }}</span>
                            <div class="min-w-0">
                                <div class="font-semibold truncate">{{ $p->user->name ?? 'Pengguna dihapus' }}</div>
                                <div class="text-xs truncate" style="color:var(--muted)">{{ $p->user->username ?? '' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="font-semibold">{{ $p->alat->nama ?? 'Alat dihapus' }}</div>
                        <div class="text-xs" style="color:var(--muted)">{{ $p->alat->kategori->nama ?? '' }}</div>
                    </td>
                    <td class="font-semibold">{{ $p->jumlah }}</td>
                    <td class="whitespace-nowrap">
                        {{ $p->periodeLabel() }}
                        <div class="text-xs" style="color:var(--muted)">{{ $p->lama_hari }} hari</div>
                    </td>
                    <td><span class="badge {{ $kelasBadge }}">{{ $labelBadge }}</span></td>
                    <td>
                        <div class="flex justify-end gap-2 flex-wrap">
                            @if ($p->status === 'menunggu')
                                <form method="POST" action="{{ route('admin.peminjaman.setujui', $p) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-ok" type="submit">Setujui</button>
                                </form>
                                <form method="POST" action="{{ route('admin.peminjaman.tolak', $p) }}" onsubmit="return confirm('Tolak pengajuan {{ $p->kode }}?')">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-no" type="submit">Tolak</button>
                                </form>
                            @elseif ($p->status === 'disetujui')
                                {{-- Alat sudah kembali: buka form pengembalian untuk mengubah status menjadi Dikembalikan --}}
                                <a href="{{ route('admin.pengembalian.show', $p) }}" class="btn btn-sm btn-ok">Tandai dikembalikan</a>
                            @endif

                            <form method="POST" action="{{ route('admin.peminjaman.destroy', $p) }}" onsubmit="return confirm('Hapus data {{ $p->kode }}? Tindakan ini tidak bisa dibatalkan.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-10" style="color:var(--muted)">
                        Tidak ada data peminjaman pada tab ini.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $peminjaman->links() }}</div>
@endsection