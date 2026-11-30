@extends('layouts.app')

@section('title', 'Cadastro de funcionário')

@section('content')
    @vite('resources/js/cadastro_funcionario.js')

    <div class="row justify-content-center py-3 py-lg-4">
        <div class="col-12 col-lg-9 col-xl-8">
            <section class="card border-0 border-top border-4 border-danger rounded-4 shadow-lg">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-4">
                        <h1 class="h2 fw-bold mb-2">Cadastro de funcionário</h1>
                        <p class="text-secondary mb-0">Preencha os dados para cadastrar um funcionário.</p>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="nome" class="form-label fw-semibold">Nome</label>
                            <input type="text" class="form-control" id="nome" name="nome" autocomplete="organization">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" id="email" name="email" autocomplete="email">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="telefone" class="form-label fw-semibold">Telefone</label>
                            <input type="tel" class="form-control" id="telefone" name="telefone" autocomplete="tel">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="cargo" class="form-label fw-semibold">Cargo</label>
                            <input type="text" class="form-control" id="cargo" name="cargo" autocomplete="organization">
                        </div>

                        <div class="col-12">
                            <label for="usuario" class="form-label fw-semibold">Usuário</label>
                            <select class="form-select" id="usuario" name="usuario">
                                @foreach ($usuarios as $usuario)
                                    <option value="{{ $usuario->id }}">{{ $usuario->nome }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 pt-2">
                            <button type="button" id="cadastrar" class="btn btn-danger px-4">Cadastrar funcionário</button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection

