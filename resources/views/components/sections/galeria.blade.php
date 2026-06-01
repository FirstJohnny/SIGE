<section id="galeria" class="py-24 bg-white reveal">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-wider text-sm font-semibold">Memórias</span>
            <h2 class="text-3xl md:text-5xl font-light mt-3 text-neutral-900">Galeria de Fotos</h2>
            <p class="text-neutral-500 max-w-2xl mx-auto mt-4">Registos dos nossos melhores momentos.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @php
                $imagens = [
                    ['src' => 'galeria1.jpg', 'titulo' => 'Baptismo dos Caloiros 2025', 'categoria' => 'Celebração'],
                    ['src' => 'galeria2.jpg', 'titulo' => 'Representação Cultural', 'categoria' => 'Celebração'],
                    ['src' => 'galeria3.jpg', 'titulo' => 'Campeonato Intra-escolar', 'categoria' => 'Esportes'],
                    ['src' => 'galeria4.jpg', 'titulo' => 'Parlamento da República', 'categoria' => 'Visitas'],
                    ['src' => 'galeria5.jpg', 'titulo' => 'Vespera Natalicia', 'categoria' => 'Celebração'],
                    ['src' => 'galeria6.jpg', 'titulo' => 'Baptismo dos Caloiros 2026', 'categoria' => 'Celebração'],
                    ['src' => 'galeria7.jpg', 'titulo' => 'Jornada de Seminação', 'categoria' => 'Eventos'],
                    ['src' => 'galeria8.jpg', 'titulo' => 'Museu da Moeda', 'categoria' => 'Visitas'],
                ];
            @endphp
            @foreach($imagens as $img)
            <div class="relative overflow-hidden rounded-2xl cursor-pointer group transform transition-all duration-500 hover:scale-105 hover:shadow-2xl" data-modal-target="galeriaModal" data-modal-img="{{ asset('assets/image/galeria/'.$img['src']) }}" data-modal-title="{{ $img['titulo'] }}">
                <div class="aspect-square overflow-hidden">
                    <img src="{{ asset('assets/image/galeria/'.$img['src']) }}" alt="{{ $img['titulo'] }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 group-hover:rotate-1">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4">
                    <h3 class="text-white font-bold text-lg">{{ $img['titulo'] }}</h3>
                    <span class="text-white/80 text-sm">{{ $img['categoria'] }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Modal Lightbox melhorado -->
<div id="galeriaModal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/90 backdrop-blur-sm transition-all duration-500" onclick="closeModalOnBackground(event)">
    <div class="relative max-w-5xl w-full mx-4 transform transition-all duration-500 scale-95 opacity-0" id="modalContent">
        <button onclick="closeModal()" class="absolute -top-12 right-0 text-white hover:text-secondary text-4xl font-bold z-10">&times;</button>
        <img id="modalImg" src="" alt="" class="w-full rounded-2xl shadow-2xl border-4 border-white/20">
        <h3 id="modalTitle" class="text-white text-2xl font-bold mt-4 text-center"></h3>
    </div>
</div>

@push('scripts')
<script>
    let modal = document.getElementById('galeriaModal');
    let modalImg = document.getElementById('modalImg');
    let modalTitle = document.getElementById('modalTitle');
    let modalContent = document.getElementById('modalContent');

    function openModal(imgSrc, title) {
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

    function closeModal() {
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
            modalImg.src = '';
        }, 300);
    }

    function closeModalOnBackground(e) {
        if (e.target === modal) closeModal();
    }

    document.querySelectorAll('[data-modal-target="galeriaModal"]').forEach(el => {
        el.addEventListener('click', function() {
            const imgSrc = this.dataset.modalImg;
            const title = this.dataset.modalTitle;
            openModal(imgSrc, title);
        });
    });
</script>
@endpush