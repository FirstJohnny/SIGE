@extends('layouts.app')

@section('title', 'Sobre Nós - FONTE DE SABER')

@section('content')
    <!-- Breadcrumb / Page Header -->
    <section class="relative bg-gradient-to-r from-primary to-primary-light pt-32 pb-16 md:pt-40 md:pb-20">
        <div class="absolute inset-0 bg-[url('assets/image/pattern.png')] opacity-10"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Sobre o Fonte de Saber</h1>
            <nav class="inline-flex items-center gap-2 text-white/80">
                <a href="{{ route('home') }}" class="hover:text-secondary transition">Início</a>
                <x-ui.icon name="chevron-down" class="w-4 h-4 -rotate-90" />
                <span class="text-secondary">Sobre Nós</span>
            </nav>
        </div>
    </section>

    <!-- Introdução / Quem Somos -->
    <section class="py-20 bg-white reveal">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="text-secondary uppercase tracking-wider text-sm font-semibold">Quem Somos</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-primary mt-2 mb-6">
                        O nosso compromisso com a <span class="text-secondary">educação de excelência</span>
                    </h2>
                    <p class="text-neutral-600 leading-relaxed mb-4">
                        O Complexo Escolar Privado Fonte de Saber é uma instituição de ensino angolana fundada em 2018, 
                        com o objetivo de oferecer educação de qualidade desde o Jardim de Infância até ao Ensino Médio Técnico Profissional.
                    </p>
                    <p class="text-neutral-600 leading-relaxed mb-4">
                        Localizado no município do Cazenga, em Luanda, a nossa escola destaca-se pelo corpo docente qualificado, 
                        infraestrutura moderna e metodologias inovadoras que preparam os alunos para os desafios do mundo contemporâneo.
                    </p>
                    <p class="text-neutral-600 leading-relaxed">
                        Formamos cidadãos competentes, éticos e preparados para o futuro, desenvolvendo competências académicas, 
                        sociais e emocionais.
                    </p>
                </div>
                <div class="relative">
                    <div class="rounded-2xl overflow-hidden shadow-xl">
                        <img src="{{ asset('assets/image/sobre/equipa.jpg') }}" 
                             alt="Fachada do Colégio Fonte de Saber" 
                             class="w-full h-auto object-cover"
                             onerror="this.src='https://placehold.co/600x400/0F172A/F59E0B?text=Fachada+Fonte+de+Saber'">
                    </div>
                    <div class="absolute -bottom-6 -left-6 bg-white rounded-xl shadow-lg p-4 max-w-[220px] border border-neutral-100">
                        <div class="flex items-center gap-3">
                            <div class="bg-secondary/20 p-3 rounded-full">
                                <x-ui.icon name="academic" class="w-6 h-6 text-secondary" />
                            </div>
                            <div>
                                <p class="font-bold text-neutral-900 text-lg">+5 anos</p>
                                <p class="text-xs text-neutral-500">de experiência</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Números do Colégio -->
    <section class="py-20 bg-neutral-50 reveal">
        <div class="container mx-auto px-6 max-w-7xl">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-primary mb-12">O Fonte de Saber em Números</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white rounded-2xl p-6 text-center shadow-md hover:shadow-xl transition">
                    <div class="text-4xl md:text-5xl font-bold text-secondary mb-2">+5</div>
                    <div class="text-neutral-600 text-sm font-medium">Anos de Excelência</div>
                </div>
                <div class="bg-white rounded-2xl p-6 text-center shadow-md hover:shadow-xl transition">
                    <div class="text-4xl md:text-5xl font-bold text-secondary mb-2">+1500</div>
                    <div class="text-neutral-600 text-sm font-medium">Alunos Formados</div>
                </div>
                <div class="bg-white rounded-2xl p-6 text-center shadow-md hover:shadow-xl transition">
                    <div class="text-4xl md:text-5xl font-bold text-secondary mb-2">12</div>
                    <div class="text-neutral-600 text-sm font-medium">Cursos Técnicos e Níveis</div>
                </div>
                <div class="bg-white rounded-2xl p-6 text-center shadow-md hover:shadow-xl transition">
                    <div class="text-4xl md:text-5xl font-bold text-secondary mb-2">4</div>
                    <div class="text-neutral-600 text-sm font-medium">Laboratórios Especializados</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Missão, Visão, Valores -->
    <section class="py-20 bg-white reveal">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center p-6 rounded-2xl bg-neutral-50 border border-neutral-200">
                    <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <x-ui.icon name="academic" class="w-8 h-8 text-secondary" />
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Missão</h3>
                    <p class="text-neutral-600">Formar cidadãos competentes, éticos e preparados para os desafios do futuro, através de uma metodologia inovadora e corpo docente qualificado.</p>
                </div>
                <div class="text-center p-6 rounded-2xl bg-neutral-50 border border-neutral-200">
                    <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <x-ui.icon name="trophy" class="w-8 h-8 text-secondary" />
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Visão</h3>
                    <p class="text-neutral-600">Ser referência em educação técnico-profissional em Angola, reconhecida pela excelência académica e formação integral dos alunos.</p>
                </div>
                <div class="text-center p-6 rounded-2xl bg-neutral-50 border border-neutral-200">
                    <div class="w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <x-ui.icon name="heart" class="w-8 h-8 text-secondary" />
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Valores</h3>
                    <p class="text-neutral-600">Excelência, Ética, Inovação e Compromisso social – princípios que guiam todas as nossas práticas educativas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Estrutura Organizacional (simplificada) -->
    <section class="py-20 bg-neutral-50 reveal">
        <div class="container mx-auto px-6 max-w-5xl">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-primary mb-12">Estrutura Organizacional</h2>
            <div class="bg-white rounded-2xl p-8 shadow-md border border-neutral-200">
                <div class="grid md:grid-cols-2 gap-8 text-center">
                    <div>
                        <div class="text-secondary font-bold text-lg mb-2">Direcção Geral</div>
                        <div class="h-px bg-neutral-200 w-16 mx-auto my-2"></div>
                        <p class="text-neutral-600 text-sm">Gestão estratégica e administrativa</p>
                    </div>
                    <div>
                        <div class="text-secondary font-bold text-lg mb-2">Coordenação Pedagógica</div>
                        <div class="h-px bg-neutral-200 w-16 mx-auto my-2"></div>
                        <p class="text-neutral-600 text-sm">Supervisão didática e formação de professores</p>
                    </div>
                    <div>
                        <div class="text-secondary font-bold text-lg mb-2">Corpo Docente</div>
                        <div class="h-px bg-neutral-200 w-16 mx-auto my-2"></div>
                        <p class="text-neutral-600 text-sm">Profissionais qualificados por nível de ensino</p>
                    </div>
                    <div>
                        <div class="text-secondary font-bold text-lg mb-2">Secretaria e Apoio</div>
                        <div class="h-px bg-neutral-200 w-16 mx-auto my-2"></div>
                        <p class="text-neutral-600 text-sm">Atendimento, matrículas e suporte logístico</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nossa Localização -->
    <section class="py-20 bg-white reveal">
        <div class="container mx-auto px-6 max-w-7xl">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-primary mb-12">Nossa Presença</h2>
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <x-ui.icon name="location" class="w-6 h-6 text-secondary" />
                        <h3 class="text-2xl font-semibold text-primary">Unidade Única</h3>
                    </div>
                    <p class="text-neutral-600 mb-4">O Complexo Escolar Privado Fonte de Saber está localizado numa região central do município do Cazenga, facilitando o acesso de alunos de diversas áreas de Luanda.</p>
                    <div class="bg-neutral-100 p-4 rounded-xl">
                        <p class="font-mono text-neutral-800"><strong>Endereço:</strong> Município do Cazenga, Avenida Ngalo-Kilungu, Kilolo-Kawele</p>
                        <p class="font-mono text-neutral-800 mt-1">Entrada entre Shopping Lindeza e a Igreja Católica Bom Pastor</p>
                    </div>
                </div>
                <div class="rounded-2xl overflow-hidden shadow-lg h-64 md:h-80">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2323.1121053044103!2d13.321080585145822!3d-8.790193018527953!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1a51f18b211e5fa9%3A0xd2f0baffb24c5be4!2sComplexo%20Escolar%20Privado%20Fonte%20de%20Saber!5e0!3m2!1spt-PT!2sau!4v1779952401606!5m2!1spt-PT!2sau" 
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Oferta Educativa (cards) -->
    <section class="py-20 bg-neutral-50 reveal">
        <div class="container mx-auto px-6 max-w-7xl">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-primary mb-12">Oferta Educativa</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition group">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('assets/image/cursos/jardim.jpg') }}" alt="Ensino Primário" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.src='https://placehold.co/400x300/0F172A/F59E0B?text=Ensino+Primário'">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-primary mb-2">Ensino Primário</h3>
                        <p class="text-neutral-600">Educação de base sólida para crianças, com foco no desenvolvimento integral nas áreas cognitiva, social e emocional.</p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition group">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('assets/image/cursos/secundaria.jpg') }}" alt="Ensino Secundário" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.src='https://placehold.co/400x300/1E293B/F59E0B?text=Ensino+Secundário'">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-primary mb-2">Ensino Secundário</h3>
                        <p class="text-neutral-600">I e II Ciclos do Ensino Secundário, preparando os alunos para o ingresso no ensino superior e para a vida profissional.</p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition group">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('assets/image/cursos/medio.jpg') }}" alt="Ensino Técnico-Profissional" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.src='https://placehold.co/400x300/374151/F59E0B?text=Ensino+Técnico'">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-primary mb-2">Ensino Técnico-Profissional</h3>
                        <p class="text-neutral-600">Cursos técnicos nas áreas de Saúde, Informática, Electricidade e Gestão, com laboratórios modernos e estágio garantido.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection