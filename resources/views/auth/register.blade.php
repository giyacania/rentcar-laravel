@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
    <div class="flex min-h-[calc(100vh-11rem)] items-center justify-center bg-zinc-50/70 px-4 py-12">
        <div class="w-full max-w-lg rounded-2xl border border-zinc-200 bg-white p-7 shadow-sm sm:p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Buat akun RentCar</h1>
                <p class="mt-1 text-sm text-zinc-500">Lengkapi data diri untuk mulai menyewa mobil.</p>
            </div>

            <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-zinc-700">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="100" required
                               placeholder="Siti Rahmawati"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('name') border-rose-500 @enderror">
                        @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-zinc-700">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="100" required
                               placeholder="siti@email.com"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('email') border-rose-500 @enderror">
                        @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nik" class="mb-1.5 block text-sm font-medium text-zinc-700">NIK</label>
                        <input type="text" id="nik" name="nik" value="{{ old('nik') }}" maxlength="20" required
                               placeholder="327701xxxxxxxxxx"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 font-mono text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('nik') border-rose-500 @enderror">
                        @error('nik') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="no_hp" class="mb-1.5 block text-sm font-medium text-zinc-700">Nomor HP</label>
                        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" maxlength="15" required
                               placeholder="0812xxxxxxxx"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('no_hp') border-rose-500 @enderror">
                        @error('no_hp') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="alamat" class="mb-1.5 block text-sm font-medium text-zinc-700">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="2" maxlength="150" required
                              placeholder="Jl. Merdeka No. 10, Bandung"
                              class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('alamat') border-rose-500 @enderror">{{ old('alamat') }}</textarea>
                    @error('alamat') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-zinc-700">Password</label>
                        <input type="password" id="password" name="password" required minlength="6"
                               placeholder="Minimal 6 karakter"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('password') border-rose-500 @enderror">
                        @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-zinc-700">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6"
                               placeholder="Ulangi password"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                    </div>
                </div>

                <button type="submit" class="mt-2 w-full rounded-lg bg-zinc-900 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
                    Daftar &amp; Masuk
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-zinc-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-zinc-900 underline underline-offset-4 hover:text-zinc-600">Masuk</a>
            </p>
        </div>
    </div>
@endsection
