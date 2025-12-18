<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Adminmiddleware
{
    public function handle(Request $request, Closure $next): Response
    {   
        if (Auth::check() && Auth::user()->usertype === 'Admin') {
            return $next($request);
        }
        
        abort(403, 'Unauthorized access: Admins only.');
    }
}