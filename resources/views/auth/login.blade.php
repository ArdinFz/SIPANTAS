<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SIPANTAS SDN 2 Kadipiro</title>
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
        .dot-canvas {
            background-color: #F8F3F0;
            background-image: radial-gradient(rgba(1, 75, 170, 0.12) 1px, transparent 1px);
            background-size: 22px 22px;
        }
        .brand-panel-bg {
            background: linear-gradient(145deg, #014BAA 0%, #003275 100%);
        }
    </style>
</head>
<body class="dot-canvas min-h-screen flex items-center justify-center p-4 sm:p-6 relative overflow-x-hidden antialiased">

    <!-- Background Foto Sekolah Full Screen (Area Luar Kartu) -->
    <div class="pointer-events-none fixed inset-0 z-0">
        <img src="{{ asset('images/bg-sdn2kadipiro.jpg') }}"
             alt="SD Negeri 2 Kadipiro"
             class="h-full w-full object-cover object-center opacity-50">
        <div class="absolute inset-0 bg-[#F8F3F0]/80 backdrop-blur-[2px]"></div>
    </div>

    <div class="pointer-events-none fixed -top-24 -left-24 h-80 w-80 rounded-full bg-[#014BAA]/15 blur-3xl"></div>
    <div class="pointer-events-none fixed -bottom-24 -right-24 h-80 w-80 rounded-full bg-[#003275]/15 blur-3xl"></div>

    <div class="relative z-10 w-full max-w-5xl rounded-3xl bg-white shadow-2xl shadow-slate-900/10 border border-slate-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Branding Panel -->
        <div class="lg:col-span-6 brand-panel-bg relative p-8 sm:p-10 text-white flex flex-col justify-between overflow-hidden">
            <div class="pointer-events-none absolute inset-0 opacity-10"
                 style="background-image: radial-gradient(circle at 20% 20%, #ffffff 1px, transparent 1px); background-size: 28px 28px;"></div>
            <div class="pointer-events-none absolute -top-20 -right-20 h-64 w-64 rounded-full border border-white/15"></div>
            <div class="pointer-events-none absolute -top-10 -right-10 h-44 w-44 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-20 h-72 w-72 rounded-full border border-white/10 bg-white/5"></div>

            <div class="relative z-10 space-y-6">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-semibold backdrop-blur-md">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-300 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                    </span>
                    <span>Portal Akademik &amp; Tata Usaha</span>
                </div>

                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug">
                        SD Negeri 2 Kadipiro
                    </h2>
                    <p class="mt-3 text-sm text-blue-100/90 leading-relaxed">
                        <strong class="text-white font-semibold">SIPANTAS</strong> (Sistem Informasi Penilaian dan Pemantauan Akademik Sekolah) mendukung pengelolaan presensi siswa, pengolahan nilai rapor, dan administrasi sekolah secara terintegrasi.
                    </p>
                </div>
            </div>

            <div class="relative z-10 mt-8 space-y-3">
                <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-md flex items-start gap-3.5">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.5l2 2 4-4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white">Presensi Harian Real-Time</h3>
                        <p class="mt-0.5 text-xs text-blue-100/80">
                            Pencatatan kehadiran harian siswa per kelas dan rekapitulasi absensi bulanan otomatis.
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-md flex items-start gap-3.5">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <rect x="5" y="3" width="14" height="18" rx="2" />
                            <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white">Kalkulasi Nilai &amp; Cetak PDF</h3>
                        <p class="mt-0.5 text-xs text-blue-100/80">
                            Perhitungan nilai Tugas, UTS, dan UAS otomatis lengkap dengan ekspor PDF berkop resmi sekolah.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Login Form Panel -->
        <div class="lg:col-span-6 p-8 sm:p-10 flex flex-col justify-between bg-white">
            <div>
                <div class="flex items-center justify-between mb-6">
                    <img src="{{ asset('images/logo-sipantas.png') }}" alt="SIPANTAS" class="h-16 sm:h-20 w-auto object-contain">
                    <span class="rounded-full border border-blue-100 bg-blue-50 px-3 py-1 text-[11px] font-bold text-primary">
                        v2.0 Academic
                    </span>
                </div>

                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-slate-900">Masuk ke Sistem</h2>
                    <p class="mt-1 text-sm text-slate-500">Gunakan akun Admin Tata Usaha atau Guru yang terdaftar.</p>
                </div>

                @if (session('success'))
                    <div class="mb-5 flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-700">
                        <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.5l2 2 4-4" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" d="M12 8v5M12 16h.01" />
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('login.attempt') }}" method="POST" id="loginForm" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-2">
                            Email Sekolah
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <rect x="3" y="5" width="18" height="14" rx="2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6" />
                                </svg>
                            </span>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                class="w-full rounded-xl border @error('email') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror py-3 pl-11 pr-4 text-sm text-slate-800 placeholder-slate-400 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition"
                                placeholder="nama@sdn2kadipiro.sch.id">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-2">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <rect x="5" y="11" width="14" height="10" rx="2" />
                                    <path stroke-linecap="round" d="M8 11V7a4 4 0 018 0v4" />
                                </svg>
                            </span>
                            <input type="password" name="password" id="password" required
                                class="w-full rounded-xl border @error('password') border-rose-300 bg-rose-50/30 @else border-slate-200 @enderror py-3 pl-11 pr-11 text-sm text-slate-800 placeholder-slate-400 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition"
                                placeholder="Masukkan kata sandi">
                            <button type="button" id="togglePasswordBtn"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-primary transition"
                                aria-label="Tampilkan atau sembunyikan kata sandi">
                                <svg id="eyeIconShow" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg id="eyeIconHide" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.5 10.7a3 3 0 004 4M6.7 6.9C4.2 8.5 2 12 2 12s3.5 7 10 7a9.7 9.7 0 004.8-1.3M9.9 4.2A9.8 9.8 0 0112 5c6.5 0 10 7 10 7a16.8 16.8 0 01-2.6 3.7" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label for="remember" class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-slate-300 text-primary focus:ring-primary/30">
                            <span class="text-xs font-medium text-slate-600">Ingat sesi saya</span>
                        </label>
                        <a href="{{ route('home') }}" class="text-xs font-semibold text-primary hover:text-primary-dark transition">
                            Beranda Portal
                        </a>
                    </div>

                    <button type="submit" id="loginSubmitBtn"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-primary hover:bg-primary-dark px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-primary/25 transition disabled:opacity-70 disabled:cursor-not-allowed">
                        <svg id="loginSpinner" class="hidden h-4 w-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <span id="loginBtnText">Masuk ke Sistem</span>
                    </button>
                </form>

                <!-- Info Akun Demo Biasa -->
                <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs text-slate-600 space-y-1">
                    <p class="font-bold text-slate-800">Akun Demo:</p>
                    <p><span class="font-semibold">Admin:</span> admin@gmail.com | password123</p>
                    <p><span class="font-semibold">Guru:</span> guru@gmail.com | password123</p>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-100 text-center text-xs text-slate-400">
                <p>© 2026 SDN 2 Kadipiro • Digital Kreatif UBSI</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const eyeShow = document.getElementById('eyeIconShow');
            const eyeHide = document.getElementById('eyeIconHide');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    eyeShow.classList.toggle('hidden', isPassword);
                    eyeHide.classList.toggle('hidden', !isPassword);
                });
            }

            const loginForm = document.getElementById('loginForm');
            const submitBtn = document.getElementById('loginSubmitBtn');
            const spinner = document.getElementById('loginSpinner');
            const btnText = document.getElementById('loginBtnText');

            if (loginForm && submitBtn) {
                loginForm.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    spinner.classList.remove('hidden');
                    btnText.textContent = 'Memproses...';
                });
            }
        });
    </script>
</body>
</html>