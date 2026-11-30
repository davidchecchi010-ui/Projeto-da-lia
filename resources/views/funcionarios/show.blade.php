@extends('layout.principal')

@section('title', 'Funcionário: '.$funcionario->nome)

@section('content')
    <div class="mx-auto" style="max-width: 760px;">
        <a class="text-decoration-none" href="{{ route('funcionario') }}">← Voltar aos funcionários</a>

        @if (session('status'))
            <div class="alert alert-success mt-3" role="status">{{ session('status') }}</div>
        @endif

        <section class="card border-0 shadow-sm mt-4">
            <div class="card-body p-4">
                <p class="text-success fw-semibold text-uppercase small mb-1">Detalhes do funcionário</p>
                <h1 class="h2 mb-4">{{ $funcionario->nome }}</h1>

                <dl class="row mb-4">
                    <dt class="col-sm-3">E-mail</dt>
                    <dd class="col-sm-9">{{ $funcionario->email }}</dd>

                    <dt class="col-sm-3">Telefone</dt>
                    <dd class="col-sm-9">{{ $funcionario->telefone }}</dd>

                    <dt class="col-sm-3">Cargo</dt>
                    <dd class="col-sm-9">{{ $funcionario->cargo }}</dd>
                </dl>

                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-primary" href="{{ route('funcionarios.edit', $funcionario) }}">Editar</a>
                    <form
                        action="{{ route('funcionarios.destroy', $funcionario) }}"
                        method="POST"
                        onsubmit="return confirm('Tem certeza de que deseja excluir este funcionário?')"
                    >
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger" type="submit">Excluir</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
