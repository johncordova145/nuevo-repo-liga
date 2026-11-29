@extends('layouts.fiba')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
        <h1 class="text-3xl font-bold text-white">Calendario de Partidos</h1>
        @isset($matches)
            <span class="text-xs font-semibold bg-gray-900 border border-gray-800 text-orange-400 px-3 py-1.5 rounded-full self-start sm:self-auto">
                {{ $matches->count() }} partido(s) encontrado(s)
            </span>
        @endisset
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">

            {{-- Barra de filtros combinables [HU-06] --}}
            <form method="GET" action="{{ route('calendar.public') }}" class="bg-gray-900 border border-gray-800 rounded-lg p-4 space-y-4">
                {{-- Conserva el mes actual al aplicar los filtros --}}
                @if(request('mes'))
                    <input type="hidden" name="mes" value="{{ request('mes') }}">
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    {{-- Filtro por Categoría --}}
                    <div>
                        <label for="categoria" class="block text-xs font-semibold text-gray-400 uppercase mb-1">Categoría</label>
                        <select id="categoria" name="categoria" class="w-full bg-gray-950 border border-gray-800 rounded px-3 py-2 text-sm text-white focus:border-orange-500 focus:outline-none">
                            <option value="">Todas</option>
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}" @selected(request('categoria') === (string) $key)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filtro por Equipo --}}
                    <div>
                        <label for="team_id" class="block text-xs font-semibold text-gray-400 uppercase mb-1">Equipo</label>
                        <select id="team_id" name="team_id" class="w-full bg-gray-950 border border-gray-800 rounded px-3 py-2 text-sm text-white focus:border-orange-500 focus:outline-none">
                            <option value="">Todos</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" @selected(request('team_id') == $team->id)>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filtro por Estado --}}
                    <div>
                        <label for="status" class="block text-xs font-semibold text-gray-400 uppercase mb-1">Estado</label>
                        <select id="status" name="status" class="w-full bg-gray-950 border border-gray-800 rounded px-3 py-2 text-sm text-white focus:border-orange-500 focus:outline-none">
                            <option value="">Todos</option>
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" @selected(request('status') === $key)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filtro por Fase / Jornada --}}
                    <div>
                        <label for="stage" class="block text-xs font-semibold text-gray-400 uppercase mb-1">Fase / Jornada</label>
                        <select id="stage" name="stage" class="w-full bg-gray-950 border border-gray-800 rounded px-3 py-2 text-sm text-white focus:border-orange-500 focus:outline-none">
                            <option value="">Todas</option>
                            @foreach($stages as $stage)
                                <option value="{{ $stage }}" @selected(request('stage') === $stage)>
                                    {{ $stage }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-gray-800">
                    <div class="flex items-center gap-2">
                        <button type="submit" class="px-4 py-2 bg-orange-600 hover:bg-orange-500 text-white text-xs font-bold uppercase tracking-wider rounded transition">
                            Aplicar filtros
                        </button>
                        @if(request()->anyFilled(['categoria', 'team_id', 'status', 'stage']))
                            <a href="{{ route('calendar.public', request()->only('mes')) }}" class="px-3 py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 text-xs font-semibold rounded transition">
                                Limpiar filtros
                            </a>
                        @endif
                    </div>

                    @if(request()->anyFilled(['categoria', 'team_id', 'status', 'stage']))
                        <span class="text-xs text-orange-400">Filtros activos combinados</span>
                    @endif
                </div>
            </form>

            {{-- Navegación de mes conservando los filtros activos --}}
            <div class="bg-gray-900 border border-gray-800 rounded-lg p-4 flex justify-between items-center text-white">
                <a href="{{ route('calendar.public', array_merge(request()->only(['categoria', 'team_id', 'status', 'stage']), ['mes' => $prev ?? ''])) }}"
                   class="px-3 py-1 bg-gray-800 hover:bg-gray-700 rounded text-sm transition">
                    &larr; Mes Anterior
                </a>
                <span class="font-bold text-orange-400 capitalize">
                    {{ isset($month) ? $month->translatedFormat('F Y') : 'Mes Actual' }}
                </span>
                <a href="{{ route('calendar.public', array_merge(request()->only(['categoria', 'team_id', 'status', 'stage']), ['mes' => $next ?? ''])) }}"
                   class="px-3 py-1 bg-gray-800 hover:bg-gray-700 rounded text-sm transition">
                    Mes Siguiente &rarr;
                </a>
            </div>

            {{-- Listado de partidos agrupados por fecha --}}
            @isset($days)
                @forelse($days as $dateString => $matchesOnDay)
                    <div class="bg-gray-900 border border-gray-800 rounded-lg p-4 text-white shadow">
                        <div class="flex items-center justify-between mb-3 pb-2 border-b border-gray-800">
                            <span class="font-bold text-orange-400 text-sm uppercase">
                                {{ \Carbon\Carbon::parse($dateString)->translatedFormat('l, d \d\e F \d\e Y') }}
                            </span>
                            <span class="text-xs bg-gray-800 px-2 py-0.5 rounded text-gray-300">
                                {{ count($matchesOnDay) }} {{ count($matchesOnDay) === 1 ? 'partido' : 'partidos' }}
                            </span>
                        </div>

                        <div class="space-y-3">
                            @foreach($matchesOnDay as $match)
                                <div class="bg-gray-950 border border-gray-800/80 rounded-lg p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                                    <div class="flex items-center space-x-4">
                                        <div class="text-center bg-gray-900 px-3 py-2 rounded border border-gray-800 shrink-0">
                                            <span class="block text-xs text-gray-400 font-semibold">HORA</span>
                                            <span class="block text-sm font-bold text-orange-400">
                                                {{ $match->played_at->format('H:i') }}
                                            </span>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-white text-base">
                                                {{ $match->homeTeam->name ?? 'Local' }}
                                                @if($match->hasScore())
                                                    <span class="mx-2 text-orange-400 font-extrabold">{{ $match->home_score }} - {{ $match->away_score }}</span>
                                                @else
                                                    <span class="text-gray-500 mx-2 text-sm font-normal">vs</span>
                                                @endif
                                                {{ $match->awayTeam->name ?? 'Visita' }}
                                            </h3>
                                            <p class="text-xs text-gray-400 mt-1">
                                                {{ $match->venue ?? 'Coliseo Cerrado de Abancay' }}
                                                @if($match->stage)
                                                    • <span class="text-gray-300">{{ $match->stage }}</span>
                                                @endif
                                                @if($match->homeTeam?->category)
                                                    • Categoría: <span class="uppercase font-semibold text-gray-300">{{ $categories[$match->homeTeam->category] ?? $match->homeTeam->category }}</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="mt-1 sm:mt-0 shrink-0">
                                        @if($match->status === 'finished')
                                            <span class="text-xs px-2.5 py-1 bg-green-950 border border-green-800 text-green-300 rounded font-semibold">{{ $match->statusLabel() }}</span>
                                        @elseif($match->status === 'live')
                                            <span class="text-xs px-2.5 py-1 bg-red-950 border border-red-800 text-red-300 rounded font-semibold animate-pulse">{{ $match->statusLabel() }}</span>
                                        @else
                                            <span class="text-xs px-2.5 py-1 bg-blue-950 border border-blue-800 text-blue-300 rounded font-semibold">{{ $match->statusLabel() }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="bg-gray-900 border border-gray-800 rounded-lg p-6 text-center text-gray-400">
                        No hay partidos que coincidan con los filtros seleccionados en este mes. Prueba limpiar los filtros o cambiar de mes.
                    </div>
                @endforelse
            @endisset
        </div>

        {{-- Columna derecha: Noticias --}}
        <div class="space-y-6">
            <div class="bg-gray-900 border border-gray-800 rounded-lg p-5 text-white">
                <div class="flex items-center space-x-3 mb-4 pb-3 border-b border-gray-800">
                    <div class="w-8 h-8 rounded-full bg-orange-600 flex items-center justify-center font-bold text-xs">GA</div>
                    <div>
                        <h4 class="font-bold text-sm">Guerreros del Ampay</h4>
                        <p class="text-xs text-gray-400">LIGA OFICIAL</p>
                    </div>
                </div>

                <h3 class="font-bold text-base mb-4">Últimas Noticias</h3>

                <div class="space-y-4">
                    <a href="{{ route('news.index') }}" class="block group">
                        <h5 class="text-xs font-semibold text-gray-200 group-hover:text-orange-400 transition">Titanes de Abancay domina la jornada de básquet mayores en el coliseo local.</h5>
                        <span class="text-[10px] text-gray-500 mt-1 block">Ayer</span>
                    </a>
                    <hr class="border-gray-800">
                    <a href="{{ route('news.index') }}" class="block group">
                        <h5 class="text-xs font-semibold text-gray-200 group-hover:text-orange-400 transition">Leones de Andahuaylas se alistan para el gran clásico regional de vuelta.</h5>
                        <span class="text-[10px] text-gray-500 mt-1 block">Hace 3 días</span>
                    </a>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-800 text-center">
                    <a href="{{ route('news.index') }}" class="block w-full py-2.5 bg-transparent border border-orange-500 text-orange-400 hover:bg-orange-500 hover:text-white transition rounded text-xs font-bold uppercase tracking-wider">
                        Ver todas las noticias
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection