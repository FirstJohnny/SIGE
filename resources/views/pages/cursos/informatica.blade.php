@extends('layouts.app')
@section('title', 'Redes e Sistemas Informáticos - FONTE DE SABER')
@section('content')
<div class="pt-32 pb-24 max-w-5xl mx-auto px-6 reveal">
    <h1 class="text-4xl md:text-5xl font-bold text-primary mb-6">Curso Técnico de Redes e Sistemas Informáticos</h1>
    <img src="{{ asset('assets/image/cursos/informatica-detalhe.jpg') }}" alt="Informática" class="w-full rounded-2xl mb-8 shadow-lg" onerror="this.src='https://via.placeholder.com/1200x400?text=Redes+e+Sistemas'">
    <div class="prose prose-lg text-neutral-600 max-w-none">
        <p>Prepara técnicos para instalar, configurar e administrar redes de computadores, sistemas operacionais e infraestrutura de TI.</p>
        <h2 class="text-2xl font-semibold text-primary mt-6">Duração</h2>
        <p>2 anos (4 semestres) + estágio.</p>
        <h2 class="text-2xl font-semibold text-primary mt-6">Disciplinas</h2>
        <ul>
            <li>Fundamentos de Redes</li>
            <li>Administração de Servidores</li>
            <li>Segurança da Informação</li>
            <li>Manutenção de Computadores</li>
            <li>Banco de Dados</li>
        </ul>
        <h2 class="text-2xl font-semibold text-primary mt-6">Campo de trabalho</h2>
        <p>Empresas de tecnologia, provedores de internet, suporte técnico, administração de redes em órgãos públicos e privados.</p>
        <div class="bg-neutral-100 p-6 rounded-2xl mt-8">
            <h3 class="text-xl font-bold text-primary">Pré-requisitos</h3>
            <p>Certificado de conclusão do 9º ano (ou equivalente) e idade mínima de 15 anos.</p>
            <a href="#matricula" class="inline-block mt-4 bg-secondary text-white px-6 py-2 rounded-full hover:bg-secondary-dark transition">Pré-matrícula Online →</a>
        </div>
    </div>
</div>
@endsection