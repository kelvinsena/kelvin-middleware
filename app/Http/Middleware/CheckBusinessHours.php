<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBusinessHours
{
    public function handle(Request $request, Closure $next): Response
    {
        $currentHour = 8;

        if ($currentHour < 8 || $currentHour >= 18) {
            return redirect('/blocked');
        }

        return $next($request);
    }
}
//http://127.0.0.1:8000/panel