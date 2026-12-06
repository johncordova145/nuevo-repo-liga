<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Restringido - Liga Distrital de Basketball Abancay</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-white min-h-screen flex items-center justify-center px-4">
    <div class="max-w-md w-full bg-slate-900 border border-slate-800 rounded-2xl p-8 text-center shadow-2xl">
        <span class="inline-block px-3 py-1 text-xs font-extrabold uppercase tracking-widest rounded-full bg-red-500/15 text-red-400 mb-3">
            Área Restringida · Error 403
        </span>
        <h1 class="text-2xl font-black tracking-tight mb-2">No tienes permisos para esta sección</h1>
        <p class="text-slate-400 text-sm mb-6">
            Tu cuenta está registrada como <strong class="text-slate-200">Aficionado</strong>. El panel administrativo es exclusivo para organizadores y planilleros autorizados de la liga.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ url('/') }}"
               class="px-5 py-2.5 bg-[#ccff00] hover:bg-[#b3e600] text-slate-950 font-black rounded-xl uppercase tracking-wider text-xs transition-all">
                Volver al Portal Público
            </a>
        </div>
    </div>
</body>
</html>
