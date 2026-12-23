@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data rental mobil & rekap basis data')

@section('content')
    <!-- 4 Kartu Statistik Utama -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('pelanggan.index') }}" class="rounded-xl border border-zinc-200 bg-white p-5 transition hover:border-zinc-400">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-zinc-500">Total Pelanggan</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums text-zinc-900">{{ number_format($totalPelanggan, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-zinc-500">Pelanggan terdaftar</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-zinc-100 text-zinc-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
        </a>

        <a href="{{ route('mobil.index') }}" class="rounded-xl border border-zinc-200 bg-white p-5 transition hover:border-zinc-400">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-zinc-500">Total Mobil</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums text-zinc-900">{{ number_format($totalMobil, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-zinc-500">
                        {{ $mobilTersedia }} Tersedia &middot; {{ $mobilDisewa }} Disewa
                    </p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-zinc-100 text-zinc-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 17h.01M16 17h.01M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11M4 11h16a1 1 0 011 1v5a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H7v1a1 1 0 01-1 1H5a1 1 0 01-1-1v-5a1 1 0 011-1z" />
                    </svg>
                </div>
            </div>
        </a>

        <a href="{{ route('petugas.index') }}" class="rounded-xl border border-zinc-200 bg-white p-5 transition hover:border-zinc-400">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-zinc-500">Total Petugas</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums text-zinc-900">{{ number_format($totalPetugas, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-zinc-500">Admin &amp; operator aktif</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-zinc-100 text-zinc-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0" />
                    </svg>
                </div>
            </div>
        </a>

        <a href="{{ route('transaksi-sewa.index') }}" class="rounded-xl border border-zinc-200 bg-white p-5 transition hover:border-zinc-400">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-zinc-500">Total Transaksi</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums text-zinc-900">{{ number_format($totalTransaksi, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-zinc-500">Riwayat sewa tercatat</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-zinc-100 text-zinc-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
            </div>
        </a>
    </div>

    <!-- Ringkasan Pendapatan (SUM & AVG) -->
    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="rounded-xl bg-zinc-900 p-6 text-white lg:col-span-2">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="font-mono text-xs text-zinc-400">SUM(total_bayar)</span>
                    <p class="mt-2 text-sm text-zinc-300">Total Pendapatan Rental</p>
                    <p class="mt-1 text-3xl font-bold tabular-nums tracking-tight sm:text-4xl">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </p>
                </div>
                <div class="rounded-xl border border-zinc-700 bg-zinc-800/70 p-4 sm:min-w-[210px]">
                    <span class="font-mono text-[11px] text-zinc-400">AVG(total_bayar)</span>
                    <p class="mt-1.5 text-xs text-zinc-300">Rata-rata per Transaksi</p>
                    <p class="mt-0.5 text-xl font-bold tabular-nums text-white">
                        Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Komposisi Status Armada -->
        <div class="flex flex-col justify-between rounded-xl border border-zinc-200 bg-white p-6">
            <div>
                <h2 class="text-sm font-semibold text-zinc-900">Status Armada</h2>
                <p class="mt-0.5 text-xs text-zinc-500">Diperbarui otomatis oleh Trigger DB</p>

                @php
                    $persenTersedia = $totalMobil > 0 ? round(($mobilTersedia / $totalMobil) * 100) : 0;
                    $persenDisewa = $totalMobil > 0 ? 100 - $persenTersedia : 0;
                @endphp

                <div class="mt-5 flex h-2.5 w-full overflow-hidden rounded-full bg-zinc-100">
                    <div class="bg-zinc-900 transition-all" style="width: {{ $persenTersedia }}%"></div>
                    <div class="bg-zinc-300 transition-all" style="width: {{ $persenDisewa }}%"></div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-lg bg-zinc-50 px-3 py-2.5">
                        <p class="text-[11px] font-medium text-zinc-500">Tersedia</p>
                        <p class="text-lg font-bold tabular-nums text-zinc-900">{{ $mobilTersedia }} <span class="text-xs font-normal text-zinc-500">({{ $persenTersedia }}%)</span></p>
                    </div>
                    <div class="rounded-lg bg-zinc-50 px-3 py-2.5">
                        <p class="text-[11px] font-medium text-zinc-500">Disewa</p>
                        <p class="text-lg font-bold tabular-nums text-zinc-900">{{ $mobilDisewa }} <span class="text-xs font-normal text-zinc-500">({{ $persenDisewa }}%)</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Transaksi (INNER JOIN 4 Tabel) -->
    <div class="mt-6 rounded-xl border border-zinc-200 bg-white">
        <div class="flex flex-col gap-3 border-b border-zinc-200 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-semibold text-zinc-900">Riwayat Transaksi Terbaru</h2>
                <p class="text-xs text-zinc-500">Hasil <code class="font-mono text-[11px]">INNER JOIN</code> 4 tabel: transaksi_sewa, pelanggan, mobil, dan petugas</p>
            </div>
            <a href="{{ route('transaksi-sewa.index') }}" class="text-xs font-semibold text-zinc-900 underline underline-offset-4 hover:text-zinc-600">
                Lihat semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-left text-sm">
                <thead class="bg-zinc-50 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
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
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($transaksiTerbaru as $row)
                        <tr class="transition hover:bg-zinc-50/70">
                            <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs text-zinc-500">#{{ $row->sewa_id }}</td>
                            <td class="px-6 py-3.5">
                                <p class="font-medium text-zinc-900">{{ $row->nama_pelanggan }}</p>
                                <p class="text-xs text-zinc-500">{{ $row->hp_pelanggan }}</p>
                            </td>
                            <td class="px-6 py-3.5">
                                <p class="font-medium text-zinc-900">{{ $row->merk }} {{ $row->model }}</p>
                                <p class="font-mono text-xs text-zinc-500">{{ $row->plat_nomor }}</p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-zinc-700">{{ $row->nama_petugas }}</td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-xs text-zinc-600">
                                {{ \Carbon\Carbon::parse($row->tgl_sewa)->format('d/m/Y') }} &ndash; {{ \Carbon\Carbon::parse($row->tgl_kembali)->format('d/m/Y') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-center font-medium tabular-nums text-zinc-700">
                                {{ $row->lama_sewa }} hari
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-right font-semibold tabular-nums text-zinc-900">
                                Rp {{ number_format($row->total_bayar, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-center">
                                @if ($row->status_mobil === 'Tersedia')
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 text-xs font-medium text-zinc-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Tersedia
                                    </span>
                                @else
                                    <div class="inline-flex flex-col items-center gap-1">
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 text-xs font-medium text-zinc-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Disewa
                                        </span>
                                        @if (($latestSewaByMobil[$row->mobil_id] ?? null) == $row->sewa_id)
                                            <form action="{{ route('transaksi-sewa.selesai', $row->sewa_id) }}" method="POST" onsubmit="return confirm('Tandai transaksi #{{ $row->sewa_id }} selesai dan kembalikan mobil menjadi Tersedia?')">
                                                @csrf
                                                <button type="submit" class="text-[11px] font-medium text-zinc-900 underline underline-offset-2 hover:text-zinc-600">Tandai Selesai</button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-sm text-zinc-500">
                                Belum ada transaksi sewa tercatat.
                                <a href="{{ route('transaksi-sewa.create') }}" class="font-semibold text-zinc-900 underline">Buat transaksi pertama</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Blok Mobil yang Belum Pernah Disewa (LEFT JOIN) -->
    <div class="mt-6 rounded-xl border border-zinc-200 bg-white">
        <div class="flex flex-col gap-2 border-b border-zinc-200 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-semibold text-zinc-900">Mobil yang Belum Pernah Disewa</h2>
                <p class="text-xs text-zinc-500">Hasil <code class="font-mono text-[11px]">LEFT JOIN mobil ... WHERE transaksi_sewa.sewa_id IS NULL</code></p>
            </div>
            <span class="text-xs font-medium text-zinc-500">{{ $mobilBelumPernahDisewa->count() }} unit</span>
        </div>

        <div class="p-6">
            @if ($mobilBelumPernahDisewa->isEmpty())
                <p class="rounded-lg border border-dashed border-zinc-200 bg-zinc-50 p-6 text-center text-sm text-zinc-600">
                    Semua mobil yang terdaftar sudah pernah memiliki riwayat transaksi sewa.
                </p>
            @else
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($mobilBelumPernahDisewa as $car)
                        <div class="flex flex-col justify-between rounded-xl border border-zinc-200 bg-zinc-50/50 p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="font-semibold text-zinc-900">{{ $car->merk }} {{ $car->model }}</p>
                                    <p class="mt-0.5 font-mono text-xs text-zinc-500">{{ $car->plat_nomor }} &middot; {{ $car->tahun }}</p>
                                </div>
                                <span class="inline-flex items-center gap-1 rounded-full border border-zinc-200 bg-white px-2 py-0.5 text-[11px] font-medium text-zinc-700">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $car->status === 'Tersedia' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                    {{ $car->status }}
                                </span>
                            </div>
                            <div class="mt-4 flex items-center justify-between border-t border-zinc-200/70 pt-3">
                                <span class="text-sm font-semibold tabular-nums text-zinc-900">
                                    Rp {{ number_format($car->harga_sewa, 0, ',', '.') }}<span class="text-xs font-normal text-zinc-500">/hari</span>
                                </span>
                                <a href="{{ route('transaksi-sewa.create', ['mobil_id' => $car->mobil_id]) }}" class="text-xs font-semibold text-zinc-900 underline underline-offset-4 hover:text-zinc-600">
                                    Sewakan
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
