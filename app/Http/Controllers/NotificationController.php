<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notifications;

class NotificationController extends Controller
{
    //

    public function index()
    {
        $notifications = Notifications::all();

        return response()->json(['notifications' => $notifications], 200);
    }

    public function getNotification(Request $request, $id)
    {
        $notifications = Notifications::
            where('notifiable_id', '=', $id)->
            where('read_at', '=', null)
            ->get();
        $total_notications = $notifications->count();

        return response()->json(['notifications' => $notifications, 'totalNotifications' => $total_notications], 200);
    }

    public function markAsRead(Request $request)
    {
        $notification = Notifications::find($request->id);

        $notification->read_at = $request->read_at;

        $notification->save();

        return response()->json(['notification' => $notification], 200);
    }
}
