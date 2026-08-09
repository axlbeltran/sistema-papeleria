<?php

declare(strict_types=1);

namespace App\Providers;

use App\Listeners\RegistrarAuditoriaAutenticacion;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(
            Login::class,
            [RegistrarAuditoriaAutenticacion::class, 'handle']
        );

        Event::listen(
            Logout::class,
            [RegistrarAuditoriaAutenticacion::class, 'handle']
        );

        RateLimiter::for(
            'login-api',
            function (Request $request): Limit {
                $correo = strtolower(
                    trim((string) $request->input('email'))
                );

                return Limit::perMinute(5)
                    ->by($correo . '|' . $request->ip())
                    ->response(function () {
                        return response()->json([
                            'mensaje' => 'Demasiados intentos de inicio de sesión.',
                            'errores' => [
                                'limite' => [
                                    'Espera un momento antes de volver a intentarlo.',
                                ],
                            ],
                        ], 429);
                    });
            }
        );

        RateLimiter::for(
            'api-general',
            function (Request $request): Limit {
                return Limit::perMinute(60)
                    ->by((string) $request->ip())
                    ->response(function () {
                        return response()->json([
                            'mensaje' => 'Se alcanzó el límite de solicitudes permitidas.',
                        ], 429);
                    });
            }
        );
    }
}