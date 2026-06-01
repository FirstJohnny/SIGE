@extends('layouts.app')
@section('title', 'Energia e Instalações Eléctricas - FONTE DE SABER')
@section('content')
<div class="pt-32 pb-24 max-w-5xl mx-auto px-6 reveal">
    <h1 class="text-4xl md:text-5xl font-bold text-primary mb-6">Curso Técnico de Energia e Instalações Eléctricas</h1>
    <img src="{{ asset('assets/image/cursos/electricidade-detalhe.jpg') }}" alt="Electricidade" class="w-full rounded-2xl mb-8 shadow-lg" onerror="this.src='https://via.placeholder.com/1200x400?text=Electricidade'">
    <div class="prose prose-lg text-neutral-600 max-w-none">
        <p>Forma técnicos capacitados para projectar, instalar e manter sistemas eléctricos residenciais, comerciais e industriais, além de trabalhar com energias renováveis.</p>
        <h2 class="text-2xl font-semibold text-primary mt-6">Duração</h2>
        <p>2 anos (4 semestres) + estágio.</p>
        <h2 class="text-2xl font-semibold text-primary mt-6">Disciplinas</h2>
        <ul>
            <li>Electrónica Básica</li>
            <li>Instalações Eléctricas</li>
            <li>Máquinas Eléctricas</li>
            <li>Comandos Eléctricos</li>
            <li>Energias Renováveis</li>
        </ul>
        <h2 class="text-2xl font-semibold text-primary mt-6">Campo de trabalho</h2>
        <p>Empresas de instalação, indústrias, manutenção predial, projectos de electrificação rural, empresas de energia solar.</p>
        <div class="bg-neutral-100 p-6 rounded-2xl mt-8">
            <h3 class="text-xl font-bold text-primary">Pré-requisitos</h3>
            <p>Certificado de conclusão do 9º ano (ou equivalente) e idade mínima de 15 anos.</p>
            <a href="#matricula" class="inline-block mt-4 bg-secondary text-white px-6 py-2 rounded-full hover:bg-secondary-dark transition">Pré-matrícula Online →</a>
        </div>
    </div>
</div>
@endsection