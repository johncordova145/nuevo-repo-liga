@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <div class="flex items-center gap-3 text-sm mb-1">
                <a href="{{ route('admin.teams.index') }}" class="text-yellow-400 hover:underline">
                    ← Volver a Equipos
                </a>
                <span class="text-[#E0C7BB]">|</span>
                <a href="{{ route('teams.public.show', $team) }}" target="_blank" class="text-emerald-400 hover:underline">
                    Ver plantilla pública ↗
                </a>
            </div>
            <h1 class="text-2xl font-bold text-white">
                Plantilla: {{ $team->name }} <span class="text-base font-semibold text-gray-400">({{ $team->code }})</span>
            </h1>
            <p class="text-sm text-gray-400 mt-1">
                {{ $team->city ?? 'Abancay' }} · {{ ucfirst($team->category) }} · {{ $players->count() }} jugadores registrados
            </p>
        </div>

        <button type="button"
                onclick="openCreateModal()"
                class="bg-yellow-500 hover:bg-yellow-400 text-slate-950 font-semibold px-4 py-2 rounded-lg shadow transition duration-150">
            + Nuevo Jugador
        </button>
    </div>

    @if (session('success'))
        <div class="mb-4 p-3 rounded-lg bg-emerald-500/10 text-emerald-300 border border-emerald-500/30 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-500/10 text-red-300 border border-red-500/30 text-sm">
            <p class="font-semibold mb-1">Corrige los siguientes errores:</p>
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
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
                        <th class="py-3 px-4 w-28">Dorsal (#)</th>
                        <th class="py-3 px-4">Nombre completo</th>
                        <th class="py-3 px-4">Posición</th>
                        <th class="py-3 px-4">Estatura</th>
                        <th class="py-3 px-4 text-center">Acciones</th>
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
                            <td class="py-3 px-4 text-center space-x-2 whitespace-nowrap">
                                <button type="button"
                                        data-id="{{ $player->id }}"
                                        data-name="{{ trim($player->full_name) }}"
                                        data-dorsal="{{ $player->jersey_number }}"
                                        data-position="{{ $player->position }}"
                                        data-height="{{ $player->height_cm ?? '' }}"
                                        onclick="openEditModal(this)"
                                        class="inline-block bg-amber-500/10 text-amber-400 hover:bg-amber-500/20 px-3 py-1 rounded text-xs font-medium transition">
                                    Editar
                                </button>

                                <form action="{{ route('admin.teams.roster.destroy', [$team, $player]) }}"
                                      method="POST"
                                      data-player-name="{{ trim($player->full_name) }}"
                                      data-player-dorsal="{{ $player->jersey_number }}"
                                      onsubmit="return confirm('¿Confirmas eliminar a ' + this.dataset.playerName + ' (#' + this.dataset.playerDorsal + ') de la plantilla?');"
                                      class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500/10 text-red-400 hover:bg-red-500/20 px-3 py-1 rounded text-xs font-medium transition">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500">
                                Este equipo aún no tiene jugadores registrados. Haz clic en <strong>+ Nuevo Jugador</strong> para agregar el primero.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<dialog id="playerModal" class="rounded-xl shadow-2xl p-0 w-full max-w-md figma-glass-card border border-slate-700 text-white backdrop:bg-black/70">
    <form id="playerForm" method="POST" action="{{ route('admin.teams.roster.store', $team) }}" class="p-6 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST">

        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <h2 id="modalTitle" class="text-xl font-bold text-white">Nuevo Jugador</h2>
            <button type="button" onclick="document.getElementById('playerModal').close()" class="text-gray-400 hover:text-white text-2xl leading-none">
                ×
            </button>
        </div>

        <div>
            <label for="inputFullName" class="block text-sm font-medium text-gray-300 mb-1">Nombre completo *</label>
            <input type="text" name="full_name" id="inputFullName" required maxlength="160"
                   value="{{ old('full_name') }}"
                   placeholder="Ej. Carlos Ramos Quispe"
                   class="w-full bg-slate-950 border border-slate-700 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="inputDorsal" class="block text-sm font-medium text-gray-300 mb-1">Dorsal (0 a 99) *</label>
                <input type="number" name="jersey_number" id="inputDorsal" min="0" max="99" required
                       value="{{ old('jersey_number') }}"
                       class="w-full bg-slate-950 border border-slate-700 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500">
            </div>

            <div>
                <label for="inputHeight" class="block text-sm font-medium text-gray-300 mb-1">Estatura (cm)</label>
                <input type="number" name="height_cm" id="inputHeight" min="100" max="250"
                       value="{{ old('height_cm') }}"
                       placeholder="Ej. 188"
                       class="w-full bg-slate-950 border border-slate-700 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500">
            </div>
        </div>

        <div>
            <label for="inputPosition" class="block text-sm font-medium text-gray-300 mb-1">Posición *</label>
            <select name="position" id="inputPosition" required
                    class="w-full bg-slate-950 border border-slate-700 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                <option value="">-- Seleccionar posición --</option>
                @foreach ($positions as $key => $label)
                    <option value="{{ $key }}" @selected(old('position') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-2 pt-3 border-t border-slate-800">
            <button type="button" onclick="document.getElementById('playerModal').close()"
                    class="px-4 py-2 border border-slate-700 text-gray-300 rounded-lg hover:bg-slate-800 transition">
                Cancelar
            </button>
            <button type="submit" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-950 font-semibold rounded-lg transition">
                Guardar
            </button>
        </div>
    </form>
</dialog>

<script>
const playerModal = document.getElementById('playerModal');
const playerForm = document.getElementById('playerForm');
const storeUrl = @json(route('admin.teams.roster.store', $team));
const updateBaseUrl = @json(url("/admin/teams/{$team->id}/roster"));

function openCreateModal() {
    document.getElementById('modalTitle').textContent = 'Nuevo Jugador';
    playerForm.action = storeUrl;
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('inputFullName').value = '';
    document.getElementById('inputDorsal').value = '';
    document.getElementById('inputPosition').value = '';
    document.getElementById('inputHeight').value = '';
    playerModal.showModal();
}

function openEditModal(button) {
    document.getElementById('modalTitle').textContent = 'Editar Jugador';
    playerForm.action = `${updateBaseUrl}/${button.dataset.id}`;
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('inputFullName').value = button.dataset.name;
    document.getElementById('inputDorsal').value = button.dataset.dorsal;
    document.getElementById('inputPosition').value = button.dataset.position;
    document.getElementById('inputHeight').value = button.dataset.height;
    playerModal.showModal();
}
</script>
@endsection
