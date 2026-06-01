@extends('layouts.app')

@section('title', 'Contactos - FONTE DE SABER')

@section('content')
    <!-- Page Header -->
    <section class="relative bg-gradient-to-r from-primary to-primary-light pt-32 pb-16 md:pt-40 md:pb-20">
        <div class="absolute inset-0 bg-[url('assets/image/pattern.png')] opacity-10"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4" data-aos="fade-up">Contactos</h1>
            <p class="text-white/90 text-lg max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">Estamos aqui para ajudar. Entre em contacto connosco!</p>
        </div>
    </section>

    <!-- Contact Info Cards -->
    <section class="py-20 bg-neutral-50">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl p-8 text-center shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up">
                    <div class="w-20 h-20 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-5">
                        <x-ui.icon name="phone" class="w-8 h-8 text-secondary" />
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Telefone</h3>
                    <p class="text-neutral-600">(+244) 945265885 | 99818767</p>
                    <p class="text-neutral-500 text-sm mt-2">Segunda a Sexta: 8h-18h</p>
                </div>
                <div class="bg-white rounded-2xl p-8 text-center shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-20 h-20 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-5">
                        <x-ui.icon name="email" class="w-8 h-8 text-secondary" />
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">E-mail</h3>
                    <p class="text-neutral-600">fonte.saber@escola.ao</p>
                    <p class="text-neutral-500 text-sm mt-2">Respondemos em até 24h</p>
                </div>
                <div class="bg-white rounded-2xl p-8 text-center shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-20 h-20 bg-secondary/10 rounded-full flex items-center justify-center mx-auto mb-5">
                        <x-ui.icon name="location" class="w-8 h-8 text-secondary" />
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Localização</h3>
                    <p class="text-neutral-600">Município do Cazenga, Avenida Ngalo-Kilungu, Kilolo-Kawele</p>
                    <p class="text-neutral-500 text-sm mt-2">Entrada entre Shopping Lindeza e Igreja Católica Bom Pastor</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Map + Form -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid lg:grid-cols-2 gap-12">
                <div class="rounded-2xl overflow-hidden shadow-lg h-96" data-aos="fade-right">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2323.1121053044103!2d13.321080585145822!3d-8.790193018527953!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1a51f18b211e5fa9%3A0xd2f0baffb24c5be4!2sComplexo%20Escolar%20Privado%20Fonte%20de%20Saber!5e0!3m2!1spt-PT!2sau!4v1779952401606!5m2!1spt-PT!2sau" 
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
                <div class="bg-neutral-50 rounded-2xl p-8 shadow-md" data-aos="fade-left">
                    <h2 class="text-2xl font-bold text-primary mb-6">Envie-nos uma Mensagem</h2>
                    <form method="POST" action="" id="contactForm">
                        @csrf
                        <div class="grid md:grid-cols-2 gap-5 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-neutral-700 mb-1">Nome Completo *</label>
                                <input type="text" name="nome" class="w-full px-4 py-2 rounded-xl border border-neutral-300 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-neutral-700 mb-1">E-mail *</label>
                                <input type="email" name="email" class="w-full px-4 py-2 rounded-xl border border-neutral-300 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition" required>
                            </div>
                        </div>
                        <div class="grid md:grid-cols-2 gap-5 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-neutral-700 mb-1">Telefone</label>
                                <input type="tel" name="telefone" class="w-full px-4 py-2 rounded-xl border border-neutral-300 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition" placeholder="+244">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-neutral-700 mb-1">Assunto</label>
                                <select name="assunto" class="w-full px-4 py-2 rounded-xl border border-neutral-300 focus:border-secondary">
                                    <option value="">Selecionar</option>
                                    <option>Informações sobre cursos</option>
                                    <option>Dúvidas sobre matrículas</option>
                                    <option>Parcerias</option>
                                    <option>Outro</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-5">
                            <label class="block text-sm font-medium text-neutral-700 mb-1">Mensagem *</label>
                            <textarea name="mensagem" rows="5" class="w-full px-4 py-2 rounded-xl border border-neutral-300 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition" required></textarea>
                        </div>
                        <button type="submit" class="w-full bg-secondary text-white font-bold py-3 rounded-full hover:bg-secondary-dark transition shadow-md">Enviar Mensagem →</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-neutral-100">
        <div class="container mx-auto px-6 text-center">
            <h3 class="text-2xl font-bold text-primary mb-4">Horário de Funcionamento</h3>
            <p class="text-neutral-600">Secretaria: 8h – 17h (segunda a sexta)</p>
            <p class="text-neutral-600">Aulas: Manhã (7h30-12h30) | Tarde (13h30-18h00)</p>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.getElementById('contactForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = e.target.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
        setTimeout(() => {
            alert('Mensagem enviada com sucesso! Responderemos em breve.');
            e.target.reset();
            btn.disabled = false;
            btn.innerHTML = 'Enviar Mensagem →';
        }, 1500);
    });
</script>
@endpush