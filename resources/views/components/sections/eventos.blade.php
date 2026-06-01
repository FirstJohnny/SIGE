<section id="eventos" class="py-24 bg-white reveal">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-wider text-sm font-semibold">Agenda</span>
            <h2 class="text-3xl md:text-5xl font-light mt-3 text-neutral-900">Próximos Eventos</h2>
            <p class="text-neutral-500 max-w-2xl mx-auto mt-4">Participe das nossas actividades e mantenha-se actualizado.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Evento 1 -->
            <div class="bg-neutral-100 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition">
                <img src="{{ asset('assets/image/eventos/evento1.jpg') }}" alt="Feira de Ciências" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex items-center gap-2 text-secondary text-sm mb-2">
                        <x-ui.icon name="calendar" class="w-4 h-4" />
                        <span>15 de Junho, 2025</span>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-2">Feira de Ciências</h3>
                    <p class="text-neutral-500 text-sm">Apresentação de projectos dos alunos dos cursos de saúde e informática.</p>
                    <a href="{{ route('eventos') }}" class="inline-flex items-center gap-1 text-cyan-bright hover:text-primary font-medium mt-4">Saber mais <x-ui.icon name="chevron-down" class="w-4 h-4 -rotate-90" /></a>
                </div>
            </div>
            <!-- Evento 2 -->
            <div class="bg-neutral-100 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition">
                <img src="{{ asset('assets/image/eventos/evento2.jpg') }}" alt="Open Day" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex items-center gap-2 text-secondary text-sm mb-2">
                        <x-ui.icon name="calendar" class="w-4 h-4" />
                        <span>17 de Março, 2024</span>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-2">Open Day</h3>
                    <p class="text-neutral-500 text-sm">Dia dedicado aos estudantes do curso de infomática.</p>
                    <a href="{{ route('eventos') }}" class="inline-flex items-center gap-1 text-cyan-bright hover:text-primary font-medium mt-4">Saber mais <x-ui.icon name="chevron-down" class="w-4 h-4 -rotate-90" /></a>
                </div>
            </div>
            <!-- Evento 3 -->
            <div class="bg-neutral-100 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition">
                <img src="{{ asset('assets/image/eventos/evento3.jpg') }}" alt="Palestra Carreiras" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex items-center gap-2 text-secondary text-sm mb-2">
                        <x-ui.icon name="calendar" class="w-4 h-4" />
                        <span>5 de Julho, 2025</span>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-2">Palestra: Educação Digita</h3>
                    <p class="text-neutral-500 text-sm">Com especialistas em tecnologia para estudantes do ensino médio.</p>
                    <a href="{{ route('eventos') }}" class="inline-flex items-center gap-1 text-cyan-bright hover:text-primary font-medium mt-4">Saber mais <x-ui.icon name="chevron-down" class="w-4 h-4 -rotate-90" /></a>
                </div>
            </div>
        </div>
    </div>
</section>