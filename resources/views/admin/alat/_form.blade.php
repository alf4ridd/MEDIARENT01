@php
    $field = fn ($n) => old($n, $alat->{$n});
    $err = fn ($n) => $errors->first($n);
@endphp
<div class="cols">
    <div class="field">
        <label for="kode">Kode alat</label>
        <input id="kode" name="kode" value="{{ $field('kode') }}" placeholder="Contoh: KMR-004" required>
        @if ($err('kode'))<div class="err">{{ $err('kode') }}</div>@endif
    </div>
    <div class="field">
        <label for="nama">Nama alat</label>
        <input id="nama" name="nama" value="{{ $field('nama') }}" placeholder="Contoh: Sony Alpha A6400" required>
        @if ($err('nama'))<div class="err">{{ $err('nama') }}</div>@endif
    </div>
</div>
<div class="cols">
    <div class="field">
        <label for="kategori_id">Kategori</label>
        <select id="kategori_id" name="kategori_id" required>
            <option value="">Pilih kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" @selected((string) $field('kategori_id') === (string) $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
        @if ($err('kategori_id'))<div class="err">{{ $err('kategori_id') }}</div>@endif
        @if ($kategori->isEmpty())
            <div class="hint">Belum ada kategori. <a href="{{ route('admin.kategori.index') }}" style="color:var(--blue);font-weight:600">Buat kategori dulu</a>.</div>
        @endif
    </div>
    <div class="field">
        <label for="merek">Merek <span style="color:var(--muted);font-weight:400">(opsional)</span></label>
        <input id="merek" name="merek" value="{{ $field('merek') }}" placeholder="Contoh: Sony">
        @if ($err('merek'))<div class="err">{{ $err('merek') }}</div>@endif
    </div>
</div>
<div class="cols">
    <div class="field">
        <label for="stok">Jumlah unit (stok)</label>
        <input id="stok" type="number" min="1" name="stok" value="{{ $field('stok') }}" required>
        @if ($err('stok'))<div class="err">{{ $err('stok') }}</div>@endif
    </div>
    <div class="field">
        <label for="kondisi">Kondisi</label>
        <select id="kondisi" name="kondisi" required>
            @foreach (\App\Models\Alat::KONDISI as $v => $l)
                <option value="{{ $v }}" @selected($field('kondisi') === $v)>{{ $l }}</option>
            @endforeach
        </select>
        <div class="hint">Alat berkondisi perawatan atau rusak tidak bisa dipinjam.</div>
        @if ($err('kondisi'))<div class="err">{{ $err('kondisi') }}</div>@endif
    </div>
</div>
<div class="field">
    <label for="deskripsi">Deskripsi <span style="color:var(--muted);font-weight:400">(opsional)</span></label>
    <textarea id="deskripsi" name="deskripsi" placeholder="Kelengkapan, spesifikasi, atau catatan penggunaan">{{ $field('deskripsi') }}</textarea>
    @if ($err('deskripsi'))<div class="err">{{ $err('deskripsi') }}</div>@endif
</div>
<div class="field">
    <label for="foto">Foto alat <span style="color:var(--muted);font-weight:400">(opsional)</span></label>
    @if ($alat->foto_url)
        <img id="fotoPreview" src="{{ $alat->foto_url }}" alt="Foto {{ $alat->nama }}" style="width:120px;height:90px;object-fit:cover;border-radius:10px;border:1px solid var(--line);margin-bottom:10px;display:block">
    @else
        <img id="fotoPreview" alt="Pratinjau foto" style="width:120px;height:90px;object-fit:cover;border-radius:10px;border:1px solid var(--line);margin-bottom:10px;display:none">
    @endif
    <input id="foto" type="file" name="foto" accept="image/*"
           onchange="const p=document.getElementById('fotoPreview');if(this.files[0]){p.src=URL.createObjectURL(this.files[0]);p.style.display='block'}">
    <div class="hint">JPG atau PNG, maksimal 2 MB.{{ $alat->foto_url ? ' Pilih file baru untuk mengganti foto.' : '' }}</div>
    @if ($err('foto'))<div class="err">{{ $err('foto') }}</div>@endif
</div>