<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sewa Mobil') — RentCar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="flex min-h-full flex-col bg-white text-zinc-900 antialiased">
    <!-- Top Navbar -->
    <header class="no-print sticky top-0 z-30 border-b border-zinc-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-8">
                <a href="{{ route('katalog') }}" class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-zinc-900 text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17h.01M16 17h.01M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11M4 11h16a1 1 0 011 1v5a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H7v1a1 1 0 01-1 1H5a1 1 0 01-1-1v-5a1 1 0 011-1z" />
                        </svg>
                    </span>
                    <span class="text-base font-bold tracking-tight text-zinc-900">RentCar</span>
                </a>

                <nav class="hidden items-center gap-6 md:flex">
                    <a href="{{ route('katalog') }}"
                       class="text-sm transition {{ request()->routeIs('katalog') ? 'font-semibold text-zinc-900' : 'font-medium text-zinc-500 hover:text-zinc-900' }}">
                        Katalog
                    </a>
                    @auth
                        @if (auth()->user()->isCustomer())
                            <a href="{{ route('customer.sewa.index') }}"
                               class="text-sm transition {{ request()->routeIs('customer.sewa.*') ? 'font-semibold text-zinc-900' : 'font-medium text-zinc-500 hover:text-zinc-900' }}">
                                Sewa Saya
                            </a>
                        @endif
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('dashboard') }}"
                               class="text-sm transition {{ request()->routeIs('dashboard') ? 'font-semibold text-zinc-900' : 'font-medium text-zinc-500 hover:text-zinc-900' }}">
                                Dashboard
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    <span class="hidden max-w-[160px] truncate text-sm font-medium text-zinc-700 sm:inline">
                        {{ auth()->user()->name }}
                    </span>
                    <span class="hidden rounded-md border border-zinc-200 px-2 py-0.5 text-[11px] font-medium text-zinc-600 sm:inline">
                        {{ auth()->user()->isAdmin() ? 'Admin' : 'Customer' }}
                    </span>

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('dashboard') }}" class="rounded-lg bg-zinc-900 px-3 py-1.5 text-xs font-medium text-white md:hidden">Dashboard</a>
                    @else
                        <a href="{{ route('customer.sewa.index') }}" class="rounded-lg bg-zinc-900 px-3 py-1.5 text-xs font-medium text-white md:hidden">Sewa Saya</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-lg border border-zinc-200 bg-white px-3.5 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50 hover:text-zinc-900">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3.5 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 hover:text-zinc-900">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-zinc-800">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main -->
    <main class="flex-1">
        @if (session('success') || session('error') || session('info') || $errors->any())
            <div class="no-print mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-3 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="alert">
                        <div class="flex-1 font-medium">{{ session('success') }}</div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-3 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900" role="alert">
                        <div class="flex-1 font-medium">{{ session('error') }}</div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900">&times;</button>
                    </div>
                @endif

                @if (session('info'))
                    <div class="mb-3 flex items-start gap-3 rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm text-zinc-800" role="alert">
                        <div class="flex-1 font-medium">{{ session('info') }}</div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-zinc-500 hover:text-zinc-800">&times;</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900" role="alert">
                        <p class="font-semibold">Periksa kembali data yang dimasukkan:</p>
                        <ul class="mt-1 list-inside list-disc space-y-0.5 text-xs sm:text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Quiet Light Footer -->
    <footer class="no-print mt-16 border-t border-zinc-200 bg-zinc-50">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-8 text-sm text-zinc-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <div class="flex items-center gap-2">
                <span class="font-semibold text-zinc-900">RentCar</span>
                <span>&bull;</span>
                <span>Rental mobil harian yang rapi dan transparan.</span>
            </div>
            <p class="text-xs text-zinc-400">&copy; {{ date('Y') }} RentCar &bull; Cimahi &amp; Bandung</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
