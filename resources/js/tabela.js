
$(document).ready(function () {

    if (typeof Swal === "undefined") {
        console.warn("SweetAlert2 não carregou.");
    }

    const tabela = $("#tabelaProdutos");
    const formulario = $("#formProduto");

    let fotoAtual = "https://placehold.co/150x150?text=Produto";
    let proximoId = 1;

    const modalProduto = new bootstrap.Modal(
        document.getElementById("modalProduto")
    );

    const modalVisualizar = new bootstrap.Modal(
        document.getElementById("modalVisualizarProduto")
    );

    tabela.find("tr").each(function () {
        $(this).attr("data-id", proximoId++);
    });

    const alerta = (typeof Swal !== "undefined") ? Swal.mixin({
        confirmButtonColor: "#245c3c",
        cancelButtonColor: "#b43a3a",
        background: "#ffffff",
        color: "#24352b"
    }) : {
        fire: function (opcoes) {
            const texto = (opcoes.title || "") +
                (opcoes.text ? "\n\n" + opcoes.text : "");

            if (opcoes.showCancelButton) {
                return Promise.resolve({
                    isConfirmed: window.confirm(texto)
                });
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

    $("#btnNovoProduto").on("click", function () {
        limparFormulario();

        $("#tituloModal").html(
            '<i class="bi bi-box-seam"></i> Cadastrar produto'
        );
    });

    // PREVIEW DA FOTO
    $("#fotoProduto").on("change", function () {

        const arquivo = this.files[0];

        if (!arquivo) return;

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

    // FORMATAÇÃO DO PREÇO
    function formatarPreco(valor) {
        return Number(valor || 0).toLocaleString("pt-BR", {
            style: "currency",
            currency: "BRL"
        });
    }

    function formatarData(data) {

        if (!data) return "";

        if (data.includes("/")) return data;

        return data.split("-").reverse().join("/");
    }

    function converterDataInput(data) {

        if (!data) return "";

        if (data.includes("-")) return data;

        const partes = data.split("/");

        return partes[2] + "-" + partes[1] + "-" + partes[0];
    }

    function escaparHTML(texto) {
        return $("<div>").text(texto || "").html();
    }

    // CRIAR LINHA DA TABELA
    function criarLinhaProduto(dados, id) {

        return `
            <tr data-id="${id}">

                <td>
                    <img class="foto-produto"
                         src="${dados.foto}"
                         alt="Foto do produto">
                </td>

                <td class="nome-produto">
                    ${escaparHTML(dados.nome)}
                </td>

                <td>
                    <span class="badge-categoria">
                        ${escaparHTML(dados.categoria)}
                    </span>
                </td>

                <td>
                    ${escaparHTML(dados.descricao)}
                </td>

                <td class="preco-produto">
                    ${formatarPreco(dados.preco)}
                </td>

                <td class="estoque-produto">
                    ${dados.estoque}
                </td>

                <td>
                    ${escaparHTML(dados.fornecedor)}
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

    // OBTER DADOS DA LINHA
    function obterDadosLinha(linha) {

        const celulas = linha.find("td");

        const precoTexto = celulas.eq(4)
            .text()
            .replace(/[^\d,]/g, "")
            .replace(",", ".");

        return {

            id: linha.attr("data-id"),

            foto: linha.find("img").attr("src"),

            nome: celulas.eq(1).text().trim(),

            categoria: celulas.eq(2).text().trim(),

            descricao: celulas.eq(3).text().trim(),

            preco: precoTexto,

            estoque: celulas.eq(5).text().trim(),

            fornecedor: celulas.eq(6).text().trim(),

            data: converterDataInput(
                celulas.eq(7).text().trim()
            )
        };
    }

    // LIMPAR FORMULÁRIO
    function limparFormulario() {

        formulario[0].reset();

        $("#indiceProduto").val("");

        $("#fotoProduto").val("");

        fotoAtual = "https://placehold.co/150x150?text=Produto";

        $("#previewFoto").attr("src", fotoAtual);
    }

    // SALVAR PRODUTO
    $("#btnSalvarProduto").on("click", async function () {

        if (!formulario[0].checkValidity()) {

            formulario[0].reportValidity();

            aviso(
                "Campos obrigatórios!",
                "Preencha todos os campos corretamente."
            );

            return;
        }

        const preco = Number($("#precoProduto").val());

        const estoque = Number($("#estoqueProduto").val());

        if (isNaN(preco) || preco < 0) {
            aviso("Preço inválido!", "Digite um preço válido.");
            return;
        }

        if (!Number.isInteger(estoque) || estoque < 0) {
            aviso(
                "Estoque inválido!",
                "Digite uma quantidade inteira e válida."
            );
            return;
        }

        const nomeInformado = $("#nomeProduto")
            .val().trim().toLowerCase();

        const idEmEdicao = $("#indiceProduto").val();

        let duplicado = false;

        tabela.find("tr").each(function () {

            const linha = $(this);

            if (idEmEdicao &&
                linha.attr("data-id") === idEmEdicao) {
                return;
            }

            const dadosLinha = obterDadosLinha(linha);

            if (dadosLinha.nome.toLowerCase() === nomeInformado) {
                duplicado = true;
                return false;
            }
        });

        if (duplicado) {
            aviso(
                "Produto já cadastrado!",
                "Já existe um produto com esse nome."
            );
            return;
        }

        const confirmacao = await confirmar(
            idEmEdicao ? "Confirmar alterações?" : "Confirmar cadastro?",
            idEmEdicao
                ? "Deseja atualizar os dados deste produto?"
                : "Deseja cadastrar este produto no sistema?",
            idEmEdicao ? "Sim, atualizar" : "Sim, cadastrar"
        );

        if (!confirmacao.isConfirmed) return;

        const dados = {

            foto: fotoAtual,

            nome: $("#nomeProduto").val().trim(),

            categoria: $("#categoriaProduto").val(),

            descricao: $("#descricaoProduto").val().trim(),

            preco: preco,

            estoque: estoque,

            fornecedor: $("#fornecedorProduto").val().trim(),

            data: $("#dataProduto").val()
        };

        // EDITAR PRODUTO
        if (idEmEdicao !== "") {

            const linhaAntiga = tabela.find(
                'tr[data-id="' + idEmEdicao + '"]'
            );

            if (linhaAntiga.length === 0) {
                erro(
                    "Produto não encontrado!",
                    "Não foi possível localizar o produto."
                );
                return;
            }

            linhaAntiga.replaceWith(
                criarLinhaProduto(dados, idEmEdicao)
            );

            atualizarEstatisticas();

            filtrarProdutos();

            modalProduto.hide();

            limparFormulario();

            sucesso(
                "Produto atualizado!",
                "Os dados foram atualizados com sucesso."
            );

        } else {

            // CADASTRAR PRODUTO
            const novoId = proximoId++;

            tabela.append(
                criarLinhaProduto(dados, novoId)
            );

            atualizarEstatisticas();

            filtrarProdutos();

            modalProduto.hide();

            limparFormulario();

            sucesso(
                "Cadastro realizado!",
                dados.nome + " foi adicionado à tabela."
            );
        }
    });

    // EDITAR PRODUTO
    tabela.on("click", '[data-acao="editar"]', function () {

        const linha = $(this).closest("tr");

        const dados = obterDadosLinha(linha);

        $("#indiceProduto").val(dados.id);

        $("#nomeProduto").val(dados.nome);

        $("#categoriaProduto").val(dados.categoria);

        $("#descricaoProduto").val(dados.descricao);

        $("#precoProduto").val(dados.preco);

        $("#estoqueProduto").val(dados.estoque);

        $("#fornecedorProduto").val(dados.fornecedor);

        $("#dataProduto").val(dados.data);

        fotoAtual = dados.foto;

        $("#previewFoto").attr("src", fotoAtual);

        $("#fotoProduto").val("");

        $("#tituloModal").html(
            '<i class="bi bi-pencil-square"></i> Editar produto'
        );

        modalProduto.show();
    });

    // VISUALIZAR PRODUTO
    tabela.on("click", '[data-acao="visualizar"]', function () {

        const linha = $(this).closest("tr");

        const dados = obterDadosLinha(linha);

        $("#visualizarFoto").attr("src", dados.foto);

        $("#visualizarNome").text(dados.nome);

        $("#visualizarCategoria").text(dados.categoria);

        $("#visualizarDescricao").text(dados.descricao);

        $("#visualizarPreco").text(formatarPreco(dados.preco));

        $("#visualizarEstoque").text(dados.estoque);

        $("#visualizarFornecedor").text(dados.fornecedor);

        $("#visualizarData").text(formatarData(dados.data));

        modalVisualizar.show();
    });

    // EXCLUIR PRODUTO
    tabela.on("click", '[data-acao="excluir"]', function () {

        const linha = $(this).closest("tr");

        const idProduto = linha.attr("data-id");

        const nome = linha.find(".nome-produto").text().trim();

        confirmar(
            "Excluir produto?",
            "Você realmente deseja excluir " + nome + "?",
            "Sim, excluir"
        ).then(function (resultado) {

            if (resultado.isConfirmed) {

                tabela.find(
                    'tr[data-id="' + idProduto + '"]'
                ).fadeOut(300, function () {

                    $(this).remove();

                    atualizarEstatisticas();

                    filtrarProdutos();

                    sucesso(
                        "Produto excluído!",
                        nome + " foi removido da tabela."
                    );
                });
            }
        });
    });

    // PESQUISAR PRODUTOS
    $("#pesquisarProduto").on("input", function () {
        filtrarProdutos();
    });

    function filtrarProdutos() {

        const pesquisa = $("#pesquisarProduto")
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

    // ATUALIZAR ESTATÍSTICAS
    function atualizarEstatisticas() {

        const linhas = tabela.find("tr");

        let totalEstoque = 0;

        let valorEstoque = 0;

        const categorias = [];

        linhas.each(function () {

            const dados = obterDadosLinha($(this));

            const quantidade = Number(dados.estoque) || 0;

            totalEstoque += quantidade;

            valorEstoque += Number(dados.preco) * quantidade;

            if (
                dados.categoria !== "" &&
                !categorias.includes(dados.categoria)
            ) {
                categorias.push(dados.categoria);
            }
        });

        $("#totalProdutos").text(linhas.length);

        $("#totalEstoque").text(totalEstoque);

        $("#totalCategorias").text(categorias.length);

        $("#valorEstoque").text(formatarPreco(valorEstoque));
    }

    // FECHAR MODAL
    $("#modalProduto").on("hidden.bs.modal", function () {

        limparFormulario();

        $("#tituloModal").html(
            '<i class="bi bi-box-seam"></i> Cadastrar produto'
        );
    });

    atualizarEstatisticas();

    filtrarProdutos();

});
 















    