<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard | Fonte de Saber')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('styles')
    <style>
        /* ===== ESTILOS ORGÂNICOS DO SIDEBAR (CARACOL) ===== */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary: #0F172A;
            --primary-light: #1E293B;
            --secondary: #F59E0B;
            --secondary-dark: #D97706;
            --bg: #f0f4f8;
            --main-bg: #f5f8fb;
            --text: #2c3e50;
            --text-light: #7f8c8d;
            --border: #dce6ef;
            --topbar-h: 52px;
            --sidebar-bg: #0F172A;
            --sidebar-accent: #F59E0B;
        }
        .shell { display: flex; height: 100vh; overflow: hidden; }
        .sidebar {
            width: 58px;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 16px 0 12px;
            gap: 2px;
            flex-shrink: 0;
            z-index: 20;
        }
        .sidebar-logo {
            width: 36px; height: 36px; margin-bottom: 20px;
            background: rgba(255,255,255,0.1); border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
        }
        .sidebar-logo svg { width: 24px; height: 24px; fill: white; }
        .nav-item { position: relative; width: 58px; height: 44px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .nav-btn {
            width: 36px; height: 36px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: rgba(255,255,255,0.45);
            background: transparent; border: none;
            transition: color 0.2s; position: relative; z-index: 2;
        }
        .nav-btn svg { width: 18px; height: 18px; fill: currentColor; }
        .nav-btn:hover { color: rgba(255,255,255,0.85); }
        .nav-item.active .nav-btn { color: var(--sidebar-bg); background: var(--sidebar-accent); border-radius: 50%; width: 40px; height: 40px; }
        .nav-item.active::before {
            content: ''; position: absolute; right: 0; top: 50%; transform: translateY(-50%);
            width: 46px; height: 56px; background: var(--bg); border-radius: 28px 0 0 28px; z-index: 1;
        }
        .nav-item.active .notch-top, .nav-item.active .notch-bottom {
            position: absolute; right: 0; width: 20px; height: 20px; background: var(--sidebar-bg); z-index: 3;
        }
        .nav-item.active .notch-top { top: -20px; border-bottom-right-radius: 20px; box-shadow: 6px 6px 0 6px var(--bg); }
        .nav-item.active .notch-bottom { bottom: -20px; border-top-right-radius: 20px; box-shadow: 6px -6px 0 6px var(--bg); }
        .nav-sep { width: 28px; height: 1px; background: rgba(255,255,255,0.1); margin: 4px 0; }
        .sidebar-spacer { flex: 1; }
        .sidebar-avatar { width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, var(--secondary), var(--secondary-dark)); display: flex; align-items: center; justify-content: center; color: white; font-size: 13px; font-weight: 700; cursor: pointer; margin-top: 6px; }

        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; background: var(--main-bg); }
        .topbar {
            height: var(--topbar-h); background: white; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between; padding: 0 22px;
        }
        .school-name { font-size: 11px; font-weight: 700; color: var(--primary); text-transform: uppercase; }
        .school-year { font-size: 9.5px; color: var(--text-light); }
        .profile-selector { background: var(--bg); border-radius: 20px; padding: 4px 12px; border: 1px solid var(--border); font-size: 12px; }
        .avatar-wrap { display: flex; align-items: center; gap: 8px; }
        .avatar { width: 30px; height: 30px; border-radius: 50%; background: linear-gradient(135deg, var(--secondary), var(--secondary-dark)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; }
        .avatar-name { font-size: 11px; font-weight: 600; }
        .avatar-status { font-size: 9.5px; color: #27ae60; }
        .topbar-clock { text-align: right; border-left: 1px solid var(--border); padding-left: 14px; }
        .clock-time { font-size: 20px; font-weight: 700; color: var(--primary); }
        .clock-date { font-size: 9px; color: var(--text-light); }

        /* conteúdo principal */
        .dashboard-content { padding: 20px 24px; overflow-y: auto; height: calc(100vh - var(--topbar-h)); }
        .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 16px; }
        .mid-row { display: grid; grid-template-columns: 1fr 280px; gap: 14px; margin-bottom: 16px; }
        .bot-row { display: grid; grid-template-columns: 1fr 240px; gap: 14px; margin-bottom: 16px; }
        .stat-card, .chart-card, .events-card, .table-card, .quick-card { background: white; border-radius: 14px; padding: 16px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }
        .card-header { display: flex; justify-content: space-between; margin-bottom: 14px; }
        .card-title { font-size: 13px; font-weight: 700; color: var(--text); }
        .status-pill { padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: 600; }
        .status-pill.paid { background: #e6f9f3; color: #43c59e; }
        .status-pill.pending { background: #fef3e6; color: #f7a44a; }
        .status-pill.overdue { background: #fdecea; color: #e05c5c; }
        .data-table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .data-table th { text-align: left; padding: 10px 12px; background: #f8fafc; border-bottom: 1px solid var(--border); font-weight: 600; }
        .data-table td { padding: 10px 12px; border-bottom: 1px solid #f0f4f8; }
        .quick-list { display: flex; flex-direction: column; gap: 8px; }
        .quick-btn { display: flex; align-items: center; gap: 10px; width: 100%; background: #f8fafc; border: 1px solid var(--border); border-radius: 9px; padding: 8px 10px; font-size: 11px; transition: all 0.12s; cursor: pointer; }
        .quick-btn:hover { background: var(--secondary); color: white; }
        .events-list { display: flex; flex-direction: column; gap: 10px; }
        .event-item { display: flex; align-items: center; gap: 10px; }
        .event-date-box { width: 38px; height: 38px; border-radius: 10px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #e8f3fc; }
        .ev-day { font-size: 14px; font-weight: 700; }
        .ev-mon { font-size: 9px; text-transform: uppercase; }
        .content-footer { text-align: center; padding: 14px 0 10px; font-size: 10px; color: #b0bec5; border-top: 1px solid var(--border); margin-top: auto; }
        .badge-perfil { background: var(--secondary); color: white; font-size: 10px; padding: 4px 12px; border-radius: 20px; }
        .page-header { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .page-title { font-size: 20px; font-weight: 700; }
        .page-subtitle { font-size: 12px; color: var(--text-light); }
    </style>
</head>
<body>
<div class="shell">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/></svg>
        </div>
        @php
            $navItems = [
                ['icon' => 'home', 'label' => 'Dashboard', 'route' => 'dashboard.superadmin'],
                ['icon' => 'users', 'label' => 'Utilizadores', 'route' => '#'],
                ['icon' => 'book', 'label' => 'Cursos', 'route' => '#'],
                ['icon' => 'calendar', 'label' => 'Calendário', 'route' => '#'],
                ['icon' => 'cog', 'label' => 'Configurações', 'route' => '#'],
            ];
        @endphp
        @foreach($navItems as $index => $item)
        <div class="nav-item {{ request()->routeIs($item['route']) ? 'active' : '' }}">
            <button class="nav-btn" title="{{ $item['label'] }}">
                <x-ui.icon name="{{ $item['icon'] }}" class="w-5 h-5" />
            </button>
            @if($index === 0)
                <span class="notch-top"></span><span class="notch-bottom"></span>
            @endif
        </div>
        @endforeach
        <div class="nav-sep"></div>
        <div class="sidebar-spacer"></div>
        <div class="sidebar-avatar">S</div>
    </aside>

    <!-- Main content -->
    <div class="main">
        <header class="topbar">
            <div class="topbar-brand">
                <div class="school-name">Complexo Escolar Privado Fonte de Saber</div>
                <div class="school-year">Ano Lectivo 2025/2026</div>
            </div>
            <div class="topbar-right flex items-center gap-4">
                <select id="perfilSelect" class="profile-selector">
                    <option value="superadmin" {{ request()->routeIs('dashboard.superadmin') ? 'selected' : '' }}>Super Admin</option>
                    <option value="admin" {{ request()->routeIs('dashboard.admin') ? 'selected' : '' }}>Administrador</option>
                    <option value="director-geral" {{ request()->routeIs('dashboard.director-geral') ? 'selected' : '' }}>Director Geral</option>
                    <option value="director-pedagogico" {{ request()->routeIs('dashboard.director-pedagogico') ? 'selected' : '' }}>Director Pedagógico</option>
                    <option value="secretaria" {{ request()->routeIs('dashboard.secretaria') ? 'selected' : '' }}>Secretaria</option>
                    <option value="secretaria-administrativa" {{ request()->routeIs('dashboard.secretaria-administrativa') ? 'selected' : '' }}>Secretaria Administrativa</option>
                    <option value="secretaria-pedagogica" {{ request()->routeIs('dashboard.secretaria-pedagogica') ? 'selected' : '' }}>Secretaria Pedagógica</option>
                    <option value="professor" {{ request()->routeIs('dashboard.professor') ? 'selected' : '' }}>Professor</option>
                    <option value="aluno" {{ request()->routeIs('dashboard.aluno') ? 'selected' : '' }}>Aluno</option>
                    <option value="encarregado" {{ request()->routeIs('dashboard.encarregado') ? 'selected' : '' }}>Encarregado</option>
                </select>
                <div class="avatar-wrap">
                    <div class="avatar" id="avatarLetra">SA</div>
                    <div class="avatar-info">
                        <div class="avatar-name">{{ Auth::user()->name ?? 'Super Admin' }}</div>
                        <div class="avatar-status">● disponível</div>
                    </div>
                </div>
                <div class="topbar-clock">
                    <div class="clock-time" id="clock-time">--:--:--</div>
                    <div class="clock-date" id="clock-date">carregando...</div>
                </div>
            </div>
        </header>

        <div class="dashboard-content">
            @yield('dashboard-content')
        </div>
    </div>
</div>

<script>
    // Relógio
    function updateClock() {
        const now = new Date();
        document.getElementById('clock-time').textContent = now.toLocaleTimeString('pt-AO');
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('clock-date').textContent = now.toLocaleDateString('pt-AO', options);
    }
    updateClock(); setInterval(updateClock, 1000);

    // Redirecionamento do seletor de perfil
    const perfilSelect = document.getElementById('perfilSelect');
    if (perfilSelect) {
        perfilSelect.addEventListener('change', function() {
            const role = this.value;
            window.location.href = `/dashboard/${role}`;
        });
    }
</script>
@stack('scripts')
</body>
</html>