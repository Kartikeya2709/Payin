<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\LoginLog;
use Illuminate\Http\Request;

class LoginLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search_key');
        $logs = LoginLog::with('user')
        ->whereHas('user', function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        })
        ->orWhere('email', 'LIKE', '%' . $search . '%')
        ->orWhere('mobile', 'LIKE', '%' . $search . '%')
        ->orWhere('ip_address', 'LIKE', '%' . $search . '%')
        ->orWhere('user_agent', 'LIKE', '%' . $search . '%')
        ->latest('logged_in_at')
        ->paginate(10);

        return view('backend/login_logs.index', compact('logs'));
    }
}