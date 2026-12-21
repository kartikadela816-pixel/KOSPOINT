@extends('layouts.dashboard')

@section('title', 'Kelola Laporan')

@section('content')
<div class="space-y-6">

    {{-- JUDUL HALAMAN --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Kelola Laporan Pengguna
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Daftar laporan yang dikirim oleh pencari kos.
        </p>
    </div>

    {{-- DAFTAR LAPORAN --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-800">
                Daftar Laporan
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Periksa laporan dan berikan tanggapan kepada pelapor.
            </p>
        </div>

        @if ($reports->isEmpty())
            <div class="px-5 py-12 text-center">
                <p class="font-medium text-slate-600">
                    Belum ada laporan pengguna.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px] text-left text-sm">

                    <thead class="bg-emerald-50 text-emerald-800">
                        <tr>
                            <th class="px-4 py-3 font-semibold">No.</th>
                            <th class="px-4 py-3 font-semibold">Pelapor</th>
                            <th class="px-4 py-3 font-semibold">Judul Laporan</th>
                            <th class="px-4 py-3 font-semibold">Isi Laporan</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Tanggapan Admin</th>
                            <th class="px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($reports as $report)
                            <tr class="align-top hover:bg-slate-50">

                                <td class="px-4 py-4 text-slate-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-4 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $report->pelapor->name ?? '-' }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $report->pelapor->email ?? '' }}
                                    </p>
                                </td>

                                <td class="px-4 py-4 font-medium text-slate-800">
                                    {{ $report->judul }}
                                </td>

                                <td class="max-w-xs whitespace-normal px-4 py-4 text-slate-600">
                                    {{ $report->isi_laporan }}
                                </td>

                                <td class="px-4 py-4">
                                    @php
                                        $statusClass = match ($report->status) {
                                            'menunggu' => 'bg-amber-100 text-amber-800',
                                            'diproses' => 'bg-blue-100 text-blue-800',
                                            'selesai' => 'bg-emerald-100 text-emerald-800',
                                            'ditolak' => 'bg-red-100 text-red-800',
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp

                                    <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                        {{ ucfirst($report->status) }}
                                    </span>
                                </td>

                                <td class="max-w-xs whitespace-normal px-4 py-4 text-slate-600">
                                    {{ $report->tanggapan ?? '-' }}
                                </td>

                                <td class="px-4 py-4">
                                    <form
                                        class="min-w-[220px] space-y-3"
                                        action="{{ route('admin.reports.update', $report->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <div>
                                            <label class="mb-1 block text-xs font-semibold text-slate-600">
                                                Ubah Status
                                            </label>

                                            <select name="status"
                                                    required
                                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                                                <option value="menunggu"
                                                    {{ $report->status == 'menunggu' ? 'selected' : '' }}>
                                                    Menunggu
                                                </option>
                                                <option value="diproses"
                                                    {{ $report->status == 'diproses' ? 'selected' : '' }}>
                                                    Diproses
                                                </option>
                                                <option value="selesai"
                                                    {{ $report->status == 'selesai' ? 'selected' : '' }}>
                                                    Selesai
                                                </option>
                                                <option value="ditolak"
                                                    {{ $report->status == 'ditolak' ? 'selected' : '' }}>
                                                    Ditolak
                                                </option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-xs font-semibold text-slate-600">
                                                Tanggapan Admin
                                            </label>

                                            <textarea name="tanggapan"
                                                      rows="3"
                                                      placeholder="Catatan untuk pelapor..."
                                                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">{{ $report->tanggapan }}</textarea>
                                        </div>

                                        <button type="submit"
                                                class="w-full rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                            Simpan Perubahan
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        @endif
    </div>
</div>
@endsection
