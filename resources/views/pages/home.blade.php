@extends('layouts.app')

@section('title', 'FONTE DE SABER • Complexo Escolar Privado')

@section('content')
   <x-sections.hero-carousel />
    <x-sections.sobre-nos /> 
    <x-sections.cursos /> 
    <x-sections.cursos-tecnicos />
    <x-sections.nossos-valores />
    <x-sections.diferenciais />
     <x-sections.noticias />
     <x-sections.eventos /> 
     <x-sections.galeria />
     <x-sections.faq />
     <x-sections.contacto />
    <x-sections.matriculas-abertas />
@endsection

@push('styles')
    <style>
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .faq-content {
            transition: max-height 0.3s ease-out, opacity 0.2s ease;
            max-height: 0;
            opacity: 0;
            overflow: hidden;
        }
        .faq-content.active {
            max-height: 300px;
            opacity: 1;
        }
    </style>
@endpush


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Accordion FAQ
        function handleAccordion(e) {
            const btn = e.currentTarget;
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
        }

        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if(mutation.type === 'childList') {
                    document.querySelectorAll('.faq-btn').forEach(btn => {
                        btn.removeEventListener('click', handleAccordion);
                        btn.addEventListener('click', handleAccordion);
                    });
                }
            });
        });
        const faqContainer = document.getElementById('faqContainer');
        if(faqContainer) observer.observe(faqContainer, { childList: true, subtree: true });
    });
</script>
@endpush