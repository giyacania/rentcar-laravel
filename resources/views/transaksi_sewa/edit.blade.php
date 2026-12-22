@extends('layouts.app')

@section('title', 'Edit Transaksi #' . $transaksi->sewa_id)
@section('page-title', 'Edit Transaksi #' . $transaksi->sewa_id)
@section('page-subtitle', 'Total bayar akan dihitung ulang menggunakan HitungBiayaSewa()')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8 lg:col-span-2">
            <form action="{{ route('transaksi-sewa.update', $transaksi) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="pelanggan_id" class="mb-1.5 block text-sm font-semibold text-slate-700">Pelanggan <span class="text-rose-500">*</span></label>
                    <select id="pelanggan_id" name="pelanggan_id" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        @foreach ($pelanggan as $p)
                            <option value="{{ $p->pelanggan_id }}" @selected((string) old('pelanggan_id', $transaksi->pelanggan_id) === (string) $p->pelanggan_id)>
                                {{ $p->nama_pelanggan }} — NIK: {{ $p->nik }}
                            </option>
                        @endforeach
                    </select>
                    @error('pelanggan_id') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="mobil_id" class="mb-1.5 block text-sm font-semibold text-slate-700">Mobil <span class="text-rose-500">*</span></label>
                    <select id="mobil_id" name="mobil_id" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        @foreach ($mobil as $m)
                            @php $isCurrent = (int) $m->mobil_id === (int) $transaksi->mobil_id; @endphp
                            <option value="{{ $m->mobil_id }}"
                                    data-harga="{{ $m->harga_sewa }}"
                                    @selected((string) old('mobil_id', $transaksi->mobil_id) === (string) $m->mobil_id)
                                    @disabled(! $isCurrent && $m->status === 'Disewa')>
                                [{{ $isCurrent ? 'Dipilih' : $m->status }}] {{ $m->merk }} {{ $m->model }} — {{ $m->plat_nomor }} (Rp {{ number_format($m->harga_sewa, 0, ',', '.') }}/hari)
                            </option>
                        @endforeach
                    </select>
                    @error('mobil_id') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="petugas_id" class="mb-1.5 block text-sm font-semibold text-slate-700">Petugas Pelayanan <span class="text-rose-500">*</span></label>
                    <select id="petugas_id" name="petugas_id" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        @foreach ($petugas as $pt)
                            <option value="{{ $pt->petugas_id }}" @selected((string) old('petugas_id', $transaksi->petugas_id) === (string) $pt->petugas_id)>
                                {{ $pt->nama_petugas }} ({{ $pt->jabatan }})
                            </option>
                        @endforeach
                    </select>
                    @error('petugas_id') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="tgl_sewa" class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal Sewa <span class="text-rose-500">*</span></label>
                        <input type="date" id="tgl_sewa" name="tgl_sewa" value="{{ old('tgl_sewa', $transaksi->tgl_sewa->format('Y-m-d')) }}" required
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        @error('tgl_sewa') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="tgl_kembali" class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal Kembali <span class="text-rose-500">*</span></label>
                        <input type="date" id="tgl_kembali" name="tgl_kembali" value="{{ old('tgl_kembali', $transaksi->tgl_kembali->format('Y-m-d')) }}" required
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        @error('tgl_kembali') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('transaksi-sewa.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                    <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Perbarui Transaksi</button>
                </div>
            </form>
        </div>

        <div class="h-fit rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900">Estimasi Biaya Baru</h2>
            <div class="mt-4 space-y-3 rounded-xl bg-slate-50 p-4 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Tarif / hari</span>
                    <span id="previewTarif" class="font-semibold tabular-nums text-slate-900">Rp 0</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Lama sewa</span>
                    <span id="previewDurasi" class="font-semibold tabular-nums text-slate-900">{{ $transaksi->lama_sewa }} hari</span>
                </div>
                <div class="border-t border-slate-200 pt-3">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-slate-700">Total Estimasi</span>
                        <span id="previewTotal" class="text-lg font-extrabold tabular-nums text-indigo-700">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-500">Nominal tersimpan sebelumnya: <strong class="tabular-nums">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</strong> ({{ $transaksi->lama_sewa }} hari).</p>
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
