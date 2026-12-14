<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Menampilkan daftar sewa yang bisa diberi ulasan
    public function index()
    {
        $rentals = Rental::with(['kamar.kos', 'reviews'])
            ->where('id_pencari', Auth::id())
            ->whereIn('status_sewa', ['aktif', 'selesai'])
            ->latest()
            ->get();

        return view('reviews.index', compact('rentals'));
    }

      // Menampilkan ulasan untuk kos milik pemilik yang login
    public function pemilikIndex()
    {
        abort_unless(Auth::user()->isPemilik(), 403);

        $reviews = \App\Models\Review::with([
            'rental.kamar.kos'
        ])
            ->whereHas('rental.kamar.kos', function ($query) {
                $query->where('id_pemilik', Auth::id());
            })
            ->latest()
            ->get();

        return view('pemilik.reviews.index', compact('reviews'));
    }

    // Menampilkan semua ulasan untuk admin
    public function adminIndex()
    {
        $reviews = \App\Models\Review::with([
            'rental.pencari',
            'rental.kamar.kos'
        ])
            ->latest()
            ->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    // Menyimpan ulasan
    public function store(Request $request)
    {
        $request->validate([
            'id_sewa' => 'required|exists:rentals,id',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ]);

        $rental = Rental::where('id', $request->id_sewa)
            ->where('id_pencari', Auth::id())
            ->whereIn('status_sewa', ['aktif', 'selesai'])
            ->firstOrFail();

        if ($rental->reviews()->exists()) {
            return back()->withErrors([
                'id_sewa' => 'Sewa ini sudah memiliki ulasan.',
            ]);
        }

        $rental->reviews()->create([
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return redirect()->route('reviews.index')
            ->with('success', 'Ulasan berhasil dikirim.');
    }
}
