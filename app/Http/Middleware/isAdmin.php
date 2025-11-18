<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class isAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   //cek apakah user sudah login dan role nya admin
        if (Auth::check() && Auth::user()->role == 'admin') {
            return $next($request);
        }
        else {
            //jika bukan admin maka akan diredirect ke home
            return redirect()->route('home')->with('error', 'Anda tidak memiliki akses ke halaman tersebut!');
        }
    }
}
