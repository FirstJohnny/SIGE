@extends('layouts.dashboard')

@section('title', 'Super Admin')

@section('nav-items')
  <div class="nav-item active">
    <span class="notch-top"></span>
    <a href="{{ route('superadmin.dashboard') }}" class="nav-btn" title="Início">
      <svg viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
    </a>
    <span class="notch-bottom"></span>
  </div>
  <div class="nav-item">
    <a href="#" class="nav-btn" title="Utilizadores">
      <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
    </a>
  </div>
  <div class="nav-item">
    <a href="#" class="nav-btn" title="Turmas">
      <svg viewBox="0 0 24 24"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/></svg>
    </a>
  </div>
  <div class="nav-item">
    <a href="#" class="nav-btn" title="Financeiro">
      <svg viewBox="0 0 24 24"><path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/></svg>
    </a>
  </div>
  <div class="nav-item">
    <a href="#" class="nav-btn" title="Logs do Sistema">
      <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
    </a>
  </div>
  <div class="nav-item">
    <a href="#" class="nav-btn" title="Configurações">
      <svg viewBox="0 0 24 24"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.56-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/></svg>
    </a>
  </div>
@endsection

@section('dashboard-content')
<div class="page">
  <div class="page-header">
    <div>
      <div class="page-title">Painel do Super Admin</div>
      <div class="page-subtitle">Visão total do sistema — todos os módulos e perfis</div>
    </div>
    <div class="page-header-right">
      <span class="badge-ano">Ano Lectivo 2025/2026</span>
      <button class="btn-primary">+ Novo Utilizador</button>
    </div>
  </div>

  <!-- STAT CARDS -->
  <div class="stat-grid">
    <div class="stat-card blue">
      <div class="stat-icon">
        <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
      </div>
      <div class="stat-info">
        <div class="stat-value">1 248</div>
        <div class="stat-label">Total de Alunos</div>
        <div class="stat-trend up">▲ +38 este mês</div>
      </div>
    </div>
    <div class="stat-card green">
      <div class="stat-icon">
        <svg viewBox="0 0 24 24"><path d="M20 6h-2.18c.07-.44.18-.86.18-1.3C18 2.12 15.88 0 13.3 0c-1.3 0-2.4.52-3.27 1.35C9.17.52 8.06 0 6.7 0 4.12 0 2 2.12 2 4.7c0 .44.1.86.18 1.3H0l1 14h22l1-14h-4zm-2.7-1.3c0 .92-.76 1.66-1.7 1.66s-1.7-.74-1.7-1.66c0-.92.76-1.66 1.7-1.66s1.7.74 1.7 1.66zM6.7 3.4c.94 0 1.7.74 1.7 1.66 0 .92-.76 1.66-1.7 1.66S5 6.08 5 5.16 5.76 3.4 6.7 3.4z"/></svg>
      </div>
      <div class="stat-info">
        <div class="stat-value">89</div>
        <div class="stat-label">Utilizadores Activos</div>
        <div class="stat-trend up">▲ +5 novos</div>
      </div>
    </div>
    <div class="stat-card orange">
      <div class="stat-icon">
        <svg viewBox="0 0 24 24"><path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/></svg>
      </div>
      <div class="stat-info">
        <div class="stat-value">Kz 4.2M</div>
        <div class="stat-label">Receita Mensal</div>
        <div class="stat-trend up">▲ +12% vs mês ant.</div>
      </div>
    </div>
    <div class="stat-card red">
      <div class="stat-icon">
        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
      </div>
      <div class="stat-info">
        <div class="stat-value">3</div>
        <div class="stat-label">Erros de Sistema</div>
        <div class="stat-trend down">▼ ver logs</div>
      </div>
    </div>
  </div>

  <!-- MID ROW -->
  <div class="mid-row">
    <div class="chart-card">
      <div class="card-header">
        <div class="card-title">Matrículas por Mês</div>
        <div class="chart-tabs">
          <button class="ctab active">2025</button>
          <button class="ctab">2024</button>
        </div>
      </div>
      <canvas id="barChart" height="180"></canvas>
    </div>
    <div class="events-card">
      <div class="card-header">
        <div class="card-title">Próximos Eventos</div>
        <a class="card-link">Ver todos</a>
      </div>
      <div class="events-list">
        <div class="event-item">
          <div class="event-date-box blue-bg"><span class="ev-day">12</span><span class="ev-mon">Jun</span></div>
          <div class="event-info"><div class="event-name">Reunião de Pais e Enc.</div><div class="event-meta">09:00 · Sala Magna</div></div>
          <span class="ev-pill blue-pill">Oficial</span>
        </div>
        <div class="event-item">
          <div class="event-date-box green-bg"><span class="ev-day">18</span><span class="ev-mon">Jun</span></div>
          <div class="event-info"><div class="event-name">Exames Finais — 12ª Classe</div><div class="event-meta">08:00 · Todos os Blocos</div></div>
          <span class="ev-pill green-pill">Exame</span>
        </div>
        <div class="event-item">
          <div class="event-date-box orange-bg"><span class="ev-day">25</span><span class="ev-mon">Jun</span></div>
          <div class="event-info"><div class="event-name">Entrega de Certificados</div><div class="event-meta">14:00 · Auditório</div></div>
          <span class="ev-pill orange-pill">Cerimónia</span>
        </div>
        <div class="event-item">
          <div class="event-date-box red-bg"><span class="ev-day">02</span><span class="ev-mon">Jul</span></div>
          <div class="event-info"><div class="event-name">Prazo Matrículas 2025/26</div><div class="event-meta">Prazo final · Secretaria</div></div>
          <span class="ev-pill red-pill">Prazo</span>
        </div>
      </div>
    </div>
  </div>

  <!-- BOT ROW -->
  <div class="bot-row">
    <div class="table-card">
      <div class="card-header">
        <div class="card-title">Últimos Utilizadores Registados</div>
        <a class="card-link">Ver todos</a>
      </div>
      <table class="data-table">
        <thead><tr><th>Nome</th><th>Perfil</th><th>Estado</th></tr></thead>
        <tbody>
          <tr><td><div class="student-cell"><div class="stu-av" style="background:#1a7fc1">AM</div>Ana Martins</div></td><td>Professor</td><td><span class="status-pill paid">Activo</span></td></tr>
          <tr><td><div class="student-cell"><div class="stu-av" style="background:#43c59e">JS</div>João Silva</div></td><td>Secretaria</td><td><span class="status-pill paid">Activo</span></td></tr>
          <tr><td><div class="student-cell"><div class="stu-av" style="background:#f7a44a">MC</div>Maria Costa</div></td><td>Aluno</td><td><span class="status-pill pending">Pendente</span></td></tr>
          <tr><td><div class="student-cell"><div class="stu-av" style="background:#e05c5c">PF</div>Pedro Fernandes</div></td><td>Encarregado</td><td><span class="status-pill paid">Activo</span></td></tr>
        </tbody>
      </table>
    </div>
    <div class="donut-card">
      <div class="card-header"><div class="card-title">Perfis</div></div>
      <div class="donut-wrap"><canvas id="donutChart" width="140" height="140"></canvas><div class="donut-center-label"><span class="dcl-value">89</span><span class="dcl-sub">Total</span></div></div>
      <div class="donut-legend">
        <div class="dl-item"><span class="dl-dot" style="background:#1a7fc1"></span>Professores <b>32</b></div>
        <div class="dl-item"><span class="dl-dot" style="background:#43c59e"></span>Secretaria <b>8</b></div>
        <div class="dl-item"><span class="dl-dot" style="background:#f7a44a"></span>Direcção <b>5</b></div>
        <div class="dl-item"><span class="dl-dot" style="background:#f4a7b9"></span>Outros <b>44</b></div>
      </div>
    </div>
    <div class="quick-card">
      <div class="card-header"><div class="card-title">Acções Rápidas</div></div>
      <div class="quick-list">
        <button class="quick-btn"><span class="qb-icon blue-bg"><svg viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg></span><span>Novo Utilizador</span></button>
        <button class="quick-btn"><span class="qb-icon green-bg"><svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg></span><span>Ver Logs do Sistema</span></button>
        <button class="quick-btn"><span class="qb-icon orange-bg"><svg viewBox="0 0 24 24"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.56-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/></svg></span><span>Configurações</span></button>
        <button class="quick-btn"><span class="qb-icon red-bg"><svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg></span><span>Relatório Geral</span></button>
        <button class="quick-btn"><span class="qb-icon purple-bg"><svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg></span><span>Gerir Permissões</span></button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
  // Bar chart
  const canvas = document.getElementById('barChart');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  const data = [62,55,78,91,84,110,105,120,98,88,70,45];
  const labels = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
  canvas.width = canvas.offsetWidth || 460; canvas.height = 180;
  const W = canvas.width, H = 180;
  const pad = {top:16,right:10,bottom:30,left:36};
  const chartW = W-pad.left-pad.right, chartH = H-pad.top-pad.bottom;
  const maxVal = 140, barW = chartW/data.length*0.55, gap = chartW/data.length;
  ctx.clearRect(0,0,W,H);
  [0,35,70,105,140].forEach(v => {
    const y = pad.top+chartH-(v/maxVal)*chartH;
    ctx.strokeStyle='#f0f4f8'; ctx.lineWidth=1;
    ctx.beginPath(); ctx.moveTo(pad.left,y); ctx.lineTo(W-pad.right,y); ctx.stroke();
    ctx.fillStyle='#b0bec5'; ctx.font='9px Poppins,sans-serif'; ctx.textAlign='right';
    ctx.fillText(v,pad.left-5,y+3);
  });
  data.forEach((v,i) => {
    const x=pad.left+i*gap+(gap-barW)/2, bH=(v/maxVal)*chartH, y=pad.top+chartH-bH;
    const grad=ctx.createLinearGradient(0,y,0,y+bH);
    grad.addColorStop(0,'#1a7fc1'); grad.addColorStop(1,'#5bb4e5');
    ctx.fillStyle=grad;
    const r=Math.min(5,barW/2);
    ctx.beginPath(); ctx.moveTo(x+r,y); ctx.lineTo(x+barW-r,y);
    ctx.quadraticCurveTo(x+barW,y,x+barW,y+r); ctx.lineTo(x+barW,y+bH);
    ctx.lineTo(x,y+bH); ctx.lineTo(x,y+r); ctx.quadraticCurveTo(x,y,x+r,y); ctx.closePath(); ctx.fill();
    ctx.fillStyle='#7f8c8d'; ctx.font='9px Poppins,sans-serif'; ctx.textAlign='center';
    ctx.fillText(labels[i],x+barW/2,H-pad.bottom+14);
  });

  // Donut
  const dc = document.getElementById('donutChart');
  if (!dc) return;
  const dctx=dc.getContext('2d');
  const ddata=[32,8,5,44], colors=['#1a7fc1','#43c59e','#f7a44a','#f4a7b9'];
  const total=ddata.reduce((a,b)=>a+b,0); let start=-Math.PI/2;
  dctx.clearRect(0,0,140,140);
  ddata.forEach((v,i)=>{
    const angle=(v/total)*2*Math.PI;
    dctx.beginPath(); dctx.moveTo(70,70); dctx.arc(70,70,55,start,start+angle);
    dctx.closePath(); dctx.fillStyle=colors[i]; dctx.fill(); start+=angle;
  });
  dctx.beginPath(); dctx.arc(70,70,36,0,2*Math.PI); dctx.fillStyle='white'; dctx.fill();
})();
</script>
@endpush