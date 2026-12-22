<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MobilController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $mobil = Mobil::query()
            ->withCount('transaksiSewa')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('plat_nomor', 'like', "%{$q}%")
                        ->orWhere('merk', 'like', "%{$q}%")
                        ->orWhere('model', 'like', "%{$q}%")
                        ->orWhere('tahun', 'like', "%{$q}%");
                });
            })
            ->when(in_array($status, ['Tersedia', 'Disewa'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderByDesc('mobil_id')
            ->paginate(10)
            ->withQueryString();

        return view('mobil.index', compact('mobil', 'q', 'status'));
    }

    public function create(): View
    {
        return view('mobil.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'plat_nomor' => strtoupper(trim((string) $request->input('plat_nomor'))),
        ]);

        $validated = $request->validate([
            'plat_nomor' => ['required', 'string', 'max:15', 'unique:mobil,plat_nomor'],
            'merk' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:50'],
            'tahun' => ['required', 'integer', 'min:1980', 'max:'.((int) date('Y') + 1)],
            'harga_sewa' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'status' => ['required', Rule::in(['Tersedia', 'Disewa'])],
        ], $this->messages());

        Mobil::create($validated);

        return redirect()
            ->route('mobil.index')
            ->with('success', 'Data mobil berhasil ditambahkan.');
    }

    public function show(Mobil $mobil): RedirectResponse
    {
        return redirect()->route('mobil.edit', $mobil);
    }

    public function edit(Mobil $mobil): View
    {
        return view('mobil.edit', compact('mobil'));
    }

    public function update(Request $request, Mobil $mobil): RedirectResponse
    {
        $request->merge([
            'plat_nomor' => strtoupper(trim((string) $request->input('plat_nomor'))),
        ]);

        $validated = $request->validate([
            'plat_nomor' => [
                'required',
                'string',
                'max:15',
                Rule::unique('mobil', 'plat_nomor')->ignore($mobil->mobil_id, 'mobil_id'),
            ],
            'merk' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:50'],
            'tahun' => ['required', 'integer', 'min:1980', 'max:'.((int) date('Y') + 1)],
            'harga_sewa' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'status' => ['required', Rule::in(['Tersedia', 'Disewa'])],
        ], $this->messages());

        $mobil->update($validated);

        return redirect()
            ->route('mobil.index')
            ->with('success', 'Data mobil berhasil diperbarui.');
    }

    public function destroy(Mobil $mobil): RedirectResponse
    {
        if ($mobil->transaksiSewa()->exists()) {
            return redirect()
                ->route('mobil.index')
                ->with('error', 'Mobil tidak dapat dihapus karena masih memiliki riwayat transaksi sewa.');
        }

        $mobil->delete();

        return redirect()
            ->route('mobil.index')
            ->with('success', 'Data mobil berhasil dihapus.');
    }

    private function messages(): array
    {
        $maxTahun = (int) date('Y') + 1;

        return [
            'plat_nomor.required' => 'Plat nomor wajib diisi.',
            'plat_nomor.max' => 'Plat nomor maksimal 15 karakter.',
            'plat_nomor.unique' => 'Plat nomor sudah terdaftar pada mobil lain. Gunakan plat nomor yang berbeda.',
            'merk.required' => 'Merk mobil wajib diisi.',
            'merk.max' => 'Merk mobil maksimal 50 karakter.',
            'model.required' => 'Model mobil wajib diisi.',
            'model.max' => 'Model mobil maksimal 50 karakter.',
            'tahun.required' => 'Tahun produksi wajib diisi.',
            'tahun.integer' => 'Tahun produksi harus berupa angka.',
            'tahun.min' => 'Tahun produksi minimal 1980.',
            'tahun.max' => "Tahun produksi maksimal {$maxTahun}.",
            'harga_sewa.required' => 'Harga sewa per hari wajib diisi.',
            'harga_sewa.integer' => 'Harga sewa harus berupa angka bulat.',
            'harga_sewa.min' => 'Harga sewa minimal Rp 1.000.',
            'harga_sewa.max' => 'Harga sewa melebihi batas maksimum.',
            'status.required' => 'Status mobil wajib dipilih.',
            'status.in' => 'Status mobil hanya boleh Tersedia atau Disewa.',
        ];
    }
}
