<footer class="bg-primary text-white">
    <!-- Newsletter -->
    <div class="border-b border-white/20 py-12">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-8 items-center">
            <div>
                <h3 class="text-2xl font-light">Receba novidades</h3>
                <p class="text-gray-200 text-sm mt-2">Fique por dentro de eventos, matrículas e ofertas.</p>
            </div>
            <form class="flex flex-col sm:flex-row gap-3" action="{{ route('newsletter.subscribe') }}" method="POST">
                @csrf
                <input type="email" name="email" placeholder="Seu e-mail" required
                    class="flex-1 bg-white/10 border border-white/20 rounded-full px-5 py-3 text-white placeholder:text-gray-300 focus:outline-none focus:ring-2 focus:ring-secondary">
                <x-ui.button variant="secondary" type="submit" class="bg-secondary text-primary hover:bg-secondary-dark whitespace-nowrap">Subscrever</x-ui.button>
            </form>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
        <!-- Coluna 1: Logo e redes sociais -->
        <div>
            <a href="{{ route('home') }}" class="flex items-center gap-2 mb-4 hover:opacity-90 transition">
                <img src="{{ asset('assets/image/logo.png') }}" style="width: 60px; height: 60px;" alt="Logo">
                 <h1 class="text-2xl md:text-2xl font-bold text-white mb-3">
                <span style="color: #5A2385">FONTE DE SABER</span>
                 </h1>
            </a>
            <p class="text-gray-200 text-sm">Complexo Escolar Privado, formando cidadãos competentes e éticos para o futuro de Angola.</p>
            <div class="flex gap-4 mt-6">
                <a href="https://www.facebook.com/fontdesaber" target="_blank" rel="noopener noreferrer" class="bg-white/10 p-2 rounded-full hover:bg-secondary hover:text-primary transition"><x-ui.icon name="facebook" class="w-5 h-5" /></a>
                <a href="https://www.instagram.com/fontdesaber" target="_blank" rel="noopener noreferrer" class="bg-white/10 p-2 rounded-full hover:bg-secondary hover:text-primary transition"><x-ui.icon name="instagram" class="w-5 h-5" /></a>
                <a href="https://www.youtube.com/channel/UC_x5XG1V14N9fR384796JgQ" target="_blank" rel="noopener noreferrer" class="bg-white/10 p-2 rounded-full hover:bg-secondary hover:text-primary transition"><x-ui.icon name="youtube" class="w-5 h-5" /></a>
            </div>
        </div>

        <!-- Coluna 2: Institucional -->
        <div>
            <h4 class="font-semibold mb-4 text-secondary">Institucional</h4>
            <ul class="space-y-2 text-gray-200 text-sm">
                <li><a href="{{ route('sobre') }}" class="hover:text-secondary transition">Sobre nós</a></li>
                <li><a href="{{ route('nossa-equipa') }}" class="hover:text-secondary transition">Nossa Equipa</a></li>
                <li><a href="{{ route('parcerias') }}" class="hover:text-secondary transition">Parcerias</a></li>
                <li><a href="{{ route('politica-privacidade') }}" class="hover:text-secondary transition">Política de Privacidade</a></li>
            </ul>
        </div>

        <!-- Coluna 3: Académico e Comunidade -->
        <div>
            <h4 class="font-semibold mb-4 text-secondary">Académico</h4>
            <ul class="space-y-2 text-gray-200 text-sm mb-6">
                <li><a href="{{ route('cursos') }}" class="hover:text-secondary transition">Cursos</a></li>
                <li><a href="{{ route('documentos') }}" class="hover:text-secondary transition">Documentos</a></li>
                <li><a href="{{ route('emolumentos') }}" class="hover:text-secondary transition">Emolumentos</a></li>
                <li><a href="{{ route('matriculas') }}" class="hover:text-secondary transition">Matrículas</a></li>
            </ul>
            <h4 class="font-semibold mb-4 text-secondary">Comunidade</h4>
            <ul class="space-y-2 text-gray-200 text-sm">
                <li><a href="{{ route('noticias') }}" class="hover:text-secondary transition">Notícias</a></li>
                <li><a href="{{ route('eventos') }}" class="hover:text-secondary transition">Eventos</a></li>
                <li><a href="{{ route('galeria') }}" class="hover:text-secondary transition">Galeria</a></li>
                <li><a href="{{ route('quadro-honra') }}" class="hover:text-secondary transition">Quadro de Honra</a></li>
                <li><a href="{{ route('servicos') }}" class="hover:text-secondary transition">Serviços</a></li>
            </ul>
        </div>

        <!-- Coluna 4: Contacto e Horário -->
        <div>
            <h4 class="font-semibold mb-4 text-secondary">Contactos</h4>
            <div class="space-y-3 text-gray-200 text-sm">
                <div class="flex items-start gap-3">
                    <x-ui.icon name="location" class="w-5 h-5 text-secondary shrink-0 mt-0.5" />
                    <span>Município do Cazenga, Avenida Ngalo-Kilungu, Kilolo-Kawele<br>Entrada entre Shopping Lindeza e a Igreja Católica Bom Pastor</span>
                </div>
                <div class="flex items-center gap-3">
                    <x-ui.icon name="phone" class="w-4 h-4 text-secondary" />
                    <span>(+244) 945265885 | 99818767</span>
                </div>
                <div class="flex items-center gap-3">
                    <x-ui.icon name="email" class="w-4 h-4 text-secondary" />
                    <span>fonte.saber@escola.ao</span>
                </div>
            </div>
            <div class="mt-6">
                <h4 class="font-semibold mb-2 text-secondary">Horário de Funcionamento</h4>
                <p class="text-gray-200 text-sm">Secretaria: 8h – 17h (seg-sex)</p>
                <p class="text-gray-200 text-sm">Aulas: Manhã (7h30-12h30) | Tarde (13h30-18h00)</p>
            </div>
        </div>
    </div>

    <!-- Linha de copyright + desenvolvimento -->
    <div class="border-t border-white/20 py-6 text-center text-gray-300 text-sm">
        <div class="max-w-7xl mx-auto px-6">
            <p>&copy; {{ date('Y') }} FONTE DE SABER. Todos os direitos reservados. | 
               <a href="{{ route('politica-privacidade') }}" class="hover:text-secondary transition">Política de Privacidade</a>
            </p>
            <p class="mt-2 flex items-center justify-center gap-1">
                desenvolvido com 
                <x-ui.icon name="heart" class="w-4 h-4 text-red-400 inline animate-pulse" />
                por 
                <a href="https://joaotomas.elprimesolution.com/" target="_blank" rel="noopener noreferrer" class="text-secondary hover:text-secondary-dark transition font-medium">
                    João Tomás
                </a>
            </p>
        </div>
    </div>
</footer>