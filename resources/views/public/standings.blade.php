<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de Posiciones - Guerreros del Ampay</title>
    <link rel="stylesheet" href="{{ asset('assets/css/fiba-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}">
</head>
<body>
    <header>
        <nav class="league-nav">
            <div class="league-brand">
                <img src="{{ asset('assets/img/logos/logo.png') }}" alt="Logo">
                <span>GUERREROS DEL AMPAY</span>
            </div>
            <ul class="nav-links">
                <li><a href="{{ route('home') }}">Inicio</a></li>
                <li><a href="{{ route('matches.public') }}">Partidos</a></li>
                <li><a href="{{ route('calendar.public') }}">Calendario</a></li>
                <li><a href="{{ route('standings.index') }}" class="active">Clasificación</a></li>
            </ul>
        </nav>
    </header>

    <main class="main-content-layout" style="grid-template-columns: 1fr;">
        <section class="poster-banner-section">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
                <h3 class="section-header-title" style="margin: 0;">Tabla de Posiciones Oficial (Reglas FIBA)</h3>

                <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                    @foreach(['todos' => 'Todos', 'mayores' => 'Mayores', 'u19' => 'U19', 'u14' => 'U14'] as $key => $label)
                        <a href="{{ route('standings.index', ['categoria' => $key]) }}"
                           style="padding: 6px 14px; border-radius: 999px; font-size: 0.85rem; text-decoration: none; font-weight: 600;
                                  {{ ($categoria ?? 'todos') === $key ? 'background: #ffb703; color: #0f172a;' : 'background: #1e293b; color: #cbd5e1;' }}">
                            {{ $label }}
                        </a>
                    @endforeach

                    <a href="{{ route('standings.print', ['categoria' => $categoria ?? 'todos']) }}"
                       target="_blank"
                       style="padding: 6px 14px; border-radius: 8px; font-size: 0.85rem; text-decoration: none; font-weight: 700; background: #334155; color: #f8fafc; border: 1px solid #475569;">
                        Vista Imprimible
                    </a>
                    <a href="{{ route('standings.pdf', ['categoria' => $categoria ?? 'todos']) }}"
                       style="padding: 6px 14px; border-radius: 8px; font-size: 0.85rem; text-decoration: none; font-weight: 700; background: #ea580c; color: #ffffff;">
                        Descargar PDF
                    </a>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; color: #fff; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 2px solid #333; color: #ffb703;">
                            <th style="padding: 12px;">Pos</th>
                            <th style="padding: 12px;">Equipo</th>
                            <th style="padding: 12px; text-align: center;">PJ</th>
                            <th style="padding: 12px; text-align: center;">PG</th>
                            <th style="padding: 12px; text-align: center;">PP</th>
                            <th style="padding: 12px; text-align: center;">PF</th>
                            <th style="padding: 12px; text-align: center;">PC</th>
                            <th style="padding: 12px; text-align: center;">DIF</th>
                            <th style="padding: 12px; text-align: center;">PTS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teams as $index => $row)
                            <tr style="border-bottom: 1px solid #222;">
                                <td style="padding: 12px; font-weight: bold;">{{ $index + 1 }}</td>
                                <td style="padding: 12px; font-weight: 600;">
                                    {{ $row->equipo }}
                                    @if(!empty($row->category))
                                        <span style="font-size: 0.75rem; color: #94a3b8; margin-left: 6px;">({{ ucfirst($row->category) }})</span>
                                    @endif
                                </td>
                                <td style="padding: 12px; text-align: center;">{{ $row->pj }}</td>
                                <td style="padding: 12px; text-align: center; color: #4ade80;">{{ $row->pg }}</td>
                                <td style="padding: 12px; text-align: center; color: #f87171;">{{ $row->pp }}</td>
                                <td style="padding: 12px; text-align: center;">{{ $row->pf }}</td>
                                <td style="padding: 12px; text-align: center;">{{ $row->pc }}</td>
                                <td style="padding: 12px; text-align: center; color: {{ $row->dif >= 0 ? '#4ade80' : '#f87171' }};">
                                    {{ $row->dif > 0 ? '+' . $row->dif : $row->dif }}
                                </td>
                                <td style="padding: 12px; text-align: center; font-weight: 800; color: #ffb703;">{{ $row->puntos }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" style="padding: 20px; text-align: center; color: #94a3b8;">
                                    No hay equipos registrados en esta categoría.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>© 2026 Liga Distrital de Basketball Abancay - F.D.P.B. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
