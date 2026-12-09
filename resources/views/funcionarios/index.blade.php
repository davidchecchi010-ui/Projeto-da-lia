@extends('layout.principal')

@section('title', 'Funcionários')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <p class="text-success fw-semibold text-uppercase small mb-1">Administração</p>
            <h1 class="mb-1">Funcionários</h1>
            <p class="text-secondary mb-0">Cadastre, consulte, altere ou exclua os dados da equipe.</p>
        </div>
        <a class="btn btn-success" href="{{ route('funcionarios.create') }}"><i class="bi bi-person-plus me-1"></i>Cadastrar funcionário</a>
    </div>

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
                            <th scope="col">Foto</th>
                            <th scope="col">Nome</th>
                            <th scope="col">E-mail</th>
                            <th scope="col">CPF</th>
                            <th scope="col">Telefone</th>
                            <th scope="col">Cargo</th>
                            <th scope="col">Departamento</th>
                            <th scope="col">Salário</th>
                            <th scope="col">Admissão</th>
                            <th scope="col" class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($funcionarios as $funcionario)
                            <tr>
                                <td>
                                    @if ($funcionario->foto)
                                        <img src="{{ asset('storage/'.$funcionario->foto) }}" alt="Foto de {{ $funcionario->nome }}" class="rounded-circle" width="48" height="48" style="object-fit:cover">
                                    @else
                                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-success" role="img" aria-label="Sem foto cadastrada" style="width:48px;height:48px"><i class="bi bi-person fs-4"></i></span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $funcionario->nome }}</td>
                                <td>{{ $funcionario->email }}</td>
                                <td>{{ $funcionario->cpf ?: '—' }}</td>
                                <td>{{ $funcionario->telefone }}</td>
                                <td>{{ $funcionario->cargo }}</td>
                                <td>{{ $funcionario->departamento ?: '—' }}</td>
                                <td>{{ $funcionario->salario !== null ? 'R$ '.number_format((float) $funcionario->salario, 2, ',', '.') : '—' }}</td>
                                <td>{{ $funcionario->data_admissao?->format('d/m/Y') ?? '—' }}</td>
                                <td class="text-end text-nowrap">
                                    <a class="btn btn-sm btn-outline-success" href="{{ route('funcionarios.show', $funcionario) }}" aria-label="Visualizar {{ $funcionario->nome }}">Visualizar</a>
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('funcionarios.edit', $funcionario) }}" aria-label="Editar {{ $funcionario->nome }}">Editar</a>
                                    <form class="d-inline js-delete-form" action="{{ route('funcionarios.destroy', $funcionario) }}" method="POST" data-nome="{{ $funcionario->nome }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Excluir {{ $funcionario->nome }}">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-body border-top">{{ $funcionarios->links('pagination::bootstrap-5') }}</div>
        @endif
    </section>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if (session('status'))
            Swal.fire({ icon: 'success', title: 'Concluído', text: @json(session('status')) });
        @endif
        @if ($errors->any())
            Swal.fire({ icon: 'error', title: 'Verifique os dados', text: @json($errors->first()) });
        @endif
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
