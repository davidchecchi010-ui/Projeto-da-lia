<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Criar conta</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            display: flex;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 28px 20px;
            background: #fff;
            color: #242a25;
            font-family: Arial, Helvetica, sans-serif;
        }

        main {
            width: 100%;
            max-width: 480px;
            padding: 36px;
            border: 1px solid #e8ebe6;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 18px 55px rgb(34 49 38 / 8%);
        }

        .marca {
            width: fit-content;
            margin: 0 auto 20px;
            padding: 6px 12px;
            border-radius: 6px;
            background: #e30613;
            color: #fff;
            font-size: 15px;
            font-style: italic;
            font-weight: 800;
        }

        h1 {
            margin: 0 0 26px;
            color: #24352b;
            font-size: 26px;
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #354139;
            font-size: 14px;
            font-weight: 600;
        }

        input {
            width: 100%;
            height: 45px;
            margin-bottom: 18px;
            padding: 0 12px;
            border: 1px solid #d9ded9;
            border-radius: 8px;
            font-size: 15px;
        }

        input:focus {
            border-color: #d7bd63;
            outline: 3px solid rgb(240 223 160 / 32%);
        }

        button {
            width: 100%;
            min-height: 48px;
            margin-top: 6px;
            border: 0;
            border-radius: 8px;
            background: #245c3c;
            color: #fff;
            cursor: pointer;
            font-size: 16px;
            font-weight: 700;
        }

        button:hover {
            background: #1b4a30;
        }

        .erro {
            margin: -12px 0 16px;
            color: #b4232d;
            font-size: 13px;
        }

        .voltar {
            margin: 22px 0 0;
            color: #68736b;
            font-size: 14px;
            text-align: center;
        }

        .voltar a {
            color: #245c3c;
            font-weight: 700;
            text-decoration: none;
        }

        @media (max-width: 480px) {
            main {
                padding: 30px 22px;
            }
        }
    </style>
</head>
<body>
    <main>
        <div class="marca">SESI</div>
        <h1>Criar conta gratuita</h1>

        <form method="POST" action="{{ route('cadastro.store') }}">
            @csrf

            <label for="nome">Nome completo</label>
            <input id="nome" name="nome" type="text" value="{{ old('nome') }}" required>
            @error('nome')
                <p class="erro" role="alert">{{ $message }}</p>
            @enderror

            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>
            @error('email')
                <p class="erro" role="alert">{{ $message }}</p>
            @enderror

            <label for="cpf">CPF</label>
            <input id="cpf" name="cpf" type="text" maxlength="14" value="{{ old('cpf') }}" required>
            @error('cpf')
                <p class="erro" role="alert">{{ $message }}</p>
            @enderror

            <label for="data_nascimento">Data de nascimento</label>
            <input id="data_nascimento" name="data_nascimento" type="date" value="{{ old('data_nascimento') }}" required>
            @error('data_nascimento')
                <p class="erro" role="alert">{{ $message }}</p>
            @enderror

            <label for="senha">Senha</label>
            <input id="senha" name="senha" type="password" minlength="8" required>
            @error('senha')
                <p class="erro" role="alert">{{ $message }}</p>
            @enderror

            <label for="senha_confirmation">Confirme a senha</label>
            <input id="senha_confirmation" name="senha_confirmation" type="password" minlength="8" required>

            <button type="submit">Criar conta e entrar</button>
        </form>

        <p class="voltar">Já possui uma conta? <a href="{{ route('login') }}">Entrar</a></p>
    </main>
</body>
</html>
