@extends('layouts.admin')

@section('page_title', 'Dashboard')

@section('content')
@php
    $statsCollection = collect($stats ?? []);
    $teamsVal = $statsCollection->first(fn($s) => str_contains(strtolower($s['label'] ?? ''), 'equipo'))['value']
        ?? ($statsCollection[0]['value'] ?? 24);
    $playersVal = $statsCollection->first(fn($s) => str_contains(strtolower($s['label'] ?? ''), 'jugador'))['value']
        ?? ($statsCollection[1]['value'] ?? 315);
    $matchesVal = $statsCollection->first(fn($s) => str_contains(strtolower($s['label'] ?? ''), 'partido'))['value']
        ?? ($statsCollection[2]['value'] ?? 54);
    $playoffsVal = $statsCollection->first(fn($s) => str_contains(strtolower($s['label'] ?? ''), 'playoff') || str_contains(strtolower($s['label'] ?? ''), 'noticia'))['value']
        ?? ($statsCollection[3]['value'] ?? 8);

    $totalTeamsCap = max((int) $teamsVal, 24);
    $totalMatchesCap = max((int) $matchesVal, 75);
    $pendingMatches = max($totalMatchesCap - (int) $matchesVal, 0);
    $completionPct = $totalMatchesCap > 0 ? min(100, (int) round(((int) $matchesVal / $totalMatchesCap) * 100)) : 72;

    $matchesList = isset($recentMatches) && count($recentMatches) > 0
        ? collect($recentMatches)->map(function($m) {
            $home = $m->homeTeam->name ?? ($m->local_team ?? 'Equipo Local');
            $away = $m->awayTeam->name ?? ($m->visitor_team ?? 'Equipo Visita');
            $statusRaw = strtolower($m->status ?? 'scheduled');
            $status = match($statusRaw) {
                'finished', 'finalizado', 'completed' => 'Finalizado',
                'live', 'en_vivo', 'in_progress' => 'En Vivo',
                default => 'Programado',
            };
            $progress = match($status) {
                'Finalizado' => 100,
                'En Vivo' => 56,
                default => 0,
            };
            return [
                'match' => "{$home} vs {$away}",
                'category' => $m->category ?? 'Varones Mayores',
                'date' => isset($m->match_date) ? \Carbon\Carbon::parse($m->match_date)->translatedFormat('M d, Y') : 'Nov 15, 2026',
                'status' => $status,
                'progress' => $progress,
            ];
        })->values()->all()
        : [
            ['match' => 'Guerreros vs Jaguares', 'category' => 'Varones Mayores', 'date' => 'Nov 15, 2026', 'status' => 'Finalizado', 'progress' => 100],
            ['match' => 'Manco II vs Águilas', 'category' => 'Damas Mayores', 'date' => 'Nov 16, 2026', 'status' => 'En Vivo', 'progress' => 56],
            ['match' => 'Univ. Micaela vs Kings', 'category' => 'Varones Mayores', 'date' => 'Nov 20, 2026', 'status' => 'En Vivo', 'progress' => 46],
            ['match' => 'Leones vs San Vicente', 'category' => 'Varones Juvenil', 'date' => 'Dic 05, 2026', 'status' => 'Programado', 'progress' => 0],
        ];
@endphp

