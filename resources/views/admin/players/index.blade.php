@extends('layouts.admin')

@section('content')
<div class="figma-glass-card border border-slate-800 rounded-xl shadow-xl p-6">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-white">Listado de Jugadores</h2>
            <p class="text-sm text-gray-400 mt-1">Gestiona las plantillas de cada equipo individualmente o mediante carga masiva CSV.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="button" onclick="openImportModal()"
                class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-4 py-2 rounded-lg shadow transition">
                Importar CSV
            </button>
            <a href="{{ route('admin.players.create') }}"
                class="bg-yellow-500 hover:bg-yellow-400 text-slate-950 font-semibold px-4 py-2 rounded-lg shadow transition">
                + Nuevo Jugador
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-500/10 border border-green-500/30 text-green-300 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 bg-red-500/10 border border-red-500/30 text-red-300 px-4 py-3 rounded-lg text-sm">
            <p class="font-semibold mb-1">No se pudo completar la operación:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Filtro rápido por equipo -->
    <form method="GET" action="{{ route('admin.players.index') }}" class="mb-5 flex flex-wrap items-center gap-3">
        <select name="equipo" onchange="this.form.submit()"
            class="bg-slate-950 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-gray-200 focus:border-yellow-500 focus:outline-none">
            <option value="">Todos los equipos</option>
            @foreach($teams as $team)
                <option value="{{ $team->id }}" {{ ($teamId ?? null) == $team->id ? 'selected' : '' }}>
                    {{ $team->name }} ({{ ucfirst($team->category) }})
                </option>
            @endforeach
        </select>
        @if(!empty($teamId))
            <a href="{{ route('admin.players.index') }}" class="text-xs text-gray-400 hover:text-white underline">
                Limpiar filtro
            </a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-gray-300">
            <thead class="bg-slate-950 text-xs uppercase text-gray-400">
                <tr>
                    <th class="p-3">#</th>
                    <th class="p-3">Nombre</th>
                    <th class="p-3">Equipo</th>
                    <th class="p-3">Posición</th>
                    <th class="p-3">Dorsal</th>
                    <th class="p-3">Nacimiento</th>
                    <th class="p-3">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($players as $player)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="p-3">{{ $players->firstItem() + $loop->index }}</td>
                        <td class="p-3 text-white font-medium">{{ $player->first_name }} {{ $player->last_name }}</td>
                        <td class="p-3">{{ $player->team->name ?? 'Sin equipo' }}</td>
                        <td class="p-3">{{ $player->positionLabel() }}</td>
                        <td class="p-3 font-semibold text-yellow-400">#{{ $player->jersey_number }}</td>
                        <td class="p-3">{{ optional($player->birthdate)->format('d/m/Y') ?? '-' }}</td>
                        <td class="p-3 flex space-x-2">
                            <a href="{{ route('admin.players.edit', $player) }}" class="bg-yellow-500 text-slate-950 px-3 py-1 rounded text-sm font-medium">Editar</a>
                            <form action="{{ route('admin.players.destroy', $player) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este jugador?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm font-medium">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-4 text-center text-gray-500">No hay jugadores registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($players, 'links'))
        <div class="mt-4">
            {{ $players->links() }}
        </div>
    @endif
</div>

<!-- Modal Importar Jugadores por CSV (HU-10) -->
<div id="importCsvModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 px-4">
    <div class="figma-glass-card border border-slate-700 rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 bg-slate-950 border-b border-slate-800">
            <h3 class="text-lg font-bold text-white">Importar Jugadores desde CSV</h3>
            <button type="button" onclick="closeImportModal()" class="text-gray-400 hover:text-white text-xl leading-none">&times;</button>
        </div>

        <form action="{{ route('admin.players.import') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            <div class="bg-slate-950/80 border border-slate-800 rounded-xl p-4 flex items-center justify-between gap-4">
                <div class="text-xs text-gray-300">
                    <p class="font-semibold text-white mb-0.5">¿No tienes el formato?</p>
                    <p class="text-gray-400">Descarga la plantilla con las columnas requeridas.</p>
                </div>
                <a href="{{ route('admin.players.template') }}"
                    class="shrink-0 bg-slate-800 hover:bg-slate-700 text-yellow-400 border border-yellow-500/30 text-xs font-semibold px-3.5 py-2 rounded-lg transition">
                    Descargar Plantilla
                </a>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Equipo destino</label>
                <select name="team_id" required
                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3.5 py-2.5 text-white text-sm focus:border-blue-500 focus:outline-none">
                    <option value="">Selecciona un equipo...</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}" {{ old('team_id', $teamId ?? '') == $team->id ? 'selected' : '' }}>
                            {{ $team->name }} ({{ ucfirst($team->category) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Archivo CSV (.csv)</label>
                <input type="file" name="csv_file" accept=".csv,text/csv" required
                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-sm text-gray-300 file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500">
                <p class="text-xs text-gray-400 mt-2">
                    Columnas: <code class="text-yellow-400">first_name, last_name, jersey_number, position, height_cm, birthdate</code>.<br>
                    Posiciones válidas: <code class="text-gray-300">base, escolta, alero, ala_pivot, pivot</code>.
                </p>
            </div>

            <div class="pt-2 flex justify-end gap-3 border-t border-slate-800">
                <button type="button" onclick="closeImportModal()"
                    class="px-4 py-2 rounded-lg text-sm font-medium text-gray-400 hover:text-white">
                    Cancelar
                </button>
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-5 py-2 rounded-lg shadow transition">
                    Subir e Importar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openImportModal() {
        const modal = document.getElementById('importCsvModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeImportModal() {
        const modal = document.getElementById('importCsvModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
