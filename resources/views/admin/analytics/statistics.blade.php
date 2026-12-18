@extends('layouts.admin')

@section('page_title', 'Estadísticas')

@section('content')
<div class="max-w-[1200px] space-y-6">

    {{-- Encabezado y filtro --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-[20px] font-semibold text-[#FFF3EB]">Estadísticas Deportivas Individuales y por Equipo</h2>
            <p class="text-sm text-[#BEAEAA]">Líderes de anotación, rebotes, asistencias y balance ofensivo/defensivo del torneo.</p>
        </div>

        <form method="GET" action="{{ route('admin.dashboard.statistics') }}" class="flex items-center gap-2">
            <select name="categoria" onchange="this.form.submit()"
                    class="h-[40px] px-4 rounded-[20px] bg-[#1D1216] border border-[rgba(232,191,158,0.28)] text-sm text-[#FFF2E9] focus:outline-none focus:border-[#E47935]">
                <option value="todos" @selected($categoria === 'todos')>Todas las categorías</option>
                @foreach($categories as $key => $label)
                    <option value="{{ $key }}" @selected($categoria === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Líderes destacados --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-[18px]">
        <div class="figma-glass-card p-5 space-y-1">
            <span class="text-xs uppercase tracking-wider text-[#E47935] font-semibold">Líder en Puntos</span>
            @if($topScorer)
                <p class="text-lg font-bold text-[#FFF2E9]">{{ $topScorer['player_name'] }} <span class="text-sm font-normal text-[#BEAEAA]">#{{ $topScorer['jersey'] }}</span></p>
                <p class="text-xs text-[#BEAEAA]">{{ $topScorer['team_name'] }}</p>
                <p class="text-2xl font-bold text-[#A7D18F] pt-1">{{ $topScorer['points'] }} pts <span class="text-xs font-normal text-[#E0C7BB]">({{ $topScorer['ppg'] }} PPP)</span></p>
            @else
                <p class="text-sm text-[#BEAEAA] pt-2">Sin planillas registradas aún.</p>
            @endif
        </div>

        <div class="figma-glass-card p-5 space-y-1">
            <span class="text-xs uppercase tracking-wider text-[#E47935] font-semibold">Líder en Rebotes</span>
            @if($topRebounder)
                <p class="text-lg font-bold text-[#FFF2E9]">{{ $topRebounder['player_name'] }} <span class="text-sm font-normal text-[#BEAEAA]">#{{ $topRebounder['jersey'] }}</span></p>
                <p class="text-xs text-[#BEAEAA]">{{ $topRebounder['team_name'] }}</p>
                <p class="text-2xl font-bold text-[#A7D18F] pt-1">{{ $topRebounder['rebounds'] }} reb <span class="text-xs font-normal text-[#E0C7BB]">({{ $topRebounder['rpg'] }} RPP)</span></p>
            @else
                <p class="text-sm text-[#BEAEAA] pt-2">Sin planillas registradas aún.</p>
            @endif
        </div>

        <div class="figma-glass-card p-5 space-y-1">
            <span class="text-xs uppercase tracking-wider text-[#E47935] font-semibold">Líder en Asistencias</span>
            @if($topAssister)
                <p class="text-lg font-bold text-[#FFF2E9]">{{ $topAssister['player_name'] }} <span class="text-sm font-normal text-[#BEAEAA]">#{{ $topAssister['jersey'] }}</span></p>
                <p class="text-xs text-[#BEAEAA]">{{ $topAssister['team_name'] }}</p>
                <p class="text-2xl font-bold text-[#A7D18F] pt-1">{{ $topAssister['assists'] }} ast <span class="text-xs font-normal text-[#E0C7BB]">({{ $topAssister['apg'] }} APP)</span></p>
            @else
                <p class="text-sm text-[#BEAEAA] pt-2">Sin planillas registradas aún.</p>
            @endif
        </div>
    </div>

    {{-- Tabla Top Jugadores --}}
    <div class="figma-glass-card p-5">
        <h3 class="text-base font-semibold text-[#FFF2E9] mb-4">Top Jugadores por Rendimiento Individual</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[#E0C7BB] border-b border-white/10">
                    <tr>
                        <th class="py-3 px-3">#</th>
                        <th class="py-3 px-3">Jugador</th>
                        <th class="py-3 px-3">Equipo</th>
                        <th class="py-3 px-3">Posición</th>
                        <th class="py-3 px-3 text-center">PJ</th>
                        <th class="py-3 px-3 text-center">PTS</th>
                        <th class="py-3 px-3 text-center">PPP</th>
                        <th class="py-3 px-3 text-center">REB</th>
                        <th class="py-3 px-3 text-center">AST</th>
                        <th class="py-3 px-3 text-center">FALTAS</th>
                        <th class="py-3 px-3 text-center">VAL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse($playerRankings as $index => $row)
                        <tr class="hover:bg-white/[0.04]">
                            <td class="py-3 px-3 font-semibold text-[#E47935]">{{ $index + 1 }}</td>
                            <td class="py-3 px-3 font-medium text-[#FFF2E9]">{{ $row['player_name'] }} <span class="text-xs text-[#BEAEAA]">#{{ $row['jersey'] }}</span></td>
                            <td class="py-3 px-3 text-[#BEAEAA]">{{ $row['team_name'] }}</td>
                            <td class="py-3 px-3 text-[#BEAEAA]">{{ $row['position'] }}</td>
                            <td class="py-3 px-3 text-center">{{ $row['games'] }}</td>
                            <td class="py-3 px-3 text-center font-bold text-[#FFF2E9]">{{ $row['points'] }}</td>
                            <td class="py-3 px-3 text-center text-[#A7D18F]">{{ $row['ppg'] }}</td>
                            <td class="py-3 px-3 text-center">{{ $row['rebounds'] }}</td>
                            <td class="py-3 px-3 text-center">{{ $row['assists'] }}</td>
                            <td class="py-3 px-3 text-center">{{ $row['fouls'] }}</td>
                            <td class="py-3 px-3 text-center font-semibold text-[#E47935]">{{ $row['efficiency'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="py-6 text-center text-[#BEAEAA]">No existen estadísticas individuales registradas para esta selección.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Rendimiento por Equipo --}}
    <div class="figma-glass-card p-5">
        <h3 class="text-base font-semibold text-[#FFF2E9] mb-4">Balance Ofensivo y Defensivo por Equipo</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[#E0C7BB] border-b border-white/10">
                    <tr>
                        <th class="py-3 px-3">Equipo</th>
                        <th class="py-3 px-3">Categoría</th>
                        <th class="py-3 px-3 text-center">PJ</th>
                        <th class="py-3 px-3 text-center">PG-PP</th>
                        <th class="py-3 px-3 text-center">% Vic.</th>
                        <th class="py-3 px-3 text-center">PF (Prom)</th>
                        <th class="py-3 px-3 text-center">PC (Prom)</th>
                        <th class="py-3 px-3 text-center">DIF</th>
                        <th class="py-3 px-3 text-center">PTS FIBA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse($teamPerformance as $row)
                        <tr class="hover:bg-white/[0.04]">
                            <td class="py-3 px-3 font-medium text-[#FFF2E9]">{{ $row['team'] }}</td>
                            <td class="py-3 px-3 text-[#BEAEAA]">{{ $row['category'] }}</td>
                            <td class="py-3 px-3 text-center">{{ $row['pj'] }}</td>
                            <td class="py-3 px-3 text-center">{{ $row['pg'] }}-{{ $row['pp'] }}</td>
                            <td class="py-3 px-3 text-center text-[#A7D18F]">{{ $row['win_pct'] }}%</td>
                            <td class="py-3 px-3 text-center">{{ $row['pf'] }} <span class="text-xs text-[#BEAEAA]">({{ $row['avg_pf'] }})</span></td>
                            <td class="py-3 px-3 text-center">{{ $row['pc'] }} <span class="text-xs text-[#BEAEAA]">({{ $row['avg_pc'] }})</span></td>
                            <td class="py-3 px-3 text-center {{ $row['dif'] >= 0 ? 'text-[#A7D18F]' : 'text-[#E38761]' }}">
                                {{ $row['dif'] > 0 ? '+' . $row['dif'] : $row['dif'] }}
                            </td>
                            <td class="py-3 px-3 text-center font-bold text-[#E47935]">{{ $row['pts_fiba'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-6 text-center text-[#BEAEAA]">No hay equipos registrados para esta categoría.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
