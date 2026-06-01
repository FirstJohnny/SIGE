@extends('layouts.app')
@section('title', 'Enfermagem - FONTE DE SABER')
@section('content')
<div class="pt-32 pb-24 max-w-5xl mx-auto px-6 reveal">
    <h1 class="text-4xl md:text-5xl font-bold text-primary mb-6">Curso Técnico de Enfermagem</h1>
    <img src="{{ asset('assets/image/cursos/enfermagem-detalhe.jpg') }}" alt="Enfermagem" class="w-full rounded-2xl mb-8 shadow-lg" onerror="this.src='https://via.placeholder.com/1200x400?text=Enfermagem'">
    <div class="prose prose-lg text-neutral-600 max-w-none">
        <p>O Curso Técnico de Enfermagem forma profissionais para prestar cuidados de enfermagem em hospitais, clínicas, postos de saúde e domicílios, sempre sob supervisão de enfermeiros graduados.</p>
        <h2 class="text-2xl font-semibold text-primary mt-6">Duração</h2>
        <p>3 anos (6 semestres) + estágio supervisionado.</p>
        <h2 class="text-2xl font-semibold text-primary mt-6">Disciplinas</h2>
        <ul>
            <li>Fundamentos de Enfermagem</li>
            <li>Anatomia e Fisiologia</li>
            <li>Saúde Pública</li>
            <li>Urgência e Emergência</li>
            <li>Ética Profissional</li>
        </ul>
        <h2 class="text-2xl font-semibold text-primary mt-6">Campo de trabalho</h2>
        <p>Hospitais públicos e privados, centros de saúde, clínicas, programas comunitários.</p>
        <div class="bg-neutral-100 p-6 rounded-2xl mt-8">
            <h3 class="text-xl font-bold text-primary">Pré-requisitos</h3>
            <p>Certificado de conclusão do 9º ano (ou equivalente) e idade mínima de 15 anos.</p>
            <a href="#matricula" class="inline-block mt-4 bg-secondary text-white px-6 py-2 rounded-full hover:bg-secondary-dark transition">Pré-matrícula Online →</a>
        </div>
    </div>
</div>
@endsection