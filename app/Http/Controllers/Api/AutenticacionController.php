<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IniciarSesionRequest;
use App\Models\Auditoria;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AutenticacionController extends Controller
{
    public function login(IniciarSesionRequest $request): JsonResponse
    {
        $datos = $request->validated();

        $usuario = User::query()
            ->where('email', $datos['email'])
            ->first();

        if (
            $usuario === null
            || ! Hash::check($datos['password'], $usuario->password)
        ) {
            return response()->json([
                'mensaje' => 'Las credenciales proporcionadas son incorrectas.',
                'errores' => [
                    'email' => [
                        'El correo electrónico o la contraseña son incorrectos.',
                    ],
                ],
            ], 401);
        }

        $token = $usuario
            ->createToken(
                $datos['nombre_dispositivo'],
                ['sistema:usar']
            )
            ->plainTextToken;

        Auditoria::query()->create([
            'user_id' => $usuario->id,
            'evento' => 'inicio_sesion',
            'tipo_acceso' => 'api',
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'mensaje' => 'Inicio de sesión realizado correctamente.',
            'tipo_token' => 'Bearer',
            'token' => $token,
            'usuario' => [
                'id' => $usuario->id,
                'nombre' => $usuario->name,
                'correo' => $usuario->email,
            ],
        ], 200);
    }

    public function usuario(Request $request): JsonResponse
    {
        $usuario = $request->user();

        return response()->json([
            'datos' => [
                'id' => $usuario->getAuthIdentifier(),
                'nombre' => $usuario->name,
                'correo' => $usuario->email,
            ],
        ], 200);
    }

    public function logout(Request $request): JsonResponse
    {
        /** @var User $usuario */
        $usuario = $request->user();

        Auditoria::query()->create([
            'user_id' => $usuario->id,
            'evento' => 'cierre_sesion',
            'tipo_acceso' => 'api',
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $usuario->currentAccessToken()->delete();

        return response()->json([
            'mensaje' => 'Sesión cerrada y token revocado correctamente.',
        ], 200);
    }
}