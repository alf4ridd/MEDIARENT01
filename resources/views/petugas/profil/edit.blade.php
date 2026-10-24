@extends('layouts.petugas')
@section('title', 'Profil & Kata Sandi')

@section('content')
<div class="pt-grid pt-grid-eq">
    <section class="pt-card">
        <h2 class="pt-card-title" style="margin-bottom:14px">Profil</h2>
        <form method="POST" action="{{ route('petugas.profil.update') }}">
            @csrf @method('PUT')
            <div class="pt-form-grid">
                <div class="pt-field is-full">
                    <label for="name">Nama</label>
                    <input class="pt-input" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name') <span class="pt-error">{{ $message }}</span> @enderror
                </div>
                <div class="pt-field is-full">
                    <label for="email">Email</label>
                    <input class="pt-input" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email') <span class="pt-error">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="pt-actions" style="margin-top:16px"><button class="pt-btn pt-btn-primary">Simpan profil</button></div>
        </form>
    </section>

    <section class="pt-card">
        <h2 class="pt-card-title" style="margin-bottom:14px">Ganti kata sandi</h2>
        <form method="POST" action="{{ route('petugas.profil.password') }}">
            @csrf @method('PUT')
            <div class="pt-form-grid">
                <div class="pt-field is-full">
                    <label for="password_lama">Kata sandi lama</label>
                    <input class="pt-input" type="password" id="password_lama" name="password_lama" autocomplete="current-password" required>
                    @if ($errors->sandi->has('password_lama')) <span class="pt-error">{{ $errors->sandi->first('password_lama') }}</span> @endif
                    @error('password_lama') <span class="pt-error">{{ $message }}</span> @enderror
                </div>
                <div class="pt-field is-full">
                    <label for="password">Kata sandi baru</label>
                    <input class="pt-input" type="password" id="password" name="password" autocomplete="new-password" required minlength="8">
                    @error('password') <span class="pt-error">{{ $message }}</span> @enderror
                </div>
                <div class="pt-field is-full">
                    <label for="password_confirmation">Ulangi kata sandi baru</label>
                    <input class="pt-input" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
                </div>
            </div>
            <div class="pt-actions" style="margin-top:16px"><button class="pt-btn pt-btn-primary">Ganti kata sandi</button></div>
        </form>
    </section>
</div>
@endsection
