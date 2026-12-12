<?php
namespace App\Http\Controllers;

use App\Models\AppNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $items = auth()->user()->appNotifications()->paginate(15);
        return view('notifications', compact('items'));
    }

    public function read(AppNotification $notification)
    {
        abort_unless($notification->user_id === auth()->id(), 403);
        $notification->update(['read_at' => now()]);
        return redirect($notification->url ?: route('notifications.index'));
    }

    public function readAll()
    {
        auth()->user()->appNotifications()->whereNull('read_at')->update(['read_at' => now()]);
        return back();
    }
}
