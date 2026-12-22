@extends('layouts.app')

@section('title', 'Tambah Pelanggan')
@section('page-title', 'Tambah Pelanggan')
@section('page-subtitle', 'Daftarkan data pelanggan baru ke sistem')

@section('content')
    <div class="mx-auto max-w-2xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
        <form action="{{ route('pelanggan.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="nama_pelanggan" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" maxlength="100" required
                       placeholder="Contoh: Budi Santoso"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('nama_pelanggan') border-rose-400 @enderror">
                @error('nama_pelanggan') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="nik" class="mb-1.5 block text-sm font-semibold text-slate-700">NIK (Unik) <span class="text-rose-500">*</span></label>
                    <input type="text" id="nik" name="nik" value="{{ old('nik') }}" maxlength="20" required
                           placeholder="Contoh: 3277010101990001"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('nik') border-rose-400 @enderror">
                    @error('nik') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="no_hp" class="mb-1.5 block text-sm font-semibold text-slate-700">Nomor HP <span class="text-rose-500">*</span></label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" maxlength="15" required
                           placeholder="Contoh: 081234567890"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('no_hp') border-rose-400 @enderror">
                    @error('no_hp') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="alamat" class="mb-1.5 block text-sm font-semibold text-slate-700">Alamat Lengkap <span class="text-rose-500">*</span></label>
                <textarea id="alamat" name="alamat" rows="3" maxlength="150" required
                          placeholder="Contoh: Jl. Sudirman No. 12, Cimahi"
                          class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('alamat') border-rose-400 @enderror">{{ old('alamat') }}</textarea>
                @error('alamat') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('pelanggan.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Simpan Pelanggan</button>
            </div>
        </form>
    </div>
@endsection
