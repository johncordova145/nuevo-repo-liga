@extends('layouts.fiba')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Encabezado -->
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8 border-b border-gray-800 pb-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-500">Estadísticas Individuales</span>
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white mt-1">
                Líderes de la Liga <span class="text-amber-500">(Top 10)</span>
            </h1>
            <p class="text-gray-400 text-sm mt-1">
                Promedios y totales acumulados por partido en {{ $currentMeta['label'] }}.
            </p>
        </div>

        <!-- Filtro por Fase -->
        <form method="GET" action="{{ route('leaders.public') }}" class="flex items-center gap-3">
            <input type="hidden" name="category" value="{{ $activeCategory }}">
            <label for="stage" class="text-xs font-semibold uppercase tracking-wider text-gray-400">Fase:</label>
            <select name="stage" id="stage" onchange="this.form.submit()"
                class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg px-3 py-2 focus:ring-amber-500 focus:border-amber-500">
                <option value="all" {{ $selectedStage === 'all' ? 'selected' : '' }}>Todas las fases</option>
                @foreach($stages as $stage)
                    <option value="{{ $stage }}" {{ $selectedStage === $stage ? 'selected' : '' }}>
                        {{ $stage }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Pestañas de Categorías (Puntos, Rebotes, Asistencias) -->
    <div class="flex flex-wrap gap-2 mb-6">
        @foreach($categories as $key => $meta)
            <a href="{{ route('leaders.public', ['category' => $key, 'stage' => $selectedStage]) }}"
               class="px-5 py-2.5 rounded-lg text-sm font-bold transition {{ $activeCategory === $key
                   ? 'bg-amber-500 text-gray-950 shadow-lg shadow-amber-500/20'
                   : 'bg-gray-900 text-gray-300 hover:bg-gray-800 border border-gray-800' }}">
                {{ $meta['label'] }} ({{ $meta['short'] }})
            </a>
        @endforeach
    </div>

    <!-- Tabla Top 10 -->
    <div class="bg-gray-900/90 border border-gray-800 rounded-xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-950/80 border-b border-gray-800 text-xs uppercase tracking-wider text-gray-400">
                        <th class="py-4 px-5 w-16 text-center">#</th>
                        <th class="py-4 px-5">Jugador</th>
                        <th class="py-4 px-5">Equipo</th>
                        <th class="py-4 px-5 text-center">PJ</th>
                        <th class="py-4 px-5 text-center">Total ({{ $currentMeta['short'] }})</th>
                        <th class="py-4 px-5 text-right text-amber-400">Promedio ({{ $currentMeta['unit'] }})</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/70 text-sm">
                    @forelse($leaders as $index => $leader)
                        @php $rank = $index + 1; @endphp
                        <tr class="hover:bg-gray-800/40 transition {{ $rank === 1 ? 'bg-amber-500/5' : '' }}">
                            <td class="py-4 px-5 text-center font-extrabold">
                                @if($rank === 1)
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-amber-500 text-gray-950 text-xs">1</span>
                                @elseif($rank === 2)
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-gray-300 text-gray-950 text-xs">2</span>
                                @elseif($rank === 3)
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-amber-700 text-white text-xs">3</span>
                                @else
                                    <span class="text-gray-400">{{ $rank }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-5">
                                <div class="font-bold text-white text-base">
                                    {{ $leader->player_name }}
                                    @if(!is_null($leader->jersey_number))
                                        <span class="ml-1.5 text-xs font-semibold text-amber-400">#{{ $leader->jersey_number }}</span>
                                    @endif
                                </div>
                                @if($leader->position)
                                    <div class="text-xs text-gray-400">{{ $leader->position }}</div>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-gray-300 font-medium">
                                {{ $leader->team_name }}
                            </td>
                            <td class="py-4 px-5 text-center text-gray-300 font-semibold">
                                {{ $leader->games_played }}
                            </td>
                            <td class="py-4 px-5 text-center text-gray-200 font-bold">
                                {{ $leader->total_stat }}
                            </td>
                            <td class="py-4 px-5 text-right font-extrabold text-lg text-amber-400">
                                {{ number_format($leader->avg_stat, 1) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-6 text-center text-gray-400">
                                No hay estadísticas registradas para esta categoría o fase todavía.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection