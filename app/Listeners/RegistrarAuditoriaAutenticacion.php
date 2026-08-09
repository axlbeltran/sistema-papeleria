<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\Auditoria;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

class RegistrarAuditoriaAutenticacion
{
    public function handle(Login|Logout $evento): void
    {
        Auditoria::query()->create([
            'user_id' => (int) $evento->user->getAuthIdentifier(),
            'evento' => $evento instanceof Login
                ? 'inicio_sesion'
                : 'cierre_sesion',
            'tipo_acceso' => 'web',
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}