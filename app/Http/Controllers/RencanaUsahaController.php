<?php

namespace App\Http\Controllers;

use App\Models\RencanaUsaha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RencanaUsahaController extends Controller
{
    public function index(Request $request): View
    {
        $daftarRencana = $request->user()
            ->rencanaUsaha()
            ->latest('diubah_pada')
            ->get();

        return view('rencana-usaha.index', compact('daftarRencana'));
    }

    public function create(): View
    {
        return view('rencana-usaha.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validasi($request);

        $rencanaUsaha = $request->user()
            ->rencanaUsaha()
            ->create($validated);

        return redirect()
            ->route('rencana-usaha.show', $rencanaUsaha)
            ->with('status', 'Rencana usaha berhasil disimpan.');
    }

    public function show(Request $request, RencanaUsaha $rencanaUsaha): View
    {
        $this->pastikanPemilik($request, $rencanaUsaha);

        return view('rencana-usaha.show', compact('rencanaUsaha'));
    }

    public function edit(Request $request, RencanaUsaha $rencanaUsaha): View
    {
        $this->pastikanPemilik($request, $rencanaUsaha);

        return view('rencana-usaha.edit', compact('rencanaUsaha'));
    }

    public function update(Request $request, RencanaUsaha $rencanaUsaha): RedirectResponse
    {
        $this->pastikanPemilik($request, $rencanaUsaha);

        $rencanaUsaha->update($this->validasi($request));

        return redirect()
            ->route('rencana-usaha.show', $rencanaUsaha)
            ->with('status', 'Rencana usaha berhasil diperbarui.');
    }

    public function destroy(Request $request, RencanaUsaha $rencanaUsaha): RedirectResponse
    {
        $this->pastikanPemilik($request, $rencanaUsaha);

        $rencanaUsaha->delete();

        return redirect()
            ->route('rencana-usaha.index')
            ->with('status', 'Rencana usaha berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_usaha' => ['required', 'string', 'max:150'],
            'jenis_usaha' => ['nullable', 'string', 'max:100'],
            'segmen_pelanggan' => ['nullable', 'string', 'max:2000'],
            'nilai_ditawarkan' => ['nullable', 'string', 'max:2000'],
            'saluran_penjualan' => ['nullable', 'string', 'max:2000'],
            'hubungan_pelanggan' => ['nullable', 'string', 'max:2000'],
            'sumber_pendapatan' => ['nullable', 'string', 'max:2000'],
            'sumber_daya_utama' => ['nullable', 'string', 'max:2000'],
            'aktivitas_utama' => ['nullable', 'string', 'max:2000'],
            'mitra_utama' => ['nullable', 'string', 'max:2000'],
            'struktur_biaya' => ['nullable', 'string', 'max:2000'],
        ], [
            'nama_usaha.required' => 'Nama usaha wajib diisi.',
        ]);
    }

    private function pastikanPemilik(Request $request, RencanaUsaha $rencanaUsaha): void
    {
        abort_unless(
            $rencanaUsaha->id_pengguna === $request->user()->id,
            403
        );
    }
}