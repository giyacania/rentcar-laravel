<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PetugasController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $petugas = Petugas::query()
            ->withCount('transaksiSewa')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_petugas', 'like', "%{$q}%")
                        ->orWhere('jabatan', 'like', "%{$q}%")
                        ->orWhere('no_hp', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('petugas_id')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.index', compact('petugas', 'q'));
    }

    public function create(): View
    {
        return view('petugas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_petugas' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:50'],
            'no_hp' => ['required', 'string', 'max:15'],
        ], $this->messages());

        Petugas::create($validated);

        return redirect()
            ->route('petugas.index')
            ->with('success', 'Data petugas berhasil ditambahkan.');
    }

    public function show(Petugas $petugas): RedirectResponse
    {
        return redirect()->route('petugas.edit', $petugas);
    }

    public function edit(Petugas $petugas): View
    {
        return view('petugas.edit', compact('petugas'));
    }

    public function update(Request $request, Petugas $petugas): RedirectResponse
    {
        $validated = $request->validate([
            'nama_petugas' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:50'],
            'no_hp' => ['required', 'string', 'max:15'],
        ], $this->messages());

        $petugas->update($validated);

        return redirect()
            ->route('petugas.index')
            ->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function destroy(Petugas $petugas): RedirectResponse
    {
        if ($petugas->transaksiSewa()->exists()) {
            return redirect()
                ->route('petugas.index')
                ->with('error', 'Petugas tidak dapat dihapus karena masih tercatat pada riwayat transaksi sewa.');
        }

        $petugas->delete();

        return redirect()
            ->route('petugas.index')
            ->with('success', 'Data petugas berhasil dihapus.');
    }

    private function messages(): array
    {
        return [
            'nama_petugas.required' => 'Nama petugas wajib diisi.',
            'nama_petugas.max' => 'Nama petugas maksimal 100 karakter.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'jabatan.max' => 'Jabatan maksimal 50 karakter.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.max' => 'Nomor HP maksimal 15 karakter.',
        ];
    }
}
