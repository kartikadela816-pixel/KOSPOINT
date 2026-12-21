
@extends('layouts.dashboard')

@section('title', 'Edit Kamar — KOSPOINT')

@section('content')
<x-halaman-judul
    :judul="'Edit Kamar '.$kamar->nomor_kamar"
    :sub="$kos->nama_kos"
    :kembali="$asal === 'kos' ? route($prefix.'.kos.show', $kos->id) : route($prefix.'.kamar.index')"
    :teksKembali="$asal === 'kos' ? 'Detail Kos' : 'Data Kamar'"
/>

<form action="{{ route($prefix.'.kamar.update', $kamar->id) }}" method="POST" class="max-w-3xl">
    @csrf
    @method('PUT')

    <input type="hidden" name="asal" value="{{ $asal }}">

    @include('kelola.kamar._form', [
        'batal' => $asal === 'kos'
            ? route($prefix.'.kos.show', $kos->id)
            : route($prefix.'.kamar.index')
    ])
</form>
@endsection
