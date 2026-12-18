<div class="p-4 rounded-xl figma-glass-card border {{ $match->status === 'finished' ? 'border-emerald-500/60' : 'border-slate-700' }}">
    <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-bold uppercase tracking-wider text-yellow-400">{{ $title }}</span>
        <span class="px-2 py-0.5 rounded text-xs font-semibold
            {{ $match->status === 'finished' ? 'bg-emerald-900 text-emerald-300' : ($match->status === 'scheduled' ? 'bg-sky-900 text-sky-300' : 'bg-slate-800 text-gray-400') }}">
            {{ $match->status === 'finished' ? 'Finalizado' : ($match->status === 'scheduled' ? 'Programado' : 'Por definir') }}
        </span>
    </div>

    <form action="{{ route('admin.playoffs.update', $match) }}" method="POST" class="space-y-3">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-12 items-center gap-2">
            <div class="col-span-8 flex items-center gap-2">
                @if($match->home_seed)
                    <span class="px-1.5 py-0.5 text-xs rounded bg-slate-800 text-yellow-400 font-bold">#{{ $match->home_seed }}</span>
                @endif
                <span class="font-semibold text-sm {{ $match->winner_team_id && $match->winner_team_id === $match->home_team_id ? 'text-emerald-400 font-bold' : 'text-white' }}">
                    {{ $match->homeTeam->name ?? 'Por definir (Ganador/Perdedor SF1)' }}
                </span>
            </div>
            <div class="col-span-4">
                <input type="number" name="home_score" min="0" max="250"
                       value="{{ old('home_score', $match->home_score) }}"
                       placeholder="Pts"
                       {{ !$match->home_team_id || !$match->away_team_id ? 'disabled' : '' }}
                       class="w-full px-2 py-1.5 rounded bg-slate-800 border border-slate-700 text-center text-white font-bold">
            </div>
        </div>

        <div class="grid grid-cols-12 items-center gap-2">
            <div class="col-span-8 flex items-center gap-2">
                @if($match->away_seed)
                    <span class="px-1.5 py-0.5 text-xs rounded bg-slate-800 text-yellow-400 font-bold">#{{ $match->away_seed }}</span>
                @endif
                <span class="font-semibold text-sm {{ $match->winner_team_id && $match->winner_team_id === $match->away_team_id ? 'text-emerald-400 font-bold' : 'text-white' }}">
                    {{ $match->awayTeam->name ?? 'Por definir (Ganador/Perdedor SF2)' }}
                </span>
            </div>
            <div class="col-span-4">
                <input type="number" name="away_score" min="0" max="250"
                       value="{{ old('away_score', $match->away_score) }}"
                       placeholder="Pts"
                       {{ !$match->home_team_id || !$match->away_team_id ? 'disabled' : '' }}
                       class="w-full px-2 py-1.5 rounded bg-slate-800 border border-slate-700 text-center text-white font-bold">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
            <input type="text" name="venue" value="{{ $match->venue }}" placeholder="Sede del encuentro"
                   class="px-2.5 py-1.5 rounded bg-slate-800 border border-slate-700 text-xs text-gray-200">
            <input type="text" name="notes" value="{{ $match->notes }}" placeholder="Anotes / Observaciones (ej. Prórroga)"
                   class="px-2.5 py-1.5 rounded bg-slate-800 border border-slate-700 text-xs text-gray-200">
        </div>

        @if($match->home_team_id && $match->away_team_id)
            <div class="flex justify-end pt-1">
                <button type="submit"
                        class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold">
                    Guardar Marcador
                </button>
            </div>
        @endif
    </form>
</div>
