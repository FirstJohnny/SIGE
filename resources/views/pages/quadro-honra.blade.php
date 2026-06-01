@extends('layouts.app')

@section('title', 'Quadro de Honra - FONTE DE SABER')

@section('content')
    <section class="relative bg-gradient-to-r from-primary to-primary-light pt-32 pb-16 md:pt-40 md:pb-20">
        <div class="absolute inset-0 bg-[url('assets/image/pattern.png')] opacity-10"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Quadro de Honra</h1>
            <p class="text-white/90 text-lg max-w-2xl mx-auto">Alunos que se destacaram pelo mérito académico</p>
        </div>
    </section>

    <section class="py-20 bg-neutral-50">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-12">
                <span class="text-secondary uppercase tracking-wider text-sm font-semibold">Reconhecimento</span>
                <h2 class="text-3xl md:text-4xl font-bold text-primary mt-2">Destaques do 1º Trimestre 2023/2024</h2>
                <div class="w-24 h-1 bg-secondary mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                    $honrados = [
                        ['name' => 'Breno B. Júnior de Almeida', 'class' => 'Sala dos 4 anos', 'grade' => '91,67%', 'image' => 'honra/breno.jpg'],
                        ['name' => 'Isaac Eurico Paulino', 'class' => 'Iniciação', 'grade' => '88,75%', 'image' => 'honra/isaac.jpg'],
                        ['name' => 'Elizângela L. P. Raimundo', 'class' => '1ª Classe', 'grade' => '84,55%', 'image' => 'honra/elizangela.jpg'],
                        ['name' => 'João M. Paca Mateus', 'class' => '2ª Classe', 'grade' => '87,27%', 'image' => 'honra/joao.jpg'],
                        ['name' => 'Ruth Bastos Kindande', 'class' => '3ª Classe', 'grade' => '73,64%', 'image' => 'honra/ruth.jpg'],
                        ['name' => 'Rafaela R. Gaspar Adão', 'class' => '4ª Classe', 'grade' => '69,17%', 'image' => 'honra/rafaela.jpg'],
                        ['name' => 'Daniel A. da Costa Camati', 'class' => '5ª Classe', 'grade' => '74,67%', 'image' => 'honra/daniel.jpg'],
                        ['name' => 'Edson J. C. Gonçalves', 'class' => '6ª Classe', 'grade' => '81,43%', 'image' => 'honra/edson.jpg'],
                    ];
                @endphp
                @foreach($honrados as $aluno)
                <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition group text-center p-6">
                    <div class="w-32 h-32 rounded-full bg-neutral-100 mx-auto overflow-hidden border-4 border-secondary mb-4">
                        <img src="{{ asset('assets/image/'.$aluno['image']) }}" alt="{{ $aluno['name'] }}" class="w-full h-full object-cover" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($aluno['name']) }}&background=0F172A&color=F59E0B'">
                    </div>
                    <h3 class="text-xl font-bold text-primary">{{ $aluno['name'] }}</h3>
                    <p class="text-secondary font-semibold">{{ $aluno['class'] }}</p>
                    <div class="mt-3 inline-flex items-center bg-gradient-to-r from-secondary to-accent text-white px-4 py-1 rounded-full text-lg font-bold">{{ $aluno['grade'] }}</div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-16">
                <p class="text-neutral-500 italic">"Juntos construímos um futuro melhor"</p>
            </div>
        </div>
    </section>
@endsection