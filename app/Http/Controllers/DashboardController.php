<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function superadmin() { return view('superadmin.dashboard'); }
    public function admin() { return view('admin.dashboard'); }
    public function directorGeral() { return view('director-geral.dashboard'); }
    public function directorPedagogico() { return view('director-pedagogico.dashboard'); }
    public function secretaria() { return view('secretaria.dashboard'); }
    public function secretariaAdministrativa() { return view('secretaria-administrativa.dashboard'); }
    public function secretariaPedagogica() { return view('secretaria-pedagogica.dashboard'); }
    public function professor() { return view('professor.dashboard'); }
    public function aluno() { return view('aluno.dashboard'); }
    public function encarregado() { return view('encarregado.dashboard'); }
}