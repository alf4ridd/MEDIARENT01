@extends('layouts.petugas')
@section('title', 'Proses Pengembalian')

@section('content')
@php
    $tempo = \Carbon\Carbon::parse($p->jatuh_tempo);
@endphp
<div class="pt-grid pt-grid-eq">
    <section class="pt-card">
        <h2 class="pt-card-title" style="margin-bottom:14px">Data peminjaman</h2>
        <dl class="pt-dl">
            <dt>Peminjam</dt><dd>{{ $p->peminjam_nama }}</dd>
            <dt>Alat</dt><dd>{{ $p->alat_nama }}</dd>
            <dt>Jumlah</dt><dd>{{ $p->jumlah }} unit</dd>
            <dt>Tanggal pinjam</dt><dd>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->translatedFormat('d M Y') }}</dd>
            <dt>Jatuh tempo</dt><dd>{{ $tempo->translatedFormat('d M Y, H:i') }} WIB</dd>
        </dl>
        <hr style="border:0;border-top:1px solid var(--pt-line);margin:16px 0">
        <p class="pt-muted" style="margin:0">
            Petugas hanya mencatat tanggal dan kondisi pengembalian. Denda dikelola oleh admin.
        </p>
    </section>

    <section class="pt-card">
        <h2 class="pt-card-title" style="margin-bottom:14px">Form pengembalian</h2>
        <form method="POST" action="{{ route('petugas.pengembalian.store', $p->id) }}">
            @csrf
            <div class="pt-form-grid">
                <div class="pt-field">
                    <label for="tanggal_kembali">Tanggal & jam kembali (WIB)</label>
                    <input class="pt-input" type="datetime-local" id="tanggal_kembali" name="tanggal_kembali"
                           value="{{ old('tanggal_kembali', now()->format('Y-m-d\TH:i')) }}" required>
                    @error('tanggal_kembali') <span class="pt-error">{{ $message }}</span> @enderror
                </div>
                <div class="pt-field">
                    <label for="kondisi_kembali">Kondisi alat</label>
                    <select class="pt-select" id="kondisi_kembali" name="kondisi_kembali" required>
                        @foreach (['baik' => 'Baik', 'rusak_ringan' => 'Rusak ringan', 'rusak_berat' => 'Rusak berat'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('kondisi_kembali', 'baik') === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                    @error('kondisi_kembali') <span class="pt-error">{{ $message }}</span> @enderror
                </div>
                <div class="pt-field is-full">
                    <label for="catatan">Catatan (opsional)</label>
                    <textarea class="pt-textarea" id="catatan" name="catatan" maxlength="500">{{ old('catatan') }}</textarea>
                    @error('catatan') <span class="pt-error">{{ $message }}</span> @enderror
                </div>

                <div class="is-full pt-card" style="background:var(--pt-50);border-color:var(--pt-100)">
                    <div class="pt-muted">Keterlambatan</div>
                    <div class="pt-stat-value" id="estHari" style="font-size:24px;margin:2px 0 0">Tepat waktu</div>
                    <div class="pt-muted">Denda dihitung dan dikelola oleh admin.</div>
                </div>
            </div>
            <div class="pt-actions" style="margin-top:16px">
                <button class="pt-btn pt-btn-primary">Simpan pengembalian</button>
                <a href="{{ route('petugas.aktif.index') }}" class="pt-btn">Batal</a>
            </div>
        </form>
    </section>
</div>
@endsection

@push('scripts')
<script>
    const tempo = new Date(@js($tempo->format('Y-m-d\TH:i:s')));
    const input = document.getElementById('tanggal_kembali');

    function hitung() {
        const kembali = new Date(input.value);
        let hari = 0;
        if (!isNaN(kembali) && kembali > tempo) hari = Math.ceil((kembali - tempo) / 86400000);
        document.getElementById('estHari').textContent = hari > 0 ? `Terlambat ${hari} hari` : 'Tepat waktu';
    }
    input.addEventListener('input', hitung);
    hitung();
</script>
@endpush