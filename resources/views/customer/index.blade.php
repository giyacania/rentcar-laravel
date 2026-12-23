@extends('layouts.guest')

@section('title', 'Sewa Saya')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">Riwayat &amp; Pemesanan</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Sewa Saya</h1>
                <p class="mt-1 text-sm text-slate-500">Halo, <strong class="text-slate-700">{{ auth()->user()->name }}</strong>. Pantau seluruh transaksi sewa mobil Anda di sini.</p>
            </div>
            <a href="{{ route('customer.sewa.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm shadow-indigo-500/20 transition hover:bg-indigo-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Sewa Mobil Baru
            </a>
        </div>

        <!-- Ringkasan Customer -->
        <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Sewa</p>
                <p class="mt-2 text-3xl font-extrabold tabular-nums text-slate-900">{{ $totalSewa }}</p>
                <p class="mt-1 text-xs text-slate-500">Riwayat transaksi tercatat</p>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sedang Disewa</p>
                <p class="mt-2 text-3xl font-extrabold tabular-nums text-amber-600">{{ $sedangBerjalan }}</p>
                <p class="mt-1 text-xs text-slate-500">Kendaraan aktif saat ini</p>
            </div>
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pengeluaran</p>
                <p class="mt-2 text-2xl font-extrabold tabular-nums text-indigo-700 sm:text-3xl">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-500">Akumulasi seluruh sewa</p>
            </div>
        </div>

        <!-- Daftar Kartu Riwayat Sewa -->
        @if ($transaksi->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 17h.01M16 17h.01M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11M4 11h16a1 1 0 011 1v5a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H7v1a1 1 0 01-1 1H5a1 1 0 01-1-1v-5a1 1 0 011-1z" />
                    </svg>
                </div>
                <h2 class="mt-4 text-lg font-bold text-slate-900">Belum ada riwayat sewa</h2>
                <p class="mt-1 text-sm text-slate-500">Pilih mobil yang tersedia dari katalog untuk memulai perjalanan pertamamu.</p>
                <a href="{{ route('katalog') }}" class="mt-5 inline-flex rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">
                    Jelajahi Katalog Mobil
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($transaksi as $row)
                    @php
                        $isAktif = $row->status_mobil === 'Disewa' && (($latestSewaByMobil[$row->mobil_id] ?? null) == $row->sewa_id);
                    @endphp
                    <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:border-indigo-200 hover:shadow-md">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="font-mono text-xs font-bold text-indigo-700">SEWA #{{ str_pad($row->sewa_id, 4, '0', STR_PAD_LEFT) }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">Petugas: {{ $row->nama_petugas }}</p>
                                </div>
                                @if ($isAktif)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-amber-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Disewa
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Selesai
                                    </span>
                                @endif
                            </div>

                            <div class="mt-4 rounded-xl bg-slate-50 p-3.5">
                                <p class="text-base font-extrabold text-slate-900">{{ $row->merk }} {{ $row->model }} <span class="text-xs font-medium text-slate-500">({{ $row->tahun }})</span></p>
                                <p class="mt-0.5 font-mono text-xs text-slate-600">{{ $row->plat_nomor }}</p>
                                <div class="mt-3 flex items-center justify-between border-t border-slate-200/80 pt-2.5 text-xs text-slate-600">
                                    <span>{{ \Carbon\Carbon::parse($row->tgl_sewa)->format('d/m/Y') }} &rarr; {{ \Carbon\Carbon::parse($row->tgl_kembali)->format('d/m/Y') }}</span>
                                    <span class="font-bold text-slate-800">{{ $row->lama_sewa }} hari</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3.5">
                            <div>
                                <p class="text-[11px] font-medium text-slate-500">Total Bayar</p>
                                <p class="text-lg font-extrabold tabular-nums text-slate-900">Rp {{ number_format($row->total_bayar, 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ route('customer.sewa.show', $row->sewa_id) }}" class="rounded-xl bg-indigo-50 px-3.5 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-100">
                                Lihat Nota
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
