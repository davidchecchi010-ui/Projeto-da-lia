
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#245c3c">

    <title>Cardápios | SESI Refeitório</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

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
            background: #edf2ed;
            color: #25352a;
        }

        a {
            text-decoration: none;
        }

        /* FUNDO */
        .fundo {
            min-height: 100vh;
            background:
                linear-gradient(120deg,
                    rgba(12, 32, 21, .83),
                    rgba(18, 44, 29, .70)),
                url("https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=2000&q=90");

            background-position: center;
            background-size: cover;
            background-attachment: fixed;
        }

        /* NAVBAR */
        .navbar {
            background: rgba(16, 36, 25, .91);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,.12);
            padding: 14px 0;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white !important;
            font-weight: 800;
            font-size: 19px;
        }

        .logo-sesi {
            background: #e30613;
            color: white;
            font-weight: 900;
            font-size: 23px;
            padding: 5px 10px;
            transform: skew(-7deg);
            border-radius: 4px;
        }

        .navbar .nav-link {
            color: rgba(255,255,255,.88) !important;
            font-size: 13px;
            font-weight: 600;
            margin-left: 12px;
            transition: .3s;
        }

        .navbar .nav-link:hover {
            color: #d8e9b8 !important;
            transform: translateY(-2px);
        }

        .navbar-toggler {
            border-color: white;
        }

        .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }

        /* PAINEL PRINCIPAL */
        .painel {
            width: min(1160px, calc(100% - 40px));
            margin: 35px auto;
            padding: 55px;
            border-radius: 25px;
            background: #fff;
            box-shadow: 0 25px 80px rgba(0,0,0,.25);
            animation: aparecer .7s ease;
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

        /* CABEÇALHO */
        .etiqueta {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 7px;
            background: #198754;
            color: white;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 17px;
        }

        .titulo-principal {
            color: #202923;
            font-size: clamp(34px, 5vw, 48px);
            font-weight: 800;
            letter-spacing: -1.5px;
            margin-bottom: 12px;
        }

        .subtitulo {
            color: #78847a;
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .linha {
            height: 9px;
            width: 100%;
            border-radius: 20px;
            background: #e9eeeb;
            margin-bottom: 38px;
        }

        /* INFORMAÇÕES */
        .informacao {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 18px;
            margin-bottom: 35px;
            border: 1px solid #dcebe0;
            background: #f5faf6;
            border-radius: 12px;
            color: #41634a;
            font-size: 14px;
        }

        .informacao i {
            font-size: 23px;
            color: #198754;
        }

        /* TÍTULOS DAS SEÇÕES */
        .titulo-secao {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #24392b;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .titulo-secao i {
            color: #198754;
        }

        .descricao-secao {
            color: #7b877e;
            font-size: 14px;
            margin-bottom: 22px;
        }

        /* CARDS */
        .refeicao-card {
            height: 100%;
            border: 1px solid #e5ebe5;
            border-radius: 17px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 5px 20px rgba(25,50,30,.06);
            transition: .3s ease;
        }

        .refeicao-card:hover {
            transform: translateY(-7px);
            border-color: #a9d0b2;
            box-shadow: 0 15px 35px rgba(25,80,40,.13);
        }

        .imagem-refeicao {
            width: 100%;
            height: 190px;
            object-fit: cover;
            transition: .4s;
        }

        .refeicao-card:hover .imagem-refeicao {
            transform: scale(1.04);
        }

        .imagem-container {
            overflow: hidden;
            position: relative;
        }

        .horario {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 30px;
            background: #e7f5eb;
            color: #267448;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .refeicao-card .card-body {
            padding: 22px;
        }

        .nome-refeicao {
            font-size: 20px;
            color: #293b2e;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .descricao-refeicao {
            color: #79847c;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        /* OPÇÕES DE ALIMENTOS */
        .opcoes {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .opcoes li {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 11px 0;
            border-top: 1px solid #edf0ed;
            color: #45554a;
            font-size: 13px;
            line-height: 1.5;
        }

        .opcoes li i {
            color: #198754;
            font-size: 16px;
            margin-top: 1px;
        }

        .opcoes strong {
            display: block;
            color: #344b39;
            font-size: 13px;
        }

        .opcoes small {
            display: block;
            color: #859087;
            font-size: 12px;
            margin-top: 3px;
        }

        /* SEPARADOR */
        .separador {
            height: 1px;
            background: #e8eee8;
            margin: 48px 0;
        }

        /* PREFERÊNCIA */
        .preferencia {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            padding: 30px;
            border: 1px solid #dfebe1;
            border-radius: 18px;
            background: linear-gradient(120deg, #f5faf6, #fbfdfb);
            margin-top: 45px;
        }

        .preferencia h3 {
            color: #263c2d;
            font-size: 25px;
            font-weight: 800;
            margin: 12px 0;
        }

        .preferencia p {
            color: #7a887e;
            font-size: 14px;
            margin-bottom: 0;
            line-height: 1.6;
        }

        .preferencia-icone {
            color: #b9a8d9;
            font-size: 55px;
        }

        /* CARDÁPIOS DO BANCO */
        .card-banco {
            background: #f9fbf9;
            border: 1px solid #e1eae2;
            border-radius: 15px;
            padding: 22px;
            height: 100%;
            transition: .3s;
        }

        .card-banco:hover {
            border-color: #8cbd98;
            transform: translateY(-3px);
        }

        .card-banco h3 {
            font-size: 18px;
            font-weight: 800;
            color: #294432;
        }

        .card-banco li {
            color: #657369;
            font-size: 13px;
            padding: 5px 0;
        }

        /* BOTÕES */
        .btn-sesi {
            background: #198754;
            color: white;
            border: 1px solid #198754;
            border-radius: 9px;
            padding: 12px 20px;
            font-weight: 700;
            font-size: 13px;
            transition: .3s;
        }

        .btn-sesi:hover {
            background: #146c43;
            border-color: #146c43;
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-sesi {
            color: #198754;
            border: 1px solid #198754;
            border-radius: 9px;
            padding: 12px 20px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-outline-sesi:hover {
            background: #198754;
            color: white;
        }

        /* RODAPÉ */
        .rodape {
            color: rgba(255,255,255,.75);
            text-align: center;
            font-size: 12px;
            padding: 0 15px 25px;
        }

        /* RESPONSIVIDADE */
        @media(max-width: 768px) {
            .painel {
                padding: 35px 25px;
                margin: 22px auto;
            }

            .preferencia {
                flex-direction: column;
                align-items: flex-start;
            }

            .preferencia-icone {
                display: none;
            }

            .fundo {
                background-attachment: scroll;
            }
        }

        @media(max-width: 480px) {
            .painel {
                width: calc(100% - 20px);
                padding: 28px 18px;
                border-radius: 17px;
            }

            .titulo-principal {
                font-size: 34px;
            }

            .titulo-secao {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="fundo">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">

            <a class="navbar-brand" href="{{ route('home.welcome') }}">
                <span class="logo-sesi">SESI</span>
                <span>
                    Refeitório
                    <small class="d-block fw-normal" style="font-size:10px">
                        Alimentação e bem-estar
                    </small>
                </span>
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
                        <a class="nav-link" href="{{ route('home.welcome') }}">Início</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('fale_com_a_lia') }}">Fale com a Lia</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('troca_almoco') }}">Troca do almoço</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('quiz') }}">Quiz</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('solicitacao_de_troca') }}">Solicitação</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('refeitorio') }}">Refeitório</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contato') }}">Contato</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- PAINEL -->
    <main class="painel">

        <span class="etiqueta">
            <i class="bi bi-heart-pulse"></i>
            Alimentação saudável
        </span>

        <h1 class="titulo-principal">Cardápio saudável</h1>

        <p class="subtitulo">
            Confira nossas opções de refeições, escolha seus alimentos
            favoritos e tenha uma alimentação equilibrada durante o dia.
        </p>

        <div class="linha"></div>

        <!-- INFORMAÇÃO -->
        <div class="informacao">
            <i class="bi bi-calendar-check"></i>

            <div>
                <strong>Alimentação e bem-estar</strong>
                <br>
                Opções nutritivas para o café da manhã, almoço e café da tarde.
            </div>
        </div>

        <!-- CAFÉ DA MANHÃ -->
        <section class="mb-4">

            <h2 class="titulo-secao">
                <i class="bi bi-sunrise"></i>
                Café da manhã
            </h2>

            <p class="descricao-secao">
                Comece seu dia com energia e alimentos nutritivos.
            </p>

            <div class="row g-4">

                <div class="col-12 col-md-6 col-lg-4">
                    <article class="refeicao-card">

                        <div class="imagem-container">
                            <img
                                src="{{ asset('images/cardapio-cafe.svg') }}"
                                class="imagem-refeicao"
                                alt="Aveia e frutas">
                        </div>

                        <div class="card-body">

                            <span class="horario">07h às 09h</span>

                            <h3 class="nome-refeicao">Aveia com frutas</h3>

                            <p class="descricao-refeicao">
                                Uma opção leve, rica em fibras e energia.
                            </p>

                            <ul class="opcoes">
                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Overnight oats</strong>
                                        <small>Aveia, iogurte natural e banana.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Pão integral com ovo</strong>
                                        <small>Pão integral e ovo mexido.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Frutas frescas</strong>
                                        <small>Mamão, maçã e melão.</small>
                                    </div>
                                </li>
                            </ul>

                        </div>
                    </article>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <article class="refeicao-card">

                        <div class="imagem-container">
                            <img
                                src="{{ asset('images/cardapio-cafe.svg') }}"
                                class="imagem-refeicao"
                                alt="Tapioca saudável">
                        </div>

                        <div class="card-body">

                            <span class="horario">07h às 09h</span>

                            <h3 class="nome-refeicao">Tapioca nutritiva</h3>

                            <p class="descricao-refeicao">
                                Uma refeição prática e saborosa.
                            </p>

                            <ul class="opcoes">
                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Tapioca com queijo branco</strong>
                                        <small>Recheio leve e fonte de proteína.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Iogurte natural</strong>
                                        <small>Com aveia e sementes.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Suco natural</strong>
                                        <small>Laranja ou melancia.</small>
                                    </div>
                                </li>
                            </ul>

                        </div>
                    </article>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <article class="refeicao-card">

                        <div class="imagem-container">
                            <img
                                src="{{ asset('images/cardapio-cafe.svg') }}"
                                class="imagem-refeicao"
                                alt="Sanduíche integral">
                        </div>

                        <div class="card-body">

                            <span class="horario">07h às 09h</span>

                            <h3 class="nome-refeicao">Sanduíche saudável</h3>

                            <p class="descricao-refeicao">
                                Uma combinação equilibrada para começar o dia.
                            </p>

                            <ul class="opcoes">
                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Sanduíche integral</strong>
                                        <small>Frango desfiado e alface.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Banana com aveia</strong>
                                        <small>Fruta com fibras e energia.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Leite ou bebida natural</strong>
                                        <small>Para acompanhar a refeição.</small>
                                    </div>
                                </li>
                            </ul>

                        </div>
                    </article>
                </div>

            </div>
        </section>

        <div class="separador"></div>

        <!-- ALMOÇO -->
        <section class="mb-4">

            <h2 class="titulo-secao">
                <i class="bi bi-brightness-high"></i>
                Almoço
            </h2>

            <p class="descricao-secao">
                Refeições completas com proteínas, legumes e carboidratos.
            </p>

            <div class="row g-4">

                <div class="col-12 col-md-6 col-lg-4">
                    <article class="refeicao-card">

                        <div class="imagem-container">
                            <img
                                src="{{ asset('images/cardapio-almoco.svg') }}"
                                class="imagem-refeicao"
                                alt="Frango grelhado com legumes">
                        </div>

                        <div class="card-body">

                            <span class="horario">11h às 13h30</span>

                            <h3 class="nome-refeicao">Frango grelhado</h3>

                            <p class="descricao-refeicao">
                                Prato rico em proteínas e acompanhado de vegetais.
                            </p>

                            <ul class="opcoes">
                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Frango grelhado</strong>
                                        <small>Proteína preparada na grelha.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Arroz integral</strong>
                                        <small>Fonte de fibras e energia.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Salada colorida</strong>
                                        <small>Alface, cenoura e tomate.</small>
                                    </div>
                                </li>
                            </ul>

                        </div>
                    </article>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <article class="refeicao-card">

                        <div class="imagem-container">
                            <img
                                src="{{ asset('images/cardapio-almoco.svg') }}"
                                class="imagem-refeicao"
                                alt="Peixe com legumes">
                        </div>

                        <div class="card-body">

                            <span class="horario">11h às 13h30</span>

                            <h3 class="nome-refeicao">Peixe assado</h3>

                            <p class="descricao-refeicao">
                                Opção leve com proteínas e vegetais.
                            </p>

                            <ul class="opcoes">
                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Filé de peixe assado</strong>
                                        <small>Preparado com ervas naturais.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Purê de batata-doce</strong>
                                        <small>Acompanhamento nutritivo.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Legumes cozidos</strong>
                                        <small>Brócolis e cenoura.</small>
                                    </div>
                                </li>
                            </ul>

                        </div>
                    </article>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <article class="refeicao-card">

                        <div class="imagem-container">
                            <img
                                src="{{ asset('images/cardapio-almoco.svg') }}"
                                class="imagem-refeicao"
                                alt="Carne magra com quinoa">
                        </div>

                        <div class="card-body">

                            <span class="horario">11h às 13h30</span>

                            <h3 class="nome-refeicao">Carne magra</h3>

                            <p class="descricao-refeicao">
                                Uma refeição equilibrada e rica em nutrientes.
                            </p>

                            <ul class="opcoes">
                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Carne grelhada</strong>
                                        <small>Proteína com pouca gordura aparente.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Quinoa</strong>
                                        <small>Fonte de fibras e proteínas vegetais.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Salada verde</strong>
                                        <small>Folhas, pepino e tomate.</small>
                                    </div>
                                </li>
                            </ul>

                        </div>
                    </article>
                </div>

            </div>
        </section>

        <div class="separador"></div>

        <!-- CAFÉ DA TARDE -->
        <section class="mb-4">

            <h2 class="titulo-secao">
                <i class="bi bi-sunset"></i>
                Café da tarde
            </h2>

            <p class="descricao-secao">
                Lanches leves para recuperar as energias durante a tarde.
            </p>

            <div class="row g-4">

                <div class="col-12 col-md-6 col-lg-4">
                    <article class="refeicao-card">

                        <div class="imagem-container">
                            <img
                                src="{{ asset('images/cardapio-lanche.svg') }}"
                                class="imagem-refeicao"
                                alt="Iogurte com frutas">
                        </div>

                        <div class="card-body">

                            <span class="horario">15h às 16h30</span>

                            <h3 class="nome-refeicao">Iogurte com frutas</h3>

                            <p class="descricao-refeicao">
                                Lanche refrescante e rico em fibras.
                            </p>

                            <ul class="opcoes">
                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Iogurte natural</strong>
                                        <small>Fonte de cálcio e proteínas.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Morango e banana</strong>
                                        <small>Frutas frescas e saborosas.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Granola</strong>
                                        <small>Complemento crocante com fibras.</small>
                                    </div>
                                </li>
                            </ul>

                        </div>
                    </article>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <article class="refeicao-card">

                        <div class="imagem-container">
                            <img
                                src="{{ asset('images/cardapio-lanche.svg') }}"
                                class="imagem-refeicao"
                                alt="Wrap integral de frango">
                        </div>

                        <div class="card-body">

                            <span class="horario">15h às 16h30</span>

                            <h3 class="nome-refeicao">Wrap integral</h3>

                            <p class="descricao-refeicao">
                                Lanche prático com proteína e vegetais.
                            </p>

                            <ul class="opcoes">
                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Wrap de frango</strong>
                                        <small>Frango desfiado e pão integral.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Alface e cenoura</strong>
                                        <small>Vegetais frescos e crocantes.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Suco natural</strong>
                                        <small>Suco de abacaxi sem açúcar adicionado.</small>
                                    </div>
                                </li>
                            </ul>

                        </div>
                    </article>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <article class="refeicao-card">

                        <div class="imagem-container">
                            <img
                                src="{{ asset('images/cardapio-lanche.svg') }}"
                                class="imagem-refeicao"
                                alt="Vitamina de frutas">
                        </div>

                        <div class="card-body">

                            <span class="horario">15h às 16h30</span>

                            <h3 class="nome-refeicao">Vitamina nutritiva</h3>

                            <p class="descricao-refeicao">
                                Bebida cremosa para um lanche equilibrado.
                            </p>

                            <ul class="opcoes">
                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Vitamina de banana</strong>
                                        <small>Leite e banana batidos.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Aveia</strong>
                                        <small>Fonte de fibras.</small>
                                    </div>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div>
                                        <strong>Maçã</strong>
                                        <small>Fruta para acompanhar.</small>
                                    </div>
                                </li>
                            </ul>

                        </div>
                    </article>
                </div>

            </div>
        </section>

        <!-- PREFERÊNCIA -->
        <section class="preferencia">

            <div>

                <span class="badge rounded-pill text-bg-light border">
                    Sua preferência
                </span>

                <h3>Quer trocar algo que não gostou?</h3>

                <p>
                    Escolha um item do café da manhã, do almoço ou do café da tarde
                    que gostaria de pedir no lugar.
                </p>

                <a href="{{ route('solicitacao_de_troca') }}"
                   class="btn btn-sesi mt-3">

                    <i class="bi bi-arrow-left-right"></i>
                    Solicitar troca

                </a>

            </div>

            <div class="preferencia-icone">
                <i class="bi bi-egg-fried"></i>
            </div>

        </section>

        <!-- CARDÁPIOS CADASTRADOS NO LARAVEL -->
        @if ($cardapiosDestaSemana->isNotEmpty() || $cardapiosProximaSemana->isNotEmpty())

            <div class="separador"></div>

            <section>

                <h2 class="titulo-secao">
                    <i class="bi bi-calendar-week"></i>
                    Cardápios cadastrados
                </h2>

                <p class="descricao-secao">
                    Confira também os alimentos cadastrados no sistema.
                </p>

                <div class="row g-3">

                    @foreach ($cardapiosDestaSemana->concat($cardapiosProximaSemana) as $cardapio)

                        <div class="col-12 col-md-6">

                            <article class="card-banco">

                                <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">

                                    <h3>
                                        <i class="bi bi-calendar-check"></i>
                                        {{ $cardapio->data->format('d/m/Y') }}
                                    </h3>

                                    <span class="badge text-bg-success">
                                        {{ $cardapio->departamento }}
                                    </span>

                                </div>

                                @if ($cardapio->produtos->isNotEmpty())

                                    <ul class="mb-0">

                                        @foreach ($cardapio->produtos as $produto)

                                            <li>
                                                <i class="bi bi-check-circle-fill text-success"></i>
                                                {{ $produto->nome_produto }}
                                            </li>

                                        @endforeach

                                    </ul>

                                @else

                                    <p class="text-secondary small mb-0">
                                        Nenhum alimento associado a este cardápio.
                                    </p>

                                @endif

                            </article>

                        </div>

                    @endforeach

                </div>

            </section>

        @endif

        <!-- NAVEGAÇÃO FINAL -->
        <div class="separador"></div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <a href="{{ route('home.welcome') }}"
               class="btn btn-outline-sesi">

                <i class="bi bi-house"></i>
                Voltar ao início

            </a>

            <a href="{{ route('quiz') }}"
               class="btn btn-sesi">

                Próxima etapa: fazer o quiz
                <i class="bi bi-arrow-right"></i>

            </a>

        </div>

    </main>

    <!-- RODAPÉ -->
    <footer class="rodape">
        SESI • Sistema de Gestão e Melhoria do Refeitório Escolar
        <br>
        Alimentação, organização e bem-estar.
    </footer>

</div>

<!-- BOOTSTRAP JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

