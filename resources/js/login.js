$(document).ready(function () {


    $('#entrar').click(function() {

        if ($('#email').val() === '' || $('#senha').val() === '') {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'Preencha todos os campos!',
            });
            return;

        }

        var letras = $('#senha').val().length;
        console.log(letras);
        if (letras < 8) {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'A senha deve ter pelo menos 8 caracteres!',
            });
            return;
        }

        $.ajax({
            url: '/api/login',
            method: 'POST',
            data: {
                email: $('#email').val(),
                senha: $('#senha').val()
            },
            success: function (response) {
                if (response.erro == 'n') {
                    $.cookie('token', response.token, { expires: 7, path: '/' });
                    $.cookie('usuario_id', response.usuario_id, { expires: 7, path: '/' });
                    Swal.fire({
                        icon: 'success',
                        title: 'Login realizado com sucesso!',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(function () {
                        window.location.href = response.admin
                            ? '/painel_admin'
                            : '/home';
                    });
                }else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: response.message
                    });
                }
            },
            error: function (xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Erro ao realizar login',
                    text: xhr.responseJSON?.message || 'Não foi possível conectar ao servidor.'
                });
            }
        });


    });



});

