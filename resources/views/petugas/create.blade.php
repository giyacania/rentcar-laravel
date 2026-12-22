@extends('layouts.app')

@section('title', 'Tambah Petugas')
@section('page-title', 'Tambah Petugas')
@section('page-subtitle', 'Tambahkan petugas admin atau operator baru')

@section('content')
    <div class="mx-auto max-w-2xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
        <form action="{{ route('petugas.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="nama_petugas" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Petugas <span class="text-rose-500">*</span></label>
                <input type="text" id="nama_petugas" name="nama_petugas" value="{{ old('nama_petugas') }}" maxlength="100" required
                       placeholder="Contoh: Rina Wijaya"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('nama_petugas') border-rose-400 @enderror">
                @error('nama_petugas') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="jabatan" class="mb-1.5 block text-sm font-semibold text-slate-700">Jabatan <span class="text-rose-500">*</span></label>
                    <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan') }}" maxlength="50" list="jabatanOptions" required
                           placeholder="Contoh: Admin / Operator"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('jabatan') border-rose-400 @enderror">
                    <datalist id="jabatanOptions">
                        <option value="Admin">
                        <option value="Operator">
                        <option value="Manager">
                        <option value="Kasir">
                    </datalist>
                    @error('jabatan') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="no_hp" class="mb-1.5 block text-sm font-semibold text-slate-700">Nomor HP <span class="text-rose-500">*</span></label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" maxlength="15" required
                           placeholder="Contoh: 085711112222"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('no_hp') border-rose-400 @enderror">
                    @error('no_hp') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('petugas.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Simpan Petugas</button>
            </div>
        </form>
    </div>
@endsection
