<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FuncionarioController extends Controller
{
    public function index(): View
    {
        return view('funcionarios.index', [
            'funcionarios' => Funcionario::query()
                ->orderBy('nome')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('cadastro_funcionario', [
            'funcionario' => new Funcionario,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $funcionario = Funcionario::create($this->dadosValidados($request));

        return redirect()
            ->route('funcionarios.show', $funcionario)
            ->with('status', 'Funcionário cadastrado com sucesso.');
    }

    public function show(Funcionario $funcionario): View
    {
        return view('funcionarios.show', [
            'funcionario' => $funcionario,
        ]);
    }

    public function edit(Funcionario $funcionario): View
    {
        return view('cadastro_funcionario', [
            'funcionario' => $funcionario,
        ]);
    }

    public function update(Request $request, Funcionario $funcionario): RedirectResponse
    {
        $funcionario->update($this->dadosValidados($request));

        return redirect()
            ->route('funcionarios.show', $funcionario)
            ->with('status', 'Funcionário atualizado com sucesso.');
    }

    public function destroy(Funcionario $funcionario): RedirectResponse
    {
        $funcionario->delete();

        return redirect()
            ->route('funcionario')
            ->with('status', 'Funcionário excluído com sucesso.');
    }

    /**
     * @return array{nome: string, email: string, telefone: string, cargo: string}
     */
    private function dadosValidados(Request $request): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'telefone' => ['required', 'string', 'max:20'],
            'cargo' => ['required', 'string', 'max:100'],
        ]);
    }

    public function salvar_funcionario(Request $request)
    {
        $funcionario = Funcionario::create($this->dadosValidados($request));

        return response()->json([
            'message' => 'Funcionário cadastrado com sucesso!',
            'funcionario' => $funcionario,
            'erro' => 'n',
        ]);
    }

    public function ver_funcionario(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ]);
        $funcionario = Funcionario::find($request->id);
        if ($funcionario) {
            return response()->json(['funcionario' => $funcionario, 'erro' => 'n'], 200);
        } else {
            return response()->json(['message' => 'Funcionário não encontrado', 'erro' => 's'], 200);
        }
    }

    public function listar_funcionarios(): JsonResponse
    {
        return response()->json([
            'funcionarios' => Funcionario::all(),
            'erro' => 'n',
        ]);
    }

    public function alterar_funcionario(Request $request)
    {
        $dados = $this->dadosValidados($request);
        $funcionario = Funcionario::findOrFail($request->validate([
            'id' => ['required', 'integer'],
        ])['id']);
        $funcionario->update($dados);

        return response()->json([
            'message' => 'Funcionário atualizado com sucesso',
            'funcionario' => $funcionario,
            'erro' => 'n',
        ]);
    }

    public function deletar_funcionario(Request $request)
    {
        $id = $request->validate([
            'id' => ['required', 'integer'],
        ])['id'];
        $funcionario = Funcionario::findOrFail($id);
        $funcionario->delete();

        return response()->json([
            'message' => 'Funcionário deletado com sucesso',
            'erro' => 'n',
        ]);
    }
}
