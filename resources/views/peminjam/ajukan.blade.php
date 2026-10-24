@extends('layouts.peminjam-sidebar')
@section('title', 'Ajukan Peminjaman')
@section('content')
@php
    $berhasil = session('berhasil');
    $svgBox = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8"/></svg>';

    $maksHari = (int) ($maksHari ?? 14);
    $maksMenunggu = (int) ($maksMenunggu ?? 3);
    $maksPerHari = (int) ($maksPerHari ?? 3);
    $kuotaTerpakai = $kuotaTerpakai ?? [];

    $daftar = collect($pilihan ?? [])->map(function ($a) {
        $a->sisa = max(0, (int) $a->stok - (int) ($a->jml_dipinjam ?? 0));
        return $a;
    })->filter(fn ($a) => $a->sisa > 0)->values();

    $kats = $daftar->map(fn ($a) => $a->kategori->nama ?? 'Lainnya')->unique()->values();
    $terpilih = old('alat_id', $terpilih ?? request('alat'));
@endphp

<div class="aj">
@if ($berhasil)
    <div class="aj-card aj-ok aj-in">
        <div class="aj-ok-ic"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
        <h1>Pengajuan Terkirim</h1>
        <p>Pengajuan Anda sudah masuk dan sedang menunggu pemeriksaan petugas lab. Pantau statusnya di halaman riwayat.</p>
        <div class="aj-ok-box">
            <div class="aj-row"><span>No. pengajuan</span><b>#{{ $berhasil['no'] }}</b></div>
            <div class="aj-row"><span>Alat</span><b>{{ $berhasil['alat'] }}</b></div>
            <div class="aj-row"><span>Jumlah</span><b>{{ $berhasil['jumlah'] }} unit</b></div>
            <div class="aj-row"><span>Tanggal pinjam</span><b>{{ $berhasil['pinjam'] }}</b></div>
            <div class="aj-row"><span>Jatuh tempo</span><b>{{ $berhasil['tempo'] }}</b></div>
        </div>
        <div class="aj-ok-act">
            <a class="aj-btn pri" href="{{ route('peminjam.riwayat') }}">Lihat Riwayat</a>
            <a class="aj-btn out" href="{{ route('peminjam.ajukan') }}">Ajukan Lagi</a>
        </div>
    </div>
