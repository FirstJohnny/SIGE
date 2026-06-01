@extends('layouts.app')

@section('title', 'Galeria - FONTE DE SABER')

@section('content')
    <!-- Page Header -->
    <section class="relative bg-gradient-to-r from-primary to-primary-light pt-32 pb-16 md:pt-40 md:pb-20">
        <div class="absolute inset-0 bg-[url('assets/image/pattern.png')] opacity-10"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Galeria de Fotos</h1>
            <p class="text-white/90 text-lg max-w-2xl mx-auto">Registos dos nossos melhores momentos</p>
        </div>
    </section>

    <!-- Filter & Search Section -->
    <section class="sticky top-20 z-20 bg-white border-b border-neutral-200 py-6 shadow-sm">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="bg-neutral-50 rounded-2xl p-5 border border-neutral-200">
                <div class="flex flex-col md:flex-row gap-4">
                    <!-- Search -->
                    <div class="flex-1">
                        <div class="relative">
                            <x-ui.icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-neutral-400" />
                            <input type="text" id="gallerySearchInput" 
                                   placeholder="Procurar por título ou categoria..."
                                   class="w-full pl-12 pr-4 py-3 rounded-full border border-neutral-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition bg-white">
                        </div>
                    </div>
                    <!-- Category Filter -->
                    <div class="w-full md:w-64">
                        <select id="categoryFilter" class="w-full px-4 py-3 rounded-full border border-neutral-200 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition bg-white text-neutral-700">
                            <option value="all">Todas as Categorias</option>
                            <option value="infraestrutura">Infraestrutura</option>
                            <option value="aulas">Aulas</option>
                            <option value="eventos">Eventos</option>
                            <option value="formatura">Formatura</option>
                        </select>
                    </div>
                    <!-- Clear Button -->
                    <button id="clearGalleryFilters" class="px-5 py-3 rounded-full bg-neutral-100 text-neutral-600 hover:bg-secondary hover:text-white transition flex items-center justify-center gap-2">
                        <x-ui.icon name="close" class="w-4 h-4" />
                        Limpar
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Grid -->
    <section class="py-20 bg-neutral-50">
        <div class="container mx-auto px-6 max-w-7xl">
            <div id="galleryContainer" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @php
                    $imagens = [
                        ['src' => 'galeria/laboratorio-informatica.jpg', 'title' => 'Laboratório de Informática', 'category' => 'infraestrutura'],
                        ['src' => 'galeria/aula-enfermagem.jpg', 'title' => 'Aula prática de Enfermagem', 'category' => 'aulas'],
                        ['src' => 'galeria/feira-ciencias.jpg', 'title' => 'Feira de Ciências', 'category' => 'eventos'],
                        ['src' => 'galeria/formatura-2024.jpg', 'title' => 'Formatura 2024', 'category' => 'formatura'],
                        ['src' => 'galeria/biblioteca.jpg', 'title' => 'Biblioteca', 'category' => 'infraestrutura'],
                        ['src' => 'galeria/open-day.jpg', 'title' => 'Open Day', 'category' => 'eventos'],
                        ['src' => 'galeria/palestra.jpg', 'title' => 'Palestra', 'category' => 'eventos'],
                        ['src' => 'galeria/quadro-honra.jpg', 'title' => 'Quadro de Honra', 'category' => 'eventos'],
                        ['src' => 'galeria/laboratorio-saude.jpg', 'title' => 'Laboratório de Saúde', 'category' => 'infraestrutura'],
                        ['src' => 'galeria/aula-informatica.jpg', 'title' => 'Aula de Informática', 'category' => 'aulas'],
                        ['src' => 'galeria/visita-estudo.jpg', 'title' => 'Visita de Estudo', 'category' => 'eventos'],
                        ['src' => 'galeria/desporto.jpg', 'title' => 'Actividade Desportiva', 'category' => 'aulas'],
                    ];
                @endphp
                @foreach($imagens as $img)
                <div class="gallery-item group relative overflow-hidden rounded-2xl cursor-pointer shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1"
                     data-title="{{ strtolower($img['title']) }}"
                     data-category="{{ $img['category'] }}"
                     data-src="{{ asset('assets/image/'.$img['src']) }}"
                     data-img-title="{{ $img['title'] }}">
                    <div class="aspect-square overflow-hidden">
                        <img src="{{ asset('assets/image/'.$img['src']) }}" 
                             alt="{{ $img['title'] }}" 
                             class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                             onerror="this.src='https://placehold.co/600x600/0F172A/F59E0B?text={{ urlencode($img['title']) }}'">
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4">
                        <h3 class="text-white font-bold text-lg">{{ $img['title'] }}</h3>
                        <span class="text-white/80 text-sm capitalize">{{ str_replace('_', ' ', $img['category']) }}</span>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- No Results Message -->
            <div id="noGalleryResults" class="hidden text-center py-16">
                <div class="bg-white rounded-2xl p-8 max-w-md mx-auto shadow-md">
                    <x-ui.icon name="image" class="w-16 h-16 text-neutral-300 mx-auto mb-4" />
                    <h3 class="text-xl font-bold text-neutral-700 mb-2">Nenhuma foto encontrada</h3>
                    <p class="text-neutral-500 mb-4">Tente outros termos ou limpe os filtros.</p>
                    <button onclick="resetGalleryFilters()" class="bg-secondary text-white px-5 py-2 rounded-full hover:bg-secondary-dark transition">
                        Limpar Filtros
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div id="lightboxModal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/90 backdrop-blur-md transition-all duration-500" onclick="closeLightboxOnBackground(event)">
        <div class="relative max-w-5xl w-full mx-4 transform transition-all duration-500 scale-95 opacity-0" id="lightboxContent">
            <button onclick="closeLightbox()" class="absolute -top-12 right-0 text-white hover:text-secondary text-4xl font-bold z-10">&times;</button>
            <img id="lightboxImg" src="" alt="" class="w-full rounded-2xl shadow-2xl border-4 border-white/20">
            <h3 id="lightboxTitle" class="text-white text-2xl font-bold mt-4 text-center"></h3>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Lightbox functions
    let modal = document.getElementById('lightboxModal');
    let modalImg = document.getElementById('lightboxImg');
    let modalTitle = document.getElementById('lightboxTitle');
    let modalContent = document.getElementById('lightboxContent');

    function openLightbox(imgSrc, title) {
        modalImg.src = imgSrc;
        modalTitle.innerText = title;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
            modalImg.src = '';
        }, 300);
    }

    function closeLightboxOnBackground(e) {
        if (e.target === modal) closeLightbox();
    }

    // Filter and search
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('gallerySearchInput');
        const categorySelect = document.getElementById('categoryFilter');
        const clearBtn = document.getElementById('clearGalleryFilters');
        const galleryItems = document.querySelectorAll('.gallery-item');
        const noResults = document.getElementById('noGalleryResults');

        function filterGallery() {
            const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
            const category = categorySelect ? categorySelect.value : 'all';
            let visibleCount = 0;

            galleryItems.forEach(item => {
                const title = item.dataset.title || '';
                const itemCategory = item.dataset.category || '';
                const matchesSearch = query === '' || title.includes(query);
                const matchesCategory = category === 'all' || itemCategory === category;

                if (matchesSearch && matchesCategory) {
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

        // Attach event listeners
        if (searchInput) searchInput.addEventListener('input', filterGallery);
        if (categorySelect) categorySelect.addEventListener('change', filterGallery);
        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                if (searchInput) searchInput.value = '';
                if (categorySelect) categorySelect.value = 'all';
                filterGallery();
            });
        }

        // Lightbox trigger
        galleryItems.forEach(item => {
            item.addEventListener('click', function() {
                const imgSrc = this.dataset.src;
                const title = this.dataset.imgTitle;
                openLightbox(imgSrc, title);
            });
        });

        window.resetGalleryFilters = function() {
            if (searchInput) searchInput.value = '';
            if (categorySelect) categorySelect.value = 'all';
            filterGallery();
        };

        // Initial filter
        filterGallery();
    });
</script>
@endpush