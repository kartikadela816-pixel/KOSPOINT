
@extends('layouts.dashboard')

@section('title', ($kelolaAdmin ? 'Tambah Admin' : 'Tambah Pengguna').' — KOSPOINT')

@section('content')
<x-halaman-judul
    :judul="$kelolaAdmin ? 'Tambah Admin' : 'Tambah Pengguna'"
    :kembali="route('admin.pengguna.index', $kelolaAdmin ? ['role' => 'admin'] : [])"
    :teksKembali="$kelolaAdmin ? 'Daftar Admin' : 'Daftar pengguna'"
/>

<form action="{{ route('admin.pengguna.store', $kelolaAdmin ? ['role' => 'admin'] : []) }}" method="POST" class="max-w-3xl">
    @csrf
    @include('admin.pengguna._form', [
        'baru' => true,
        'batal' => route('admin.pengguna.index', $kelolaAdmin ? ['role' => 'admin'] : [])
    ])
</form>
@endsection