@else
    <header class="aj-head aj-in">
        <div>
            <span class="aj-chip">Peminjaman Alat</span>
            <h1>Ajukan Peminjaman</h1>
            <p>Pilih alat, atur jadwal, lalu kirim. Identitas Anda sudah terverifikasi, jadi pengajuan langsung diperiksa petugas lab.</p>
        </div>
        <ol class="aj-steps" id="ajSteps">
            <li class="aj-step on" data-s="1"><i><span>1</span></i><b>Pilih alat</b></li>
            <li class="aj-bar"></li>
            <li class="aj-step" data-s="2"><i><span>2</span></i><b>Atur jadwal</b></li>
            <li class="aj-bar"></li>
            <li class="aj-step" data-s="3"><i><span>3</span></i><b>Kirim</b></li>
        </ol>
    </header>

    @if (session('error'))
        <div class="aj-alert aj-in">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="aj-alert aj-in">Pengajuan belum bisa dikirim, mohon periksa:
            <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form id="ajForm" method="POST" action="{{ route('peminjam.simpan') }}" novalidate>
        @csrf
        <div class="aj-grid">
            <div class="aj-main">

                <section class="aj-card aj-in" style="--d:80ms">
                    <div class="aj-card-h">
                        <span class="aj-num">1</span>
                        <div><h2>Pilih alat</h2><p>Hanya alat berkondisi baik dengan stok tersedia yang ditampilkan.</p></div>
                    </div>

                    @if ($daftar->isEmpty())
                        <div class="aj-empty">Belum ada alat yang tersedia untuk dipinjam saat ini.</div>
                    @else
                        <div class="aj-tools-bar">
                            <div class="aj-search">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                                <input type="search" id="ajCari" placeholder="Cari nama alat..." aria-label="Cari alat" autocomplete="off">
                            </div>
                        </div>
                        <div class="aj-cats" id="ajCats">
                            <button type="button" class="aj-cat on" data-k="">Semua</button>
                            @foreach ($kats as $k)<button type="button" class="aj-cat" data-k="{{ $k }}">{{ $k }}</button>@endforeach
                        </div>

                        <div class="aj-tools" id="ajTools">
                            @foreach ($daftar as $a)
                                @php $kat = $a->kategori->nama ?? 'Lainnya'; $persen = $a->stok > 0 ? round($a->sisa / $a->stok * 100) : 0; @endphp
                                <label class="aj-tool" data-nama="{{ strtolower($a->nama) }}" data-kat="{{ $kat }}">
                                    <input type="radio" name="alat_id" value="{{ $a->id }}"
                                        data-nama="{{ $a->nama }}" data-kat="{{ $kat }}" data-sisa="{{ $a->sisa }}" data-foto="{{ $a->foto_url ?? '' }}"
                                        @checked((string) $terpilih === (string) $a->id)>
                                    <div class="aj-tool-b">
                                        <div class="aj-img">
                                            @if ($a->foto_url)<img src="{{ $a->foto_url }}" alt="{{ $a->nama }}" loading="lazy">@else {!! $svgBox !!}@endif
                                            <span class="aj-tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
                                            <span class="aj-tag {{ $a->sisa <= 2 ? 'low' : '' }}">{{ $a->sisa <= 2 ? 'Terbatas' : 'Tersedia' }}</span>
                                        </div>
                                        <b>{{ $a->nama }}</b>
                                        <small class="kat">{{ $kat }}</small>
                                        <small>Sisa {{ $a->sisa }} dari {{ $a->stok }} unit</small>
                                        <div class="aj-meter"><i style="width:{{ $persen }}%"></i></div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <div class="aj-empty" id="ajKosong" hidden>Tidak ada alat yang cocok dengan pencarian ini.</div>
                    @endif
                    @error('alat_id')<span class="aj-err">{{ $message }}</span>@enderror
                </section>

                <section class="aj-card aj-in" style="--d:160ms">
                    <div class="aj-card-h">
                        <span class="aj-num">2</span>
                        <div><h2>Jumlah dan jadwal</h2><p>Lama peminjaman maksimal {{ $maksHari }} hari. Maksimal {{ $maksPerHari }} pengajuan untuk satu tanggal pinjam.</p></div>
                    </div>
                    <div class="aj-fields">
                        <div class="aj-f qty @error('jumlah') bad @enderror">
                            <label for="ajJumlah">Jumlah unit</label>
                            <div class="aj-qty">
                                <button type="button" id="ajMin" aria-label="Kurangi">−</button>
                                <input type="number" id="ajJumlah" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" inputmode="numeric">
                                <button type="button" id="ajPlus" aria-label="Tambah">+</button>
                            </div>
                            <div class="aj-hint" id="ajMaks">Pilih alat terlebih dahulu.</div>
                            @error('jumlah')<span class="aj-err">{{ $message }}</span>@enderror
                        </div>
                        <div class="aj-f @error('tanggal_pinjam') bad @enderror" id="ajFPinjam">
                            <label for="ajPinjam">Tanggal pinjam</label>
                            <input type="date" id="ajPinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}">
                            <div class="aj-hint" id="ajKuota"></div>
                            @error('tanggal_pinjam')<span class="aj-err">{{ $message }}</span>@enderror
                        </div>
                        <div class="aj-f @error('jatuh_tempo') bad @enderror">
                            <label for="ajTempo">Jatuh tempo (kembali)</label>
                            <input type="date" id="ajTempo" name="jatuh_tempo" value="{{ old('jatuh_tempo') }}">
                            @error('jatuh_tempo')<span class="aj-err">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="aj-quick">
                        <span>Durasi cepat</span>
                        @foreach ([1 => '1 hari', 3 => '3 hari', 7 => '1 minggu', 14 => '2 minggu'] as $n => $label)
                            @if ($n <= $maksHari)<button type="button" class="aj-q" data-n="{{ $n }}">{{ $label }}</button>@endif
                        @endforeach
                        <span class="aj-dur" id="ajDur">Durasi: -</span>
                    </div>
                </section>

                <section class="aj-card aj-in" style="--d:240ms">
                    <div class="aj-card-h">
                        <span class="aj-num">3</span>
                        <div><h2>Keperluan</h2><p>Wajib diisi, minimal 5 karakter, agar petugas bisa memproses lebih cepat.</p></div>
                    </div>
                    <div class="aj-f @error('keperluan') bad @enderror">
                        <div class="aj-ket-top"><label for="ajKet">Untuk apa alat ini dipakai?</label><span class="aj-count" id="ajCount">0/255</span></div>
                        <textarea id="ajKet" name="keperluan" maxlength="255" required placeholder="Contoh: Dokumentasi seminar jurusan di Aula, 20 Oktober.">{{ old('keperluan') }}</textarea>
                        @error('keperluan')<span class="aj-err">{{ $message }}</span>@enderror
                        <div class="aj-ideas">
                            <button type="button" class="aj-idea">Praktikum</button>
                            <button type="button" class="aj-idea">Dokumentasi acara</button>
                            <button type="button" class="aj-idea">Tugas kuliah</button>
                            <button type="button" class="aj-idea">Liputan</button>
                            <button type="button" class="aj-idea">Presentasi</button>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="aj-side aj-in" style="--d:200ms">
                <div class="aj-card aj-sum">
                    <div class="aj-sum-top">
                        <small>Ringkasan pengajuan</small>
                        <div class="aj-pick">
                            <div class="aj-pick-img" id="sumImg">{!! $svgBox !!}</div>
                            <div><b id="sumNama">Belum ada alat dipilih</b><span id="sumKat">Pilih alat di sebelah kiri</span></div>
                        </div>
                    </div>
                    <div class="aj-sum-b">
                        <div class="aj-row"><span>Jumlah</span><b id="sumJml">-</b></div>
                        <div class="aj-row"><span>Tanggal pinjam</span><b id="sumPinjam">-</b></div>
                        <div class="aj-row"><span>Jatuh tempo</span><b id="sumTempo">-</b></div>
                        <div class="aj-row"><span>Durasi</span><b id="sumDur">-</b></div>
                        <div class="aj-row"><span>Kuota tanggal ini</span><b id="sumKuota">-</b></div>
                        <div class="aj-row"><span>Identitas</span><b class="aj-yes">Terverifikasi</b></div>
                        <div class="aj-note">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                            <span>Pengajuan diperiksa petugas lab sebelum disetujui. Maksimal {{ $maksMenunggu }} pengajuan menunggu sekaligus dan {{ $maksPerHari }} pengajuan per tanggal pinjam.</span>
                        </div>
                        <button type="submit" class="aj-submit" id="ajSubmit" disabled>
                            <span class="sp"></span>
                            <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4z"/></svg>
                            <span id="ajSubmitT">Kirim Pengajuan</span>
                        </button>
                        <a class="aj-back" href="{{ route('peminjam.alat') }}">Lihat katalog alat</a>
                    </div>
                </div>
            </aside>
        </div>
    </form>
