<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Soutenance — FSTM</title>
    <link href="https://cdn.jsdelivr.net/npm/@fontsource/source-serif-4@5/latin.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        #sidebar {
            min-width: 0px;
            max-width: 320px;
            width: 215px;
            position: relative;
            flex-shrink: 0;
            transition: width 0.2s ease;
        }

        #sidebar.collapsed {
            width: 0px;
        }

        .sidebar-inner {
            width: 215px;
            min-width: 215px;
        }

        #sidebar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        #sidebar::-webkit-scrollbar {
            display: none;
        }

        #sidebar.collapsed .sidebar-inner {
            display: none;
        }

        #resize-handle {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 6px;
            cursor: col-resize;
            background: transparent;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            z-index: 50;
            transition: border-color 0.2s ease;
        }

        #resize-handle:hover,
        #resize-handle.dragging {
            border-right: 2px solid #3B82F6;
        }

        .logo-title {
            transition: color 0.2s;
            cursor: default;
        }

        .logo-title:hover {
            color: #60A5FA;
        }

        .logo-sub {
            transition: opacity 0.2s, letter-spacing 0.2s;
            cursor: default;
        }

        .logo-sub:hover {
            opacity: 0.75;
            letter-spacing: 0.5px;
        }

        .nav-section-label {
            transition: color 0.2s, letter-spacing 0.2s;
            cursor: default;
        }

        .nav-section-label:hover {
            color: rgba(255, 255, 255, 0.45) !important;
            letter-spacing: 1.6px;
        }

        .toggle-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px 6px;
            border-radius: 5px;
            color: #94A3B8;
            font-size: 16px;
            line-height: 1;
            transition: background 0.15s, color 0.15s;
            flex-shrink: 0;
        }

        .toggle-btn:hover {
            background: #F1F5F9;
            color: #001429;
        }
    </style>
</head>

