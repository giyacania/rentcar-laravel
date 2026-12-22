<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Petugas;
use App\Models\TransaksiSewa;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class TransaksiSewaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $statusMobil = trim((string) $request->query('status', ''));

        $transaksi = DB::table('transaksi_sewa AS ts')
            ->join('pelanggan AS p', 'ts.pelanggan_id', '=', 'p.pelanggan_id')
            ->join('mobil AS m', 'ts.mobil_id', '=', 'm.mobil_id')
            ->join('petugas AS pt', 'ts.petugas_id', '=', 'pt.petugas_id')
            ->select([
                'ts.sewa_id',
                'ts.pelanggan_id',
                'ts.mobil_id',
                'ts.petugas_id',
                'ts.tgl_sewa',
                'ts.tgl_kembali',
                'ts.lama_sewa',
                'ts.total_bayar',
                'p.nama_pelanggan',
                'p.nik',
                'm.plat_nomor',
                'm.merk',
                'm.model',
                'm.harga_sewa',
                'm.status AS status_mobil',
                'pt.nama_petugas',
            ])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('p.nama_pelanggan', 'like', "%{$q}%")
                        ->orWhere('m.plat_nomor', 'like', "%{$q}%")
                        ->orWhere('m.merk', 'like', "%{$q}%")
                        ->orWhere('m.model', 'like', "%{$q}%")
                        ->orWhere('pt.nama_petugas', 'like', "%{$q}%")
                        ->orWhere('ts.sewa_id', 'like', "%{$q}%");
                });
            })
            ->when(in_array($statusMobil, ['Tersedia', 'Disewa'], true), function ($query) use ($statusMobil) {
                $query->where('m.status', $statusMobil);
            })
            ->orderByDesc('ts.sewa_id')
            ->paginate(10)
            ->withQueryString();

        $latestSewaByMobil = DB::table('transaksi_sewa')
            ->selectRaw('mobil_id, MAX(sewa_id) AS last_sewa_id')
            ->groupBy('mobil_id')
            ->pluck('last_sewa_id', 'mobil_id')
            ->all();

        $totalPendapatan = (int) DB::table('transaksi_sewa')->sum('total_bayar');

        return view('transaksi_sewa.index', compact('transaksi', 'q', 'statusMobil', 'latestSewaByMobil', 'totalPendapatan'));
    }

    public function create(): View
    {
        $pelanggan = Pelanggan::orderBy('nama_pelanggan')->get();
        $petugas = Petugas::orderBy('nama_petugas')->get();
        $mobil = Mobil::query()
            ->orderByRaw("CASE WHEN status = 'Tersedia' THEN 0 ELSE 1 END")
            ->orderBy('merk')
            ->orderBy('model')
            ->get();

        return view('transaksi_sewa.create', compact('pelanggan', 'petugas', 'mobil'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pelanggan_id' => ['required', 'integer', 'exists:pelanggan,pelanggan_id'],
            'mobil_id' => ['required', 'integer', 'exists:mobil,mobil_id'],
            'petugas_id' => ['required', 'integer', 'exists:petugas,petugas_id'],
            'tgl_sewa' => ['required', 'date'],
            'tgl_kembali' => ['required', 'date', 'after_or_equal:tgl_sewa'],
        ], $this->messages());

        $lamaSewa = $this->hitungLamaSewa($validated['tgl_sewa'], $validated['tgl_kembali']);

        try {
            $transaksi = DB::transaction(function () use ($validated, $lamaSewa) {
                $mobil = Mobil::where('mobil_id', $validated['mobil_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($mobil->status === 'Disewa') {
                    throw new RuntimeException(
                        "Mobil {$mobil->merk} {$mobil->model} ({$mobil->plat_nomor}) sedang disewa. Silakan pilih mobil yang Tersedia."
                    );
                }

                $totalBayar = $this->hitungBiayaViaDatabase($mobil->mobil_id, $lamaSewa);

                // Status mobil diubah otomatis oleh trigger MySQL `update_status_mobil_disewa`
                return TransaksiSewa::create([
                    'pelanggan_id' => $validated['pelanggan_id'],
                    'mobil_id' => $mobil->mobil_id,
                    'petugas_id' => $validated['petugas_id'],
                    'tgl_sewa' => $validated['tgl_sewa'],
                    'tgl_kembali' => $validated['tgl_kembali'],
                    'lama_sewa' => $lamaSewa,
                    'total_bayar' => $totalBayar,
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (QueryException $e) {
            return back()->withInput()->with(
                'error',
                'Gagal menyimpan transaksi. Pastikan file database/db_rental_mobil_patch.sql sudah diimpor (Function HitungBiayaSewa & Trigger). Detail: '.$e->getMessage()
            );
        }

        return redirect()
            ->route('transaksi-sewa.index')
            ->with(
                'success',
                "Transaksi #{$transaksi->sewa_id} berhasil disimpan ({$lamaSewa} hari, total Rp ".number_format($transaksi->total_bayar, 0, ',', '.').'). Status mobil otomatis berubah menjadi Disewa.'
            );
    }

    public function show(TransaksiSewa $transaksi_sewa): View
    {
        $transaksi_sewa->load(['pelanggan', 'mobil', 'petugas']);

        $isLatestForMobil = (int) DB::table('transaksi_sewa')
            ->where('mobil_id', $transaksi_sewa->mobil_id)
            ->max('sewa_id') === (int) $transaksi_sewa->sewa_id;

        return view('transaksi_sewa.show', [
            'transaksi' => $transaksi_sewa,
            'isLatestForMobil' => $isLatestForMobil,
        ]);
    }

    public function edit(TransaksiSewa $transaksi_sewa): View
    {
        $pelanggan = Pelanggan::orderBy('nama_pelanggan')->get();
        $petugas = Petugas::orderBy('nama_petugas')->get();
        $mobil = Mobil::query()
            ->orderByRaw("CASE WHEN mobil_id = ? THEN 0 WHEN status = 'Tersedia' THEN 1 ELSE 2 END", [$transaksi_sewa->mobil_id])
            ->orderBy('merk')
            ->orderBy('model')
            ->get();

        return view('transaksi_sewa.edit', [
            'transaksi' => $transaksi_sewa,
            'pelanggan' => $pelanggan,
            'petugas' => $petugas,
            'mobil' => $mobil,
        ]);
    }

    public function update(Request $request, TransaksiSewa $transaksi_sewa): RedirectResponse
    {
        $validated = $request->validate([
            'pelanggan_id' => ['required', 'integer', 'exists:pelanggan,pelanggan_id'],
            'mobil_id' => ['required', 'integer', 'exists:mobil,mobil_id'],
            'petugas_id' => ['required', 'integer', 'exists:petugas,petugas_id'],
            'tgl_sewa' => ['required', 'date'],
            'tgl_kembali' => ['required', 'date', 'after_or_equal:tgl_sewa'],
        ], $this->messages());

        $lamaSewa = $this->hitungLamaSewa($validated['tgl_sewa'], $validated['tgl_kembali']);

        try {
            DB::transaction(function () use ($transaksi_sewa, $validated, $lamaSewa) {
                $oldMobilId = (int) $transaksi_sewa->mobil_id;
                $newMobilId = (int) $validated['mobil_id'];

                if ($newMobilId !== $oldMobilId) {
                    // Kunci baris secara berurutan untuk mencegah deadlock
                    $ids = [$oldMobilId, $newMobilId];
                    sort($ids);
                    $locked = Mobil::whereIn('mobil_id', $ids)->lockForUpdate()->get()->keyBy('mobil_id');

                    $newMobil = $locked->get($newMobilId);
                    if (! $newMobil) {
                        throw new RuntimeException('Data mobil baru tidak ditemukan.');
                    }

                    if ($newMobil->status === 'Disewa') {
                        throw new RuntimeException(
                            "Mobil {$newMobil->merk} {$newMobil->model} ({$newMobil->plat_nomor}) sedang disewa. Silakan pilih mobil lain yang Tersedia."
                        );
                    }

                    if ($oldMobil = $locked->get($oldMobilId)) {
                        $oldMobil->update(['status' => 'Tersedia']);
                    }

                    $newMobil->update(['status' => 'Disewa']);
                }

                $totalBayar = $this->hitungBiayaViaDatabase($newMobilId, $lamaSewa);

                $transaksi_sewa->update([
                    'pelanggan_id' => $validated['pelanggan_id'],
                    'mobil_id' => $newMobilId,
                    'petugas_id' => $validated['petugas_id'],
                    'tgl_sewa' => $validated['tgl_sewa'],
                    'tgl_kembali' => $validated['tgl_kembali'],
                    'lama_sewa' => $lamaSewa,
                    'total_bayar' => $totalBayar,
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (QueryException $e) {
            return back()->withInput()->with(
                'error',
                'Gagal memperbarui transaksi. Pastikan Function HitungBiayaSewa sudah tersedia di database. Detail: '.$e->getMessage()
            );
        }

        return redirect()
            ->route('transaksi-sewa.index')
            ->with('success', "Transaksi #{$transaksi_sewa->sewa_id} berhasil diperbarui dan total biaya dihitung ulang.");
    }

    public function selesai(int $id): RedirectResponse
    {
        $result = DB::transaction(function () use ($id) {
            $transaksi = TransaksiSewa::findOrFail($id);
            $mobil = Mobil::where('mobil_id', $transaksi->mobil_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($mobil->status === 'Tersedia') {
                return [
                    'type' => 'info',
                    'message' => "Mobil {$mobil->merk} {$mobil->model} ({$mobil->plat_nomor}) sudah berstatus Tersedia.",
                ];
            }

            $mobil->update(['status' => 'Tersedia']);

            return [
                'type' => 'success',
                'message' => "Transaksi #{$transaksi->sewa_id} selesai. Mobil {$mobil->merk} {$mobil->model} ({$mobil->plat_nomor}) kembali Tersedia.",
            ];
        });

        return back()->with($result['type'], $result['message']);
    }

    public function destroy(TransaksiSewa $transaksi_sewa): RedirectResponse
    {
        $sewaId = $transaksi_sewa->sewa_id;

        DB::transaction(function () use ($transaksi_sewa) {
            $mobilId = $transaksi_sewa->mobil_id;

            // Akan memicu trigger `restore_status_mobil_hapus` jika terpasang
            $transaksi_sewa->delete();

            // Jaga konsistensi status mobil menjadi Tersedia meskipun trigger opsional belum diimpor
            Mobil::where('mobil_id', $mobilId)->update(['status' => 'Tersedia']);
        });

        return redirect()
            ->route('transaksi-sewa.index')
            ->with('success', "Transaksi #{$sewaId} berhasil dihapus dan status mobil dikembalikan menjadi Tersedia.");
    }

    private function hitungLamaSewa(string $tglSewa, string $tglKembali): int
    {
        $mulai = Carbon::parse($tglSewa)->startOfDay();
        $kembali = Carbon::parse($tglKembali)->startOfDay();

        return max(1, (int) $mulai->diffInDays($kembali, true));
    }

    private function hitungBiayaViaDatabase(int $mobilId, int $lamaSewa): int
    {
        $row = DB::selectOne('SELECT HitungBiayaSewa(?, ?) AS total', [$mobilId, $lamaSewa]);

        if (! $row || $row->total === null) {
            throw new RuntimeException(
                'Function HitungBiayaSewa mengembalikan NULL. Pastikan file database/db_rental_mobil_patch.sql sudah diimpor ke db_rental_mobil.'
            );
        }

        return (int) $row->total;
    }

    private function messages(): array
    {
        return [
            'pelanggan_id.required' => 'Pelanggan wajib dipilih.',
            'pelanggan_id.exists' => 'Data pelanggan yang dipilih tidak valid.',
            'mobil_id.required' => 'Mobil wajib dipilih.',
            'mobil_id.exists' => 'Data mobil yang dipilih tidak valid.',
            'petugas_id.required' => 'Petugas wajib dipilih.',
            'petugas_id.exists' => 'Data petugas yang dipilih tidak valid.',
            'tgl_sewa.required' => 'Tanggal sewa wajib diisi.',
            'tgl_sewa.date' => 'Format tanggal sewa tidak valid.',
            'tgl_kembali.required' => 'Tanggal kembali wajib diisi.',
            'tgl_kembali.date' => 'Format tanggal kembali tidak valid.',
            'tgl_kembali.after_or_equal' => 'Tanggal kembali tidak boleh lebih awal dari tanggal sewa.',
        ];
    }
}
