@extends('layouts.app')

@section('title', 'Serviços - FONTE DE SABER')

@section('content')
    <section class="relative bg-gradient-to-r from-primary to-primary-light pt-32 pb-16 md:pt-40 md:pb-20">
        <div class="absolute inset-0 bg-[url('assets/image/pattern.png')] opacity-10"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Serviços</h1>
            <p class="text-white/90 text-lg max-w-2xl mx-auto">O que oferecemos para apoiar a sua jornada educacional</p>
        </div>
    </section>

    <section class="py-20 bg-neutral-50">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $servicos = [
                        ['title' => 'Biblioteca Online', 'icon' => 'book', 'desc' => 'Acesso a milhares de títulos e recursos digitais para alunos e professores.', 'link' => '#'],
                        ['title' => 'Secretaria Virtual', 'icon' => 'clipboard', 'desc' => 'Solicite documentos, certidões e acompanhe processos sem sair de casa.', 'link' => '#'],
                        ['title' => 'Sistema de Matrículas Online', 'icon' => 'academic', 'desc' => 'Pré-matrícula e renovação de matrícula de forma rápida e segura.', 'link' => '#'],
                        ['title' => 'Apoio Psicológico', 'icon' => 'heart', 'desc' => 'Atendimento especializado para alunos e familiares.', 'link' => '#'],
                        ['title' => 'Transporte Escolar', 'icon' => 'location', 'desc' => 'Rotas seguras e confortáveis para seus filhos.', 'link' => '#'],
                        ['title' => 'Refeitório e Nutrição', 'icon' => 'cash', 'desc' => 'Alimentação balanceada e acompanhamento nutricional.', 'link' => '#'],
                    ];
                @endphp
                @foreach($servicos as $servico)
                <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition group text-center">
                    <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-secondary transition">
                        <x-ui.icon name="{{ $servico['icon'] }}" class="w-8 h-8 text-secondary group-hover:text-white transition" />
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-2">{{ $servico['title'] }}</h3>
                    <p class="text-neutral-500 text-sm mb-4">{{ $servico['desc'] }}</p>
                    <a href="{{ $servico['link'] }}" class="text-secondary font-medium inline-flex items-center gap-1">Saber mais →</a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection