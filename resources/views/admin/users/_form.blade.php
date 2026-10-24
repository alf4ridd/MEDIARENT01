@php $editing = isset($user); @endphp
<div class="grid sm:grid-cols-2 gap-5">
    <div class="sm:col-span-2">
        <label class="label" for="name">Nama lengkap</label>
        <input id="name" name="name" value="{{ old('name', $user->name ?? '') }}" class="input @error('name') is-invalid @enderror" required>
        @error('name') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="label" for="username">Username</label>
        <input id="username" name="username" value="{{ old('username', $user->username ?? '') }}" class="input @error('username') is-invalid @enderror" required>
        @error('username') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="label" for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="input @error('email') is-invalid @enderror" required>
        @error('email') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div class="sm:col-span-2">
        <label class="label" for="role">Peran</label>
        <select id="role" name="role" class="input @error('role') is-invalid @enderror" required>
            @foreach ($roles as $k => $v)
                <option value="{{ $k }}" @selected(old('role', $user->role ?? 'peminjam') === $k)>{{ $v }}</option>
            @endforeach
        </select>
        @error('role') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="label" for="password">Kata sandi</label>
        <input id="password" type="password" name="password" class="input @error('password') is-invalid @enderror" autocomplete="new-password" @required(! $editing)>
        <p class="hint">{{ $editing ? 'Kosongkan jika tidak ingin mengubah.' : 'Minimal 8 karakter.' }}</p>
        @error('password') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="label" for="password_confirmation">Ulangi kata sandi</label>
        <input id="password_confirmation" type="password" name="password_confirmation" class="input" autocomplete="new-password" @required(! $editing)>
    </div>
</div>
<div class="flex gap-3 mt-7">
    <button class="btn btn-primary">{{ $editing ? 'Simpan perubahan' : 'Tambah pengguna' }}</button>
    <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Batal</a>
</div>