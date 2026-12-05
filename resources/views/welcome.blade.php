<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPANTAS — Portal Akademik & Tata Usaha SDN 2 Kadipiro</title>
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
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-cream text-slate-800 antialiased min-h-screen flex flex-col relative overflow-x-hidden">

    <!-- Background Foto Sekolah (Gambar 1) + Overlay Kontras -->
    <div class="pointer-events-none fixed inset-0 z-0">
        <img src="{{ asset('images/bg-sdn2kadipiro.jpg') }}"
             alt="Suasana SDN 2 Kadipiro"
             class="h-full w-full object-cover object-center opacity-50">
        <!-- Gradasi terang agar teks kiri & kartu kanan tetap terbaca jelas -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#F8F3F0]/95 via-[#F8F3F0]/85 to-[#F8F3F0]/65"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#F8F3F0]/90 via-transparent to-[#F8F3F0]/75"></div>
    </div>

    <!-- Header Navbar -->
    <header class="relative z-10 border-b border-slate-200/80 bg-white/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-primary to-primary-dark text-white shadow-md shadow-primary/20">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                    </svg>
                </div>
                <div>
                    <span class="block text-base font-extrabold tracking-tight text-slate-900">SIPANTAS</span>
                    <span class="block text-[11px] font-semibold text-primary">SD Negeri 2 Kadipiro</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    @php
                        $dashboardRoute = Auth::user()->role === 'admin' ? route('admin.dashboard') : route('guru.dashboard');
                    @endphp
                    <a href="{{ $dashboardRoute }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-xs font-semibold text-white shadow-sm shadow-primary/25 hover:bg-primary-dark transition">
                        <span>Buka Dashboard</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-xs font-semibold text-white shadow-sm shadow-primary/25 hover:bg-primary-dark transition">
                        <span>Masuk ke Sistem</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Hero Section -->
    <main class="relative z-10 flex-1 flex items-center">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16 w-full">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                <!-- Left Hero Text -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 rounded-full border border-primary/15 bg-white/90 backdrop-blur-sm px-3.5 py-1.5 text-xs font-semibold text-primary shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Portal Resmi Akademik &amp; Tata Usaha</span>
                    </div>

                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl lg:text-5xl leading-tight">
                        Sistem Informasi Pengelolaan Akademik dan Tata Usaha Sekolah
                    </h1>

                    <p class="text-base leading-relaxed text-slate-700 max-w-2xl">
                        <strong class="font-bold text-slate-900">SIPANTAS</strong> hadir untuk mendukung digitalisasi layanan administrasi, pencatatan presensi siswa harian, pengolahan nilai rapor, serta pelaporan resmi di <strong class="font-semibold text-primary">SD Negeri 2 Kadipiro</strong> secara cepat, akurat, dan terintegrasi.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        @auth
                            <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('guru.dashboard') }}"
                               class="inline-flex items-center gap-2.5 rounded-xl bg-gradient-to-r from-primary to-primary-dark px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-primary/25 hover:opacity-95 transition">
                                <span>Masuk ke Dashboard</span>
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center gap-2.5 rounded-xl bg-gradient-to-r from-primary to-primary-dark px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-primary/25 hover:opacity-95 transition">
                                <span>Masuk ke Sistem</span>
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        @endauth

                        <div class="flex items-center gap-2 rounded-lg bg-white/75 backdrop-blur-sm px-3 py-1.5 text-xs font-medium text-slate-600 border border-slate-200/60">
                            <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                            <span>Akses Terproteksi Admin TU &amp; Wali Kelas</span>
                        </div>
                    </div>
                </div>

                <!-- Right Feature Overview Cards -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="rounded-2xl border border-white/80 bg-white/90 backdrop-blur-md p-5 shadow-md shadow-slate-900/5 transition hover:bg-white">
                        <div class="flex items-start gap-4">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-primary">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Presensi Harian &amp; Rekap Bulanan</h2>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                    Pencatatan kehadiran real-time per kelas lengkap dengan deteksi dini ketidakhadiran dan ekspor PDF bulanan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/80 bg-white/90 backdrop-blur-md p-5 shadow-md shadow-slate-900/5 transition hover:bg-white">
                        <div class="flex items-start gap-4">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Kalkulasi Nilai &amp; Cetak Rapor PDF</h2>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                    Perhitungan otomatis bobot Tugas, UTS, dan UAS dengan indikator KKM serta cetak dokumen berkop resmi sekolah.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/80 bg-white/90 backdrop-blur-md p-5 shadow-md shadow-slate-900/5 transition hover:bg-white">
                        <div class="flex items-start gap-4">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Tata Usaha &amp; Master Data Terpusat</h2>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                    Pengelolaan data siswa, rombongan belajar, wali kelas, akun guru, dan daftar mata pelajaran dalam satu panel.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-slate-200/80 bg-white/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-4 text-xs text-slate-600 sm:flex-row sm:px-6 lg:px-8">
            <p class="font-medium text-slate-700">SIPANTAS — Sistem Informasi Pengelolaan Akademik dan Tata Usaha Sekolah</p>
            <p>© 2026 SDN 2 Kadipiro • Digital Kreatif UBSI</p>
        </div>
    </footer>
</body>
</html>