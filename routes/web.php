<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sobre', [HomeController::class, 'sobre'])->name('sobre');
Route::get('/corpo-docente', [HomeController::class, 'corpoDocente'])->name('corpo-docente');
Route::get('/parcerias', [HomeController::class, 'parcerias'])->name('parcerias');
Route::get('/politica-privacidade', [HomeController::class, 'politicaPrivacidade'])->name('politica-privacidade');
Route::get('/contactos', [HomeController::class, 'contactos'])->name('contactos');

Route::post('/newsletter/subscribe', [HomeController::class, 'newsletterSubscribe'])->name('newsletter.subscribe');

// Páginas institucionais
Route::get('/nossa-equipa', [HomeController::class, 'nossaEquipa'])->name('nossa-equipa');

// Académico
Route::get('/documentos', [HomeController::class, 'documentos'])->name('documentos');
Route::get('/emolumentos', [HomeController::class, 'emolumentos'])->name('emolumentos');

// Comunidade
Route::get('/eventos', [HomeController::class, 'eventos'])->name('eventos');
Route::get('/galeria', [HomeController::class, 'galeria'])->name('galeria');
Route::get('/noticias', [HomeController::class, 'noticias'])->name('noticias');
Route::get('/quadro-honra', [HomeController::class, 'quadroHonra'])->name('quadro-honra');
Route::get('/servicos', [HomeController::class, 'servicos'])->name('servicos');

// Área restrita (login)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/cursos', [HomeController::class, 'cursos'])->name('cursos');
Route::get('/curso/analises-clinicas', [HomeController::class, 'cursoAnalisesClinicas'])->name('curso.analises-clinicas');
Route::get('/curso/enfermagem', [HomeController::class, 'cursoEnfermagem'])->name('curso.enfermagem');
Route::get('/curso/farmacia', [HomeController::class, 'cursoFarmacia'])->name('curso.farmacia');
Route::get('/curso/gestao', [HomeController::class, 'cursoGestao'])->name('curso.gestao');
Route::get('/curso/informatica', [HomeController::class, 'cursoInformatica'])->name('curso.informatica');
Route::get('/curso/electricidade', [HomeController::class, 'cursoElectricidade'])->name('curso.electricidade');


// Adicione no web.php
Route::get('/curso/educacao-infantil', [HomeController::class, 'cursoEducacaoInfantil'])->name('curso.educacao-infantil');
Route::get('/curso/fundamental', [HomeController::class, 'cursoFundamental'])->name('curso.fundamental');
Route::get('/curso/secundario', [HomeController::class, 'cursoSecundario'])->name('curso.secundario');

// Matricula
Route::get('/matriculas', [HomeController::class, 'matriculas'])->name('matriculas');
Route::post('/matriculas/submit', [HomeController::class, 'submitMatricula'])->name('matriculas.submit');

Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'authenticate'])->name('login.authenticate');

//



    Route::get('/superadmin', [DashboardController::class, 'superadmin'])->name('superadmin.dashboard');
    Route::get('/admin', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/director-geral', [DashboardController::class, 'directorGeral'])->name('director-geral.dashboard.');
    Route::get('/director-pedagogico', [DashboardController::class, 'directorPedagogico'])->name('director-pedagogico.dashboard');
    Route::get('/secretaria', [DashboardController::class, 'secretaria'])->name('secretaria.dashboard');
    Route::get('/secretaria-administrativa', [DashboardController::class, 'secretariaAdministrativa'])->name('secretaria-administrativa.dashboard');
    Route::get('/secretaria-pedagogica', [DashboardController::class, 'secretariaPedagogica'])->name('secretaria-pedagogica.dashboard');
    Route::get('/professor', [DashboardController::class, 'professor'])->name('professor.dashboard');
    Route::get('/aluno', [DashboardController::class, 'aluno'])->name('aluno.dashboard');
    Route::get('/encarregado', [DashboardController::class, 'encarregado'])->name('encarregado.dashboard');
