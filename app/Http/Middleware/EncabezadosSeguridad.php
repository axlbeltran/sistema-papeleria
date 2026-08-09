<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EncabezadosSeguridad
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $respuesta */
        $respuesta = $next($request);

        $respuesta->headers->set(
            'X-Content-Type-Options',
            'nosniff'
        );

        $respuesta->headers->set(
            'X-Frame-Options',
            'SAMEORIGIN'
        );

        $respuesta->headers->set(
            'Referrer-Policy',
            'strict-origin-when-cross-origin'
        );

        $respuesta->headers->set(
            'Permissions-Policy',
            'camera=(), microphone=(), geolocation=()'
        );

        $respuesta->headers->set(
            'Cross-Origin-Opener-Policy',
            'same-origin'
        );

        $respuesta->headers->set(
            'Cross-Origin-Resource-Policy',
            'same-origin'
        );

        if ($request->isSecure()) {
            $respuesta->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        return $respuesta;
    }
}