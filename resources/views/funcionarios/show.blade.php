@extends('layout.principal')

@section('title', 'Funcionário: '.$funcionario->nome)

@section('content')
    <div class="mx-auto" style="max-width: 760px">
        <a class="text-decoration-none" href="{{ route('funcionarios.index') }}">&larr; Voltar aos funcionários</a>

        <section class="card border-0 shadow-sm mt-4">
            <div class="card-body p-4 p-md-5">
                <p class="text-success fw-semibold text-uppercase small mb-1">Detalhes do funcionário</p>
                @if ($funcionario->foto)
                    <img src="{{ asset('storage/'.$funcionario->foto) }}" alt="Foto de {{ $funcionario->nome }}" class="rounded-circle mb-3" width="112" height="112" style="object-fit:cover">
                @else
                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-light text-success mb-3" role="img" aria-label="Sem foto cadastrada" style="width:112px;height:112px"><i class="bi bi-person fs-1"></i></div>
                @endif
                <h1 class="h2 mb-4">{{ $funcionario->nome }}</h1>
                <dl class="row mb-4">
                    <dt class="col-sm-3">E-mail</dt><dd class="col-sm-9">{{ $funcionario->email }}</dd>
                    <dt class="col-sm-3">CPF</dt><dd class="col-sm-9">{{ $funcionario->cpf ?: '—' }}</dd>
                    <dt class="col-sm-3">Telefone</dt><dd class="col-sm-9">{{ $funcionario->telefone }}</dd>
                    <dt class="col-sm-3">Cargo</dt><dd class="col-sm-9">{{ $funcionario->cargo }}</dd>
                    <dt class="col-sm-3">Departamento</dt><dd class="col-sm-9">{{ $funcionario->departamento ?: '—' }}</dd>
                    <dt class="col-sm-3">Salário</dt><dd class="col-sm-9">{{ $funcionario->salario !== null ? 'R$ '.number_format((float) $funcionario->salario, 2, ',', '.') : '—' }}</dd>
                    <dt class="col-sm-3">Data de admissão</dt><dd class="col-sm-9">{{ $funcionario->data_admissao?->format('d/m/Y') ?? '—' }}</dd>
                </dl>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-primary" href="{{ route('funcionarios.edit', $funcionario) }}">Editar</a>
                    <form class="js-delete-form" data-nome="{{ $funcionario->nome }}" action="{{ route('funcionarios.destroy', $funcionario) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger" type="submit">Excluir</button>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $('.js-delete-form').on('submit', async function (event) {
                event.preventDefault();
                const form = $(this);
                const result = await Swal.fire({
                    icon: 'warning',
                    title: 'Excluir funcionário?',
                    text: `O cadastro de ${form.data('nome')} será removido.`,
                    showCancelButton: true,
                    confirmButtonText: 'Sim, excluir',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#b02a37',
                });
                if (result.isConfirmed) {
                    form[0].submit();
                }
        });
    </script>
@endsection
