<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Refeitório SESI | Login e Funcionários</title>

    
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
                        value="{{ old('email') }}"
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
                        value="{{ old('telefone') }}"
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

                        <option value="">Selecione seu cargo</option>
                        <option value="Aluno">Aluno</option>
                        <option value="Cozinheira">Cozinheira</option>
                        <option value="Funcionário">Funcionário</option>
                        <option value="Administrador">Administrador</option>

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



    <section class="funcionarios-section" id="funcionarios">

        <div class="funcionarios-container">

            <div class="funcionarios-card">

                <div class="func-header">

                    <div>

                        <h2>
                            <i class="bi bi-people-fill"></i>
                            Gestão de Funcionários
                        </h2>

                        <p>
                            Cadastro, consulta e organização dos colaboradores.
                        </p>

                    </div>

                    <button type="button"
                        class="btn-novo-funcionario"
                        data-bs-toggle="modal"
                        data-bs-target="#modalFuncionario"
                        id="btnNovoFuncionario">

                        <i class="bi bi-person-plus-fill"></i>

                        Adicionar funcionário

                    </button>

                </div>

            

                <div class="estatisticas">

                    <div class="estatistica-card">

                        <div class="estatistica-icone">
                            <i class="bi bi-people-fill"></i>
                        </div>

                        <div>
                            <strong id="totalFuncionarios">0</strong>
                            <span>Total de funcionários</span>
                        </div>

                    </div>

                    <div class="estatistica-card">

                        <div class="estatistica-icone">
                            <i class="bi bi-person-check"></i>
                        </div>

                        <div>
                            <strong id="totalCozinha">0</strong>
                            <span>Equipe da cozinha</span>
                        </div>

                    </div>

                    <div class="estatistica-card">

                        <div class="estatistica-icone">
                            <i class="bi bi-building"></i>
                        </div>

                        <div>
                            <strong id="totalDepartamentos">0</strong>
                            <span>Departamentos</span>
                        </div>

                    </div>

                    <div class="estatistica-card">

                        <div class="estatistica-icone">
                            <i class="bi bi-calendar-check"></i>
                        </div>

                        <div>
                            <strong id="totalAdmissoes">0</strong>
                            <span>Admissões cadastradas</span>
                        </div>

                    </div>

                </div>

                <!-- PESQUISA -->

                <div class="pesquisa-funcionario">

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                            class="form-control"
                            id="pesquisarFuncionario"
                            placeholder="Pesquisar por nome, CPF, cargo ou departamento">

                    </div>

                </div>

          

                <div class="table-responsive">

                    <table class="table tabela-funcionarios">

                        <thead>

                            <tr>
                                <th>Foto</th>
                                <th>Nome</th>
                                <th>E-mail</th>
                                <th>CPF</th>
                                <th>Cargo</th>
                                <th>Salário</th>
                                <th>Departamento</th>
                                <th>Data de admissão</th>
                                <th>Ações</th>
                            </tr>

                        </thead>

                        <tbody id="tabelaFuncionarios">

                           

                            <tr>

                                <td>
                                    <img class="foto-funcionario"
                                        src="https://img.band.com.br/image/2026/11/neymar.jpg"
                                        alt="Foto de funcionário">
                                </td>

                                <td class="nome-funcionario">
                                    David Checchi
                                </td>

                                <td>
                                    david.checchi@exemplo.com
                                </td>

                                <td>
                                    123.456.789-00
                                </td>

                                <td>
                                    <span class="badge-cargo">
                                        Cozinheiro
                                    </span>
                                </td>

                                <td>
                                    R$ 1.900,00
                                </td>

                                <td>
                                    <span class="badge-departamento">
                                        Cozinha
                                    </span>
                                </td>

                                <td>
                                    10/02/2026
                                </td>

                                <td>

                                    <div class="acoes">

                                        <button type="button"
                                            class="btn-acao btn-visualizar"
                                            data-acao="visualizar"
                                            title="Visualizar">

                                            <i class="bi bi-eye"></i>

                                        </button>

                                        <button type="button"
                                            class="btn-acao btn-editar"
                                            data-acao="editar"
                                            title="Editar">

                                            <i class="bi bi-pencil"></i>

                                        </button>

                                        <button type="button"
                                            class="btn-acao btn-excluir"
                                            data-acao="excluir"
                                            title="Excluir">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                            

                            <tr>

                                <td>
                                    <img class="foto-funcionario"
                                        src="https://i.pravatar.cc/150?img=12"
                                        alt="Foto de funcionário">
                                </td>

                                <td class="nome-funcionario">
                                    Carlos Henrique Lima
                                </td>

                                <td>
                                    carlos.lima@gmail.com
                                </td>

                                <td>
                                    987.654.321-00
                                </td>

                                <td>
                                    <span class="badge-cargo">
                                        Nutricionista
                                    </span>
                                </td>

                                <td>
                                    R$ 2.500,00
                                </td>

                                <td>
                                    <span class="badge-departamento">
                                        Nutrição
                                    </span>
                                </td>

                                <td>
                                    15/05/2026
                                </td>

                                <td>

                                    <div class="acoes">

                                        <button type="button"
                                            class="btn-acao btn-visualizar"
                                            data-acao="visualizar"
                                            title="Visualizar">

                                            <i class="bi bi-eye"></i>

                                        </button>

                                        <button type="button"
                                            class="btn-acao btn-editar"
                                            data-acao="editar"
                                            title="Editar">

                                            <i class="bi bi-pencil"></i>

                                        </button>

                                        <button type="button"
                                            class="btn-acao btn-excluir"
                                            data-acao="excluir"
                                            title="Excluir">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                      

                            <tr>

                                <td>
                                    <img class="foto-funcionario"
                                        src="https://i.pravatar.cc/150?img=32"
                                        alt="Foto de funcionária">
                                </td>

                                <td class="nome-funcionario">
                                    Lia
                                </td>

                                <td>
                                    lia.souza@gmail.com
                                </td>

                                <td>
                                    456.789.123-00
                                </td>

                                <td>
                                    <span class="badge-cargo">
                                        Chefe da cozinha
                                    </span>
                                </td>

                                <td>
                                    R$ 3.000,00
                                </td>

                                <td>
                                    <span class="badge-departamento">
                                        Cozinha
                                    </span>
                                </td>

                                <td>
                                    08/01/2026
                                </td>

                                <td>

                                    <div class="acoes">

                                        <button type="button"
                                            class="btn-acao btn-visualizar"
                                            data-acao="visualizar"
                                            title="Visualizar">

                                            <i class="bi bi-eye"></i>

                                        </button>

                                        <button type="button"
                                            class="btn-acao btn-editar"
                                            data-acao="editar"
                                            title="Editar">

                                            <i class="bi bi-pencil"></i>

                                        </button>

                                        <button type="button"
                                            class="btn-acao btn-excluir"
                                            data-acao="excluir"
                                            title="Excluir">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                         

                            <tr>

                                <td>
                                    <img class="foto-funcionario"
                                        src="https://i.pravatar.cc/150?img=68"
                                        alt="Foto de funcionário">
                                </td>

                                <td class="nome-funcionario">
                                    Roberto Mendes
                                </td>

                                <td>
                                    roberto.mendes@exemplo.com
                                </td>

                                <td>
                                    321.654.987-00
                                </td>

                                <td>
                                    <span class="badge-cargo">
                                        Estoquista
                                    </span>
                                </td>

                                <td>
                                    R$ 2.200,00
                                </td>

                                <td>
                                    <span class="badge-departamento">
                                        Estoque
                                    </span>
                                </td>

                                <td>
                                    20/08/2026
                                </td>

                                <td>

                                    <div class="acoes">

                                        <button type="button"
                                            class="btn-acao btn-visualizar"
                                            data-acao="visualizar"
                                            title="Visualizar">

                                            <i class="bi bi-eye"></i>

                                        </button>

                                        <button type="button"
                                            class="btn-acao btn-editar"
                                            data-acao="editar"
                                            title="Editar">

                                            <i class="bi bi-pencil"></i>

                                        </button>

                                        <button type="button"
                                            class="btn-acao btn-excluir"
                                            data-acao="excluir"
                                            title="Excluir">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

               

                <div class="sem-resultados d-none" id="semResultados">

                    <i class="bi bi-search fs-2"></i>

                    <p class="mt-2">
                        Nenhum funcionário encontrado.
                    </p>

                </div>

                <div class="mt-3 text-muted small">

                    <i class="bi bi-info-circle"></i>

                    Os funcionários apresentados são exemplos demonstrativos.

                </div>

            </div>

        </div>

    </section>


    <div class="modal fade"
        id="modalFuncionario"
        tabindex="-1"
        aria-labelledby="tituloModal"
        aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title" id="tituloModal">

                        <i class="bi bi-person-plus"></i>

                        Cadastrar funcionário

                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Fechar">

                    </button>

                </div>

                <div class="modal-body">

                    <form id="formFuncionario">

                     

                        <input type="hidden" id="indiceFuncionario">

                       
                        <div class="upload-foto">

                            <label class="form-label">
                                Foto do funcionário
                            </label>

                            <img src="https://i.pravatar.cc/150?img=1"
                                id="previewFoto"
                                class="preview-foto"
                                alt="Pré-visualização da foto">

                            <input type="file"
                                id="fotoFuncionario"
                                class="form-control"
                                accept="image/*">

                            <small class="text-muted">
                                Selecione uma imagem para o perfil.
                            </small>

                        </div>

                        <div class="row">

                          

                            <div class="col-md-6 campo-modal">

                                <label for="nomeFuncionario">
                                    Nome completo
                                </label>

                                <input type="text"
                                    id="nomeFuncionario"
                                    class="form-control"
                                    placeholder="Nome completo"
                                    required>

                            </div>


                            <div class="col-md-6 campo-modal">

                                <label for="emailFuncionario">
                                    E-mail
                                </label>

                                <input type="email"
                                    id="emailFuncionario"
                                    class="form-control"
                                    placeholder="email@exemplo.com"
                                    required>

                            </div>

                        

                            <div class="col-md-6 campo-modal">

                                <label for="cpfFuncionario">
                                    CPF
                                </label>

                                <input type="text"
                                    id="cpfFuncionario"
                                    class="form-control"
                                    placeholder="000.000.000-00"
                                    maxlength="14"
                                    required>

                            </div>

                            <!-- CARGO -->

                            <div class="col-md-6 campo-modal">

                                <label for="cargoFuncionario">
                                    Cargo
                                </label>

                                <select id="cargoFuncionario"
                                    class="form-select"
                                    required>

                                    <option value="">
                                        Selecione
                                    </option>

                                    <option>Cozinheira</option>
                                    <option>Auxiliar de cozinha</option>
                                    <option>Nutricionista</option>
                                    <option>Estoquista</option>
                                    <option>Gerente</option>
                                    <option>Administrador</option>
                                    <option>Auxiliar administrativo</option>
                                    <option>Funcionário</option>
                                    <option>Cozinheiro</option>
                                    <option>Chefe da cozinha</option>

                                </select>

                            </div>

                       

                            <div class="col-md-6 campo-modal">

                                <label for="salarioFuncionario">
                                    Salário (R$)
                                </label>

                                <input type="number"
                                    id="salarioFuncionario"
                                    class="form-control"
                                    placeholder="Ex.: 2500"
                                    min="0"
                                    step="0.01"
                                    required>

                            </div>

                           

                            <div class="col-md-6 campo-modal">

                                <label for="departamentoFuncionario">
                                    Departamento
                                </label>

                                <select id="departamentoFuncionario"
                                    class="form-select"
                                    required>

                                    <option value="">
                                        Selecione
                                    </option>

                                    <option>Cozinha</option>
                                    <option>Nutrição</option>
                                    <option>Estoque</option>
                                    <option>Administrativo</option>
                                    <option>Limpeza</option>
                                    <option>Gestão</option>

                                </select>

                            </div>

                           

                            <div class="col-md-6 campo-modal">

                                <label for="dataFuncionario">
                                    Data de admissão
                                </label>

                                <input type="date"
                                    id="dataFuncionario"
                                    class="form-control"
                                    required>

                            </div>

                        </div>

                    </form>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn-cancelar"
                        data-bs-dismiss="modal">

                        Cancelar

                    </button>

                    <button type="button"
                        class="btn-salvar"
                        id="btnSalvarFuncionario">

                        <i class="bi bi-check-circle"></i>

                        Salvar funcionário

                    </button>

                </div>

            </div>

        </div>

    </div>


    <div class="modal fade"
        id="modalVisualizar"
        tabindex="-1"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">

                        <i class="bi bi-person-vcard"></i>

                        Dados do funcionário

                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Fechar">

                    </button>

                </div>

                <div class="modal-body text-center">

                    <img id="visualizarFoto"
                        class="preview-foto"
                        src=""
                        alt="Foto do funcionário">

                    <h4 class="mt-3 fw-bold" id="visualizarNome"></h4>

                    <div class="text-start mt-4">

                        <p>
                            <strong>
                                <i class="bi bi-envelope"></i>
                                E-mail:
                            </strong>

                            <span id="visualizarEmail"></span>
                        </p>

                        <p>
                            <strong>
                                <i class="bi bi-person-vcard"></i>
                                CPF:
                            </strong>

                            <span id="visualizarCpf"></span>
                        </p>

                        <p>
                            <strong>
                                <i class="bi bi-briefcase"></i>
                                Cargo:
                            </strong>

                            <span id="visualizarCargo"></span>
                        </p>

                        <p>
                            <strong>
                                <i class="bi bi-cash"></i>
                                Salário:
                            </strong>

                            <span id="visualizarSalario"></span>
                        </p>

                        <p>
                            <strong>
                                <i class="bi bi-building"></i>
                                Departamento:
                            </strong>

                            <span id="visualizarDepartamento"></span>
                        </p>

                        <p>
                            <strong>
                                <i class="bi bi-calendar"></i>
                                Admissão:
                            </strong>

                            <span id="visualizarData"></span>
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

   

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

        const tabela = $("#tabelaFuncionarios");
        const formulario = $("#formFuncionario");

        let fotoAtual = "https://i.pravatar.cc/150?img=1";
        let proximoId = 1;

        const modalFuncionario = new bootstrap.Modal(
            document.getElementById("modalFuncionario")
        );

        const modalVisualizar = new bootstrap.Modal(
            document.getElementById("modalVisualizar")
        );

        tabela.find("tr").each(function () {

            $(this).attr("data-id", proximoId);

            proximoId++;

        });

        // SweetAlert2 com fallback caso a biblioteca não carregue pela internet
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

        $("#btnNovoFuncionario").on("click", function () {

            limparFormulario();

            $("#tituloModal").html(
                '<i class="bi bi-person-plus"></i> Cadastrar funcionário'
            );

        });

        $("#fotoFuncionario").on("change", function () {

            const arquivo = this.files[0];

            if (!arquivo) {
                return;
            }

            if (!arquivo.type.startsWith("image/")) {

                erro(
                    "Arquivo inválido!",
                    "Selecione somente arquivos de imagem."
                );

                $(this).val("");

                return;

            }

            if (arquivo.size > 5 * 1024 * 1024) {

                aviso(
                    "Imagem muito grande!",
                    "A imagem deve possuir no máximo 5 MB."
                );

                $(this).val("");

                return;

            }

            const leitor = new FileReader();

            leitor.onload = function (e) {

                fotoAtual = e.target.result;

                $("#previewFoto").attr("src", fotoAtual);

            };

            leitor.readAsDataURL(arquivo);

        });

        $("#cpfFuncionario").on("input", function () {

            let cpf = $(this).val().replace(/\D/g, "");

            cpf = cpf.substring(0, 11);

            cpf = cpf.replace(
                /^(\d{3})(\d)/,
                "$1.$2"
            );

            cpf = cpf.replace(
                /^(\d{3})\.(\d{3})(\d)/,
                "$1.$2.$3"
            );

            cpf = cpf.replace(
                /^(\d{3})\.(\d{3})\.(\d{3})(\d{1,2})/,
                "$1.$2.$3-$4"
            );

            $(this).val(cpf);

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

        function formatarSalario(valor) {

            return Number(valor || 0).toLocaleString("pt-BR", {

                style: "currency",

                currency: "BRL"

            });

        }

        function formatarData(data) {

            if (!data) {
                return "";
            }

            if (data.includes("/")) {
                return data;
            }

            const partes = data.split("-");

            return partes.reverse().join("/");

        }

        function converterDataInput(data) {

            if (!data) {
                return "";
            }

            if (data.includes("-")) {
                return data;
            }

            const partes = data.split("/");

            return partes[2] + "-" + partes[1] + "-" + partes[0];

        }

        function escaparHTML(texto) {

            return $("<div>")
                .text(texto || "")
                .html();

        }

        function criarLinhaFuncionario(dados, id) {

            return `
                <tr data-id="${id}">

                    <td>
                        <img class="foto-funcionario"
                            src="${dados.foto}"
                            alt="Foto de funcionário">
                    </td>

                    <td class="nome-funcionario">
                        ${escaparHTML(dados.nome)}
                    </td>

                    <td>
                        ${escaparHTML(dados.email)}
                    </td>

                    <td>
                        ${escaparHTML(dados.cpf)}
                    </td>

                    <td>
                        <span class="badge-cargo">
                            ${escaparHTML(dados.cargo)}
                        </span>
                    </td>

                    <td>
                        ${formatarSalario(dados.salario)}
                    </td>

                    <td>
                        <span class="badge-departamento">
                            ${escaparHTML(dados.departamento)}
                        </span>
                    </td>

                    <td>
                        ${formatarData(dados.data)}
                    </td>

                    <td>

                        <div class="acoes">

                            <button type="button"
                                class="btn-acao btn-visualizar"
                                data-acao="visualizar"
                                title="Visualizar">

                                <i class="bi bi-eye"></i>

                            </button>

                            <button type="button"
                                class="btn-acao btn-editar"
                                data-acao="editar"
                                title="Editar">

                                <i class="bi bi-pencil"></i>

                            </button>

                            <button type="button"
                                class="btn-acao btn-excluir"
                                data-acao="excluir"
                                title="Excluir">

                                <i class="bi bi-trash"></i>

                            </button>

                        </div>

                    </td>

                </tr>
            `;

        }

        function obterDadosLinha(linha) {

            const celulas = linha.find("td");

            const salarioTexto = celulas.eq(5)
                .text()
                .replace(/[^\d,]/g, "")
                .replace(",", ".");

            return {

                id: linha.attr("data-id"),

                foto: linha.find("img").attr("src"),

                nome: celulas.eq(1).text().trim(),

                email: celulas.eq(2).text().trim(),

                cpf: celulas.eq(3).text().trim(),

                cargo: celulas.eq(4).text().trim(),

                salario: salarioTexto,

                departamento: celulas.eq(6).text().trim(),

                data: converterDataInput(
                    celulas.eq(7).text().trim()
                )

            };

        }


        function limparFormulario() {

            formulario[0].reset();

            $("#indiceFuncionario").val("");

            $("#fotoFuncionario").val("");

            fotoAtual = "https://i.pravatar.cc/150?img=1";

            $("#previewFoto").attr("src", fotoAtual);

        }

        $("#btnSalvarFuncionario").on("click", async function () {

           
            if (!formulario[0].checkValidity()) {

                formulario[0].reportValidity();

                aviso(
                    "Campos obrigatórios!",
                    "Preencha todos os campos corretamente."
                );

                return;

            }

            const cpf = $("#cpfFuncionario")
                .val()
                .replace(/\D/g, "");

            if (cpf.length !== 11) {

                aviso(
                    "CPF inválido!",
                    "Digite um CPF com 11 números."
                );

                $("#cpfFuncionario").focus();

                return;

            }

           
            const emailInformado = $("#emailFuncionario").val().trim().toLowerCase();
            const cpfInformado = $("#cpfFuncionario").val().replace(/\D/g, "");
            const idEmEdicao = $("#indiceFuncionario").val();

            let duplicado = false;
            tabela.find("tr").each(function () {
                const linha = $(this);
                if (idEmEdicao && linha.attr("data-id") === idEmEdicao) return;

                const dadosLinha = obterDadosLinha(linha);
                const emailLinha = dadosLinha.email.trim().toLowerCase();
                const cpfLinha = dadosLinha.cpf.replace(/\D/g, "");

                if (emailLinha === emailInformado || cpfLinha === cpfInformado) {
                    duplicado = true;
                    return false;
                }
            });

            if (duplicado) {
                aviso(
                    "Cadastro duplicado!",
                    "Já existe um funcionário cadastrado com esse e-mail ou CPF."
                );
                return;
            }

            const confirmacao = await confirmar(
                idEmEdicao ? "Confirmar alterações?" : "Confirmar cadastro?",
                idEmEdicao
                    ? "Deseja realmente atualizar os dados deste funcionário?"
                    : "Deseja cadastrar este funcionário no sistema?",
                idEmEdicao ? "Sim, atualizar" : "Sim, cadastrar"
            );

            if (!confirmacao.isConfirmed) return;

            const salario = Number(
                $("#salarioFuncionario").val()
            );

            if (salario < 0 || isNaN(salario)) {

                aviso(
                    "Salário inválido!",
                    "Digite um salário válido."
                );

                return;

            }

           
            const dados = {

                foto: fotoAtual,

                nome: $("#nomeFuncionario").val().trim(),

                email: $("#emailFuncionario").val().trim(),

                cpf: $("#cpfFuncionario").val(),

                cargo: $("#cargoFuncionario").val(),

                salario: salario,

                departamento: $("#departamentoFuncionario").val(),

                data: $("#dataFuncionario").val()

            };

         
            const idFuncionario = $("#indiceFuncionario").val();
            if (idFuncionario !== "") {

                const linhaAntiga = tabela.find(
                    'tr[data-id="' + idFuncionario + '"]'
                );

                if (linhaAntiga.length === 0) {

                    erro(
                        "Funcionário não encontrado!",
                        "Não foi possível localizar o funcionário para atualizar."
                    );

                    return;

                }

               
                linhaAntiga.replaceWith(
                    criarLinhaFuncionario(dados, idFuncionario)
                );

                atualizarEstatisticas();

                filtrarFuncionarios();

                modalFuncionario.hide();

                limparFormulario();

                sucesso(
                    "Funcionário atualizado!",
                    "Os dados foram atualizados com sucesso."
                );

            }

        

            else {

                const novoId = proximoId;

                proximoId++;

                tabela.append(
                    criarLinhaFuncionario(dados, novoId)
                );

                atualizarEstatisticas();

                filtrarFuncionarios();

                modalFuncionario.hide();

                limparFormulario();

                sucesso(
                    "Cadastro realizado!",
                    dados.nome + " foi adicionado à tabela com sucesso."
                );

            }

        });


        tabela.on("click", '[data-acao="editar"]', function () {

            const linha = $(this).closest("tr");

            const dados = obterDadosLinha(linha);

            $("#indiceFuncionario").val(dados.id);

           
            $("#nomeFuncionario").val(dados.nome);

            $("#emailFuncionario").val(dados.email);

            $("#cpfFuncionario").val(dados.cpf);

            $("#cargoFuncionario").val(dados.cargo);

            $("#salarioFuncionario").val(dados.salario);

            $("#departamentoFuncionario").val(
                dados.departamento
            );

            $("#dataFuncionario").val(dados.data);

         
            fotoAtual = dados.foto;

            $("#previewFoto").attr("src", fotoAtual);

            $("#fotoFuncionario").val("");

           
            $("#tituloModal").html(
                '<i class="bi bi-pencil-square"></i> Editar funcionário'
            );

        
            modalFuncionario.show();

        });


        tabela.on("click", '[data-acao="visualizar"]', function () {

            const linha = $(this).closest("tr");

            const dados = obterDadosLinha(linha);

            $("#visualizarFoto").attr(
                "src",
                dados.foto
            );

            $("#visualizarNome").text(
                dados.nome
            );

            $("#visualizarEmail").text(
                dados.email
            );

            $("#visualizarCpf").text(
                dados.cpf
            );

            $("#visualizarCargo").text(
                dados.cargo
            );

            $("#visualizarSalario").text(
                formatarSalario(dados.salario)
            );

            $("#visualizarDepartamento").text(
                dados.departamento
            );

            $("#visualizarData").text(
                formatarData(dados.data)
            );

            modalVisualizar.show();

        });

        tabela.on("click", '[data-acao="excluir"]', function () {

            const linha = $(this).closest("tr");

            const idFuncionario = linha.attr("data-id");

            const nome = linha.find(".nome-funcionario")
                .text()
                .trim();

            confirmar(
                "Excluir funcionário?",
                "Você realmente deseja excluir " + nome + "?",
                "Sim, excluir"
            ).then(function (resultado) {

                if (resultado.isConfirmed) {

                    tabela.find(
                        'tr[data-id="' + idFuncionario + '"]'
                    ).fadeOut(300, function () {

                        $(this).remove();

                        atualizarEstatisticas();

                        filtrarFuncionarios();

                        sucesso(
                            "Funcionário excluído!",
                            nome + " foi removido da tabela."
                        );

                    });

                }

            });

        });


        $("#pesquisarFuncionario").on("input", function () {

            filtrarFuncionarios();

        });

        function filtrarFuncionarios() {

            const pesquisa = $("#pesquisarFuncionario")
                .val()
                .toLowerCase()
                .trim();

            let encontrados = 0;

            tabela.find("tr").each(function () {

                const linha = $(this);

                const texto = linha.text().toLowerCase();

                if (texto.includes(pesquisa)) {

                    linha.show();

                    encontrados++;

                } else {

                    linha.hide();

                }

            });

            if (encontrados === 0) {

                $("#semResultados").removeClass("d-none");

            } else {

                $("#semResultados").addClass("d-none");

            }

        }


        function atualizarEstatisticas() {

            const linhas = tabela.find("tr");

          
            $("#totalFuncionarios").text(
                linhas.length
            );

         
            let cozinha = 0;

            linhas.each(function () {

                const departamento = $(this)
                    .find("td")
                    .eq(6)
                    .text()
                    .toLowerCase();

                if (departamento.includes("cozinha")) {

                    cozinha++;

                }

            });

            $("#totalCozinha").text(cozinha);

          
            const departamentos = [];

            linhas.each(function () {

                const departamento = $(this)
                    .find("td")
                    .eq(6)
                    .text()
                    .trim();

                if (
                    departamento !== "" &&
                    !departamentos.includes(departamento)
                ) {

                    departamentos.push(departamento);

                }

            });

            $("#totalDepartamentos").text(
                departamentos.length
            );

            // Admissões
            $("#totalAdmissoes").text(
                linhas.length
            );

        }


        $("#modalFuncionario").on("hidden.bs.modal", function () {

            limparFormulario();

            $("#tituloModal").html(
                '<i class="bi bi-person-plus"></i> Cadastrar funcionário'
            );

        });


        atualizarEstatisticas();

        filtrarFuncionarios();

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

    });
    </script>
<script>
    
document.addEventListener("DOMContentLoaded", function () {
    Swal.fire({
        title: "Teste!",
        text: "O SweetAlert está funcionando.",
        icon: "success",
        confirmButtonText: "OK"
    });
});
</script>
</body>
</html>