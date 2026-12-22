@extends('layouts.app')

@section('title', 'Data Mobil')
@section('page-title', 'Data Mobil')
@section('page-subtitle', 'Kelola armada kendaraan, tarif harian, dan status ketersediaan')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-5 lg:flex-row lg:items-center lg:justify-between">
            <form action="{{ route('mobil.index') }}" method="GET" class="flex flex-1 flex-wrap gap-2 lg:max-w-xl">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari plat nomor, merk, model, atau tahun..."
                       class="min-w-[200px] flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                <select name="status" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <option value="">Semua Status</option>
                    <option value="Tersedia" @selected($status === 'Tersedia')>Tersedia</option>
                    <option value="Disewa" @selected($status === 'Disewa')>Disewa</option>
                </select>
                <button type="submit" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Filter</button>
                @if ($q !== '' || $status !== '')
                    <a href="{{ route('mobil.index') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-slate-500 hover:text-slate-700">Reset</a>
                @endif
            </form>

            <a href="{{ route('mobil.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Mobil
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Plat Nomor</th>
                        <th class="px-6 py-3">Kendaraan</th>
                        <th class="px-6 py-3 text-center">Tahun</th>
                        <th class="px-6 py-3 text-right">Harga Sewa / Hari</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        <th class="px-6 py-3 text-center">Disewa</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($mobil as $item)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs font-bold text-slate-500">#{{ $item->mobil_id }}</td>
                            <td class="whitespace-nowrap px-6 py-3.5">
                                <span class="rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-xs font-bold text-slate-800">{{ $item->plat_nomor }}</span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $item->merk }} {{ $item->model }}</p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-center tabular-nums text-slate-700">{{ $item->tahun }}</td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-right font-bold tabular-nums text-slate-900">
                                Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-center">
                                @if ($item->status === 'Tersedia')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Disewa
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-center">
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold tabular-nums text-slate-700">
                                    {{ $item->transaksi_sewa_count }}x
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('mobil.edit', $item) }}" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">Edit</a>
                                    <form action="{{ route('mobil.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mobil {{ addslashes($item->merk . ' ' . $item->model . ' (' . $item->plat_nomor . ')') }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-sm text-slate-500">
                                Tidak ada data mobil ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($mobil->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $mobil->links() }}
            </div>
        @endif
    </div>
@endsection
