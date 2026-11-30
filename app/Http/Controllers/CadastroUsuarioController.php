<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\usuarioToken;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CadastroUsuarioController extends Controller
{
    public function index(): View
    {
        return view('cadastro');
    }

    public function mostrarCadastro(): View
    {
        return view('cadastro');
    }

    public function cadastrar(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:usuario,email'],
            'senha' => ['required', 'string', 'min:8', 'confirmed'],
            'cpf' => ['required', 'string', 'max:14', 'unique:usuario,cpf'],
            'data_nascimento' => ['required', 'date'],
        ], [
            'nome.required' => 'Informe seu nome completo.',
            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',
            'senha.required' => 'Informe uma senha.',
            'senha.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'senha.confirmed' => 'As senhas não conferem.',
            'cpf.required' => 'Informe seu CPF.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'data_nascimento.required' => 'Informe sua data de nascimento.',
        ]);

        $usuario = Usuario::create([
            'nome' => $dados['nome'],
            'email' => $dados['email'],
            'senha' => Hash::make($dados['senha']),
            'cpf' => $dados['cpf'],
            'data_nascimento' => $dados['data_nascimento'],
        ]);

        $duracao = 420;
        $token = usuarioToken::create([
            'usuario_id' => $usuario->id,
            'token' => Str::random(64),
            'valido_ate' => now()->addMinutes($duracao),
        ]);

        return redirect()->route('home')
            ->withCookie(cookie('usuario_id', (string) $usuario->id, $duracao, '/', null, $request->isSecure(), true, false, 'lax'))
            ->withCookie(cookie('token', $token->token, $duracao, '/', null, $request->isSecure(), true, false, 'lax'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'senha' => 'required',
        ]);
        $usuario = Usuario::where('email', $request->email)->first();
        if ($usuario) {
            if (Hash::check($request->senha, $usuario->senha)) {
                $usuario_token = new usuarioToken;
                $usuario_token->usuario_id = $usuario->id;
                $usuario_token->token = Hash::make($usuario->id.$usuario->email.now());
                $usuario_token->valido_ate = now()->addHours(7);
                $usuario_token->save();

                return response()->json([
                    'message' => 'Login realizado com sucesso',
                    'erro' => 'n',
                    'token' => $usuario_token->token,
                    'usuario_id' => $usuario->id,
                ], 200);

            } else {
                return response()->json(['message' => 'Usuario ou senha incorreto', 'erro' => 's'], 200);
            }
        } else {
            return response()->json(['message' => 'Email não encontrado', 'erro' => 's'], 200);
        }
    }

    public function logout(Request $request)
    {
        $request->validate([
            'usuario_id' => 'required',
            'token' => 'required',
        ]);
        $usuario = Usuario::where('id', $request->usuario_id)->first();
        if ($usuario) {
            $usuario_token = usuarioToken::where('usuario_id', $usuario->id)->where('token', $request->token)->first();
            if ($usuario_token) {
                $usuario_token->delete();

                return response()->json(['message' => 'Logout realizado com sucesso', 'erro' => 'n'], 200);
            } else {
                return response()->json(['message' => 'Token inválido', 'erro' => 's'], 200);
            }
        }
    }
}
