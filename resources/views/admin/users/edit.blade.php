@extends('admin.layout')
@section('title', 'Ubah pengguna')

@section('content')
<div class="head">
    <div>
        <h1>Ubah pengguna</h1>
        <p>Perbarui data akun {{ $user->name }}.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.users.update', $user) }}" class="card p-6 max-w-2xl">
    @csrf
    @method('PUT')

    <div class="grid sm:grid-cols-2 gap-5">
        <div class="sm:col-span-2">
            <label class="label" for="name">Nama lengkap</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" class="input @error('name') is-invalid @enderror" required>
            @error('name') <p class="err">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="username">Username</label>
            <input id="username" name="username" value="{{ old('username', $user->username) }}" class="input @error('username') is-invalid @enderror" required>
            @error('username') <p class="err">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="input @error('email') is-invalid @enderror" required>
            @error('email') <p class="err">{{ $message }}</p> @enderror
        </div>

        <div class="sm:col-span-2">
            <label class="label" for="role">Peran</label>
            <select id="role" name="role" class="input @error('role') is-invalid @enderror" required>
                @foreach ($roles as $k => $v)
                    <option value="{{ $k }}" @selected(old('role', $user->role) === $k)>{{ $v }}</option>
                @endforeach
            </select>
            @error('role') <p class="err">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="password">Kata sandi baru</label>
            <input id="password" type="password" name="password" class="input @error('password') is-invalid @enderror" autocomplete="new-password">
            <p class="hint">Kosongkan jika tidak ingin mengubah.</p>
            @error('password') <p class="err">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="password_confirmation">Ulangi kata sandi baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="input" autocomplete="new-password">
        </div>
    </div>

    <div class="flex gap-3 mt-7">
        <button class="btn btn-primary" type="submit">Simpan perubahan</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</form>
@endsection