<body class="bg-[#F8FAFB] antialiased" style="font-family:'Segoe UI',system-ui,sans-serif">

    <div class="flex h-screen overflow-hidden">

        {{-- ══════ SIDEBAR ══════ --}}
        <aside id="sidebar"
            class="bg-[#001429] flex flex-col overflow-hidden z-20 shadow-[4px_0_15px_rgba(0,0,0,0.05)]"
            style="border-right:1px solid rgba(255,255,255,0.07)">

            <div id="resize-handle"></div>

            <div class="sidebar-inner flex flex-col h-full" style="width:215px;min-width:215px">

                {{-- Logo --}}
                <div class="px-[18px] py-5 border-b border-white/[0.07] flex-shrink-0">
                    <div class="logo-title text-white text-[15px] font-semibold"
                        style="font-family:'Source Serif 4',Georgia,serif">
                        E-Soutenance
            {{-- Logo --}}
            <div class="px-[18px] py-5 border-b border-white/[0.07] flex-shrink-0">
                <div class="logo-title text-white text-[15px] font-semibold"
                     style="font-family:'Source Serif 4',Georgia,serif">
                    E-Soutenance
                </div>
                <div class="logo-sub text-white/40 text-[10px] mt-1">
                    FSTM — Université Hassan II de Casablanca
                </div>
            </div>

            {{-- Nav --}}
            <nav class="flex-1 py-3 overflow-y-auto overflow-x-hidden">

                <div class="nav-section-label px-[18px] pb-1.5 pt-2 text-[9px] font-semibold text-white/25 uppercase tracking-[1.2px] whitespace-nowrap">
                    Principal
                </div>

                <a href="{{ route('dashboard') }}"
                   class="flex items-center px-[18px] py-[9px] text-[13px] border-l-2 transition-colors whitespace-nowrap
                          {{ request()->routeIs('dashboard') ? 'text-white font-semibold bg-white/[0.07] border-[#60A5FA]' : 'text-white/60 border-transparent hover:text-white/85 hover:bg-white/[0.04]' }}">
                    Tableau de bord
                </a>

                <a href="{{ route('theses.index') }}"
                   class="flex items-center px-[18px] py-[9px] text-[13px] border-l-2 transition-colors whitespace-nowrap
                          {{ request()->routeIs('theses.*') ? 'text-white font-semibold bg-white/[0.07] border-[#60A5FA]' : 'text-white/60 border-transparent hover:text-white/85 hover:bg-white/[0.04]' }}">
                    Thèses
                </a>

                <a href="{{ route('personnels.index') }}"
                   class="flex items-center px-[18px] py-[9px] text-[13px] border-l-2 transition-colors whitespace-nowrap
                          {{ request()->routeIs('personnels.*') ? 'text-white font-semibold bg-white/[0.07] border-[#60A5FA]' : 'text-white/60 border-transparent hover:text-white/85 hover:bg-white/[0.04]' }}">
                    Personnels
                </a>

                <a href="{{ route('organismes.index') }}"
                   class="flex items-center px-[18px] py-[9px] text-[13px] border-l-2 transition-colors whitespace-nowrap
                          {{ request()->routeIs('organismes.*') ? 'text-white font-semibold bg-white/[0.07] border-[#60A5FA]' : 'text-white/60 border-transparent hover:text-white/85 hover:bg-white/[0.04]' }}">
                    Organismes
                </a>

                <div class="nav-section-label px-[18px] pb-1.5 pt-4 text-[9px] font-semibold text-white/25 uppercase tracking-[1.2px] whitespace-nowrap">
                    Configuration
                </div>
                <a href="{{ route('roles.index') }}"
                    class="flex items-center px-[18px] py-[9px] text-[13px] border-l-2 transition-colors whitespace-nowrap
                        {{ request()->routeIs('roles.*') ? 'text-white font-semibold bg-white/[0.07] border-[#60A5FA]' : 'text-white/60 border-transparent hover:text-white/85 hover:bg-white/[0.04]' }}">
                     Rôles
                </a>
                <a href="{{ route('roles-jury.index') }}"
                   class="flex items-center px-[18px] py-[9px] text-[13px] border-l-2 transition-colors whitespace-nowrap
                          {{ request()->routeIs('roles-jury.*') ? 'text-white font-semibold bg-white/[0.07] border-[#60A5FA]' : 'text-white/60 border-transparent hover:text-white/85 hover:bg-white/[0.04]' }}">
                    Rôles du jury
                </a>
                <a href="{{ route('register') }}"
                   class="flex items-center px-[18px] py-[9px] text-[13px] border-l-2 transition-colors whitespace-nowrap
                         {{ request()->routeIs('register') ? 'text-white font-semibold bg-white/[0.07] border-[#60A5FA]' : 'text-white/60 border-transparent hover:text-white/85 hover:bg-white/[0.04]' }}">
                  Créer un compte
                </a>

            </nav>

            {{-- Logout --}}
            <div class="px-[18px] py-4 border-t border-white/[0.07] flex-shrink-0">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="text-white/35 text-[12px] hover:text-white/65 transition-colors w-full text-left">
                        Se déconnecter
                    </button>
                </form>
            </div>

        </div>
    </aside>

    {{-- ══════ MAIN ══════ --}}
    <div class="flex-1 flex flex-col overflow-hidden min-w-0">

        {{-- TOPBAR --}}
        <header class="h-[46px] bg-white border-b border-[#E8EDF3] flex items-center justify-between px-5 flex-shrink-0">

            <div class="flex items-center gap-3">
                {{-- Hamburger toggle --}}
                <button id="toggle-btn" class="toggle-btn" title="Afficher/masquer le menu">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect y="2" width="16" height="1.5" rx="0.75" fill="currentColor"/>
                        <rect y="7.25" width="16" height="1.5" rx="0.75" fill="currentColor"/>
                        <rect y="12.5" width="16" height="1.5" rx="0.75" fill="currentColor"/>
                    </svg>
                </button>
                {{-- Breadcrumb --}}
                <div class="text-[12px] text-gray-400">
                    {{ $header ?? '' }}
                </div>
            </div>

            {{-- User dropdown --}}
            <div class="relative flex-shrink-0" x-data="{ dropdown: false }" @click.outside="dropdown = false">
                <button @click="dropdown = !dropdown"
                        class="flex items-center gap-2 cursor-pointer">
                    <span class="text-[11.5px] text-gray-400">
                        {{ auth()->user()->role->lib_role ?? auth()->user()->cd_role }}
                    </span>
                    <div class="w-[28px] h-[28px] rounded-full bg-[#001429] flex items-center justify-center text-[10px] font-bold text-white flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->prenom_util ?? 'U', 0, 1) . substr(auth()->user()->nom_util ?? '', 0, 1)) }}
                    </div>
                    <div class="logo-sub text-white/40 text-[10px] mt-1">
                        FSTM — Université Hassan II de Casablanca
                    </div>
                </div>

                {{-- Nav --}}
                <nav class="flex-1 py-3 overflow-y-auto overflow-x-hidden">

                    {{-- ── PRINCIPAL ── --}}
                    <div
                        class="nav-section-label px-[18px] pb-1.5 pt-2 text-[9px] font-semibold text-white/25 uppercase tracking-[1.2px] whitespace-nowrap">
                        Principal
                    </div>

                    {{-- Dashboard — tous les rôles --}}
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center px-[18px] py-[9px] text-[13px] border-l-2 transition-colors whitespace-nowrap
              {{ request()->routeIs('dashboard') ? 'text-white font-semibold bg-white/[0.07] border-[#60A5FA]' : 'text-white/60 border-transparent hover:text-white/85 hover:bg-white/[0.04]' }}">
                        Tableau de bord
                    </a>

                    {{-- Thèses — tous les rôles --}}
                    <a href="{{ route('theses.index') }}"
                        class="flex items-center px-[18px] py-[9px] text-[13px] border-l-2 transition-colors whitespace-nowrap
              {{ request()->routeIs('theses.*') ? 'text-white font-semibold bg-white/[0.07] border-[#60A5FA]' : 'text-white/60 border-transparent hover:text-white/85 hover:bg-white/[0.04]' }}">
                        Thèses
                    </a>

                    {{-- Personnels + Organismes — DOYEN et GEST uniquement --}}
                    @if (auth()->user()->isDoyen() || auth()->user()->isChargeGestion())
                        <a href="{{ route('personnels.index') }}"
                            class="flex items-center px-[18px] py-[9px] text-[13px] border-l-2 transition-colors whitespace-nowrap
                  {{ request()->routeIs('personnels.*') ? 'text-white font-semibold bg-white/[0.07] border-[#60A5FA]' : 'text-white/60 border-transparent hover:text-white/85 hover:bg-white/[0.04]' }}">
                            Personnels
                        </a>

                        <a href="{{ route('organismes.index') }}"
                            class="flex items-center px-[18px] py-[9px] text-[13px] border-l-2 transition-colors whitespace-nowrap
                  {{ request()->routeIs('organismes.*') ? 'text-white font-semibold bg-white/[0.07] border-[#60A5FA]' : 'text-white/60 border-transparent hover:text-white/85 hover:bg-white/[0.04]' }}">
                            Organismes
                        </a>
                    @endif

                    {{-- ── CONFIGURATION — DOYEN et GEST uniquement ── --}}
                    @if (auth()->user()->isDoyen() || auth()->user()->isChargeGestion())
                        <div
                            class="nav-section-label px-[18px] pb-1.5 pt-4 text-[9px] font-semibold text-white/25 uppercase tracking-[1.2px] whitespace-nowrap">
                            Configuration
                        </div>

                        <a href="{{ route('roles-jury.index') }}"
                            class="flex items-center px-[18px] py-[9px] text-[13px] border-l-2 transition-colors whitespace-nowrap
                  {{ request()->routeIs('roles-jury.*') ? 'text-white font-semibold bg-white/[0.07] border-[#60A5FA]' : 'text-white/60 border-transparent hover:text-white/85 hover:bg-white/[0.04]' }}">
                            Rôles du jury
                        </a>
                    @endif

                </nav>

                {{-- Logout --}}
                <div class="px-[18px] py-4 border-t border-white/[0.07] flex-shrink-0">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="text-white/35 text-[12px] hover:text-white/65 transition-colors w-full text-left">
                            Se déconnecter
                        </button>
                    </form>
                </div>

            </div>
        </aside>

        {{-- ══════ MAIN ══════ --}}
        <div class="flex-1 flex flex-col overflow-hidden min-w-0">

            {{-- TOPBAR --}}
            <header
                class="h-[46px] bg-white border-b border-[#E8EDF3] flex items-center justify-between px-5 flex-shrink-0">

                <div class="flex items-center gap-3">
                    {{-- Hamburger toggle --}}
                    <button id="toggle-btn" class="toggle-btn" title="Afficher/masquer le menu">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <rect y="2" width="16" height="1.5" rx="0.75" fill="currentColor" />
                            <rect y="7.25" width="16" height="1.5" rx="0.75" fill="currentColor" />
                            <rect y="12.5" width="16" height="1.5" rx="0.75" fill="currentColor" />
                        </svg>
                    </button>
                    {{-- Breadcrumb --}}
                    <div class="text-[12px] text-gray-400">
                        {{ $header ?? '' }}
                    </div>
                </div>

                {{-- User dropdown --}}
                <div class="relative flex-shrink-0" x-data="{ dropdown: false }" @click.outside="dropdown = false">
                    <button @click="dropdown = !dropdown" class="flex items-center gap-2 cursor-pointer">
                        <span class="text-[11.5px] text-gray-400">
                            {{ auth()->user()->role->lib_role ?? auth()->user()->cd_role }}
                        </span>
                        <div
                            class="w-[28px] h-[28px] rounded-full bg-[#001429] flex items-center justify-center text-[10px] font-bold text-white flex-shrink-0">
                            {{ strtoupper(substr(auth()->user()->prenom_util ?? 'U', 0, 1) . substr(auth()->user()->nom_util ?? '', 0, 1)) }}
                        </div>
                        <span class="text-[9px] text-gray-300">▾</span>
                    </button>

                    <div x-show="dropdown" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="absolute right-0 top-10 w-44 bg-white border border-gray-100 rounded-lg shadow-lg z-50 py-1">
                        <div class="px-4 py-2.5 border-b border-gray-50">
                            <div class="text-[12px] font-semibold text-gray-800">
                                {{ auth()->user()->prenom_util }} {{ auth()->user()->nom_util }}
                            </div>
                            <div class="text-[11px] text-gray-400 mt-0.5">
                                {{ auth()->user()->email_util }}
                            </div>
                        </div>
                        <a href="{{ route('profile.edit') }}"
                            class="block px-4 py-2 text-[12px] text-gray-600 hover:bg-gray-50">
                            Mon profil
                        </a>
                        <div class="border-t border-gray-100 my-1"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-[12px] text-red-500 hover:bg-red-50">
                                Se déconnecter
                            </button>
                        </form>
                    </div>
                </div>

            </header>

            {{-- PAGE CONTENT --}}
            <main class="flex-1 overflow-y-auto p-6">
                {{ $slot }}
            </main>

        </div>
    </div>

    <script>
        (function() {
            const sidebar = document.getElementById('sidebar');
            const handle = document.getElementById('resize-handle');
            const toggleBtn = document.getElementById('toggle-btn');

            const SNAP_CLOSED = 60;
            const MIN_OPEN = 160;
            const MAX_WIDTH = 320;
            const DEFAULT = 215;

            let dragging = false;
            let startX, startW;

            // ── Toggle button (☰) ──
            toggleBtn.addEventListener('click', () => {
                if (sidebar.classList.contains('collapsed')) {
                    sidebar.classList.remove('collapsed');
                    sidebar.style.width = DEFAULT + 'px';
                } else {
                    sidebar.classList.add('collapsed');
                    sidebar.style.width = '0px';
                }
            });

            // ── Drag to resize ──
            handle.addEventListener('mousedown', e => {
                e.preventDefault();
                dragging = true;
                startX = e.clientX;
                startW = sidebar.offsetWidth || DEFAULT;
                handle.classList.add('dragging');
                document.body.style.cursor = 'col-resize';
                document.body.style.userSelect = 'none';
            });

            document.addEventListener('mousemove', e => {
                if (!dragging) return;
                const newWidth = Math.max(0, Math.min(MAX_WIDTH, startW + (e.clientX - startX)));
                if (newWidth < SNAP_CLOSED) {
                    sidebar.style.width = '0px';
                    sidebar.classList.add('collapsed');
                } else {
                    sidebar.style.width = Math.max(MIN_OPEN, newWidth) + 'px';
                    sidebar.classList.remove('collapsed');
                }
            });

            document.addEventListener('mouseup', () => {
                if (!dragging) return;
                dragging = false;
                handle.classList.remove('dragging');
                document.body.style.cursor = '';
                document.body.style.userSelect = '';
                const w = sidebar.offsetWidth;
                if (w > 0 && Math.abs(w - DEFAULT) < 20) {
                    sidebar.style.width = DEFAULT + 'px';
                }
            });
        })();
    </script>

</body>

</html>
