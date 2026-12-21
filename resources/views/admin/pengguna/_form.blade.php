
{{-- Variabel: $pengguna, $batal, $baru (true saat tambah) --}}
@php
    $diriSendiri = $pengguna->exists && $pengguna->id === auth()->id();
    $roleOptions = $roleOptions ?? [
        'pemilik' => 'Pemilik Kos',
        'pencari' => 'Pencari Kos',
    ];
@endphp

<div class="space-y-4">
    <section class="kp-kartu p-5">
        <div class="grid gap-4 sm:grid-cols-2">
            <x-field name="name" label="Nama" required :value="$pengguna->name" />
            <x-field name="email" label="Email" type="email" required :value="$pengguna->email" />
            <x-field name="nomor_hp" label="Nomor HP" type="tel" :value="$pengguna->nomor_hp" />

            <x-select name="role" label="Role" required
                :options="$roleOptions" :value="$pengguna->role"
                :disabled="$diriSendiri" />

            @if ($kelolaAdmin)
    <x-select name="admin_type" label="Jenis Admin" required
        :options="[
            'admin1' => 'Admin 1',
            'admin2' => 'Admin 2',
        ]"
        :value="old('admin_type', $pengguna->admin_type ?? 'admin1')" />
@endif

            <x-select name="status_akun" label="Status akun" required
                :options="['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']"
                :value="$pengguna->status_akun"
                :disabled="$diriSendiri" />

            @if ($diriSendiri)
                <p class="text-xs text-slate-500 sm:col-span-2">
                    Role dan status akun Anda sendiri tidak bisa diubah.
                </p>
            @endif
        </div>
    </section>

    <section class="kp-kartu p-5">
        <h2 class="mb-1 font-bold text-slate-900">Password</h2>

        @unless ($baru)
            <p class="mb-4 text-sm text-slate-500">
                Kosongkan jika tidak ingin mengganti password.
            </p>
        @endunless

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password_pengguna" class="kp-label">Password</label>
                <div class="relative">
                    <input
                        id="password_pengguna"
                        type="password"
                        name="password"
                        {{ $baru ? 'required' : '' }}
                        autocomplete="new-password"
                        placeholder="Masukkan password"
                        class="kp-input pr-12"
                    >
                    <button type="button"
                        data-lihat-sandi="password_pengguna"
                        class="absolute inset-y-0 right-3 text-slate-400 hover:text-slate-600"
                        aria-label="Lihat kata sandi">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"/>
                            <circle cx="12" cy="12" r="2.5"/>
                        </svg>
                    </button>
                </div>
                <p class="mt-1 text-xs text-slate-500">Minimal 6 karakter.</p>
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation_pengguna" class="kp-label">
                    Konfirmasi Password
                </label>
                <div class="relative">
                    <input
                        id="password_confirmation_pengguna"
                        type="password"
                        name="password_confirmation"
                        {{ $baru ? 'required' : '' }}
                        autocomplete="new-password"
                        placeholder="Ulangi password"
                        class="kp-input pr-12"
                    >
                    <button type="button"
                        data-lihat-sandi="password_confirmation_pengguna"
                        class="absolute inset-y-0 right-3 text-slate-400 hover:text-slate-600"
                        aria-label="Lihat kata sandi">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"/>
                            <circle cx="12" cy="12" r="2.5"/>
                        </svg>
                    </button>
                </div>
                @error('password_confirmation')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        <a href="{{ $batal }}" class="kp-tombol-sekunder">Batal</a>
        <button class="kp-tombol">Simpan</button>
    </div>
</div>
