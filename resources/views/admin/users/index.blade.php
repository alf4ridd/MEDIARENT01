@extends('admin.layout')
@section('title', 'Pengguna')

@section('content')
<div class="head">
    <div>
        <h1>Pengguna</h1>
        <p>Kelola akun administrator, petugas, dan peminjam.</p>
    </div>
    <div class="tools">
        <a class="btn btn-primary" href="{{ route('admin.users.create') }}">@include('admin.partials.icon', ['name' => 'plus', 'class' => 'sm']) Tambah pengguna</a>
    </div>
</div>

<form method="GET" class="card p-4 mb-4 flex flex-col sm:flex-row gap-3">
    <input type="search" name="q" value="{{ request('q') }}" class="input sm:flex-1" placeholder="Cari nama, username, atau email" aria-label="Cari pengguna">
    <select name="role" class="input sm:w-48" aria-label="Filter peran">
        <option value="">Semua peran</option>
        @foreach ($roles as $k => $v) <option value="{{ $k }}" @selected(request('role') === $k)>{{ $v }}</option> @endforeach
    </select>
    <button class="btn btn-ghost">Terapkan</button>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="tbl">
            <thead><tr><th>Pengguna</th><th>Username</th><th>Peran</th><th>Terdaftar</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
            @forelse ($users as $u)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <span class="avatar">{{ \App\Support\Ui::initials($u->name) }}</span>
                            <div class="min-w-0"><div class="font-semibold truncate">{{ $u->name }}</div><div class="text-xs truncate" style="color:var(--muted)">{{ $u->email }}</div></div>
                        </div>
                    </td>
                    <td>{{ $u->username }}</td>
                    <td><span class="badge {{ $u->role === 'admin' ? 'b-blue' : ($u->role === 'petugas' ? 'b-amber' : 'b-gray') }}">{{ $roles[$u->role] ?? $u->role }}</span></td>
                    <td class="whitespace-nowrap" style="color:var(--muted)">{{ $u->created_at?->translatedFormat('d M Y') }}</td>
                    <td>
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-ghost btn-sm">Ubah</a>
                            @if ($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna {{ addslashes($u->name) }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-10" style="color:var(--muted)">Tidak ada pengguna yang cocok dengan pencarianmu.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection