<?php

namespace App\Http\Middleware;

use App\Support\Bahasa;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TerapkanBahasa
{
    public function handle(Request $request, Closure $next): Response
    {
        Bahasa::terapkan(Bahasa::dariCookie($request->cookies->get(Bahasa::COOKIE)));

        return $next($request);
    }
}
