@extends('layouts.guest')

@section('title', 'Sewa Mobil Harian')

@section('content')
    <!-- Framed Photo Hero -->
    <section class="mx-auto max-w-7xl px-4 pt-5 sm:px-6 lg:px-8">
        <div class="relative flex min-h-[340px] flex-col justify-end overflow-hidden rounded-2xl bg-zinc-900 sm:min-h-[420px]">
            <img src="{{ asset('images/cars/hero-car.jpg') }}"
                 alt="Armada RentCar"
                 class="absolute inset-0 h-full w-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/35 to-black/15"></div>

            <div class="relative px-6 pb-16 pt-20 sm:px-10 sm:pb-20">
                <h1 class="max-w-2xl text-3xl font-bold tracking-tight text-white sm:text-5xl">
                    Sewa mobil harian, tanpa ribet.
                </h1>
                <p class="mt-3 max-w-xl text-sm text-zinc-200 sm:text-base">
                    Pilih kendaraan yang tersedia, atur tanggal sewa, dan langsung berangkat.
                </p>
            </div>
        </div>
    </section>

    <!-- Horizontal Pill Search Bar (Turo-inspired) -->
    <div class="relative z-20 mx-auto -mt-9 max-w-5xl px-4 sm:px-6">
        <form action="{{ route('katalog') }}" method="GET"
              class="flex flex-col divide-y divide-zinc-200 rounded-2xl border border-zinc-200 bg-white p-2 shadow-[0_10px_35px_rgba(0,0,0,0.08)] lg:flex-row lg:items-center lg:divide-x lg:divide-y-0 lg:rounded-full">
            @if ($kategori !== '')
                <input type="hidden" name="kategori" value="{{ $kategori }}">
            @endif
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif

            <div class="flex-1 px-4 py-2.5 lg:py-1.5">
                <label for="search-q" class="block text-[11px] font-semibold text-zinc-500">Cari mobil</label>
                <input type="text" id="search-q" name="q" value="{{ $q }}"
                       placeholder="Avanza, Brio, Xpander..."
                       class="mt-0.5 w-full bg-transparent text-sm font-medium text-zinc-900 placeholder-zinc-400 focus:outline-none">
            </div>

            <div class="px-4 py-2.5 lg:w-44 lg:py-1.5">
                <label for="search-mulai" class="block text-[11px] font-semibold text-zinc-500">Mulai sewa</label>
                <input type="date" id="search-mulai" name="tgl_sewa" value="{{ $tglSewa }}"
                       class="mt-0.5 w-full bg-transparent text-sm font-medium text-zinc-900 focus:outline-none">
            </div>

            <div class="px-4 py-2.5 lg:w-44 lg:py-1.5">
                <label for="search-kembali" class="block text-[11px] font-semibold text-zinc-500">Selesai</label>
                <input type="date" id="search-kembali" name="tgl_kembali" value="{{ $tglKembali }}"
                       class="mt-0.5 w-full bg-transparent text-sm font-medium text-zinc-900 focus:outline-none">
            </div>

            <div class="p-2 lg:pl-3 lg:pr-1">
                <button type="submit" class="w-full rounded-xl bg-zinc-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-zinc-800 lg:w-auto lg:rounded-full">
                    Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Category Tabs & Car Grid -->
    <section id="armada" class="mx-auto max-w-7xl px-4 pb-8 pt-12 sm:px-6 lg:px-8">
        @php
            $baseQuery = array_filter([
                'q' => $q,
                'tgl_sewa' => $tglSewa,
                'tgl_kembali' => $tglKembali,
            ]);
            $tabs = [
                '' => 'Semua',
                'mpv' => 'MPV',
                'city' => 'City Car',
                'suv' => 'SUV',
            ];
            $dateParams = array_filter([
                'tgl_sewa' => $tglSewa,
                'tgl_kembali' => $tglKembali,
            ]);
        @endphp

        <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('katalog', array_filter(array_merge($baseQuery, ['kategori' => $key, 'status' => $status]))) }}"
                       class="rounded-full px-4 py-1.5 text-sm font-medium transition {{ $kategori === $key ? 'bg-zinc-900 text-white' : 'border border-zinc-200 bg-white text-zinc-700 hover:border-zinc-400' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-4 text-sm">
                <a href="{{ route('katalog', array_filter(array_merge($baseQuery, ['kategori' => $kategori, 'status' => $status === 'Tersedia' ? '' : 'Tersedia']))) }}"
                   class="inline-flex items-center gap-2 font-medium {{ $status === 'Tersedia' ? 'text-zinc-900' : 'text-zinc-500 hover:text-zinc-900' }}">
                    <span class="h-2 w-2 rounded-full {{ $status === 'Tersedia' ? 'bg-emerald-500' : 'bg-zinc-300' }}"></span>
                    Hanya yang tersedia
                </a>
                <span class="text-zinc-300">|</span>
                <span class="text-zinc-500">{{ $mobil->count() }} mobil</span>
                @if ($q !== '' || $status !== '' || $kategori !== '' || $tglSewa !== '' || $tglKembali !== '')
                    <a href="{{ route('katalog') }}" class="font-medium text-zinc-900 underline underline-offset-4 hover:text-zinc-600">Reset</a>
                @endif
            </div>
        </div>

        @if ($mobil->isEmpty())
            <div class="rounded-2xl border border-dashed border-zinc-300 bg-zinc-50 p-14 text-center">
                <p class="text-base font-semibold text-zinc-900">Belum ada mobil yang cocok dengan filter ini.</p>
                <p class="mt-1 text-sm text-zinc-500">Coba pilih kategori lain atau tampilkan semua kendaraan.</p>
                <a href="{{ route('katalog') }}" class="mt-5 inline-flex rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800">
                    Lihat semua mobil
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($mobil as $car)
                    <article class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-zinc-200 bg-white transition hover:border-zinc-300 hover:shadow-md">
                        <!-- Clean Photo Header -->
                        <div class="relative aspect-[16/10] overflow-hidden bg-zinc-100">
                            <img src="{{ $car->image_url }}"
                                 alt="{{ $car->merk }} {{ $car->model }}"
                                 loading="lazy"
                                 class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                            <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-2.5 py-1 text-xs font-medium text-zinc-800 shadow-sm backdrop-blur">
                                <span class="h-1.5 w-1.5 rounded-full {{ $car->status === 'Tersedia' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                {{ $car->status }}
                            </span>
                        </div>

                        <!-- Card Content -->
                        <div class="flex flex-1 flex-col justify-between p-4">
                            <div>
                                <div class="flex items-baseline justify-between gap-2">
                                    <h2 class="text-base font-semibold text-zinc-900">
                                        {{ $car->merk }} {{ $car->model }}
                                    </h2>
                                    <span class="text-sm tabular-nums text-zinc-500">{{ $car->tahun }}</span>
                                </div>
                                <p class="mt-1 text-xs text-zinc-500">
                                    {{ $car->category_label }} &middot; {{ $car->seats_label }} &middot; <span class="font-mono">{{ $car->plat_nomor }}</span>
                                </p>
                            </div>

                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-zinc-100 pt-3.5">
                                <p class="tabular-nums">
                                    <span class="text-base font-bold text-zinc-900">Rp {{ number_format($car->harga_sewa, 0, ',', '.') }}</span>
                                    <span class="text-xs text-zinc-500">/ hari</span>
                                </p>

                                @if ($car->status === 'Tersedia')
                                    @auth
                                        @if (auth()->user()->isAdmin())
                                            <a href="{{ route('transaksi-sewa.create', array_merge(['mobil_id' => $car->mobil_id], $dateParams)) }}"
                                               class="rounded-lg bg-zinc-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-zinc-800">
                                                Kelola
                                            </a>
                                        @else
                                            <a href="{{ route('customer.sewa.create', array_merge(['mobil_id' => $car->mobil_id], $dateParams)) }}"
                                               class="rounded-lg bg-zinc-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-zinc-800">
                                                Sewa
                                            </a>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}"
                                           class="rounded-lg bg-zinc-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-zinc-800">
                                            Sewa
                                        </a>
                                    @endauth
                                @else
                                    <span class="text-xs font-medium text-zinc-400">Sedang disewa</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <!-- Quiet 3-Column Info Row -->
        <div class="mt-16 grid grid-cols-1 gap-8 border-t border-zinc-200 pt-10 md:grid-cols-3">
            <div>
                <h3 class="text-sm font-semibold text-zinc-900">Tarif transparan per hari</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-zinc-500">Harga sewa tertera jelas di setiap unit dan dihitung otomatis sesuai lama penyewaan.</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-zinc-900">Ketersediaan real-time</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-zinc-500">Unit yang sedang dipakai langsung ditandai agar tidak terjadi jadwal bentrok.</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-zinc-900">Bukti transaksi siap cetak</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-zinc-500">Setiap pemesanan tersimpan rapi di akunmu dan dapat dicetak sebagai nota resmi.</p>
            </div>
        </div>
    </section>
@endsection
