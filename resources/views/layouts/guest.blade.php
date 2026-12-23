<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Katalog Mobil') — RentCar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="flex min-h-full flex-col bg-[#f4f6fb] text-slate-800 antialiased">
    <!-- Top Navbar -->
    <header class="no-print sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('katalog') }}" class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 text-white shadow-md shadow-indigo-500/25">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17h.01M16 17h.01M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11M4 11h16a1 1 0 011 1v5a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H7v1a1 1 0 01-1 1H5a1 1 0 01-1-1v-5a1 1 0 011-1z" />
                    </svg>
                </div>
                <div class="leading-tight">
                    <span class="block text-base font-extrabold tracking-tight text-slate-900">RentCar</span>
                    <span class="hidden text-[10px] font-medium text-slate-500 sm:block">Sistem Rental Mobil</span>
                </div>
            </a>

            <nav class="hidden items-center gap-1 md:flex">
                <a href="{{ route('katalog') }}"
                   class="rounded-lg px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('katalog') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Katalog Mobil
                </a>
                @auth
                    @if (auth()->user()->isCustomer())
                        <a href="{{ route('customer.sewa.index') }}"
                           class="rounded-lg px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('customer.sewa.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Sewa Saya
                        </a>
                    @endif
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('dashboard') }}"
                           class="rounded-lg px-3.5 py-2 text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Dashboard Admin
                        </a>
                    @endif
                @endauth
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    <div class="hidden items-center gap-2 rounded-full border border-slate-200 bg-slate-50 py-1 pl-3 pr-2 sm:flex">
                        <span class="max-w-[140px] truncate text-xs font-semibold text-slate-700">{{ auth()->user()->name }}</span>
                        @if (auth()->user()->isAdmin())
                            <span class="rounded-full bg-indigo-600 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">Admin</span>
                        @else
                            <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-emerald-700">Customer</span>
                        @endif
                    </div>

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('dashboard') }}" class="rounded-xl bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700 md:hidden">Admin</a>
                    @else
                        <a href="{{ route('customer.sewa.index') }}" class="rounded-xl bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700 md:hidden">Sewa Saya</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-rose-50 hover:border-rose-200 hover:text-rose-700 sm:text-sm">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 sm:text-sm">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm shadow-indigo-500/20 transition hover:bg-indigo-700 sm:text-sm">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main -->
    <main class="flex-1">
        <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="no-print mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm" role="alert">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1 font-medium">{{ session('success') }}</div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div class="no-print mb-5 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-sm" role="alert">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1 font-medium">{{ session('error') }}</div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">&times;</button>
                </div>
            @endif

            @if (session('info'))
                <div class="no-print mb-5 flex items-start gap-3 rounded-2xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800 shadow-sm" role="alert">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1 font-medium">{{ session('info') }}</div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-sky-500 hover:text-sky-700">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="no-print mb-5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 shadow-sm" role="alert">
                    <p class="font-semibold">Mohon periksa kembali input Anda:</p>
                    <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-xs sm:text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="no-print mt-12 border-t border-slate-200/80 bg-slate-950 text-slate-400">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-8 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <div>
                <p class="text-base font-extrabold text-white">RentCar</p>
                <p class="mt-1 text-xs">Layanan sewa mobil mudah, transparan, dan terintegrasi langsung dengan database <code class="font-mono text-indigo-300">db_rental_mobil</code>.</p>
            </div>
            <div class="text-xs sm:text-right">
                <p>&copy; {{ date('Y') }} RentCar — Tugas Akhir Praktikum Basis Data</p>
                <p class="mt-1 text-slate-500">Laravel {{ app()->version() }} &bull; MariaDB / MySQL</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
