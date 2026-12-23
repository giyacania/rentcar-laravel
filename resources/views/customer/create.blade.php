@extends('layouts.guest')

@section('title', 'Sewa Mobil Baru')

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('customer.sewa.index') }}" class="text-sm font-medium text-zinc-500 hover:text-zinc-900">&larr; Kembali ke Sewa Saya</a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-zinc-900">Sewa Mobil Baru</h1>
            <p class="mt-1 text-sm text-zinc-500">Pilih kendaraan yang tersedia dan tentukan tanggal sewa Anda.</p>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 sm:p-8 lg:col-span-2">
                <form action="{{ route('customer.sewa.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="rounded-xl bg-zinc-50 px-4 py-3 text-sm">
                        <span class="text-xs font-medium text-zinc-500">Penyewa</span>
                        <p class="mt-0.5 font-semibold text-zinc-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-zinc-500">{{ auth()->user()->email }}</p>
                    </div>

                    <div>
                        <label for="mobil_id" class="mb-1.5 block text-sm font-medium text-zinc-700">Pilih Mobil</label>
                        <select id="mobil_id" name="mobil_id" required
                                class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('mobil_id') border-rose-500 @enderror">
                            <option value="" data-harga="0">-- Pilih Mobil --</option>
                            @php $selectedMobil = old('mobil_id', request('mobil_id')); @endphp
                            @foreach ($mobil as $m)
                                <option value="{{ $m->mobil_id }}"
                                        data-harga="{{ $m->harga_sewa }}"
                                        @selected((string) $selectedMobil === (string) $m->mobil_id)
                                        @disabled($m->status === 'Disewa')>
                                    [{{ $m->status }}] {{ $m->merk }} {{ $m->model }} ({{ $m->plat_nomor }}) — Rp {{ number_format($m->harga_sewa, 0, ',', '.') }}/hari
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-zinc-500">Unit yang sedang disewa otomatis tidak dapat dipilih.</p>
                        @error('mobil_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="tgl_sewa" class="mb-1.5 block text-sm font-medium text-zinc-700">Tanggal Sewa</label>
                            <input type="date" id="tgl_sewa" name="tgl_sewa" value="{{ old('tgl_sewa', request('tgl_sewa') ?: date('Y-m-d')) }}" required
                                   class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('tgl_sewa') border-rose-500 @enderror">
                            @error('tgl_sewa') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="tgl_kembali" class="mb-1.5 block text-sm font-medium text-zinc-700">Tanggal Kembali</label>
                            <input type="date" id="tgl_kembali" name="tgl_kembali" value="{{ old('tgl_kembali', request('tgl_kembali') ?: date('Y-m-d', strtotime('+1 day'))) }}" required
                                   class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('tgl_kembali') border-rose-500 @enderror">
                            @error('tgl_kembali') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-zinc-100 pt-5">
                        <a href="{{ route('customer.sewa.index') }}" class="rounded-lg border border-zinc-200 px-4 py-2.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50">Batal</a>
                        <button type="submit" class="rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">Konfirmasi Sewa</button>
                    </div>
                </form>
            </div>

            <!-- Ringkasan Harga -->
            <div class="h-fit rounded-2xl border border-zinc-200 bg-zinc-50/70 p-6">
                <h2 class="text-sm font-semibold text-zinc-900">Ringkasan Biaya</h2>
                <p class="mt-1 text-xs text-zinc-500">Total akhir dihitung oleh server saat pemesanan disimpan.</p>

                <div class="mt-5 space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-zinc-500">Tarif per hari</span>
                        <span id="previewTarif" class="font-medium tabular-nums text-zinc-900">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-zinc-500">Durasi</span>
                        <span id="previewDurasi" class="font-medium tabular-nums text-zinc-900">1 hari</span>
                    </div>
                    <div class="border-t border-zinc-200 pt-3">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-zinc-900">Estimasi Total</span>
                            <span id="previewTotal" class="text-lg font-bold tabular-nums text-zinc-900">Rp 0</span>
                        </div>
                    </div>
                </div>

                <p class="mt-4 text-xs leading-relaxed text-zinc-500">
                    Sewa di hari yang sama dihitung minimal 1 hari.
                </p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const mobilSelect = document.getElementById('mobil_id');
        const tglSewaInput = document.getElementById('tgl_sewa');
        const tglKembaliInput = document.getElementById('tgl_kembali');
        const previewTarif = document.getElementById('previewTarif');
        const previewDurasi = document.getElementById('previewDurasi');
        const previewTotal = document.getElementById('previewTotal');

        const formatRupiah = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

        function updatePreview() {
            const option = mobilSelect.options[mobilSelect.selectedIndex];
            const harga = Number(option?.dataset?.harga || 0);
            const start = new Date(tglSewaInput.value + 'T00:00:00');
            const end = new Date(tglKembaliInput.value + 'T00:00:00');

            let days = 1;
            if (!isNaN(start) && !isNaN(end)) {
                const diff = Math.round((end - start) / (1000 * 60 * 60 * 24));
                days = diff >= 0 ? Math.max(1, diff) : 1;
            }

            previewTarif.textContent = formatRupiah(harga);
            previewDurasi.textContent = days + ' hari';
            previewTotal.textContent = formatRupiah(harga * days);
        }

        mobilSelect.addEventListener('change', updatePreview);
        tglSewaInput.addEventListener('change', updatePreview);
        tglKembaliInput.addEventListener('change', updatePreview);
        updatePreview();
    })();
</script>
@endpush
