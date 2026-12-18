<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page_title', 'Dashboard') - Liga Abancay F.D.P.B.</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.14.8/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0A030A;
            color: #FFF2E9;
        }
        .figma-glow-amber {
            background: radial-gradient(50% 50% at 50% 50%, rgba(211, 120, 56, 0.62) 0%, rgba(211, 120, 56, 0) 100%);
        }
        .figma-glow-terracotta {
            background: radial-gradient(50% 50% at 50% 50%, rgba(184, 69, 48, 0.52) 0%, rgba(184, 69, 48, 0) 100%);
        }
        .figma-glow-plum {
            background: radial-gradient(50% 50% at 50% 50%, rgba(112, 37, 71, 0.56) 0%, rgba(112, 37, 71, 0) 100%);
        }
        .figma-glass-card {
            background: rgba(255, 230, 210, 0.12);
            border: 1px solid rgba(255, 230, 210, 0.10);
            border-radius: 16px;
        }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(232, 191, 158, 0.22); border-radius: 9999px; }
    </style>
</head>
<body class="min-h-screen bg-[#0A030A] text-[#FFF2E9] antialiased selection:bg-[#E47935] selection:text-[#21110A]"
      x-data="{ mobileOpen: false, dashboardOpen: true }">

    @php
        $user = auth()->user();
        $role = $user?->role ?? 'user';
        $roleLabel = match($role) {
            'admin' => 'Administrador',
            'planillero' => 'Planillero',
            default => ucfirst($role),
        };
    @endphp

    <div class="relative min-h-screen w-full overflow-hidden flex flex-col lg:flex-row bg-[rgba(24,14,18,0.84)] border border-[rgba(232,191,158,0.28)] shadow-[0_14px_34px_rgba(10,3,10,0.55)]">

        {{-- Luces cálidas de fondo (Figma) --}}
        <div class="pointer-events-none fixed inset-0 overflow-hidden z-0">
            <div class="figma-glow-amber absolute w-[760px] h-[680px] -top-[16%] -right-[14%]"></div>
            <div class="figma-glow-terracotta absolute w-[820px] h-[720px] -top-[48%] -left-[4%]"></div>
            <div class="figma-glow-plum absolute w-[880px] h-[760px] top-[48%] -right-[3%]"></div>
        </div>

        {{-- Overlay móvil --}}
        <div x-show="mobileOpen" x-transition.opacity @click="mobileOpen = false"
             class="fixed inset-0 bg-black/70 z-30 lg:hidden" style="display: none;"></div>

        {{-- BARRA LATERAL (#101010, ancho 229px) --}}
        <aside :class="mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed lg:sticky top-0 left-0 z-40 h-screen w-[229px] shrink-0 bg-[#101010] shadow-[0_4px_4px_rgba(0,0,0,0.25)] flex flex-col justify-between transition-transform duration-200 ease-out">

            <div class="flex-1 overflow-y-auto px-[14px] pt-[32px] pb-4">

                {{-- Cuenta administrativa + Balón SVG exacto de Figma --}}
                <div class="px-[4px] mb-[27px] flex items-center justify-between gap-[11px]">
                    <div class="flex items-center gap-[11px] min-w-0">
                        <svg class="w-[40px] h-[40px] shrink-0" viewBox="52 52 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="72" cy="72" r="18.3333" fill="#E78040" stroke="#6F321B" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M58.0002 61.0001C64.3335 62.6667 72.0002 66.0001 82.6668 82.5001M62.1668 87.0001C62.8335 79.0001 67.6668 69.6667 85.1668 62.3334M55.3335 78.0001C69.3335 81.0001 78.1668 67.8334 74.8335 55.0001M67.0002 54.6667C77.5002 58.0001 84.8335 69.1667 87.6668 79.3334" stroke="#472215" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>

                        <div class="flex flex-col gap-[2px] min-w-0">
                            <span class="text-[14px] leading-[17px] font-semibold text-[#FFF2E9] truncate">
                                {{ $user?->name ?? 'John Cordova' }}
                            </span>
                            <span class="text-[13px] leading-[16px] font-normal text-[#BEAEAA] truncate">
                                ({{ $roleLabel }})
                            </span>
                        </div>
                    </div>

                    <svg class="w-[15px] h-[15px] text-[#BEAEAA] shrink-0" viewBox="0 0 15 15" fill="none">
                        <path d="M3.75 5.625L7.5 9.375L11.25 5.625" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>

                {{-- Menú principal --}}
                <nav class="w-full space-y-1">
                    @if(\Illuminate\Support\Facades\Route::has('admin.dashboard'))
                        @php $isDash = request()->routeIs('admin.dashboard*'); @endphp
                        <div>
                            <div class="flex items-center justify-between h-[44px] px-[12px] rounded-[24px] transition-colors {{ $isDash ? 'bg-[rgba(255,243,235,0.12)] text-[#FFF2E9] font-medium' : 'text-[#BEAEAA] hover:bg-[rgba(255,243,235,0.06)] hover:text-[#FFF2E9]' }}">
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-[11px] flex-1 min-w-0 text-[15px] leading-[18px]">
                                    <svg class="w-[20px] h-[20px] shrink-0" viewBox="0 0 20 20" fill="none">
                                        <rect x="2.2" y="2.2" width="6.5" height="6.5" rx="1.6" stroke="currentColor" stroke-width="1.4"/>
                                        <rect x="11.3" y="2.2" width="6.5" height="6.5" rx="1.6" stroke="currentColor" stroke-width="1.4"/>
                                        <rect x="11.3" y="11.3" width="6.5" height="6.5" rx="1.6" stroke="currentColor" stroke-width="1.4"/>
                                        <rect x="2.2" y="11.3" width="6.5" height="6.5" rx="1.6" stroke="currentColor" stroke-width="1.4"/>
                                    </svg>
                                    <span class="truncate">Dashboard</span>
                                </a>
                                <button type="button" @click="dashboardOpen = !dashboardOpen" class="p-1 text-current">
                                    <svg class="w-[15px] h-[15px] transition-transform duration-200" :class="dashboardOpen ? 'rotate-180' : ''" viewBox="0 0 15 15" fill="none">
                                        <path d="M3.75 5.625L7.5 9.375L11.25 5.625" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>

                            {{-- Submenú en árbol (#776760) --}}
                            <div x-show="dashboardOpen" x-collapse class="pl-[24px] pt-[5px] pb-[8px]">
                                <div class="relative pl-[20px] flex flex-col gap-[13px]">
                                    <span class="pointer-events-none absolute left-[2px] top-0 bottom-[8px] w-[1.3px] bg-[#776760]"></span>

                                    <a href="{{ route('admin.dashboard.indicators') }}"
                                       class="relative text-[14px] leading-[17px] transition-colors {{ request()->routeIs('admin.dashboard.indicators') ? 'text-[#E47935] font-semibold' : 'text-[#BEAEAA] hover:text-[#FFF2E9]' }}">
                                        <span class="pointer-events-none absolute -left-[18px] top-1/2 w-[12px] h-[1.3px] bg-[#776760]"></span>
                                        Indicadores
                                    </a>
                                    <a href="{{ route('admin.dashboard.statistics') }}"
                                       class="relative text-[14px] leading-[17px] transition-colors {{ request()->routeIs('admin.dashboard.statistics') ? 'text-[#E47935] font-semibold' : 'text-[#BEAEAA] hover:text-[#FFF2E9]' }}">
                                        <span class="pointer-events-none absolute -left-[18px] top-1/2 w-[12px] h-[1.3px] bg-[#776760]"></span>
                                        Estadísticas
                                    </a>
                                    <a href="{{ route('admin.dashboard.metrics') }}"
                                       class="relative text-[14px] leading-[17px] transition-colors {{ request()->routeIs('admin.dashboard.metrics') ? 'text-[#E47935] font-semibold' : 'text-[#BEAEAA] hover:text-[#FFF2E9]' }}">
                                        <span class="pointer-events-none absolute -left-[18px] top-1/2 w-[12px] h-[1.3px] bg-[#776760]"></span>
                                        Métricas
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    @php
                        $navModules = [
                            [
                                'label' => 'Equipos',
                                'route' => 'admin.teams.index',
                                'pattern' => 'admin.teams.*',
                                'roles' => ['admin'],
                                'chevron' => true,
                                'icon' => '<path d="M14.5 17.5v-1.6a3.2 3.2 0 0 0-3.2-3.2H5.7a3.2 3.2 0 0 0-3.2 3.2v1.6" stroke="currentColor" stroke-width="1.35" stroke-linecap="round"/><circle cx="8.5" cy="6.8" r="3" stroke="currentColor" stroke-width="1.35"/><path d="M17.8 17.5v-1.5a2.8 2.8 0 0 0-2.1-2.7" stroke="currentColor" stroke-width="1.35" stroke-linecap="round"/><path d="M13.5 4.1a2.8 2.8 0 0 1 0 5.4" stroke="currentColor" stroke-width="1.35" stroke-linecap="round"/>',
                            ],
                            [
                                'label' => 'Jugadores',
                                'route' => 'admin.players.index',
                                'pattern' => 'admin.players.*',
                                'roles' => ['admin', 'planillero'],
                                'chevron' => true,
                                'icon' => '<path d="M15.8 17.5v-1.7a3.3 3.3 0 0 0-3.3-3.3H7.5a3.3 3.3 0 0 0-3.3 3.3v1.7" stroke="currentColor" stroke-width="1.35" stroke-linecap="round"/><circle cx="10" cy="6.8" r="3.2" stroke="currentColor" stroke-width="1.35"/>',
                            ],
                            [
                                'label' => 'Partidos',
                                'route' => 'admin.matches.index',
                                'pattern' => 'admin.matches.*',
                                'roles' => ['admin', 'planillero'],
                                'chevron' => true,
                                'icon' => '<path d="M5.5 7.5H4a2 2 0 0 1 0-4h1.5M14.5 7.5H16a2 2 0 0 0 0-4h-1.5M4 17.5h12M8.5 12v2.2c0 .5-.4.9-.8 1.1-.8.4-1.5 1.3-1.5 2.2M11.5 12v2.2c0 .5.4.9.8 1.1.8.4 1.5 1.3 1.5 2.2M14.5 2.5h-9v5.2a4.5 4.5 0 0 0 9 0V2.5Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>',
                            ],
                            [
                                'label' => 'Playoffs',
                                'route' => 'admin.playoffs.index',
                                'pattern' => 'admin.playoffs.*',
                                'roles' => ['admin'],
                                'chevron' => true,
                                'icon' => '<path d="M5.5 7.5H4a2 2 0 0 1 0-4h1.5M14.5 7.5H16a2 2 0 0 0 0-4h-1.5M4 17.5h12M8.5 12v2.2c0 .5-.4.9-.8 1.1-.8.4-1.5 1.3-1.5 2.2M11.5 12v2.2c0 .5.4.9.8 1.1.8.4 1.5 1.3 1.5 2.2M14.5 2.5h-9v5.2a4.5 4.5 0 0 0 9 0V2.5Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>',
                            ],
                            [
                                'label' => 'Noticias',
                                'route' => 'admin.news.index',
                                'pattern' => 'admin.news.*',
                                'roles' => ['admin'],
                                'chevron' => false,
                                'icon' => '<rect x="2.8" y="3.5" width="14.4" height="13" rx="2" stroke="currentColor" stroke-width="1.3"/><path d="M6.2 7.5h7.6M6.2 10.5h7.6M6.2 13.5h4.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>',
                            ],
                            [
                                'label' => 'Usuarios',
                                'route' => 'admin.users.index',
                                'pattern' => 'admin.users.*',
                                'roles' => ['admin'],
                                'chevron' => true,
                                'icon' => '<path d="M14.5 17.5v-1.6a3.2 3.2 0 0 0-3.2-3.2H5.7a3.2 3.2 0 0 0-3.2 3.2v1.6" stroke="currentColor" stroke-width="1.35" stroke-linecap="round"/><circle cx="8.5" cy="6.8" r="3" stroke="currentColor" stroke-width="1.35"/><path d="M17.8 17.5v-1.5a2.8 2.8 0 0 0-2.1-2.7" stroke="currentColor" stroke-width="1.35" stroke-linecap="round"/><path d="M13.5 4.1a2.8 2.8 0 0 1 0 5.4" stroke="currentColor" stroke-width="1.35" stroke-linecap="round"/>',
                            ],
                        ];
                    @endphp

                    @foreach($navModules as $item)
                        @if(in_array($role, $item['roles']) && \Illuminate\Support\Facades\Route::has($item['route']))
                            @php $activeItem = request()->routeIs($item['pattern']); @endphp
                            <a href="{{ route($item['route']) }}"
                               class="flex items-center justify-between gap-[11px] h-[44px] px-[12px] rounded-[24px] text-[15px] leading-[18px] transition-colors {{ $activeItem ? 'bg-[rgba(255,243,235,0.12)] text-[#FFF2E9] font-medium' : 'text-[#BEAEAA] font-normal hover:bg-[rgba(255,243,235,0.06)] hover:text-[#FFF2E9]' }}">
                                <span class="flex items-center gap-[11px] min-w-0">
                                    <svg class="w-[20px] h-[20px] shrink-0" viewBox="0 0 20 20" fill="none">
                                        {!! $item['icon'] !!}
                                    </svg>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </span>
                                @if($item['chevron'])
                                    <svg class="w-[15px] h-[15px] shrink-0 opacity-80" viewBox="0 0 15 15" fill="none">
                                        <path d="M3.75 5.625L7.5 9.375L11.25 5.625" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                @endif
                            </a>
                        @endif
                    @endforeach

                    @if($role === 'admin')
                        <a href="{{ \Illuminate\Support\Facades\Route::has('admin.settings.index') ? route('admin.settings.index') : url('/') }}"
                           class="flex items-center gap-[11px] h-[44px] px-[12px] rounded-[24px] text-[15px] leading-[18px] text-[#BEAEAA] font-normal hover:bg-[rgba(255,243,235,0.06)] hover:text-[#FFF2E9] transition-colors">
                            <svg class="w-[20px] h-[20px] shrink-0" viewBox="0 0 20 20" fill="none">
                                <circle cx="10" cy="10" r="2.6" stroke="currentColor" stroke-width="1.35"/>
                                <path d="M10 2.5v1.8M10 15.7v1.8M2.5 10h1.8M15.7 10h1.8M4.7 4.7l1.3 1.3M14 14l1.3 1.3M15.3 4.7L14 6M6 14l-1.3 1.3" stroke="currentColor" stroke-width="1.35" stroke-linecap="round"/>
                            </svg>
                            <span class="truncate">Configuración</span>
                        </a>
                    @endif
                </nav>

                {{-- Botón + Programar Partido --}}
                <div class="mt-[22px] px-[4px]">
                    @php
                        $scheduleUrl = \Illuminate\Support\Facades\Route::has('admin.matches.create')
                            ? route('admin.matches.create')
                            : (\Illuminate\Support\Facades\Route::has('admin.matches.index') ? route('admin.matches.index') : '#');
                    @endphp
                    <a href="{{ $scheduleUrl }}"
                       class="w-full h-[42px] bg-[#E47935] hover:bg-[#ee8643] text-[#21110A] font-semibold text-[14px] leading-[17px] rounded-[22px] flex items-center justify-center gap-[8px] transition shadow-md">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 18 18" fill="none">
                            <path d="M9 3.25V14.75M3.25 9H14.75" stroke="#21110A" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        <span>Programar Partido</span>
                    </a>
                </div>

                {{-- Cerrar sesión --}}
                <div class="mt-[22px] flex justify-center">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="flex items-center gap-[9px] text-[14px] leading-[17px] text-[#BEAEAA] hover:text-[#FFF2E9] transition-colors">
                            <svg class="w-[20px] h-[20px]" viewBox="0 0 20 20" fill="none">
                                <path d="M7.5 16.67H4.58A1.67 1.67 0 0 1 2.92 15V5A1.67 1.67 0 0 1 4.58 3.33H7.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13.33 14.17L17.5 10L13.33 5.83M17.5 10H7.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Cerrar sesión</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Pie institucional: Liga Abancay F.D.P.B. --}}
            <div>
                <div class="h-[1px] w-full bg-[rgba(255,240,227,0.11)]"></div>
                <a href="{{ url('/') }}" class="px-[17px] py-[18px] flex items-center gap-[8px] hover:bg-white/[0.03] transition">
                    <img src="{{ asset('assets/img/logos/logo.png') }}"
                         alt="Escudo Liga Abancay"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                         class="w-[44px] h-[44px] object-contain rounded-[4px] shrink-0">
                    <div style="display:none;" class="w-[44px] h-[44px] rounded-[8px] bg-[#E78040]/20 border border-[#E78040]/40 text-[#E78040] items-center justify-center font-bold text-xs shrink-0">
                        FDPB
                    </div>
                    <span class="text-[14px] leading-[17px] font-medium text-[#FFF2E9] truncate">
                        Liga Abancay F.D.P.B.
                    </span>
                </a>
            </div>
        </aside>

        {{-- ÁREA DE CONTENIDO DERECHA --}}
        <div class="relative z-10 flex-1 flex flex-col min-w-0">

            <header class="min-h-[80px] px-5 lg:px-[38px] py-4 border-b border-[rgba(255,244,234,0.13)] flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button type="button" @click="mobileOpen = !mobileOpen"
                            class="lg:hidden p-2 rounded-xl bg-[rgba(255,224,197,0.13)] text-[#FFF2E9]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <h1 class="text-[24px] lg:text-[26px] leading-[31px] font-semibold text-[#FFF2E9] tracking-tight">
                        @yield('page_title', 'Dashboard')
                    </h1>
                </div>

                <div class="flex items-center gap-[12px] flex-1 sm:flex-initial justify-end">
                    <form action="{{ \Illuminate\Support\Facades\Route::has('admin.matches.index') ? route('admin.matches.index') : '#' }}"
                          method="GET"
                          class="hidden md:flex items-center gap-[10px] w-[320px] xl:w-[428px] h-[42.75px] px-[14px] bg-[rgba(255,224,197,0.13)] rounded-[23px]">
                        <svg class="w-[18px] h-[18px] text-[#FFF2E9] shrink-0" viewBox="0 0 20 20" fill="none">
                            <circle cx="9.2" cy="9.2" r="6.2" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M14 14L17.2 17.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Buscar partidos, equipos..."
                               class="w-full bg-transparent text-[14px] leading-[17px] text-[#FFF2E9] placeholder-[#E0C7BB] focus:outline-none">
                    </form>

                    <button type="button"
                            title="Notificaciones del torneo"
                            class="w-[42px] h-[42px] rounded-full bg-[rgba(255,224,197,0.13)] hover:bg-[rgba(255,224,197,0.2)] flex items-center justify-center text-[#FFF2E9] transition shrink-0">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 20 20" fill="none">
                            <path d="M15 6.67a5 5 0 0 0-10 0c0 5.83-2.5 7.5-2.5 7.5h15S15 12.5 15 6.67Z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M11.44 17.5a1.67 1.67 0 0 1-2.88 0" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                        </svg>
                    </button>

                    <div class="flex items-center gap-[10px] pl-1">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user?->name ?? 'John Cordova') }}&background=E78040&color=21110A&bold=true&size=64"
                             alt="{{ $user?->name ?? 'Usuario' }}"
                             class="w-[38px] h-[38px] rounded-full object-cover ring-1 ring-[rgba(232,191,158,0.35)] shrink-0">
                        <div class="hidden sm:flex flex-col">
                            <span class="text-[14px] leading-[17px] font-semibold text-[#FFF2E9]">
                                {{ $user?->name ?? 'John Cordova' }}
                            </span>
                            <span class="text-[13px] leading-[16px] font-normal text-[#E0C7BB]">
                                {{ $roleLabel }}
                            </span>
                        </div>
                    </div>
                </div>
            </header>

            @if(session('success') || session('error'))
                <div class="px-5 lg:px-[38px] pt-5">
                    @if(session('success'))
                        <div class="mb-2 bg-[#A7D18F]/15 border border-[#A7D18F]/40 text-[#A7D18F] px-4 py-3 rounded-[16px] text-sm font-medium">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-2 bg-[#B84530]/25 border border-[#E38761]/40 text-[#FFF2E9] px-4 py-3 rounded-[16px] text-sm font-medium">
                            {{ session('error') }}
                        </div>
                    @endif
                </div>
            @endif

            <main class="flex-1 px-5 lg:px-[38px] py-[24px]">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
