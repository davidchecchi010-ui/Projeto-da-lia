<?php

use App\Http\Controllers\CadastroUsuarioController;
use App\Http\Controllers\CardapioController;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LiaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\QuizCardapioController;
use App\Http\Controllers\RefeitorioController;
use App\Http\Controllers\SobreController;
use App\Http\Controllers\SolicitacaoController;
use App\Http\Controllers\TesteController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\LoginFuncionario;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'mostrarlogin'])->name('home.welcome');
Route::get('/login', [LoginController::class, 'mostrarlogin'])->name('login');
Route::post('/login', [LoginController::class, 'autenticar'])
    ->middleware('throttle:5,1')
    ->name('login.store');
Route::get('/funcionario/{usuario}', [LoginController::class, 'mostrarloginUsuario'])
    ->name('login.funcionario');
Route::post('/cadastro', [CadastroUsuarioController::class, 'cadastrar'])
    ->middleware('throttle:5,1')
    ->name('cadastro.store');
Route::get('/contato', [ContatoController::class, 'index'])->name('contato');
Route::get('/refeitorio', [RefeitorioController::class, 'index'])->name('refeitorio');
Route::get('/cardapios', [CardapioController::class, 'index'])->name('cardapios.index');
Route::get('/cadastro', [CadastroUsuarioController::class, 'mostrarCadastro'])->name('cadastro');
Route::get('/cadastro_usuario', [CadastroUsuarioController::class, 'index'])->name('cadastro_usuario');
Route::get('/Cadastro_usuario', fn () => redirect()->route('cadastro_usuario'))->name('register');
Route::get('/sobre', [SobreController::class, 'index'])->name('sobre');
Route::get('/quiz', [QuizCardapioController::class, 'index'])->name('quiz');
Route::redirect('/solicitacao_de_troca', '/solicitacao-de-troca');

Route::post('/contato', [ContatoController::class, 'enviar'])
    ->middleware('throttle:5,1')
    ->name('contato.enviar');

Route::middleware(LoginFuncionario::class)->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/falar-com-a-cozinha', [ContatoController::class, 'conversar'])->name('contato.cozinha');
    Route::post('/falar-com-a-cozinha', [ContatoController::class, 'enviar'])
        ->middleware('throttle:5,1')
        ->name('contato.cozinha.enviar');
    Route::get('/troca-almoco', [RefeitorioController::class, 'trocaAlmoco'])->name('troca_almoco');
    Route::get('/fale_com_a_lia', [LiaController::class, 'index'])->name('fale_com_a_lia');
    Route::get('/solicitacao-de-troca', [SolicitacaoController::class, 'index'])->name('solicitacao_de_troca');
    Route::post('/solicitacao-de-troca', [SolicitacaoController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('solicitacao_de_troca.store');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/teste', [TesteController::class, 'mostrarteste'])->name('teste');
});

Route::middleware(AdminMiddleware::class)->group(function () {
    Route::redirect('/funcionario', '/funcionarios')->name('funcionario');
    Route::get('/funcionarios', [FuncionarioController::class, 'index'])
        ->name('funcionarios.index');
    Route::resource('funcionarios', FuncionarioController::class)->except(['index']);
    Route::get('/cadastro_funcionario', fn () => redirect()->route('funcionarios.create'))->name('cadastro_funcionario');
    Route::get('/editar_funcionario/{funcionario}', [FuncionarioController::class, 'edit'])
        ->name('funcionarios.edit.legacy');
});
