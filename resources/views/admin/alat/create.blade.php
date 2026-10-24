@extends('admin.layout')
@section('title', 'Tambah alat')
@section('crumb', 'Tambah alat')
@section('content')
<div class="head"><div><h1>Tambah alat</h1><p>Isi data alat yang akan tersedia untuk dipinjam.</p></div></div>
<div class="card form">
    <form method="POST" action="{{ route('admin.alat.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.alat._form')
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan alat</button>
            <a class="btn" href="{{ route('admin.alat.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection