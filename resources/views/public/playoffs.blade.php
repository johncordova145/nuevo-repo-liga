@extends('layouts.fiba')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="text-center mb-8">
        <span class="px-3 py-1 rounded-full bg-yellow-500/20 text-yellow-400 text-xs font-bold uppercase tracking-widest">
            Fase Final Distrital • Camino al Macrorregional
        </span>
        <h1 class="text-3xl font-extrabold text-white mt-3">CUADRO OFICIAL DE PLAYOFFS</h1>
        <p class="text-gray-400 text-sm mt-1">Liga Distrital de Basketball Abancay - F.D.P.B.</p>
    </div>

    @if($champion)
        <div class="mb-8 p-6 rounded-2xl bg-gradient-to-r from-yellow-500/20 via-amber-500/10 to-slate-900 border border-yellow-400 text-center">
            <div class="text-xs font-bold uppercase tracking-widest text-yellow-400">Campeón y Representante al Macrorregional</div>
            <div class="text-3xl font-black text-white mt-1">{{ $champion->name }}</div>
            @if($runnerUp)
                <div class="text-sm text-gray-300 mt-2">Subcampeón (2° Cupo Macrorregional): <strong class="text-yellow-300">{{ $runnerUp->name }}</strong></div>
            @endif
        </div>
    @endif

    @if($semifinals->isEmpty())
        <div class="p-10 rounded-2xl bg-slate-900/90 border border-slate-800 text-center text-gray-400">
            El cuadro eliminatorio de Playoffs se publicará al concluir la fase regular.
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            {{-- Columna Semifinales --}}
            <div class="space-y-6">
                <h2 class="text-lg font-bold text-yellow-400 uppercase tracking-wider border-b border-slate-800 pb-2">Semifinales</h2>
                @foreach($semifinals as $semi)
                    <div class="p-5 rounded-xl bg-slate-900 border border-slate-800 shadow-lg">
                        <div class="flex justify-between text-xs text-gray-400 mb-3">
                            <span class="font-bold text-yellow-400">SEMIFINAL {{ $semi->bracket_position }}</span>
                            <span>{{ $semi->venue }}</span>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center p-2.5 rounded-lg {{ $semi->winner_team_id === $semi->home_team_id && $semi->winner_team_id ? 'bg-yellow-500/15 border border-yellow-500/40' : 'bg-slate-800/70' }}">
                                <span class="font-semibold text-white">
                                    <span class="text-yellow-400 text-xs mr-1">#{{ $semi->home_seed }}</span>
                                    {{ $semi->homeTeam->name ?? 'Por definir' }}
                                </span>
                                <span class="text-lg font-black text-yellow-400">{{ $semi->home_score ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between items-center p-2.5 rounded-lg {{ $semi->winner_team_id === $semi->away_team_id && $semi->winner_team_id ? 'bg-yellow-500/15 border border-yellow-500/40' : 'bg-slate-800/70' }}">
                                <span class="font-semibold text-white">
                                    <span class="text-yellow-400 text-xs mr-1">#{{ $semi->away_seed }}</span>
                                    {{ $semi->awayTeam->name ?? 'Por definir' }}
                                </span>
                                <span class="text-lg font-black text-yellow-400">{{ $semi->away_score ?? '-' }}</span>
                            </div>
                        </div>
                        @if($semi->notes)
                            <div class="mt-2 text-xs text-gray-400 italic">Nota: {{ $semi->notes }}</div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Columna Final y 3er Puesto --}}
            <div class="space-y-6">
                <h2 class="text-lg font-bold text-yellow-400 uppercase tracking-wider border-b border-slate-800 pb-2">Final y Tercer Puesto</h2>
                @if($final)
                    <div class="p-6 rounded-xl bg-slate-900 border-2 border-yellow-500/60 shadow-xl">
                        <div class="flex justify-between text-xs mb-3">
                            <span class="font-extrabold text-yellow-400">GRAN FINAL • CUPO MACRORREGIONAL</span>
                            <span class="text-gray-400">{{ $final->venue }}</span>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center p-3 rounded-lg bg-slate-800">
                                <span class="font-bold text-white">{{ $final->homeTeam->name ?? 'Ganador Semifinal 1' }}</span>
                                <span class="text-xl font-black text-yellow-400">{{ $final->home_score ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between items-center p-3 rounded-lg bg-slate-800">
                                <span class="font-bold text-white">{{ $final->awayTeam->name ?? 'Ganador Semifinal 2' }}</span>
                                <span class="text-xl font-black text-yellow-400">{{ $final->away_score ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                @if($thirdPlace)
                    <div class="p-5 rounded-xl bg-slate-900 border border-slate-800">
                        <div class="flex justify-between text-xs text-gray-400 mb-3">
                            <span class="font-bold text-sky-400">DEFINICIÓN 3° PUESTO</span>
                            <span>{{ $thirdPlace->venue }}</span>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center p-2.5 rounded-lg bg-slate-800/70">
                                <span class="font-semibold text-white">{{ $thirdPlace->homeTeam->name ?? 'Perdedor Semifinal 1' }}</span>
                                <span class="text-lg font-black text-sky-400">{{ $thirdPlace->home_score ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between items-center p-2.5 rounded-lg bg-slate-800/70">
                                <span class="font-semibold text-white">{{ $thirdPlace->awayTeam->name ?? 'Perdedor Semifinal 2' }}</span>
                                <span class="text-lg font-black text-sky-400">{{ $thirdPlace->away_score ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
