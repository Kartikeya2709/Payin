<?php
// app/Http/Middleware/MerchantAuth.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class MerchantAuth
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
        if (!Auth::guard('merchant')->check()) {
            // Redirect to the merchant login if not authenticated
            return redirect('merchant/login');
        }

        return $next($request);
    }
}
