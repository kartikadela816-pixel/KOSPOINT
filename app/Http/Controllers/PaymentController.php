<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PaymentController extends Controller
{
    // Menampilkan riwayat pembayaran pencari
    public function index()
    {
        $payments = Payment::with(['rental', 'pemeriksa'])
            ->where('id_pencari', Auth::id())
            ->latest()
            ->get();

        $rentals = Rental::where('id_pencari', Auth::id())
            ->where('status_sewa', 'aktif')
            ->with('payments')
            ->get();

        $tagihanBelumLunas = [];

        foreach ($rentals as $rental) {
            $tanggalMulai = Carbon::parse($rental->tanggal_mulai)->startOfDay();
            $tanggalSelesai = Carbon::parse($rental->tanggal_selesai)->startOfDay();

            $bulanKe = 0;

            while (true) {
                $jatuhTempo = $tanggalMulai->copy()->addMonthsNoOverflow($bulanKe);

                if (
                    $jatuhTempo->gt(now()->startOfDay()) ||
                    $jatuhTempo->gt($tanggalSelesai)
                ) {
                    break;
                }

                $tanggalTagihan = $jatuhTempo->toDateString();

                $pembayaran = $rental->payments->first(function ($item) use ($tanggalTagihan) {
                    return Carbon::parse($item->bulan_pembayaran)->toDateString() === $tanggalTagihan;
                });

                if (!$pembayaran || $pembayaran->status_pembayaran === 'ditolak') {
                    $tagihanBelumLunas[] = [
                        'id_sewa' => $rental->id,
                        'tanggal' => $tanggalTagihan,
                        'nominal' => $rental->harga_per_bulan,
                        'status' => $pembayaran ? 'ditolak' : 'belum_dibayar',
                        'catatan' => $pembayaran?->catatan_pemeriksa,
                    ];
                }

                $bulanKe++;
            }
        }

        $totalBelumLunas = collect($tagihanBelumLunas)->sum('nominal');

        $totalMenunggu = $payments
            ->where('status_pembayaran', 'menunggu')
            ->sum('total_pembayaran');

        $totalLunas = $payments
            ->where('status_pembayaran', 'diverifikasi')
            ->sum('total_pembayaran');

        return view('payments.index', compact(
            'payments',
            'tagihanBelumLunas',
            'totalBelumLunas',
            'totalMenunggu',
            'totalLunas'
        ));
    }

    // Menampilkan seluruh pembayaran untuk admin
    public function adminIndex()
    {
        abort_unless(Auth::user()->isAdminOrSuperAdmin(), 403);

        $payments = Payment::with(['rental', 'pencari', 'pemeriksa'])
            ->latest()
            ->get();

        return view('admin.payments.index', compact('payments'));
    }

    // Membuat daftar tagihan yang sudah jatuh tempo
    public function create()
    {
        $rentals = Rental::where('id_pencari', Auth::id())
            ->where('status_sewa', 'aktif')
            ->with('payments')
            ->get();

        $tagihanTersedia = [];

        foreach ($rentals as $rental) {
            $tanggalJatuhTempo = Carbon::parse($rental->tanggal_mulai)
                ->startOfDay();

            $tanggalSelesai = Carbon::parse($rental->tanggal_selesai)
                ->startOfDay();

            $tagihanTersedia[$rental->id] = [];

            $bulanKe = 0;

            while (true) {
                $jatuhTempo = $tanggalJatuhTempo
                    ->copy()
                    ->addMonthsNoOverflow($bulanKe);

                if (
                    $jatuhTempo->gt(now()->startOfDay()) ||
                    $jatuhTempo->gt($tanggalSelesai)
                ) {
                    break;
                }

                $tanggalTagihan = $jatuhTempo->toDateString();

                $pembayaran = $rental->payments->first(function ($item) use ($tanggalTagihan) {
    return Carbon::parse($item->bulan_pembayaran)->toDateString() === $tanggalTagihan;
});

                // Tagihan baru atau pembayaran yang ditolak
                if (!$pembayaran || $pembayaran->status_pembayaran === 'ditolak') {
                    $tagihanTersedia[$rental->id][] = [
                        'tanggal' => $tanggalTagihan,
                        'nominal' => $rental->harga_per_bulan,
                    ];
                }

                $bulanKe++;
            }
        }

        return view('payments.create', compact(
            'rentals',
            'tagihanTersedia'
        ));
    }

    // Menyimpan pembayaran pencari
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_sewa' => ['required', 'exists:rentals,id'],
            'bulan_pembayaran' => ['required', 'date'],
            'metode_bayar' => ['required', 'in:Transfer Bank,QRIS'],
            'bukti_pembayaran' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        $rental = Rental::with('payments')
            ->where('id', $validated['id_sewa'])
            ->where('id_pencari', Auth::id())
            ->where('status_sewa', 'aktif')
            ->firstOrFail();

        $tanggalMulai = Carbon::parse($rental->tanggal_mulai)->startOfDay();
        $tanggalSelesai = Carbon::parse($rental->tanggal_selesai)->startOfDay();
        $tanggalDipilih = Carbon::parse($validated['bulan_pembayaran'])->startOfDay();

        // Pastikan tanggal yang dipilih merupakan tanggal jatuh tempo
        $bulanKe = 0;
        $tanggalValid = false;

        while (true) {
            $jatuhTempo = $tanggalMulai
                ->copy()
                ->addMonthsNoOverflow($bulanKe);

            if ($jatuhTempo->gt(now()->startOfDay()) ||
                $jatuhTempo->gt($tanggalSelesai)) {
                break;
            }

            if ($jatuhTempo->equalTo($tanggalDipilih)) {
                $tanggalValid = true;
                break;
            }

            $bulanKe++;
        }

        if (!$tanggalValid) {
            throw ValidationException::withMessages([
                'bulan_pembayaran' => 'Tanggal tagihan tidak valid atau belum jatuh tempo.',
            ]);
        }

        $pembayaranLama = Payment::where('id_sewa', $rental->id)
            ->whereDate('bulan_pembayaran', $tanggalDipilih->toDateString())
            ->first();

        if (
            $pembayaranLama &&
            $pembayaranLama->status_pembayaran !== 'ditolak'
        ) {
            throw ValidationException::withMessages([
                'bulan_pembayaran' => 'Tagihan ini sudah dikirim atau diverifikasi.',
            ]);
        }

        $bukti = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        DB::transaction(function () use (
            $rental,
            $validated,
            $pembayaranLama,
            $bukti,
            $tanggalDipilih
        ) {
            $data = [
                'id_sewa' => $rental->id,
                'id_pencari' => Auth::id(),
                'bulan_pembayaran' => $tanggalDipilih->toDateString(),
                'batas_pembayaran' => $tanggalDipilih->toDateString(),
                'harga_sewa' => $rental->harga_per_bulan,
                'denda' => 0,
                'total_pembayaran' => $rental->harga_per_bulan,
                'tanggal_bayar' => now(),
                'metode_bayar' => $validated['metode_bayar'],
                'bukti_pembayaran' => $bukti,
                'status_pembayaran' => 'menunggu',
                'id_pemeriksa' => null,
                'catatan_pemeriksa' => null,
                'tanggal_diperiksa' => null,
            ];

            if ($pembayaranLama) {
                $pembayaranLama->update($data);
            } else {
                Payment::create($data);
            }
        });

        return redirect()
            ->route('payments.index')
            ->with('success', 'Pembayaran berhasil dikirim dan menunggu verifikasi.');
    }

    // Menyetujui pembayaran
    public function approve($id)
    {
        abort_unless(Auth::user()->isAdminOrSuperAdmin(), 403);

        DB::transaction(function () use ($id) {
            $payment = Payment::with('pencari')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($payment->status_pembayaran !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Pembayaran ini sudah diproses.',
                ]);
            }

            $payment->update([
                'status_pembayaran' => 'diverifikasi',
                'id_pemeriksa' => Auth::id(),
                'tanggal_diperiksa' => now(),
                'catatan_pemeriksa' => null,
            ]);

            Notification::create([
                'id_user' => $payment->id_pencari,
                'judul' => 'Pembayaran Diverifikasi',
                'pesan' => 'Pembayaran sewa Anda telah berhasil diverifikasi.',
                'jenis_notifikasi' => 'pembayaran',
                'sudah_dibaca' => false,
            ]);
        });

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    // Menolak pembayaran
    public function reject(Request $request, $id)
    {
        abort_unless(Auth::user()->isAdminOrSuperAdmin(), 403);

        $validated = $request->validate([
            'catatan_pemeriksa' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($id, $validated) {
            $payment = Payment::with('pencari')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($payment->status_pembayaran !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Pembayaran ini sudah diproses.',
                ]);
            }

            $payment->update([
                'status_pembayaran' => 'ditolak',
                'id_pemeriksa' => Auth::id(),
                'tanggal_diperiksa' => now(),
                'catatan_pemeriksa' => $validated['catatan_pemeriksa'] ?? null,
            ]);

            Notification::create([
                'id_user' => $payment->id_pencari,
                'judul' => 'Pembayaran Ditolak',
                'pesan' => 'Pembayaran Anda ditolak. Silakan periksa kembali bukti pembayaran dan kirim ulang.',
                'jenis_notifikasi' => 'pembayaran',
                'sudah_dibaca' => false,
            ]);
        });

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Pembayaran berhasil ditolak.');
    }
}
