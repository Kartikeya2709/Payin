<?php
// app/Http/Middleware/MerchantAuth.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class ReferralAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!Auth::guard('referral')->check()) {
            // Redirect to the referral login if not authenticated
            return redirect('referral/login');
        }

        return $next($request);
    }
}
