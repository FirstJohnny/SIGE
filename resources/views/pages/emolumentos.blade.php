@extends('layouts.app')

@section('title', 'Emolumentos - FONTE DE SABER')

@section('content')
    <section class="relative bg-gradient-to-r from-primary to-primary-light pt-32 pb-16 md:pt-40 md:pb-20">
        <div class="absolute inset-0 bg-[url('assets/image/pattern.png')] opacity-10"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Emolumentos</h1>
            <p class="text-white/90 text-lg max-w-2xl mx-auto">Tabela de taxas e serviços académicos</p>
        </div>
    </section>

    <section class="py-20 bg-neutral-50">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-8" data-aos="fade-up">
                <div class="bg-primary text-white px-6 py-4">
                    <h2 class="text-xl font-bold">Taxas de Serviços</h2>
                </div>
                <div class="divide-y divide-neutral-100">
                    @php
                        $emolumentos = [
                            ['servico' => 'Pré-inscrição (candidatura)', 'valor' => '10.000 Kz'],
                            ['servico' => 'Matrícula anual', 'valor' => '35.000 Kz'],
                            ['servico' => 'Propina mensal (Ensino Infantil)', 'valor' => '45.000 Kz'],
                            ['servico' => 'Propina mensal (Ensino Fundamental)', 'valor' => '55.000 Kz'],
                            ['servico' => 'Propina mensal (1º Ciclo)', 'valor' => '65.000 Kz'],
                            ['servico' => 'Propina mensal (2º Ciclo / Técnico)', 'valor' => '75.000 Kz'],
                            ['servico' => 'Seguro escolar', 'valor' => '5.000 Kz'],
                            ['servico' => 'Material didático (kit anual)', 'valor' => '25.000 Kz'],
                            ['servico' => 'Atestado / Declaração', 'valor' => '2.500 Kz'],
                            ['servico' => 'Certidão de conclusão', 'valor' => '10.000 Kz'],
                            ['servico' => 'Transferência de escola', 'valor' => '15.000 Kz'],
                        ];
                    @endphp
                    @foreach($emolumentos as $item)
                    <div class="flex justify-between items-center px-6 py-4 hover:bg-neutral-50 transition">
                        <span class="text-neutral-800">{{ $item['servico'] }}</span>
                        <span class="font-bold text-secondary">{{ $item['valor'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="bg-amber-50 border-l-4 border-secondary p-5 rounded-r-xl">
                <p class="text-sm text-neutral-700"><strong>Nota:</strong> Os valores podem ser ajustados anualmente. Consulte a secretaria para informações actualizadas e descontos para irmãos.</p>
            </div>
        </div>
    </section>
@endsection