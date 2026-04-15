<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notifications;

class Notification extends Controller
{
    public function index(Request $request) {
        $merchant_id = auth()->guard('merchant')->user()->id;
        if ($request->has('search_key')) {
            $notifications = Notifications::where('group', 'merchant')->where('user_id', $merchant_id)->orWhere('message', 'LIKE', '%' . $request->get('search_key') . '%')
                ->orWhere('title', 'LIKE', '%' . $request->get('search_key') . '%')
                ->orWhere('created_at', 'LIKE', '%' . $request->get('search_key') . '%')
                ->orderBy('id', 'DESC')
                ->paginate(10);
        } else {
            $notifications = Notifications::where('group', 'merchant')->where('user_id', $merchant_id)->orderBy('created_at', 'DESC')->paginate(10);
        }        
        return view('merchant.notification.index', compact('notifications'));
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
}
