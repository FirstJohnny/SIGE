<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function sobre()
    {
        return view('pages.sobre');
    }

    public function cursos()
    {
        return view('pages.cursos');
    }

    public function parcerias()
    {
        return view('pages.parcerias');
    }

    public function politicaPrivacidade()
    {
        return view('pages.politica-privacidade');
    }

    // Páginas de detalhe dos cursos
    public function cursoAnalisesClinicas()
    {
        return view('pages.cursos.analises-clinicas');
    }

    public function cursoEnfermagem()
    {
        return view('pages.cursos.enfermagem');
    }

    public function cursoFarmacia()
    {
        return view('pages.cursos.farmacia');
    }

    public function cursoGestao()
    {
        return view('pages.cursos.gestao');
    }

    public function cursoInformatica()
    {
        return view('pages.cursos.informatica');
    }

    public function cursoElectricidade()
    {
        return view('pages.cursos.electricidade');
    }
    public function nossaEquipa()
    {
        return view('pages.nossa-equipa');
    }
    public function noticias()
    {
        return view('pages.noticias');
    }

    public function eventos()
    {
        return view('pages.eventos');
    }

    public function galeria()
    {
        return view('pages.galeria');
    }

    public function quadroHonra()
    {
        return view('pages.quadro-honra');
    }

    public function servicos()
    {
        return view('pages.servicos');
    }
    public function matriculas()
    {
        return view('pages.matriculas');
    }
    public function contactos()
    {
        return view('pages.contacto');
    }
    public function documentos()
    {
        return view('pages.documentos');
    }
    public function emolumentos()
    {
        return view('pages.emolumentos');
    }
}
