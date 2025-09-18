<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CustomersMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response{
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (Auth::user()->role && Auth::user()->role->name == 'customer') {
            return $next($request);
        }
        return redirect('dashboard.customers');
        // return response('Access denied. Customers only.', 403);
    }
}
