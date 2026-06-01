@extends('layouts.app')

@section('title', 'Política de Privacidade - FONTE DE SABER')

@section('content')
    <section class="relative bg-gradient-to-r from-primary to-primary-light pt-32 pb-16 md:pt-40 md:pb-20">
        <div class="absolute inset-0 bg-[url('assets/image/pattern.png')] opacity-10"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Política de Privacidade</h1>
            <p class="text-white/90 text-lg max-w-2xl mx-auto">O compromisso com a protecção dos seus dados pessoais</p>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="prose prose-neutral max-w-none text-neutral-600" data-aos="fade-up">
                <p class="text-sm text-neutral-400 border-l-4 border-secondary pl-4 py-1 bg-neutral-50 -ml-4 mb-8">Última actualização: Maio de 2026</p>
                
                <h2 class="text-2xl font-bold text-primary mt-8 mb-4 flex items-center gap-2"><span class="w-8 h-0.5 bg-secondary rounded-full"></span>1. Informações recolhidas</h2>
                <p>Ao utilizar o nosso site e formulários de matrícula, podemos recolher os seguintes dados: nome, contacto telefónico, e-mail, documentos de identificação, histórico escolar e informações sobre o encarregado de educação.</p>
                
                <h2 class="text-2xl font-bold text-primary mt-8 mb-4 flex items-center gap-2"><span class="w-8 h-0.5 bg-secondary rounded-full"></span>2. Finalidade do tratamento</h2>
                <p>Os dados são utilizados exclusivamente para:</p>
                <ul class="list-disc pl-6 space-y-1">
                    <li>Processo de pré-matrícula e matrícula</li>
                    <li>Comunicação sobre eventos, calendário escolar e avisos</li>
                    <li>Registo académico e emissão de documentos</li>
                    <li>Melhoria dos nossos serviços e atendimento</li>
                </ul>
                
                <h2 class="text-2xl font-bold text-primary mt-8 mb-4 flex items-center gap-2"><span class="w-8 h-0.5 bg-secondary rounded-full"></span>3. Compartilhamento</h2>
                <p>Não vendemos nem alugamos seus dados pessoais. As informações podem ser compartilhadas apenas com autoridades educacionais ou órgãos reguladores quando exigido por lei.</p>
                
                <h2 class="text-2xl font-bold text-primary mt-8 mb-4 flex items-center gap-2"><span class="w-8 h-0.5 bg-secondary rounded-full"></span>4. Segurança</h2>
                <p>Adoptamos medidas técnicas e organizacionais para proteger os dados contra acesso não autorizado, perda ou destruição. O acesso interno é restrito a funcionários autorizados.</p>
                
                <h2 class="text-2xl font-bold text-primary mt-8 mb-4 flex items-center gap-2"><span class="w-8 h-0.5 bg-secondary rounded-full"></span>5. Direitos do titular</h2>
                <p>Você pode solicitar a correcção, eliminação ou portabilidade dos seus dados através do e-mail <a href="mailto:fonte.saber@escola.ao" class="text-secondary font-medium hover:underline">fonte.saber@escola.ao</a>.</p>
                
                <div class="bg-amber-50 border-l-4 border-secondary p-5 rounded-r-xl mt-8">
                    <p class="text-sm">Ao preencher nossos formulários, você declara estar ciente e de acordo com esta política.</p>
                </div>
            </div>
        </div>
    </section>
@endsection