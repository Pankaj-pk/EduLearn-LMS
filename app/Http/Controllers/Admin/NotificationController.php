<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Mark a single notification as read
     */
    public function markRead($id)
    {
        AppNotification::where('user_id', auth()->id())
            ->where('id', $id)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllRead()
    {
        AppNotification::where('user_id', auth()->id())
            ->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }
}