
@extends('layouts.app')

@section('polos', 'ya')
@section('title', 'Reset Password - KOSPOINT')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-[radial-gradient(circle_at_top,#e6f6ec,#f8f9ff_55%)] px-4 py-10">
    <div class="kp-kartu w-full max-w-md p-6 shadow-xl md:p-8">
        <h1 class="text-2xl font-extrabold text-slate-900">Buat Password Baru</h1>
        <p class="mt-2 text-sm text-slate-500">Masukkan password baru untuk akunmu.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-xl bg-red-50 p-3 text-sm text-red-600">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="kp-label">Email</label>
                <input id="email" type="email" name="email"
                    value="{{ old('email', $email) }}" class="kp-input" required>
            </div>

            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="password" class="kp-label">Password Baru</label>
                <input id="password" type="password" name="password"
                    class="kp-input" minlength="8" required>
            </div>

            <div>
                <label for="password_confirmation" class="kp-label">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                    class="kp-input" minlength="8" required>
            </div>

            <button type="submit" class="kp-tombol w-full">Reset Password</button>
        </form>
    </div>
</div>
@endsection
