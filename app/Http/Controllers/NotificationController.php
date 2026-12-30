<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Menampilkan seluruh notifikasi pelanggan.
    public function index()
    {
        $user = auth()->user();

        $notifications = $user->notifications()
            ->latest()
            ->paginate(10);

        $unreadCount = $user->unreadNotifications()->count();

        return view('public.notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    // Menandai satu notifikasi sebagai sudah dibaca.
    public function read($id)
    {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        $orderId = $notification->data['order_id'] ?? null;

        if ($orderId && \Illuminate\Support\Facades\Route::has('orders.show')) {
            return redirect()->route('orders.show', $orderId);
        }

        return redirect()->route('notifications.index');
    }

    // Menandai semua notifikasi sebagai sudah dibaca.
    public function readAll()
    {
        auth()->user()
            ->unreadNotifications()
            ->update([
                'read_at' => now(),
            ]);

        return redirect()
            ->route('notifications.index')
            ->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }
}
