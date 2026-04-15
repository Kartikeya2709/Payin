<?php

namespace App\Http\Controllers;

use App\Models\District;
use Illuminate\Http\Request;
use App\Models\Notifications;

class Common extends Controller
{
    public function districts(Request $request) {
        return [
            'status' => 'success',
            'districts' => District::where('state_code', $request->get('state_code'))->orderBy('name', 'ASC')->get()
        ];
    }
    public function states(Request $request) {
        return [
            'status' => 'success',
            'states' => District::select('state_code', 'state_name')->groupBy('state_code', 'state_name')->orderBy('state_name', 'ASC')->get()
        ];
    }
    public function notification_read(Request $request, $id) {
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
}
