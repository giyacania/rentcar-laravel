<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Petugas;
use App\Models\TransaksiSewa;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class CustomerPortalController extends Controller
{
    public function katalog(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $kategori = strtolower(trim((string) $request->query('kategori', '')));
        $tglSewa = trim((string) $request->query('tgl_sewa', ''));
        $tglKembali = trim((string) $request->query('tgl_kembali', ''));

        $mobil = Mobil::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('merk', 'like', "%{$q}%")
                        ->orWhere('model', 'like', "%{$q}%")
                        ->orWhere('plat_nomor', 'like', "%{$q}%")
                        ->orWhere('tahun', 'like', "%{$q}%");
                });
            })
            ->when(in_array($status, ['Tersedia', 'Disewa'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderByRaw("CASE WHEN status = 'Tersedia' THEN 0 ELSE 1 END")
            ->orderBy('merk')
            ->orderBy('model')
            ->get();

        $kategoriMap = [
            'mpv' => 'MPV',
            'city' => 'City Car',
            'suv' => 'SUV',
        ];

        if (isset($kategoriMap[$kategori])) {
            $target = $kategoriMap[$kategori];
            $mobil = $mobil->filter(fn (Mobil $car) => $car->category_label === $target)->values();
        } else {
            $kategori = '';
        }

        $totalMobil = (int) Mobil::count();
        $mobilTersedia = (int) Mobil::where('status', 'Tersedia')->count();
        $hargaTermurah = (int) (Mobil::min('harga_sewa') ?? 0);

        return view('katalog.index', compact(
            'mobil',
            'q',
            'status',
            'kategori',
            'tglSewa',
            'tglKembali',
            'totalMobil',
            'mobilTersedia',
            'hargaTermurah',
        ));
    }

    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('dashboard');
        }

        $pelangganId = $user->pelanggan_id;

        $transaksi = collect();
        $latestSewaByMobil = [];

        if ($pelangganId !== null) {
            $transaksi = DB::table('transaksi_sewa AS ts')
                ->join('mobil AS m', 'ts.mobil_id', '=', 'm.mobil_id')
                ->join('petugas AS pt', 'ts.petugas_id', '=', 'pt.petugas_id')
                ->where('ts.pelanggan_id', $pelangganId)
                ->select([
                    'ts.sewa_id',
                    'ts.mobil_id',
                    'ts.tgl_sewa',
                    'ts.tgl_kembali',
                    'ts.lama_sewa',
                    'ts.total_bayar',
                    'm.plat_nomor',
                    'm.merk',
                    'm.model',
                    'm.tahun',
                    'm.harga_sewa',
                    'm.status AS status_mobil',
                    'pt.nama_petugas',
                ])
                ->orderByDesc('ts.sewa_id')
                ->get();

            $latestSewaByMobil = DB::table('transaksi_sewa')
                ->selectRaw('mobil_id, MAX(sewa_id) AS last_sewa_id')
                ->groupBy('mobil_id')
                ->pluck('last_sewa_id', 'mobil_id')
                ->all();
        }

        $totalSewa = $transaksi->count();
        $totalPengeluaran = (int) $transaksi->sum('total_bayar');
        $sedangBerjalan = $transaksi->filter(function ($row) use ($latestSewaByMobil) {
            return $row->status_mobil === 'Disewa'
                && (($latestSewaByMobil[$row->mobil_id] ?? null) == $row->sewa_id);
        })->count();

        return view('customer.index', compact(
            'transaksi',
            'totalSewa',
            'totalPengeluaran',
            'sedangBerjalan',
            'latestSewaByMobil',
        ));
    }

    public function create(Request $request): View|RedirectResponse
    {
        if ($request->user()->isAdmin()) {
            return redirect()->route('transaksi-sewa.create', $request->query());
        }

        $mobil = Mobil::query()
            ->orderByRaw("CASE WHEN status = 'Tersedia' THEN 0 ELSE 1 END")
            ->orderBy('merk')
            ->orderBy('model')
            ->get();

        return view('customer.create', compact('mobil'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->pelanggan_id === null) {
            return back()->with('error', 'Akun Anda belum terhubung dengan data pelanggan. Silakan hubungi Administrator.');
        }

        $validated = $request->validate([
            'mobil_id' => ['required', 'integer', 'exists:mobil,mobil_id'],
            'tgl_sewa' => ['required', 'date'],
            'tgl_kembali' => ['required', 'date', 'after_or_equal:tgl_sewa'],
        ], [
            'mobil_id.required' => 'Mobil wajib dipilih.',
            'mobil_id.exists' => 'Data mobil yang dipilih tidak valid.',
            'tgl_sewa.required' => 'Tanggal sewa wajib diisi.',
            'tgl_sewa.date' => 'Format tanggal sewa tidak valid.',
            'tgl_kembali.required' => 'Tanggal kembali wajib diisi.',
            'tgl_kembali.date' => 'Format tanggal kembali tidak valid.',
            'tgl_kembali.after_or_equal' => 'Tanggal kembali tidak boleh lebih awal dari tanggal sewa.',
        ]);

        $lamaSewa = max(
            1,
            (int) Carbon::parse($validated['tgl_sewa'])->startOfDay()->diffInDays(
                Carbon::parse($validated['tgl_kembali'])->startOfDay(),
                true
            )
        );

        try {
            $transaksi = DB::transaction(function () use ($user, $validated, $lamaSewa) {
                $mobil = Mobil::where('mobil_id', $validated['mobil_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($mobil->status === 'Disewa') {
                    throw new RuntimeException(
                        "Mobil {$mobil->merk} {$mobil->model} ({$mobil->plat_nomor}) sedang disewa. Silakan pilih mobil yang Tersedia."
                    );
                }

                $petugasId = Petugas::orderBy('petugas_id')->value('petugas_id');
                if (! $petugasId) {
                    throw new RuntimeException(
                        'Belum ada petugas rental yang tersedia. Silakan hubungi Administrator.'
                    );
                }

                $row = DB::selectOne('SELECT HitungBiayaSewa(?, ?) AS total', [$mobil->mobil_id, $lamaSewa]);
                if (! $row || $row->total === null) {
                    throw new RuntimeException(
                        'Function HitungBiayaSewa mengembalikan NULL. Pastikan database/db_rental_mobil_patch.sql sudah diimpor.'
                    );
                }

                // Trigger `update_status_mobil_disewa` akan otomatis mengubah status mobil menjadi 'Disewa'
                return TransaksiSewa::create([
                    'pelanggan_id' => $user->pelanggan_id,
                    'mobil_id' => $mobil->mobil_id,
                    'petugas_id' => $petugasId,
                    'tgl_sewa' => $validated['tgl_sewa'],
                    'tgl_kembali' => $validated['tgl_kembali'],
                    'lama_sewa' => $lamaSewa,
                    'total_bayar' => (int) $row->total,
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (QueryException $e) {
            return back()->withInput()->with(
                'error',
                'Gagal membuat pesanan sewa. Pastikan file database/db_rental_mobil_patch.sql sudah diimpor. Detail: '.$e->getMessage()
            );
        }

        return redirect()
            ->route('customer.sewa.index')
            ->with(
                'success',
                "Pemesanan sewa #{$transaksi->sewa_id} berhasil dibuat ({$lamaSewa} hari, total Rp ".number_format($transaksi->total_bayar, 0, ',', '.').').'
            );
    }

    public function show(Request $request, int $id): View
    {
        $transaksi = TransaksiSewa::with(['pelanggan', 'mobil', 'petugas'])->findOrFail($id);
        $user = $request->user();

        if (! $user->isAdmin() && (int) $transaksi->pelanggan_id !== (int) $user->pelanggan_id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat nota transaksi ini.');
        }

        $isLatestForMobil = (int) DB::table('transaksi_sewa')
            ->where('mobil_id', $transaksi->mobil_id)
            ->max('sewa_id') === (int) $transaksi->sewa_id;

        return view('customer.show', compact('transaksi', 'isLatestForMobil'));
    }
}
