<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Menampilkan laporan milik pencari.
     */
    public function index()
    {
        $reports = Report::where('id_pelapor', Auth::id())
            ->latest()
            ->get();

        return view('reports.index', compact('reports'));
    }

    /**
     * Menampilkan form laporan.
     */
    public function create()
    {
        return view('reports.create');
    }

    /**
     * Menyimpan laporan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi_laporan' => ['required', 'string'],
        ]);

        Report::create([
            'id_pelapor' => Auth::id(),
            'judul' => $validated['judul'],
            'isi_laporan' => $validated['isi_laporan'],
            'status' => 'menunggu',
        ]);

        return redirect()->route('reports.index')
            ->with('success', 'Laporan berhasil dikirim.');
    }

    /**
     * Menampilkan seluruh laporan untuk admin.
     */
    public function adminIndex()
    {
        $reports = Report::with('pelapor')
            ->latest()
            ->get();

        return view('admin.reports.index', compact('reports'));
    }

    /**
     * Memperbarui status dan memberikan tanggapan admin.
     */
    public function update(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,diproses,selesai,ditolak'],
            'tanggapan' => ['nullable', 'string', 'max:5000'],
        ]);

        $statusLama = $report->status;

        $report->update($validated);

        if ($statusLama !== $report->status) {
            Notification::create([
                'id_user' => $report->id_pelapor,
                'judul' => 'Pembaruan Laporan',
                'pesan' => 'Status laporan "' .
                    $report->judul . '" telah diperbarui menjadi ' .
                    $report->status . '.',
                'tipe' => 'laporan',
                'dibaca' => false,
            ]);
        }

        return redirect()->route('admin.reports.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }
}
