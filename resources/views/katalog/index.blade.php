@extends('layouts.guest')

@section('title', 'Katalog Mobil')

@section('content')
    <!-- Hero Section -->
    <section class="mx-auto max-w-7xl px-4 pb-8 pt-6 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900 px-6 py-10 text-white shadow-xl sm:px-10 sm:py-12">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-200 ring-1 ring-white/15">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Status armada real-time dari db_rental_mobil
                    </span>
                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                        Sewa mobil nyaman, harga transparan.
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300 sm:text-base">
                        Pilih unit kendaraan yang tersedia, hitung otomatis biaya sewa lewat MariaDB Function <code class="rounded bg-white/10 px-1.5 py-0.5 font-mono text-xs text-indigo-200">HitungBiayaSewa()</code>, dan kelola riwayat perjalananmu dalam satu tempat.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        @auth
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('dashboard') }}" class="rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-slate-900 shadow-sm transition hover:bg-indigo-50">
                                    Buka Dashboard Admin
                                </a>
                            @else
                                <a href="{{ route('customer.sewa.create') }}" class="rounded-xl bg-indigo-500 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-400">
                                    Sewa Mobil Sekarang
                                </a>
                                <a href="{{ route('customer.sewa.index') }}" class="rounded-xl border border-white/25 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                                    Lihat Sewa Saya
                                </a>
                            @endif
                        @else
                            <a href="{{ route('register') }}" class="rounded-xl bg-indigo-500 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-400">
                                Daftar &amp; Mulai Sewa
                            </a>
                            <a href="{{ route('login') }}" class="rounded-xl border border-white/25 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                                Sudah Punya Akun? Masuk
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Summary Pills -->
                <div class="grid grid-cols-3 gap-3 sm:min-w-[320px]">
                    <div class="rounded-2xl bg-white/10 p-4 text-center ring-1 ring-white/15 backdrop-blur">
                        <p class="text-2xl font-extrabold tabular-nums">{{ $totalMobil }}</p>
                        <p class="mt-1 text-[11px] font-medium text-slate-300">Total Armada</p>
                    </div>
                    <div class="rounded-2xl bg-emerald-500/20 p-4 text-center ring-1 ring-emerald-400/30 backdrop-blur">
                        <p class="text-2xl font-extrabold tabular-nums text-emerald-300">{{ $mobilTersedia }}</p>
                        <p class="mt-1 text-[11px] font-medium text-emerald-100">Siap Disewa</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-4 text-center ring-1 ring-white/15 backdrop-blur">
                        <p class="text-lg font-extrabold tabular-nums text-indigo-200">{{ $hargaTermurah > 0 ? number_format($hargaTermurah / 1000, 0, ',', '.') . 'K' : '-' }}</p>
                        <p class="mt-1 text-[11px] font-medium text-slate-300">Mulai / Hari</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter & Grid Armada -->
    <section class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Daftar Armada Mobil</h2>
                <p class="text-xs text-slate-500">Menampilkan {{ $mobil->count() }} kendaraan</p>
            </div>

            <form action="{{ route('katalog') }}" method="GET" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari merk, model, plat..."
                       class="min-w-[180px] flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                <select name="status" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:border-indigo-500 focus:bg-white focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="Tersedia" @selected($status === 'Tersedia')>Tersedia</option>
                    <option value="Disewa" @selected($status === 'Disewa')>Disewa</option>
                </select>
                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Cari</button>
                @if ($q !== '' || $status !== '')
                    <a href="{{ route('katalog') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
                @endif
            </form>
        </div>

        @if ($mobil->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <p class="text-sm font-semibold text-slate-700">Tidak ada mobil yang cocok dengan pencarian Anda.</p>
                <a href="{{ route('katalog') }}" class="mt-2 inline-block text-sm font-semibold text-indigo-600 hover:underline">Tampilkan semua armada</a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($mobil as $car)
                    <div class="flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
                        <!-- Visual Header -->
                        <div class="relative flex h-36 items-center justify-center bg-gradient-to-br {{ $car->status === 'Tersedia' ? 'from-indigo-50 via-blue-50 to-slate-100' : 'from-amber-50 via-orange-50 to-slate-100' }}">
                            <svg class="h-20 w-20 {{ $car->status === 'Tersedia' ? 'text-indigo-500/80' : 'text-amber-500/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.3" d="M8 17h.01M16 17h.01M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11M4 11h16a1 1 0 011 1v5a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H7v1a1 1 0 01-1 1H5a1 1 0 01-1-1v-5a1 1 0 011-1z" />
                            </svg>
                            <span class="absolute right-3 top-3 inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold shadow-sm {{ $car->status === 'Tersedia' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-amber-50 text-amber-700 ring-1 ring-amber-200' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $car->status === 'Tersedia' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                {{ $car->status }}
                            </span>
                            <span class="absolute left-3 top-3 rounded-lg bg-white/90 px-2 py-0.5 font-mono text-[11px] font-bold text-slate-700 shadow-sm">
                                {{ $car->plat_nomor }}
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="text-lg font-extrabold text-slate-900">{{ $car->merk }} {{ $car->model }}</h3>
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold tabular-nums text-slate-600">{{ $car->tahun }}</span>
                                </div>
                                <p class="mt-2 text-xl font-extrabold tabular-nums text-indigo-700">
                                    Rp {{ number_format($car->harga_sewa, 0, ',', '.') }}
                                    <span class="text-xs font-medium text-slate-500">/ hari</span>
                                </p>
                            </div>

                            <div class="mt-5">
                                @if ($car->status === 'Tersedia')
                                    @auth
                                        @if (auth()->user()->isAdmin())
                                            <a href="{{ route('transaksi-sewa.create', ['mobil_id' => $car->mobil_id]) }}"
                                               class="block w-full rounded-xl bg-indigo-600 py-2.5 text-center text-sm font-bold text-white transition hover:bg-indigo-700">
                                                Buat Transaksi (Admin)
                                            </a>
                                        @else
                                            <a href="{{ route('customer.sewa.create', ['mobil_id' => $car->mobil_id]) }}"
                                               class="block w-full rounded-xl bg-indigo-600 py-2.5 text-center text-sm font-bold text-white transition hover:bg-indigo-700">
                                                Sewa Sekarang
                                            </a>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}"
                                           class="block w-full rounded-xl bg-indigo-600 py-2.5 text-center text-sm font-bold text-white transition hover:bg-indigo-700">
                                            Masuk untuk Sewa
                                        </a>
                                    @endauth
                                @else
                                    <button type="button" disabled
                                            class="block w-full cursor-not-allowed rounded-xl bg-slate-100 py-2.5 text-center text-sm font-semibold text-slate-400">
                                        Sedang Disewa
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
