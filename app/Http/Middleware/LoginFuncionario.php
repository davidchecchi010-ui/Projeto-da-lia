<?php

namespace App\Http\Middleware;

use App\Models\Usuario;
use App\Models\usuarioToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class LoginFuncionario
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $usuarioId = $request->cookie('usuario_id');
        $token = $request->cookie('token');

        if (is_numeric($usuarioId) && is_string($token) && $token !== '') {
            $tokenUsuario = usuarioToken::where('usuario_id', $usuarioId)
                ->where('token', $token)
                ->where('valido_ate', '>', now())
                ->first();

            $usuario = $tokenUsuario ? Usuario::find($usuarioId) : null;

            if ($usuario) {
                $request->attributes->set('usuario', $usuario);

                return $next($request);
            } else {
                Cookie::expire('usuario_id');
                Cookie::expire('token');
            }
        }

        Cookie::expire('usuario_id');
        Cookie::expire('token');

        return redirect()->route('login');
    }
}
