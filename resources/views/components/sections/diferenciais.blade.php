<section class="py-24 bg-neutral-50 border-y border-neutral-200">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-8 mb-20">
            <div class="bg-white shadow-sm rounded-2xl p-8 border border-neutral-200 flex flex-col md:flex-row gap-6 items-center text-center md:text-left">
                <div class="bg-secondary/10 p-4 rounded-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-4xl md:text-5xl font-extralight text-neutral-900">+5 anos</h3>
                    <p class="text-neutral-500 mt-2">de excelência e tradição no ensino em Luanda</p>
                </div>
            </div>
            <div class="bg-white shadow-sm rounded-2xl p-8 border border-neutral-200 flex flex-col md:flex-row gap-6 items-center text-center md:text-left">
                <div class="bg-secondary/10 p-4 rounded-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-4xl md:text-5xl font-extralight text-neutral-900">+1500 alunos</h3>
                    <p class="text-neutral-500 mt-2">formados nos turnos manhã e tarde</p>
                </div>
            </div>
        </div>

        <div class="overflow-hidden">
            <p class="text-center text-neutral-500 mb-8">Nossos alunos estão nas melhores universidades e empresas do país</p>
            <div class="flex overflow-hidden whitespace-nowrap hide-scrollbar">
                <div class="flex animate-marquee gap-12 items-center">
                    @php
                        $profissoes = [
                            'Médicos' => 'stethoscope',
                            'Engenheiros' => 'cog',
                            'Técnicos de Informática' => 'computer',
                            'Enfermeiros' => 'heartbeat',
                            'Gestores' => 'chart-line',
                            'Electricistas' => 'bolt',
                        ];
                    @endphp
                    @foreach($profissoes as $nome => $icone)
                        <div class="flex items-center gap-2 text-neutral-500 font-medium">
                            <x-ui.icon name="{{ $icone }}" class="w-5 h-5 text-secondary" />
                            <span>{{ $nome }}</span>
                        </div>
                    @endforeach
                    <!-- Duplicar para efeito infinito -->
                    @foreach($profissoes as $nome => $icone)
                        <div class="flex items-center gap-2 text-neutral-500 font-medium">
                            <x-ui.icon name="{{ $icone }}" class="w-5 h-5 text-secondary" />
                            <span>{{ $nome }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>