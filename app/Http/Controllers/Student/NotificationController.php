<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\AppNotification;

class NotificationController extends Controller {
    public function markRead($id) {
        AppNotification::where('user_id',auth()->id())->where('id',$id)->update(['is_read'=>true]);
        return response()->json(['success'=>true]);
    }
    public function markAllRead() {
        AppNotification::where('user_id',auth()->id())->update(['is_read'=>true]);
        return back();
    }
}
