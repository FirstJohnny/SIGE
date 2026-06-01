@extends('layouts.app')

@section('title', 'Cursos - FONTE DE SABER')

@section('content')
    <!-- Page Header -->
    <section class="relative bg-gradient-to-r from-primary to-primary-light pt-32 pb-16 md:pt-40 md:pb-20">
        <div class="absolute inset-0 bg-[url('assets/image/pattern.png')] opacity-10"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Nossos Cursos</h1>
            <p class="text-white/90 text-lg max-w-2xl mx-auto">
                Descubra os cursos oferecidos pelo Fonte de Saber e prepare-se para o futuro
            </p>
        </div>
    </section>

    <!-- Filter & Search Section -->
    <section class="sticky top-20 z-20 bg-white border-b border-neutral-200 py-6 shadow-sm">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="bg-neutral-50 rounded-2xl p-5 border border-neutral-200">
                <div class="flex flex-col md:flex-row gap-4 items-center">
                    <!-- Search -->
                    <div class="flex-1 w-full">
                        <div class="relative">
                            <x-ui.icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-neutral-400" />
                            <input type="text" id="courseSearchInput" 
                                   placeholder="Procurar por nome do curso, área ou descrição..."
                                   class="w-full pl-12 pr-4 py-3 rounded-full border border-neutral-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition bg-white">
                        </div>
                    </div>
                    <!-- Level Filter -->
                    <div class="w-full md:w-64">
                        <select id="levelFilterSelect" class="w-full px-4 py-3 rounded-full border border-neutral-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition bg-white text-neutral-700">
                            <option value="all">Todos os Níveis</option>
                            <option value="infantil">Educação Infantil</option>
                            <option value="fundamental">Ensino Fundamental</option>
                            <option value="medio">Ensino Médio</option>
                            <option value="tecnico">Ensino Técnico</option>
                        </select>
                    </div>
                    <!-- Clear Filters Button -->
                    <button id="clearFiltersBtn" class="w-full md:w-auto px-5 py-3 rounded-full bg-neutral-100 text-neutral-600 hover:bg-secondary hover:text-white transition flex items-center justify-center gap-2">
                        <x-ui.icon name="close" class="w-4 h-4" />
                        Limpar
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Grid -->
    <section class="py-20 bg-neutral-50">
        <div class="container mx-auto px-6 max-w-7xl">
            <div id="coursesGridContainer" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $cursos = [
                        [
                            'title' => 'Educação Infantil',
                            'level' => 'infantil',
                            'area' => 'Educação',
                            'description' => 'Desenvolvimento integral de crianças de 3 a 5 anos com metodologia lúdica e acolhedora.',
                            'duration' => '3 anos',
                            'image' => 'cursos/jardim.jpg',
                            'link' => route('curso.educacao-infantil'),
                        ],
                        [
                            'title' => 'Ensino Fundamental (1º ao 6º ano)',
                            'level' => 'fundamental',
                            'area' => 'Educação',
                            'description' => 'Base sólida em língua portuguesa, matemática, ciências e valores humanos.',
                            'duration' => '6 anos',
                            'image' => 'cursos/secundario.jpg',
                            'link' => route('curso.fundamental'),
                        ],
                        [
                            'title' => 'Ensino Secundário - 1º Ciclo (7ª a 9ª classe)',
                            'level' => 'medio',
                            'area' => 'Educação',
                            'description' => 'Formação geral com ênfase nas disciplinas estruturantes para continuidade dos estudos.',
                            'duration' => '3 anos',
                            'image' => 'cursos/secundaria.jpg',
                            'link' => route('curso.secundario'),
                        ],
                        [
                            'title' => 'Técnico de Análises Clínicas',
                            'level' => 'tecnico',
                            'area' => 'Saúde',
                            'description' => 'Formação prática para laboratórios de análises clínicas, hospitais e clínicas.',
                            'duration' => '3 anos',
                            'image' => 'cursos/analise.png',
                            'link' => route('curso.analises-clinicas'),
                        ],
                        [
                            'title' => 'Técnico de Enfermagem',
                            'level' => 'tecnico',
                            'area' => 'Saúde',
                            'description' => 'Cuidados de enfermagem, ética profissional e estágio em unidades de saúde.',
                            'duration' => '3 anos',
                            'image' => 'cursos/enfermagem.png',
                            'link' => route('curso.enfermagem'),
                        ],
                        [
                            'title' => 'Técnico de Farmácia',
                            'level' => 'tecnico',
                            'area' => 'Saúde',
                            'description' => 'Atuação em drogarias, farmácias hospitalares e indústria farmacêutica.',
                            'duration' => '3 anos',
                            'image' => 'cursos/farmacia.png',
                            'link' => route('curso.farmacia'),
                        ],
                        [
                            'title' => 'Técnico de Gestão Empresarial',
                            'level' => 'tecnico',
                            'area' => 'Gestão',
                            'description' => 'Administração, finanças, marketing e empreendedorismo.',
                            'duration' => '3 anos',
                            'image' => 'cursos/gestao.png',
                            'link' => route('curso.gestao'),
                        ],
                        [
                            'title' => 'Técnico de Redes e Sistemas Informáticos',
                            'level' => 'tecnico',
                            'area' => 'Tecnologia',
                            'description' => 'Infraestrutura de redes, administração de sistemas e segurança.',
                            'duration' => '3 anos',
                            'image' => 'cursos/informatica.png',
                            'link' => route('curso.informatica'),
                        ],
                        [
                            'title' => 'Técnico de Energia e Instalações Eléctricas',
                            'level' => 'tecnico',
                            'area' => 'Tecnologia',
                            'description' => 'Projectos eléctricos, manutenção industrial, energias renováveis.',
                            'duration' => '3 anos',
                            'image' => 'cursos/electricidade.png',
                            'link' => route('curso.electricidade'),
                        ],
                    ];
                @endphp

                @foreach($cursos as $curso)
                <div class="course-card-item bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group"
                     data-course-name="{{ strtolower($curso['title']) }}"
                     data-course-level="{{ $curso['level'] }}"
                     data-course-area="{{ strtolower($curso['area']) }}"
                     data-course-description="{{ strtolower($curso['description']) }}">
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ asset('assets/image/'.$curso['image']) }}" 
                             alt="{{ $curso['title'] }}"
                             class="w-full h-full object-cover transition duration-500 group-hover:scale-105"
                             onerror="this.src='https://placehold.co/600x400/0F172A/F59E0B?text={{ urlencode($curso['title']) }}'">
                        <div class="absolute top-4 right-4 bg-secondary text-white text-xs font-bold px-3 py-1 rounded-full z-10">
                            {{ $curso['level'] === 'tecnico' ? 'Técnico' : ($curso['level'] === 'infantil' ? 'Infantil' : ($curso['level'] === 'fundamental' ? 'Fundamental' : 'Médio')) }}
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-primary mb-2">{{ $curso['title'] }}</h3>
                        <p class="text-neutral-500 text-sm mb-4">{{ $curso['description'] }}</p>
                        <div class="flex justify-between items-center pt-4 border-t border-neutral-100">
                            <span class="flex items-center gap-2 text-neutral-500 text-sm">
                                <x-ui.icon name="calendar" class="w-4 h-4 text-secondary" />
                                {{ $curso['duration'] }}
                            </span>
                            <a href="{{ $curso['link'] }}" class="bg-primary text-white px-5 py-2 rounded-full text-sm font-semibold hover:bg-primary-light transition shadow-md">
                                Ver Detalhes
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- No Results Message -->
            <div id="noResultsMessage" class="hidden text-center py-16">
                <div class="bg-white rounded-2xl p-8 max-w-md mx-auto shadow-md">
                    <x-ui.icon name="search" class="w-16 h-16 text-neutral-300 mx-auto mb-4" />
                    <h3 class="text-xl font-bold text-neutral-700 mb-2">Nenhum curso encontrado</h3>
                    <p class="text-neutral-500 mb-4">Experimente ajustar os filtros ou pesquisar por outro termo.</p>
                    <button onclick="resetCoursesFilters()" class="bg-secondary text-white px-5 py-2 rounded-full hover:bg-secondary-dark transition">
                        Limpar Filtros
                    </button>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('courseSearchInput');
        const levelSelect = document.getElementById('levelFilterSelect');
        const clearBtn = document.getElementById('clearFiltersBtn');
        const cards = document.querySelectorAll('.course-card-item');
        const noResults = document.getElementById('noResultsMessage');

        function filterCourses() {
            const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
            const levelVal = levelSelect ? levelSelect.value : 'all';
            let visibleCount = 0;

            cards.forEach(card => {
                const name = card.getAttribute('data-course-name') || '';
                const level = card.getAttribute('data-course-level') || '';
                const area = card.getAttribute('data-course-area') || '';
                const description = card.getAttribute('data-course-description') || '';

                const matchesSearch = query === '' || name.includes(query) || area.includes(query) || description.includes(query);
                const matchesLevel = levelVal === 'all' || level === levelVal;

                if (matchesSearch && matchesLevel) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (visibleCount === 0) {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        }

        if (searchInput) searchInput.addEventListener('input', filterCourses);
        if (levelSelect) levelSelect.addEventListener('change', filterCourses);
        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                if (searchInput) searchInput.value = '';
                if (levelSelect) levelSelect.value = 'all';
                filterCourses();
            });
        }

        window.resetCoursesFilters = function() {
            if (searchInput) searchInput.value = '';
            if (levelSelect) levelSelect.value = 'all';
            filterCourses();
        };

        // Initial filter
        filterCourses();
    });
</script>
@endpush