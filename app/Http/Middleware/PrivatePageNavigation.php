<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PrivatePageNavigation
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->header('X-Siakad-Navigation') === '1') {
            $response->headers->set('Cache-Control', 'private, no-store');
            $response->setVary('X-Siakad-Navigation', false);
        }

        return $response;
    }
}
