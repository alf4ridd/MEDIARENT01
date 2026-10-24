@extends('admin.layout')
@section('title', 'Tambah peminjaman')

@section('actions')
    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-ghost btn-sm">Kembali</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.peminjaman.store') }}" class="card p-6 max-w-3xl">
    @csrf

    <div class="grid sm:grid-cols-2 gap-5">
        <div class="sm:col-span-2">
            <label class="label" for="user_id">Peminjam</label>
            <select id="user_id" name="user_id" class="input @error('user_id') is-invalid @enderror" required>
                <option value="">Pilih peminjam</option>
                @foreach ($users as $u)
                    <option value="{{ $u->id }}" @selected(old('user_id') == $u->id)>{{ $u->name }} ({{ $u->username }})</option>
                @endforeach
            </select>
            @error('user_id') <p class="err">{{ $message }}</p> @enderror
        </div>

        <div class="sm:col-span-2">
            <label class="label" for="alat_id">Alat</label>
            <select id="alat_id" name="alat_id" class="input @error('alat_id') is-invalid @enderror" required>
                <option value="">Pilih alat</option>
                @foreach ($alat as $a)
                    <option value="{{ $a->id }}" data-tersedia="{{ $a->tersedia }}" @selected(old('alat_id') == $a->id)>
                        {{ $a->nama }} ({{ $a->kode }}) · tersedia {{ $a->tersedia }}
                    </option>
                @endforeach
            </select>
            @error('alat_id') <p class="err">{{ $message }}</p> @enderror
            @if ($alat->isEmpty())
                <p class="hint">Tidak ada alat dengan kondisi baik dan stok tersedia saat ini.</p>
            @endif
        </div>

        <div>
            <label class="label" for="jumlah">Jumlah</label>
            <input id="jumlah" type="number" min="1" name="jumlah" value="{{ old('jumlah', 1) }}"
                   class="input @error('jumlah') is-invalid @enderror" required>
            @error('jumlah') <p class="err">{{ $message }}</p> @enderror
            <p class="hint" id="hint-stok">Pilih alat untuk melihat stok tersedia.</p>
        </div>

        <div></div>

        <div>
            <label class="label" for="tanggal_pinjam">Tanggal pinjam</label>
            <input id="tanggal_pinjam" type="date" name="tanggal_pinjam"
                   value="{{ old('tanggal_pinjam', now()->format('Y-m-d')) }}"
                   class="input @error('tanggal_pinjam') is-invalid @enderror" required>
            @error('tanggal_pinjam') <p class="err">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="jatuh_tempo">Jatuh tempo</label>
            <input id="jatuh_tempo" type="datetime-local" name="jatuh_tempo"
                   value="{{ old('jatuh_tempo', now()->addDays(3)->setTime(17, 0)->format('Y-m-d\TH:i')) }}"
                   class="input @error('jatuh_tempo') is-invalid @enderror" required>
            @error('jatuh_tempo') <p class="err">{{ $message }}</p> @enderror
            <p class="hint">Atur jam batas pengembalian, misalnya 17:00.</p>
        </div>

        <div class="sm:col-span-2">
            <label class="label" for="catatan">Catatan</label>
            <textarea id="catatan" name="catatan" rows="3" class="input @error('catatan') is-invalid @enderror"
                      placeholder="Opsional, misalnya keperluan peminjaman">{{ old('catatan') }}</textarea>
            @error('catatan') <p class="err">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex gap-3 mt-7">
        <button class="btn btn-primary">Simpan peminjaman</button>
        <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</form>

@push('scripts')
<script>
    (function () {
        var alat   = document.getElementById('alat_id');
        var jumlah = document.getElementById('jumlah');
        var hint   = document.getElementById('hint-stok');

        function perbarui() {
            var opt = alat.options[alat.selectedIndex];
            var max = opt ? parseInt(opt.getAttribute('data-tersedia'), 10) : NaN;

            if (isNaN(max)) {
                jumlah.removeAttribute('max');
                hint.textContent = 'Pilih alat untuk melihat stok tersedia.';
                return;
            }

            jumlah.max = max;
            if (parseInt(jumlah.value, 10) > max) jumlah.value = max;
            hint.textContent = 'Stok tersedia: ' + max + ' unit.';
        }

        alat.addEventListener('change', perbarui);
        perbarui();
    })();
</script>
@endpush
@endsection