<?php


namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;

class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {

    if (!Auth::check()) {
            return redirect('/login');
        }

        // Only allow admin email
        if (Auth::user()->email !== 'shakya.mahes@gmail.com') {
            return redirect('/');
        }

        return $next($request);
    }
}
