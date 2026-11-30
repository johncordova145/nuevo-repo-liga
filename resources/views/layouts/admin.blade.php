<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Liga de Básquetbol</title>
    <link rel="stylesheet" href="{{ asset('assets/css/fiba-theme.css') }}"> 
    <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/matches.css') }}">
    
</head>
<body class="admin-body">
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h2>Admin Liga</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="{{ url('/admin') }}">PANEL ADMIN</a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.teams.index') }}">Equipos</a>
                @endif

                @if(in_array(auth()->user()->role, ['admin', 'planillero']))
                    <a href="{{ route('admin.players.index') }}">Jugadores</a>
                    <a href="{{ route('admin.matches.index') }}">Partidos</a>
                @endif

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.news.index') }}">Noticias</a>
                    <a href="{{ route('admin.users.index') }}">Usuarios y Roles</a>
                @endif
            </nav>
            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-slate-800 hover:text-white rounded-lg">  
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </aside>

        <main class="admin-content">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="{{ asset('assets/js/admin-actions.js') }}"></script>
</body>
</html>