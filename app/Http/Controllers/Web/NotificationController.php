<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // List semua notifikasi
    public function index()
    {
        $notifications = Auth::user()->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        $unreadCount = Auth::user()->notifications()->where('is_read', false)->count();
        
        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    // Tandai sebagai sudah dibaca
    public function markRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        
        return back()->with('success', 'Notifikasi sudah dibaca!');
    }

    // Tandai semua sebagai sudah dibaca
    public function markAllRead()
    {
        Auth::user()->notifications()->unread()->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
        
        return back()->with('success', 'Semua notifikasi sudah dibaca!');
    }

    // Hapus notifikasi
    public function destroy($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->delete();
        
        return back()->with('success', 'Notifikasi berhasil dihapus!');
    }

    // Hapus semua notifikasi
    public function destroyAll()
    {
        Auth::user()->notifications()->delete();
        
        return back()->with('success', 'Semua notifikasi berhasil dihapus!');
    }

    // Get notifikasi unread (untuk AJAX)
    public function getUnread()
    {
        $unread = Auth::user()->notifications()
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $count = $unread->count();
        
        return response()->json([
            'success' => true,
            'count' => $count,
            'data' => $unread
        ]);
    }
}