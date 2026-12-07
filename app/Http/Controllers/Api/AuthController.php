<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // POST /api/login  ->  devuelve un JWT
    public function login(Request $request): JsonResponse
    {
        $v = Validator::make($request->all(), [
            'usuario' => 'required|string',
            'clave'   => 'required|string',
        ]);
        if ($v->fails()) {
            return response()->json(['ok' => false, 'mensaje' => 'Debe enviar usuario y clave.', 'errores' => $v->errors()], 422);
        }

        $token = auth('api')->attempt([
            'usuario'  => $request->input('usuario'),
            'password' => $request->input('clave'),
        ]);

        if (! $token) {
            return response()->json(['ok' => false, 'mensaje' => 'Credenciales incorrectas.'], 401);
        }

        return response()->json([
            'ok'         => true,
            'mensaje'    => 'Sesión iniciada correctamente.',
            'token'      => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ]);
    }

    // POST /api/logout  ->  invalida el token (queda en lista negra)
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return response()->json(['ok' => true, 'mensaje' => 'Sesión cerrada. El token fue invalidado.']);
    }
}
