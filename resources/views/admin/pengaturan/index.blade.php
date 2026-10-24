@extends('admin.layout')
@section('title', 'Pengaturan')

@section('content')
<div class="head">
    <div>
        <h1>Pengaturan</h1>
        <p>Kelola profil dan keamanan akun administrator.</p>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-5 items-start">

    {{-- Profil admin --}}
    <form method="POST" action="{{ route('admin.pengaturan.profil') }}" class="card p-6">
        @csrf
        @method('PUT')

        <div class="flex items-center gap-4 mb-6">
            <span class="avatar" style="width:56px;height:56px;font-size:1.1rem">{{ \App\Support\Ui::initials($user->name) }}</span>
            <div class="min-w-0">
                <h2 style="font-size:1.05rem;font-weight:700;margin:0">Profil admin</h2>
                <p class="hint" style="margin:0">Peran: {{ $user->role === 'admin' ? 'Administrator' : ucfirst($user->role) }}</p>
            </div>
        </div>

        <div class="grid gap-5">
            <div>
                <label class="label" for="name">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" class="input @error('name', 'profil') is-invalid @enderror" required>
                @error('name', 'profil') <p class="err">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="label" for="username">Username</label>
                <input id="username" name="username" value="{{ old('username', $user->username) }}" class="input @error('username', 'profil') is-invalid @enderror" required>
                @error('username', 'profil') <p class="err">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="input @error('email', 'profil') is-invalid @enderror" required>
                @error('email', 'profil') <p class="err">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-7">
            <button class="btn btn-primary" type="submit">Simpan profil</button>
        </div>
    </form>

    {{-- Ubah kata sandi --}}
    <form method="POST" action="{{ route('admin.pengaturan.password') }}" class="card p-6">
        @csrf
        @method('PUT')

        <h2 style="font-size:1.05rem;font-weight:700;margin:0 0 4px">Ubah kata sandi</h2>
        <p class="hint" style="margin:0 0 24px">Gunakan minimal 8 karakter dan jangan sama dengan kata sandi lama.</p>

        <div class="grid gap-5">
            <div>
                <label class="label" for="current_password">Kata sandi saat ini</label>
                <input id="current_password" type="password" name="current_password" class="input @error('current_password', 'password') is-invalid @enderror" autocomplete="current-password" required>
                @error('current_password', 'password') <p class="err">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="label" for="new_password">Kata sandi baru</label>
                <input id="new_password" type="password" name="password" class="input @error('password', 'password') is-invalid @enderror" autocomplete="new-password" required>
                @error('password', 'password') <p class="err">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="label" for="password_confirmation">Ulangi kata sandi baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input" autocomplete="new-password" required>
            </div>
        </div>

        <div class="mt-7">
            <button class="btn btn-primary" type="submit">Ubah kata sandi</button>
        </div>
    </form>

</div>
@endsection