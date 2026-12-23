@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="mx-auto flex max-w-md flex-col justify-center px-4 py-10 sm:py-16">
        <div class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-xl shadow-slate-200/50 sm:p-9">
            <div class="mb-6">
                <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-indigo-700">
                    RentCar Account
                </span>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">Masuk ke akunmu</h1>
                <p class="mt-1 text-sm text-slate-500">Pesan mobil lebih cepat dan pantau riwayat sewamu.</p>
            </div>

            <form action="{{ route('login.store') }}" method="POST" class="space-y-4" id="loginForm">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="nama@email.com"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('email') border-rose-400 @enderror">
                    @error('email') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">Password</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Masukkan password"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('password') border-rose-400 @enderror">
                    @error('password') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-slate-600">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full rounded-xl bg-indigo-600 py-2.5 text-sm font-bold text-white shadow-sm shadow-indigo-500/25 transition hover:bg-indigo-700">
                    Masuk
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:text-indigo-700 hover:underline">Daftar sekarang</a>
            </p>

            <!-- Akun Demo 1-Klik -->
            <div class="mt-6 border-t border-slate-100 pt-5">
                <p class="mb-3 text-center text-[11px] font-bold uppercase tracking-wider text-slate-400">Akun Demo (1-Klik)</p>
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    <button type="button" onclick="loginDemo('customer@rentcar.test', 'password')"
                            class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800">
                        Masuk Customer
                    </button>
                    <button type="button" onclick="loginDemo('admin@rentcar.test', 'password')"
                            class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-800">
                        Masuk Admin
                    </button>
                </div>
                <p class="mt-2.5 text-center text-[11px] text-slate-400">
                    Password kedua akun demo: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-600">password</code>
                </p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function loginDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
        document.getElementById('loginForm').submit();
    }
</script>
@endpush
