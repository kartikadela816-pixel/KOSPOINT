<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Rental;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    // Ulasan milik pencari
   public function index()
{
    $rentalsBelumDiulas = Rental::with(['kamar.kos'])
        ->where('id_pencari', Auth::id())
        ->whereIn('status_sewa', ['aktif', 'selesai'])
        ->whereDoesntHave('reviews')
        ->latest()
        ->get();

    $reviews = Review::with('rental.kamar.kos')
        ->whereHas('rental', function ($query) {
            $query->where('id_pencari', Auth::id());
        })
        ->latest()
        ->get();

    return view('reviews.index', compact('rentalsBelumDiulas', 'reviews'));
}

    // Pencari mengirim ulasan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_sewa' => [
                'required',
                'integer',
                Rule::exists('rentals', 'id')->where(function ($query) {
                    $query->where('id_pencari', Auth::id())
                        ->whereIn('status_sewa', ['aktif', 'selesai']);
                }),
            ],
            'rating' => ['required', 'integer', 'between:1,5'],
            'ulasan' => ['nullable', 'string', 'max:5000'],
        ]);

        if (Review::where('id_sewa', $validated['id_sewa'])->exists()) {
            return back()->withErrors([
                'id_sewa' => 'Sewa ini sudah memiliki ulasan.',
            ])->withInput();
        }

        Review::create([
            'id_sewa' => $validated['id_sewa'],
            'rating' => $validated['rating'],
            'ulasan' => $validated['ulasan'] ?? null,
            'status_ulasan' => 'menunggu',
        ]);

        return redirect()->route('reviews.index')
            ->with('success', 'Ulasan berhasil dikirim dan menunggu moderasi admin.');
    }

    // Ulasan untuk pemilik kos
    public function pemilikIndex()
    {
        $reviews = Review::with(['rental.pencari', 'rental.kamar.kos'])
            ->whereHas('rental.kamar.kos', function ($query) {
                $query->where('id_pemilik', Auth::id());
            })
            ->where('status_ulasan', 'ditampilkan')
            ->latest()
            ->get();

        return view('pemilik.reviews.index', compact('reviews'));
    }

    // Semua ulasan untuk admin
    public function adminIndex()
    {
        $reviews = Review::with(['rental.pencari', 'rental.kamar.kos'])
            ->latest()
            ->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    // Admin memoderasi ulasan
public function update(Request $request, Review $review)
{
    $validated = $request->validate([
        'status_ulasan' => [
            'required',
            Rule::in(['ditampilkan', 'disembunyikan']),
        ],
        'catatan_admin' => ['nullable', 'string', 'max:5000'],
    ]);

    // Simpan status sebelum diperbarui.
    $statusLama = $review->status_ulasan;

    // Perbarui status dan catatan admin.
    $review->update($validated);

    // Notifikasi hanya dikirim jika status berubah.
    if ($statusLama !== $review->status_ulasan) {
        Notification::create([
            'id_user' => $review->rental->id_pencari,
            'judul' => 'Pembaruan Ulasan',
            'pesan' => 'Status ulasan Anda telah diperbarui menjadi ' .
                $review->status_ulasan . '.',
            'tipe' => 'ulasan',
            'dibaca' => false,
        ]);
    }

    return redirect()->route('admin.reviews.index')
        ->with('success', 'Ulasan berhasil diperbarui.');
}

}