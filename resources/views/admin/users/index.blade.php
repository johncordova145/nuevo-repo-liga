@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Gestión de Usuarios y Roles</h1>
            <p class="text-sm text-gray-400 mt-1">Administra los permisos de acceso al sistema (Administrador, Planillero y Aficionado).</p>
        </div>
        <div class="flex items-center gap-2 text-xs">
            <span class="px-3 py-1.5 rounded-lg figma-glass-card border border-slate-800 text-gray-300">
                Total registrados: <strong class="text-yellow-400">{{ $users->count() }}</strong>
            </span>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-4 bg-red-500/10 border border-red-500/30 text-red-300 px-4 py-3 rounded-lg text-sm">
            <ul class="list-disc list-inside">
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
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Usuario</th>
                        <th class="py-3 px-4">Correo Electrónico</th>
                        <th class="py-3 px-4">Rol Actual</th>
                        <th class="py-3 px-4 text-right">Asignar Rol</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-gray-300 text-sm">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-800/50 transition">
                            <td class="py-3.5 px-4 font-medium text-gray-400">{{ $user->id }}</td>
                            <td class="py-3.5 px-4 font-semibold text-white">
                                {{ $user->name }}
                                @if($user->id === auth()->id())
                                    <span class="ml-2 px-2 py-0.5 text-[10px] uppercase font-bold rounded bg-sky-500/20 text-sky-300">
                                        Tú
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-gray-300">{{ $user->email }}</td>
                            <td class="py-3.5 px-4">
                                @if($user->role === 'admin')
                                    <span class="px-2.5 py-1 text-xs font-bold uppercase rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                        Administrador
                                    </span>
                                @elseif($user->role === 'planillero')
                                    <span class="px-2.5 py-1 text-xs font-bold uppercase rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                        Planillero
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-bold uppercase rounded-full bg-slate-800 text-gray-300 border border-slate-700">
                                        Usuario
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                @if($user->id === auth()->id())
                                    <span class="text-xs text-gray-500 italic">Sesión activa protegida</span>
                                @else
                                    <form action="{{ route('admin.users.updateRole', $user) }}" method="POST" class="inline-flex items-center justify-end gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role"
                                                class="bg-slate-950 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white focus:outline-none focus:border-yellow-400">
                                            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Usuario (Aficionado)</option>
                                            <option value="planillero" {{ $user->role === 'planillero' ? 'selected' : '' }}>Planillero</option>
                                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrador</option>
                                        </select>
                                        <button type="submit"
                                                class="px-3 py-1.5 bg-yellow-500 hover:bg-yellow-400 text-slate-950 font-bold rounded-lg text-xs transition">
                                            Guardar
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500">
                                No hay usuarios registrados en el sistema.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
