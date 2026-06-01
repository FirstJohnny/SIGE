@extends('layouts.app')

@section('title', 'Parcerias - FONTE DE SABER')

@section('content')
    <section class="relative bg-gradient-to-r from-primary to-primary-light pt-32 pb-16 md:pt-40 md:pb-20">
        <div class="absolute inset-0 bg-[url('assets/image/pattern.png')] opacity-10"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Nossas Parcerias</h1>
            <p class="text-white/90 text-lg max-w-2xl mx-auto">Trabalhamos em rede para oferecer as melhores oportunidades aos nossos alunos</p>
        </div>
    </section>

    <section class="py-20 bg-neutral-50">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid md:grid-cols-2 gap-8">
                @php
                    $parceiros = [
                        ['titulo' => 'Instituições de Ensino Superior', 'icon' => 'academic', 'items' => ['Universidade Agostinho Neto – Convénio para ingresso facilitado', 'Instituto Superior Politécnico Metropolitano – Estágios e visitas técnicas', 'Universidade Católica de Angola – Programas de capacitação docente'], 'bg' => 'from-blue-50 to-white'],
                        ['titulo' => 'Empresas e Laboratórios', 'icon' => 'building', 'items' => ['Hospital Josina Machel – Estágio para curso de Enfermagem', 'Laboratório de Análises Clínicas Germano – Práticas profissionais', 'Empresa de Electricidade de Luanda – Projectos de instalação'], 'bg' => 'from-green-50 to-white'],
                        ['titulo' => 'ONGs e Comunidade', 'icon' => 'users', 'items' => ['Fundação da Criança – Projectos sociais', 'Câmara Municipal do Cazenga – Feiras educativas'], 'bg' => 'from-amber-50 to-white'],
                        ['titulo' => 'Tecnologia Educacional', 'icon' => 'cog', 'items' => ['Google for Education – Ferramentas digitais', 'Khan Academy – Complemento pedagógico'], 'bg' => 'from-purple-50 to-white'],
                    ];
                @endphp
                @foreach($parceiros as $p)
                <div class="bg-gradient-to-br {{ $p['bg'] }} rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1" data-aos="fade-up">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 bg-secondary/20 rounded-xl flex items-center justify-center">
                            <x-ui.icon name="{{ $p['icon'] }}" class="w-6 h-6 text-secondary" />
                        </div>
                        <h2 class="text-xl font-bold text-primary">{{ $p['titulo'] }}</h2>
                    </div>
                    <ul class="space-y-3 text-neutral-600">
                        @foreach($p['items'] as $item)
                        <li class="flex items-start gap-2">
                            <x-ui.icon name="check" class="w-5 h-5 text-green-500 shrink-0 mt-0.5" />
                            <span>{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endforeach
            </div>
            <div class="mt-12 text-center bg-white rounded-2xl p-8 shadow-md border border-neutral-100" data-aos="fade-up">
                <h3 class="text-2xl font-bold text-primary mb-3">Seja nosso parceiro!</h3>
                <p class="text-neutral-600 mb-5">Entre em contacto connosco para propostas de colaboração.</p>
                <a href="{{ route('contactos') }}" class="inline-block bg-secondary text-white px-8 py-3 rounded-full hover:bg-secondary-dark transition shadow-md">Fale Connosco →</a>
            </div>
        </div>
    </section>
@endsection