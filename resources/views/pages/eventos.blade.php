@extends('layouts.app')

@section('title', 'Eventos - FONTE DE SABER')

@section('content')
    <!-- Page Header igual à das notícias (adaptar título) -->
    <section class="relative bg-gradient-to-r from-primary to-primary-light pt-32 pb-16 md:pt-40 md:pb-20">
        <div class="absolute inset-0 bg-[url('assets/image/pattern.png')] opacity-10"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Eventos</h1>
            <p class="text-white/90 text-lg max-w-2xl mx-auto">Participe dos nossos eventos e celebrações</p>
        </div>
    </section>

    <!-- Filter -->
    <section class="sticky top-20 z-20 bg-white border-b border-neutral-200 py-6 shadow-sm">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="bg-neutral-50 rounded-2xl p-5 border border-neutral-200">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <div class="relative">
                            <x-ui.icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-neutral-400" />
                            <input type="text" id="eventSearchInput" placeholder="Procurar por título, descrição..." class="w-full pl-12 pr-4 py-3 rounded-full border border-neutral-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition bg-white">
                        </div>
                    </div>
                    <div class="w-full md:w-64">
                        <select id="eventCategoryFilter" class="w-full px-4 py-3 rounded-full border border-neutral-200 focus:border-secondary bg-white">
                            <option value="all">Todas as Categorias</option>
                            <option value="cultural">Cultural</option>
                            <option value="cientifico">Científico</option>
                            <option value="academico">Académico</option>
                            <option value="social">Social</option>
                        </select>
                    </div>
                    <button id="clearEventFilters" class="px-5 py-3 rounded-full bg-neutral-100 text-neutral-600 hover:bg-secondary hover:text-white transition flex items-center gap-2">
                        <x-ui.icon name="close" class="w-4 h-4" /> Limpar
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Grid (Próximos + Realizados) -->
    <section class="py-20 bg-neutral-50">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-primary mb-6 flex items-center gap-2"><span class="w-2 h-6 bg-secondary rounded-full"></span> Próximos Eventos</h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8" id="upcomingEventsContainer">
                    <!-- Exemplo de evento futuro -->
                    <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition group" data-title="baile de finalistas" data-category="cultural">
                        <div class="bg-gradient-to-br from-primary to-primary-light p-6 text-white">
                            <div class="text-3xl font-bold">15</div>
                            <div class="text-lg">Junho, 2025</div>
                        </div>
                        <div class="p-6">
                            <span class="inline-block bg-secondary/10 text-secondary text-xs px-3 py-1 rounded-full mb-3">Cultural</span>
                            <h3 class="text-xl font-bold text-primary mb-2">Baile de Finalistas 6ª, 9ª e 12ª Classes</h3>
                            <p class="text-neutral-500 text-sm">Formados Pelo Tempo, Prontos para o Futuro. Uma noite memorável para celebrar as conquistas.</p>
                            <div class="mt-4 flex justify-between items-center">
                                <span class="text-neutral-400 text-sm"><i class="far fa-clock"></i> A anunciar</span>
                                <a href="#" class="text-secondary font-medium text-sm">Ver Detalhes →</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-primary mb-6 flex items-center gap-2"><span class="w-2 h-6 bg-secondary rounded-full"></span> Eventos Realizados</h2>
                <div id="pastEventsContainer" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @php
                        $eventosRealizados = [
                            ['title' => 'Dia de África (Intercontinentalidade)', 'date' => '25/05/2026', 'category' => 'cultural', 'location' => 'Lobito', 'description' => 'Festividade que celebrou a riqueza cultural do continente africano.'],
                            ['title' => 'Aula Prática de Educação Moral e Cívica', 'date' => '18/05/2026', 'category' => 'academico', 'location' => 'Camama', 'description' => 'Reflexão sobre valores cívicos e éticos com os alunos da 7ª classe.'],
                            ['title' => 'Comemoração – Dia de Natal', 'date' => '25/12/2025', 'category' => 'cultural', 'location' => 'Geral', 'description' => 'Confradernização e actividades natalícias para toda a comunidade escolar.'],
                            ['title' => 'Visita de Estudo à AGT', 'date' => '16/12/2025', 'category' => 'academico', 'location' => 'Nova Vida', 'description' => 'Alunos conheceram o funcionamento da Administração Geral Tributária.'],
                        ];
                    @endphp
                    @foreach($eventosRealizados as $evento)
                    <div class="event-item bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition group" data-title="{{ strtolower($evento['title']) }}" data-category="{{ $evento['category'] }}" data-description="{{ strtolower($evento['description']) }}">
                        <div class="bg-neutral-100 p-4 flex items-center gap-4">
                            <div class="bg-secondary text-white rounded-xl w-16 h-16 flex flex-col items-center justify-center">
                                <span class="text-xl font-bold">{{ substr($evento['date'], 0, 2) }}</span>
                                <span class="text-xs">{{ substr($evento['date'], 3, 2) }}/{{ substr($evento['date'], 6, 4) }}</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-primary">{{ $evento['title'] }}</h3>
                                <p class="text-xs text-neutral-500">{{ $evento['location'] }}</p>
                            </div>
                        </div>
                        <div class="p-5">
                            <span class="inline-block bg-secondary/10 text-secondary text-xs px-3 py-1 rounded-full mb-2">{{ ucfirst($evento['category']) }}</span>
                            <p class="text-neutral-500 text-sm">{{ $evento['description'] }}</p>
                            <a href="#" class="mt-3 inline-block text-secondary text-sm font-medium">Ver Detalhes →</a>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div id="noEventResults" class="hidden text-center py-16">...</div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Função de filtro combinando pesquisa e categoria (aplicável a eventos realizados)
        const searchInput = document.getElementById('eventSearchInput');
        const categorySelect = document.getElementById('eventCategoryFilter');
        const clearBtn = document.getElementById('clearEventFilters');
        const eventItems = document.querySelectorAll('.event-item');
        const noResults = document.getElementById('noEventResults');

        function filterEvents() {
            const query = searchInput?.value.toLowerCase().trim() || '';
            const category = categorySelect?.value || 'all';
            let visible = 0;
            eventItems.forEach(item => {
                const title = item.dataset.title || '';
                const desc = item.dataset.description || '';
                const itemCat = item.dataset.category || '';
                const matchesSearch = title.includes(query) || desc.includes(query);
                const matchesCat = category === 'all' || itemCat === category;
                if (matchesSearch && matchesCat) {
                    item.style.display = 'block';
                    visible++;
                } else {
                    item.style.display = 'none';
                }
            });
            noResults.classList.toggle('hidden', visible > 0);
        }

        searchInput?.addEventListener('input', filterEvents);
        categorySelect?.addEventListener('change', filterEvents);
        clearBtn?.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            if (categorySelect) categorySelect.value = 'all';
            filterEvents();
        });
        window.resetEventFilters = () => {
            if (searchInput) searchInput.value = '';
            if (categorySelect) categorySelect.value = 'all';
            filterEvents();
        };
        filterEvents();
    });
</script>
@endpush