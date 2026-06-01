<section id="cursos-tecnicos" class="py-24 bg-neutral-50 reveal">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-secondary uppercase tracking-wider text-sm font-semibold">Profissionalizante</span>
            <h2 class="text-3xl md:text-5xl font-light mt-3 text-neutral-900">Cursos Técnicos</h2>
            <p class="text-neutral-500 max-w-2xl mx-auto mt-4">Formação de excelência nas áreas de saúde, tecnologia e indústria.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Análises Clínicas -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                <div class="h-56 overflow-hidden">
                    <img src="{{ asset('assets/image/cursos/analise.png') }}" alt="Análises Clínicas" class="w-full h-full object-cover transition duration-500 group-hover:scale-102">
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-primary mb-2">Análises Clínicas</h3>
                    <p class="text-neutral-500 mb-4">Formação completa para atuar em laboratórios de análises, hospitais e clínicas.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-secondary font-semibold">Duração: 3 anos</span>
                        <a href="{{ route('curso.analises-clinicas') }}" class="text-secondary hover:text-secondary-dark font-medium inline-flex items-center gap-1">Saber mais →</a>
                    </div>
                </div>
            </div>

            <!-- Enfermagem -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                <div class="h-56 overflow-hidden">
                    <img src="{{ asset('assets/image/cursos/enfermagem.png') }}" alt="Enfermagem" class="w-full h-full object-cover transition duration-500 group-hover:scale-102">
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-primary mb-2">Enfermagem</h3>
                    <p class="text-neutral-500 mb-4">Curso técnico com ênfase em cuidados de saúde, ética e práticas hospitalares.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-secondary font-semibold">Duração: 3 anos</span>
                        <a href="{{ route('curso.enfermagem') }}" class="text-secondary hover:text-secondary-dark font-medium inline-flex items-center gap-1">Saber mais →</a>
                    </div>
                </div>
            </div>

            <!-- Farmácia -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                <div class="h-56 overflow-hidden">
                    <img src="{{ asset('assets/image/cursos/farmacia.png') }}" alt="Farmácia" class="w-full h-full object-cover transition duration-500 group-hover:scale-102">
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-primary mb-2">Farmácia</h3>
                    <p class="text-neutral-500 mb-4">Formação para atuar em drogarias, farmácias hospitalares e indústria farmacêutica.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-secondary font-semibold">Duração: 3 anos</span>
                        <a href="{{ route('curso.farmacia') }}" class="text-secondary hover:text-secondary-dark font-medium inline-flex items-center gap-1">Saber mais →</a>
                    </div>
                </div>
            </div>

            <!-- Gestão Empresarial -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                <div class="h-56 overflow-hidden">
                    <img src="{{ asset('assets/image/cursos/gestao.png') }}" alt="Gestão Empresarial" class="w-full h-full object-cover transition duration-500 group-hover:scale-102">
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-primary mb-2">Gestão Empresarial</h3>
                    <p class="text-neutral-500 mb-4">Administração, finanças, marketing e empreendedorismo para o mercado de trabalho.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-secondary font-semibold">Duração: 2 anos</span>
                        <a href="{{ route('curso.gestao') }}" class="text-secondary hover:text-secondary-dark font-medium inline-flex items-center gap-1">Saber mais →</a>
                    </div>
                </div>
            </div>

            <!-- Redes e Sistemas Informáticos -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                <div class="h-56 overflow-hidden">
                    <img src="{{ asset('assets/image/cursos/informatica.png') }}" alt="Informática" class="w-full h-full object-cover transition duration-500 group-hover:scale-102">
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-primary mb-2">Redes e Sistemas Informáticos</h3>
                    <p class="text-neutral-500 mb-4">Infraestrutura de redes, administração de sistemas e segurança da informação.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-secondary font-semibold">Duração: 2 anos</span>
                        <a href="{{ route('curso.informatica') }}" class="text-secondary hover:text-secondary-dark font-medium inline-flex items-center gap-1">Saber mais →</a>
                    </div>
                </div>
            </div>

            <!-- Energia e Instalações Eléctricas -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                <div class="h-56 overflow-hidden">
                    <img src="{{ asset('assets/image/cursos/electricidade.png') }}" alt="Electricidade" class="w-full h-full object-cover transition duration-500 group-hover:scale-102">
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-primary mb-2">Energia e Instalações Eléctricas</h3>
                    <p class="text-neutral-500 mb-4">Projectos eléctricos, manutenção industrial, energias renováveis.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-secondary font-semibold">Duração: 2 anos</span>
                        <a href="{{ route('curso.electricidade') }}" class="text-secondary hover:text-secondary-dark font-medium inline-flex items-center gap-1">Saber mais →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>