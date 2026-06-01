<section id="noticias" class="py-24 bg-white reveal">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-wider text-sm font-semibold">Novidades</span>
            <h2 class="text-3xl md:text-5xl font-light mt-3 text-neutral-900">Novidades & Notícias</h2>
            <p class="text-neutral-500 max-w-2xl mx-auto mt-4">Fique por dentro de tudo o que acontece no Fonte de Saber.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Notícia 1 -->
            <article class="bg-neutral-50 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition group">
                <div class="h-52 overflow-hidden">
                    <img src="{{ asset('assets/image/noticias/noticia1.jpg') }}" alt="Dia de África" class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 text-secondary text-sm mb-3">
                        <x-ui.icon name="calendar" class="w-4 h-4" />
                        <span>25 de Maio, 2026</span>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-2 line-clamp-2">Fonte de Saber celebrou o Dia de África</h3>
                    <p class="text-neutral-500 text-sm mb-4 line-clamp-3">Hoje, o Complexo Escolar Fonte de Saber realizou a festividade alusiva ao Dia de África, um momento de grande importância histórica, cultural e educativa...</p>
                    <a href="{{ route('noticias') }}" class="inline-flex items-center gap-1 text-secondary hover:text-secondary-dark font-medium">Ler notícia completa →</a>
                </div>
            </article>

            <!-- Notícia 2 -->
            <article class="bg-neutral-50 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition group">
                <div class="h-52 overflow-hidden">
                    <img src="{{ asset('assets/image/noticias/noticia2.jpg') }}" alt="Identidade Africana" class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 text-secondary text-sm mb-3">
                        <x-ui.icon name="calendar" class="w-4 h-4" />
                        <span>25 de Maio, 2026</span>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-2 line-clamp-2">Dia de África | Celebramos a identidade, a história e o valor do nosso continente</h3>
                    <p class="text-neutral-500 text-sm mb-4 line-clamp-3">Hoje, 25 de Maio, o Colégio Fonte de Saber celebra com orgulho o Dia de África, promovendo a cultura e o pertencimento...</p>
                    <a href="{{ route('noticias') }}" class="inline-flex items-center gap-1 text-secondary hover:text-secondary-dark font-medium">Ler notícia completa →</a>
                </div>
            </article>

            <!-- Notícia 3 -->
            <article class="bg-neutral-50 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition group">
                <div class="h-52 overflow-hidden">
                    <img src="{{ asset('assets/image/noticias/noticia3.jpg') }}" alt="Comunicado Oficial" class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 text-secondary text-sm mb-3">
                        <x-ui.icon name="calendar" class="w-4 h-4" />
                        <span>03 de Março, 2026</span>
                    </div>
                     <h3 class="text-xl font-bold text-primary mb-2 line-clamp-2">Dia da Mulher Africana | Desejamos um feliz dia das mulheres á todas mulheres africas</h3>
                    <p class="text-neutral-500 text-sm mb-4 line-clamp-3">Hoje, 03 de Março, o Colégio Fonte de Saber celebra com orgulho o Dia da Mulher Africana</p>
                    <a href="{{ route('noticias') }}" class="inline-flex items-center gap-1 text-secondary hover:text-secondary-dark font-medium">Ler notícia completa →</a>
                </div>
            </article>
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('noticias') }}" class="inline-flex items-center gap-2 bg-primary text-white px-8 py-3 rounded-full hover:bg-primary-light transition shadow-md">
                Ver Todas as Notícias
                <x-ui.icon name="chevron-down" class="w-4 h-4 -rotate-90" />
            </a>
        </div>
    </div>
</section>