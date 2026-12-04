@extends('layouts.fiba')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <a href="{{ route('teams.public.index') }}" class="text-sm text-yellow-400 hover:underline">
        ← Todos los equipos
    </a>

    <div class="mt-2 mb-6">
        <h1 class="text-3xl font-bold text-white">
            {{ $team->name }} <span class="text-lg font-semibold text-gray-400">({{ $team->code }})</span>
        </h1>
        <p class="text-gray-400 mt-1">
            {{ $team->city ?? 'Abancay' }} · {{ ucfirst($team->category) }}
            @if ($team->coach)
                · Entrenador: {{ $team->coach }}
            @endif
        </p>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-950/60 text-gray-400 uppercase text-xs tracking-wider border-b border-slate-800">
                        <th class="py-3 px-4 w-28">Dorsal (#)</th>
                        <th class="py-3 px-4">Nombre completo</th>
                        <th class="py-3 px-4">Posición</th>
                        <th class="py-3 px-4">Estatura</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-gray-300 text-sm">
                    @forelse ($players as $player)
                        <tr class="hover:bg-slate-800/50 transition">
                            <td class="py-3 px-4 font-bold text-yellow-400">#{{ $player->jersey_number }}</td>
                            <td class="py-3 px-4 font-semibold text-white">{{ trim($player->full_name) }}</td>
                            <td class="py-3 px-4">{{ $player->positionLabel() }}</td>
                            <td class="py-3 px-4">
                                {{ $player->height_cm ? number_format($player->height_cm / 100, 2) . ' m' : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-500">
                                Este equipo aún no tiene jugadores registrados en su plantilla.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
