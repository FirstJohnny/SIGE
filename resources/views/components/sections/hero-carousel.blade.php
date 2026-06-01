<section id="inicio" class="relative overflow-hidden">
    <div id="heroCarousel" class="relative w-full" data-carousel="slide">
        <div class="relative h-[90vh] min-h-[600px]">
            @foreach ([1, 2, 3,4,5] as $i)
                <div class="duration-700 ease-in-out {{ $i === 1 ? '' : 'hidden' }}" data-carousel-item="{{ $i === 1 ? 'active' : '' }}">
                    <div class="absolute inset-0 bg-gradient-to-r from-primary/70 via-primary/50 to-transparent z-10"></div>
                    <img src="{{ asset("assets/image/hero/hero{$i}.jpg") }}" class="absolute w-full h-full object-cover" alt="Slide {{ $i }}">
                    <div class="absolute inset-0 z-20 flex flex-col justify-center px-6 md:px-20 max-w-4xl">
                        <div class="animate-slide-up">
                            <h1 class="text-5xl md:text-7xl font-bold text-white leading-tight">
                                @if ($i === 1)
                                    Confirmações e Matrículas <span class="text-secondary">ABERTAS</span>
                                @elseif($i === 2)
                                    Infraestrutura <span class="text-secondary">Moderna</span>
                                @else
                                    +5 Anos de <span class="text-secondary">Excelência</span>
                                @endif
                            </h1>
                            <p class="text-white/90 text-lg md:text-xl mt-6 max-w-xl">
                                @if ($i === 1)
                                    Ano lectivo 2025/2026 – Garanta já a vaga do seu filho.
                                @elseif($i === 2)
                                    Laboratórios, biblioteca, psicólogo e muito mais.
                                @else
                                    Mais de 1500 alunos formados. Venha fazer parte.
                                @endif
                            </p>
                            <div class="mt-10 flex flex-wrap gap-4">
                                <x-ui.button variant="secondary" href="{{ route('matriculas') }}" class="text-lg px-8 py-4 shadow-xl hover:scale-105">
                                    Pré-matrícula Online
                                </x-ui.button>
                                <x-ui.button variant="outline" href="{{ route('cursos') }}" class="text-lg px-8 py-4 backdrop-blur-sm">
                                    Conheça os Cursos
                                </x-ui.button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Indicadores -->
        <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3">
            <button type="button" class="w-3 h-3 rounded-full bg-white/50 hover:bg-white" data-carousel-slide-to="0" aria-current="true"></button>
            <button type="button" class="w-3 h-3 rounded-full bg-white/50 hover:bg-white" data-carousel-slide-to="1"></button>
            <button type="button" class="w-3 h-3 rounded-full bg-white/50 hover:bg-white" data-carousel-slide-to="2"></button>
        </div>

        <!-- Controlos -->
        <button type="button" class="absolute top-0 left-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group" data-carousel-prev>
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50">
                <svg class="w-5 h-5 rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </span>
        </button>
        <button type="button" class="absolute top-0 right-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group" data-carousel-next>
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50">
                <svg class="w-5 h-5 -rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </span>
        </button>
    </div>
</section>