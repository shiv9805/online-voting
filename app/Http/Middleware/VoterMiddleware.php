<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VoterMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('voter_email')) {
            return redirect()->route('vote.login')->with('error', 'Please login with your email to vote.');
        }
        return $next($request);
    }
}
