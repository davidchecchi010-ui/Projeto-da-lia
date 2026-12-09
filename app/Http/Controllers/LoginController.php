<?php

namespace App\Http\Controllers;

use App\Models\Admins;
use App\Models\Funcionario;
use App\Models\Usuario;
use App\Models\usuarioToken;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function mostrarlogin(): View
    {
        return view('login');
    }

    public function mostrarloginUsuario(Usuario $usuario): View
    {
        return view('login', [
            'usuarioSelecionado' => $usuario,
            'funcionarioSelecionado' => Funcionario::query()
                ->where('email', $usuario->email)
                ->first(),
        ]);
    }

    public function autenticar(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => trim((string) $request->input('email')),
        ]);

        $dados = $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required', 'string'],
        ]);

        $usuario = Usuario::whereRaw('LOWER(email) = ?', [Str::lower($dados['email'])])->first();

        if (! $usuario || ! Hash::check($dados['senha'], $usuario->senha)) {
            return back()
                ->withErrors(['email' => 'Email ou senha incorretos.'])
                ->onlyInput('email');
        }

        $duracao = $request->boolean('lembrar') ? 43200 : 420;
        $token = usuarioToken::create([
            'usuario_id' => $usuario->id,
            'token' => Str::random(64),
            'valido_ate' => now()->addMinutes($duracao),
        ]);

        $rotaInicial = Admins::where('usuario_id', $usuario->id)->exists()
            ? 'funcionarios.index'
            : 'home';

        return redirect()->route($rotaInicial)
            ->withCookie(cookie('usuario_id', (string) $usuario->id, $duracao, '/', null, $request->isSecure(), true, false, 'lax'))
            ->withCookie(cookie('token', $token->token, $duracao, '/', null, $request->isSecure(), true, false, 'lax'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $usuarioId = $request->cookie('usuario_id');
        $token = $request->cookie('token');

        if (is_numeric($usuarioId) && is_string($token)) {
            usuarioToken::where('usuario_id', $usuarioId)
                ->where('token', $token)
                ->delete();
        }

        return redirect()->route('login')
            ->withCookie(Cookie::forget('usuario_id'))
            ->withCookie(Cookie::forget('token'));
    }
}
