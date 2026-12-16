<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\KelolaKos;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Support\Facades\Auth;

/**
 * Profil pengguna: dipakai semua role untuk mengubah data diri dan password.
 */
class ProfilController extends Controller
{
    use KelolaKos;

    public function edit()
    {
        return view('profil.edit', ['pengguna' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $pengguna = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pengguna->id)],
            'nomor_hp' => ['nullable', 'string', 'max:20'],
        ], $this->pesan(), $this->atribut());

        $pengguna->update($data);

        return redirect()->route('profil.edit')->with('sukses', 'Profil berhasil diperbarui.');
    }

    public function password(Request $request)
    {
        $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], $this->pesan(), $this->atribut() + ['current_password' => 'Password saat ini']);

        $request->user()->update(['password' => $request->password]);

        return redirect()->route('profil.edit')->with('sukses', 'Password berhasil diganti.');
    }
    public function nonaktifkanAkun(Request $request)
{
    $request->validate([
        'current_password' => ['required', 'current_password'],
    ], [
        'current_password.required' => 'Password saat ini wajib diisi.',
        'current_password.current_password' => 'Password yang kamu masukkan salah.',
    ]);

    $pengguna = $request->user();

    // Periksa booking yang masih menunggu atau diterima
    // tetapi belum memiliki data sewa.
    $bookingBelumSelesai = Booking::where('id_pencari', $pengguna->id)
        ->where(function ($query) {
            $query->where('status_booking', 'menunggu')
                ->orWhere(function ($queryDiterima) {
                    $queryDiterima->where('status_booking', 'diterima')
                        ->whereDoesntHave('rental');
                });
        })
        ->exists();

    // Periksa apakah masih ada sewa aktif.
    $sewaAktif = Rental::where('id_pencari', $pengguna->id)
        ->where('status_sewa', 'aktif')
        ->exists();

    // Periksa pembayaran yang belum diverifikasi.
    $pembayaranBelumSelesai = Payment::where('id_pencari', $pengguna->id)
        ->where('status_pembayaran', '!=', 'diverifikasi')
        ->exists();

    $alasan = [];

    if ($bookingBelumSelesai) {
        $alasan[] = 'Masih ada booking yang belum diselesaikan.';
    }

    if ($sewaAktif) {
        $alasan[] = 'Kamu masih memiliki masa sewa yang aktif.';
    }

    if ($pembayaranBelumSelesai) {
        $alasan[] = 'Masih ada pembayaran yang belum diverifikasi.';
    }

    if (! empty($alasan)) {
        return back()->withErrors([
            'nonaktifkan_akun' => implode(' ', $alasan)
                . ' Selesaikan tanggungan tersebut terlebih dahulu.',
        ]);
    }

    // Nonaktifkan akun tanpa menghapus riwayat transaksi.
    $pengguna->update([
        'status_akun' => 'nonaktif',
    ]);

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login')
        ->with('status', 'Akun kamu berhasil dinonaktifkan.');
}
}
