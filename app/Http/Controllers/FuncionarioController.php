<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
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
        $dados = $this->dadosValidados($request);
        $this->salvarFoto($dados, $request);
        Funcionario::create($dados);

        return redirect()
            ->route('funcionarios.index')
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
        $dados = $this->dadosValidados($request, $funcionario);
        $fotoAnterior = $funcionario->foto;
        $this->salvarFoto($dados, $request);
        $funcionario->update($dados);

        if ($fotoAnterior && $fotoAnterior !== $funcionario->foto) {
            Storage::disk('public')->delete($fotoAnterior);
        }

        return redirect()
            ->route('funcionarios.index')
            ->with('status', 'Funcionário atualizado com sucesso.');
    }

    public function destroy(Funcionario $funcionario): RedirectResponse
    {
        $foto = $funcionario->foto;
        $funcionario->delete();

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()
            ->route('funcionarios.index')
            ->with('status', 'Funcionário excluído com sucesso.');
    }

    /**
     * @return array{nome: string, email: string, telefone: string, cargo: string, cpf: ?string, departamento: ?string, salario: ?string, data_admissao: ?string, foto?: mixed}
     */
    private function dadosValidados(Request $request, ?Funcionario $funcionario = null): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('funcionario', 'email')->ignore($funcionario)],
            'telefone' => ['required', 'string', 'max:20'],
            'cargo' => ['required', 'string', 'max:100'],
            'cpf' => ['nullable', 'string', 'max:14', Rule::unique('funcionario', 'cpf')->ignore($funcionario)],
            'departamento' => ['nullable', 'string', 'max:100'],
            'salario' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'data_admissao' => ['nullable', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $dados
     */
    private function salvarFoto(array &$dados, Request $request): void
    {
        unset($dados['foto']);

        if ($request->hasFile('foto')) {
            $dados['foto'] = $request->file('foto')->store('funcionarios', 'public');
        }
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
