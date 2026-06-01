@extends('layouts.dashboard')

@section('title', 'Director Geral | Dashboard')

@section('dashboard-content')
<div>
    <div class="page-header">
        <div><div class="page-title">Director Geral</div><div class="page-subtitle">Visão estratégica e financeira</div></div>
        <span class="badge-perfil">DIRECTOR GERAL</span>
    </div>
    <div class="stat-grid">
        <x-dashboard.stat-card color="blue" icon="academic" value="1.284" label="Alunos" trend="+5%" />
        <x-dashboard.stat-card color="green" icon="cash" value="Kz 4.2M" label="Receita Mensal" trend="+12%" />
        <x-dashboard.stat-card color="orange" icon="cash" value="Kz 2.8M" label="Despesas" trend="+8%" />
        <x-dashboard.stat-card color="purple" icon="chart" value="Kz 1.4M" label="Lucro Líquido" trend="+15%" />
    </div>
    <div class="mid-row">
        <x-dashboard.chart-card title="Receita vs Despesa" type="line" :labels="['Jan','Fev','Mar','Abr','Mai','Jun','Jul']" :data="[3.2,3.5,3.8,4.0,4.2,4.5,4.8]" />
        <x-dashboard.events-card :events="[
            ['day'=>12,'month'=>'Jun','title'=>'Reunião Conselho Directivo','time'=>'10:00','pill'=>'Estratégia','pillColor'=>'purple'],
            ['day'=>25,'month'=>'Jun','title'=>'Entrega de Certificados','time'=>'14:00','pill'=>'Cerimónia','pillColor'=>'orange']
        ]" />
    </div>
    <div class="bot-row">
        <x-dashboard.data-table :rows="[]" title="Indicadores de Desempenho" :headers="['Métrica', 'Valor', 'Meta', 'Status']" />
        <x-dashboard.quick-actions :actions="['Relatório Financeiro','Metas Estratégicas','Reuniões']" />
    </div>
    <div class="content-footer">© {{ date('Y') }} Fonte de Saber – Todos os direitos reservados.</div>
</div>
@endsection