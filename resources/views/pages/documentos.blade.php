@extends('layouts.app')

@section('title', 'Documentos - FONTE DE SABER')

@section('content')
    <section class="relative bg-gradient-to-r from-primary to-primary-light pt-32 pb-16 md:pt-40 md:pb-20">
        <div class="absolute inset-0 bg-[url('assets/image/pattern.png')] opacity-10"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Documentos Úteis</h1>
            <p class="text-white/90 text-lg max-w-2xl mx-auto">Aceda aos documentos institucionais, regulamentos e formulários</p>
        </div>
    </section>

    <section class="py-20 bg-neutral-50">
        <div class="container mx-auto px-6 max-w-5xl">
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th class="px-6 py-4">Documento</th>
                                <th class="px-6 py-4">Data</th>
                                <th class="px-6 py-4">Download</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100">
                            @php
                                $docs = [
                                    ['name' => 'Calendário Escolar 2026-2027', 'date' => '10/12/2025', 'file' => 'calendario.pdf'],
                                    ['name' => 'Regulamento Interno', 'date' => '15/01/2026', 'file' => 'regulamento.pdf'],
                                    ['name' => 'Ficha de Inscrição - Ano Lectivo 2026-2027', 'date' => '01/02/2026', 'file' => 'ficha-inscricao.pdf'],
                                    ['name' => 'Manual do Aluno', 'date' => '20/02/2026', 'file' => 'manual-aluno.pdf'],
                                    ['name' => 'Política de Privacidade', 'date' => '05/03/2026', 'file' => 'politica-privacidade.pdf'],
                                    ['name' => 'Guião de Matrícula Online', 'date' => '10/03/2026', 'file' => 'guia-matricula.pdf'],
                                ];
                            @endphp
                            @foreach($docs as $doc)
                            <tr class="group hover:bg-neutral-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <x-ui.icon name="document" class="w-5 h-5 text-secondary" />
                                        <span class="font-medium text-neutral-800">{{ $doc['name'] }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-neutral-500 text-sm">{{ $doc['date'] }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ asset('storage/documentos/'.$doc['file']) }}" class="text-secondary hover:text-secondary-dark inline-flex items-center gap-1 transition" download>
                                        <x-ui.icon name="download" class="w-4 h-4" /> Baixar
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <p class="text-center text-neutral-500 text-sm mt-8">Caso não encontre algum documento, solicite através do e-mail <a href="mailto:fonte.saber@escola.ao" class="text-secondary">fonte.saber@escola.ao</a>.</p>
        </div>
    </section>
@endsection