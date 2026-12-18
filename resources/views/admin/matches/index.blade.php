@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Gestión de Partidos</h1>
            <p class="text-sm text-gray-400 mt-1">Administra el calendario, los resultados y las fechas de los encuentros.</p>
        </div>
        <a href="{{ route('admin.matches.create') }}" class="bg-yellow-500 hover:bg-yellow-400 text-slate-950 font-semibold px-4 py-2 rounded-lg shadow transition duration-150">
            + Programar Partido
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-500/10 border border-green-500/30 text-green-300 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 bg-red-500/10 border border-red-500/30 text-red-300 px-4 py-3 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 bg-red-500/10 border border-red-500/30 text-red-300 px-4 py-3 rounded-lg text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="figma-glass-card border border-slate-800 rounded-xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-950/60 text-gray-400 uppercase text-xs tracking-wider border-b border-slate-800">
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Local</th>
                        <th class="py-3 px-4 text-center">Marcador</th>
                        <th class="py-3 px-4">Visitante</th>
                        <th class="py-3 px-4">Fecha / Hora</th>
                        <th class="py-3 px-4">Sede</th>
                        <th class="py-3 px-4">Estado</th>
                        <th class="py-3 px-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-gray-300 text-sm">
                    @forelse($matches as $match)
                        <tr class="hover:bg-slate-800/50 transition">
                            <td class="py-3 px-4 font-medium text-white">{{ $match->id }}</td>

                            <td class="py-3 px-4 font-semibold text-white">
                                {{ $match->homeTeam->name ?? 'Local' }}
                            </td>

                            <td class="py-3 px-4 text-center font-bold text-yellow-400">
                                {{ $match->home_score ?? 0 }} - {{ $match->away_score ?? 0 }}
                            </td>

                            <td class="py-3 px-4 font-semibold text-white">
                                {{ $match->awayTeam->name ?? 'Visitante' }}
                            </td>

                            <td class="py-3 px-4 text-gray-400 text-xs">
                                {{ optional($match->played_at)->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="py-3 px-4 text-gray-300">
                                {{ $match->venue ?? 'N/A' }}
                            </td>

                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                                    {{ $match->status == 'finished' ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-blue-500/10 text-blue-400 border border-blue-500/20' }}">
                                    {{ $match->status == 'finished' ? 'Finalizado' : ucfirst($match->status ?? 'Programado') }}
                                </span>
                            </td>

                            <td class="py-3 px-4 text-center space-x-1.5 whitespace-nowrap">
                                <button type="button"
                                    onclick="openResultModal({{ Js::from([
                                        'id' => $match->id,
                                        'action' => route('admin.matches.update', $match),
                                        'home_team_id' => $match->home_team_id,
                                        'away_team_id' => $match->away_team_id,
                                        'home_name' => $match->homeTeam->name ?? 'Local',
                                        'away_name' => $match->awayTeam->name ?? 'Visitante',
                                        'played_at' => optional($match->played_at)->format('Y-m-d\TH:i'),
                                        'stage' => $match->stage ?? 'Regular',
                                        'venue' => $match->venue ?? '',
                                        'home_score' => $match->home_score ?? 0,
                                        'away_score' => $match->away_score ?? 0,
                                        'notes' => $match->notes ?? '',
                                    ]) }})"
                                    class="inline-block bg-blue-500/15 text-blue-400 hover:bg-blue-500/25 px-3 py-1 rounded text-xs font-semibold">
                                    Resultado
                                </button>
                                @if($match->status === 'finished')
                                    <a href="{{ route('admin.matches.stats.edit', $match) }}"
                                       class="inline-block bg-emerald-500/15 text-emerald-300 hover:bg-emerald-500/25 px-3 py-1 rounded text-xs font-semibold">
                                        Planilla
                                    </a>
                                @else
                                    <span title="Disponible solo en partidos finalizados"
                                          class="inline-block bg-slate-800 text-[#BEAEAA] px-3 py-1 rounded text-xs font-semibold cursor-not-allowed">
                                        Planilla
                                    </span>
                                @endif
                                <a href="{{ route('admin.matches.edit', $match) }}" class="inline-block bg-amber-500/10 text-amber-400 hover:bg-amber-500/20 px-3 py-1 rounded text-xs font-medium">Editar</a>
                                <form action="{{ route('admin.matches.destroy', $match) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de eliminar este partido?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500/10 text-red-400 hover:bg-red-500/20 px-3 py-1 rounded text-xs font-medium">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-500">No hay partidos programados actualmente.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($matches, 'links'))
            <div class="p-4 border-t border-slate-800 bg-slate-950/30">
                {{ $matches->links('vendor.pagination.fiba') }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Registrar Resultado (HU-01) -->
<div id="resultModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 px-4">
    <div class="figma-glass-card border border-slate-700 rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 bg-slate-950 border-b border-slate-800">
            <h3 class="text-lg font-bold text-white">Registrar Resultado</h3>
            <button type="button" onclick="closeResultModal()" class="text-gray-400 hover:text-white text-xl leading-none">&times;</button>
        </div>

        <form id="resultForm" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <input type="hidden" name="home_team_id" id="modal_home_team_id">
            <input type="hidden" name="away_team_id" id="modal_away_team_id">
            <input type="hidden" name="played_at" id="modal_played_at">
            <input type="hidden" name="stage" id="modal_stage">
            <input type="hidden" name="venue" id="modal_venue">

            <div class="grid grid-cols-2 gap-4 items-center text-center">
                <div class="bg-slate-950/80 border border-slate-800 rounded-xl p-4">
                    <div class="w-10 h-10 mx-auto mb-2 rounded-full bg-yellow-500/15 border border-yellow-500/30 flex items-center justify-center text-yellow-400 font-bold text-sm">
                        LOC
                    </div>
                    <p id="modal_home_name" class="text-sm font-semibold text-white truncate mb-3">Local</p>
                    <input type="number" name="home_score" id="modal_home_score" min="0" required
                        class="w-20 mx-auto text-center text-xl font-bold figma-glass-card border border-slate-700 rounded-lg py-2 text-yellow-400 focus:border-yellow-500 focus:outline-none">
                </div>

                <div class="bg-slate-950/80 border border-slate-800 rounded-xl p-4">
                    <div class="w-10 h-10 mx-auto mb-2 rounded-full bg-blue-500/15 border border-blue-500/30 flex items-center justify-center text-blue-400 font-bold text-sm">
                        VIS
                    </div>
                    <p id="modal_away_name" class="text-sm font-semibold text-white truncate mb-3">Visitante</p>
                    <input type="number" name="away_score" id="modal_away_score" min="0" required
                        class="w-20 mx-auto text-center text-xl font-bold figma-glass-card border border-slate-700 rounded-lg py-2 text-yellow-400 focus:border-yellow-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Estado</label>
                <select name="status" id="modal_status" required
                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3.5 py-2.5 text-white text-sm">
                    <option value="finished" selected>Finalizado</option>
                    <option value="live">En vivo</option>
                    <option value="scheduled">Programado</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Observaciones</label>
                <textarea name="notes" id="modal_notes" rows="3" maxlength="500"
                    placeholder="Ej. Partido definido en tiempo extra, incidencias técnicas..."
                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3.5 py-2 text-white text-sm focus:border-blue-500 focus:outline-none"></textarea>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-semibold py-2.5 rounded-lg shadow transition">
                    Guardar Resultado
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openResultModal(data) {
        document.getElementById('resultForm').action = data.action;
        document.getElementById('modal_home_team_id').value = data.home_team_id;
        document.getElementById('modal_away_team_id').value = data.away_team_id;
        document.getElementById('modal_home_name').textContent = data.home_name;
        document.getElementById('modal_away_name').textContent = data.away_name;
        document.getElementById('modal_played_at').value = data.played_at || '';
        document.getElementById('modal_stage').value = data.stage || 'Regular';
        document.getElementById('modal_venue').value = data.venue || '';
        document.getElementById('modal_home_score').value = data.home_score;
        document.getElementById('modal_away_score').value = data.away_score;
        document.getElementById('modal_status').value = 'finished';
        document.getElementById('modal_notes').value = data.notes || '';

        const modal = document.getElementById('resultModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeResultModal() {
        const modal = document.getElementById('resultModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
