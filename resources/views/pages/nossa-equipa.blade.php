@extends('layouts.app')

@section('title', 'Nossa Equipa - FONTE DE SABER')

@section('content')
    <!-- Page Header -->
    <section class="relative bg-gradient-to-r from-primary to-primary-light pt-32 pb-16 md:pt-40 md:pb-20">
        <div class="absolute inset-0 bg-[url('assets/image/pattern.png')] opacity-10"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Nossa Equipa</h1>
            <p class="text-white/90 text-lg max-w-2xl mx-auto">
                Profissionais altamente qualificados e dedicados à excelência de ensino no Fonte de Saber
            </p>
        </div>
    </section>

    <!-- Filter & Search Section -->
    <section class="py-12 bg-white border-b border-neutral-200 sticky top-20 z-20 shadow-sm">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="flex flex-col md:flex-row gap-6 justify-between items-center">
                <!-- Search input -->
                <div class="w-full md:w-96">
                    <div class="relative">
                        <x-ui.icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-neutral-400" />
                        <input type="text" id="teamSearchInput" 
                               placeholder="Procurar por nome, cargo ou biografia..."
                               class="w-full pl-12 pr-4 py-3 rounded-full border border-neutral-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition">
                    </div>
                </div>
                <!-- Filter buttons -->
                <div class="flex flex-wrap gap-2 justify-center">
                    <button data-filter="all" class="filter-btn active px-5 py-2 rounded-full bg-secondary text-white font-medium transition hover:bg-secondary-dark">Todos</button>
                    <button data-filter="direcao" class="filter-btn px-5 py-2 rounded-full bg-neutral-100 text-neutral-700 font-medium transition hover:bg-secondary hover:text-white">Direcção</button>
                    <button data-filter="coordenacao" class="filter-btn px-5 py-2 rounded-full bg-neutral-100 text-neutral-700 font-medium transition hover:bg-secondary hover:text-white">Coordenação</button>
                    <button data-filter="docentes" class="filter-btn px-5 py-2 rounded-full bg-neutral-100 text-neutral-700 font-medium transition hover:bg-secondary hover:text-white">Docentes</button>
                    <button data-filter="administrativo" class="filter-btn px-5 py-2 rounded-full bg-neutral-100 text-neutral-700 font-medium transition hover:bg-secondary hover:text-white">Administrativo</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-20 bg-neutral-50">
        <div class="container mx-auto px-6 max-w-7xl">
            <div id="teamContainer" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $team = [
                        [
                            'name' => 'Dra. Makiadi Nzau',
                            'role' => 'Director Geral',
                            'department' => 'direcao',
                            'bio' => 'Licenciada em Ciências da Educação, com mais de 15 anos de experiência na gestão escolar. Responsável pela visão estratégica e excelência pedagógica da instituição.',
                            'image' => 'equipa/dg.png',
                            'id' => 1,
                        ],
                        [
                            'name' => 'Dr. João da Silva',
                            'role' => 'Director Pedagógico',
                            'department' => 'direcao',
                            'bio' => 'Mestre em Ensino de Ciências. Coordena a formação contínua dos professores e a implementação de metodologias activas.',
                            'image' => 'equipa/director-pedagogico.jpg',
                            'id' => 2,
                        ],
                        [
                            'name' => 'Prof. Medina',
                            'role' => 'Coordenadora do curso de Enfermagem',
                            'department' => 'coordenacao',
                            'bio' => 'Enfermeira especialista com vasta experiência hospitalar. Lidera os cursos de Enfermagem, Análises Clínicas e Farmácia.',
                            'image' => 'equipa/coordenador1.png',
                            'id' => 3,
                        ],
                        [
                            'name' => 'Prof. Dionisio Simão',
                            'role' => 'Coordenador do Curso de GSI',
                            'department' => 'coordenacao',
                            'bio' => 'Engenheiro Electrotécnico, responsável pelo curso de Informática. Promove parcerias com empresas para estágios.',
                            'image' => 'equipa/coordenador-tecnico.jpg',
                            'id' => 4,
                        ],
                        [
                            'name' => 'Prof. Mateus Miala',
                            'role' => 'Coordenador do Curso de EIE',
                            'department' => 'coordenacao',
                            'bio' => 'Engenheiro Electrotécnico, responsável pelo curso de Electricidade. Promove parcerias com empresas para estágios.',
                            'image' => 'equipa/coordenador2.png',
                            'id' => 4,
                        ],
                        [
                            'name' => 'Profa. Helena Lopes',
                            'role' => 'Docente de Língua Portuguesa',
                            'department' => 'docentes',
                            'bio' => 'Licenciada em Letras, com especialização em Metodologias do Ensino. Apaixonada por leitura e escrita criativa.',
                            'image' => 'equipa/docente-portugues.jpg',
                            'id' => 5,
                        ],
                        [
                            'name' => 'Prof. Manuel Santos',
                            'role' => 'Docente de Matemática',
                            'department' => 'docentes',
                            'bio' => 'Engenheiro de formação, com mais de 10 anos de experiência no ensino secundário. Torna a matemática prática e interessante.',
                            'image' => 'equipa/docente-matematica.jpg',
                            'id' => 6,
                        ],
                        [
                            'name' => 'Dra. Fernanda Gomes',
                            'role' => 'Secretária Académica',
                            'department' => 'administrativo',
                            'bio' => 'Responsável pela gestão de matrículas, documentação e atendimento aos pais. Sempre disponível para esclarecer dúvidas.',
                            'image' => 'equipa/secretaria.jpg',
                            'id' => 7,
                        ],
                        [
                            'name' => 'Sr. Paulo Rocha',
                            'role' => 'Assistente de Laboratório',
                            'department' => 'administrativo',
                            'bio' => 'Técnico de laboratório com formação em segurança e boas práticas. Apoia os alunos nas aulas práticas.',
                            'image' => 'equipa/laboratorio.jpg',
                            'id' => 8,
                        ],
                    ];
                @endphp

                @foreach($team as $member)
                <div class="team-member-item bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group"
                     data-name="{{ strtolower($member['name']) }}"
                     data-role="{{ strtolower($member['role']) }}"
                     data-bio="{{ strtolower($member['bio']) }}"
                     data-department="{{ $member['department'] }}">
                    <div class="h-72 overflow-hidden bg-neutral-100 flex items-center justify-center">
                        <img src="{{ asset('assets/image/'.$member['image']) }}" 
                             alt="{{ $member['name'] }}"
                             class="w-full h-full object-cover transition duration-500 group-hover:scale-105"
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($member['name']) }}&size=300&background=0F172A&color=F59E0B'">
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold text-primary">{{ $member['name'] }}</h3>
                        <p class="text-secondary font-semibold text-sm mb-2">{{ $member['role'] }}</p>
                        <div class="w-16 h-0.5 bg-secondary mx-auto my-3"></div>
                        <p class="text-neutral-600 text-sm leading-relaxed">{{ $member['bio'] }}</p>
                        <div class="mt-4 pt-3 border-t border-neutral-100 flex justify-center gap-4">
                            <a href="#" class="text-neutral-400 hover:text-secondary transition" title="E-mail">
                                <x-ui.icon name="email" class="w-5 h-5" />
                            </a>
                            <a href="#" class="text-neutral-400 hover:text-secondary transition" title="Contacto">
                                <x-ui.icon name="phone" class="w-5 h-5" />
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Mensagem "nenhum resultado" -->
            <div id="noResultsContainer" class="hidden text-center py-12">
                <div class="bg-white rounded-2xl p-8 max-w-md mx-auto shadow-md">
                    <x-ui.icon name="user-group" class="w-16 h-16 text-neutral-300 mx-auto mb-4" />
                    <h3 class="text-xl font-bold text-neutral-700 mb-2">Nenhum membro encontrado</h3>
                    <p class="text-neutral-500 mb-4">Não encontramos profissionais com os termos pesquisados. Tente ajustar os filtros.</p>
                    <button onclick="resetFilters()" class="bg-secondary text-white px-5 py-2 rounded-full hover:bg-secondary-dark transition">
                        Limpar Pesquisa
                    </button>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('teamSearchInput');
        const filterBtns = document.querySelectorAll('.filter-btn');
        const teamItems = document.querySelectorAll('.team-member-item');
        const noResults = document.getElementById('noResultsContainer');
        let currentFilter = 'all';
        let currentSearch = '';

        function filterAndSearch() {
            let visibleCount = 0;
            teamItems.forEach(item => {
                const department = item.dataset.department;
                const name = item.dataset.name || '';
                const role = item.dataset.role || '';
                const bio = item.dataset.bio || '';
                
                const matchesFilter = (currentFilter === 'all' || department === currentFilter);
                const matchesSearch = currentSearch === '' || 
                    name.includes(currentSearch) || 
                    role.includes(currentSearch) || 
                    bio.includes(currentSearch);
                
                if (matchesFilter && matchesSearch) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            if (visibleCount === 0) {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        }

        // Search input event
        searchInput.addEventListener('input', function(e) {
            currentSearch = e.target.value.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
            filterAndSearch();
        });

        // Filter button clicks
        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(b => {
                    b.classList.remove('bg-secondary', 'text-white');
                    b.classList.add('bg-neutral-100', 'text-neutral-700');
                });
                this.classList.remove('bg-neutral-100', 'text-neutral-700');
                this.classList.add('bg-secondary', 'text-white');
                currentFilter = this.dataset.filter;
                filterAndSearch();
            });
        });

        window.resetFilters = function() {
            searchInput.value = '';
            currentSearch = '';
            currentFilter = 'all';
            filterBtns.forEach(btn => {
                btn.classList.remove('bg-secondary', 'text-white');
                btn.classList.add('bg-neutral-100', 'text-neutral-700');
                if (btn.dataset.filter === 'all') {
                    btn.classList.remove('bg-neutral-100', 'text-neutral-700');
                    btn.classList.add('bg-secondary', 'text-white');
                }
            });
            filterAndSearch();
        };
    });
</script>
@endpush