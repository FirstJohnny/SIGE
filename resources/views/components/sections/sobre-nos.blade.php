<section id="sobre-nos" class="py-24 bg-white reveal">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Coluna da esquerda: texto -->
            <div>
                <span class="text-secondary uppercase tracking-wider text-sm font-semibold">Quem Somos</span>
                <h2 class="text-3xl md:text-5xl font-bold mt-3 text-neutral-900">
                    Uma História de <span class="text-secondary">Sucesso</span> na Educação Angolana
                </h2>
                <div class="mt-6 space-y-4 text-neutral-600 leading-relaxed">
                    <p>
                        Fundado em 2018, o Complexo Escolar Privado Fonte de Saber tem se destacado no cenário educacional angolano pela qualidade do ensino e excelência na formação integral dos estudantes.
                    </p>
                    <p>
                        Com uma localização estratégica no município do Cazenga, nossa missão é proporcionar educação de qualidade que prepara os alunos para os desafios do mundo contemporâneo, desenvolvendo competências académicas, sociais e emocionais.
                    </p>
                    <p>
                        Acreditamos que cada aluno é único e merece um ambiente acolhedor, seguro e estimulante para alcançar seu pleno potencial.
                    </p>
                </div>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('sobre') }}" class="inline-flex items-center gap-2 text-secondary font-semibold hover:text-secondary-dark transition">
                        Nossa História 
                        <x-ui.icon name="chevron-down" class="w-4 h-4 -rotate-90" />
                    </a>
                    <a href="{{ route('sobre') }}#projecto-educativo" class="inline-flex items-center gap-2 text-secondary font-semibold hover:text-secondary-dark transition">
                        Projecto Educativo 
                        <x-ui.icon name="chevron-down" class="w-4 h-4 -rotate-90" />
                    </a>
                </div>
            </div>

            <!-- Coluna da direita: imagem / depoimento -->
            <div class="relative">
                <div class="rounded-2xl overflow-hidden shadow-xl">
                    <img src="{{ asset('assets/image/sobre/equipa.jpg') }}" alt="Equipa Fonte de Saber" class="w-full h-auto object-cover">
                </div>
                <div class="absolute -bottom-6 -left-6 bg-white rounded-xl shadow-lg p-4 max-w-[200px] border border-neutral-100">
                    <div class="flex items-center gap-3">
                        <div class="bg-secondary/20 p-2 rounded-full">
                            <svg class="w-6 h-6 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-neutral-900">+5 anos</p>
                            <p class="text-xs text-neutral-500">de experiência</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>