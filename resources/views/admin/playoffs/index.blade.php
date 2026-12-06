@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6 text-white">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-yellow-400">Playoffs y Etapa Macrorregional</h1>
            <p class="text-sm text-gray-300">Genera las semifinales desde el Top 4 de la Tabla FIBA y registra los resultados eliminatorios.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('playoffs.public') }}" target="_blank"
               class="px-4 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-sm font-semibold text-white">
                Ver Cuadro Público
            </a>
            <form action="{{ route('admin.playoffs.generate') }}" method="POST">
                @csrf
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-yellow-500 hover:bg-yellow-400 text-slate-950 font-bold text-sm">
                    Generar Llaves (Top 4 FIBA)
                </button>
            </form>
            @if($semifinals->isNotEmpty())
                <form action="{{ route('admin.playoffs.reset') }}" method="POST"
                      onsubmit="return confirm('¿Reiniciar todas las llaves de Playoffs?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-500 text-white font-semibold text-sm">
                        Reiniciar
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if($errors->any())
        <div class="mb-4 p-4 rounded-lg bg-red-900/70 border border-red-500 text-red-100 text-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($champion)
        <div class="mb-6 p-5 rounded-xl bg-gradient-to-r from-yellow-500/20 via-amber-500/15 to-slate-900 border border-yellow-400">
            <div class="text-xs uppercase tracking-wider text-yellow-400 font-bold mb-1">Representantes Clasificados al Torneo Macrorregional</div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                <div class="p-3 rounded-lg figma-glass-card/90 border border-yellow-500/60">
                    <span class="text-xs font-bold text-yellow-400">CAMPEÓN DISTRITAL (CUPO 1 MACRORREGIONAL)</span>
                    <div class="text-xl font-extrabold text-white mt-1">{{ $champion->name }}</div>
                </div>
                @if($runnerUp)
                    <div class="p-3 rounded-lg figma-glass-card/90 border border-slate-600">
                        <span class="text-xs font-bold text-sky-400">SUBCAMPEÓN DISTRITAL (CUPO 2 MACRORREGIONAL)</span>
                        <div class="text-xl font-extrabold text-white mt-1">{{ $runnerUp->name }}</div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="mb-6 p-4 rounded-xl figma-glass-card border border-slate-800">
        <h2 class="text-sm font-bold uppercase tracking-wider text-gray-400 mb-3">Clasificados actuales según Tabla FIBA</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach($topSeeds as $idx => $seedTeam)
                <div class="p-3 rounded-lg bg-slate-800/80 border border-slate-700 flex items-center gap-3">
                    <span class="w-7 h-7 rounded-full bg-yellow-500 text-slate-950 font-extrabold text-sm flex items-center justify-center">
                        #{{ $idx + 1 }}
                    </span>
                    <span class="font-semibold text-sm text-white truncate">{{ $seedTeam->name }}</span>
                </div>
            @endforeach
        </div>
    </div>

    @if($semifinals->isEmpty())
        <div class="p-8 text-center rounded-xl figma-glass-card border border-dashed border-slate-700 text-gray-400">
            Aún no se han generado las llaves eliminatorias. Haz clic en <strong class="text-yellow-400">Generar Llaves (Top 4 FIBA)</strong> para crear los cruces 1° vs 4° y 2° vs 3°.
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Semifinales --}}
            <div class="space-y-4">
                <h2 class="text-lg font-bold text-yellow-400">1. Semifinales (Eliminación Directa)</h2>
                @foreach($semifinals as $semi)
                    @include('admin.playoffs._match_card', ['match' => $semi, 'title' => 'Semifinal ' . $semi->bracket_position])
                @endforeach
            </div>

            {{-- Final y Tercer Puesto --}}
            <div class="space-y-4">
                <h2 class="text-lg font-bold text-yellow-400">2. Definición de Título y Macrorregional</h2>
                @if($final)
                    @include('admin.playoffs._match_card', ['match' => $final, 'title' => 'Gran Final (Cupo Macrorregional)'])
                @endif
                @if($thirdPlace)
                    @include('admin.playoffs._match_card', ['match' => $thirdPlace, 'title' => 'Definición 3° Puesto'])
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
