@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-wrap justify-between items-start gap-4 mb-6">
        <div>
            <a href="{{ route('admin.matches.index') }}" class="text-sm text-yellow-400 hover:underline">
                ← Volver a Partidos
            </a>
            <h1 class="text-2xl font-bold text-white mt-1">
                Planilla de Estadísticas Individuales
            </h1>
            <p class="text-sm text-gray-400 mt-1">
                {{ optional($match->played_at)->format('d/m/Y H:i') }}
                @if ($match->stage) · {{ $match->stage }} @endif
                @if ($match->venue) · {{ $match->venue }} @endif
            </p>
        </div>

        <div class="figma-glass-card border border-slate-800 rounded-xl px-5 py-3 flex items-center gap-4 shadow">
            <div class="text-right">
                <span class="block text-xs uppercase tracking-wider text-gray-400">Local</span>
                <span class="font-bold text-white">{{ $match->homeTeam->name }}</span>
            </div>
            <div class="px-4 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xl font-black text-yellow-400 tracking-wider">
                {{ $match->home_score ?? 0 }} - {{ $match->away_score ?? 0 }}
            </div>
            <div class="text-left">
                <span class="block text-xs uppercase tracking-wider text-gray-400">Visitante</span>
                <span class="font-bold text-white">{{ $match->awayTeam->name }}</span>
            </div>
            <span class="ml-2 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                Finalizado
            </span>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 p-3 rounded-lg bg-emerald-500/10 text-emerald-300 border border-emerald-500/30 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('score_warnings'))
        <div class="mb-4 p-4 rounded-lg bg-amber-500/15 text-amber-200 border border-amber-500/40 text-sm">
            <p class="font-bold text-amber-300 mb-1">⚠ Advertencia de diferencia con el marcador final:</p>
            <ul class="list-disc pl-5 space-y-1">
                @foreach (session('score_warnings') as $warning)
                    <li>{{ $warning }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-4 rounded-lg bg-red-500/10 text-red-300 border border-red-500/30 text-sm">
            <p class="font-semibold mb-1">Corrige los siguientes errores antes de guardar:</p>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $totalPlayers = $homePlayers->count() + $awayPlayers->count();
        $homeTarget = (int) ($match->home_score ?? 0);
        $awayTarget = (int) ($match->away_score ?? 0);
        $homeDiffers = $match->home_score !== null && $homePointsSum !== $homeTarget;
        $awayDiffers = $match->away_score !== null && $awayPointsSum !== $awayTarget;
    @endphp

    @if ($totalPlayers === 0)
        <div class="figma-glass-card border border-slate-800 rounded-xl p-8 text-center text-gray-400">
            Ninguno de los dos equipos tiene jugadores registrados en su plantilla. Registra jugadores primero para poder llenar la planilla.
        </div>
    @else
        <form action="{{ route('admin.matches.stats.update', $match) }}" method="POST" id="statsForm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                @foreach ([
                    ['side' => 'home', 'label' => 'Local', 'team' => $match->homeTeam, 'players' => $homePlayers, 'score' => $match->home_score, 'sum' => $homePointsSum, 'differs' => $homeDiffers],
                    ['side' => 'away', 'label' => 'Visitante', 'team' => $match->awayTeam, 'players' => $awayPlayers, 'score' => $match->away_score, 'sum' => $awayPointsSum, 'differs' => $awayDiffers],
                ] as $panel)
                    <div class="figma-glass-card border border-slate-800 rounded-xl shadow-lg overflow-hidden flex flex-col"
                         data-team-panel="{{ $panel['side'] }}"
                         data-final-score="{{ $panel['score'] ?? '' }}">
                        <div class="px-5 py-4 bg-slate-950/60 border-b border-slate-800 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="text-xs uppercase tracking-wider font-semibold text-yellow-400">{{ $panel['label'] }}</span>
                                <h2 class="text-lg font-bold text-white">
                                    {{ $panel['team']->name }} <span class="text-sm font-normal text-gray-400">({{ $panel['team']->code }})</span>
                                </h2>
                            </div>
                            <div class="text-right text-sm">
                                <span class="text-gray-400">Marcador final:</span>
                                <span class="ml-1 font-bold text-white">{{ $panel['score'] ?? '—' }}</span>
                                <span class="mx-1.5 text-[#E0C7BB]">|</span>
                                <span class="text-gray-400">Suma PTS:</span>
                                <span class="ml-1 font-bold text-yellow-400" data-sum-pts="{{ $panel['side'] }}">{{ $panel['sum'] }}</span>
                            </div>
                        </div>

                        <div data-warning-box="{{ $panel['side'] }}"
                             class="px-4 py-2.5 bg-amber-500/15 border-b border-amber-500/30 text-amber-200 text-xs font-medium {{ $panel['differs'] ? '' : 'hidden' }}">
                            ⚠ Advertencia: la suma de puntos individuales (<span data-warning-sum="{{ $panel['side'] }}">{{ $panel['sum'] }}</span>) difiere del marcador final del equipo ({{ $panel['score'] ?? 0 }}).
                        </div>

                        <div data-ok-box="{{ $panel['side'] }}"
                             class="px-4 py-2 bg-emerald-500/10 border-b border-emerald-500/20 text-emerald-300 text-xs font-medium {{ ($panel['score'] !== null && ! $panel['differs']) ? '' : 'hidden' }}">
                            ✓ La suma de puntos individuales coincide con el marcador final ({{ $panel['score'] ?? 0 }}).
                        </div>

                        <div class="overflow-x-auto flex-1">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-950/40 text-gray-400 uppercase text-xs tracking-wider border-b border-slate-800">
                                        <th class="py-3 px-3 w-14">#</th>
                                        <th class="py-3 px-3">Jugador</th>
                                        <th class="py-3 px-2 text-center w-20">PTS</th>
                                        <th class="py-3 px-2 text-center w-20">REB</th>
                                        <th class="py-3 px-2 text-center w-20">AST</th>
                                        <th class="py-3 px-2 text-center w-20">Faltas</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800 text-sm text-gray-200">
                                    @forelse ($panel['players'] as $player)
                                        @php
                                            $stat = $existingStats->get($player->id);
                                            $pts = old("stats.{$player->id}.points", $stat->points ?? 0);
                                            $reb = old("stats.{$player->id}.rebounds", $stat->rebounds ?? 0);
                                            $ast = old("stats.{$player->id}.assists", $stat->assists ?? 0);
                                            $fls = old("stats.{$player->id}.fouls", $stat->fouls ?? 0);
                                        @endphp
                                        <tr class="hover:bg-slate-800/40 transition">
                                            <td class="py-2.5 px-3 font-bold text-yellow-400">#{{ $player->jersey_number }}</td>
                                            <td class="py-2.5 px-3">
                                                <div class="font-semibold text-white leading-tight">{{ trim($player->full_name) }}</div>
                                                <div class="text-xs text-gray-400">{{ $player->positionLabel() }}</div>
                                            </td>
                                            <td class="py-2 px-2">
                                                <input type="number"
                                                       name="stats[{{ $player->id }}][points]"
                                                       value="{{ $pts }}"
                                                       min="0"
                                                       step="1"
                                                       required
                                                       data-side="{{ $panel['side'] }}"
                                                       data-stat="points"
                                                       class="stat-input w-full text-center bg-slate-950 border border-slate-700 text-white rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-500">
                                            </td>
                                            <td class="py-2 px-2">
                                                <input type="number"
                                                       name="stats[{{ $player->id }}][rebounds]"
                                                       value="{{ $reb }}"
                                                       min="0"
                                                       step="1"
                                                       required
                                                       data-side="{{ $panel['side'] }}"
                                                       data-stat="rebounds"
                                                       class="stat-input w-full text-center bg-slate-950 border border-slate-700 text-white rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-500">
                                            </td>
                                            <td class="py-2 px-2">
                                                <input type="number"
                                                       name="stats[{{ $player->id }}][assists]"
                                                       value="{{ $ast }}"
                                                       min="0"
                                                       step="1"
                                                       required
                                                       data-side="{{ $panel['side'] }}"
                                                       data-stat="assists"
                                                       class="stat-input w-full text-center bg-slate-950 border border-slate-700 text-white rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-500">
                                            </td>
                                            <td class="py-2 px-2">
                                                <input type="number"
                                                       name="stats[{{ $player->id }}][fouls]"
                                                       value="{{ $fls }}"
                                                       min="0"
                                                       max="5"
                                                       step="1"
                                                       required
                                                       data-side="{{ $panel['side'] }}"
                                                       data-stat="fouls"
                                                       class="stat-input w-full text-center bg-slate-950 border border-slate-700 text-white rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-500">
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="py-6 text-center text-gray-500">
                                                Sin jugadores registrados en este equipo.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                @if ($panel['players']->isNotEmpty())
                                    <tfoot>
                                        <tr class="bg-slate-950/70 border-t border-slate-800 font-bold text-sm text-white">
                                            <td colspan="2" class="py-3 px-3 text-gray-300">Totales {{ $panel['team']->code }}</td>
                                            <td class="py-3 px-2 text-center text-yellow-400" data-total="{{ $panel['side'] }}-points">0</td>
                                            <td class="py-3 px-2 text-center" data-total="{{ $panel['side'] }}-rebounds">0</td>
                                            <td class="py-3 px-2 text-center" data-total="{{ $panel['side'] }}-assists">0</td>
                                            <td class="py-3 px-2 text-center" data-total="{{ $panel['side'] }}-fouls">0</td>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 figma-glass-card border border-slate-800 rounded-xl px-5 py-4">
                <p class="text-xs text-gray-400">
                    Valores permitidos: enteros ≥ 0 para PTS, REB y AST; máximo 5 faltas por jugador.
                </p>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.matches.index') }}"
                       class="px-4 py-2 border border-slate-700 text-gray-300 rounded-lg hover:bg-slate-800 text-sm transition">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="bg-yellow-500 hover:bg-yellow-400 text-slate-950 font-bold px-6 py-2.5 rounded-lg shadow transition duration-150">
                        Guardar Planilla
                    </button>
                </div>
            </div>
        </form>
    @endif
