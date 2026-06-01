@extends('layouts.app')

@section('title', 'Notícias - FONTE DE SABER')

@section('content')
    <!-- Page Header -->
    <section class="relative bg-gradient-to-r from-primary to-primary-light pt-32 pb-16 md:pt-40 md:pb-20">
        <div class="absolute inset-0 bg-[url('assets/image/pattern.png')] opacity-10"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Notícias</h1>
            <p class="text-white/90 text-lg max-w-2xl mx-auto">Fique por dentro de tudo o que acontece no Fonte de Saber</p>
        </div>
    </section>

    <!-- Filter & Search -->
    <section class="sticky top-20 z-20 bg-white border-b border-neutral-200 py-6 shadow-sm">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="bg-neutral-50 rounded-2xl p-5 border border-neutral-200">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <div class="relative">
                            <x-ui.icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-neutral-400" />
                            <input type="text" id="newsSearchInput" placeholder="Procurar por título, resumo..." class="w-full pl-12 pr-4 py-3 rounded-full border border-neutral-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition bg-white">
                        </div>
                    </div>
                    <div class="w-full md:w-64">
                        <select id="categoryFilter" class="w-full px-4 py-3 rounded-full border border-neutral-200 focus:border-secondary bg-white">
                            <option value="all">Todas as Categorias</option>
                            <option value="eventos">Eventos</option>
                            <option value="comunicados">Comunicados</option>
                            <option value="solidariedade">Solidariedade</option>
                            <option value="academico">Académico</option>
                        </select>
                    </div>
                    <button id="clearNewsFilters" class="px-5 py-3 rounded-full bg-neutral-100 text-neutral-600 hover:bg-secondary hover:text-white transition flex items-center justify-center gap-2">
                        <x-ui.icon name="close" class="w-4 h-4" /> Limpar
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- News Grid -->
    <section class="py-20 bg-neutral-50">
        <div class="container mx-auto px-6 max-w-7xl">
            <div id="newsContainer" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $noticias = [
                        ['title' => 'Pitruca do Lobito celebrou o Dia de África', 'date' => '25/05/2026', 'category' => 'eventos', 'summary' => 'Hoje, o Pitruca do Lobito realizou a actividade "Intercontinentalidade" em alusão ao Dia de África, promovendo um momento de grande importância histórica...', 'image' => 'noticias/africa-lobito.jpg', 'link' => '#'],
                        ['title' => 'Dia de África | Colégios Pitruca celebram a identidade africana', 'date' => '25/05/2026', 'category' => 'eventos', 'summary' => 'Hoje, 25 de Maio, todos os Polos dos Colégios Pitruca celebram com orgulho o Dia de África, valorizando a nossa história e cultura.', 'image' => 'noticias/africa-geral.jpg', 'link' => '#'],
                        ['title' => 'Nota Oficial – Esclarecimento sobre acidente no Kilamba', 'date' => '21/05/2026', 'category' => 'comunicados', 'summary' => 'O Grupo Pitruca esclarece que a viatura envolvida no acidente na Centralidade do Kilamba não pertence à instituição...', 'image' => 'noticias/acidente.jpg', 'link' => '#'],
                        ['title' => 'Nota Oficial: Luto Nacional – suspensão de actividades', 'date' => '21/05/2026', 'category' => 'comunicados', 'summary' => 'Em cumprimento ao Decreto Presidencial que declara Luto Nacional, o Colégio suspende as actividades festivas na próxima sexta-feira.', 'image' => 'noticias/luto.jpg', 'link' => '#'],
                        ['title' => 'Campanha Solidária de Natal 2025/2026', 'date' => '10/12/2025', 'category' => 'solidariedade', 'summary' => 'O Grupo Pitruca convida toda a comunidade escolar a participar da Campanha Solidária de Natal, levando alegria e apoio.', 'image' => 'noticias/natal.jpg', 'link' => '#'],
                        ['title' => 'Aulas Extracurriculares de Judo – Todos os Polos', 'date' => '09/12/2025', 'category' => 'academico', 'summary' => 'O Grupo Pitruca oferece agora aulas de Judo em todos os polos, promovendo disciplina e respeito.', 'image' => 'noticias/judo.jpg', 'link' => '#'],
                    ];
                @endphp
                @foreach($noticias as $noticia)
                <div class="news-item bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition group"
                     data-title="{{ strtolower($noticia['title']) }}"
                     data-category="{{ $noticia['category'] }}"
                     data-summary="{{ strtolower($noticia['summary']) }}">
                    <div class="h-52 overflow-hidden">
                        <img src="{{ asset('assets/image/'.$noticia['image']) }}" alt="{{ $noticia['title'] }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-105" onerror="this.src='https://placehold.co/600x400/0F172A/F59E0B?text=Notícia'">
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 text-secondary text-sm mb-3">
                            <x-ui.icon name="calendar" class="w-4 h-4" />
                            <span>{{ $noticia['date'] }}</span>
                            <span class="w-1 h-1 rounded-full bg-neutral-300"></span>
                            <span class="capitalize">{{ $noticia['category'] }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-primary mb-2 line-clamp-2">{{ $noticia['title'] }}</h3>
                        <p class="text-neutral-500 text-sm mb-4 line-clamp-3">{{ $noticia['summary'] }}</p>
                        <a href="{{ $noticia['link'] }}" class="inline-flex items-center gap-1 text-secondary font-medium hover:text-secondary-dark transition">Ler mais →</a>
                    </div>
                </div>
                @endforeach
            </div>
            <div id="noNewsResults" class="hidden text-center py-16">
                <div class="bg-white rounded-2xl p-8 max-w-md mx-auto shadow-md">
                    <x-ui.icon name="newspaper" class="w-16 h-16 text-neutral-300 mx-auto mb-4" />
                    <h3 class="text-xl font-bold text-neutral-700">Nenhuma notícia encontrada</h3>
                    <p class="text-neutral-500 mt-2">Tente outros termos ou limpe os filtros.</p>
                    <button onclick="resetNewsFilters()" class="mt-4 bg-secondary text-white px-5 py-2 rounded-full">Limpar Filtros</button>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('newsSearchInput');
        const categorySelect = document.getElementById('categoryFilter');
        const clearBtn = document.getElementById('clearNewsFilters');
        const items = document.querySelectorAll('.news-item');
        const noResults = document.getElementById('noNewsResults');

        function filterNews() {
            const query = searchInput?.value.toLowerCase().trim() || '';
            const category = categorySelect?.value || 'all';
            let visible = 0;
            items.forEach(item => {
                const title = item.dataset.title || '';
                const summary = item.dataset.summary || '';
                const itemCat = item.dataset.category || '';
                const matchesSearch = title.includes(query) || summary.includes(query);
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

        searchInput?.addEventListener('input', filterNews);
        categorySelect?.addEventListener('change', filterNews);
        clearBtn?.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            if (categorySelect) categorySelect.value = 'all';
            filterNews();
        });
        window.resetNewsFilters = () => {
            if (searchInput) searchInput.value = '';
            if (categorySelect) categorySelect.value = 'all';
            filterNews();
        };
        filterNews();
    });
</script>
@endpush