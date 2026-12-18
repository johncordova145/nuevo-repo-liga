<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Liga Abancay F.D.P.B.</title>
    <style>
        :root {
            --bg-main: #140c0a;
            --sidebar-bg: #111113;
            --card-bg: rgba(255, 255, 255, 0.05);
            --card-border: rgba(255, 255, 255, 0.09);
            --accent: #f97316;
            --text-main: #f8fafc;
            --text-muted: #9ca3af;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', system-ui, sans-serif; }
        body {
            background: radial-gradient(circle at 25% 20%, #431d12 0%, #1a0f0d 45%, #0f0d10 100%);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
        }
        /* Sidebar */
        .sidebar {
            width: 250px;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--card-border);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.25rem 1rem;
            flex-shrink: 0;
        }
        .brand-user { display: flex; align-items: center; gap: 0.75rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--card-border); }
        .ball-icon { width: 34px; height: 34px; border-radius: 50%; background: var(--accent); display: grid; place-items: center; font-weight: bold; color: #111; }
        .nav-list { list-style: none; margin-top: 1rem; display: flex; flex-direction: column; gap: 0.35rem; }
        .nav-item a {
            display: flex; align-items: center; justify-content: space-between;
            padding: 0.65rem 0.85rem; border-radius: 10px;
            color: var(--text-muted); text-decoration: none; font-size: 0.9rem; transition: 0.2s;
        }
        .nav-item.active > a, .nav-item a:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .sub-menu { list-style: none; padding-left: 1.75rem; margin: 0.35rem 0; border-left: 1px solid rgba(255,255,255,0.15); margin-left: 1.1rem; }
        .sub-menu li a { padding: 0.4rem 0.5rem; font-size: 0.83rem; }
        .btn-primary-orange {
            display: block; width: 100%; text-align: center;
            background: var(--accent); color: #111; font-weight: 700;
            padding: 0.75rem; border-radius: 999px; text-decoration: none;
            margin-top: 1.25rem; font-size: 0.9rem;
        }
        .sidebar-footer { border-top: 1px solid var(--card-border); padding-top: 1rem; display: flex; flex-direction: column; gap: 0.85rem; }
        .logout-btn { background: none; border: none; color: var(--text-muted); cursor: pointer; text-align: left; font-size: 0.88rem; padding: 0.25rem 0.5rem; }
        .league-badge { display: flex; align-items: center; gap: 0.6rem; font-size: 0.8rem; font-weight: 600; color: #e5e7eb; }

        /* Main Area */
        .main { flex: 1; padding: 1.5rem 2rem; overflow-y: auto; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.75rem; }
        .topbar h1 { font-size: 1.45rem; font-weight: 600; }
        .search-box {
            flex: 1; max-width: 440px;
            background: rgba(255,255,255,0.07); border: 1px solid var(--card-border);
            border-radius: 999px; padding: 0.55rem 1.1rem; color: #fff; outline: none;
        }
        .user-pill { display: flex; align-items: center; gap: 0.75rem; font-size: 0.85rem; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: #374151; display: grid; place-items: center; font-weight: 700; }

        /* KPI Grid */
        .section-title { font-size: 1rem; font-weight: 500; margin-bottom: 0.9rem; color: #e5e7eb; }
        .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
        .card {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: 16px; padding: 1.15rem; backdrop-filter: blur(12px);
        }
        .kpi-icon { width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; margin-bottom: 0.75rem; font-size: 0.9rem; }
        .kpi-label { font-size: 0.82rem; color: var(--text-muted); margin-bottom: 0.25rem; }
        .kpi-value { font-size: 1.55rem; font-weight: 700; }
        .kpi-value span { font-size: 0.95rem; font-weight: 400; color: var(--text-muted); }
        .kpi-sub { font-size: 0.75rem; color: var(--text-muted); margin-top: 0.35rem; }

        /* Bottom Grid */
        .bottom-grid { display: grid; grid-template-columns: 1.85fr 1fr; gap: 1rem; }
        .card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; }
        .filters { display: flex; gap: 0.5rem; }
        .filter-pill { background: #fff; color: #111; border: none; border-radius: 999px; padding: 0.3rem 0.75rem; font-size: 0.78rem; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; font-size: 0.83rem; }
        th { text-align: left; color: var(--text-muted); font-weight: 500; padding-bottom: 0.75rem; border-bottom: 1px solid var(--card-border); }
        td { padding: 0.75rem 0; border-bottom: 1px solid rgba(255,255,255,0.04); }
        .badge { padding: 0.22rem 0.65rem; border-radius: 999px; font-size: 0.74rem; font-weight: 600; display: inline-block; }
        .badge-done { background: #bbf7d0; color: #166534; }
        .badge-live { background: #fed7aa; color: #9a3412; }
        .badge-prog { background: #e5e7eb; color: #1f2937; }
        .mini-ring { width: 28px; height: 28px; border-radius: 50%; border: 2px solid #22c55e; display: grid; place-items: center; font-size: 0.65rem; }

        /* Gauge */
        .gauge-wrap { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 1rem 0; }
        .gauge-svg { width: 210px; height: 125px; }
        .gauge-stats { width: 100%; margin-top: 1rem; font-size: 0.82rem; color: var(--text-muted); display: flex; flex-direction: column; gap: 0.35rem; }
        @media (max-width: 1024px) {
            .kpi-grid { grid-template-columns: repeat(2, 1fr); }
            .bottom-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div>
            <div class="brand-user">
                <div class="ball-icon">🏀</div>
                <div>
                    <div style="font-size:0.88rem;font-weight:600;">{{ auth()->user()->name ?? 'John Cordova' }}</div>
                    <div style="font-size:0.75rem;color:var(--text-muted);">(Administrador)</div>
                </div>
            </div>

            <ul class="nav-list">
                <li class="nav-item active">
                    <a href="#"><span>⊞ Dashboard</span><span>^</span></a>
                    <ul class="sub-menu">
                        <li><a href="#overview">Indicadores</a></li>
                        <li><a href="#partidos">Estadísticas</a></li>
                        <li><a href="#progreso">Métricas</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a href="{{ url('/admin/teams') }}"><span>Equipos</span><span>⌄</span></a></li>
                <li class="nav-item"><a href="{{ url('/admin/players') }}"><span>Jugadores</span><span>⌄</span></a></li>
                <li class="nav-item"><a href="{{ url('/admin/matches') }}"><span>Partidos</span><span>⌄</span></a></li>
                <li class="nav-item"><a href="{{ url('/playoffs') }}"><span>Playoffs</span><span>⌄</span></a></li>
                <li class="nav-item"><a href="{{ url('/admin/news') }}"><span>Noticias</span></a></li>
                <li class="nav-item"><a href="{{ url('/admin/users') }}"><span>Usuarios</span><span>⌄</span></a></li>
                <li class="nav-item"><a href="#"><span>Configuración</span></a></li>
            </ul>

            <a href="{{ url('/admin/matches') }}" class="btn-primary-orange">+ Programar Partido</a>
        </div>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">↪ Cerrar sesión</button>
            </form>
            <div class="league-badge">
                <span>🏆</span>
                <span>Liga Abancay F.D.P.B.</span>
            </div>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <h1>Dashboard</h1>
            <input type="text" class="search-box" placeholder="🔍 Buscar partidos, equipos...">
            <div class="user-pill">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'JC', 0, 2)) }}</div>
                <div>
                    <div style="font-weight:600;">{{ auth()->user()->name ?? 'John Cordova' }}</div>
                    <div style="font-size:0.75rem;color:var(--text-muted);">Administrador</div>
                </div>
            </div>
        </header>

        <div class="section-title" id="overview">Overview</div>
        <section class="kpi-grid">
            <div class="card">
                <div class="kpi-icon" style="background:rgba(168,85,247,0.2);color:#c084fc;">📊</div>
                <div class="kpi-label">Total Equipos</div>
                <div class="kpi-value">{{ $totalTeams ?? 24 }} <span>/ {{ $totalTeams ?? 24 }}</span></div>
                <div class="kpi-sub"><span style="color:#4ade80;">{{ $totalTeams ?? 24 }}</span> Clubes inscritos</div>
            </div>
            <div class="card">
                <div class="kpi-icon" style="background:rgba(249,115,22,0.2);color:#fb923c;">👤</div>
                <div class="kpi-label">Jugadores Activos</div>
                <div class="kpi-value">{{ $totalPlayers ?? 315 }}</div>
                <div class="kpi-sub">{{ $totalPlayers ?? 315 }} Habilitados</div>
            </div>
            <div class="card">
                <div class="kpi-icon" style="background:rgba(59,130,246,0.2);color:#60a5fa;">🕒</div>
                <div class="kpi-label">Partidos Jugados</div>
                <div class="kpi-value">{{ $playedMatches ?? 54 }} <span>/ {{ $totalMatches ?? 75 }}</span></div>
                <div class="kpi-sub">{{ $completionPct ?? 72 }}% del calendario</div>
            </div>
            <div class="card">
                <div class="kpi-icon" style="background:rgba(234,179,8,0.2);color:#facc15;">🏅</div>
                <div class="kpi-label">Playoffs Llaves</div>
                <div class="kpi-value">8 <span>/ 16</span></div>
                <div class="kpi-sub">Llaves de semifinales</div>
            </div>
        </section>

        <section class="bottom-grid">
            <div class="card" id="partidos">
                <div class="card-header">
                    <h2 style="font-size:1rem;font-weight:500;">Resumen de Partidos</h2>
                    <div class="filters">
                        <select class="filter-pill"><option>Categoría</option></select>
                        <select class="filter-pill"><option>Estado</option></select>
                    </div>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Partido</th>
                            <th>Categoría</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Progreso</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMatches ?? [] as $m)
                            @php
                                $isDone = in_array(strtolower($m->status ?? ''), ['finished', 'finalizado', 'completed']);
                                $isLive = in_array(strtolower($m->status ?? ''), ['live', 'en vivo', 'in_progress']);
                                $pct = $isDone ? 100 : ($isLive ? 50 : 0);
                            @endphp
                            <tr>
                                <td>{{ $m->home_name }} vs {{ $m->away_name }}</td>
                                <td>{{ $m->category ?? $m->stage ?? 'Varones Mayores' }}</td>
                                <td>{{ $m->match_date ?? $m->date ?? 'Por definir' }}</td>
                                <td>
                                    @if($isDone)
                                        <span class="badge badge-done">Finalizado</span>
                                    @elseif($isLive)
                                        <span class="badge badge-live">En Vivo</span>
                                    @else
                                        <span class="badge badge-prog">Programado</span>
                                    @endif
                                </td>
                                <td><div class="mini-ring">{{ $pct }}%</div></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="color:var(--text-muted);text-align:center;padding:1.5rem 0;">
                                    No hay partidos registrados aún. Usa "+ Programar Partido" para crear el primero.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card" id="progreso">
                <h2 style="font-size:1rem;font-weight:500;margin-bottom:0.5rem;">Progreso del Campeonato</h2>
                <div class="gauge-wrap">
                    <svg class="gauge-svg" viewBox="0 0 200 115">
                        <path d="M 20 100 A 80 80 0 0 1 180 100" fill="none" stroke="rgba(255,255,255,0.12)" stroke-width="14" stroke-linecap="round"/>
                        <path d="M 20 100 A 80 80 0 0 1 155 45" fill="none" stroke="#f59e0b" stroke-width="14" stroke-linecap="round"/>
                        <text x="100" y="82" text-anchor="middle" fill="#fff" font-size="24" font-weight="700">{{ $completionPct ?? 72 }}%</text>
                        <text x="100" y="100" text-anchor="middle" fill="#9ca3af" font-size="11">Completado</text>
                    </svg>
                    <div class="gauge-stats">
                        <div>Partidos Jugados: <strong style="color:#fff;">{{ $playedMatches ?? 54 }}</strong></div>
                        <div>Pendientes: <strong style="color:#fff;">{{ $pendingMatches ?? 21 }}</strong></div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>