</div>

<script>
function recalculateSide(side) {
    const panel = document.querySelector(`[data-team-panel="${side}"]`);
    if (!panel) return;

    const totals = { points: 0, rebounds: 0, assists: 0, fouls: 0 };

    panel.querySelectorAll(`.stat-input[data-side="${side}"]`).forEach((input) => {
        const stat = input.dataset.stat;
        const val = parseInt(input.value, 10);
        if (!Number.isNaN(val) && val >= 0) {
            totals[stat] += val;
        }
        if (stat === 'fouls') {
            input.classList.toggle('border-red-500', val >= 5);
            input.classList.toggle('text-red-300', val >= 5);
        }
    });

    Object.keys(totals).forEach((stat) => {
        const cell = document.querySelector(`[data-total="${side}-${stat}"]`);
        if (cell) cell.textContent = totals[stat];
    });

    const sumBadge = document.querySelector(`[data-sum-pts="${side}"]`);
    if (sumBadge) sumBadge.textContent = totals.points;

    const finalScoreRaw = panel.dataset.finalScore;
    if (finalScoreRaw !== '') {
        const finalScore = parseInt(finalScoreRaw, 10);
        const differs = totals.points !== finalScore;
        const warnBox = document.querySelector(`[data-warning-box="${side}"]`);
        const okBox = document.querySelector(`[data-ok-box="${side}"]`);
        const warnSum = document.querySelector(`[data-warning-sum="${side}"]`);

        if (warnSum) warnSum.textContent = totals.points;
        if (warnBox) warnBox.classList.toggle('hidden', !differs);
        if (okBox) okBox.classList.toggle('hidden', differs);
    }
}

document.querySelectorAll('.stat-input').forEach((input) => {
    input.addEventListener('input', () => recalculateSide(input.dataset.side));
});

recalculateSide('home');
recalculateSide('away');
</script>
@endsection
