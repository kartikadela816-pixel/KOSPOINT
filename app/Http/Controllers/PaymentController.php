<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalExtension;
use App\Models\Notification;
use App\Models\Booking;
use App\Models\KamarKos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PaymentController extends Controller
{
    // =========================================================
    // RIWAYAT PEMBAYARAN
    // =========================================================

    // Riwayat pembayaran milik pencari.
    public function index()
    {
        $payments = Payment::with([
            'rental.kamar.kos',
            'booking.kamar.kos',
            'pemeriksa',
        ])
            ->where('id_pencari', Auth::id())
            ->latest()
            ->get();

        return view('payments.index', compact('payments'));
    }

    // Admin memantau seluruh pembayaran.
    public function adminIndex()
    {
        abort_unless(Auth::user()->isAdminOrSuperAdmin(), 403);

        $payments = Payment::with([
            'rental.kamar.kos',
            'booking.kamar.kos',
            'pencari',
            'pemeriksa',
        ])->latest()->get();

        $canProcessPayments = Auth::user()->isSuperAdmin();

        return view('admin.payments.index', compact(
            'payments',
            'canProcessPayments'
        ));
    }

    // Pemilik melihat pembayaran dari kos miliknya.
    public function ownerIndex()
    {
        abort_unless(Auth::user()->isPemilik(), 403);

        $payments = Payment::with([
            'rental.kamar.kos',
            'booking.kamar.kos',
            'pencari',
            'pemeriksa',
        ])->where(function ($query) {
            $query->whereHas('rental.kamar.kos', function ($rentalQuery) {
                $rentalQuery->where('id_pemilik', Auth::id());
            })->orWhereHas('booking.kamar.kos', function ($bookingQuery) {
                $bookingQuery->where('id_pemilik', Auth::id());
            });
        })->latest()->get();

        $canProcessPayments = true;

        return view('admin.payments.index', compact(
            'payments',
            'canProcessPayments'
        ));
    }

    // =========================================================
    // PEMBAYARAN SEWA BULANAN
    // =========================================================

    // Membuat daftar tagihan yang sudah jatuh tempo.
    public function create()
    {
        $rentals = Rental::where('id_pencari', Auth::id())
            ->where('status_sewa', 'aktif')
            ->with('payments')
            ->get();

        $tagihanTersedia = [];

        foreach ($rentals as $rental) {
            $tanggalMulai = Carbon::parse($rental->tanggal_mulai)->startOfDay();
            $tanggalSelesai = Carbon::parse($rental->tanggal_selesai)->startOfDay();

            $tagihanTersedia[$rental->id] = [];
            $bulanKe = 0;

            while (true) {
                $jatuhTempo = $tanggalMulai->copy()
                    ->addMonthsNoOverflow($bulanKe);

                if (
                    $jatuhTempo->gt(now()->startOfDay()) ||
                    $jatuhTempo->gt($tanggalSelesai)
                ) {
                    break;
                }

                $tanggalTagihan = $jatuhTempo->toDateString();

                $pembayaran = $rental->payments->first(function ($item) use ($tanggalTagihan) {
                    return $item->bulan_pembayaran &&
                        Carbon::parse($item->bulan_pembayaran)->toDateString() === $tanggalTagihan;
                });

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

    // Menyimpan pembayaran sewa bulanan.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_sewa' => ['required', 'integer', 'exists:rentals,id'],
            'bulan_pembayaran' => ['required', 'date'],
            'metode_bayar' => ['required', 'in:Transfer Bank,QRIS'],
            'bukti_pembayaran' => [
                'nullable',
                'required_if:metode_bayar,Transfer Bank',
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

        // Memastikan tanggal yang dipilih benar-benar tanggal jatuh tempo.
        $bulanKe = 0;
        $tanggalValid = false;

        while (true) {
            $jatuhTempo = $tanggalMulai->copy()
                ->addMonthsNoOverflow($bulanKe);

            if (
                $jatuhTempo->gt(now()->startOfDay()) ||
                $jatuhTempo->gt($tanggalSelesai)
            ) {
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
                'bulan_pembayaran' => 'Tagihan ini sudah dikirim atau diproses.',
            ]);
        }

        $bukti = null;

        if ($validated['metode_bayar'] === 'Transfer Bank') {
            $bukti = $request->file('bukti_pembayaran')
                ->store('bukti-pembayaran', 'public');
        }

        $data = [
            'id_sewa' => $rental->id,
            'id_pencari' => Auth::id(),
            'jumlah_bayar' => $rental->harga_per_bulan,
            'metode_pembayaran' => $validated['metode_bayar'],
            'bukti_pembayaran' => $bukti,
            'bulan_pembayaran' => $tanggalDipilih->toDateString(),
            'tanggal_bayar' => null,
            'status_pembayaran' => 'menunggu',
            'id_pemeriksa' => null,
            'tanggal_diperiksa' => null,
            'catatan' => null,
            'gateway_provider' => null,
            'gateway_reference' => null,
            'gateway_status' => null,
            'gateway_qr_payload' => null,
            'gateway_expires_at' => null,
            'gateway_paid_at' => null,
        ];

        // QRIS Sandbox hanya simulasi, bukan transaksi QRIS sungguhan.
        if ($validated['metode_bayar'] === 'QRIS') {
            $reference = 'QRIS-SBX-' . Str::upper(Str::random(12));

            $data['gateway_provider'] = 'fake_qris_sandbox';
            $data['gateway_reference'] = $reference;
            $data['gateway_status'] = 'pending';
            $data['gateway_qr_payload'] = 'SIMULASI-QRIS|'
                . $reference . '|'
                . number_format((float) $rental->harga_per_bulan, 2, '.', '');
            $data['gateway_expires_at'] = now()->addMinutes(15);
        }

        DB::transaction(function () use ($pembayaranLama, $data) {
            if ($pembayaranLama) {
                $pembayaranLama->update($data);
            } else {
                Payment::create($data);
            }
        });

        return redirect()
            ->route('payments.index')
            ->with(
                'success',
                $validated['metode_bayar'] === 'QRIS'
                    ? 'Transaksi QRIS Sandbox berhasil dibuat. Transaksi ini hanya simulasi.'
                    : 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi.'
            );
    }

    // =========================================================
    // PEMBAYARAN BOOKING
    // =========================================================

    // Menampilkan formulir pembayaran booking.
    public function createBooking(Booking $booking)
    {
        abort_unless((int) $booking->id_pencari === (int) Auth::id(), 403);
        abort_unless($booking->status_booking === 'diterima', 403);
        abort_if($booking->rental()->exists(), 403, 'Booking ini sudah menjadi sewa.');

        $booking->load('kamar');

        $nominal = (float) $booking->kamar->uang_jaminan
            + (float) $booking->kamar->harga_per_bulan;

        $pembayaran = Payment::where('id_booking', $booking->id)
            ->where('jenis_pembayaran', 'booking')
            ->latest()
            ->first();

        abort_if(
            $pembayaran && $pembayaran->status_pembayaran === 'berhasil',
            403,
            'Booking ini sudah dibayar.'
        );

        return view('payments.booking', compact(
            'booking',
            'nominal',
            'pembayaran'
        ));
    }

    // Menyimpan pembayaran booking.
    public function storeBooking(Request $request, Booking $booking)
    {
        abort_unless((int) $booking->id_pencari === (int) Auth::id(), 403);
        abort_unless($booking->status_booking === 'diterima', 403);
        abort_if($booking->rental()->exists(), 403, 'Booking ini sudah menjadi sewa.');

        $validated = $request->validate([
            'metode_bayar' => ['required', 'in:Transfer Bank,QRIS'],
            'bukti_pembayaran' => [
                'nullable',
                'required_if:metode_bayar,Transfer Bank',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        $booking->load('kamar');

        $nominal = (float) $booking->kamar->uang_jaminan
            + (float) $booking->kamar->harga_per_bulan;

        $pembayaranLama = Payment::where('id_booking', $booking->id)
            ->where('jenis_pembayaran', 'booking')
            ->latest()
            ->first();

        if (
            $pembayaranLama &&
            $pembayaranLama->status_pembayaran !== 'ditolak'
        ) {
            throw ValidationException::withMessages([
                'status' => 'Pembayaran booking sudah dikirim atau diproses.',
            ]);
        }

        $bukti = null;

        if ($validated['metode_bayar'] === 'Transfer Bank') {
            $bukti = $request->file('bukti_pembayaran')
                ->store('bukti-pembayaran', 'public');
        }

        $data = [
            'id_sewa' => null,
            'id_booking' => $booking->id,
            'id_pencari' => Auth::id(),
            'jenis_pembayaran' => 'booking',
            'jumlah_bayar' => $nominal,
            'metode_pembayaran' => $validated['metode_bayar'],
            'bukti_pembayaran' => $bukti,
            'tanggal_bayar' => null,
            'status_pembayaran' => 'menunggu',
            'id_pemeriksa' => null,
            'tanggal_diperiksa' => null,
            'catatan' => null,
            'bulan_pembayaran' => null,
            'gateway_provider' => null,
            'gateway_reference' => null,
            'gateway_status' => null,
            'gateway_qr_payload' => null,
            'gateway_expires_at' => null,
            'gateway_paid_at' => null,
        ];

        if ($validated['metode_bayar'] === 'QRIS') {
            $reference = 'QRIS-SBX-' . Str::upper(Str::random(12));

            $data['gateway_provider'] = 'fake_qris_sandbox';
            $data['gateway_reference'] = $reference;
            $data['gateway_status'] = 'pending';
            $data['gateway_qr_payload'] = 'SIMULASI-QRIS|'
                . $reference . '|'
                . number_format($nominal, 2, '.', '');
            $data['gateway_expires_at'] = now()->addMinutes(15);
        }

        DB::transaction(function () use ($pembayaranLama, $data) {
            if ($pembayaranLama) {
                $pembayaranLama->update($data);
            } else {
                Payment::create($data);
            }
        });

        return redirect()
            ->route('payments.index')
            ->with(
                'success',
                $validated['metode_bayar'] === 'QRIS'
                    ? 'Transaksi QRIS Sandbox booking berhasil dibuat (simulasi).'
                    : 'Bukti pembayaran booking berhasil dikirim dan menunggu verifikasi.'
            );
    }

    // =========================================================
    // AKTIVASI SEWA SETELAH PEMBAYARAN BOOKING
    // =========================================================

    // Membuat rental otomatis setelah pembayaran booking berhasil.
    private function activateBookingRental(Payment $payment): void
    {
        if (
            $payment->jenis_pembayaran !== 'booking' ||
            !$payment->id_booking
        ) {
            return;
        }

        $booking = Booking::whereKey($payment->id_booking)
            ->lockForUpdate()
            ->firstOrFail();

        // Mencegah rental dibuat dua kali.
        if ($booking->rental()->exists()) {
            return;
        }

        if ($booking->status_booking !== 'diterima') {
            throw ValidationException::withMessages([
                'status' => 'Booking belum diterima oleh pemilik.',
            ]);
        }

        $kamar = KamarKos::whereKey($booking->id_kamar)
            ->lockForUpdate()
            ->firstOrFail();

        if ($kamar->status_kamar !== 'dipesan') {
            throw ValidationException::withMessages([
                'status' => 'Kamar tidak lagi tersedia untuk diaktifkan.',
            ]);
        }

        $tanggalMulai = Carbon::parse($booking->tanggal_masuk_rencana);

        Rental::create([
            'id_booking' => $booking->id,
            'id_pencari' => $booking->id_pencari,
            'id_kamar' => $booking->id_kamar,
            'tanggal_mulai' => $tanggalMulai->toDateString(),
            'tanggal_selesai' => $tanggalMulai
                ->copy()
                ->addMonthsNoOverflow((int) $booking->lama_sewa_bulan)
                ->toDateString(),
            'harga_per_bulan' => $kamar->harga_per_bulan,
            'uang_jaminan' => $kamar->uang_jaminan,
            'status_sewa' => 'aktif',
        ]);

        $kamar->update([
            'status_kamar' => 'terisi',
        ]);
    }

    // =========================================================
    // MENYELESAIKAN PERPANJANGAN SETELAH PEMBAYARAN BERHASIL
    // =========================================================

    private function completeRentalExtension(Payment $payment): void
    {
        if (
            $payment->jenis_pembayaran !== 'perpanjangan' ||
            !$payment->id_rental_extension
        ) {
            return;
        }

        $extension = RentalExtension::whereKey($payment->id_rental_extension)
            ->lockForUpdate()
            ->firstOrFail();

        // Mencegah tanggal sewa diperpanjang dua kali.
        if ($extension->status_perpanjangan === 'selesai') {
            return;
        }

        // Pembayaran hanya boleh menyelesaikan perpanjangan yang disetujui.
        if ($extension->status_perpanjangan !== 'disetujui') {
            throw ValidationException::withMessages([
                'status' => 'Perpanjangan belum disetujui pemilik.',
            ]);
        }

        $rental = Rental::whereKey($extension->id_sewa)
            ->lockForUpdate()
            ->firstOrFail();

        $rental->update([
            'tanggal_selesai' => $extension->tanggal_selesai_diminta,
            'status_perpanjangan' => 'selesai',
            'tanggal_selesai_diminta' => null,
        ]);

        $extension->update([
            'status_perpanjangan' => 'selesai',
        ]);

        Notification::create([
            'id_user' => $payment->id_pencari,
            'judul' => 'Perpanjangan Sewa Berhasil',
            'pesan' => 'Pembayaran perpanjangan berhasil. Masa sewa Anda telah diperbarui.',
            'tipe' => 'pembayaran',
            'dibaca' => false,
        ]);
    }

    // =========================================================
    // OTORISASI PEMERIKSAAN PEMBAYARAN
    // =========================================================

    // Memastikan hanya pemilik terkait atau Super Admin yang dapat memproses.
    private function authorizePaymentReview(Payment $payment): void
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            return;
        }

        abort_unless($user->isPemilik(), 403);

        if ($payment->jenis_pembayaran === 'booking') {
            $milikPemilik = $payment->booking()
                ->whereHas('kamar.kos', function ($query) use ($user) {
                    $query->where('id_pemilik', $user->id);
                })
                ->exists();
        } else {
            $milikPemilik = $payment->rental()
                ->whereHas('kamar.kos', function ($query) use ($user) {
                    $query->where('id_pemilik', $user->id);
                })
                ->exists();
        }

        abort_unless($milikPemilik, 403);
    }

    // =========================================================
    // KONFIRMASI QRIS SANDBOX
    // =========================================================

    // Konfirmasi pembayaran QRIS Sandbox oleh pencari.
    public function confirmSandbox($id)
    {
        $result = DB::transaction(function () use ($id) {
            $payment = Payment::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                (int) $payment->id_pencari === (int) Auth::id(),
                403
            );

            if (
                $payment->gateway_provider !== 'fake_qris_sandbox' ||
                $payment->status_pembayaran !== 'menunggu' ||
                $payment->gateway_status !== 'pending'
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Transaksi QRIS Sandbox tidak dapat dikonfirmasi.',
                ]);
            }

            if (
                !$payment->gateway_expires_at ||
                $payment->gateway_expires_at->isPast()
            ) {
                $payment->update([
                    'gateway_status' => 'expired',
                ]);

                return 'expired';
            }

            $payment->update([
                'gateway_status' => 'paid',
                'gateway_paid_at' => now(),
                'status_pembayaran' => 'berhasil',
                'tanggal_bayar' => now(),
            ]);

            $this->activateBookingRental($payment);
            $this->completeRentalExtension($payment);

            Notification::create([
                'id_user' => $payment->id_pencari,
                'judul' => 'Pembayaran QRIS Berhasil',
                'pesan' => 'Pembayaran QRIS Sandbox Anda berhasil dikonfirmasi (simulasi).',
                'tipe' => 'pembayaran',
                'dibaca' => false,
            ]);

            return 'paid';
        });

        if ($result === 'expired') {
            return redirect()
                ->route('payments.index')
                ->withErrors([
                    'status' => 'Waktu pembayaran QRIS Sandbox sudah habis. Silakan buat transaksi baru.',
                ]);
        }

        return redirect()
            ->route('payments.index')
            ->with('success', 'Pembayaran QRIS Sandbox berhasil dikonfirmasi (simulasi).');
    }

    // =========================================================
    // MENYETUJUI PEMBAYARAN TRANSFER BANK
    // =========================================================

    public function approve($id)
    {
        $payment = Payment::findOrFail($id);

        $this->authorizePaymentReview($payment);

        if ($payment->gateway_provider === 'fake_qris_sandbox') {
            throw ValidationException::withMessages([
                'status' => 'QRIS Sandbox hanya dapat dikonfirmasi melalui proses simulasi gateway.',
            ]);
        }

        DB::transaction(function () use ($payment) {
            $payment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status_pembayaran !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Pembayaran ini sudah diproses.',
                ]);
            }

            $payment->update([
                'status_pembayaran' => 'berhasil',
                'id_pemeriksa' => Auth::id(),
                'tanggal_diperiksa' => now(),
                'tanggal_bayar' => now(),
                'catatan' => null,
            ]);

            // Aktivasi booking jika pembayaran merupakan pembayaran booking.
            $this->activateBookingRental($payment);

            // Perbarui tanggal selesai sewa jika pembayaran merupakan perpanjangan.
            $this->completeRentalExtension($payment);

            Notification::create([
                'id_user' => $payment->id_pencari,
                'judul' => 'Pembayaran Berhasil',
                'pesan' => 'Pembayaran Anda telah disetujui oleh pemilik kos.',
                'tipe' => 'pembayaran',
                'dibaca' => false,
            ]);
        });

        return $this->reviewRedirect()
            ->with('success', 'Pembayaran berhasil disetujui.');
    }

    // =========================================================
    // MENOLAK PEMBAYARAN
    // =========================================================

    public function reject(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $this->authorizePaymentReview($payment);

        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($payment, $validated) {
            $payment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status_pembayaran !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Pembayaran ini sudah diproses.',
                ]);
            }

            $payment->update([
                'status_pembayaran' => 'ditolak',
                'id_pemeriksa' => Auth::id(),
                'tanggal_diperiksa' => now(),
                'catatan' => $validated['catatan'] ?? null,
            ]);

            Notification::create([
                'id_user' => $payment->id_pencari,
                'judul' => 'Pembayaran Ditolak',
                'pesan' => 'Pembayaran Anda ditolak. Silakan periksa catatan penolakan dan kirim ulang pembayaran.',
                'tipe' => 'pembayaran',
                'dibaca' => false,
            ]);
        });

        return $this->reviewRedirect()
            ->with('success', 'Pembayaran berhasil ditolak.');
    }

    // Kembali ke halaman sebelumnya setelah pemilik/admin memproses pembayaran.
    private function reviewRedirect()
    {
        return redirect()->back();
    }

    // =========================================================
    // PEMBAYARAN PERPANJANGAN SEWA
    // =========================================================

    // Menampilkan halaman pembayaran perpanjangan.
    public function createExtension($rentalId, $extensionId)
    {
        $extension = RentalExtension::with('rental.kamar.kos')
            ->where('id', $extensionId)
            ->where('id_sewa', $rentalId)
            ->firstOrFail();

        $rental = $extension->rental;

        abort_unless(
            (int) $rental->id_pencari === (int) Auth::id(),
            403
        );

        if ($extension->status_perpanjangan !== 'disetujui') {
            return redirect()
                ->route('rental.show', $rental->id)
                ->withErrors([
                    'status' => 'Perpanjangan belum disetujui pemilik.',
                ]);
        }

        $bulan = (int) Carbon::parse($extension->tanggal_selesai_sebelumnya)
            ->diffInMonths(
                Carbon::parse($extension->tanggal_selesai_diminta)
            );

        $jumlah = $rental->kamar->harga_per_bulan * $bulan;

        return view('payments.extension', compact(
            'rental',
            'extension',
            'bulan',
            'jumlah'
        ));
    }

    // Menyimpan pembayaran perpanjangan sewa.
    public function storeExtension(Request $request, $rentalId, $extensionId)
    {
        $extension = RentalExtension::with('rental.kamar')
            ->where('id', $extensionId)
            ->where('id_sewa', $rentalId)
            ->firstOrFail();

        $rental = $extension->rental;

        abort_unless(
            (int) $rental->id_pencari === (int) Auth::id(),
            403
        );

        if ($extension->status_perpanjangan !== 'disetujui') {
            throw ValidationException::withMessages([
                'status' => 'Perpanjangan belum disetujui pemilik.',
            ]);
        }

        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'in:transfer,qris'],
            'bukti_pembayaran' => [
                'required_if:metode_pembayaran,transfer',
                'nullable',
                'image',
                'max:2048',
            ],
        ]);

        $bulan = (int) Carbon::parse($extension->tanggal_selesai_sebelumnya)
            ->diffInMonths(
                Carbon::parse($extension->tanggal_selesai_diminta)
            );

        if ($bulan < 1) {
            throw ValidationException::withMessages([
                'status' => 'Durasi perpanjangan tidak valid.',
            ]);
        }

        $jumlah = $rental->kamar->harga_per_bulan * $bulan;


