<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBusinessHours
{
    public function handle(Request $request, Closure $next): Response
    {
        $hour = date('H');

        if ($hour < 8 || $hour >= 18) {

            return redirect('/blocked');
        }

        return $next($request);
    }
}