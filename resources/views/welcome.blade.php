<!DOCTYPE html>
<html lang="pt-AO">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>FONTE DE SABER • Complexo Escolar Privado</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Tailwind Custom Config -->
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'dourado': '#D4A437',
            'dourado-hover': '#B88A24',
            'roxo': '#5A2385',
            'roxo-hover': '#421863',
            'azul-tech': '#33A9E0',
            'azul-hover': '#1E6D96',
            'laranja-cta': '#F5B328',
            'laranja-cta-hover': '#D99614',
            'text-primary': '#222222',
            'text-secondary': '#6B7280',
            'bg-soft': '#F8F7F4',
          },
          fontFamily: {
            'sans': ['Inter', 'system-ui', 'sans-serif'],
          },
          animation: {
            'marquee': 'marquee 25s linear infinite',
          },
          keyframes: {
            marquee: {
              '0%': { transform: 'translateX(0%)' },
              '100%': { transform: 'translateX(-50%)' },
            }
          }
        }
      }
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,100;14..32,200;14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
  <style>
    html { scroll-behavior: smooth; }
    .hide-scrollbar::-webkit-scrollbar { display: none; }
    .hero-gradient {
      background: radial-gradient(circle at center, rgba(212,164,55,0.08) 0%, rgba(255,255,255,0) 70%);
    }
    .accordion-content {
      transition: max-height 0.3s ease-out, opacity 0.2s ease;
      max-height: 0;
      opacity: 0;
      overflow: hidden;
    }
    .accordion-content.active {
      max-height: 300px;
      opacity: 1;
    }
    body {
      background-color: #FFFFFF;
      color: #222222;
    }
  </style>
