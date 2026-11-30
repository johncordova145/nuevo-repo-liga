@extends('layouts.fiba')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-white mb-2">Equipos y Plantillas Oficiales</h1>
    <p class="text-gray-400 mb-6">Selecciona un equipo para consultar su plantilla oficial ordenada por dorsal.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($teams as $team)
            <a href="{{ route('teams.public.show', $team) }}"
               class="block bg-slate-900 border border-slate-800 rounded-xl p-5 hover:border-yellow-500/60 transition shadow-lg">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold uppercase px-2.5 py-1 rounded bg-slate-800 text-yellow-400">{{ $team->code }}</span>
                    <span class="text-xs text-gray-400">{{ ucfirst($team->category) }}</span>
                </div>
                <h2 class="text-lg font-bold text-white">{{ $team->name }}</h2>
                <p class="text-sm text-gray-400">{{ $team->city ?? 'Abancay' }}</p>
                <p class="text-xs text-yellow-400 font-semibold mt-4">
                    Ver plantilla ({{ $team->players_count }} jugadores) →
                </p>
            </a>
        @empty
            <p class="text-gray-400">No hay equipos registrados todavía.</p>
        @endforelse
    </div>
</div>
@endsection
