<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        return view('profile.index', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
{
    $user = $request->user();

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:100'],
        'phone' => ['nullable', 'string', 'max:30'],
        'address' => ['nullable', 'string', 'max:500'],
        'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    $data = [
        'nama' => $validated['name'],
        'telepon' => $validated['phone'] ?? null,
        'alamat' => $validated['address'] ?? null,
    ];

    if ($request->hasFile('photo')) {
        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        $data['foto'] = $request->file('photo')
            ->store('profile-photos', 'public');
    }

    $user->update($data);

    return back()->with('status', 'Profil berhasil disimpan.');
}

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update([
    'kata_sandi' => Hash::make($validated['password']),
]);

        return back()->with('password_status', 'Password berhasil diganti.');
    }
}