@extends('layouts.guest')

@section('title', 'Sewa Saya')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-4 border-b border-zinc-200 pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900 sm:text-3xl">Sewa Saya</h1>
                <p class="mt-1 text-sm text-zinc-500">Halo, {{ auth()->user()->name }}. Kelola dan pantau riwayat penyewaan Anda.</p>
            </div>
            <a href="{{ route('customer.sewa.create') }}" class="inline-flex w-fit items-center gap-2 rounded-lg bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Sewa Mobil Baru
            </a>
        </div>

        <!-- Ringkasan Customer -->
        <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium text-zinc-500">Total Sewa</p>
                <p class="mt-1.5 text-2xl font-bold tabular-nums text-zinc-900">{{ $totalSewa }}</p>
            </div>
            <div class="rounded-xl border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium text-zinc-500">Sedang Disewa</p>
                <p class="mt-1.5 text-2xl font-bold tabular-nums text-zinc-900">{{ $sedangBerjalan }}</p>
            </div>
            <div class="rounded-xl border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium text-zinc-500">Total Pengeluaran</p>
                <p class="mt-1.5 text-2xl font-bold tabular-nums text-zinc-900">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
            </div>
        </div>

        @if ($transaksi->isEmpty())
            <div class="rounded-2xl border border-dashed border-zinc-300 bg-zinc-50 p-12 text-center">
                <h2 class="text-base font-semibold text-zinc-900">Belum ada riwayat sewa</h2>
                <p class="mt-1 text-sm text-zinc-500">Pilih mobil yang tersedia dari katalog untuk membuat pemesanan pertama.</p>
                <a href="{{ route('katalog') }}" class="mt-5 inline-flex rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800">
                    Buka Katalog
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                @foreach ($transaksi as $row)
                    @php
                        $isAktif = $row->status_mobil === 'Disewa' && (($latestSewaByMobil[$row->mobil_id] ?? null) == $row->sewa_id);
                        $carImg = \App\Models\Mobil::resolveImageUrl($row->merk, $row->model, $row->mobil_id);
                    @endphp
                    <div class="flex flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white transition hover:border-zinc-300 hover:shadow-sm sm:flex-row">
                        <div class="relative aspect-[16/10] shrink-0 overflow-hidden bg-zinc-100 sm:aspect-auto sm:w-48">
                            <img src="{{ $carImg }}" alt="{{ $row->merk }} {{ $row->model }}" class="h-full w-full object-cover">
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <p class="font-mono text-xs text-zinc-500">#{{ str_pad($row->sewa_id, 4, '0', STR_PAD_LEFT) }}</p>
                                        <h3 class="text-base font-semibold text-zinc-900">{{ $row->merk }} {{ $row->model }} ({{ $row->tahun }})</h3>
                                    </div>
                                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 text-xs font-medium text-zinc-700">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $isAktif ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                                        {{ $isAktif ? 'Disewa' : 'Selesai' }}
                                    </span>
                                </div>

                                <p class="mt-1 text-xs text-zinc-500">
                                    <span class="font-mono">{{ $row->plat_nomor }}</span> &middot; Petugas: {{ $row->nama_petugas }}
                                </p>

                                <p class="mt-3 text-xs text-zinc-600">
                                    {{ \Carbon\Carbon::parse($row->tgl_sewa)->format('d/m/Y') }} &ndash; {{ \Carbon\Carbon::parse($row->tgl_kembali)->format('d/m/Y') }}
                                    <span class="font-medium text-zinc-900">({{ $row->lama_sewa }} hari)</span>
                                </p>
                            </div>

                            <div class="mt-4 flex items-center justify-between border-t border-zinc-100 pt-3">
                                <p class="text-base font-bold tabular-nums text-zinc-900">Rp {{ number_format($row->total_bayar, 0, ',', '.') }}</p>
                                <a href="{{ route('customer.sewa.show', $row->sewa_id) }}" class="rounded-lg border border-zinc-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-50 hover:text-zinc-900">
                                    Lihat Nota
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
