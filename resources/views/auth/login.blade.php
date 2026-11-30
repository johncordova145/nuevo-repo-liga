@extends('layouts.fiba')

@section('title', 'Iniciar Sesión - Liga Distrital de Basketball Abancay')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-slate-900/95 border border-slate-800 rounded-2xl shadow-2xl p-8">
        <div class="text-center mb-6">
            <span class="inline-block px-3 py-1 text-xs font-extrabold uppercase tracking-widest rounded-full bg-[#ccff00]/15 text-[#ccff00] mb-2">
                Acceso Oficial F.D.P.B.
            </span>
            <h1 class="text-2xl font-black text-white tracking-tight">Iniciar Sesión</h1>
            <p class="text-slate-400 text-sm mt-1">Ingresa tus credenciales para continuar</p>
        </div>

        @if(session('error'))
            <div class="mb-4 p-3 rounded-lg bg-red-500/15 border border-red-500/40 text-red-300 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-500/15 border border-red-500/40 text-red-300 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                    Correo Electrónico
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="correo@ejemplo.com"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-[#ccff00]">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                    Contraseña
                </label>
                <div class="relative">
                    <input id="password" type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-[#ccff00] pr-16">
                    <button type="button" onclick="const p=document.getElementById('password'); p.type=p.type==='password'?'text':'password'; this.textContent=p.type==='password'?'Ver':'Ocultar';"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 hover:text-[#ccff00]">
                        Ver
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs text-slate-400">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-700 bg-slate-950 text-[#ccff00]">
                    <span>Mantener sesión iniciada</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full py-3 bg-[#ccff00] hover:bg-[#b3e600] text-slate-950 font-black rounded-xl uppercase tracking-wider text-sm transition-all shadow-lg shadow-[#ccff00]/15">
                Ingresar al Sistema
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-400">
            ¿Aún no tienes cuenta de aficionado?
            <a href="{{ route('register') }}" class="text-[#ccff00] font-bold hover:underline">Regístrate aquí</a>
        </p>
    </div>
</div>
@endsection
