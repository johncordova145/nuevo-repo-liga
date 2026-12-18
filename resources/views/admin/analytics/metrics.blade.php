@extends('layouts.admin')

@section('page_title', 'Métricas')

@section('content')
<div class="max-w-[1200px] space-y-6">

    <div>
        <h2 class="text-[20px] font-semibold text-[#FFF3EB]">Métricas Operativas y de Calidad de Datos</h2>
        <p class="text-sm text-[#BEAEAA]">Ritmo de anotación, consistencia de planillas, completitud de plantillas y distribución del torneo.</p>
    </div>

    {{-- Tarjetas principales de métricas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-[18px]">
        <div class="figma-glass-card p-5 space-y-2">
            <span class="text-xs uppercase tracking-wider text-[#E0C7BB]">Promedio Puntos / Partido</span>
            <div class="text-3xl font-bold text-[#FFF2E9]">{{ $avgPointsPerMatch }}</div>
            <p class="text-xs text-[#BEAEAA]">Margen medio de victoria: <strong class="text-[#A7D18F]">{{ $avgMargin }} pts</strong></p>
            <p class="text-xs text-[#BEAEAA]">Base: {{ $finishedCount }} partidos finalizados</p>
        </div>

        <div class="figma-glass-card p-5 space-y-2">
            <span class="text-xs uppercase tracking-wider text-[#E0C7BB]">Consistencia de Planillas</span>
            <div class="text-3xl font-bold text-[#A7D18F]">{{ $consistencyRate }}%</div>
            <p class="text-xs text-[#BEAEAA]">{{ $consistentMatches }} de {{ $matchesWithStatsCount }} cuadran con el marcador oficial</p>
        </div>

        <div class="figma-glass-card p-5 space-y-2">
            <span class="text-xs uppercase tracking-wider text-[#E0C7BB]">Completitud de Fichas</span>
            <div class="text-3xl font-bold text-[#FFF2E9]">{{ $profileCompleteness }}%</div>
            <p class="text-xs text-[#BEAEAA]">Altura: {{ $withHeight }} · Nac.: {{ $withBirthdate }} · Foto: {{ $withPhoto }} (de {{ $playersCount }})</p>
        </div>

        <div class="figma-glass-card p-5 space-y-2">
            <span class="text-xs uppercase tracking-wider text-[#E0C7BB]">Disciplina en Cancha</span>
            <div class="text-3xl font-bold text-[#E47935]">{{ $avgFoulsPerEntry }}</div>
            <p class="text-xs text-[#BEAEAA]">Faltas promedio por jugador/partido</p>
            <p class="text-xs text-[#BEAEAA]">Expulsiones por 5 faltas: {{ $foulOutCount }} (en {{ $statsRowsCount }} registros)</p>
        </div>
    </div>

    {{-- Partido de mayor anotación --}}
    @if($highestScoringMatch)
        <div class="figma-glass-card p-5 flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="text-xs uppercase tracking-wider text-[#E47935] font-semibold">Partido con Mayor Anotación</span>
                <p class="text-lg font-semibold text-[#FFF2E9] mt-1">
                    {{ $highestScoringMatch->homeTeam->name ?? 'Local' }}
                    <span class="text-[#A7D18F]">{{ $highestScoringMatch->home_score }} - {{ $highestScoringMatch->away_score }}</span>
                    {{ $highestScoringMatch->awayTeam->name ?? 'Visita' }}
                </p>
            </div>
            <div class="text-right">
                <span class="text-2xl font-bold text-[#FFF2E9]">{{ (int) $highestScoringMatch->home_score + (int) $highestScoringMatch->away_score }} pts</span>
                <p class="text-xs text-[#BEAEAA]">{{ optional($highestScoringMatch->played_at)->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    @endif

    {{-- Distribución por posición FIBA + Actividad mensual --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="figma-glass-card p-5 space-y-4">
            <h3 class="text-base font-semibold text-[#FFF2E9]">Distribución por Posición FIBA</h3>
            <div class="space-y-3">
                @foreach($positionDistribution as $pos)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-[#FFF2E9]">{{ $pos['label'] }}</span>
                            <span class="text-[#BEAEAA]">{{ $pos['count'] }} ({{ $pos['pct'] }}%)</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-white/10 overflow-hidden">
                            <div class="h-full bg-[#E47935]" style="width: {{ min(100, $pos['pct']) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="figma-glass-card p-5 space-y-4">
            <h3 class="text-base font-semibold text-[#FFF2E9]">Volumen Mensual de Partidos</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-[#E0C7BB] border-b border-white/10">
                        <tr>
                            <th class="py-2 px-2">Mes</th>
                            <th class="py-2 px-2 text-center">Total</th>
                            <th class="py-2 px-2 text-center">Finalizados</th>
                            <th class="py-2 px-2 text-center">Programados</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse($monthlyActivity as $row)
                            <tr>
                                <td class="py-2.5 px-2 capitalize text-[#FFF2E9]">{{ $row['month'] }}</td>
                                <td class="py-2.5 px-2 text-center font-semibold">{{ $row['total'] }}</td>
                                <td class="py-2.5 px-2 text-center text-[#A7D18F]">{{ $row['finished'] }}</td>
                                <td class="py-2.5 px-2 text-center text-[#BEAEAA]">{{ $row['scheduled'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-[#BEAEAA]">Sin actividad registrada por mes.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-3 border-t border-white/10 flex flex-wrap gap-3 text-xs text-[#BEAEAA]">
                <span>Usuarios por rol:</span>
                @forelse($usersByRole as $roleName => $count)
                    <span class="px-2.5 py-1 rounded-full bg-white/10 text-[#FFF2E9]">{{ ucfirst((string) $roleName) }}: {{ $count }}</span>
                @empty
                    <span>Sin usuarios</span>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
