@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
    <div class="mx-auto flex max-w-xl flex-col justify-center px-4 py-10 sm:py-12">
        <div class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-xl shadow-slate-200/50 sm:p-9">
            <div class="mb-6">
                <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-emerald-700">
                    Registrasi Customer
                </span>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">Buat akun RentCar</h1>
                <p class="mt-1 text-sm text-slate-500">Data akun Anda otomatis terhubung ke tabel <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-xs">pelanggan</code>.</p>
            </div>

            <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="100" required
                               placeholder="Contoh: Siti Rahmawati"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('name') border-rose-400 @enderror">
                        @error('name') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email <span class="text-rose-500">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="100" required
                               placeholder="siti@email.com"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('email') border-rose-400 @enderror">
                        @error('email') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nik" class="mb-1.5 block text-sm font-semibold text-slate-700">NIK (Unik) <span class="text-rose-500">*</span></label>
                        <input type="text" id="nik" name="nik" value="{{ old('nik') }}" maxlength="20" required
                               placeholder="327701xxxxxxxxxx"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 font-mono text-sm focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('nik') border-rose-400 @enderror">
                        @error('nik') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="no_hp" class="mb-1.5 block text-sm font-semibold text-slate-700">Nomor HP <span class="text-rose-500">*</span></label>
                        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" maxlength="15" required
                               placeholder="0812xxxxxxxx"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('no_hp') border-rose-400 @enderror">
                        @error('no_hp') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="alamat" class="mb-1.5 block text-sm font-semibold text-slate-700">Alamat Lengkap <span class="text-rose-500">*</span></label>
                    <textarea id="alamat" name="alamat" rows="2" maxlength="150" required
                              placeholder="Jl. Merdeka No. 10, Bandung"
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('alamat') border-rose-400 @enderror">{{ old('alamat') }}</textarea>
                    @error('alamat') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">Password <span class="text-rose-500">*</span></label>
                        <input type="password" id="password" name="password" required minlength="6"
                               placeholder="Minimal 6 karakter"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('password') border-rose-400 @enderror">
                        @error('password') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">Konfirmasi Password <span class="text-rose-500">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6"
                               placeholder="Ulangi password"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>
                </div>

                <button type="submit" class="mt-2 w-full rounded-xl bg-indigo-600 py-2.5 text-sm font-bold text-white shadow-sm shadow-indigo-500/25 transition hover:bg-indigo-700">
                    Daftar &amp; Masuk
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-700 hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
@endsection
