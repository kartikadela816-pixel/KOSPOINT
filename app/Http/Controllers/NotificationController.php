<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Menampilkan daftar notifikasi pengguna.
     */
    public function index()
    {
        $notifications = Auth::user()
            ->notifications()
            ->latest()
            ->get();

        $jumlahBelumDibaca = Auth::user()
            ->notifications()
            ->where('sudah_dibaca', false)
            ->count();

        return view('notifications.index', compact(
            'notifications',
            'jumlahBelumDibaca'
        ));
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function markAsRead($id)
    {
        $notification = Auth::user()
            ->notifications()
            ->findOrFail($id);

        $notification->update([
            'sudah_dibaca' => true,
        ]);

        return back()->with('success', 'Notifikasi berhasil ditandai sudah dibaca.');
    }

    /**
     * Menandai semua notifikasi sebagai sudah dibaca.
     */
    public function markAllAsRead()
    {
        Auth::user()
            ->notifications()
            ->where('sudah_dibaca', false)
            ->update([
                'sudah_dibaca' => true,
            ]);

        return back()->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }
}
