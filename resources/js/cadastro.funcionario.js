$(document).ready(function() {

    $('#cadastrar').click(function() {

        if ($('#nome').val() === '' || $('#email').val() === '' || $('#telefone').val() === '' || $('#cargo').val() === '') {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'Preencha todos os campos!',
            });
            return false;
        }

        $.ajax({
            type: "POST",
            url: "../api/salvar_funcionario",
            data: {
                nome: $('#nome').val(),
                email: $('#email').val(),
                telefone: $('#telefone').val(),
                cargo: $('#cargo').val()
            },
            success: function (response) {
                console.log(response);
                if (response.erro == 'n') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Sucesso',
                        text: 'Funcionário cadastrado com sucesso!',
                    });

                   } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Ocorreu um erro ao cadastrar o funcionário!',
                    });
                   }
                }
           });
        });



});
