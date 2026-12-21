
@extends('layouts.app')

@section('polos', 'ya')
@section('title', 'Lupa Password - KOSPOINT')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-[radial-gradient(circle_at_top,#e6f6ec,#f8f9ff_55%)] px-4 py-10">
    <div class="kp-kartu w-full max-w-md p-6 shadow-xl md:p-8">
        <h1 class="text-2xl font-extrabold text-slate-900">Lupa Password?</h1>
        <p class="mt-2 text-sm text-slate-500">Masukkan email akunmu untuk menerima tautan reset password.</p>

        @if (session('status'))
            <p class="mt-4 rounded-xl bg-green-50 p-3 text-sm text-green-700">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-xl bg-red-50 p-3 text-sm text-red-600">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="kp-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                    class="kp-input" required autofocus>
            </div>
            <button type="submit" class="kp-tombol w-full">Kirim Link Reset</button>
        </form>

        <a href="{{ route('login') }}" class="mt-5 block text-center text-sm font-semibold text-brand-700">
            Kembali ke Login
        </a>
    </div>
</div>
@endsection
