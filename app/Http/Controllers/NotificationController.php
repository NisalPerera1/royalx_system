<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;


class NotificationController extends Controller
{
public function index(Request $request)
{
    if ($request->ajax()) {
        $data = Notification::where('notif_user_id', auth()->id())->orderBy('created_at', 'desc');
        return DataTables::of($data)
            ->addColumn('action', function($row){
                return '<a href="'.route('notifications.read', $row->notif_id).'" class="btn btn-sm btn-primary mark-read-btn">View</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    return view('notifications.index');
}


    // Mark as read
    public function read(Request $request, $id)
    {
        $notification = Notification::where('notif_id', $id)
                                    ->where('notif_user_id', auth()->id())
                                    ->firstOrFail();

        $notification->update(['notif_is_read' => true]);

        return response()->json(['success' => true]);
    }


}
