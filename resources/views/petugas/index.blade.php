@extends('layouts.app')

@section('title', 'Data Petugas')
@section('page-title', 'Data Petugas')
@section('page-subtitle', 'Kelola staf admin dan operator yang melayani transaksi')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <form action="{{ route('petugas.index') }}" method="GET" class="flex flex-1 gap-2 sm:max-w-md">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama petugas, jabatan, atau no. HP..."
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                <button type="submit" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cari</button>
                @if ($q !== '')
                    <a href="{{ route('petugas.index') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-slate-500 hover:text-slate-700">Reset</a>
                @endif
            </form>

            <a href="{{ route('petugas.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Petugas
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Nama Petugas</th>
                        <th class="px-6 py-3">Jabatan</th>
                        <th class="px-6 py-3">No. HP</th>
                        <th class="px-6 py-3 text-center">Transaksi Dilayani</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($petugas as $item)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs font-bold text-slate-500">#{{ $item->petugas_id }}</td>
                            <td class="whitespace-nowrap px-6 py-3.5 font-semibold text-slate-900">{{ $item->nama_petugas }}</td>
                            <td class="whitespace-nowrap px-6 py-3.5">
                                <span class="inline-flex items-center rounded-full bg-sky-50 px-2.5 py-0.5 text-xs font-semibold text-sky-700 ring-1 ring-inset ring-sky-200">
                                    {{ $item->jabatan }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-slate-700">{{ $item->no_hp }}</td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-center">
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold tabular-nums text-slate-700">
                                    {{ $item->transaksi_sewa_count }}x
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('petugas.edit', $item) }}" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">Edit</a>
                                    <form action="{{ route('petugas.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus petugas {{ addslashes($item->nama_petugas) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                Tidak ada data petugas ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($petugas->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $petugas->links() }}
            </div>
        @endif
    </div>
@endsection