@endif
</div>
@endsection

@push('scripts')
@unless (session('berhasil'))
<script>
(() => {
    const f = document.getElementById('ajForm');
    if (!f) return;
    const qa = s => [...f.querySelectorAll(s)], id = s => document.getElementById(s);
    const radios = qa('input[name=alat_id]');
    const jml = id('ajJumlah'), tp = id('ajPinjam'), jt = id('ajTempo'), ket = id('ajKet');
    const btn = id('ajSubmit'), btnT = id('ajSubmitT');
    const fmt = d => new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }).format(d);
    const iso = d => new Date(d.getTime() - d.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    const parse = v => v ? new Date(v + 'T00:00:00') : null;
    const today = new Date(); today.setHours(0, 0, 0, 0);
    const MAKS_HARI = {{ $maksHari }}, MAKS_UNIT = 50, MAKS_PER_HARI = {{ $maksPerHari }};
    const KUOTA = @json($kuotaTerpakai);
    const hari = n => n + ' hari';
    const tambah = (v, n) => { const d = new Date(parse(v) || today); d.setDate(d.getDate() + n); return iso(d); };
    const sisaKuota = v => v ? Math.max(0, MAKS_PER_HARI - (KUOTA[v] || 0)) : MAKS_PER_HARI;

    if (!tp.value) tp.value = iso(today);
    if (!jt.value) jt.value = tambah(tp.value, Math.min(2, MAKS_HARI - 1));
    tp.min = iso(today);

    const setImg = (box, src) => {
        box.textContent = '';
        if (src) { const im = new Image(); im.src = src; im.alt = ''; box.appendChild(im); }
        else box.innerHTML = box.dataset.ph;
    };
    id('sumImg').dataset.ph = id('sumImg').innerHTML;

    let formOk = false;

    const update = () => {
        const sel = radios.find(r => r.checked);
        const maks = sel ? Math.min(+sel.dataset.sisa, MAKS_UNIT) : 0;

        let n = parseInt(jml.value, 10);
        if (isNaN(n) || n < 1) n = 1;
        if (maks && n > maks) n = maks;
        if (String(n) !== jml.value && document.activeElement !== jml) jml.value = n;
        jml.max = maks || '';
        id('ajMin').disabled = n <= 1;
        id('ajPlus').disabled = !sel || n >= maks;
        id('ajMaks').textContent = sel ? 'Maksimal ' + maks + ' unit tersedia' : 'Pilih alat terlebih dahulu.';

        jt.min = tp.value || iso(today);
        if (tp.value) jt.max = tambah(tp.value, MAKS_HARI - 1);
        if (tp.value && jt.value && jt.value < tp.value) jt.value = tp.value;
        if (tp.value && jt.value && jt.value > jt.max) jt.value = jt.max;
        const a = parse(tp.value), b = parse(jt.value);
        const sel2 = a && b;
        const durasi = sel2 ? Math.round((b - a) / 86400000) + 1 : null;
        id('ajDur').textContent = 'Durasi: ' + (sel2 ? hari(durasi) : '-');
        qa('.aj-q').forEach(c => c.classList.toggle('on', sel2 && +c.dataset.n === durasi));

        /* Kuota pengajuan per tanggal pinjam */
        const sisaK = sisaKuota(tp.value);
        const habis = !!tp.value && sisaK <= 0;
        const hintK = id('ajKuota');
        hintK.textContent = !tp.value ? ''
            : habis ? 'Kuota tanggal ini habis (' + MAKS_PER_HARI + ' dari ' + MAKS_PER_HARI + '). Pilih tanggal lain.'
            : 'Sisa kuota tanggal ini: ' + sisaK + ' dari ' + MAKS_PER_HARI + ' pengajuan';
        hintK.style.color = habis ? '#dc2626' : '';
        id('ajFPinjam').classList.toggle('bad', habis);
        id('sumKuota').textContent = !tp.value ? '-' : habis ? 'Habis' : 'Sisa ' + sisaK + ' dari ' + MAKS_PER_HARI;

        id('sumNama').textContent = sel ? sel.dataset.nama : 'Belum ada alat dipilih';
        id('sumKat').textContent = sel ? sel.dataset.kat : 'Pilih alat di sebelah kiri';
        setImg(id('sumImg'), sel ? sel.dataset.foto : '');
        id('sumJml').textContent = sel ? n + ' unit' : '-';
        id('sumPinjam').textContent = a ? fmt(a) : '-';
        id('sumTempo').textContent = b ? fmt(b) : '-';
        id('sumDur').textContent = sel2 ? hari(durasi) : '-';

        const okAlat = !!sel, okJadwal = okAlat && sel2 && n >= 1 && n <= maks && a >= today && !habis;
        const okKet = ket.value.trim().length >= 5;
        formOk = okJadwal && okKet;
        btn.disabled = !formOk;

        const langkah = [okAlat, formOk];
        const aktif = langkah.indexOf(false) === -1 ? 3 : langkah.indexOf(false) + 1;
        document.querySelectorAll('#ajSteps .aj-step').forEach(el => {
            const s = +el.dataset.s;
            el.classList.toggle('done', s <= 2 && langkah[s - 1]);
            el.classList.toggle('on', s === aktif);
        });
        id('ajCount').textContent = ket.value.length + '/255';
    };

    radios.forEach(r => r.addEventListener('change', update));
    [jml, tp, jt].forEach(el => { el.addEventListener('input', update); el.addEventListener('change', () => { if (el === jml) { jml.value = Math.max(1, parseInt(jml.value, 10) || 1); } update(); }); });
    id('ajMin').addEventListener('click', () => { jml.value = Math.max(1, (parseInt(jml.value, 10) || 1) - 1); update(); });
    id('ajPlus').addEventListener('click', () => { jml.value = (parseInt(jml.value, 10) || 1) + 1; update(); });
    ket.addEventListener('input', update);

    qa('.aj-q').forEach(c => c.addEventListener('click', () => { jt.value = tambah(tp.value, +c.dataset.n - 1); update(); }));
    qa('.aj-idea').forEach(c => c.addEventListener('click', () => {
        const t = c.textContent.trim();
        if (ket.value.includes(t)) return;
        ket.value = (ket.value.trim() ? ket.value.trim() + '. ' : '') + t;
        ket.focus(); update();
    }));

    const kartu = qa('.aj-tool'), cari = id('ajCari'), kosong = id('ajKosong');
    let kat = '';
    const saring = () => {
        const t = cari ? cari.value.trim().toLowerCase() : '';
        let n = 0;
        kartu.forEach(c => {
            const cocok = (!t || c.dataset.nama.includes(t)) && (!kat || c.dataset.kat === kat);
            c.hidden = !cocok; if (cocok) n++;
        });
        if (kosong) kosong.hidden = n > 0;
    };
    if (cari) cari.addEventListener('input', saring);
    qa('.aj-cat').forEach(c => c.addEventListener('click', () => {
        qa('.aj-cat').forEach(x => x.classList.toggle('on', x === c)); kat = c.dataset.k; saring();
    }));

    /* Kirim */
    f.addEventListener('submit', e => {
        if (!formOk) { e.preventDefault(); btn.classList.remove('aj-shake'); void btn.offsetWidth; btn.classList.add('aj-shake'); return; }
        btn.classList.add('load');
        btnT.textContent = 'Mengirim...';
        setTimeout(() => { btn.disabled = true; }, 0);
    });

    const pilih = radios.find(r => r.checked);
    if (pilih) pilih.closest('.aj-tool').scrollIntoView({ block: 'nearest' });
    update();
})();
</script>
@endunless
@endpush