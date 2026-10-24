@extends('admin.layout')
@section('title', 'Tambah pengguna')

@section('content')
<div class="head">
    <div>
        <h1>Tambah pengguna</h1>
        <p>Buat akun baru untuk administrator, petugas, atau peminjam.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.users.store') }}" class="card p-6 max-w-2xl">
    @csrf

    <div class="grid sm:grid-cols-2 gap-5">
        <div class="sm:col-span-2">
            <label class="label" for="name">Nama lengkap</label>
            <input id="name" name="name" value="{{ old('name') }}" class="input @error('name') is-invalid @enderror" required>
            @error('name') <p class="err">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="username">Username</label>
            <input id="username" name="username" value="{{ old('username') }}" class="input @error('username') is-invalid @enderror" required>
            @error('username') <p class="err">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" required>
            @error('email') <p class="err">{{ $message }}</p> @enderror
        </div>

        <div class="sm:col-span-2">
            <label class="label" for="role">Peran</label>
            <select id="role" name="role" class="input @error('role') is-invalid @enderror" required>
                @foreach ($roles as $k => $v)
                    <option value="{{ $k }}" @selected(old('role', 'peminjam') === $k)>{{ $v }}</option>
                @endforeach
            </select>
            @error('role') <p class="err">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="password">Kata sandi</label>
            <input id="password" type="password" name="password" class="input @error('password') is-invalid @enderror" autocomplete="new-password" required>
            <p class="hint">Minimal 8 karakter.</p>
            @error('password') <p class="err">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="input" autocomplete="new-password" required>
        </div>
    </div>

    <div class="flex gap-3 mt-7">
        <button class="btn btn-primary" type="submit">Tambah pengguna</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</form>
@endsection