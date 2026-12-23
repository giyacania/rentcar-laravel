@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="flex min-h-[calc(100vh-11rem)] items-center justify-center bg-zinc-50/70 px-4 py-12">
        <div class="w-full max-w-md rounded-2xl border border-zinc-200 bg-white p-7 shadow-sm sm:p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Masuk ke RentCar</h1>
                <p class="mt-1 text-sm text-zinc-500">Lanjutkan untuk memesan mobil atau melihat riwayat sewa.</p>
            </div>

            <form action="{{ route('login.store') }}" method="POST" class="space-y-4" id="loginForm">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-zinc-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="nama@email.com"
                           class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 placeholder-zinc-400 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('email') border-rose-500 @enderror">
                    @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-zinc-700">Password</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Masukkan password"
                           class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 placeholder-zinc-400 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('password') border-rose-500 @enderror">
                    @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <label class="inline-flex cursor-pointer items-center gap-2 pt-1 text-xs text-zinc-600">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="w-full rounded-lg bg-zinc-900 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
                    Masuk
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-zinc-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-zinc-900 underline underline-offset-4 hover:text-zinc-600">Daftar</a>
            </p>

            <!-- Akun Demo -->
            <div class="mt-6 border-t border-zinc-100 pt-5">
                <p class="mb-3 text-center text-xs font-medium text-zinc-500">Coba cepat dengan akun demo</p>
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    <button type="button" onclick="loginDemo('customer@rentcar.test', 'password')"
                            class="rounded-lg border border-zinc-200 bg-white px-3 py-2 text-xs font-medium text-zinc-700 transition hover:bg-zinc-50 hover:text-zinc-900">
                        Masuk sebagai Customer
                    </button>
                    <button type="button" onclick="loginDemo('admin@rentcar.test', 'password')"
                            class="rounded-lg border border-zinc-200 bg-white px-3 py-2 text-xs font-medium text-zinc-700 transition hover:bg-zinc-50 hover:text-zinc-900">
                        Masuk sebagai Admin
                    </button>
                </div>
                <p class="mt-2.5 text-center text-[11px] text-zinc-400">
                    Password: <code class="font-mono text-zinc-600">password</code>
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
