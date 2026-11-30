
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refeitório SESI | Login</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

        /* NAVBAR */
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

        /* CONTEÚDO */
        .login-container {
            min-height: calc(100vh - 115px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 20px;
        }

        /* CARD */
        .login-card {
            width: 100%;
            max-width: 900px;
            padding: 60px 105px;
            background: rgba(255,255,255,.97);
            border: 1px solid rgba(36,92,60,.12);
            border-radius: 28px;
            box-shadow: 0 20px 65px rgba(25,65,40,.13);
            transition: .35s ease;
            animation: aparecer .8s ease;
        }

        .login-card:hover {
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

        /* LOGO */
        .logo-principal {
            width: 180px;
            height: 90px;
            object-fit: contain;
            display: block;
            margin: 0 auto 20px;
        }

        /* TÍTULO */
        h1 {
            text-align: center;
            font-size: 42px;
            font-weight: 800;
            color: #245c3c;
            margin-bottom: 12px;
        }

        .linha-dourada {
            width: 80px;
            height: 5px;
            background: #d7bd63;
            border-radius: 10px;
            margin: 0 auto 35px;
        }

        .descricao {
            text-align: center;
            color: #78847a;
            font-size: 18px;
            margin-bottom: 38px;
            line-height: 1.6;
        }

        /* CAMPOS */
        .form-label {
            color: #354b3b;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .input-group {
            margin-bottom: 25px;
        }

        .input-group-text {
            background: #f1f6f1;
            border: 1px solid #dce5dc;
            border-right: 0;
            color: #245c3c;
            border-radius: 10px 0 0 10px;
            padding: 0 20px;
            font-size: 19px;
        }

        .form-control,
        .form-select {
            height: 58px;
            border: 1px solid #dce5dc;
            border-left: 0;
            border-radius: 0 10px 10px 0;
            font-size: 16px;
            box-shadow: none !important;
            transition: .25s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #245c3c;
            background: #fffefa;
        }

        .input-group:focus-within .input-group-text {
            border-color: #245c3c;
            background: #eaf3eb;
        }

        /* MOSTRAR SENHA */
        .btn-senha {
            border: 1px solid #dce5dc;
            border-left: 0;
            background: #f1f6f1;
            color: #245c3c;
            padding: 0 20px;
            border-radius: 0 10px 10px 0;
            font-size: 19px;
        }

        .btn-senha:hover {
            background: #e4eee5;
        }

        /* LEMBRAR */
        .lembrar {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #69766c;
            font-size: 16px;
            cursor: pointer;
            margin-bottom: 28px;
        }

        .lembrar input {
            width: 19px;
            height: 19px;
            accent-color: #245c3c;
        }

        /* BOTÃO ENTRAR */
        .btn-entrar {
            width: 100%;
            min-height: 65px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(110deg, #17472e, #28744a);
            color: white;
            font-size: 20px;
            font-weight: 700;
            transition: .3s ease;
        }

        .btn-entrar:hover {
            background: linear-gradient(110deg, #123b26, #1b5938);
            box-shadow: 0 10px 22px rgba(36,92,60,.25);
            transform: translateY(-3px);
        }

        /* DIVISÃO */
        .divisor {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 28px 0;
            color: #89948b;
            font-size: 13px;
            font-weight: bold;
        }

        .divisor::before,
        .divisor::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #dce5dc;
        }

        /* LISTA DE USUÁRIOS */
        .usuarios-box {
            margin-top: 5px;
            margin-bottom: 25px;
        }

        .usuarios-titulo {
            display: block;
            color: #354b3b;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .usuarios-select {
            width: 100%;
            height: 58px;
            padding: 0 18px;
            border: 1px solid #dce5dc;
            border-radius: 10px;
            background-color: #f1f6f1;
            color: #245c3c;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            outline: none;
            transition: .3s;
        }

        .usuarios-select:focus {
            border-color: #245c3c;
            box-shadow: 0 0 0 3px rgba(36,92,60,.10);
        }

        .usuarios-select option {
            background: white;
            color: #24352b;
            padding: 12px;
        }

        .usuario-mensagem {
            margin-top: 12px;
            color: #245c3c;
            font-size: 14px;
            text-align: center;
            display: none;
        }

        /* CADASTRO */
        .criar-conta {
            margin-top: 28px;
            text-align: center;
            color: #78847a;
            font-size: 15px;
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

        /* ERROS */
        .login-alert {
            padding: 12px 15px;
            border-radius: 9px;
            background: #fff1f1;
            border: 1px solid #f0c9cd;
            color: #a8242e;
            font-size: 14px;
            margin-bottom: 18px;
        }

        /* RODAPÉ */
        .footer {
            text-align: center;
            padding: 18px;
            color: #849087;
            font-size: 12px;
        }

        /* RESPONSIVIDADE */
        @media(max-width: 768px) {
            .login-card {
                max-width: 650px;
                padding: 45px 35px;
            }

            h1 {
                font-size: 32px;
            }

            .navbar-brand {
                font-size: 17px;
            }

            .descricao {
                font-size: 15px;
            }
        }

        @media(max-width: 480px) {
            .login-container {
                padding: 30px 15px;
            }

            .login-card {
                padding: 35px 22px;
                border-radius: 17px;
            }

            h1 {
                font-size: 28px;
            }

            .logo-principal {
                width: 140px;
            }

            body::before {
                background-size: 95vw auto;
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

    <!-- MENU -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">

            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/sesi-marca.svg') }}" alt="SESI">
                <span>Refeitório SESI</span>
            </a>

            <button class="navbar-toggler" type="button"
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
                            <i class="bi bi-house-door"></i> Início
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cadastro') }}">
                            <i class="bi bi-person-plus"></i> Cadastro
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- LOGIN -->
    <main class="login-container">

        <section class="login-card">

            <img
                class="logo-principal"
                src="{{ asset('images/sesi-marca.svg') }}"
                alt="Logo SESI">

            <h1>Bem-vindo!</h1>

            <div class="linha-dourada"></div>

            <p class="descricao">
                Faça login para acessar o sistema de gestão
                e organização do refeitório escolar SESI.
            </p>

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <!-- EMAIL -->
                <label for="email" class="form-label">
                    E-mail
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>

                    <input
                        type="email"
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

                <!-- TELEFONE -->
                <label for="telefone" class="form-label">
                    Telefone
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-telephone"></i>
                    </span>

                    <input
                        type="tel"
                        class="form-control"
                        id="telefone"
                        name="telefone"
                        value="{{ old('telefone') }}"
                        placeholder="(15) 99999-9999"
                        maxlength="15">

                </div>

                <!-- CARGO -->
                <label for="cargo" class="form-label">
                    Cargo
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-person-badge"></i>
                    </span>

                    <select
                        class="form-select"
                        id="cargo"
                        name="cargo">

                        <option value="">Selecione seu cargo</option>
                        <option value="Aluno">Aluno</option>
                        <option value="Cozinheira">Cozinheira</option>
                        <option value="Funcionário">Funcionário</option>
                        <option value="Administrador">Administrador</option>

                    </select>

                </div>

                <!-- SENHA -->
                <label for="senha" class="form-label">
                    Senha
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input
                        type="password"
                        class="form-control"
                        id="senha"
                        name="senha"
                        placeholder="Digite sua senha"
                        autocomplete="current-password"
                        required>

                    <button
                        class="btn-senha"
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

                <!-- LEMBRAR -->
                <label class="lembrar" for="lembrar">

                    <input
                        type="checkbox"
                        id="lembrar"
                        name="lembrar"
                        value="1">

                    Lembrar de mim

                </label>

                <!-- ENTRAR -->
                <button type="submit" class="btn-entrar">

                    <i class="bi bi-box-arrow-in-right"></i>
                    Entrar no sistema

                </button>

            </form>

            <!-- DIVISÃO -->
            <div class="divisor">
                ACESSO RÁPIDO DE USUÁRIOS
            </div>

            <!-- USUÁRIOS COM SETINHA -->
            <div class="usuarios-box">

                <label for="listaUsuarios" class="usuarios-titulo">
                    <i class="bi bi-people-fill"></i>
                    Usuários cadastrados
                </label>

                <select
                    class="usuarios-select"
                    id="listaUsuarios"
                    onchange="selecionarUsuario()">

                    <option value="">
                        Selecione um usuário ▼
                    </option>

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

                <div class="usuario-mensagem" id="usuarioMensagem">
                </div>

            </div>

            <!-- CADASTRO -->
            <p class="criar-conta">

                Ainda não tem uma conta?

                <a href="{{ route('cadastro') }}">
                    Criar conta gratuita
                </a>

            </p>

        </section>

    </main>

    <!-- RODAPÉ -->
    <footer class="footer">
        Sistema de Gestão e Melhoria do Refeitório Escolar
        <br>
        SESI • Alimentação, organização e qualidade
    </footer>

    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        // MOSTRAR E OCULTAR SENHA
        const botaoSenha = document.getElementById('mostrarSenha');
        const campoSenha = document.getElementById('senha');
        const iconeSenha = document.getElementById('iconeSenha');

        botaoSenha.addEventListener('click', function () {

            const senhaVisivel = campoSenha.type === 'password';

            campoSenha.type = senhaVisivel ? 'text' : 'password';

            iconeSenha.className = senhaVisivel
                ? 'bi bi-eye-slash'
                : 'bi bi-eye';

            botaoSenha.setAttribute(
                'aria-pressed',
                senhaVisivel ? 'true' : 'false'
            );

            botaoSenha.setAttribute(
                'aria-label',
                senhaVisivel ? 'Ocultar senha' : 'Mostrar senha'
            );

        });

        // MÁSCARA DE TELEFONE
        document.getElementById('telefone').addEventListener('input', function(e) {

            let valor = e.target.value.replace(/\D/g, '').slice(0, 11);

            if (valor.length > 10) {
                valor = valor.replace(
                    /^(\d{2})(\d{5})(\d{4})$/,
                    '($1) $2-$3'
                );
            } else if (valor.length > 6) {
                valor = valor.replace(
                    /^(\d{2})(\d{4})(\d{0,4})$/,
                    '($1) $2-$3'
                );
            } else if (valor.length > 2) {
                valor = valor.replace(
                    /^(\d{2})(\d*)$/,
                    '($1) $2'
                );
            }

            e.target.value = valor;

        });

        // SELECIONAR USUÁRIO
        function selecionarUsuario() {

            const lista = document.getElementById('listaUsuarios');
            const mensagem = document.getElementById('usuarioMensagem');

            const nome = lista.value;

            if (nome) {

                mensagem.style.display = 'block';

                mensagem.innerHTML =
                    '<i class="bi bi-check-circle-fill"></i> ' +
                    'Usuário selecionado: <strong>' + nome + '</strong>';

            } else {

                mensagem.style.display = 'none';
                mensagem.textContent = '';

            }

        }

    </script>

</body>
</html>
