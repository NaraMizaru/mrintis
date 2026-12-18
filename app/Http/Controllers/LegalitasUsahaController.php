<?php

namespace App\Http\Controllers;

use App\Models\LegalitasUsaha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LegalitasUsahaController extends Controller
{
    public function index(Request $request): View
    {
        $daftarLegalitas = $request->user()
            ->legalitasUsaha()
            ->latest('diubah_pada')
            ->get();

        return view('legalitas.index', compact('daftarLegalitas'));
    }

    public function create(Request $request): View
    {
        $jenis = $request->query('jenis', 'nib');

        abort_unless(in_array($jenis, ['nib', 'hki_merek', 'halal', 'lainnya'], true), 404);

        return view('legalitas.create', compact('jenis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validasi($request);

        if ($request->hasFile('berkas')) {
            $validated['berkas'] = $request->file('berkas')
                ->store('legalitas', 'public');
        }

        $legalitas = $request->user()
            ->legalitasUsaha()
            ->create($validated);

        return redirect()
            ->route('legalitas.show', $legalitas)
            ->with('status', 'Data legalitas berhasil disimpan.');
    }

    public function show(Request $request, LegalitasUsaha $legalitas): View
    {
        $this->pastikanPemilik($request, $legalitas);

        return view('legalitas.show', compact('legalitas'));
    }

    public function edit(Request $request, LegalitasUsaha $legalitas): View
    {
        $this->pastikanPemilik($request, $legalitas);

        return view('legalitas.edit', compact('legalitas'));
    }

    public function update(Request $request, LegalitasUsaha $legalitas): RedirectResponse
    {
        $this->pastikanPemilik($request, $legalitas);

        $validated = $this->validasi($request);

        if ($request->hasFile('berkas')) {
            if ($legalitas->berkas) {
                Storage::disk('public')->delete($legalitas->berkas);
            }

            $validated['berkas'] = $request->file('berkas')
                ->store('legalitas', 'public');
        } else {
            unset($validated['berkas']);
        }

        $legalitas->update($validated);

        return redirect()
            ->route('legalitas.show', $legalitas)
            ->with('status', 'Data legalitas berhasil diperbarui.');
    }

    public function destroy(Request $request, LegalitasUsaha $legalitas): RedirectResponse
    {
        $this->pastikanPemilik($request, $legalitas);

        if ($legalitas->berkas) {
            Storage::disk('public')->delete($legalitas->berkas);
        }

        $legalitas->delete();

        return redirect()
            ->route('legalitas.index')
            ->with('status', 'Data legalitas berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        $validated = $request->validate([
            'nama_usaha' => ['required', 'string', 'max:150'],
            'jenis' => ['required', Rule::in(['nib', 'hki_merek', 'halal', 'lainnya'])],
            'status' => ['required', Rule::in([
                'belum_diajukan',
                'disiapkan',
                'diajukan',
                'diproses',
                'terbit',
                'ditolak',
            ])],
            'nomor_dokumen' => ['nullable', 'string', 'max:100'],
            'tanggal_pengajuan' => ['nullable', 'date'],
            'tanggal_terbit' => ['nullable', 'date'],
            'tanggal_kedaluwarsa' => ['nullable', 'date'],
            'berkas' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'daftar_periksa' => ['nullable', 'array'],
            'daftar_periksa.*' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], [
            'nama_usaha.required' => 'Nama usaha wajib diisi.',
            'berkas.mimes' => 'Berkas harus berupa PDF, JPG, PNG, atau WebP.',
            'berkas.max' => 'Ukuran berkas maksimal 5 MB.',
        ]);

        $validated['daftar_periksa'] = array_values(
            $validated['daftar_periksa'] ?? []
        );

        return $validated;
    }

    private function pastikanPemilik(Request $request, LegalitasUsaha $legalitas): void
    {
        abort_unless(
            $legalitas->id_pengguna === $request->user()->id,
            403
        );
    }
}