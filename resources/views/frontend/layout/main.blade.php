<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - SIMPUL SDN 2 Kadipiro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#014BAA',
                        'primary-dark': '#00367A',
                        cream: '#F8F3F0',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-cream min-h-screen flex">

    <!-- Sidebar Guru -->
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between p-5 h-screen sticky top-0 shrink-0">
        <!-- Bagian Atas Sidebar -->
        <div>
            <!-- Logo Brand -->
            <div class="flex items-center space-x-3 mb-6">
                <div class="w-10 h-10 bg-primary text-white font-bold rounded-xl flex items-center justify-center text-lg shadow-md shadow-primary/20">
                    S
                </div>
                <div>
                    <h2 class="font-bold text-gray-900 text-base leading-tight">SIMPUL</h2>
                    <p class="text-xs text-gray-400">SDN 2 Kadipiro System</p>
                </div>
            </div>

            <!-- Mode Banner Guru -->
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-3 mb-6 flex items-center space-x-2">
                <span class="text-xs">🏫</span>
                <div class="text-xs">
                    <p class="text-gray-400 text-[10px] uppercase font-semibold">MODE SEKARANG:</p>
                    <p class="font-bold text-primary">Dashboard Guru</p>
                </div>
            </div>

            <!-- Menu Navigation Guru -->
            <div class="space-y-1">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider px-3 mb-2">MENU UTAMA GURU</p>
                
                <!-- Dashboard Utama -->
                <a href="{{ route('guru.dashboard') }}" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition {{ request()->routeIs('guru.dashboard') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-gray-600 hover:bg-gray-50 hover:text-primary' }}">
                    <span>📊</span>
                    <span>Dashboard Utama</span>
                </a>

                <!-- Presensi / Absensi -->
                <a href="{{ route('attendances.index') }}" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition {{ request()->routeIs('attendances.*') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-gray-600 hover:bg-gray-50 hover:text-primary' }}">
                    <span>📝</span>
                    <span>Presensi / Absensi</span>
                </a>

                <!-- Pengolahan Nilai -->
                <a href="{{ route('scores.index') }}" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition {{ request()->routeIs('scores.*') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-gray-600 hover:bg-gray-50 hover:text-primary' }}">
                    <span>💯</span>
                    <span>Pengolahan Nilai</span>
                </a>
            </div>
        </div>

        <!-- Bagian Bawah Sidebar (Profile Card Guru) -->
        <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
            <div class="flex items-center space-x-3 overflow-hidden">
                <div class="w-9 h-9 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center text-sm shrink-0">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="truncate">
                    <p class="text-xs font-bold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-gray-400">Wali Kelas / Pengajar</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                @csrf
                <button type="submit" title="Logout" class="text-gray-400 hover:text-red-500 p-1 transition">
                    🚪
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 p-8 overflow-y-auto">
        @yield('content')
    </main>

</body>
</html>