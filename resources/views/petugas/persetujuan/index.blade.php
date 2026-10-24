@extends('layouts.petugas')
@section('title', 'Persetujuan')

@section('content')
<section class="pt-card">
    <div class="pt-card-head">
        <div>
            <h2 class="pt-card-title">Antrean persetujuan</h2>
            <p class="pt-sub">Pengajuan tertua ditampilkan paling atas. Stok dicek otomatis saat disetujui.</p>
        </div>
    </div>

    @if ($errors->has('alasan'))
        <p class="pt-error" style="margin-bottom:10px">{{ $errors->first('alasan') }}</p>
    @endif

    <div class="pt-table-wrap">
        <table class="pt-table">
            <thead>
                <tr><th>Peminjam</th><th>Alat</th><th>Jumlah / Stok</th><th>Pinjam</th><th>Jatuh tempo</th><th class="pt-right">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($antrean as $r)
                @php $cukup = $r->alat_stok >= $r->jumlah; @endphp
                <tr>
                    <td><div class="pt-strong">{{ $r->peminjam_nama }}</div><div class="pt-muted">{{ $r->peminjam_email }}</div></td>
                    <td>{{ $r->alat_nama }}</td>
                    <td class="pt-num">
                        {{ $r->jumlah }} / {{ $r->alat_stok }}
                        <span class="pt-pill {{ $cukup ? 'pt-pill-ok' : 'pt-pill-bad' }}">{{ $cukup ? 'Stok cukup' : 'Stok kurang' }}</span>
                    </td>
                    <td class="pt-num">{{ \Carbon\Carbon::parse($r->tanggal_pinjam)->translatedFormat('d M Y') }}</td>
                    <td class="pt-num">{{ \Carbon\Carbon::parse($r->jatuh_tempo)->translatedFormat('d M Y, H:i') }}</td>
                    <td class="pt-right">
                        <div class="pt-actions" style="justify-content:flex-end">
                            <form method="POST" action="{{ route('petugas.persetujuan.setujui', $r->id) }}">
                                @csrf
                                <button class="pt-btn pt-btn-primary pt-btn-sm" @disabled(! $cukup)>Setujui</button>
                            </form>
                            <button type="button" class="pt-btn pt-btn-danger pt-btn-sm"
                                    onclick="bukaTolak({{ $r->id }}, @js($r->peminjam_nama.' — '.$r->alat_nama))">Tolak</button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="pt-empty">Tidak ada pengajuan yang menunggu. 🎉</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pt-pager">{{ $antrean->links() }}</div>
</section>

{{-- Modal tolak: alasan wajib --}}
<div class="pt-modal" id="modalTolak" style="display:none">
    <form method="POST" id="formTolak" class="pt-modal-box pt-modal-form">
        @csrf
        <h3>Tolak pengajuan</h3>
        <p class="pt-muted" id="tolakInfo" style="text-align:center;margin:0 0 12px"></p>
        <div class="pt-field">
            <label for="alasan">Alasan penolakan (wajib)</label>
            <textarea class="pt-textarea" id="alasan" name="alasan" required minlength="5" maxlength="500"></textarea>
        </div>
        <div class="pt-actions" style="margin-top:14px;justify-content:flex-end">
            <button type="button" class="pt-btn" onclick="tutupTolak()">Batal</button>
            <button class="pt-btn pt-btn-danger">Tolak pengajuan</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const urlTolak = @js(route('petugas.persetujuan.tolak', ['id' => '__ID__']));
    function bukaTolak(id, info) {
        document.getElementById('formTolak').action = urlTolak.replace('__ID__', id);
        document.getElementById('tolakInfo').textContent = info;
        document.getElementById('alasan').value = '';
        document.getElementById('modalTolak').style.display = 'grid';
        document.getElementById('alasan').focus();
    }
    function tutupTolak() { document.getElementById('modalTolak').style.display = 'none'; }
</script>
@endpush 