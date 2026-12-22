@extends('layouts.app')

@section('title', 'Tambah Mobil')
@section('page-title', 'Tambah Mobil')
@section('page-subtitle', 'Tambahkan unit kendaraan baru ke armada rental')

@section('content')
    <div class="mx-auto max-w-2xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
        <form action="{{ route('mobil.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="plat_nomor" class="mb-1.5 block text-sm font-semibold text-slate-700">Plat Nomor (Unik) <span class="text-rose-500">*</span></label>
                    <input type="text" id="plat_nomor" name="plat_nomor" value="{{ old('plat_nomor') }}" maxlength="15" required
                           placeholder="Contoh: D 1234 ABC"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono text-sm uppercase focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('plat_nomor') border-rose-400 @enderror">
                    @error('plat_nomor') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tahun" class="mb-1.5 block text-sm font-semibold text-slate-700">Tahun Produksi <span class="text-rose-500">*</span></label>
                    <input type="number" id="tahun" name="tahun" value="{{ old('tahun', date('Y')) }}" min="1980" max="{{ date('Y') + 1 }}" required
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('tahun') border-rose-400 @enderror">
                    @error('tahun') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="merk" class="mb-1.5 block text-sm font-semibold text-slate-700">Merk <span class="text-rose-500">*</span></label>
                    <input type="text" id="merk" name="merk" value="{{ old('merk') }}" maxlength="50" required
                           placeholder="Contoh: Toyota"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('merk') border-rose-400 @enderror">
                    @error('merk') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="model" class="mb-1.5 block text-sm font-semibold text-slate-700">Model <span class="text-rose-500">*</span></label>
                    <input type="text" id="model" name="model" value="{{ old('model') }}" maxlength="50" required
                           placeholder="Contoh: Avanza"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('model') border-rose-400 @enderror">
                    @error('model') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="harga_sewa" class="mb-1.5 block text-sm font-semibold text-slate-700">Harga Sewa / Hari (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="harga_sewa" name="harga_sewa" value="{{ old('harga_sewa') }}" min="1000" step="1000" required
                           placeholder="Contoh: 350000"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm tabular-nums focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('harga_sewa') border-rose-400 @enderror">
                    @error('harga_sewa') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="mb-1.5 block text-sm font-semibold text-slate-700">Status Awal <span class="text-rose-500">*</span></label>
                    <select id="status" name="status" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('status') border-rose-400 @enderror">
                        <option value="Tersedia" @selected(old('status', 'Tersedia') === 'Tersedia')>Tersedia</option>
                        <option value="Disewa" @selected(old('status') === 'Disewa')>Disewa</option>
                    </select>
                    @error('status') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('mobil.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Simpan Mobil</button>
            </div>
        </form>
    </div>
@endsection
