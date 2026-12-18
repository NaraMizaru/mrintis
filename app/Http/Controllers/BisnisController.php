<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BisnisController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $usaha = $request->user()->usaha()->with('toko')->first();

        if ($usaha?->toko) {
            return redirect()
                ->route('kelola-produk.index')
                ->with('status', 'Bisnismu sudah terdaftar. Kamu bisa mengelola produk dan toko.');
        }

        return view('kelola-toko.daftar-bisnis');
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->usaha()->whereHas('toko')->exists()) {
            return redirect()
                ->route('kelola-produk.index')
                ->with('status', 'Bisnismu sudah terdaftar.');
        }

        $validated = $this->validasi($request);

        DB::transaction(function () use ($request, $validated): void {
            $usaha = $request->user()->usaha()->create([
                'nama' => $validated['nama_usaha'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'kategori_usaha' => $validated['kategori_usaha'] ?? null,
                'alamat' => $validated['alamat'],
                'kota' => $validated['kota'],
                'telepon' => $validated['telepon'],
                'email_usaha' => $validated['email_usaha'] ?? null,
                'jenis_asal' => 'pebisnis_lama',
                'status' => 'aktif',
                'nomor_nib' => $validated['nomor_nib'] ?? null,
'nomor_bpom' => $validated['nomor_bpom'] ?? null,
            ]);

            $logo = null;

            if ($request->hasFile('logo')) {
                $logo = $request->file('logo')->store('logo-toko', 'public');
            }

            $tautanDasar = Str::slug($validated['nama_toko']) ?: 'toko-mrintis';
            $tautan = $tautanDasar;
            $nomor = 2;

            while (\App\Models\Toko::where('tautan_toko', $tautan)->exists()) {
                $tautan = $tautanDasar . '-' . $nomor;
                $nomor++;
            }

            $usaha->toko()->create([
                'nama' => $validated['nama_toko'],
                'tautan_toko' => $tautan,
                'deskripsi' => $validated['deskripsi'] ?? null,
                'logo' => $logo,
                'alamat' => $validated['alamat'],
                'telepon' => $validated['telepon'],
                'sedang_buka' => true,
            ]);

            $request->user()->update([
                'jenis_akun' => 'pebisnis_lama',
            ]);
        });

        return redirect()
            ->route('kelola-produk.index')
            ->with('status', 'Bisnis berhasil didaftarkan. Sekarang tambahkan produk untuk ditampilkan di Marketplace.');
    }

    public function edit(Request $request): View|RedirectResponse
    {
        $usaha = $request->user()->usaha()->with('toko')->first();

        if (! $usaha?->toko) {
            return redirect()->route('bisnis.create');
        }

        return view('kelola-toko.edit-bisnis', compact('usaha'));
    }

    public function update(Request $request): RedirectResponse
    {
        $usaha = $request->user()->usaha()->with('toko')->firstOrFail();
        $validated = $this->validasi($request);

        DB::transaction(function () use ($request, $usaha, $validated): void {
            $usaha->update([
    'nama' => $validated['nama_usaha'],
    'deskripsi' => $validated['deskripsi'] ?? null,
    'kategori_usaha' => $validated['kategori_usaha'] ?? null,
    'alamat' => $validated['alamat'],
    'kota' => $validated['kota'],
    'telepon' => $validated['telepon'],
    'email_usaha' => $validated['email_usaha'] ?? null,
    'nomor_nib' => $validated['nomor_nib'] ?? null,
    'nomor_bpom' => $validated['nomor_bpom'] ?? null,
    'status' => 'aktif',
]);

            $dataToko = [
                'nama' => $validated['nama_toko'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'alamat' => $validated['alamat'],
                'telepon' => $validated['telepon'],
                'sedang_buka' => $request->boolean('sedang_buka'),
            ];

            if ($request->hasFile('logo')) {
                if ($usaha->toko->logo) {
                    Storage::disk('public')->delete($usaha->toko->logo);
                }

                $dataToko['logo'] = $request->file('logo')
                    ->store('logo-toko', 'public');
            }

            $usaha->toko->update($dataToko);
        });

        return redirect()
            ->route('kelola-produk.index')
            ->with('status', 'Data bisnis dan toko berhasil diperbarui.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_usaha' => ['required', 'string', 'max:255'],
            'nama_toko' => ['required', 'string', 'max:255'],
            'kategori_usaha' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'alamat' => ['required', 'string', 'max:1000'],
            'kota' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'max:30'],
            'email_usaha' => ['nullable', 'email', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sedang_buka' => ['nullable', 'boolean'],
            'nomor_nib' => ['nullable', 'string', 'max:100'],
'nomor_bpom' => ['nullable', 'string', 'max:100'],
        ], [
            'nama_usaha.required' => 'Nama usaha wajib diisi.',
            'nama_toko.required' => 'Nama toko wajib diisi.',
            'alamat.required' => 'Alamat usaha wajib diisi.',
            'kota.required' => 'Kota/kabupaten wajib diisi.',
            'telepon.required' => 'Nomor telepon/WhatsApp wajib diisi.',
            'nomor_nib' => $request->input('nomor_nib'),
'nomor_bpom' => $request->input('nomor_bpom'),
        ]);
    }
}