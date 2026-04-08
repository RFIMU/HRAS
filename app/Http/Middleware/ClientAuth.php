<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ClientAuth
{
    public function handle(Request $request, Closure $next)
    {
        // Check if our custom session key exists
        if (!Session::has('client_id')) {
            // If not, kick them back to the login page
            return redirect()->route('client.login')->with('error', 'Please login first.');
        }

        return $next($request);
    }
}