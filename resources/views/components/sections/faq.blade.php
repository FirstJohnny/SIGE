<section class="py-24 max-w-4xl mx-auto px-6 reveal">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-light text-neutral-900">Perguntas Frequentes</h2>
        <div class="w-20 h-1 bg-secondary mx-auto mt-4 rounded-full"></div>
    </div>
    <div class="bg-white rounded-2xl p-4 md:p-8 border border-neutral-200 shadow-sm" id="faqContainer">
        {{-- Accordion populado via JS --}}
    </div>
</section>

@push('scripts')
@php
    $defaultFaqs = [
        ['q' => 'Quais são os turnos disponíveis?', 'a' => 'Funcionamos nos turnos da manhã (7h30 – 12h30) e tarde (13h30 – 18h00). O Ensino Primário e I Ciclo funcionam apenas de manhã; o Ensino Médio Técnico tem oferta nos dois turnos.'],
        ['q' => 'A escola possui laboratórios?', 'a' => 'Sim. Dispomos de laboratórios de Análises Clínicas, Enfermagem, Farmácia, Informática e Electricidade, totalmente equipados para as aulas práticas.'],
        ['q' => 'Como faço a pré-matrícula?', 'a' => 'Pode preencher o formulário nesta página ou dirigir-se à secretaria da escola com os documentos necessários. Em breve lançaremos o sistema online SIGE.'],
        ['q' => 'A escola aceita transferências de outras instituições?', 'a' => 'Sim, mediante análise curricular e vagas disponíveis. Solicite na secretaria.'],
        ['q' => 'Oferecem actividades extracurriculares?', 'a' => 'Sim, incluindo feiras científicas, palestras, open days, visitas de estudo e apoio psicológico.'],
    ];
    $faqDataJson = json_encode($faqs ?? $defaultFaqs);
@endphp
<script>
    const faqData = {!! $faqDataJson !!};

    function buildAccordion() {
        let html = '';
        faqData.forEach((item, idx) => {
            html += `
                <div class="border-b border-neutral-200 last:border-none">
                    <button class="faq-btn w-full flex justify-between items-center py-6 text-left text-neutral-900 font-medium text-lg hover:text-secondary transition" data-idx="${idx}">
                        <span>${item.q}</span>
                        <svg class="chevron w-5 h-5 text-secondary transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div class="faq-content overflow-hidden transition-all max-h-0 opacity-0" data-idx="${idx}">
                        <div class="pb-6 text-neutral-500 leading-relaxed border-l-2 border-secondary pl-4">${item.a}</div>
                    </div>
                </div>
            `;
        });
        document.getElementById('faqContainer').innerHTML = html;
    }
    buildAccordion();

    document.getElementById('faqContainer').addEventListener('click', function(e) {
        const btn = e.target.closest('.faq-btn');
        if (!btn) return;
        const idx = btn.dataset.idx;
        const content = document.querySelector(`.faq-content[data-idx="${idx}"]`);
        const chevron = btn.querySelector('.chevron');
        const isOpen = content.style.maxHeight && content.style.maxHeight !== '0px';

        if (isOpen) {
            content.style.maxHeight = '0px';
            content.style.opacity = '0';
            chevron.style.transform = 'rotate(0deg)';
        } else {
            content.style.maxHeight = content.scrollHeight + 'px';
            content.style.opacity = '1';
            chevron.style.transform = 'rotate(180deg)';
        }
    });
</script>
@endpush