<?php

namespace App\Http\Controllers;

use App\Models\IdeaCheck;
use App\Services\IdeaAssessmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller fitur Cek Ide Usaha.
 *
 * Alurnya:
 * 1. create() menampilkan form sesuai desain Figma.
 * 2. store() memvalidasi form, meminta penilaian ke service, lalu menyimpan hasil.
 * 3. show() menampilkan hasil milik pengguna yang sedang login.
 */
class IdeaCheckController extends Controller
{
    /**
     * Menampilkan form Cek Ide Usaha.
     */
    public function create(): View
    {
        return view('idea.create');
    }

    /**
     * Menyimpan form dan hasil penilaian ke database.
     */
    public function store(Request $request, IdeaAssessmentService $assessment): RedirectResponse
    {
        // Validasi menjaga data yang masuk sesuai pilihan pada form.
        $validated = $request->validate([
            'idea' => ['required', 'string', 'min:10', 'max:500'],
            'capital_range' => ['required', Rule::in([
                'di_bawah_1_juta',
                '1_5_juta',
                '5_20_juta',
                'di_atas_20_juta',
            ])],
            'location' => ['required', 'string', 'min:3', 'max:120'],
            'skills' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'idea.required' => 'Ide usaha wajib diisi.',
            'idea.min' => 'Ceritakan ide sedikit lebih rinci, minimal 10 karakter.',
            'capital_range.required' => 'Pilih kisaran modal awal.',
            'location.required' => 'Lokasi usaha wajib diisi.',
            'skills.required' => 'Keahlian atau pengalaman wajib diisi.',
        ]);

        // Perhitungan dipisah ke service agar controller tetap ringkas dan mudah diuji.
        $result = $assessment->assess($validated);

        // Hasil disimpan melalui relasi user agar pemiliknya otomatis benar.
       $ideaCheck = $request->user()->ideaChecks()->create([
    'ide_usaha' => $validated['idea'],
    'kisaran_modal' => $validated['capital_range'],
    'lokasi' => $validated['location'],
    'keahlian' => $validated['skills'],
    'skor' => $result['score'],
    'kesimpulan' => $result['verdict'],
    'catatan_risiko' => $result['risk_notes'],
    'langkah_awal' => $result['first_steps'],
]);
        return redirect()->route('idea.show', $ideaCheck)
            ->with('success', 'Ide usaha berhasil dinilai.');
    }

    /**
     * Menampilkan satu hasil cek ide.
     *
     * abort_unless mencegah pengguna membuka hasil milik orang lain
     * hanya dengan mengganti nomor ID pada URL.
     */
    public function show(Request $request, IdeaCheck $ideaCheck): View
    {
        abort_unless($ideaCheck->id_pengguna === $request->user()->id, 403);

        return view('idea.show', compact('ideaCheck'));
    }

    public function destroy(Request $request, IdeaCheck $ideaCheck): RedirectResponse
{
    abort_unless(
        $ideaCheck->id_pengguna === $request->user()->id,
        403
    );

    $ideaCheck->delete();

    return back()->with('success', 'Hasil cek ide berhasil dihapus.');
}
}
