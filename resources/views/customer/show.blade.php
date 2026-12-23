@extends('layouts.guest')

@section('title', 'Nota Sewa #' . $transaksi->sewa_id)

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-10">
            <div class="flex flex-col gap-4 border-b border-slate-200 pb-6 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-2xl font-extrabold tracking-tight text-slate-900">RentCar</p>
                    <p class="text-xs text-slate-500">Bukti Pemesanan &amp; Nota Rental Mobil</p>
                </div>
                <div class="sm:text-right">
                    <p class="font-mono text-sm font-bold text-indigo-700">NO. SEWA #{{ str_pad($transaksi->sewa_id, 5, '0', STR_PAD_LEFT) }}</p>
                    <p class="mt-1 text-xs text-slate-500">Tanggal Sewa: {{ $transaksi->tgl_sewa->translatedFormat('d F Y') }}</p>
                    <div class="mt-2">
                        @if ($transaksi->mobil->status === 'Disewa' && $isLatestForMobil)
                            <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Status: Sedang Disewa</span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">Status: Selesai</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Data Penyewa</p>
                    <p class="mt-2 text-base font-bold text-slate-900">{{ $transaksi->pelanggan->nama_pelanggan }}</p>
                    <p class="font-mono text-xs text-slate-600">NIK: {{ $transaksi->pelanggan->nik }}</p>
                    <p class="mt-1 text-xs text-slate-600">HP: {{ $transaksi->pelanggan->no_hp }}</p>
                    <p class="mt-1 text-xs text-slate-600">{{ $transaksi->pelanggan->alamat }}</p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Petugas Pelayanan</p>
                    <p class="mt-2 text-base font-bold text-slate-900">{{ $transaksi->petugas->nama_petugas }}</p>
                    <p class="text-xs text-slate-600">Jabatan: {{ $transaksi->petugas->jabatan }}</p>
                    <p class="mt-1 text-xs text-slate-600">HP: {{ $transaksi->petugas->no_hp }}</p>
                </div>
            </div>

            <div class="mt-6 overflow-hidden rounded-xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left">Kendaraan</th>
                            <th class="px-4 py-3 text-left">Periode</th>
                            <th class="px-4 py-3 text-center">Durasi</th>
                            <th class="px-4 py-3 text-right">Tarif / Hari</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="px-4 py-4">
                                <p class="font-bold text-slate-900">{{ $transaksi->mobil->merk }} {{ $transaksi->mobil->model }} ({{ $transaksi->mobil->tahun }})</p>
                                <p class="font-mono text-xs text-slate-500">{{ $transaksi->mobil->plat_nomor }}</p>
                            </td>
                            <td class="px-4 py-4 text-xs text-slate-700">
                                {{ $transaksi->tgl_sewa->format('d/m/Y') }} &mdash; {{ $transaksi->tgl_kembali->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-4 text-center font-semibold tabular-nums">{{ $transaksi->lama_sewa }} hari</td>
                            <td class="px-4 py-4 text-right font-semibold tabular-nums">Rp {{ number_format($transaksi->mobil->harga_sewa, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex items-center justify-between rounded-2xl bg-indigo-50 px-6 py-4">
                <div>
                    <p class="text-xs font-semibold text-indigo-700">Total Bayar</p>
                    <p class="text-[11px] text-indigo-600/80">Dihitung via MariaDB Function <code class="font-mono">HitungBiayaSewa({{ $transaksi->mobil_id }}, {{ $transaksi->lama_sewa }})</code></p>
                </div>
                <p class="text-2xl font-extrabold tabular-nums text-indigo-900">
                    Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                </p>
            </div>

            <div class="no-print mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('customer.sewa.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">&larr; Kembali ke Sewa Saya</a>
                <button type="button" onclick="window.print()" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Cetak Nota</button>
            </div>
        </div>
    </div>
@endsection
