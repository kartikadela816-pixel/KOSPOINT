
@extends('layouts.dashboard')

@section('title', ($kelolaAdmin ? 'Edit Admin' : 'Edit Pengguna').' — KOSPOINT')

@section('content')
<x-halaman-judul
    :judul="$kelolaAdmin ? 'Edit Admin' : 'Edit '.$pengguna->name"
    :kembali="route('admin.pengguna.index', $kelolaAdmin ? ['role' => 'admin'] : [])"
    :teksKembali="$kelolaAdmin ? 'Daftar Admin' : 'Daftar pengguna'"
/>

<form action="{{ route('admin.pengguna.update', array_merge([$pengguna->id], $kelolaAdmin ? ['role' => 'admin'] : [])) }}" method="POST" class="max-w-3xl">
    @csrf
    @method('PUT')
    @include('admin.pengguna._form', [
        'baru' => false,
        'batal' => route('admin.pengguna.index', $kelolaAdmin ? ['role' => 'admin'] : [])
    ])
</form>
@endsection
