@extends('layouts.admin')

@section('page_title', 'Indicadores')

@section('content')
<div class="max-w-[1200px] space-y-6">

    {{-- Encabezado y filtro por categoría --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-[20px] font-semibold text-[#FFF3EB]">Indicadores Clave del Campeonato (KPIs)</h2>
            <p class="text-sm text-[#BEAEAA]">Seguimiento ejecutivo del avance deportivo, cobertura de planillas y estado operativo.</p>
        </div>

        <form method="GET" action="{{ route('admin.dashboard.indicators') }}" class="flex items-center gap-2">
            <select name="categoria" onchange="this.form.submit()"
                    class="h-[40px] px-4 rounded-[20px] bg-[#1D1216] border border-[rgba(232,191,158,0.28)] text-sm text-[#FFF2E9] focus:outline-none focus:border-[#E47935]">
                <option value="todos" @selected($categoria === 'todos')>Todas las categorías</option>
                @foreach($categories as $key => $label)
                    <option value="{{ $key }}" @selected($categoria === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Tarjetas KPI --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-[18px]">
        <div class="figma-glass-card p-5 flex flex-col justify-between gap-3">
            <span class="text-xs uppercase tracking-wider text-[#E0C7BB]">Avance del Torneo</span>
            <div>
                <div class="text-3xl font-bold text-[#FFF2E9]">{{ $completionRate }}%</div>
                <p class="text-xs text-[#A7D18F] mt-1">{{ $finishedCount }} de {{ $totalMatches }} partidos finalizados</p>
            </div>
            <div class="w-full h-2 rounded-full bg-white/10 overflow-hidden">
                <div class="h-full bg-[#E47935]" style="width: {{ min(100, $completionRate) }}%"></div>
            </div>
            <div class="text-xs text-[#BEAEAA]">En vivo: {{ $liveMatchesCount }} · Programados: {{ $scheduledMatchesCount }}</div>
        </div>

        <div class="figma-glass-card p-5 flex flex-col justify-between gap-3">
            <span class="text-xs uppercase tracking-wider text-[#E0C7BB]">Cobertura de Planillas</span>
            <div>
                <div class="text-3xl font-bold text-[#FFF2E9]">{{ $statsCoverageRate }}%</div>
                <p class="text-xs text-[#A7D18F] mt-1">{{ $finishedWithStatsCount }} de {{ $finishedCount }} partidos con stats</p>
            </div>
            <div class="w-full h-2 rounded-full bg-white/10 overflow-hidden">
                <div class="h-full bg-[#A7D18F]" style="width: {{ min(100, $statsCoverageRate) }}%"></div>
            </div>
            <div class="text-xs text-[#BEAEAA]">Pendientes de carga: {{ max($finishedCount - $finishedWithStatsCount, 0) }}</div>
        </div>

        <div class="figma-glass-card p-5 flex flex-col justify-between gap-3">
            <span class="text-xs uppercase tracking-wider text-[#E0C7BB]">Fuerza Deportiva</span>
            <div>
                <div class="text-3xl font-bold text-[#FFF2E9]">{{ $totalTeams }} <span class="text-base font-normal text-[#BEAEAA]">equipos</span></div>
                <p class="text-xs text-[#A7D18F] mt-1">{{ $totalPlayers }} jugadores inscritos</p>
            </div>
            <div class="text-xs text-[#BEAEAA]">Promedio: {{ $avgPlayersPerTeam }} jugadores / equipo</div>
        </div>

        <div class="figma-glass-card p-5 flex flex-col justify-between gap-3">
            <span class="text-xs uppercase tracking-wider text-[#E0C7BB]">Playoffs y Noticias</span>
            <div>
                <div class="text-3xl font-bold text-[#FFF2E9]">{{ $playoffsFinished }}/{{ $playoffsTotal }}</div>
                <p class="text-xs text-[#A7D18F] mt-1">Cruces de playoff definidos</p>
            </div>
            <div class="text-xs text-[#BEAEAA]">Noticias publicadas: {{ $publishedNews }} · Borradores: {{ $draftNews }}</div>
        </div>
    </div>

    {{-- Desglose por categoría --}}
    <div class="figma-glass-card p-5">
        <h3 class="text-base font-semibold text-[#FFF2E9] mb-4">Estado por Categoría FIBA</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[#E0C7BB] border-b border-white/10">
                    <tr>
                        <th class="py-3 px-3">Categoría</th>
                        <th class="py-3 px-3 text-center">Equipos</th>
                        <th class="py-3 px-3 text-center">Jugadores</th>
                        <th class="py-3 px-3 text-center">Partidos</th>
                        <th class="py-3 px-3 text-center">Finalizados</th>
                        <th class="py-3 px-3 text-center">Pendientes</th>
                        <th class="py-3 px-3 w-48">Progreso</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach($categoryBreakdown as $row)
                        <tr class="hover:bg-white/[0.04]">
                            <td class="py-3 px-3 font-medium text-[#FFF2E9]">{{ $row['label'] }}</td>
                            <td class="py-3 px-3 text-center">{{ $row['teams'] }}</td>
                            <td class="py-3 px-3 text-center">{{ $row['players'] }}</td>
                            <td class="py-3 px-3 text-center">{{ $row['matches'] }}</td>
                            <td class="py-3 px-3 text-center text-[#A7D18F]">{{ $row['finished'] }}</td>
                            <td class="py-3 px-3 text-center text-[#BEAEAA]">{{ $row['pending'] }}</td>
                            <td class="py-3 px-3">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-2 rounded-full bg-white/10 overflow-hidden">
                                        <div class="h-full bg-[#E47935]" style="width: {{ $row['progress'] }}%"></div>
                                    </div>
                                    <span class="text-xs text-[#E0C7BB] w-9 text-right">{{ $row['progress'] }}%</span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Alertas operativas --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="figma-glass-card p-5">
            <h3 class="text-base font-semibold text-[#FFF2E9] mb-3">Partidos Finalizados sin Planilla</h3>
            @forelse($matchesWithoutStats as $match)
                <div class="flex items-center justify-between gap-3 py-2.5 border-b border-white/10 last:border-0 text-sm">
                    <div>
                        <p class="font-medium text-[#FFF2E9]">{{ $match->homeTeam->name ?? 'Local' }} {{ $match->home_score }} - {{ $match->away_score }} {{ $match->awayTeam->name ?? 'Visita' }}</p>
                        <p class="text-xs text-[#BEAEAA]">{{ optional($match->played_at)->format('d/m/Y H:i') }}</p>
                    </div>
                    <a href="{{ route('admin.matches.stats.edit', $match) }}"
                       class="px-3 py-1.5 rounded-full bg-[#E47935] text-[#21110A] text-xs font-semibold hover:bg-[#ee8643] shrink-0">
                        Cargar stats
                    </a>
                </div>
            @empty
                <p class="text-sm text-[#A7D18F]">Todos los partidos finalizados tienen planilla cargada.</p>
            @endforelse
        </div>

        <div class="figma-glass-card p-5">
            <h3 class="text-base font-semibold text-[#FFF2E9] mb-3">Equipos con Menos de 5 Jugadores</h3>
            @forelse($incompleteRosters as $team)
                <div class="flex items-center justify-between gap-3 py-2.5 border-b border-white/10 last:border-0 text-sm">
                    <div>
                        <p class="font-medium text-[#FFF2E9]">{{ $team->name }}</p>
                        <p class="text-xs text-[#BEAEAA]">Categoría: {{ Team::CATEGORIES[$team->category] ?? ucfirst((string) $team->category) }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-[#B84530]/30 border border-[#E38761]/40 text-xs text-[#FFF2E9]">
                        {{ $team->players_count }} / 5 min.
                    </span>
                </div>
            @empty
                <p class="text-sm text-[#A7D18F]">Todos los equipos cumplen el mínimo de 5 jugadores en plantilla.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
