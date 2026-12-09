<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Refeit&oacute;rio SESI | Login e Produtos</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

 
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7f3;
            color: #24352b;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: -10px;
            z-index: -1;
            background:
                linear-gradient(rgba(255,255,255,.78), rgba(255,255,255,.88)),
                url("{{ asset('images/sesi-senai-marca.svg') }}")
                center / min(75vw, 850px) auto no-repeat;
            filter: blur(4px);
            opacity: .30;
            pointer-events: none;
        }

        

        .navbar {
            background: linear-gradient(110deg, #17472e, #245c3c);
            padding: 15px 0;
            box-shadow: 0 4px 18px rgba(0,0,0,.12);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white !important;
            font-size: 21px;
            font-weight: bold;
        }

        .navbar-brand img {
            width: 100px;
            height: 42px;
            object-fit: contain;
        }

        .navbar .nav-link {
            color: white !important;
            font-weight: 600;
            margin-left: 15px;
            transition: .3s;
        }

        .navbar .nav-link:hover {
            color: #f2d77c !important;
            transform: translateY(-2px);
        }

        .navbar-toggler {
            border-color: white;
        }

        .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }

       

        .login-container {
            min-height: calc(100vh - 115px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 20px;
        }

        .login-card {
            width: 100%;
            max-width: 720px;
            padding: 60px 85px;
            background: rgba(255,255,255,.95);
            border: 1px solid rgba(36,92,60,.12);
            border-radius: 24px;
            box-shadow: 0 20px 65px rgba(25,65,40,.13);
            transition: .35s ease;
            animation: aparecer .8s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 75px rgba(25,65,40,.19);
            border-color: #d8c477;
        }

        @keyframes aparecer {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-principal {
            width: 155px;
            height: 85px;
            object-fit: contain;
            display: block;
            margin: 0 auto 20px;
        }

        h1 {
            text-align: center;
            font-size: 34px;
            font-weight: 800;
            color: #245c3c;
            margin-bottom: 12px;
        }

        .linha-dourada {
            width: 65px;
            height: 4px;
            background: #d7bd63;
            border-radius: 10px;
            margin: 0 auto 28px;
        }

        .descricao {
            text-align: center;
            color: #78847a;
            font-size: 15px;
            margin-bottom: 38px;
            line-height: 1.6;
        }

        .form-label {
            color: #354b3b;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .input-group {
            margin-bottom: 24px;
        }

        .input-group-text {
            background: #f1f6f1;
            border: 1px solid #dce5dc;
            border-right: 0;
            color: #245c3c;
            border-radius: 10px 0 0 10px;
            padding: 0 17px;
        }

        .form-control {
            height: 53px;
            border: 1px solid #dce5dc;
            border-left: 0;
            border-radius: 0 10px 10px 0;
            font-size: 15px;
            box-shadow: none !important;
            transition: .25s;
        }

        .form-control:focus {
            border-color: #245c3c;
            background: #fffefa;
        }

        .input-group:focus-within .input-group-text {
            border-color: #245c3c;
            background: #eaf3eb;
        }

        .btn-senha {
            border: 1px solid #dce5dc;
            border-left: 0;
            background: #f1f6f1;
            color: #245c3c;
            padding: 0 15px;
            border-radius: 0 10px 10px 0;
        }

        .btn-senha:hover {
            background: #e4eee5;
        }

        .lembrar {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #69766c;
            font-size: 14px;
            cursor: pointer;
            margin-bottom: 28px;
        }

        .lembrar input {
            width: 17px;
            height: 17px;
            accent-color: #245c3c;
        }

        .btn-entrar {
            width: 100%;
            min-height: 55px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(110deg, #17472e, #28744a);
            color: white;
            font-size: 17px;
            font-weight: 700;
            transition: .3s ease;
        }

        .btn-entrar:hover {
            background: linear-gradient(110deg, #123b26, #1b5938);
            box-shadow: 0 10px 22px rgba(36,92,60,.25);
            transform: translateY(-3px);
        }

        .usuarios-box {
            margin-top: 24px;
        }

        .usuarios-titulo {
            display: block;
            color: #354b3b;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .usuarios-select {
            width: 100%;
            height: 53px;
            padding: 0 15px;
            border: 1px solid #dce5dc;
            border-radius: 10px;
            color: #354b3b;
            background: white;
        }

        .criar-conta {
            margin-top: 30px;
            text-align: center;
            color: #78847a;
            font-size: 14px;
        }

        .criar-conta a {
            color: #245c3c;
            font-weight: bold;
            text-decoration: none;
        }

        .criar-conta a:hover {
            color: #b49736;
            text-decoration: underline;
        }

        .login-alert {
            padding: 12px 15px;
            border-radius: 9px;
            background: #fff1f1;
            border: 1px solid #f0c9cd;
            color: #a8242e;
            font-size: 14px;
            margin-bottom: 18px;
        }

       

        .funcionarios-section {
            padding: 50px 20px 75px;
        }

        .funcionarios-container {
            max-width: 1400px;
            margin: auto;
        }

        .funcionarios-card {
            background: rgba(255,255,255,.97);
            border-radius: 22px;
            padding: 35px;
            box-shadow: 0 15px 45px rgba(25,65,40,.10);
            border: 1px solid #e5ebe5;
        }

        .func-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .func-header h2 {
            color: #245c3c;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .func-header p {
            color: #7b887e;
            margin: 0;
        }

        .btn-novo-funcionario {
            background: linear-gradient(110deg, #17472e, #28744a);
            border: none;
            color: white;
            padding: 13px 20px;
            border-radius: 10px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-novo-funcionario:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(36,92,60,.2);
            color: white;
        }

        .estatisticas {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 28px;
        }

        .estatistica-card {
            background: #f5f8f5;
            border: 1px solid #e3ebe3;
            border-radius: 15px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .estatistica-icone {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            background: #e3f0e5;
            color: #245c3c;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 23px;
        }

        .estatistica-card strong {
            display: block;
            color: #245c3c;
            font-size: 23px;
        }

        .estatistica-card span {
            color: #7b887e;
            font-size: 13px;
        }

        .pesquisa-funcionario {
            margin-bottom: 25px;
            max-width: 450px;
        }

        .pesquisa-funcionario .input-group {
            margin: 0;
        }

        .pesquisa-funcionario .input-group-text {
            border-right: 1px solid #dce5dc;
            border-radius: 10px 0 0 10px;
        }

        .pesquisa-funcionario .form-control {
            border-left: 1px solid #dce5dc;
        }

       

        .table-responsive {
            border-radius: 12px;
            border: 1px solid #e5ebe5;
        }

        .tabela-funcionarios {
            margin-bottom: 0;
            vertical-align: middle;
            min-width: 1100px;
        }

        .tabela-funcionarios thead {
            background: #eaf2eb;
        }

        .tabela-funcionarios thead th {
            color: #245c3c;
            font-size: 13px;
            font-weight: 800;
            padding: 17px 14px;
            white-space: nowrap;
        }

        .tabela-funcionarios tbody td {
            padding: 14px;
            font-size: 13px;
            color: #526256;
        }

        .tabela-funcionarios tbody tr:hover {
            background: #f8fbf8;
        }

        .foto-funcionario {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #e5efe5;
        }

        .nome-funcionario {
            color: #263d2d;
            font-weight: 700;
        }

        .badge-cargo {
            background: #e8f2e9;
            color: #245c3c;
            padding: 7px 10px;
            border-radius: 30px;
            font-weight: 700;
        }

        .badge-departamento {
            background: #f4f0df;
            color: #8a7131;
            padding: 7px 10px;
            border-radius: 30px;
            font-weight: 700;
        }

        .acoes {
            display: flex;
            gap: 7px;
        }

        .btn-acao {
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .2s;
            cursor: pointer;
        }

        .btn-visualizar {
            background: #e8f2e9;
            color: #245c3c;
        }

        .btn-editar {
            background: #fff4d9;
            color: #947321;
        }

        .btn-excluir {
            background: #fde8e8;
            color: #b43a3a;
        }

        .btn-acao:hover {
            transform: scale(1.08);
        }

        .sem-resultados {
            text-align: center;
            padding: 35px;
            color: #89958b;
        }

      

        .modal-content {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(110deg, #17472e, #28744a);
            color: white;
            padding: 22px 25px;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-body {
            padding: 28px;
        }

        .modal-body .form-control,
        .modal-body .form-select {
            height: 48px;
            border: 1px solid #dce5dc;
            border-radius: 9px;
        }

        .modal-body .form-control:focus,
        .modal-body .form-select:focus {
            border-color: #245c3c;
            box-shadow: 0 0 0 3px rgba(36,92,60,.10);
        }

        .campo-modal {
            margin-bottom: 18px;
        }

        .campo-modal label {
            font-weight: 700;
            color: #354b3b;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .preview-foto {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid #e5efe5;
            display: block;
            margin: 10px auto;
            background: #f1f6f1;
        }

        .upload-foto {
            text-align: center;
            margin-bottom: 20px;
        }

        .upload-foto input {
            max-width: 300px;
            margin: auto;
        }

        .btn-salvar {
            background: #245c3c;
            border: none;
            color: white;
            padding: 11px 22px;
            border-radius: 9px;
            font-weight: 700;
        }

        .btn-salvar:hover {
            background: #17472e;
            color: white;
        }

        .btn-cancelar {
            border: 1px solid #dce5dc;
            background: white;
            padding: 11px 22px;
            border-radius: 9px;
        }

    

        .footer {
            text-align: center;
            padding: 22px;
            color: #849087;
            font-size: 12px;
        }

        

        .swal2-popup {
            border-radius: 20px !important;
            font-family: Arial, Helvetica, sans-serif !important;
        }

        .swal2-title {
            color: #245c3c !important;
        }

        .swal2-confirm,
        .swal2-cancel {
            border-radius: 9px !important;
        }

        

        @media(max-width: 992px) {
            .estatisticas {
                grid-template-columns: repeat(2, 1fr);
            }

            .login-card {
                max-width: 650px;
            }
        }

        @media(max-width: 768px) {
            .login-card {
                max-width: 580px;
                padding: 45px 35px;
            }

            h1 {
                font-size: 29px;
            }

            .navbar-brand {
                font-size: 17px;
            }

            .funcionarios-card {
                padding: 22px;
            }

            .func-header {
                align-items: flex-start;
            }
        }

        @media(max-width: 480px) {
            .login-container {
                padding: 35px 15px;
            }

            .login-card {
                padding: 38px 23px;
                border-radius: 17px;
            }

            h1 {
                font-size: 26px;
            }

            .logo-principal {
                width: 125px;
            }

            body::before {
                background-size: 95vw auto;
            }

            .estatisticas {
                grid-template-columns: 1fr;
            }

            .funcionarios-section {
                padding: 30px 12px;
            }

            .funcionarios-card {
                padding: 17px;
            }

            .func-header h2 {
                font-size: 23px;
            }

            .btn-novo-funcionario {
                width: 100%;
            }

            .modal-body {
                padding: 18px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">

            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/sesi-marca.svg') }}" alt="SESI">
                <span>Refeitório SESI</span>
            </a>

            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menuNavbar"
                aria-controls="menuNavbar"
                aria-expanded="false"
                aria-label="Abrir menu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="menuNavbar">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">
                            <i class="bi bi-house-door"></i>
                            Início
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cadastro') }}">
                            <i class="bi bi-person-plus"></i>
                            Cadastro
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#funcionarios">
                            <i class="bi bi-people"></i>
                            Funcionários
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    

    <main class="login-container">

        <section class="login-card">

            <img class="logo-principal"
                src="{{ asset('images/sesi-marca.svg') }}"
                alt="Logo SESI">

            <h1>Bem-vindo!</h1>

            <div class="linha-dourada"></div>

            <p class="descricao">
                Faça login para acessar o sistema de gestão
                e organização do refeitório escolar SESI.
            </p>

            <form method="POST" action="{{ route('login.store') }}" id="formLogin">

                @csrf

                <label for="email" class="form-label">
                    E-mail
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>

                    <input type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="{{ old('email', $usuarioSelecionado->email ?? '') }}"
                        placeholder="Digite seu e-mail"
                        autocomplete="username"
                        required>

                </div>

                @error('email')
                    <div class="login-alert" role="alert">
                        {{ $message }}
                        <br>
                        Se ainda não tem cadastro,
                        <a href="{{ route('cadastro') }}">crie sua conta aqui.</a>
                    </div>
                @enderror

                <label for="telefone" class="form-label">
                    Telefone
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-telephone"></i>
                    </span>

                    <input type="tel"
                        class="form-control"
                        id="telefone"
                        name="telefone"
                        value="{{ old('telefone', $funcionarioSelecionado->telefone ?? '') }}"
                        placeholder="(15) 99999-9999"
                        autocomplete="tel"
                        maxlength="15">

                </div>

                <label for="cargo" class="form-label">
                    Cargo
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-person-badge"></i>
                    </span>

                    <select class="form-select"
                        id="cargo"
                        name="cargo">

                        @php
                            $cargoSelecionado = old('cargo', $funcionarioSelecionado->cargo ?? '');
                            $cargosDisponiveis = ['Aluno', 'Cozinheira', 'Funcionário', 'Administrador'];
                        @endphp

                        <option value="">Selecione seu cargo</option>
                        @if ($cargoSelecionado !== '' && ! in_array($cargoSelecionado, $cargosDisponiveis, true))
                            <option value="{{ $cargoSelecionado }}" selected>{{ $cargoSelecionado }}</option>
                        @endif
                        <option value="Aluno" @selected($cargoSelecionado === 'Aluno')>Aluno</option>
                        <option value="Cozinheira" @selected($cargoSelecionado === 'Cozinheira')>Cozinheira</option>
                        <option value="Funcionário" @selected($cargoSelecionado === 'Funcionário')>Funcionário</option>
                        <option value="Administrador" @selected($cargoSelecionado === 'Administrador')>Administrador</option>

                    </select>

                </div>

                <label for="senha" class="form-label">
                    Senha
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input type="password"
                        class="form-control"
                        id="senha"
                        name="senha"
                        placeholder="Digite sua senha"
                        autocomplete="current-password"
                        required>

                    <button class="btn-senha"
                        type="button"
                        id="mostrarSenha"
                        aria-label="Mostrar senha"
                        aria-pressed="false">

                        <i class="bi bi-eye" id="iconeSenha"></i>

                    </button>

                </div>

                @error('senha')
                    <div class="login-alert" role="alert">
                        {{ $message }}
                    </div>
                @enderror

                <label class="lembrar" for="lembrar">

                    <input type="checkbox"
                        id="lembrar"
                        name="lembrar"
                        value="1">

                    Lembrar de mim

                </label>

                <button type="submit" class="btn-entrar">

                    <i class="bi bi-box-arrow-in-right"></i>

                    Entrar no sistema

                </button>

            </form>

         

            <div class="usuarios-box">

                <label for="listaUsuarios" class="usuarios-titulo">

                    <i class="bi bi-people-fill"></i>

                    Usuários cadastrados

                </label>

                <select class="usuarios-select" id="listaUsuarios">

                    @if (isset($usuarioSelecionado))
                        <option value="{{ $usuarioSelecionado->nome }}" selected>
                            {{ $usuarioSelecionado->nome }}
                        </option>
                    @endif

                    <option value="">Selecione um usuário</option>

                    <option value="David Checchi">
                        David Checchi
                    </option>

                    <option value="Vinicius Tardelli">
                        Vinicius Tardelli
                    </option>

                    <option value="Gabriel Schitini">
                        Gabriel Schitini
                    </option>

                </select>

            </div>

            <p class="criar-conta">

                Ainda não tem uma conta?

                <a href="{{ route('cadastro') }}">
                    Criar conta gratuita
                </a>

            </p>

        </section>

    </main>



    <section class="container py-5" id="produtos">
        <style>
            .tabela-produtos th { white-space: nowrap; }
            .foto-produto { width: 52px; height: 52px; object-fit: cover; border-radius: 8px; }
            .badge-categoria { display: inline-block; padding: .35rem .65rem; border-radius: 999px; background: #e8f3eb; color: #245c3c; font-size: .85rem; }
        </style>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div>
                        <h2 class="h3 mb-1"><i class="bi bi-box-seam me-2"></i>Gest&atilde;o de Produtos</h2>
                        <p class="text-secondary mb-0">Cadastro, consulta e organiza&ccedil;&atilde;o dos produtos.</p>
                    </div>
                    <button type="button" class="btn btn-success" id="btnNovoProduto" data-bs-toggle="modal" data-bs-target="#modalProduto"><i class="bi bi-plus-lg me-1"></i>Adicionar produto</button>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-6 col-xl-3"><div class="border rounded p-3"><div class="text-secondary small">Produtos</div><strong class="fs-4" id="totalProdutos">0</strong></div></div>
                    <div class="col-6 col-xl-3"><div class="border rounded p-3"><div class="text-secondary small">Itens em estoque</div><strong class="fs-4" id="totalEstoque">0</strong></div></div>
                    <div class="col-6 col-xl-3"><div class="border rounded p-3"><div class="text-secondary small">Categorias</div><strong class="fs-4" id="totalCategorias">0</strong></div></div>
                    <div class="col-6 col-xl-3"><div class="border rounded p-3"><div class="text-secondary small">Valor em estoque</div><strong class="fs-5" id="valorEstoque">R$ 0,00</strong></div></div>
                </div>
                <div class="input-group mb-3"><span class="input-group-text"><i class="bi bi-search"></i></span><input type="search" class="form-control" id="pesquisarProduto" placeholder="Pesquisar produtos"></div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle tabela-produtos">
                        <thead class="table-light"><tr><th>Foto</th><th>Produto</th><th>Categoria</th><th>Descri&ccedil;&atilde;o</th><th>Pre&ccedil;o</th><th>Estoque</th><th>Fornecedor</th><th>Data</th><th>A??es</th></tr></thead>
                        <tbody id="tabelaProdutos">
                            <tr><td><img class="foto-produto" src="https://placehold.co/150x150?text=Arroz" alt="Arroz"></td><td class="nome-produto">Arroz tipo 1</td><td><span class="badge-categoria">Gr&atilde;os</span></td><td>Pacote de arroz tipo 1, 5 kg</td><td>R$ 28,90</td><td>40</td><td>Distribuidora Central</td><td>01/12/2026</td><td><div class="d-flex gap-1"><button type="button" class="btn btn-sm btn-outline-secondary" data-acao="visualizar" title="Visualizar"><i class="bi bi-eye"></i></button><button type="button" class="btn btn-sm btn-outline-primary" data-acao="editar" title="Editar"><i class="bi bi-pencil"></i></button><button type="button" class="btn btn-sm btn-outline-danger" data-acao="excluir" title="Excluir"><i class="bi bi-trash"></i></button></div></td></tr>
                            <tr><td><img class="foto-produto" src="https://placehold.co/150x150?text=Feijao" alt="Feij&atilde;o"></td><td class="nome-produto">Feij&atilde;o carioca</td><td><span class="badge-categoria">Gr&atilde;os</span></td><td>Pacote de feij?o carioca, 1 kg</td><td>R$ 8,50</td><td>65</td><td>Mercado S&atilde;o Jos&eacute;</td><td>28/11/2026</td><td><div class="d-flex gap-1"><button type="button" class="btn btn-sm btn-outline-secondary" data-acao="visualizar" title="Visualizar"><i class="bi bi-eye"></i></button><button type="button" class="btn btn-sm btn-outline-primary" data-acao="editar" title="Editar"><i class="bi bi-pencil"></i></button><button type="button" class="btn btn-sm btn-outline-danger" data-acao="excluir" title="Excluir"><i class="bi bi-trash"></i></button></div></td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="text-center text-secondary py-4 d-none" id="semResultados">Nenhum produto encontrado.</div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="modalProduto" tabindex="-1" aria-labelledby="tituloModal" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h2 class="modal-title fs-5" id="tituloModal"><i class="bi bi-box-seam"></i> Cadastrar produto</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
        <div class="modal-body"><form id="formProduto">
            <input type="hidden" id="indiceProduto">
            <div class="mb-3"><label for="fotoProduto" class="form-label">Foto do produto</label><input type="file" class="form-control" id="fotoProduto" accept="image/*"><img id="previewFoto" class="foto-produto mt-2" src="https://placehold.co/150x150?text=Produto" alt="Pr&eacute;via da foto"></div>
            <div class="row g-3">
                <div class="col-md-6"><label for="nomeProduto" class="form-label">Nome</label><input class="form-control" id="nomeProduto" required maxlength="120"></div>
                <div class="col-md-6"><label for="categoriaProduto" class="form-label">Categoria</label><input class="form-control" id="categoriaProduto" required maxlength="80"></div>
                <div class="col-12"><label for="descricaoProduto" class="form-label">Descri&ccedil;&atilde;o</label><textarea class="form-control" id="descricaoProduto" rows="2" required maxlength="500"></textarea></div>
                <div class="col-md-6"><label for="precoProduto" class="form-label">Pre&ccedil;o (R$)</label><input type="number" class="form-control" id="precoProduto" min="0" step="0.01" required></div>
                <div class="col-md-6"><label for="estoqueProduto" class="form-label">Estoque</label><input type="number" class="form-control" id="estoqueProduto" min="0" step="1" required></div>
                <div class="col-md-6"><label for="fornecedorProduto" class="form-label">Fornecedor</label><input class="form-control" id="fornecedorProduto" required maxlength="120"></div>
                <div class="col-md-6"><label for="dataProduto" class="form-label">Data</label><input type="date" class="form-control" id="dataProduto" required></div>
            </div>
        </form></div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button><button type="button" class="btn btn-success" id="btnSalvarProduto">Salvar produto</button></div>
    </div></div></div>

    <div class="modal fade" id="modalVisualizarProduto" tabindex="-1" aria-labelledby="visualizarNome" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h2 class="modal-title fs-5">Detalhes do produto</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
        <div class="modal-body"><img id="visualizarFoto" class="foto-produto mb-3" src="" alt="Foto do produto"><h3 class="h5" id="visualizarNome"></h3><p><strong>Categoria:</strong> <span id="visualizarCategoria"></span></p><p><strong>Descri&ccedil;&atilde;o:</strong> <span id="visualizarDescricao"></span></p><p><strong>Pre&ccedil;o:</strong> <span id="visualizarPreco"></span></p><p><strong>Estoque:</strong> <span id="visualizarEstoque"></span></p><p><strong>Fornecedor:</strong> <span id="visualizarFornecedor"></span></p><p class="mb-0"><strong>Data:</strong> <span id="visualizarData"></span></p></div>
    </div></div></div>

    <footer class="footer">

        Sistema de Gestão e Melhoria do Refeitório Escolar

        <br>

        SESI • Alimentação, organização e qualidade

    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



    <script>
    $(document).ready(function () {

        if (typeof Swal === "undefined") {
            console.warn("SweetAlert2 não carregou. Os alertas serão exibidos pelo alerta padrão do navegador.");
        }

        const alerta = (typeof Swal !== "undefined") ? Swal.mixin({
            confirmButtonColor: "#245c3c",
            cancelButtonColor: "#b43a3a",
            background: "#ffffff",
            color: "#24352b",
            buttonsStyling: true
        }) : {
            fire: function (opcoes) {
                const texto = (opcoes.title || "") + (opcoes.text ? "\n\n" + opcoes.text : "");
                if (opcoes.showCancelButton) {
                    return Promise.resolve({ isConfirmed: window.confirm(texto) });
                }
                window.alert(texto);
                return Promise.resolve({ isConfirmed: true });
            }
        };

        function sucesso(titulo, mensagem = "") {

            alerta.fire({

                icon: "success",

                title: titulo,

                text: mensagem,

                timer: 2200,

                timerProgressBar: true,

                showConfirmButton: false

            });

        }

        function erro(titulo, mensagem = "") {

            alerta.fire({

                icon: "error",

                title: titulo,

                text: mensagem,

                confirmButtonText: "Entendi"

            });

        }

        function aviso(titulo, mensagem = "") {

            alerta.fire({

                icon: "warning",

                title: titulo,

                text: mensagem,

                confirmButtonText: "OK"

            });

        }

        function confirmar(titulo, mensagem, textoBotao = "Confirmar") {

            return alerta.fire({

                icon: "warning",

                title: titulo,

                text: mensagem,

                showCancelButton: true,

                confirmButtonText: textoBotao,

                cancelButtonText: "Cancelar",

                reverseButtons: true,

                focusCancel: true

            });

        }

        $("#mostrarSenha").on("click", function () {

            const campoSenha = $("#senha");

            const senhaVisivel =
                campoSenha.attr("type") === "password";

            campoSenha.attr(
                "type",
                senhaVisivel ? "text" : "password"
            );

            $("#iconeSenha").attr(
                "class",
                senhaVisivel
                    ? "bi bi-eye-slash"
                    : "bi bi-eye"
            );

            $(this).attr(
                "aria-pressed",
                senhaVisivel ? "true" : "false"
            );

            $(this).attr(
                "aria-label",
                senhaVisivel ? "Ocultar senha" : "Mostrar senha"
            );

        });

        $("#listaUsuarios").on("change", function () {

            const nome = $(this).val();

            if (nome !== "") {

                const email = nome.toLowerCase()
                    .normalize("NFD")
                    .replace(/[\u0300-\u036f]/g, "")
                    .replace(/\s+/g, ".") + "@exemplo.com";

                $("#email").val(email);

            }

        });

        $("#formLogin").on("submit", function (event) {

            const email = $("#email").val().trim();

            const senha = $("#senha").val();

            if (email === "" || senha === "") {

                event.preventDefault();

                aviso(
                    "Campos obrigatórios!",
                    "Digite seu e-mail e sua senha para entrar."
                );

            }

        });

        $("#telefone").on("input", function () {

            let telefone = $(this).val().replace(/\D/g, "");

            telefone = telefone.substring(0, 11);

            if (telefone.length <= 10) {

                telefone = telefone.replace(
                    /^(\d{2})(\d)/,
                    "($1) $2"
                );

                telefone = telefone.replace(
                    /(\d{4})(\d)/,
                    "$1-$2"
                );

            } else {

                telefone = telefone.replace(
                    /^(\d{2})(\d)/,
                    "($1) $2"
                );

                telefone = telefone.replace(
                    /(\d{5})(\d)/,
                    "$1-$2"
                );

            }

            $(this).val(telefone);

        });

        // Alertas de retorno do Laravel (cadastro/login)
        @if(session('success'))
            sucesso(@json(session('success')));
        @endif

        @if(session('error'))
            erro(@json(session('error')));
        @endif

        @if($errors->any())
            aviso(
                "Verifique os dados!",
                @json($errors->first())
            );
        @endif

    });</script>
    @vite('resources/js/tabela.js')

</body>
</html>
