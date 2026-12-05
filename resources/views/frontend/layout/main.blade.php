<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Guru') — SIPANTAS SDN 2 Kadipiro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#014BAA',
                        'primary-dark': '#003275',
                        cream: '#F8F3F0',
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-cream text-slate-800 min-h-screen antialiased" x-data="{ sidebarOpen: false }">

    <div class="flex min-h-screen">
        <!-- Mobile Backdrop -->
        <div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"
             class="fixed inset-0 z-30 bg-slate-900/50 backdrop-blur-xs lg:hidden"></div>

        <!-- Sidebar Guru -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200/80 flex flex-col justify-between p-5 transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 shrink-0">
            <div class="overflow-y-auto">
                <!-- Logo Brand -->
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary to-primary-dark text-white font-extrabold rounded-xl flex items-center justify-center text-lg shadow-md shadow-primary/20">
                            S
                        </div>
                        <div>
                            <h2 class="font-extrabold text-slate-900 text-base leading-tight tracking-tight">SIPANTAS</h2>
                            <p class="text-[11px] font-medium text-slate-400">SDN 2 Kadipiro</p>
                        </div>
                    </div>
                    <button type="button" @click="sidebarOpen = false" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 lg:hidden" aria-label="Tutup menu">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Mode Banner Guru -->
                <div class="bg-blue-50/80 border border-blue-100 rounded-xl p-3 mb-6 flex items-center gap-3">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-primary">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] uppercase font-bold tracking-wider text-primary/70">Panel Akademik</p>
                        <p class="text-xs font-bold text-primary truncate">
                            {{ Auth::user()->classroom ? 'Wali ' . Auth::user()->classroom->nama_kelas : 'Guru Pengajar' }}
                        </p>
                    </div>
                </div>

                <!-- Menu Navigation Guru -->
                <nav class="space-y-1">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2">Menu Utama Guru</p>

                    <a href="{{ route('guru.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('guru.dashboard') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 hover:bg-slate-50 hover:text-primary' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <rect x="3" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="3" width="7" height="7" rx="1.5" />
                            <rect x="3" y="14" width="7" height="7" rx="1.5" />
                            <rect x="14" y="14" width="7" height="7" rx="1.5" />
                        </svg>
                        <span>Dashboard Utama</span>
                    </a>

                    <a href="{{ route('attendances.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('attendances.index') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 hover:bg-slate-50 hover:text-primary' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.5l2 2 4-4" />
                        </svg>
                        <span>Presensi Harian</span>
                    </a>

                    <a href="{{ route('attendances.rekap') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('attendances.rekap*') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 hover:bg-slate-50 hover:text-primary' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18M8 14h8M8 18h5" />
                        </svg>
                        <span>Rekap Absensi</span>
                    </a>

                    <a href="{{ route('scores.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('scores.*') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 hover:bg-slate-50 hover:text-primary' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <rect x="4" y="3" width="16" height="18" rx="2" />
                            <path stroke-linecap="round" d="M8 8h8M8 12h8M8 16h5" />
                        </svg>
                        <span>Pengolahan Nilai</span>
                    </a>

                    <a href="{{ route('rapor.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('rapor.*') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 hover:bg-slate-50 hover:text-primary' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 3.75h9.75L20 8v12.25A1.75 1.75 0 0118.25 22H6a1.75 1.75 0 01-1.75-1.75V5.5A1.75 1.75 0 016 3.75zM15 3.75V8h4.25M8 12h8M8 16h6" />
                        </svg>
                        <span>Rapor &amp; Rekap Siswa</span>
                    </a>
                </nav>
            </div>

            <!-- Profile Card Guru -->
            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center text-sm shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] font-medium text-slate-400">
                            {{ Auth::user()->classroom ? Auth::user()->classroom->nama_kelas : 'Pengajar' }}
                        </p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" title="Keluar dari Sistem"
                            class="rounded-lg p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition" aria-label="Logout">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 4h3a2 2 0 012 2v12a2 2 0 01-2 2h-3M10 17l5-5-5-5M15 12H3" />
                        </svg>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Mobile Top Navbar -->
            <header class="sticky top-0 z-20 flex items-center justify-between border-b border-slate-200/80 bg-white/90 px-4 py-3 backdrop-blur-md lg:hidden">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true"
                            class="rounded-xl border border-slate-200 bg-white p-2 text-slate-700 hover:bg-slate-50" aria-label="Buka menu">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <span class="block text-sm font-extrabold text-slate-900">SIPANTAS</span>
                        <span class="block text-[10px] font-semibold text-primary">Panel Guru</span>
                    </div>
                </div>
                <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-bold text-primary border border-blue-100">
                    {{ Auth::user()->classroom ? Auth::user()->classroom->nama_kelas : 'Guru' }}
                </span>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                            @yield('page-title', 'Dashboard Guru')
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">
                            @yield('page-subtitle', 'Portal Akademik Wali Kelas dan Pengajar — SDN 2 Kadipiro.')
                        </p>
                    </div>
                    <div class="self-start sm:self-auto bg-white border border-slate-200/80 px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 shadow-sm flex items-center gap-2 shrink-0">
                        <svg class="h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18" />
                        </svg>
                        <span>{{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</span>
                    </div>
                </div>

                @include('components.flash-alerts')

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form || !form.hasAttribute('data-loading')) return;
            const btn = form.querySelector('button[type="submit"]');
            if (!btn || btn.disabled) return;
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            const label = btn.dataset.loadingText || 'Menyimpan...';
            btn.innerHTML = '<svg class="inline-block h-4 w-4 animate-spin mr-1.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>' + label;
        });
    </script>
    @stack('scripts')
</body>
</html>
