@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan operasional rental mobil & rekap basis data')

@section('content')
    <!-- 4 Kartu Statistik Utama -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('pelanggan.index') }}" class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pelanggan</p>
                    <p class="mt-2 text-3xl font-extrabold tabular-nums text-slate-900">{{ number_format($totalPelanggan, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-500">Pelanggan terdaftar</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 transition group-hover:bg-indigo-600 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
        </a>

        <a href="{{ route('mobil.index') }}" class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Mobil</p>
                    <p class="mt-2 text-3xl font-extrabold tabular-nums text-slate-900">{{ number_format($totalMobil, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-500">
                        <span class="font-semibold text-emerald-600">{{ $mobilTersedia }} Tersedia</span> &bull;
                        <span class="font-semibold text-amber-600">{{ $mobilDisewa }} Disewa</span>
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-600 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 17h.01M16 17h.01M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11M4 11h16a1 1 0 011 1v5a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H7v1a1 1 0 01-1 1H5a1 1 0 01-1-1v-5a1 1 0 011-1z" />
                    </svg>
                </div>
            </div>
        </a>

        <a href="{{ route('petugas.index') }}" class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Petugas</p>
                    <p class="mt-2 text-3xl font-extrabold tabular-nums text-slate-900">{{ number_format($totalPetugas, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-500">Admin & operator aktif</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-600 transition group-hover:bg-sky-600 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0" />
                    </svg>
                </div>
            </div>
        </a>

        <a href="{{ route('transaksi-sewa.index') }}" class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-amber-200 hover:shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Transaksi</p>
                    <p class="mt-2 text-3xl font-extrabold tabular-nums text-slate-900">{{ number_format($totalTransaksi, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-500">Riwayat sewa tercatat</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 transition group-hover:bg-amber-500 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
            </div>
        </a>
    </div>

    <!-- Ringkasan Pendapatan (SUM & AVG) -->
    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="rounded-2xl bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 p-6 text-white shadow-sm lg:col-span-2">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-2.5 py-1 text-[11px] font-semibold text-indigo-200">
                        SUM(total_bayar)
                    </span>
                    <p class="mt-3 text-sm font-medium text-slate-300">Total Pendapatan Rental</p>
                    <p class="mt-1 text-3xl font-extrabold tabular-nums tracking-tight sm:text-4xl">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </p>
                </div>
                <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15 sm:min-w-[220px]">
                    <span class="inline-flex items-center rounded-full bg-indigo-500/30 px-2 py-0.5 text-[10px] font-semibold text-indigo-100">
                        AVG(total_bayar)
                    </span>
                    <p class="mt-2 text-xs text-slate-300">Rata-rata per Transaksi</p>
                    <p class="mt-0.5 text-xl font-bold tabular-nums text-white">
                        Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Komposisi Status Armada -->
        <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Status Armada Saat Ini</h2>
                <p class="mt-0.5 text-xs text-slate-500">Diperbarui otomatis oleh Trigger MariaDB</p>

                @php
                    $persenTersedia = $totalMobil > 0 ? round(($mobilTersedia / $totalMobil) * 100) : 0;
                    $persenDisewa = $totalMobil > 0 ? 100 - $persenTersedia : 0;
                @endphp

                <div class="mt-5 flex h-3 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="bg-emerald-500 transition-all" style="width: {{ $persenTersedia }}%"></div>
                    <div class="bg-amber-400 transition-all" style="width: {{ $persenDisewa }}%"></div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-xl bg-emerald-50 px-3 py-2.5">
                        <p class="text-[11px] font-semibold text-emerald-700">Tersedia</p>
                        <p class="text-lg font-extrabold tabular-nums text-emerald-800">{{ $mobilTersedia }} <span class="text-xs font-medium">({{ $persenTersedia }}%)</span></p>
                    </div>
                    <div class="rounded-xl bg-amber-50 px-3 py-2.5">
                        <p class="text-[11px] font-semibold text-amber-700">Disewa</p>
                        <p class="text-lg font-extrabold tabular-nums text-amber-800">{{ $mobilDisewa }} <span class="text-xs font-medium">({{ $persenDisewa }}%)</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Transaksi (INNER JOIN 4 Tabel) -->
    <div class="mt-6 rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Riwayat Transaksi Terbaru</h2>
                <p class="text-xs text-slate-500">Hasil <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-[11px]">INNER JOIN</code> 4 tabel: transaksi_sewa, pelanggan, mobil, dan petugas</p>
            </div>
            <a href="{{ route('transaksi-sewa.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-700">
                Lihat semua transaksi &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Pelanggan</th>
                        <th class="px-6 py-3">Mobil</th>
                        <th class="px-6 py-3">Petugas</th>
                        <th class="px-6 py-3">Periode Sewa</th>
                        <th class="px-6 py-3 text-center">Durasi</th>
                        <th class="px-6 py-3 text-right">Total Bayar</th>
                        <th class="px-6 py-3 text-center">Status Mobil</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transaksiTerbaru as $row)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs font-bold text-slate-500">#{{ $row->sewa_id }}</td>
                            <td class="px-6 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $row->nama_pelanggan }}</p>
                                <p class="text-xs text-slate-500">{{ $row->hp_pelanggan }}</p>
                            </td>
                            <td class="px-6 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $row->merk }} {{ $row->model }}</p>
                                <p class="font-mono text-xs text-slate-500">{{ $row->plat_nomor }}</p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-slate-700">{{ $row->nama_petugas }}</td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-xs text-slate-600">
                                {{ \Carbon\Carbon::parse($row->tgl_sewa)->format('d/m/Y') }}
                                <span class="text-slate-400">&rarr;</span>
                                {{ \Carbon\Carbon::parse($row->tgl_kembali)->format('d/m/Y') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-center font-semibold tabular-nums text-slate-700">
                                {{ $row->lama_sewa }} hari
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-right font-bold tabular-nums text-slate-900">
                                Rp {{ number_format($row->total_bayar, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-center">
                                @if ($row->status_mobil === 'Tersedia')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Tersedia
                                    </span>
                                @else
                                    <div class="inline-flex flex-col items-center gap-1">
                                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Disewa
                                        </span>
                                        @if (($latestSewaByMobil[$row->mobil_id] ?? null) == $row->sewa_id)
                                            <form action="{{ route('transaksi-sewa.selesai', $row->sewa_id) }}" method="POST" onsubmit="return confirm('Tandai transaksi #{{ $row->sewa_id }} selesai dan kembalikan mobil menjadi Tersedia?')">
                                                @csrf
                                                <button type="submit" class="text-[11px] font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">Tandai Selesai</button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-sm text-slate-500">
                                Belum ada transaksi sewa tercatat.
                                <a href="{{ route('transaksi-sewa.create') }}" class="font-semibold text-indigo-600 hover:underline">Buat transaksi pertama</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Blok Mobil yang Belum Pernah Disewa (LEFT JOIN) -->
    <div class="mt-6 rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-2 border-b border-slate-100 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Mobil yang Belum Pernah Disewa</h2>
                <p class="text-xs text-slate-500">Hasil <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-[11px]">LEFT JOIN mobil ... WHERE transaksi_sewa.sewa_id IS NULL</code></p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                {{ $mobilBelumPernahDisewa->count() }} unit
            </span>
        </div>

        <div class="p-6">
            @if ($mobilBelumPernahDisewa->isEmpty())
                <div class="rounded-xl border border-dashed border-emerald-200 bg-emerald-50/60 p-6 text-center text-sm text-emerald-700">
                    Semua mobil yang terdaftar sudah pernah memiliki riwayat transaksi sewa.
                </div>
            @else
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($mobilBelumPernahDisewa as $car)
                        <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-slate-50/60 p-4 transition hover:border-indigo-200 hover:bg-white">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $car->merk }} {{ $car->model }}</p>
                                    <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $car->plat_nomor }} &bull; {{ $car->tahun }}</p>
                                </div>
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $car->status === 'Tersedia' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $car->status }}
                                </span>
                            </div>
                            <div class="mt-4 flex items-center justify-between border-t border-slate-200/70 pt-3">
                                <span class="text-sm font-bold tabular-nums text-indigo-700">
                                    Rp {{ number_format($car->harga_sewa, 0, ',', '.') }}<span class="text-xs font-normal text-slate-500">/hari</span>
                                </span>
                                <a href="{{ route('transaksi-sewa.create', ['mobil_id' => $car->mobil_id]) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                    Sewakan &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
