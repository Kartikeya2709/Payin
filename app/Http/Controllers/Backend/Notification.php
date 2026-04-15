<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notifications;
use App\Models\User;
use App\Models\NotificationAccess;
use Illuminate\Support\Facades\Validator;

class Notification extends Controller
{
    public function index(Request $request) {
        $access_row = \App\Models\NotificationAccess::where('user_id', auth()->user()->id)->whereNotNull('access')->first();
        $access_array = [];
        if($access_row && $access_row->access != "null") {
            $access = $access_row->access;
            $access_array = $access_row ? array_keys(json_decode($access_row->access, true)) : [];
        }
        if ($request->has('search_key')) {
            $notifications = Notifications::where('group', 'admin')->whereIn('title', $access_array)->orWhere('message', 'LIKE', '%' . $request->get('search_key') . '%')
                ->orWhere('title', 'LIKE', '%' . $request->get('search_key') . '%')
                ->orWhere('created_at', 'LIKE', '%' . $request->get('search_key') . '%')
                ->orderBy('id', 'DESC')
                ->paginate(10);
        } else {
            $notifications = Notifications::where('group', 'admin')->whereIn('title', $access_array)->orderBy('id', 'DESC')->paginate(10);
        }        
        return view('backend.notification.index', compact('notifications'));
    }

    public function read(Request $request, $id) {
        if($id) {
            $notification = Notifications::find($id);
        } else {
            $notification = Notifications::where('user_id', auth()->user()->id)->where('is_read', 0)->first();  
        }
        
        if ($notification) {
            $notification->is_read = 1;
            $notification->save();
            return [
                'status' => 'success',
                'notification' => $notification
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'Notification not found'
            ];
        }
    }
    public function delete(Request $request, $id) {
        $notification = Notifications::find($id);
        if ($notification) {
            $notification->delete();
            return [
                'status' => 'success',
                'message' => 'Notification deleted successfully'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'Notification not found'
            ];
        }
    }
    public function delete_all(Request $request) {
        $notifications = Notifications::where('user_id', auth()->user()->id)->delete();
        return [
            'status' => 'success',
            'message' => 'All notifications deleted successfully'
        ];
    }
    public function mark_all_as_read(Request $request) {
        $notifications = Notifications::where('user_id', auth()->user()->id)->where('is_read', 0)->update(['is_read' => 1]);
        return [
            'status' => 'success',
            'message' => 'All notifications marked as read successfully'
        ];
    }
    public function mark_as_read(Request $request, $id) {
        $notification = Notifications::find($id);
        if ($notification) {
            $notification->is_read = 1;
            $notification->save();
            return [
                'status' => 'success',
                'message' => 'Notification marked as read successfully'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'Notification not found'
            ];
        }
    }
    public function notification_access(Request $request) {
        $access = [
            'IP Request',
            'Webhook Request',
            'Payout Request',
            'Topup Request'
        ];
        $users = User::get();
        $notifications = NotificationAccess::paginate(10);
        return view('backend.notification.access', compact('notifications','access','users'));
    }
    public function notification_access_save(Request $request) {
        $validator = Validator::make($request->all(), [
            'user' => 'required|string|max:255|unique:notification_accesses,user_id',
            'access_status' => 'required|string|max:255',
            'access.*' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(",", $validator->errors()->all())
            ])->withInput();
        }
        $notification_access = NotificationAccess::find($request->access_id);
        if (!$notification_access) {
            $notification_access = new NotificationAccess();
            $notification_access->user_id = $request->user;
        }
        $notification_access->access = json_encode($request->access);        
        $notification_access->status = $request->access_status;
        $notification_access->save();
        return redirect()->back()->with('success', 'Notification access updated successfully');
    }

}
