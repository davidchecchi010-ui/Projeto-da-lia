<?php

namespace App\Http\Middleware;

use App\Models\usuarioToken;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LoginApiMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->has('token') && $request->has('usuario_id')) {
            $token = usuarioToken::where('usuario_id', $request->usuario_id)
                ->where('token', $request->token)
                ->where('valido_ate', '>', Carbon::now())
                ->first();
            if ($token) {
                return $next($request);
            }

            return $next($request);
        } else {
            return response()->json(['message' => 'Token não fornecido', 'erro' => 's'], 200);
        }

    }
}
