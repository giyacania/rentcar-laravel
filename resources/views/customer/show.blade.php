@extends('layouts.guest')

@section('title', 'Nota Sewa #' . $transaksi->sewa_id)

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-2xl border border-zinc-200 bg-white p-6 sm:p-10">
            <div class="flex flex-col gap-4 border-b border-zinc-200 pb-6 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-xl font-bold tracking-tight text-zinc-900">RentCar</p>
                    <p class="text-xs text-zinc-500">Bukti Pemesanan &amp; Nota Rental Mobil</p>
                </div>
                <div class="sm:text-right">
                    <p class="font-mono text-sm font-semibold text-zinc-900">NO. SEWA #{{ str_pad($transaksi->sewa_id, 5, '0', STR_PAD_LEFT) }}</p>
                    <p class="mt-1 text-xs text-zinc-500">Tanggal Sewa: {{ $transaksi->tgl_sewa->translatedFormat('d F Y') }}</p>
                    <div class="mt-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 text-xs font-medium text-zinc-700">
                            <span class="h-1.5 w-1.5 rounded-full {{ ($transaksi->mobil->status === 'Disewa' && $isLatestForMobil) ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                            {{ ($transaksi->mobil->status === 'Disewa' && $isLatestForMobil) ? 'Sedang Disewa' : 'Selesai' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="rounded-xl bg-zinc-50 p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500">Data Penyewa</p>
                    <p class="mt-2 text-sm font-semibold text-zinc-900">{{ $transaksi->pelanggan->nama_pelanggan }}</p>
                    <p class="font-mono text-xs text-zinc-600">NIK: {{ $transaksi->pelanggan->nik }}</p>
                    <p class="mt-1 text-xs text-zinc-600">HP: {{ $transaksi->pelanggan->no_hp }}</p>
                    <p class="mt-1 text-xs text-zinc-600">{{ $transaksi->pelanggan->alamat }}</p>
                </div>

                <div class="rounded-xl bg-zinc-50 p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500">Petugas Pelayanan</p>
                    <p class="mt-2 text-sm font-semibold text-zinc-900">{{ $transaksi->petugas->nama_petugas }}</p>
                    <p class="text-xs text-zinc-600">Jabatan: {{ $transaksi->petugas->jabatan }}</p>
                    <p class="mt-1 text-xs text-zinc-600">HP: {{ $transaksi->petugas->no_hp }}</p>
                </div>
            </div>

            <div class="mt-6 overflow-hidden rounded-xl border border-zinc-200">
                <table class="min-w-full divide-y divide-zinc-200 text-sm">
                    <thead class="bg-zinc-50 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                        <tr>
                            <th class="px-4 py-3 text-left">Kendaraan</th>
                            <th class="px-4 py-3 text-left">Periode</th>
                            <th class="px-4 py-3 text-center">Durasi</th>
                            <th class="px-4 py-3 text-right">Tarif / Hari</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <tr>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-zinc-900">{{ $transaksi->mobil->merk }} {{ $transaksi->mobil->model }} ({{ $transaksi->mobil->tahun }})</p>
                                <p class="font-mono text-xs text-zinc-500">{{ $transaksi->mobil->plat_nomor }}</p>
                            </td>
                            <td class="px-4 py-4 text-xs text-zinc-600">
                                {{ $transaksi->tgl_sewa->format('d/m/Y') }} &ndash; {{ $transaksi->tgl_kembali->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-4 text-center font-medium tabular-nums text-zinc-900">{{ $transaksi->lama_sewa }} hari</td>
                            <td class="px-4 py-4 text-right font-medium tabular-nums text-zinc-900">Rp {{ number_format($transaksi->mobil->harga_sewa, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex items-center justify-between rounded-xl bg-zinc-50 px-6 py-4 ring-1 ring-zinc-200">
                <div>
                    <p class="text-xs font-semibold text-zinc-900">Total Bayar</p>
                    <p class="text-[11px] text-zinc-500">Dihitung via <code class="font-mono">HitungBiayaSewa({{ $transaksi->mobil_id }}, {{ $transaksi->lama_sewa }})</code></p>
                </div>
                <p class="text-2xl font-bold tabular-nums text-zinc-900">
                    Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                </p>
            </div>

            <div class="no-print mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-zinc-100 pt-5">
                <a href="{{ route('customer.sewa.index') }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">&larr; Kembali</a>
                <button type="button" onclick="window.print()" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800">Cetak Nota</button>
            </div>
        </div>
    </div>
@endsection
