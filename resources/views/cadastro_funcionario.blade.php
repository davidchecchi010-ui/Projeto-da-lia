@extends('layout.principal')

@section('title', $funcionario->exists ? 'Editar funcionário' : 'Cadastrar funcionário')

@section('content')
    <div class="mx-auto" style="max-width: 760px">
        <a href="{{ route('funcionarios.index') }}" class="text-decoration-none">&larr; Voltar aos funcionários</a>

        <section class="card border-0 shadow-sm mt-4">
            <div class="card-body p-4 p-md-5">
                <h1 class="h2 fw-bold mb-2">{{ $funcionario->exists ? 'Editar funcionário' : 'Cadastrar funcionário' }}</h1>
                <p class="text-secondary mb-4">Preencha os dados do colaborador.</p>

                <form action="{{ $funcionario->exists ? route('funcionarios.update', $funcionario) : route('funcionarios.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if ($funcionario->exists)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="nome" class="form-label fw-semibold">Nome</label>
                        <input id="nome" name="nome" class="form-control @error('nome') is-invalid @enderror" value="{{ old('nome', $funcionario->nome) }}" maxlength="120" required autofocus>
                        @error('nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">E-mail</label>
                        <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $funcionario->email) }}" maxlength="255" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="telefone" class="form-label fw-semibold">Telefone</label>
                        <input id="telefone" name="telefone" type="tel" class="form-control @error('telefone') is-invalid @enderror" value="{{ old('telefone', $funcionario->telefone) }}" maxlength="20" required>
                        @error('telefone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="cargo" class="form-label fw-semibold">Cargo</label>
                        <input id="cargo" name="cargo" class="form-control @error('cargo') is-invalid @enderror" value="{{ old('cargo', $funcionario->cargo) }}" maxlength="100" required>
                        @error('cargo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="cpf" class="form-label fw-semibold">CPF</label>
                        <input id="cpf" name="cpf" class="form-control @error('cpf') is-invalid @enderror" value="{{ old('cpf', $funcionario->cpf) }}" maxlength="14" placeholder="000.000.000-00">
                        @error('cpf')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="departamento" class="form-label fw-semibold">Departamento</label>
                        <input id="departamento" name="departamento" class="form-control @error('departamento') is-invalid @enderror" value="{{ old('departamento', $funcionario->departamento) }}" maxlength="100">
                        @error('departamento')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="salario" class="form-label fw-semibold">Salário mensal (R$)</label>
                        <input id="salario" name="salario" type="number" step="0.01" min="0" class="form-control @error('salario') is-invalid @enderror" value="{{ old('salario', $funcionario->salario) }}">
                        @error('salario')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="data_admissao" class="form-label fw-semibold">Data de admissão</label>
                        <input id="data_admissao" name="data_admissao" type="date" class="form-control @error('data_admissao') is-invalid @enderror" value="{{ old('data_admissao', $funcionario->data_admissao?->format('Y-m-d')) }}">
                        @error('data_admissao')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="foto" class="form-label fw-semibold">Foto do funcionário</label>
                        @if ($funcionario->foto)
                            <div class="mb-2"><img src="{{ asset('storage/'.$funcionario->foto) }}" alt="Foto atual de {{ $funcionario->nome }}" class="rounded-circle" width="88" height="88" style="object-fit:cover"></div>
                        @endif
                        <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('foto') is-invalid @enderror">
                        <div class="form-text">JPG, PNG ou WebP; até 2 MB. Deixe vazio para manter a foto atual.</div>
                        @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-success">{{ $funcionario->exists ? 'Salvar alterações' : 'Cadastrar funcionário' }}</button>
                    <a href="{{ route('funcionarios.index') }}" class="btn btn-outline-secondary ms-2">Cancelar</a>
                </form>
            </div>
        </section>
    </div>
@endsection
