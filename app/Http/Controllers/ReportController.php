<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\Report;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    /**
     * Menampilkan laporan milik pencari.
     */
    public function index()
    {
        $reports = Report::with('kos')
            ->where('id_pelapor', Auth::id())
            ->latest()
            ->get();

        $kos = Kos::where('status_kos', 'aktif')
            ->orderBy('nama_kos')
            ->get();

        return view('reports.index', compact('reports', 'kos'));
    }

    /**
     * Menyimpan laporan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kos' => [
                'required',
                'integer',
                Rule::exists('kos', 'id')->where('status_kos', 'aktif'),
            ],
            'jenis_laporan' => ['required', 'string', 'max:100'],
            'keterangan' => ['required', 'string', 'max:5000'],
        ]);

        Report::create([
            'id_pelapor' => Auth::id(),
            'id_kos' => $validated['id_kos'],
            'jenis_laporan' => $validated['jenis_laporan'],
            'keterangan' => $validated['keterangan'],
            'status_laporan' => 'menunggu',
        ]);

        return redirect()->route('reports.index')
            ->with('success', 'Laporan berhasil dikirim.');
    }

    /**
     * Menampilkan seluruh laporan untuk admin.
     */
    public function adminIndex()
    {
        $reports = Report::with(['pelapor', 'kos'])
            ->latest()
            ->get();

        return view('admin.reports.index', compact('reports'));
    }

    /**
     * Memperbarui status dan memberikan tanggapan admin.
     */
    public function update(Request $request, Report $report)
    {
        abort_unless(
            Auth::user()->role === 'admin' &&
            Auth::user()->admin_type === 'admin2',
            403
        );

        $validated = $request->validate([
            'status_laporan' => [
                'required',
                Rule::in(['menunggu', 'diproses', 'selesai', 'ditolak']),
            ],
            'catatan_admin' => ['nullable', 'string', 'max:5000'],
        ]);

        $report->update($validated);

        Notification::create([
            'id_user' => $report->id_pelapor,
            'judul' => 'Pembaruan Laporan',
            'pesan' => 'Status laporan Anda "' .
                $report->jenis_laporan . '" telah diperbarui menjadi ' .
                $report->status_laporan . '.',
            'jenis_notifikasi' => 'laporan',
            'sudah_dibaca' => false,
        ]);

        return redirect()->route('admin.reports.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }
}
