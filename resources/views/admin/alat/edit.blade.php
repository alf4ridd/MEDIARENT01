@extends('admin.layout')
@section('title', 'Ubah alat')
@section('crumb', 'Ubah alat')
@section('content')
<div class="head"><div><h1>Ubah alat</h1><p>{{ $alat->nama }} · {{ $alat->dipinjam }} unit sedang dipinjam.</p></div></div>
<div class="card form">
    <form method="POST" action="{{ route('admin.alat.update', $alat) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.alat._form')
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan perubahan</button>
            <a class="btn" href="{{ route('admin.alat.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection