@extends('layouts.app')

@section('title', 'Transaksi Sewa')
@section('page-title', 'Transaksi Sewa')
@section('page-subtitle', 'Total biaya dihitung oleh UDF HitungBiayaSewa & status mobil dikelola Trigger')

@section('content')
    <div class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Akumulasi Pendapatan</p>
            <p class="mt-0.5 text-2xl font-extrabold tabular-nums text-slate-900">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="rounded-full bg-indigo-50 px-3 py-1 font-semibold text-indigo-700">UDF: HitungBiayaSewa()</span>
            <span class="rounded-full bg-emerald-50 px-3 py-1 font-semibold text-emerald-700">Trigger: update_status_mobil_disewa</span>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-5 lg:flex-row lg:items-center lg:justify-between">
            <form action="{{ route('transaksi-sewa.index') }}" method="GET" class="flex flex-1 flex-wrap gap-2 lg:max-w-xl">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari ID sewa, pelanggan, mobil, plat, petugas..."
                       class="min-w-[200px] flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                <select name="status" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <option value="">Semua Status Mobil</option>
                    <option value="Disewa" @selected($statusMobil === 'Disewa')>Disewa</option>
                    <option value="Tersedia" @selected($statusMobil === 'Tersedia')>Tersedia</option>
                </select>
                <button type="submit" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Filter</button>
                @if ($q !== '' || $statusMobil !== '')
                    <a href="{{ route('transaksi-sewa.index') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-slate-500 hover:text-slate-700">Reset</a>
                @endif
            </form>

            <a href="{{ route('transaksi-sewa.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Buat Transaksi Sewa
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">ID</th>
                        <th class="px-5 py-3">Pelanggan</th>
                        <th class="px-5 py-3">Mobil</th>
                        <th class="px-5 py-3">Petugas</th>
                        <th class="px-5 py-3">Tanggal Sewa</th>
                        <th class="px-5 py-3 text-center">Lama</th>
                        <th class="px-5 py-3 text-right">Total Bayar</th>
                        <th class="px-5 py-3 text-center">Status Mobil</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transaksi as $row)
                        @php
                            $isLatestActive = $row->status_mobil === 'Disewa' && (($latestSewaByMobil[$row->mobil_id] ?? null) == $row->sewa_id);
                        @endphp
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-bold text-slate-500">#{{ $row->sewa_id }}</td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $row->nama_pelanggan }}</p>
                                <p class="font-mono text-[11px] text-slate-500">{{ $row->nik }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $row->merk }} {{ $row->model }}</p>
                                <p class="font-mono text-[11px] text-slate-500">{{ $row->plat_nomor }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-700">{{ $row->nama_petugas }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-600">
                                <div>{{ \Carbon\Carbon::parse($row->tgl_sewa)->format('d/m/Y') }}</div>
                                <div class="text-slate-400">s/d {{ \Carbon\Carbon::parse($row->tgl_kembali)->format('d/m/Y') }}</div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-center font-semibold tabular-nums text-slate-700">
                                {{ $row->lama_sewa }} hari
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right font-bold tabular-nums text-slate-900">
                                Rp {{ number_format($row->total_bayar, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-center">
                                @if ($row->status_mobil === 'Tersedia')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Disewa
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    @if ($isLatestActive)
                                        <form action="{{ route('transaksi-sewa.selesai', $row->sewa_id) }}" method="POST" onsubmit="return confirm('Tandai transaksi #{{ $row->sewa_id }} selesai? Status mobil akan kembali menjadi Tersedia.')">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-emerald-600 px-2.5 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-emerald-700">Selesai</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('transaksi-sewa.show', $row->sewa_id) }}" class="rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200">Nota</a>
                                    <a href="{{ route('transaksi-sewa.edit', $row->sewa_id) }}" class="rounded-lg bg-indigo-50 px-2.5 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">Edit</a>
                                    <form action="{{ route('transaksi-sewa.destroy', $row->sewa_id) }}" method="POST" onsubmit="return confirm('Hapus transaksi #{{ $row->sewa_id }}? Status mobil akan dikembalikan menjadi Tersedia.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-10 text-center text-sm text-slate-500">
                                Belum ada transaksi sewa ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transaksi->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $transaksi->links() }}
            </div>
        @endif
    </div>
@endsection
