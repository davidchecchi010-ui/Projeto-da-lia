<?php

namespace App\Http\Middleware;

use App\Models\Admins;
use App\Models\Usuario;
use App\Models\usuarioToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->is('api/*')
            ? $this->usuarioApi($request)
            : $this->usuarioWeb($request);

        if (! $usuario) {
            return $this->naoAutorizado($request);
        }

        $request->attributes->set('usuario', $usuario);

        if (! Admins::where('usuario_id', $usuario->id)->exists()) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Usuario não é admin',
                    'erro' => 's',
                ], 403);
            }

            abort(403);
        }

        return $next($request);
    }

    private function usuarioApi(Request $request): ?Usuario
    {
        $token = $request->bearerToken() ?? $request->input('token');

        if (! is_string($token) || $token === '') {
            return null;
        }

        $tokenUsuario = usuarioToken::where('token', $token)
            ->where('valido_ate', '>', now())
            ->first();

        return $tokenUsuario?->usuario;
    }

    private function usuarioWeb(Request $request): ?Usuario
    {
        $usuarioId = $request->cookie('usuario_id');
        $token = $request->cookie('token');

        if (! is_numeric($usuarioId) || ! is_string($token) || $token === '') {
            return null;
        }

        $tokenValido = usuarioToken::where('usuario_id', $usuarioId)
            ->where('token', $token)
            ->where('valido_ate', '>', now())
            ->exists();

        return $tokenValido ? Usuario::find($usuarioId) : null;
    }

    private function naoAutorizado(Request $request): Response
    {
        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Token não fornecido ou inválido',
                'erro' => 's',
            ], 401);
        }

        Cookie::expire('usuario_id');
        Cookie::expire('token');

        return redirect()->route('login');
    }
}
