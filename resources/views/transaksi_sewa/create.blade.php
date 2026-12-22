@extends('layouts.app')

@section('title', 'Buat Transaksi Sewa')
@section('page-title', 'Buat Transaksi Sewa')
@section('page-subtitle', 'Total bayar dihitung otomatis oleh MariaDB Function HitungBiayaSewa()')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8 lg:col-span-2">
            <form action="{{ route('transaksi-sewa.store') }}" method="POST" class="space-y-5" id="formSewa">
                @csrf

                <div>
                    <label for="pelanggan_id" class="mb-1.5 block text-sm font-semibold text-slate-700">Pelanggan <span class="text-rose-500">*</span></label>
                    <select id="pelanggan_id" name="pelanggan_id" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('pelanggan_id') border-rose-400 @enderror">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($pelanggan as $p)
                            <option value="{{ $p->pelanggan_id }}" @selected((string) old('pelanggan_id') === (string) $p->pelanggan_id)>
                                {{ $p->nama_pelanggan }} — NIK: {{ $p->nik }}
                            </option>
                        @endforeach
                    </select>
                    @error('pelanggan_id') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="mobil_id" class="mb-1.5 block text-sm font-semibold text-slate-700">Mobil (Prioritas Tersedia) <span class="text-rose-500">*</span></label>
                    <select id="mobil_id" name="mobil_id" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('mobil_id') border-rose-400 @enderror">
                        <option value="" data-harga="0" data-status="">-- Pilih Mobil --</option>
                        @php $selectedMobil = old('mobil_id', request('mobil_id')); @endphp
                        @foreach ($mobil as $m)
                            <option value="{{ $m->mobil_id }}"
                                    data-harga="{{ $m->harga_sewa }}"
                                    data-status="{{ $m->status }}"
                                    data-label="{{ $m->merk }} {{ $m->model }} ({{ $m->plat_nomor }})"
                                    @selected((string) $selectedMobil === (string) $m->mobil_id)
                                    @disabled($m->status === 'Disewa')>
                                [{{ $m->status }}] {{ $m->merk }} {{ $m->model }} — {{ $m->plat_nomor }} (Rp {{ number_format($m->harga_sewa, 0, ',', '.') }}/hari)
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-slate-500">Mobil yang sedang <strong class="text-amber-700">Disewa</strong> otomatis dinonaktifkan untuk mencegah double booking.</p>
                    @error('mobil_id') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="petugas_id" class="mb-1.5 block text-sm font-semibold text-slate-700">Petugas Pelayanan <span class="text-rose-500">*</span></label>
                    <select id="petugas_id" name="petugas_id" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('petugas_id') border-rose-400 @enderror">
                        <option value="">-- Pilih Petugas --</option>
                        @foreach ($petugas as $pt)
                            <option value="{{ $pt->petugas_id }}" @selected((string) old('petugas_id') === (string) $pt->petugas_id)>
                                {{ $pt->nama_petugas }} ({{ $pt->jabatan }})
                            </option>
                        @endforeach
                    </select>
                    @error('petugas_id') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="tgl_sewa" class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal Sewa <span class="text-rose-500">*</span></label>
                        <input type="date" id="tgl_sewa" name="tgl_sewa" value="{{ old('tgl_sewa', date('Y-m-d')) }}" required
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('tgl_sewa') border-rose-400 @enderror">
                        @error('tgl_sewa') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="tgl_kembali" class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal Kembali <span class="text-rose-500">*</span></label>
                        <input type="date" id="tgl_kembali" name="tgl_kembali" value="{{ old('tgl_kembali', date('Y-m-d', strtotime('+1 day'))) }}" required
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('tgl_kembali') border-rose-400 @enderror">
                        @error('tgl_kembali') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('transaksi-sewa.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                    <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Simpan Transaksi</button>
                </div>
            </form>
        </div>

        <!-- Ringkasan Estimasi Live -->
        <div class="h-fit rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900">Estimasi Biaya Sewa</h2>
            <p class="mt-1 text-xs text-slate-500">Pratinjau cepat. Nominal akhir dihitung resmi di server melalui <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-[11px]">HitungBiayaSewa()</code>.</p>

            <div class="mt-5 space-y-3 rounded-xl bg-slate-50 p-4 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Tarif / hari</span>
                    <span id="previewTarif" class="font-semibold tabular-nums text-slate-900">Rp 0</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Lama sewa</span>
                    <span id="previewDurasi" class="font-semibold tabular-nums text-slate-900">1 hari</span>
                </div>
                <div class="border-t border-slate-200 pt-3">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-slate-700">Total Estimasi</span>
                        <span id="previewTotal" class="text-lg font-extrabold tabular-nums text-indigo-700">Rp 0</span>
                    </div>
                </div>
            </div>

            <div class="mt-4 rounded-xl border border-indigo-100 bg-indigo-50/70 p-3.5 text-xs text-indigo-800">
                <p class="font-semibold">Automasi Database Aktif:</p>
                <ul class="mt-1 list-inside list-disc space-y-1 text-indigo-700">
                    <li>Sewa di hari yang sama dihitung minimal <strong>1 hari</strong>.</li>
                    <li>Trigger <code class="font-mono">update_status_mobil_disewa</code> mengubah status mobil menjadi <strong>Disewa</strong>.</li>
                </ul>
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
