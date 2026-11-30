@extends('layouts.fiba')

@section('title', 'Crear Cuenta - Liga Distrital de Basketball Abancay')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-slate-900/95 border border-slate-800 rounded-2xl shadow-2xl p-8">
        <div class="text-center mb-6">
            <span class="inline-block px-3 py-1 text-xs font-extrabold uppercase tracking-widest rounded-full bg-[#ccff00]/15 text-[#ccff00] mb-2">
                Registro de Aficionados
            </span>
            <h1 class="text-2xl font-black text-white tracking-tight">Crear Cuenta</h1>
            <p class="text-slate-400 text-sm mt-1">Únete a la comunidad oficial de la liga en Abancay</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-500/15 border border-red-500/40 text-red-300 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                    Nombre Completo
                </label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                       placeholder="Ej. Carlos Mendoza"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-[#ccff00]">
            </div>

            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                    Correo Electrónico
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       placeholder="correo@ejemplo.com"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-[#ccff00]">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                    Contraseña (mínimo 8 caracteres)
                </label>
                <input id="password" type="password" name="password" required minlength="8"
                       placeholder="••••••••"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-[#ccff00]">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                    Confirmar Contraseña
                </label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                       placeholder="••••••••"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-[#ccff00]">
            </div>

            <button type="submit"
                    class="w-full py-3 mt-2 bg-[#ccff00] hover:bg-[#b3e600] text-slate-950 font-black rounded-xl uppercase tracking-wider text-sm transition-all shadow-lg shadow-[#ccff00]/15">
                Registrarme
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-400">
            ¿Ya tienes una cuenta?
            <a href="{{ route('login') }}" class="text-[#ccff00] font-bold hover:underline">Inicia sesión</a>
        </p>
    </div>
</div>
@endsection