$existing = Payment::where('id_rental_extension', $extension->id)
    ->whereIn('status_pembayaran', ['menunggu', 'berhasil'])
    ->latest('id')
    ->first();

if ($existing) {
    if ($existing->status_pembayaran === 'berhasil') {
        return redirect()
            ->route('payments.index')
            ->with('success', 'Pembayaran perpanjangan sudah berhasil.');
    }

    $qrisKedaluwarsa =
        $existing->gateway_provider === 'fake_qris_sandbox'
        && $existing->gateway_expires_at
        && $existing->gateway_expires_at->isPast();

    if (!$qrisKedaluwarsa) {
        return redirect()
            ->route('payments.index')
            ->with('success', 'Pembayaran perpanjangan masih menunggu proses.');
    }
}


        $bukti = null;

        if ($request->hasFile('bukti_pembayaran')) {
            $bukti = $request->file('bukti_pembayaran')
                ->store('bukti-pembayaran', 'public');
        }

        $data = [
            'id_sewa' => $rental->id,
            'id_rental_extension' => $extension->id,
            'id_pencari' => Auth::id(),
            'jenis_pembayaran' => 'perpanjangan',
            'jumlah_bayar' => $jumlah,
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'bukti_pembayaran' => $bukti,
            'tanggal_bayar' => null,
            'status_pembayaran' => 'menunggu',
            'bulan_pembayaran' => null,
            'gateway_provider' => null,
            'gateway_reference' => null,
            'gateway_status' => null,
            'gateway_qr_payload' => null,
            'gateway_expires_at' => null,
            'gateway_paid_at' => null,
        ];

        // Membuat transaksi QRIS Sandbox jika dipilih.
        if ($validated['metode_pembayaran'] === 'qris') {
            $reference = 'QRIS-SBX-' . Str::upper(Str::random(12));

            $data['gateway_provider'] = 'fake_qris_sandbox';
            $data['gateway_reference'] = $reference;
            $data['gateway_status'] = 'pending';
            $data['gateway_qr_payload'] = 'SIMULASI-QRIS|'
                . $reference . '|'
                . number_format((float) $jumlah, 2, '.', '');
            $data['gateway_expires_at'] = now()->addMinutes(15);
        }

        if ($existing) {
    $existing->update($data);
} else {
    Payment::create($data);
}

        return redirect()
            ->route('payments.index')
            ->with(
                'success',
                'Pembayaran perpanjangan berhasil dikirim.'
            );
    }
}
