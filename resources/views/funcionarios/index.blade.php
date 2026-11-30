@extends('layout.principal')

@section('title', 'Funcionários')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <p class="text-success fw-semibold text-uppercase small mb-1">Administração</p>
            <h1 class="mb-1">Funcionários</h1>
            <p class="text-secondary mb-0">Cadastre e gerencie os dados da equipe.</p>
        </div>
        <a class="btn btn-success" href="{{ route('funcionarios.create') }}">Cadastrar funcionário</a>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <section class="card border-0 shadow-sm">
        @if ($funcionarios->isEmpty())
            <div class="card-body p-4 text-center">
                <h2 class="h5">Ainda não há funcionários cadastrados</h2>
                <p class="text-secondary mb-3">Adicione o primeiro funcionário para começar.</p>
                <a class="btn btn-success" href="{{ route('funcionarios.create') }}">Cadastrar funcionário</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Nome</th>
                            <th scope="col">E-mail</th>
                            <th scope="col">Telefone</th>
                            <th scope="col">Cargo</th>
                            <th scope="col"><span class="visually-hidden">Ações</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($funcionarios as $funcionario)
                            <tr>
                                <td class="fw-semibold">{{ $funcionario->nome }}</td>
                                <td>{{ $funcionario->email }}</td>
                                <td>{{ $funcionario->telefone }}</td>
                                <td>{{ $funcionario->cargo }}</td>
                                <td class="text-end text-nowrap">
                                    <a class="btn btn-sm btn-outline-success" href="{{ route('funcionarios.show', $funcionario) }}">Visualizar</a>
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('funcionarios.edit', $funcionario) }}">Editar</a>
                                    <form
                                        class="d-inline"
                                        action="{{ route('funcionarios.destroy', $funcionario) }}"
                                        method="POST"
                                        onsubmit="return confirm('Tem certeza de que deseja excluir este funcionário?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-body border-top">
                {{ $funcionarios->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </section>
@endsection
