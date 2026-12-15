<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Menampilkan daftar kos favorit pencari.
     */
    public function index()
    {
        $favorites = Auth::user()
            ->favorites()
            ->with([
                'kos.pemilik',
                'kos.kamar',
                'kos.fotoKos',
            ])
            ->latest()
            ->get();

        return view('favorit.index', compact('favorites'));
    }

    /**
     * Menambahkan kos ke daftar favorit.
     */
    public function store(string $kos)
    {
        $dataKos = Kos::where('status_kos', 'aktif')
            ->findOrFail($kos);

        Favorite::firstOrCreate([
            'user_id' => Auth::id(),
            'kos_id' => $dataKos->id,
        ]);

        return redirect()
            ->route('detail-kos', $dataKos->id)
            ->with('success', 'Kos berhasil ditambahkan ke favorit.');
    }

    /**
     * Menghapus kos dari daftar favorit.
     */
    public function destroy(string $favorite)
    {
        $dataFavorite = Auth::user()
            ->favorites()
            ->findOrFail($favorite);

        $dataFavorite->delete();

        return redirect()
            ->route('favorit.index')
            ->with('success', 'Kos berhasil dihapus dari favorit.');
    }
}