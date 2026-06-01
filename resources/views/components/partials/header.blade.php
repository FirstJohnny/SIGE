<header class="fixed top-0 w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md border-b border-neutral-100 py-3 md:py-4">
    <div class="container mx-auto px-6 max-w-7xl">
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('assets/image/logo.png') }}" class="w-12 md:w-16 h-auto" alt="Logo">
            </a>

            <!-- Desktop Navigation (hidden on mobile) -->
            <div class="hidden lg:flex items-center gap-2 xl:gap-4">
                <!-- Início -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 px-3 py-2 text-neutral-700 hover:text-primary transition font-medium rounded-lg hover:bg-neutral-100">
                    <x-ui.icon name="home" class="w-5 h-5" />
                    <span>Início</span>
                </a>

                <!-- Dropdown Institucional -->
                <div class="relative group">
                    <button class="flex items-center gap-2 px-3 py-2 text-neutral-700 hover:text-primary transition font-medium rounded-lg hover:bg-neutral-100 group">
                        <x-ui.icon name="building" class="w-5 h-5" />
                        <span>Institucional</span>
                        <x-ui.icon name="chevron-down" class="w-4 h-4 transition-transform duration-200 group-hover:rotate-180" />
                    </button>
                    <div class="absolute left-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-neutral-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <a href="{{ route('sobre') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-neutral-50 rounded-t-xl transition">
                            <x-ui.icon name="info" class="w-5 h-5 text-secondary" />
                            <span>Sobre nós</span>
                        </a>
                        <a href="{{ route('nossa-equipa') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-neutral-50 transition">
                            <x-ui.icon name="user-group" class="w-5 h-5 text-secondary" />
                            <span>Nossa Equipa</span>
                        </a>
                    </div>
                </div>

                <!-- Dropdown Académico -->
                <div class="relative group">
                    <button class="flex items-center gap-2 px-3 py-2 text-neutral-700 hover:text-primary transition font-medium rounded-lg hover:bg-neutral-100 group">
                        <x-ui.icon name="academic" class="w-5 h-5" />
                        <span>Académico</span>
                        <x-ui.icon name="chevron-down" class="w-4 h-4 transition-transform duration-200 group-hover:rotate-180" />
                    </button>
                    <div class="absolute left-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-neutral-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <a href="{{ route('cursos') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-neutral-50 rounded-t-xl transition">
                            <x-ui.icon name="book" class="w-5 h-5 text-secondary" />
                            <span>Cursos</span>
                        </a>
                        <a href="{{ route('documentos') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-neutral-50 transition">
                            <x-ui.icon name="document" class="w-5 h-5 text-secondary" />
                            <span>Documentos</span>
                        </a>
                        <a href="{{ route('emolumentos') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-neutral-50 transition">
                            <x-ui.icon name="cash" class="w-5 h-5 text-secondary" />
                            <span>Emolumentos</span>
                        </a>
                        <a href="{{ route('matriculas') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-neutral-50 rounded-b-xl transition">
                            <x-ui.icon name="clipboard" class="w-5 h-5 text-secondary" />
                            <span>Matrículas</span>
                        </a>
                    </div>
                </div>

                <!-- Dropdown Comunidade -->
                <div class="relative group">
                    <button class="flex items-center gap-2 px-3 py-2 text-neutral-700 hover:text-primary transition font-medium rounded-lg hover:bg-neutral-100 group">
                        <x-ui.icon name="users" class="w-5 h-5" />
                        <span>Comunidade</span>
                        <x-ui.icon name="chevron-down" class="w-4 h-4 transition-transform duration-200 group-hover:rotate-180" />
                    </button>
                    <div class="absolute left-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-neutral-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <a href="{{ route('noticias') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-neutral-50 rounded-t-xl transition">
                            <x-ui.icon name="newspaper" class="w-5 h-5 text-secondary" />
                            <span>Notícias</span>
                        </a>
                        <a href="{{ route('eventos') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-neutral-50 transition">
                            <x-ui.icon name="calendar" class="w-5 h-5 text-secondary" />
                            <span>Eventos</span>
                        </a>
                        <a href="{{ route('galeria') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-neutral-50 transition">
                            <x-ui.icon name="camera" class="w-5 h-5 text-secondary" />
                            <span>Galeria</span>
                        </a>
                        <a href="{{ route('quadro-honra') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-neutral-50 transition">
                            <x-ui.icon name="trophy" class="w-5 h-5 text-secondary" />
                            <span>Quadro de Honra</span>
                        </a>
                        <a href="{{ route('servicos') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-neutral-50 rounded-b-xl transition">
                            <x-ui.icon name="cog" class="w-5 h-5 text-secondary" />
                            <span>Serviços</span>
                        </a>
                    </div>
                </div>

                <!-- Contactos -->
                <a href="{{ route('contactos') }}" class="flex items-center gap-2 px-3 py-2 text-neutral-700 hover:text-primary transition font-medium rounded-lg hover:bg-neutral-100">
                    <x-ui.icon name="envelope" class="w-5 h-5" />
                    <span>Contactos</span>
                </a>
            </div>

            <!-- Ações direitas -->
            <div class="flex items-center gap-3">
                <!-- Ícone área restrita -->
                <a href="{{ route('login') }}" class="hidden lg:flex items-center justify-center w-10 h-10 rounded-full bg-neutral-100 text-neutral-700 hover:bg-secondary hover:text-white transition shadow-sm" title="Área do Aluno / Funcionário">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </a>

                <!-- Botão Matricular Agora -->
                <x-ui.button variant="secondary" href="{{ route('matriculas') }}" class="hidden md:inline-flex px-5 py-2.5 text-sm shadow-md">
                    Matricular Agora
                </x-ui.button>

                <!-- Menu mobile toggle -->
                <button id="mobileMenuBtn" class="lg:hidden text-neutral-900 p-2 rounded-full bg-neutral-100 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu (accordion com submenus) -->
        <div id="mobileMenu" class="hidden lg:hidden mt-6 bg-white rounded-2xl p-5 border border-neutral-200 shadow-lg max-h-[80vh] overflow-y-auto">
            <nav class="flex flex-col gap-3">
                <!-- Início -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 text-neutral-900 hover:text-primary text-lg font-medium py-2 border-b border-neutral-100">
                    <x-ui.icon name="home" class="w-5 h-5" />
                    Início
                </a>

                <!-- Institucional Mobile -->
                <div class="border-b border-neutral-100">
                    <button class="mobile-dropdown-btn flex justify-between items-center w-full text-neutral-900 hover:text-primary text-lg font-medium py-2">
                        <div class="flex items-center gap-3">
                            <x-ui.icon name="building" class="w-5 h-5" />
                            Institucional
                        </div>
                        <x-ui.icon name="chevron-down" class="w-5 h-5 transition-transform duration-200" />
                    </button>
                    <div class="mobile-dropdown-content hidden pl-8 flex flex-col gap-2 pb-2">
                        <a href="{{ route('sobre') }}" class="flex items-center gap-3 py-2 text-neutral-600 hover:text-primary">
                            <x-ui.icon name="info" class="w-4 h-4" />
                            Sobre nós
                        </a>
                        <a href="{{ route('nossa-equipa') }}" class="flex items-center gap-3 py-2 text-neutral-600 hover:text-primary">
                            <x-ui.icon name="user-group" class="w-4 h-4" />
                            Nossa Equipa
                        </a>
                    </div>
                </div>

                <!-- Académico Mobile -->
                <div class="border-b border-neutral-100">
                    <button class="mobile-dropdown-btn flex justify-between items-center w-full text-neutral-900 hover:text-primary text-lg font-medium py-2">
                        <div class="flex items-center gap-3">
                            <x-ui.icon name="academic" class="w-5 h-5" />
                            Académico
                        </div>
                        <x-ui.icon name="chevron-down" class="w-5 h-5 transition-transform duration-200" />
                    </button>
                    <div class="mobile-dropdown-content hidden pl-8 flex flex-col gap-2 pb-2">
                        <a href="{{ route('cursos') }}" class="flex items-center gap-3 py-2 text-neutral-600 hover:text-primary">
                            <x-ui.icon name="book" class="w-4 h-4" />
                            Cursos
                        </a>
                        <a href="{{ route('documentos') }}" class="flex items-center gap-3 py-2 text-neutral-600 hover:text-primary">
                            <x-ui.icon name="document" class="w-4 h-4" />
                            Documentos
                        </a>
                        <a href="{{ route('emolumentos') }}" class="flex items-center gap-3 py-2 text-neutral-600 hover:text-primary">
                            <x-ui.icon name="cash" class="w-4 h-4" />
                            Emolumentos
                        </a>
                        <a href="{{ route('matriculas') }}" class="flex items-center gap-3 py-2 text-neutral-600 hover:text-primary">
                            <x-ui.icon name="clipboard" class="w-4 h-4" />
                            Matrículas
                        </a>
                    </div>
                </div>

                <!-- Comunidade Mobile -->
                <div class="border-b border-neutral-100">
                    <button class="mobile-dropdown-btn flex justify-between items-center w-full text-neutral-900 hover:text-primary text-lg font-medium py-2">
                        <div class="flex items-center gap-3">
                            <x-ui.icon name="users" class="w-5 h-5" />
                            Comunidade
                        </div>
                        <x-ui.icon name="chevron-down" class="w-5 h-5 transition-transform duration-200" />
                    </button>
                    <div class="mobile-dropdown-content hidden pl-8 flex flex-col gap-2 pb-2">
                        <a href="{{ route('noticias') }}" class="flex items-center gap-3 py-2 text-neutral-600 hover:text-primary">
                            <x-ui.icon name="newspaper" class="w-4 h-4" />
                            Notícias
                        </a>
                        <a href="{{ route('eventos') }}" class="flex items-center gap-3 py-2 text-neutral-600 hover:text-primary">
                            <x-ui.icon name="calendar" class="w-4 h-4" />
                            Eventos
                        </a>
                        <a href="{{ route('galeria') }}" class="flex items-center gap-3 py-2 text-neutral-600 hover:text-primary">
                            <x-ui.icon name="camera" class="w-4 h-4" />
                            Galeria
                        </a>
                        <a href="{{ route('quadro-honra') }}" class="flex items-center gap-3 py-2 text-neutral-600 hover:text-primary">
                            <x-ui.icon name="trophy" class="w-4 h-4" />
                            Quadro de Honra
                        </a>
                        <a href="{{ route('servicos') }}" class="flex items-center gap-3 py-2 text-neutral-600 hover:text-primary">
                            <x-ui.icon name="cog" class="w-4 h-4" />
                            Serviços
                        </a>
                    </div>
                </div>

                <!-- Contactos Mobile -->
                <a href="{{ route('contactos') }}" class="flex items-center gap-3 text-neutral-900 hover:text-primary text-lg font-medium py-2 border-b border-neutral-100">
                    <x-ui.icon name="envelope" class="w-5 h-5" />
                    Contactos
                </a>

                <!-- Área restrita mobile -->
                <a href="{{ route('login') }}" class="flex items-center gap-3 text-neutral-900 hover:text-primary text-lg font-medium py-2 border-b border-neutral-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Área Restrita
                </a>

                <!-- Botão Matricular Agora mobile -->
                <x-ui.button variant="secondary" href="{{ route('matriculas') }}" class="w-full justify-center mt-2 py-3">
                    Matricular Agora
                </x-ui.button>
            </nav>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle mobile menu principal
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Accordion para dropdowns mobile
        const dropdownBtns = document.querySelectorAll('.mobile-dropdown-btn');
        dropdownBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const content = btn.nextElementSibling;
                const icon = btn.querySelector('.chevron-icon, svg:last-child');
                content.classList.toggle('hidden');
                if (icon) {
                    icon.style.transform = content.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
                }
            });
        });
    });
</script>