<div class="max-w-[1200px] space-y-[24px]">

    {{-- SECCIÓN 1: OVERVIEW E INDICADORES DEL CAMPEONATO --}}
    <section id="indicadores" class="space-y-[15px]">
        <h2 class="text-[20px] leading-[24px] font-semibold text-[#FFF3EB]">
            Overview
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-[18px]">
            <div class="figma-glass-card min-h-[172px] p-[16px] flex flex-col justify-between transition hover:border-[rgba(232,191,158,0.28)]">
                <div class="w-[39px] h-[39px] rounded-[22px] bg-[#BA73E5] flex items-center justify-center">
                    <svg class="w-[20px] h-[20px] text-white" viewBox="0 0 20 20" fill="none">
                        <path d="M2 18h16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        <rect x="3" y="8" width="3" height="7" rx="1" fill="currentColor"/>
                        <rect x="8.5" y="5" width="3" height="10" rx="1" fill="currentColor"/>
                        <rect x="14" y="2.5" width="3" height="12.5" rx="1" fill="currentColor"/>
                    </svg>
                </div>

                <div class="mt-3 space-y-[3px]">
                    <p class="text-[14px] leading-[17px] font-medium text-[#FFF3EB]">Total Equipos</p>
                    <div class="flex items-baseline gap-[5px]">
                        <span class="text-[28px] leading-[34px] font-semibold text-[#FFF3EB]">{{ $teamsVal }}</span>
                        <span class="text-[20px] leading-[24px] font-normal text-[#FFF3EB]/85">/ {{ $totalTeamsCap }}</span>
                    </div>
                    <p class="text-[13px] leading-[16px] text-[#A7D18F]">{{ $teamsVal }} Clubes inscritos</p>
                    <p class="text-[11px] leading-[13px] text-[#A7D18F]">+10% respecto al mes anterior</p>
                </div>
            </div>

            <div class="figma-glass-card min-h-[172px] p-[16px] flex flex-col justify-between transition hover:border-[rgba(232,191,158,0.28)]">
                <div class="w-[39px] h-[39px] rounded-[22px] bg-[#E38761] flex items-center justify-center">
                    <svg class="w-[20px] h-[20px] text-[#FFF7F0]" viewBox="0 0 20 20" fill="none">
                        <rect x="2.5" y="6" width="15" height="11" rx="2.2" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M7 6V4.5A1.5 1.5 0 0 1 8.5 3h3A1.5 1.5 0 0 1 13 4.5V6" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M2.5 10.5h15" stroke="currentColor" stroke-width="1.4"/>
                    </svg>
                </div>

                <div class="mt-3 space-y-[3px]">
                    <p class="text-[14px] leading-[17px] font-medium text-[#FFF3EB]">Jugadores Activos</p>
                    <div class="flex items-baseline gap-[5px]">
                        <span class="text-[28px] leading-[34px] font-semibold text-[#FFF3EB]">{{ $playersVal }}</span>
                    </div>
                    <p class="text-[13px] leading-[16px] text-[#F2D9CA]">{{ $playersVal }} Habilitados</p>
                    <p class="text-[11px] leading-[13px] text-transparent select-none">&nbsp;</p>
                </div>
            </div>

            <div class="figma-glass-card min-h-[172px] p-[16px] flex flex-col justify-between transition hover:border-[rgba(232,191,158,0.28)]">
                <div class="w-[39px] h-[39px] rounded-[22px] bg-[#559FE9] flex items-center justify-center">
                    <svg class="w-[20px] h-[20px] text-[#FFF7F0]" viewBox="0 0 20 20" fill="none">
                        <circle cx="10" cy="10" r="7.5" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M10 6v4.2l2.8 1.8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>

                <div class="mt-3 space-y-[3px]">
                    <p class="text-[14px] leading-[17px] font-medium text-[#FFF3EB]">Partidos Jugados</p>
                    <div class="flex items-baseline gap-[5px]">
                        <span class="text-[28px] leading-[34px] font-semibold text-[#FFF3EB]">{{ $matchesVal }}</span>
                        <span class="text-[20px] leading-[24px] font-normal text-[#FFF3EB]/85">/ {{ $totalMatchesCap }}</span>
                    </div>
                    <p class="text-[13px] leading-[16px] text-[#F2D9CA]">{{ $completionPct }}% del calendario</p>
                    <p class="text-[11px] leading-[13px] text-transparent select-none">&nbsp;</p>
                </div>
            </div>

            <div class="figma-glass-card min-h-[172px] p-[16px] flex flex-col justify-between transition hover:border-[rgba(232,191,158,0.28)]">
                <div class="w-[39px] h-[39px] rounded-[22px] bg-[#E7B64C] flex items-center justify-center">
                    <svg class="w-[20px] h-[20px] text-[#FFF7F0]" viewBox="0 0 20 20" fill="none">
                        <circle cx="10" cy="6.8" r="3.2" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M4 17c0-3.1 2.7-5.5 6-5.5s6 2.4 6 5.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>

                <div class="mt-3 space-y-[3px]">
                    <p class="text-[14px] leading-[17px] font-medium text-[#FFF3EB]">Playoffs Llaves</p>
                    <div class="flex items-baseline gap-[5px]">
                        <span class="text-[28px] leading-[34px] font-semibold text-[#FFF3EB]">{{ $playoffsVal }}</span>
                        <span class="text-[20px] leading-[24px] font-normal text-[#FFF3EB]/85">/ 16</span>
                    </div>
                    <p class="text-[13px] leading-[16px] text-[#F2D9CA]">Llaves de semifinales</p>
                    <p class="text-[11px] leading-[13px] text-transparent select-none">&nbsp;</p>
                </div>
            </div>
        </div>
    </section>

    {{-- SECCIÓN 2: RESUMEN DE PARTIDOS + PROGRESO DEL CAMPEONATO --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-[20px] items-stretch">

        <section id="resumen-partidos"
                 x-data="{
                    selectedCat: 'Todas',
                    selectedStatus: 'Todos',
                    rows: @js($matchesList),
                    get filteredRows() {
                        return this.rows.filter(r =>
                            (this.selectedCat === 'Todas' || r.category === this.selectedCat) &&
                            (this.selectedStatus === 'Todos' || r.status === this.selectedStatus)
                        );
                    }
                 }"
                 class="lg:col-span-7 figma-glass-card p-[22px] flex flex-col justify-between">

            <div>
                <div class="flex flex-wrap items-center justify-between gap-3 mb-[20px]">
                    <h3 class="text-[17px] leading-[21px] font-semibold text-[#FFF2E9]">
                        Resumen de Partidos
                    </h3>

                    <div class="flex items-center gap-[10px]">
                        <select x-model="selectedCat"
                                aria-label="Filtrar por categoría"
                                class="h-[32px] px-[14px] rounded-full bg-[#FFF2E9] text-[#21110A] text-[12px] font-semibold cursor-pointer focus:outline-none">
                            <option value="Todas">Categoría</option>
                            <option value="Varones Mayores">Varones Mayores</option>
                            <option value="Damas Mayores">Damas Mayores</option>
                            <option value="Varones Juvenil">Varones Juvenil</option>
                        </select>

                        <select x-model="selectedStatus"
                                aria-label="Filtrar por estado"
                                class="h-[32px] px-[14px] rounded-full bg-[#FFF2E9] text-[#21110A] text-[12px] font-semibold cursor-pointer focus:outline-none">
                            <option value="Todos">Estado</option>
                            <option value="Finalizado">Finalizado</option>
                            <option value="En Vivo">En Vivo</option>
                            <option value="Programado">Programado</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[rgba(255,244,234,0.12)] text-[12px] font-semibold text-[#FFF2E9]">
                                <th class="pb-3 pr-3">Partido</th>
                                <th class="pb-3 px-2">Categoría</th>
                                <th class="pb-3 px-2">Fecha</th>
                                <th class="pb-3 px-2">Estado</th>
                                <th class="pb-3 pl-2 text-right">Progreso</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[rgba(255,244,234,0.06)] text-[13px]">
                            <template x-for="(item, index) in filteredRows" :key="index">
                                <tr class="hover:bg-white/[0.03] transition">
                                    <td class="py-3.5 pr-3 font-medium text-[#FFF2E9] whitespace-nowrap" x-text="item.match"></td>
                                    <td class="py-3.5 px-2 text-[#E0C7BB] whitespace-nowrap" x-text="item.category"></td>
                                    <td class="py-3.5 px-2 text-[#E0C7BB] whitespace-nowrap" x-text="item.date"></td>
                                    <td class="py-3.5 px-2 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold"
                                              :class="{
                                                'bg-[#A7D18F]/25 text-[#A7D18F]': item.status === 'Finalizado',
                                                'bg-[#E7B64C]/25 text-[#E7B64C]': item.status === 'En Vivo',
                                                'bg-[#559FE9]/25 text-[#8BC2F8]': item.status === 'Programado'
                                              }"
                                              x-text="item.status"></span>
                                    </td>
                                    <td class="py-3.5 pl-2 text-right">
                                        <div class="inline-flex items-center justify-center relative w-[30px] h-[30px]">
                                            <svg class="w-[30px] h-[30px] -rotate-90" viewBox="0 0 32 32">
                                                <circle cx="16" cy="16" r="12" fill="none" stroke="rgba(255,242,233,0.15)" stroke-width="2.6"/>
                                                <circle cx="16" cy="16" r="12" fill="none"
                                                        :stroke="item.status === 'Finalizado' ? '#7BC67E' : (item.status === 'En Vivo' ? '#E38761' : 'transparent')"
                                                        stroke-width="2.6"
                                                        stroke-linecap="round"
                                                        :stroke-dasharray="75.4"
                                                        :stroke-dashoffset="75.4 - (75.4 * item.progress / 100)"/>
                                            </svg>
                                            <span class="absolute text-[8px] font-semibold text-[#FFF2E9]" x-text="item.progress + '%'"></span>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- Medidor Semicircular: Progreso del Campeonato --}}
        <section id="progreso-campeonato" class="lg:col-span-5 figma-glass-card p-[22px] flex flex-col justify-between">
            <h3 class="text-[17px] leading-[21px] font-semibold text-[#FFF2E9]">
                Progreso del Campeonato
            </h3>

            <div class="my-4 flex flex-col items-center justify-center">
                <div class="relative w-[250px] h-[145px] flex items-end justify-center">
                    <svg class="w-full h-full overflow-visible" viewBox="0 0 240 135">
                        <g stroke="rgba(255,242,233,0.28)" stroke-width="1.2">
                            @for($i = 0; $i <= 36; $i++)
                                @php
                                    $angle = -180 + ($i * 5);
                                    $rad = deg2rad($angle);
                                    $x1 = 120 + cos($rad) * 102;
                                    $y1 = 118 + sin($rad) * 102;
                                    $x2 = 120 + cos($rad) * 110;
                                    $y2 = 118 + sin($rad) * 110;
                                @endphp
                                <line x1="{{ round($x1, 2) }}" y1="{{ round($y1, 2) }}" x2="{{ round($x2, 2) }}" y2="{{ round($y2, 2) }}" />
                            @endfor
                        </g>

                        <path d="M 30 118 A 90 90 0 0 1 210 118" fill="none" stroke="rgba(255,242,233,0.16)" stroke-width="10" stroke-linecap="round"/>
                        <path d="M 30 118 A 90 90 0 0 1 82 36" fill="none" stroke="#4CAF50" stroke-width="10" stroke-linecap="round"/>
                        <path d="M 86 34 A 90 90 0 0 1 168 42" fill="none" stroke="#E7B64C" stroke-width="10" stroke-linecap="round"/>
                        <path d="M 172 45 A 90 90 0 0 1 206 95" fill="none" stroke="#E47935" stroke-width="10" stroke-linecap="round"/>

                        <text x="15" y="122" fill="#BEAEAA" font-size="9" font-family="Inter">0</text>
                        <text x="48" y="34" fill="#BEAEAA" font-size="9" font-family="Inter">25</text>
                        <text x="180" y="34" fill="#BEAEAA" font-size="9" font-family="Inter">75</text>
                        <text x="216" y="122" fill="#BEAEAA" font-size="9" font-family="Inter">100</text>
                    </svg>

                    <div class="absolute bottom-2 text-center">
                        <p class="text-[30px] leading-[34px] font-bold text-[#FFF2E9]">{{ $completionPct }}%</p>
                        <p class="text-[12px] text-[#E0C7BB]">Completado</p>
                    </div>
                </div>
            </div>

            <div class="space-y-1 text-[13px] pt-2">
                <p class="text-[#FFF2E9] font-medium">
                    Partidos Jugados: <span class="font-semibold">{{ $matchesVal }}</span>
                </p>
                <p class="text-[#E0C7BB]">
                    Pendientes: <span class="font-semibold text-[#FFF2E9]">{{ $pendingMatches }}</span>
                </p>
            </div>
        </section>
    </div>

</div>
@endsection