</head>
<body class="bg-white text-text-primary font-sans antialiased">

  <!-- ================= NAVBAR (STICKY + BRANCA COM SOMBRA LEVE) ================= -->
  <header class="sticky top-0 z-50 py-4 md:py-5 bg-white/90 backdrop-blur-md border-b border-gray-100">
    <div class="container mx-auto px-6 max-w-7xl">
      <div class="flex items-center justify-between">
        <!-- Logo -->
        <div class="flex items-center gap-2">
          <div class="bg-roxo w-8 h-8 rounded-lg flex items-center justify-center shadow-md">
            <span class="font-bold text-white text-xl">FS</span>
          </div>
          <span class="text-2xl font-bold tracking-tight text-text-primary">FONTE <span class="text-dourado">DE SABER</span></span>
        </div>

        <!-- Desktop Navigation (pill com fundo suave) -->
        <div class="hidden md:block">
          <div class="bg-bg-soft rounded-full px-5 py-2 shadow-sm border border-gray-100">
            <nav class="flex items-center gap-6 text-text-secondary font-medium text-sm lg:text-base">
              <a href="#" class="hover:text-roxo transition">Início</a>
              <a href="#cursos" class="hover:text-roxo transition">Cursos</a>
              <a href="#requisitos" class="hover:text-roxo transition">Requisitos</a>
              <a href="#contacto" class="hover:text-roxo transition">Contacto</a>
              <a href="#matricula" class="hover:text-roxo transition">Matrículas</a>
            </nav>
          </div>
        </div>

        <!-- Botão CTA laranja vivo + menu mobile -->
        <div class="flex items-center gap-4">
          <a href="#matricula" class="hidden md:inline-block bg-laranja-cta text-white font-semibold px-5 py-2.5 rounded-full text-sm shadow-md hover:bg-laranja-cta-hover transition">Matricular Agora</a>
          <button id="mobileMenuBtn" class="md:hidden text-text-primary p-2 rounded-full bg-bg-soft focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
          </button>
        </div>
      </div>

      <!-- Mobile Menu -->
      <div id="mobileMenu" class="hidden md:hidden mt-6 bg-white rounded-2xl p-5 border border-gray-200 shadow-lg">
        <nav class="flex flex-col gap-4">
          <a href="#" class="text-text-primary hover:text-roxo text-lg font-medium py-2 border-b border-gray-100">Início</a>
          <a href="#cursos" class="text-text-primary hover:text-roxo text-lg font-medium py-2 border-b border-gray-100">Cursos</a>
          <a href="#requisitos" class="text-text-primary hover:text-roxo text-lg font-medium py-2 border-b border-gray-100">Requisitos</a>
          <a href="#contacto" class="text-text-primary hover:text-roxo text-lg font-medium py-2 border-b border-gray-100">Contacto</a>
          <a href="#matricula" class="bg-laranja-cta text-center text-white font-semibold py-3 rounded-xl mt-2 hover:bg-laranja-cta-hover transition">Matricular Agora</a>
        </nav>
      </div>
    </div>
  </header>

  <main>
    <!-- ================= HERO SECTION ================= -->
    <section class="relative min-h-[85vh] flex items-center justify-center overflow-hidden px-6">
      <div class="hero-gradient absolute inset-0 opacity-60"></div>
      <div class="relative z-10 text-center max-w-4xl mx-auto">
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-extralight leading-tight text-text-primary">
          Confirmações e Matrículas <br/>
          <span class="font-light text-dourado">ABERTAS</span>
        </h1>
        <p class="text-text-secondary text-lg md:text-xl mt-6 max-w-2xl mx-auto">
          Ano lectivo 2025/2026 – Garanta já a vaga do seu filho. Educação de qualidade do Jardim de Infância ao Ensino Médio Técnico.
        </p>
        <a href="#matricula" class="inline-flex items-center gap-2 bg-laranja-cta text-white font-semibold px-8 py-4 rounded-full text-lg mt-10 shadow-xl hover:bg-laranja-cta-hover transition-all hover:scale-105">
          Pré-matrícula Online
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
        </a>
      </div>
      <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-dourado/40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
      </div>
    </section>

    <!-- ================= CURSOS (GRID) ================= -->
    <section id="cursos" class="py-24 px-6 max-w-7xl mx-auto">
      <div class="text-center mb-16">
        <span class="text-dourado uppercase tracking-wider text-sm font-semibold">Ofertas Formativas</span>
        <h2 class="text-3xl md:text-5xl font-light mt-3 text-text-primary">Cursos e Níveis de Ensino</h2>
        <p class="text-text-secondary max-w-2xl mx-auto mt-4">Da iniciação à formação técnica profissional, com infraestrutura moderna e corpo docente qualificado.</p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card Jardim / Primário -->
        <div class="group bg-white rounded-2xl overflow-hidden border border-gray-200 hover:border-dourado/50 transition-all hover:shadow-lg">
          <div class="bg-gradient-to-br from-amber-50 to-gray-50 p-5 h-36 flex flex-col justify-between">
            <h3 class="text-xl font-bold text-text-primary">Jardim de Infância</h3>
            <div class="flex justify-between items-center"><span class="text-sm font-mono bg-white/70 px-3 py-1 rounded-full text-text-secondary">1º ao 6º ano</span></div>
          </div>
          <div class="p-5"><p class="text-text-secondary text-sm">Educação infantil com metodologia lúdica e valores humanos.</p></div>
        </div>
        <!-- Card I Ciclo -->
        <div class="group bg-white rounded-2xl overflow-hidden border border-gray-200 hover:border-dourado/50 transition-all">
          <div class="bg-gradient-to-br from-amber-50 to-gray-50 p-5 h-36 flex flex-col justify-between">
            <h3 class="text-xl font-bold text-text-primary">Ensino Secundário I Ciclo</h3>
            <div class="flex justify-between items-center"><span class="text-sm font-mono bg-white/70 px-3 py-1 rounded-full text-text-secondary">7ª, 8ª e 9ª Classe</span></div>
          </div>
          <div class="p-5"><p class="text-text-secondary text-sm">Formação geral sólida para continuidade dos estudos.</p></div>
        </div>
        <!-- Card Ensino Médio Técnico -->
        <div class="group bg-white rounded-2xl overflow-hidden border border-gray-200 hover:border-dourado/50 transition-all">
          <div class="bg-gradient-to-br from-amber-50 to-gray-50 p-5 h-36 flex flex-col justify-between">
            <h3 class="text-xl font-bold text-text-primary">Ensino Médio Técnico</h3>
            <div class="flex justify-between items-center"><span class="text-sm font-mono bg-white/70 px-3 py-1 rounded-full text-text-secondary">Profissionalizante</span></div>
          </div>
          <div class="p-5"><p class="text-text-secondary text-sm">Saúde, Informática, Electricidade e Gestão.</p></div>
        </div>
        <!-- Card Laboratórios -->
        <div class="group bg-white rounded-2xl overflow-hidden border border-gray-200 hover:border-dourado/50 transition-all">
          <div class="bg-gradient-to-br from-amber-50 to-gray-50 p-5 h-36 flex flex-col justify-between">
            <h3 class="text-xl font-bold text-text-primary">Laboratórios Especializados</h3>
            <div class="flex justify-between items-center"><span class="text-sm font-mono bg-white/70 px-3 py-1 rounded-full text-text-secondary">Saúde · Informática · Electricidade</span></div>
          </div>
          <div class="p-5"><p class="text-text-secondary text-sm">Aulas práticas em ambientes reais de trabalho.</p></div>
        </div>
      </div>

      <!-- Listagem detalhada dos cursos técnicos com badges roxo e azul para saúde -->
      <div class="mt-12 text-center flex flex-wrap justify-center gap-2">
        <span class="inline-block bg-roxo/10 text-roxo rounded-full px-4 py-1 text-sm font-medium">Análises Clínicas</span>
        <span class="inline-block bg-azul-tech/10 text-azul-tech rounded-full px-4 py-1 text-sm font-medium">Enfermagem</span>
        <span class="inline-block bg-azul-tech/10 text-azul-tech rounded-full px-4 py-1 text-sm font-medium">Farmácia</span>
        <span class="inline-block bg-bg-soft text-text-secondary rounded-full px-4 py-1 text-sm">Gestão Empresarial</span>
        <span class="inline-block bg-bg-soft text-text-secondary rounded-full px-4 py-1 text-sm">Redes e Sistemas Informáticos</span>
        <span class="inline-block bg-bg-soft text-text-secondary rounded-full px-4 py-1 text-sm">Energia e Instalações Eléctricas</span>
      </div>
    </section>

    <!-- ================= DIFERENCIAIS (PROVA SOCIAL) ================= -->
    <section class="py-24 bg-bg-soft border-y border-gray-200">
      <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-8 mb-20">
          <div class="bg-white shadow-sm rounded-2xl p-8 border border-gray-200 flex flex-col md:flex-row gap-6 items-center text-center md:text-left">
            <div class="bg-dourado/10 p-4 rounded-2xl"><svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-dourado" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg></div>
            <div><h3 class="text-4xl md:text-5xl font-extralight text-text-primary">+12 anos</h3><p class="text-text-secondary mt-2">de excelência e tradição no ensino em Luanda</p></div>
          </div>
          <div class="bg-white shadow-sm rounded-2xl p-8 border border-gray-200 flex flex-col md:flex-row gap-6 items-center text-center md:text-left">
            <div class="bg-dourado/10 p-4 rounded-2xl"><svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-dourado" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg></div>
            <div><h3 class="text-4xl md:text-5xl font-extralight text-text-primary">+1500 alunos</h3><p class="text-text-secondary mt-2">formados nos turnos manhã e tarde</p></div>
          </div>
        </div>
        <div class="overflow-hidden"><p class="text-center text-text-secondary mb-8">Nossos alunos e alunas estão nas melhores universidades e empresas do país</p>
          <div class="flex overflow-hidden whitespace-nowrap hide-scrollbar"><div class="flex animate-marquee gap-12 items-center">
            <span class="flex items-center gap-2 text-text-secondary font-medium">🏥 Médicos</span><span class="flex items-center gap-2 text-text-secondary font-medium">⚙️ Engenheiros</span><span class="flex items-center gap-2 text-text-secondary font-medium">💻 Técnicos de Informática</span><span class="flex items-center gap-2 text-text-secondary font-medium">🩺 Enfermeiros</span><span class="flex items-center gap-2 text-text-secondary font-medium">📊 Gestores</span><span class="flex items-center gap-2 text-text-secondary font-medium">⚡ Electricistas</span>
            <span class="flex items-center gap-2 text-text-secondary font-medium">🏥 Médicos</span><span class="flex items-center gap-2 text-text-secondary font-medium">⚙️ Engenheiros</span><span class="flex items-center gap-2 text-text-secondary font-medium">💻 Técnicos de Informática</span><span class="flex items-center gap-2 text-text-secondary font-medium">🩺 Enfermeiros</span><span class="flex items-center gap-2 text-text-secondary font-medium">📊 Gestores</span><span class="flex items-center gap-2 text-text-secondary font-medium">⚡ Electricistas</span>
          </div></div>
        </div>
      </div>
    </section>

    <!-- ================= REQUISITOS & FORMULÁRIO DE PRÉ-MATRÍCULA ================= -->
    <section id="requisitos" class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-12 items-center">
          <div>
            <h2 class="text-3xl md:text-4xl font-light text-text-primary mb-6">Documentos <span class="text-dourado">Necessários</span></h2>
            <ul class="space-y-4 text-text-secondary">
              <li class="flex items-start gap-3"><span class="bg-dourado/20 p-2 rounded-full"><svg class="w-5 h-5 text-dourado" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></span>📁 Uma capa de processo (fotocópia)</li>
              <li class="flex items-start gap-3"><span class="bg-dourado/20 p-2 rounded-full"><svg class="w-5 h-5 text-dourado" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></span>🪪 Cópia do BIC / Cédula pessoal</li>
              <li class="flex items-start gap-3"><span class="bg-dourado/20 p-2 rounded-full"><svg class="w-5 h-5 text-dourado" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></span>📸 Duas fotografias tipo passe</li>
              <li class="flex items-start gap-3"><span class="bg-dourado/20 p-2 rounded-full"><svg class="w-5 h-5 text-dourado" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></span>🎓 Certificado de conclusão da 9ª Classe (para acesso ao Ensino Médio)</li>
            </ul>
            <div class="mt-8 flex flex-wrap gap-4">
              <span class="bg-roxo/10 text-roxo px-4 py-2 rounded-full text-sm font-medium">Turno: Manhã (7h30 – 12h30)</span>
              <span class="bg-roxo/10 text-roxo px-4 py-2 rounded-full text-sm font-medium">Turno: Tarde (13h30 – 18h00)</span>
            </div>
          </div>
          <div id="matricula" class="bg-bg-soft p-8 rounded-2xl shadow-md border border-gray-200">
            <h3 class="text-2xl font-bold text-text-primary mb-4">Pré-matrícula Online</h3>
            <p class="text-text-secondary mb-6">Preencha o formulário abaixo e entraremos em contacto para confirmar a vaga.</p>
            <form class="space-y-4">
              <input type="text" placeholder="Nome completo do estudante" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-azul-tech transition">
              <input type="text" placeholder="Nome do encarregado" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-azul-tech transition">
              <input type="tel" placeholder="Telefone / WhatsApp" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-azul-tech transition">
              <select class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-azul-tech transition">
                <option>Selecione o curso / nível</option>
                <option>Jardim de Infância</option>
                <option>1ª a 6ª Classe</option>
                <option>7ª, 8ª, 9ª Classe</option>
                <option>Ensino Médio Técnico – Saúde (Análises Clínicas, Enfermagem, Farmácia)</option>
                <option>Ensino Médio Técnico – Informática</option>
                <option>Ensino Médio Técnico – Electricidade</option>
                <option>Ensino Médio Técnico – Gestão Empresarial</option>
              </select>
              <button type="submit" class="w-full bg-azul-tech text-white font-bold py-3 rounded-xl hover:bg-azul-hover transition">Enviar Pré-matrícula</button>
            </form>
            <p class="text-xs text-text-secondary/60 mt-4">Os dados serão usados apenas para contacto sobre o processo de matrícula.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= FAQ ACCORDION ================= -->
    <section class="py-24 max-w-4xl mx-auto px-6">
      <div class="text-center mb-12"><h2 class="text-4xl font-light text-text-primary">Perguntas Frequentes</h2><div class="w-20 h-1 bg-dourado mx-auto mt-4 rounded-full"></div></div>
      <div class="bg-white rounded-2xl p-4 md:p-8 border border-gray-200 shadow-sm" id="faqContainer"></div>
    </section>

    <!-- ================= CONTACTO E LOCALIZAÇÃO ================= -->
    <section id="contacto" class="py-24 bg-bg-soft">
      <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-12">
          <div>
            <h2 class="text-3xl font-light text-text-primary mb-6">Fale <span class="text-dourado">Connosco</span></h2>
            <div class="space-y-4 text-text-secondary">
              <p class="flex items-center gap-3"><svg class="w-6 h-6 text-dourado" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>(+244) 945265885 | 99818767</p>
              <p class="flex items-center gap-3"><svg class="w-6 h-6 text-dourado" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>fonte.saber@escola.ao</p>
              <p class="flex items-start gap-3"><svg class="w-6 h-6 text-dourado mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>Município do Cazenga, Avenida Ngalo-Kilungu, Kilolo-Kawele<br>Entrada entre Shopping Lindeza e a Igreja Católica Bom Pastor</p>
            </div>
            <div class="mt-8 flex gap-4">
              <a href="#" class="bg-white p-3 rounded-full shadow-sm text-roxo hover:bg-roxo hover:text-white transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.33 29 29 0 0 0-.46-5.33z" /></svg></a>
              <a href="#" class="bg-white p-3 rounded-full shadow-sm text-roxo hover:bg-roxo hover:text-white transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22.23 0H1.77C0.79 0 0 0.78 0 1.77v20.46C0 23.22 0.79 24 1.77 24h20.46c0.98 0 1.77-0.78 1.77-1.77V1.77C24 0.78 23.21 0 22.23 0zM7.08 20.31H3.55V8.97h3.53v11.34zM5.31 7.41c-1.13 0-2.04-0.92-2.04-2.04 0-1.13 0.91-2.04 2.04-2.04s2.04 0.91 2.04 2.04c0 1.12-0.91 2.04-2.04 2.04zM20.31 20.31h-3.53v-5.44c0-1.3-0.47-2.19-1.64-2.19-0.9 0-1.43 0.6-1.67 1.18-0.09 0.21-0.11 0.51-0.11 0.81v5.64h-3.53V8.97h3.53v1.5c0.47-0.72 1.31-1.75 3.18-1.75 2.32 0 4.06 1.51 4.06 4.76v5.83z" /></svg></a>
              <a href="#" class="bg-white p-3 rounded-full shadow-sm text-roxo hover:bg-roxo hover:text-white transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.17.054 1.805.246 2.227.41.56.215.96.473 1.38.893.42.42.678.82.893 1.38.164.422.356 1.057.41 2.227.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.054 1.17-.246 1.805-.41 2.227-.215.56-.473.96-.893 1.38-.42.42-.82.678-1.38.893-.422.164-1.057.356-2.227.41-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.054-1.805-.246-2.227-.41-.56-.215-.96-.473-1.38-.893-.42-.42-.678-.82-.893-1.38-.164-.422-.356-1.057-.41-2.227-.058-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.054-1.17.246-1.805.41-2.227.215-.56.473-.96.893-1.38.42-.42.82-.678 1.38-.893.422-.164 1.057-.356 2.227-.41 1.266-.058 1.646-.07 4.85-.07zM12 0C8.74 0 8.332.015 7.052.072 5.77.13 4.91.33 4.16.63c-.75.3-1.39.7-2.03 1.34-.64.64-1.04 1.28-1.34 2.03-.3.75-.5 1.61-.558 2.89C.015 8.332 0 8.74 0 12c0 3.26.015 3.668.072 4.948.058 1.28.258 2.14.558 2.89.3.75.7 1.39 1.34 2.03.64.64 1.28 1.04 2.03 1.34.75.3 1.61.5 2.89.558 1.28.058 1.688.072 4.948.072s3.668-.015 4.948-.072c1.28-.058 2.14-.258 2.89-.558.75-.3 1.39-.7 2.03-1.34.64-.64 1.04-1.28 1.34-2.03.3-.75.5-1.61.558-2.89.058-1.28.072-1.688.072-4.948s-.015-3.668-.072-4.948c-.058-1.28-.258-2.14-.558-2.89-.3-.75-.7-1.39-1.34-2.03-.64-.64-1.28-1.04-2.03-1.34-.75-.3-1.61-.5-2.89-.558C15.668.015 15.26 0 12 0z" /></svg></a>
            </div>
          </div>
          <div class="bg-gray-300 rounded-xl h-64 flex items-center justify-center text-text-secondary shadow-md">
            [Mapa interactivo – Google Maps] <br> Avenida Ngalo-Kilungu, Kilolo-Kawele
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- ================= FOOTER ================= -->
  <footer class="bg-roxo text-white py-16 px-6">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
      <div><div class="flex items-center gap-2 mb-6"><div class="bg-dourado w-7 h-7 rounded-md flex items-center justify-center"><span class="text-white font-bold text-lg">FS</span></div><span class="text-white text-xl font-bold">FONTE <span class="text-dourado">DE SABER</span></span></div><p class="text-gray-200 text-sm">Complexo Escolar Privado, formando cidadãos competentes e éticos para o futuro de Angola.</p></div>
      <div><h4 class="font-semibold mb-4">Institucional</h4><ul class="space-y-2 text-gray-200 text-sm"><li><a href="#" class="hover:text-dourado">Sobre nós</a></li><li><a href="#" class="hover:text-dourado">Corpo Docente</a></li><li><a href="#" class="hover:text-dourado">Parcerias</a></li><li><a href="#" class="hover:text-dourado">Política de Privacidade</a></li></ul></div>
      <div><h4 class="font-semibold mb-4">Links úteis</h4><ul class="space-y-2 text-gray-200 text-sm"><li><a href="#cursos" class="hover:text-dourado">Cursos</a></li><li><a href="#requisitos" class="hover:text-dourado">Matrículas</a></li><li><a href="#contacto" class="hover:text-dourado">Contacto</a></li><li><a href="#" class="hover:text-dourado">Calendário Escolar</a></li></ul></div>
      <div><h4 class="font-semibold mb-4">Horário de Funcionamento</h4><p class="text-gray-200 text-sm">Secretaria: 8h – 17h (seg-sex)<br>Aulas: Manhã (7h30-12h30) | Tarde (13h30-18h00)</p><p class="text-xs text-gray-300 mt-4">© 2026 FONTE DE SABER. Todos os direitos reservados.</p></div>
    </div>
  </footer>

  <script>
    // mobile menu toggle
    const menuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    if(menuBtn && mobileMenu) {
      menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
      });
    }

    // FAQ accordion data (adaptado para escola)
    const faqData = [
      { q: "Quais são os turnos disponíveis?", a: "Funcionamos nos turnos da manhã (7h30 – 12h30) e tarde (13h30 – 18h00). O Ensino Primário e I Ciclo funcionam apenas de manhã; o Ensino Médio Técnico tem oferta nos dois turnos." },
      { q: "A escola possui laboratórios?", a: "Sim. Dispomos de laboratórios de Análises Clínicas, Enfermagem, Farmácia, Informática e Electricidade, totalmente equipados para as aulas práticas." },
      { q: "Como faço a pré-matrícula?", a: "Pode preencher o formulário nesta página ou dirigir-se à secretaria da escola com os documentos necessários. Em breve lançaremos o sistema online SIGE." },
      { q: "A escola aceita transferências de outras instituições?", a: "Sim, mediante análise curricular e vagas disponíveis. Solicite na secretaria." },
      { q: "Oferecem actividades extracurriculares?", a: "Sim, incluindo feiras científicas, palestras, open days, visitas de estudo e apoio psicológico." }
    ];

    const faqContainer = document.getElementById('faqContainer');
    function buildAccordion() {
      let html = '';
      faqData.forEach((item, idx) => {
        html += `
          <div class="border-b border-gray-200 last:border-none">
            <button class="faq-btn w-full flex justify-between items-center py-6 text-left text-text-primary font-medium text-lg hover:text-dourado transition" data-idx="${idx}">
              <span>${item.q}</span>
              <svg class="chevron w-5 h-5 text-dourado transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
            </button>
            <div class="faq-content overflow-hidden transition-all max-h-0 opacity-0" data-idx="${idx}">
              <div class="pb-6 text-text-secondary leading-relaxed border-l-2 border-dourado pl-4">${item.a}</div>
            </div>
          </div>
        `;
      });
      faqContainer.innerHTML = html;
      document.querySelectorAll('.faq-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          const idx = btn.dataset.idx;
          const content = document.querySelector(`.faq-content[data-idx="${idx}"]`);
          const chevron = btn.querySelector('.chevron');
          const isActive = content.classList.contains('active');
          document.querySelectorAll('.faq-content').forEach(c => {
            if(c !== content) {
              c.classList.remove('active');
              c.style.maxHeight = null;
              c.style.opacity = '0';
              const otherBtn = document.querySelector(`.faq-btn[data-idx="${c.dataset.idx}"] .chevron`);
              if(otherBtn) otherBtn.style.transform = 'rotate(0deg)';
            }
          });
          if(!isActive) {
            content.classList.add('active');
            content.style.maxHeight = content.scrollHeight + "px";
            content.style.opacity = '1';
            chevron.style.transform = 'rotate(180deg)';
          } else {
            content.classList.remove('active');
            content.style.maxHeight = null;
            content.style.opacity = '0';
            chevron.style.transform = 'rotate(0deg)';
          }
        });
      });
      // abrir a primeira por padrão
      const firstBtn = document.querySelector('.faq-btn');
      if(firstBtn) firstBtn.click();
    }
    buildAccordion();
  </script>
</body>
</html>